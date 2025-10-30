<?php
require_once __DIR__ . '/../autoload.php';

// Busca as mensagens do banco
try {
    $db = (new Conexao())->conectar();
    $sql = "SELECT numero_telefone, mensagem, origem, data_envio, status, sid_twilio 
            FROM tb_chat_mensagens
            ORDER BY data_envio DESC";
    $query = $db->prepare($sql);
    $query->execute();
    $mensagens = $query->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erro ao consultar mensagens: " . $e->getMessage());
}

// Lê os logs de debug (Controller e send.php)
$logChatFile = __DIR__ . '/../logs_chat.txt';
$logChatContent = file_exists($logChatFile) ? file_get_contents($logChatFile) : "Nenhum log de envio encontrado.";

// Lê os logs do webhook (Twilio)
$logWebhookFile = __DIR__ . '/../api/whatsapp/status_debug.log';
$logWebhookContent = file_exists($logWebhookFile) ? file_get_contents($logWebhookFile) : "Nenhum log de webhook recebido.";
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Debug Completo - CRM ThiJess</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <style>
        pre {
            background: #222;
            color: #0f0;
            padding: 10px;
            height: 300px;
            overflow-y: scroll;
        }
    </style>
</head>
<body class="bg-light p-4">

<div class="container-fluid">
    <h2 class="mb-4">Painel de Debug Completo (ThiJess - Twilio)</h2>
    <p class="text-muted">Atualiza automaticamente a cada 5 segundos</p>

    <div class="row">
        <!-- Mensagens do banco -->
        <div class="col-lg-6">
            <h4>Mensagens no Banco</h4>
            <table class="table table-striped table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Telefone</th>
                        <th>Mensagem</th>
                        <th>Origem</th>
                        <th>Data/Hora</th>
                        <th>Status</th>
                        <th>SID Twilio</th>
                    </tr>
                </thead>
                <tbody id="tabelaMensagens">
                    <?php foreach ($mensagens as $m): ?>
                        <tr>
                            <td><?= $m['numero_telefone'] ?></td>
                            <td><?= htmlspecialchars($m['mensagem']) ?></td>
                            <td><?= ucfirst($m['origem']) ?></td>
                            <td><?= $m['data_envio'] ?></td>
                            <td>
                                <?php
                                $badge = match ($m['status']) {
                                    'pendente' => 'warning',
                                    'enviado' => 'primary',
                                    'lido' => 'success',
                                    'erro' => 'danger',
                                    default => 'secondary'
                                };
                                ?>
                                <span class="badge bg-<?= $badge ?>"><?= $m['status'] ?></span>
                            </td>
                            <td><?= $m['sid_twilio'] ?: '<span class="text-muted">-</span>' ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Logs de envio -->
        <div class="col-lg-3">
            <h4>Logs (Controller & send.php)</h4>
            <pre id="painelEnvio"><?= htmlspecialchars($logChatContent) ?></pre>
        </div>

        <!-- Logs do webhook -->
        <div class="col-lg-3">
            <h4>Logs (Webhook Twilio)</h4>
            <pre id="painelWebhook"><?= htmlspecialchars($logWebhookContent) ?></pre>
        </div>
    </div>
</div>

<script>
// Atualiza os dados a cada 5 segundos
setInterval(() => {
    $.get(window.location.href, function(html) {
        $('#tabelaMensagens').html($(html).find('#tabelaMensagens').html());
        $('#painelEnvio').html($(html).find('#painelEnvio').html());
        $('#painelWebhook').html($(html).find('#painelWebhook').html());
        $('#painelEnvio, #painelWebhook').each(function() {
            this.scrollTop = this.scrollHeight; // rola até o fim
        });
    });
}, 5000);
</script>

</body>
</html>
