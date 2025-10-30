<?php
/**
 * controller/WebhookController.class.php
 * - GET  /webhook/whatsapp  -> verificação do webhook (challenge)
 * - POST /webhook/whatsapp  -> eventos de mensagens/status
 */
class WebhookController
{
    /** Verificação inicial do webhook feita pela Meta */
    public function verify(): void
    {
        $mode      = $_GET['hub_mode']         ?? $_GET['hub.mode']         ?? null;
        $token     = $_GET['hub_verify_token'] ?? $_GET['hub.verify_token'] ?? null;
        $challenge = $_GET['hub_challenge']    ?? $_GET['hub.challenge']    ?? null;

        if ($mode === 'subscribe' && $token === (defined('WHATSAPP_VERIFY_TOKEN') ? WHATSAPP_VERIFY_TOKEN : getenv('WHATSAPP_VERIFY_TOKEN'))) {
            header('Content-Type: text/plain; charset=utf-8');
            http_response_code(200);
            echo $challenge;
        } else {
            http_response_code(403);
            echo 'forbidden';
        }
        exit;
    }

    /** Recebe eventos do WhatsApp (mensagens, status de entrega, etc.) */
    public function receive(): void
    {
        $rawBody = file_get_contents('php://input') ?: '';
        $sigHdr  = $_SERVER['HTTP_X_HUB_SIGNATURE_256'] ?? null;

        // (Opcional, mas recomendado em prod) valida a assinatura do webhook
        $wa = new WhatsAppService();
        if ($sigHdr && !$wa->isValidSignature($rawBody, $sigHdr)) {
            http_response_code(401);
            echo 'invalid signature';
            return;
        }

        $payload = json_decode($rawBody, true);
        if (!is_array($payload)) {
            http_response_code(400);
            echo 'invalid json';
            return;
        }

        // A estrutura típica vem em entry[0].changes[0].value
        $entries = $payload['entry'] ?? [];
        foreach ($entries as $entry) {
            $changes = $entry['changes'] ?? [];
            foreach ($changes as $change) {
                $value = $change['value'] ?? [];

                // 1) Mensagens recebidas do usuário
                if (!empty($value['messages'])) {
                    $this->handleIncomingMessages($value['messages'], $wa);
                }

                // 2) Status de mensagens enviadas por nós (sent, delivered, read, failed)
                if (!empty($value['statuses'])) {
                    $this->handleStatuses($value['statuses']);
                }
            }
        }

        // Sempre responder 200 para evitar retries infinitos da Meta
        http_response_code(200);
        echo 'OK';
        exit;
    }

    /* ========= Handlers ========= */

    /** Trata mensagens recebidas */
    private function handleIncomingMessages(array $messages, WhatsAppService $wa): void
    {
        foreach ($messages as $msg) {
            $from = $msg['from'] ?? null;     // E164 (ex.: 55DDDNNNNNNN)
            $type = $msg['type'] ?? null;

            // Extrai texto independentemente do tipo (text/button/interactive)
            $text = null;
            if ($type === 'text') {
                $text = $msg['text']['body'] ?? '';
            } elseif ($type === 'button') {
                $text = $msg['button']['text'] ?? '';
            } elseif ($type === 'interactive') {
                $text = $msg['interactive']['button_reply']['title']
                    ?? $msg['interactive']['list_reply']['title']
                    ?? '';
            } elseif ($type === 'image') {
                $text = '[imagem recebida]';
            } elseif ($type === 'audio') {
                $text = '[áudio recebido]';
            } elseif ($type === 'document') {
                $text = '[documento recebido]';
            }

            // TODO: aqui você chama seu Chatbot.class.php / lógica de negócio
            // Exemplo simples: auto-reply (comente se não quiser)
            if ($from) {
                try {
                    $wa->sendText($from, "Recebi: " . ($text ?? $type ?? 'mensagem'));
                } catch (Exception $e) {
                    error_log('[WA] sendText error: ' . $e->getMessage());
                }
            }

            // (Opcional) gravar em log/banco
            // error_log('[WA] INCOMING: ' . json_encode($msg, JSON_UNESCAPED_UNICODE));
        }
    }

    /** Trata callbacks de status das mensagens que seu sistema enviou */
    private function handleStatuses(array $statuses): void
    {
        foreach ($statuses as $st) {
            $id        = $st['id'] ?? null;                 // message_id
            $status    = $st['status'] ?? null;             // sent, delivered, read, failed, etc.
            $timestamp = $st['timestamp'] ?? null;
            $recipient = $st['recipient_id'] ?? null;
            $errors    = $st['errors'] ?? [];

            // TODO: Atualizar tabela de envios no BD (Transacoes/Relatorios)
            // Exemplo de log:
            // error_log('[WA] STATUS: ' . json_encode($st, JSON_UNESCAPED_UNICODE));

            // Se quiser tratar falhas especificamente:
            if ($status === 'failed' && !empty($errors)) {
                // error_log('[WA] FAILED: ' . json_encode($errors, JSON_UNESCAPED_UNICODE));
            }
        }
    }
}
