<?php
require_once __DIR__ . '/api_bootstrap.php';
require_once dirname(__DIR__) . '/autoload.php';

$method = $_SERVER['REQUEST_METHOD'];
$body   = in_array($method, ['POST','PUT','DELETE']) ? getJsonBody() : [];

try {
    $ag = new Agendamentos();

    switch ($method) {
        case 'GET':
            $id = isset($_GET['id']) ? trim($_GET['id']) : null;
            if ($id !== null && $id !== '') {
                $res = $ag->consultarAgendamentoPorNome($id);
                if ($res === false) fail('Erro ao consultar agendamento.', 500);

                $resExato = array_values(array_filter((array)$res, fn($row) => (string)$row->id_agendamento === (string)$id));
                if (empty($resExato)) {
                    if (empty($res)) fail('Agendamento não encontrado.', 404);
                    respond(['data' => $res], 200);
                }
                respond(['data' => $resExato], 200);
            }
            $lista = $ag->listarTodosAgendamentos();
            respond(['data' => $lista], 200);

        case 'POST':
            foreach (['id_cliente','id_funcionario','id_servico','data_hora'] as $c) {
                if (empty($body[$c])) fail("Campo obrigatório ausente: $c", 422);
            }
            $ok = $ag->inserir_agendamentos(
                (int)$body['id_cliente'],
                (int)$body['id_funcionario'],
                (int)$body['id_servico'],
                (string)$body['data_hora']
            );
            if (!$ok) fail('Não foi possível criar o agendamento (conflito ou erro).', 409);
            respond(['sucesso' => true], 201);

        case 'PUT':
            $id = isset($_GET['id']) ? (int)$_GET['id'] : (int)($body['id'] ?? 0);
            if (!$id) fail('ID do agendamento é obrigatório.', 422);
            foreach (['id_cliente','id_funcionario','id_servico','data_hora'] as $c) {
                if (!isset($body[$c]) || $body[$c] === '') fail("Campo obrigatório ausente para atualização: $c", 422);
            }
            $ok = $ag->alterar_Agendamentos(
                $id,
                (int)$body['id_cliente'],
                (int)$body['id_funcionario'],
                (int)$body['id_servico'],
                (string)$body['data_hora']
            );
            if (!$ok) fail('Agendamento não encontrado ou não alterado.', 404);
            respond(['sucesso' => true], 200);

        case 'DELETE':
            $id = isset($_GET['id']) ? (int)$_GET['id'] : (int)($body['id'] ?? 0);
            if (!$id) fail('ID do agendamento é obrigatório.', 422);
            $ok = $ag->excluir_agendamentos($id);
            if (!$ok) fail('Agendamento não encontrado.', 404);
            respond(['sucesso' => true], 200);

        default:
            fail('Método não suportado.', 405);
    }

} catch (PDOException $e) {
    error_log('PDOException api_agendamentos: '.$e->getMessage());
    fail('Erro interno no banco de dados.', 500);
} catch (Throwable $e) {
    error_log('Throwable api_agendamentos: '.$e->getMessage());
    fail('Erro interno no servidor.', 500);
}
