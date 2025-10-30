<?php
// === Cabeçalhos JSON + CORS ===
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Authorization, Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
  http_response_code(204); exit;
}

// === Erros (ajuste por ambiente) ===
// Produção:
// error_reporting(0); ini_set('display_errors', 0);
// Dev:
error_reporting(E_ALL & ~E_NOTICE);
ini_set('display_errors', 0);

// === Dependências do projeto ===
require_once __DIR__ . '/autoload.php'; // traz Conexao.class.php

// === Config JWT/Refresh ===
const AUTH_SECRET   = 'troque-por-uma-chave-bem-grande-e-secreta'; // .env
const AUTH_ISS      = 'thijess-crm';
const ACCESS_TTL    = 3600;          // 1h
const REFRESH_TTL   = 60 * 60 * 24 * 30; // 30d

// === Helpers base ===
function respond($data, int $code=200){ http_response_code($code); echo json_encode($data, JSON_UNESCAPED_UNICODE); exit; }
function fail($msg, int $code=400, $extra=[]){ respond(array_merge(['erro'=>$msg],$extra), $code); }
function getJsonBody(){ $raw=file_get_contents('php://input'); $j=json_decode($raw,true); return is_array($j)?$j:[]; }
function base64url_encode($data){ return rtrim(strtr(base64_encode($data), '+/', '-_'), '='); }
function base64url_decode($data){ return base64_decode(strtr($data, '-_', '+/')); }

// === JWT minimalista (HS256) ===
function jwt_sign(array $payload, $ttl=ACCESS_TTL){
  $now = time();
  $payload = array_merge([
    'iss'=>AUTH_ISS,
    'iat'=>$now,
    'exp'=>$now + $ttl,
  ], $payload);
  $header  = ['typ'=>'JWT','alg'=>'HS256'];
  $h = base64url_encode(json_encode($header));
  $p = base64url_encode(json_encode($payload));
  $sig = hash_hmac('sha256', "$h.$p", AUTH_SECRET, true);
  $s = base64url_encode($sig);
  return "$h.$p.$s";
}
function jwt_verify($token){
  $parts = explode('.', $token);
  if(count($parts)!==3) return [false,null];
  [$h,$p,$s] = $parts;
  $sig = base64url_decode($s);
  $check = hash_hmac('sha256', "$h.$p", AUTH_SECRET, true);
  if(!hash_equals($check,$sig)) return [false,null];
  $payload = json_decode(base64url_decode($p), true);
  if(!$payload || !isset($payload['exp']) || time()>$payload['exp']) return [false,null];
  return [true,$payload];
}

// === DB helper (usa Conexao do projeto) ===
function db(){
  $cx = new Conexao();
  return $cx->conectar();
}

// === Busca usuário por e-mail (AJUSTE os campos da sua tabela) ===
function findUserByEmail($email){
  // Ex.: tb_usuario: id_Usuario, nome, email, senha_hash, status, perfil, id_Cliente, id_Funcionario
  $sql = "SELECT id_Usuario, nome, email, senha AS senha_hash, status, perfil, id_Cliente, id_Funcionario
          FROM tb_usuario
          WHERE email = :email
          LIMIT 1";
  $pdo = db();
  $st = $pdo->prepare($sql);
  $st->bindValue(':email',$email);
  $st->execute();
  return $st->fetch(PDO::FETCH_ASSOC) ?: null;
}

// (Opcional) Atualiza último login
function touchLastLogin($id){
  try{
    $pdo = db();
    $pdo->prepare("UPDATE tb_usuario SET ultimo_login = NOW() WHERE id_Usuario = :id")
        ->execute([':id'=>$id]);
  }catch(Exception $e){ /* silencioso */ }
}

// === Extrai Bearer do Authorization ===
function getBearer(){
  $headers = function_exists('getallheaders') ? getallheaders() : [];
  foreach ($headers as $k=>$v){
    if (strtolower($k)==='authorization'){ $auth=$v; break; }
  }
  $auth = $auth ?? ($_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? null);
  if(!$auth) return null;
  if(preg_match('/Bearer\s+(\S+)/i',$auth,$m)) return $m[1];
  return null;
}

// === Router simples ===
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];
$body = in_array($method,['POST']) ? getJsonBody() : [];

try {
  // /login --------------------------------------------------------
  if ($method==='POST' && preg_match('#/api_auth\.php/?(login)?$#',$path)){
    $email = trim($body['email'] ?? '');
    $senha = (string)($body['senha'] ?? '');
    if($email==='' || $senha==='') fail('Email e senha são obrigatórios.', 422);

    $user = findUserByEmail($email);
    if(!$user) fail('Credenciais inválidas.', 401);

    // AJUSTE: se a coluna de senha já estiver hash (password_hash), use password_verify
    if (!password_verify($senha, $user['senha_hash'])) {
      // Se ainda usa senha em texto plano (não recomendado), troque pela verificação adequada.
      fail('Credenciais inválidas.', 401);
    }

    if (isset($user['status']) && strtolower($user['status'])!=='ativo'){
      fail('Usuário inativo.', 403);
    }

    // Cria tokens
    $access_token = jwt_sign([
      'sub'    => (int)$user['id_Usuario'],
      'email'  => $user['email'],
      'perfil' => $user['perfil'] ?? null,
    ], ACCESS_TTL);

    $refresh_token = jwt_sign([
      'sub'   => (int)$user['id_Usuario'],
      'scope' => 'refresh',
    ], REFRESH_TTL);

    touchLastLogin((int)$user['id_Usuario']);

    // Monta objeto leve de usuário p/ o app
    $userData = [
      'id'              => (int)$user['id_Usuario'],
      'nome'            => $user['nome'],
      'email'           => $user['email'],
      'perfil'          => $user['perfil'] ?? null,
      'id_cliente'      => isset($user['id_Cliente']) ? (int)$user['id_Cliente'] : null,
      'id_funcionario'  => isset($user['id_Funcionario']) ? (int)$user['id_Funcionario'] : null,
    ];

    respond([
      'access_token'  => $access_token,
      'expires_in'    => ACCESS_TTL,
      'refresh_token' => $refresh_token,
      'token_type'    => 'Bearer',
      'user'          => $userData
    ], 200);
  }

  // /me -----------------------------------------------------------
  if ($method==='GET' && preg_match('#/api_auth\.php/me$#',$path)){
    $token = getBearer();
    if(!$token) fail('Token ausente.', 401);
    [$ok,$payload] = jwt_verify($token);
    if(!$ok) fail('Token inválido ou expirado.', 401);
    // Retorna informações básicas do usuário
    $id = (int)($payload['sub'] ?? 0);
    if(!$id) fail('Token inválido.', 401);

    // Recarrega usuário (opcional)
    $pdo = db();
    $st = $pdo->prepare("SELECT id_Usuario, nome, email, perfil FROM tb_usuario WHERE id_Usuario = :id LIMIT 1");
    $st->execute([':id'=>$id]);
    $u = $st->fetch(PDO::FETCH_ASSOC);
    if(!$u) fail('Usuário não encontrado.', 404);

    respond(['user'=>[
      'id'=>(int)$u['id_Usuario'],
      'nome'=>$u['nome'],
      'email'=>$u['email'],
      'perfil'=>$u['perfil'] ?? null
    ]], 200);
  }

  // /refresh ------------------------------------------------------
  if ($method==='POST' && preg_match('#/api_auth\.php/refresh$#',$path)){
    $refresh = (string)($body['refresh_token'] ?? '');
    if($refresh==='') fail('refresh_token é obrigatório.', 422);
    [$ok,$payload] = jwt_verify($refresh);
    if(!$ok || ($payload['scope'] ?? '')!=='refresh') fail('Refresh token inválido.', 401);

    $userId = (int)$payload['sub'];
    // (opcional) validar usuário ativo no DB
    $pdo = db();
    $st = $pdo->prepare("SELECT id_Usuario, email, perfil FROM tb_usuario WHERE id_Usuario = :id LIMIT 1");
    $st->execute([':id'=>$userId]);
    $usr = $st->fetch(PDO::FETCH_ASSOC);
    if(!$usr) fail('Usuário não encontrado.', 404);

    $newAccess = jwt_sign([
      'sub'    => (int)$usr['id_Usuario'],
      'email'  => $usr['email'],
      'perfil' => $usr['perfil'] ?? null,
    ], ACCESS_TTL);

    respond(['access_token'=>$newAccess, 'expires_in'=>ACCESS_TTL, 'token_type'=>'Bearer'], 200);
  }

  // /logout -------------------------------------------------------
  if ($method==='POST' && preg_match('#/api_auth\.php/logout$#',$path)){
    // Se quiser implementar lista de revogação de refresh tokens, faça aqui.
    respond(['ok'=>true], 200);
  }

  // Rota desconhecida
  fail('Rota não encontrada.', 404);

} catch (PDOException $e){
  error_log('PDOException api_auth: '.$e->getMessage());
  fail('Erro interno no banco de dados.', 500);
} catch (Throwable $e){
  error_log('Throwable api_auth: '.$e->getMessage());
  fail('Erro interno no servidor.', 500);
}
