<?php
// webhook_meta.php
// WhatsApp Cloud API (Meta) - Webhook completo

error_reporting(~E_ALL & ~E_NOTICE & ~E_WARNING);

// ---- AutoLoad / Bootstrap do seu projeto ----
require __DIR__ . '/../../autoload.php';

// ========== Helpers ==========

/**
 * Lê corpo bruto JSON e decodifica para array.
 */
function readJson(): array {
    $raw = file_get_contents('php://input');
    file_put_contents(__DIR__ . '/webhook_meta.log', date('Y-m-d H:i:s') . " - RAW: {$raw}\n", FILE_APPEND);
    $payload = json_decode($raw, true);
    return is_array($payload) ? $payload : [];
}

/**
 * Valida assinatura X-Hub-Signature-256 (opcional, recomendado em prod).
 */
function validateSignature(): bool {
    $appSecret = getenv('META_APP_SECRET') ?: '';
    if (!$appSecret) return true; // Se não configurado, pula validação.

    $sigHeader = $_SERVER['HTTP_X_HUB_SIGNATURE_256'] ?? '';
    if (!$sigHeader || stripos($sigHeader, 'sha256=') !== 0) return false;

    $raw = file_get_contents('php://input');
    $expected = 'sha256=' . hash_hmac('sha256', $raw, $appSecret);
    return hash_equals($expected, $sigHeader);
}

/**
 * Baixa mídia da Cloud API (2 passos): obter URL e depois baixar binário.
 * Retorna caminho local salvo ou null se não baixar.
 */
function baixarMidiaMeta(string $mediaId): ?string {
    $token = getenv('META_ACCESS_TOKEN') ?: '';
    if (!$token) return null;

    // 1) Obter URL da mídia
    $metaUrl = "https://graph.facebook.com/v20.0/{$mediaId}";
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $metaUrl,
        CURLOPT_HTTPHEADER => ["Authorization: Bearer {$token}"],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
    ]);
    $resp = curl_exec($ch);
    $err  = curl_error($ch);
    curl_close($ch);
    if ($err || !$resp) return null;

    $info = json_decode($resp, true);
    $url  = $info['url'] ?? null;
    if (!$url) return null;

    // 2) Baixar binário
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_HTTPHEADER => ["Authorization: Bearer {$token}"],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 60,
    ]);
    $bin = curl_exec($ch);
    $err = curl_error($ch);
    curl_close($ch);
    if ($err || !$bin) return null;

    // Salvar localmente (ajuste o diretório conforme seu projeto)
    $dir = __DIR__ . '/midias';
    if (!is_dir($dir)) @mkdir($dir, 0775, true);

    $nome = 'wa_' . $mediaId . '_' . time() . '.bin';
    $path = $dir . '/' . $nome;
    if (@file_put_contents($path, $bin) !== false) {
        return $path;
    }
    return null;
}

/**
 * Helper seguro para pegar um valor profundamente no array.
 */
function aget(array $arr, string $path, $default = null) {
    $keys = explode('.', $path);
    foreach ($keys as $k) {
        if (!is_array($arr) || !array_key_exists($k, $arr)) return $default;
        $arr = $arr[$k];
    }
    return $arr;
}

// ========== Fluxo do Webhook ==========

// 1) VERIFICAÇÃO (GET)
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $verifyToken = getenv('META_VERIFY_TOKEN') ?: 'troque_este_token';
    $mode       = $_GET['hub_mode'] ?? $_GET['hub.mode'] ?? null;
    $token      = $_GET['hub_verify_token'] ?? $_GET['hub.verify_token'] ?? null;
    $challenge  = $_GET['hub_challenge'] ?? $_GET['hub.challenge'] ?? null;

    if ($mode === 'subscribe' && $token === $verifyToken) {
        http_response_code(200);
        echo $challenge;
    } else {
        http_response_code(403);
        echo 'Forbidden';
    }
    exit;
}

// 2) MENSAGENS / STATUS (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Method Not Allowed';
    exit;
}

// (Opcional) validar assinatura
if (!validateSignature()) {
    http_response_code(403);
    echo 'Invalid Signature';
    exit;
}

$payload = readJson();
if (!$payload) {
    http_response_code(200);
    echo 'ok';
    exit;
}

try {
    $chatbot = new Chatbot(); // sua classe já usada no projeto

    // O payload pode conter múltiplas entradas/alterações
    $entries = $payload['entry'] ?? [];
    foreach ($entries as $entry) {
        $changes = $entry['changes'] ?? [];
        foreach ($changes as $change) {
            $value = $change['value'] ?? [];

            // ---- STATUS de mensagens (delivered, read, failed) ----
            if (!empty($value['statuses'])) {
                foreach ($value['statuses'] as $st) {
                    $msgId  = $st['id']     ?? null;
                    $status = $st['status'] ?? null; // delivered | read | failed | sent
                    // timestamps, errors, etc.
                    if ($msgId && $status && method_exists($chatbot, 'atualizarStatus')) {
                        $timestamp = isset($st['timestamp']) ? date('Y-m-d H:i:s', (int)$st['timestamp']) : date('Y-m-d H:i:s');
                        $chatbot->atualizarStatus($msgId, $status, $timestamp);
                    }
                }
            }

            // ---- MENSAGENS recebidas ----
            if (!empty($value['messages'])) {
                foreach ($value['messages'] as $msg) {
                    $waId   = $msg['from'] ?? ''; // ex: "5511999999999"
                    $numero = preg_replace('/\D/', '', $waId);
                    $msgId  = $msg['id']   ?? null;
                    $type   = $msg['type'] ?? 'text';
                    $conteudo = '';
                    $mime = null;
                    $midiaLocal = null;

                    // Idempotência básica (se você tiver implementado)
                    if ($msgId && method_exists($chatbot, 'jaProcessado') && $chatbot->jaProcessado($msgId)) {
                        continue;
                    }

                    switch ($type) {
                        case 'text':
                            $conteudo = trim($msg['text']['body'] ?? '');
                            break;

                        case 'image':
                            // você pode guardar o ID da mídia e/ou baixar
                            $mediaId = $msg['image']['id'] ?? null;
                            $mime    = $msg['image']['mime_type'] ?? null;
                            $conteudo = $mediaId ? "[imagem] {$mediaId}" : '[imagem]';
                            // (Opcional) baixar:
                            $midiaLocal = $mediaId ? baixarMidiaMeta($mediaId) : null;
                            break;

                        case 'audio':
                            $mediaId = $msg['audio']['id'] ?? null;
                            $mime    = $msg['audio']['mime_type'] ?? null;
                            $conteudo = $mediaId ? "[áudio] {$mediaId}" : '[áudio]';
                            $midiaLocal = $mediaId ? baixarMidiaMeta($mediaId) : null;
                            break;

                        case 'document':
                            $mediaId = $msg['document']['id'] ?? null;
                            $mime    = $msg['document']['mime_type'] ?? null;
                            $fileNm  = $msg['document']['filename'] ?? '';
                            $conteudo = $mediaId ? "[documento] {$fileNm} ({$mediaId})" : '[documento]';
                            $midiaLocal = $mediaId ? baixarMidiaMeta($mediaId) : null;
                            break;

                        case 'sticker':
                            $mediaId = $msg['sticker']['id'] ?? null;
                            $conteudo = $mediaId ? "[figurinhas] {$mediaId}" : '[figurinha]';
                            $midiaLocal = $mediaId ? baixarMidiaMeta($mediaId) : null;
                            break;

                        case 'interactive':
                            // botões/listas
                            if (!empty($msg['interactive']['button_reply']['title'])) {
                                $conteudo = '[botão] ' . $msg['interactive']['button_reply']['title'];
                            } elseif (!empty($msg['interactive']['list_reply']['title'])) {
                                $conteudo = '[lista] ' . $msg['interactive']['list_reply']['title'];
                            } else {
                                $conteudo = '[interactive]';
                            }
                            break;

                        case 'reaction':
                            $conteudo = '[reação] ' . ($msg['reaction']['emoji'] ?? '');
                            break;

                        case 'location':
                            $lat = $msg['location']['latitude'] ?? '';
                            $lng = $msg['location']['longitude'] ?? '';
                            $conteudo = "[localização] {$lat},{$lng}";
                            break;

                        default:
                            $conteudo = '[tipo não tratado]';
                            break;
                    }

                    // Persistência usando sua classe Chatbot
                    if ($numero && $conteudo !== '') {
                        if (method_exists($chatbot, 'registrarMensagem')) {
                            $chatbot->registrarMensagem($numero, $conteudo, 'cliente', $msgId, 'recebido');
                        }
                        // Se baixou mídia, tenta salvar via método específico
                        if ($midiaLocal && method_exists($chatbot, 'registrarMidia')) {
                            $chatbot->registrarMidia($numero, $midiaLocal, $mime, $msgId, 'recebido');
                        } elseif ($midiaLocal) {
                            // fallback: se não houver método próprio, registra como mensagem com caminho
                            if (method_exists($chatbot, 'registrarMensagem')) {
                                $chatbot->registrarMensagem($numero, "[arquivo salvo] {$midiaLocal}", 'cliente', $msgId, 'recebido');
                            }
                        }
                    }
                }
            }
        }
    }

    http_response_code(200);
    echo 'ok';
} catch (Exception $e) {
    http_response_code(500);
    echo 'erro: ' . $e->getMessage();
}
