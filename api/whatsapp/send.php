<?php
require_once __DIR__ . '/../../controller/WhatsAppController.class.php';
header('Content-Type: application/json; charset=utf-8');

$numero   = preg_replace('/\D+/', '', $_POST['numero'] ?? '');
$mensagem = $_POST['mensagem'] ?? '';

if (!$numero || $mensagem === '') {
  echo json_encode(['ok'=>false,'erro'=>'numero_e_mensagem_obrigatorios']);
  exit;
}

try {
  $wa  = new WhatsAppController();
  $res = $wa->sendText($numero, $mensagem, null);

  // normaliza possíveis chaves
  $sid = $res['messages'][0]['id'] ?? $res['id_whats'] ?? $res['message_id'] ?? null;

  echo json_encode([
    'ok'         => empty($res['error']),
    'message_id' => $sid,
    'meta'       => $res
  ], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
  http_response_code(500);
  echo json_encode(['ok'=>false,'erro'=>'server_error','msg'=>$e->getMessage()]);
}
