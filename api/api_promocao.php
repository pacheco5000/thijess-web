<?php
require_once __DIR__ . '/api_bootstrap.php';
require_once dirname(__DIR__) . '/autoload.php';

$method = $_SERVER['REQUEST_METHOD'];
$body   = in_array($method, ['POST','PUT','DELETE']) ? getJsonBody() : [];

try {
    $promo = new Promocoes();

    switch ($method) {

        // -----------------------------------------------------------
        // GET
        // - ?id=XX    : retorna promoção específica (filtra por id)
        // - ?nome=XXX : busca por nome (LIKE no model)
        // - sem params: lista todas (passa '' pro model)
        // -----------------------------------------------------------
        case 'GET':
            $id   = isset($_GET['id'])   ? trim($_GET['id'])   : null;
            $nome = isset($_GET['nome']) ? trim($_GET['nome']) : '';

            if ($id !== null && $id !== '') {
                // Se não houver "consultarPromocaoPorId", usamos a busca por nome + filtro (mesmo padrão dos outros).
                $res = $promo->consultarPromocoesPorNome($id);
                if ($res === false) fail('Erro ao consultar promoção.', 500);

                $exato = array_values(array_filter((array)$res, fn($row) => (string)$row->id_promocao === (string)$id));
                if (empty($exato)) {
                    if (empty($res)) fail('Promoção não encontrada.', 404);
                    respond(['data' => $res], 200);
                }
                respond(['data' => $exato], 200);
            }

            $lista = $promo->consultarPromocoesPorNome($nome);
            if ($lista === false) fail('Erro ao consultar promoções.', 500);
            respond(['data' => $lista], 200);

        // -----------------------------------------------------------
        // POST -> inserir_promocao($nome,$descricao,$desconto_percentual,$data_inicio,$data_fim)
        // Body:
        // { "nome","descricao","desconto_percentual","data_inicio","data_fim" }
        // -----------------------------------------------------------
        case 'POST':
            foreach (['nome','descricao','desconto_percentual','data_inicio','data_fim'] as $c) {
                if (!isset($body[$c]) || $body[$c] === '') {
                    fail("Campo obrigatório ausente: $c", 422);
                }
            }

            // Normalizações/validações
            $pct   = (float)str_replace(',', '.', (string)$body['desconto_percentual']);
            $dtIni = (string)$body['data_inicio']; // YYYY-MM-DD
            $dtFim = (string)$body['data_fim'];

            if ($pct < 0 || $pct > 100) {
                fail('desconto_percentual deve estar entre 0 e 100.', 422);
            }
            if (strlen($dtIni) !== 10 || strlen($dtFim) !== 10 || $dtIni > $dtFim) {
                fail('Intervalo de datas inválido (verifique data_inicio e data_fim).', 422);
            }

            $novoId = $promo->inserir_promocao(
                (string)$body['nome'],
                (string)$body['descricao'],
                (string)$pct,
                $dtIni,
                $dtFim
            );
            if ($novoId === false) fail('Não foi possível criar a promoção.', 500);

            respond(['sucesso' => true, 'id' => (int)$novoId], 201);

        // -----------------------------------------------------------
        // PUT -> alterar_promocao($id,$nome,$descricao,$desconto_percentual,$data_inicio,$data_fim)
        // Aceita ?id= ou body.id
        // -----------------------------------------------------------
        case 'PUT':
            $id = isset($_GET['id']) ? (int)$_GET['id'] : (int)($body['id'] ?? 0);
            if (!$id) fail('ID da promoção é obrigatório.', 422);

            foreach (['nome','descricao','desconto_percentual','data_inicio','data_fim'] as $c) {
                if (!isset($body[$c]) || $body[$c] === '') {
                    fail("Campo obrigatório ausente para atualização: $c", 422);
                }
            }

            $pct   = (float)str_replace(',', '.', (string)$body['desconto_percentual']);
            $dtIni = (string)$body['data_inicio'];
            $dtFim = (string)$body['data_fim'];

            if ($pct < 0 || $pct > 100) {
                fail('desconto_percentual deve estar entre 0 e 100.', 422);
            }
            if (strlen($dtIni) !== 10 || strlen($dtFim) !== 10 || $dtIni > $dtFim) {
                fail('Intervalo de datas inválido (verifique data_inicio e data_fim).', 422);
            }

            $ok = $promo->alterar_promocao(
                $id,
                (string)$body['nome'],
                (string)$body['descricao'],
                (string)$pct,
                $dtIni,
                $dtFim
            );
            if (!$ok) fail('Promoção não encontrada ou não alterada.', 404);

            respond(['sucesso' => true], 200);

        // -----------------------------------------------------------
        // DELETE -> excluir_promocao($id)
        // Aceita ?id= ou body.id
        // -----------------------------------------------------------
        case 'DELETE':
            $id = isset($_GET['id']) ? (int)$_GET['id'] : (int)($body['id'] ?? 0);
            if (!$id) fail('ID da promoção é obrigatório.', 422);

            $ok = $promo->excluir_promocao($id);
            if (!$ok) fail('Promoção não encontrada.', 404);

            respond(['sucesso' => true], 200);

        default:
            fail('Método não suportado.', 405);
    }

} catch (PDOException $e) {
    error_log('PDOException api_promocao: '.$e->getMessage());
    fail('Erro interno no banco de dados.', 500);
} catch (Throwable $e) {
    error_log('Throwable api_promocao: '.$e->getMessage());
    fail('Erro interno no servidor.', 500);
}
