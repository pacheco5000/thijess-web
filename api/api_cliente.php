<?php
require_once __DIR__ . '/api_bootstrap.php';
require_once dirname(__DIR__) . '/autoload.php';

$method = $_SERVER['REQUEST_METHOD'];
$body   = in_array($method, ['POST','PUT','DELETE']) ? getJsonBody() : [];

try {
    $cli = new Cliente();

    switch ($method) {
        // -----------------------------------------------------------
        // GET
        // - ?id=XX  : retorna o cliente específico (filtrando por id)
        // - ?nome=X : busca por nome (se quiser, mantenho como extra)
        // - sem params: lista todos
        // -----------------------------------------------------------
        case 'GET':
            $id   = isset($_GET['id'])   ? trim($_GET['id'])   : null;
            $nome = isset($_GET['nome']) ? trim($_GET['nome']) : null;

            if ($id !== null && $id !== '') {
                // Não temos um "consultarClientePorId"; replico a mesma lógica do agendamento:
                $res = $cli->consultarClientePorNome($id); // retorna lista; filtramos por id_cliente
                if ($res === false) fail('Erro ao consultar cliente.', 500);

                $exato = array_values(array_filter((array)$res, fn($row) => (string)$row->id_cliente === (string)$id));
                if (empty($exato)) {
                    if (empty($res)) fail('Cliente não encontrado.', 404);
                    respond(['data' => $res], 200);
                }
                respond(['data' => $exato], 200);
            }

            if ($nome !== null && $nome !== '') {
                $lista = $cli->consultarClientePorNome($nome);
                if ($lista === false) fail('Erro ao consultar clientes.', 500);
                respond(['data' => $lista], 200);
            }

            $lista = $cli->listarTodosClientes();
            respond(['data' => $lista], 200);

        // -----------------------------------------------------------
        // POST -> inserirClienteComEndereco($dadosCliente, $dadosEndereco)
        // Body JSON esperado:
        // {
        //   "nome","cpf","telefone","email","dt_nasc","status_cliente",
        //   "pontos_fidelidade"?, "observacoes"?,
        //   "endereco": {"logradouro","numero","complemento","cidade","cep","bairro","estado"}
        // }
        // -----------------------------------------------------------
        case 'POST':
            foreach (['nome','cpf','telefone','email','dt_nasc','status_cliente'] as $c) {
                if (empty($body[$c])) fail("Campo obrigatório ausente: $c", 422);
            }
            if (empty($body['endereco']) || !is_array($body['endereco'])) {
                fail("Objeto 'endereco' é obrigatório.", 422);
            }
            foreach (['logradouro','numero','complemento','cidade','cep','bairro','estado'] as $e) {
                if (!isset($body['endereco'][$e]) || $body['endereco'][$e] === '') {
                    fail("Campo obrigatório ausente (endereco): $e", 422);
                }
            }

            // Sanitiza e checa duplicidade de CPF
            $dup = $cli->verificarCpf($body['cpf']);
            $existsBool = false;
            if ($dup === true) $existsBool = true;
            elseif (is_numeric($dup)) $existsBool = ((int)$dup) > 0;
            elseif (is_array($dup))  $existsBool = !empty($dup);
            elseif (is_object($dup)) $existsBool = true;

            if ($existsBool) {
                fail('CPF já cadastrado.', 409, ['cpf' => $body['cpf']]);
            }
            // se chegou aqui, CPF não existe → pode prosseguir com a inserção


            $dadosCliente = [
                'nome'              => (string)$body['nome'],
                'cpf'               => $cpf,
                'telefone'          => (string)$body['telefone'],
                'email'             => (string)$body['email'],
                'dt_nasc'           => (string)$body['dt_nasc'],
                'status_cliente'    => (string)$body['status_cliente'],
                'pontos_fidelidade' => (int)($body['pontos_fidelidade'] ?? 0),
                'observacoes'       => (string)($body['observacoes'] ?? ''),
            ];
            $dadosEndereco = [
                'logradouro'  => (string)$body['endereco']['logradouro'],
                'numero'      => (string)$body['endereco']['numero'],
                'complemento' => (string)$body['endereco']['complemento'],
                'cidade'      => (string)$body['endereco']['cidade'],
                'cep'         => (string)$body['endereco']['cep'],
                'bairro'      => (string)$body['endereco']['bairro'],
                'estado'      => (string)$body['endereco']['estado'],
            ];

            $novoId = $cli->inserirClienteComEndereco($dadosCliente, $dadosEndereco);
            if ($novoId === false) fail('Não foi possível criar o cliente.', 500);
            respond(['sucesso' => true, 'id' => (int)$novoId], 201);

        // -----------------------------------------------------------
        // PUT -> alterarCliente($id_Cliente, $nome, $telefone, $email, $observacoes)
        // Aceita ?id= ou body.id
        // -----------------------------------------------------------
        case 'PUT':
            $id = isset($_GET['id']) ? (int)$_GET['id'] : (int)($body['id'] ?? 0);
            if (!$id) fail('ID do cliente é obrigatório.', 422);

            foreach (['nome','telefone','email','observacoes'] as $c) {
                if (!isset($body[$c]) || $body[$c] === '') {
                    fail("Campo obrigatório ausente para atualização: $c", 422);
                }
            }

            $ok = $cli->alterarCliente(
                $id,
                (string)$body['nome'],
                (string)$body['telefone'],
                (string)$body['email'],
                (string)$body['observacoes']
            );
            if (!$ok) fail('Cliente não encontrado ou não alterado.', 404);
            respond(['sucesso' => true], 200);

        // -----------------------------------------------------------
        // DELETE -> excluir_cliente($id_Cliente)
        // Aceita ?id= ou body.id
        // -----------------------------------------------------------
        case 'DELETE':
            $id = isset($_GET['id']) ? (int)$_GET['id'] : (int)($body['id'] ?? 0);
            if (!$id) fail('ID do cliente é obrigatório.', 422);

            $ok = $cli->excluir_cliente($id);
            if (!$ok) fail('Cliente não encontrado.', 404);
            respond(['sucesso' => true], 200);

        default:
            fail('Método não suportado.', 405);
    }

} catch (PDOException $e) {
    error_log('PDOException api_cliente: '.$e->getMessage());
    fail('Erro interno no banco de dados.', 500);
} catch (Throwable $e) {
    error_log('Throwable api_cliente: '.$e->getMessage());
    fail('Erro interno no servidor.', 500);
}

