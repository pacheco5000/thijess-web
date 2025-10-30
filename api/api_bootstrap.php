<?php
// === Cabeçalhos JSON + CORS ===
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin', '*'); // em produção, troque '*' pelo seu domínio
header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers', 'Authorization, Content-Type');

// Pré-flight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// === Erros (ajuste por ambiente) ===
error_reporting(E_ALL & ~E_NOTICE);
ini_set('display_errors', 0); // 1 durante debug local

// === Token ===
define('API_TOKEN', '7c4a8d09ca3762af61e59520943dc26494f8941b');

// === Helpers ===
function respond($data, int $code = 200) {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
function fail($msg, int $code = 400, array $extra = []) {
    respond(array_merge(['erro' => $msg], $extra), $code);
}
function getJsonBody(): array {
    $raw = file_get_contents('php://input');
    if ($raw === '' || $raw === false) return [];
    $json = json_decode($raw, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        fail('JSON inválido no corpo da requisição.', 400, ['detalhe' => json_last_error_msg()]);
    }
    return is_array($json) ? $json : [];
}
function getAuthHeader(): ?string {
    $headers = function_exists('getallheaders') ? getallheaders() : [];
    foreach ($headers as $k => $v) if (strtolower($k) === 'authorization') return $v;
    if (!empty($_SERVER['HTTP_AUTHORIZATION'])) return $_SERVER['HTTP_AUTHORIZATION'];
    if (!empty($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) return $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
    return null;
}
function tokenValido(): bool {
    $auth = getAuthHeader();
    if ($auth && preg_match('/Bearer\s+(\S+)/i', $auth, $m)) {
        return hash_equals(API_TOKEN, $m[1]);
    }
    // DEV opcional: ?token=...
    if (isset($_GET['token']) && hash_equals(API_TOKEN, $_GET['token'])) return true;
    return false;
}

// === Autenticação ANTES de carregar models/db ===
if (!tokenValido()) {
    fail('Token inválido ou ausente.', 401);
}
