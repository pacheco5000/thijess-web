<?php
require_once __DIR__ . '/api_bootstrap.php';
require_once dirname(__DIR__) . '/autoload.php';

$method = $_SERVER['REQUEST_METHOD'];
$body   = in_array($method, ['POST','PUT','DELETE']) ? getJsonBody() : [];

try {
    $fun = new Funcionario();

    switch ($method) {

        // -----------------------------------------------------------
        // GET
        // - ?id=XX    : retorna funcionário específico (filtra por id_funcionario)
        // - ?nome=XXX : busca por nome
        // - ?cpf=999  : verifica existência de CPF (true/false)
        // - sem params: lista todos
        // -----------------------------------------------------------
        case 'GET':
            $id   = isset($_GET['id'])   ? trim($_GET['id'])   : null;
            $nome = isset($_GET['nome']) ? trim($_GET['nome']) : null;
            $cpfQ = isset($_GET['cpf'])  ? preg_replace('/\D/', '', $_GET['cpf']) : null;

            if ($cpfQ) {
                $existe = $fun->verificarCpf($cpfQ);

                // Converte retorno do model em boolean de forma robusta
                $existsBool = false;
                if     ($existe === true)   $existsBool = true;
                elseif (is_numeric($existe)) $existsBool = ((int)$existe) > 0;
                elseif (is_array($existe))   $existsBool = !empty($existe);
                elseif (is_object($existe))  $existsBool = true;

                respond(['cpf' => $cpfQ, 'existe' => $existsBool], 200);
            }

            if ($id !== null && $id !== '') {
                // Se não houver um "consultarFuncionarioPorId", usamos a mesma estratégia do agendamento:
                $res = $fun->consultarFuncionarioPorNome($id);
                if ($res === false) fail('Erro ao consultar funcionário.', 500);

                $resExato = array_values(array_filter((array)$res, fn($row) => (string)$row->id_funcionario === (string)$id));
                if (empty($resExato)) {
                    if (empty($res)) fail('Funcionário não encontrado.', 404);
                    respond(['data' => $res], 200);
                }
                respond(['data' => $resExato], 200);
            }

            if ($nome !== null && $nome !== '') {
                $lista = $fun->consultarFuncionarioPorNome($nome);
                if ($lista === false) fail('Erro ao consultar funcionários.', 500);
                respond(['data' => $lista], 200);
            }

            $lista = $fun->listarTodosFuncionarios();
            respond(['data' => $lista], 200);

        // -----------------------------------------------------------
        // POST -> inserir_funcionario($nome,$cpf,$telefone,$email,$dt_admissao,$salario,$cargo)
        // Body:
        // { "nome","cpf","telefone","email","dt_admissao","salario","cargo" }
        // -----------------------------------------------------------
        case 'POST':
            foreach (['nome','cpf','telefone','email','dt_admissao','salario','cargo'] as $c) {
                if (empty($body[$c])) fail("Campo obrigatório ausente: $c", 422);
            }

            // Sanitiza e checa duplicidade de CPF
            $cpf = preg_replace('/\D/', '', (string)$body['cpf']);
            $dup = $fun->verificarCpf($cpf);

            $existsBool = false;
            if     ($dup === true)        $existsBool = true;
            elseif (is_numeric($dup))     $existsBool = ((int)$dup) > 0;
            elseif (is_array($dup))       $existsBool = !empty($dup);
            elseif (is_object($dup))      $existsBool = true;

            if ($existsBool) {
                fail('CPF já cadastrado.', 409, ['cpf' => $cpf]);
            }

            $novoId = $fun->inserir_funcionario(
                (string)$body['nome'],
                $cpf,
                (string)$body['telefone'],
                (string)$body['email'],
                (string)$body['dt_admissao'],   // 'YYYY-MM-DD'
                (string)$body['salario'],       // numérico como string ok para bind
                (string)$body['cargo']
            );
            if ($novoId === false) fail('Não foi possível criar o funcionário.', 500);

            respond(['sucesso' => true, 'id' => (int)$novoId], 201);

        // -----------------------------------------------------------
        // PUT -> alterar_funcionario($id_Funcionario,$nome,$telefone,$email,$cargo)
        // Aceita ?id= ou body: id / id_funcionario / id_Funcionario
        // Body: { "nome","telefone","email","cargo" }
        // -----------------------------------------------------------
        case 'PUT':
            $id = isset($_GET['id']) ? (int)$_GET['id']
                : (int)($body['id'] ?? $body['id_funcionario'] ?? $body['id_Funcionario'] ?? 0);
            if (!$id) fail('ID do funcionário é obrigatório.', 422);

            foreach (['nome','telefone','email','cargo'] as $c) {
                if (!isset($body[$c]) || $body[$c] === '') {
                    fail("Campo obrigatório ausente para atualização: $c", 422);
                }
            }

            $ok = $fun->alterar_funcionario(
                $id,
                (string)$body['nome'],
                (string)$body['telefone'],
                (string)$body['email'],
                (string)$body['cargo']
            );
            if (!$ok) fail('Funcionário não encontrado ou não alterado.', 404);

            respond(['sucesso' => true], 200);

        // -----------------------------------------------------------
        // DELETE -> excluir_funcionario($id_Funcionario)
        // Aceita ?id= ou body: id / id_funcionario / id_Funcionario
        // -----------------------------------------------------------
        case 'DELETE':
            $id = isset($_GET['id']) ? (int)$_GET['id']
                : (int)($body['id'] ?? $body['id_funcionario'] ?? $body['id_Funcionario'] ?? 0);
            if (!$id) fail('ID do funcionário é obrigatório.', 422);

            $ok = $fun->excluir_funcionario($id);
            if (!$ok) fail('Funcionário não encontrado.', 404);

            respond(['sucesso' => true], 200);

        default:
            fail('Método não suportado.', 405);
    }

} catch (PDOException $e) {
    error_log('PDOException api_funcionario: '.$e->getMessage());
    fail('Erro interno no banco de dados.', 500);
} catch (Throwable $e) {
    error_log('Throwable api_funcionario: '.$e->getMessage());
    fail('Erro interno no servidor.', 500);
}
