<?php
require_once __DIR__ . '/api_bootstrap.php';
require_once dirname(__DIR__) . '/autoload.php';

$method = $_SERVER['REQUEST_METHOD'];
$body   = in_array($method, ['POST','PUT','DELETE']) ? getJsonBody() : [];

try {
    $svc = new Servico();

    switch ($method) {

        // -----------------------------------------------------------
        // GET
        // - ?id=XX        : retorna serviço específico (filtra no resultado)
        // - ?nome=XXX     : busca por nome (LIKE no model)
        // - ?duracao_id=N : retorna apenas a carga_horaria (minutos) por ID (helper pra agenda)
        // - sem params    : lista todos
        // -----------------------------------------------------------
        case 'GET':
            // atalho para duração (minutos) de um serviço
            if (isset($_GET['duracao_id'])) {
                $id = (int)$_GET['duracao_id'];
                if (!$id) fail('ID inválido para duração.', 422);
                $min = $svc->buscarDuracaoPorId($id); // espera retornar minutos (int) ou null/false
                if ($min === false || $min === null) fail('Serviço não encontrado.', 404);
                respond(['id' => $id, 'carga_horaria' => (int)$min], 200);
            }

            $id   = isset($_GET['id'])   ? (int)$_GET['id']   : 0;
            $nome = isset($_GET['nome']) ? trim($_GET['nome']) : null;

            if ($nome !== null && $nome !== '') {
                $lista = $svc->consultarServicoPorNome($nome);
                if ($lista === false) fail('Erro ao consultar serviços.', 500);
                respond(['data' => $lista], 200);
            }

            if ($id) {
                $todos = $svc->listarTodosServicos();
                if ($todos === false) fail('Erro ao listar serviços.', 500);
                $filtrado = array_values(array_filter((array)$todos, fn($r) => (int)$r->id_Servico === $id));
                if (empty($filtrado)) fail('Serviço não encontrado.', 404);
                respond(['data' => $filtrado[0]], 200);
            }

            $lista = $svc->listarTodosServicos();
            if ($lista === false) fail('Erro ao listar serviços.', 500);
            respond(['data' => $lista], 200);

        // -----------------------------------------------------------
        // POST -> inserir_servico($nome,$descricao,$preco,$carga_horaria)
        // Body: { "nome","descricao","preco","carga_horaria" }
        // -----------------------------------------------------------
        case 'POST':
            foreach (['nome','descricao','preco','carga_horaria'] as $c) {
                if (!isset($body[$c]) || $body[$c] === '') {
                    fail("Campo obrigatório ausente: $c", 422);
                }
            }
            // Normalizações básicas
            $preco  = (string)$body['preco'];               // aceita "100.00" ou "100,00" (tratar no model se preferir)
            $durMin = (int)$body['carga_horaria'];          // minutos
            if ($durMin <= 0) fail('carga_horaria deve ser maior que zero (minutos).', 422);

            $novoId = $svc->inserir_servico(
                (string)$body['nome'],
                (string)$body['descricao'],
                $preco,
                $durMin
            );
            if ($novoId === false) fail('Não foi possível criar o serviço.', 500);

            respond(['sucesso' => true, 'id' => (int)$novoId], 201);

        // -----------------------------------------------------------
        // PUT -> alterar_servico($id_Servico,$nome,$descricao,$preco,$carga_horaria)
        // Aceita ?id= ou body: id / id_Servico
        // -----------------------------------------------------------
        case 'PUT':
            $id = isset($_GET['id']) ? (int)$_GET['id']
                : (int)($body['id'] ?? $body['id_Servico'] ?? 0);
            if (!$id) fail('ID do serviço é obrigatório.', 422);

            foreach (['nome','descricao','preco','carga_horaria'] as $c) {
                if (!isset($body[$c]) || $body[$c] === '') {
                    fail("Campo obrigatório ausente para atualização: $c", 422);
                }
            }
            $preco  = (string)$body['preco'];
            $durMin = (int)$body['carga_horaria'];
            if ($durMin <= 0) fail('carga_horaria deve ser maior que zero (minutos).', 422);

            $ok = $svc->alterar_servico(
                $id,
                (string)$body['nome'],
                (string)$body['descricao'],
                $preco,
                $durMin
            );
            if (!$ok) fail('Serviço não encontrado ou não alterado.', 404);

            respond(['sucesso' => true], 200);

        // -----------------------------------------------------------
        // DELETE -> excluir_servico($id_Servico)
        // Aceita ?id= ou body: id / id_Servico
        // -----------------------------------------------------------
        case 'DELETE':
            $id = isset($_GET['id']) ? (int)$_GET['id']
                : (int)($body['id'] ?? $body['id_Servico'] ?? 0);
            if (!$id) fail('ID do serviço é obrigatório.', 422);

            $ok = $svc->excluir_servico($id);
            if (!$ok) fail('Serviço não encontrado.', 404);

            respond(['sucesso' => true], 200);

        default:
            fail('Método não suportado.', 405);
    }

} catch (PDOException $e) {
    error_log('PDOException api_servico: '.$e->getMessage());
    fail('Erro interno no banco de dados.', 500);
} catch (Throwable $e) {
    error_log('Throwable api_servico: '.$e->getMessage());
    fail('Erro interno no servidor.', 500);
}
