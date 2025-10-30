<?php
session_start();
require_once __DIR__ . '/../autoload.php';
require_once __DIR__ . '/../controller/Controller.class.php';

$chatbot = new Chatbot();

// Conversas existentes
$conversas = $chatbot->listarConversas();

// Seleciona automaticamente a mais recente se nenhum número foi escolhido
$numeroSelecionado = $_GET['numero'] ?? ($conversas[0]['numero_telefone'] ?? null);
$mensagens = $numeroSelecionado ? $chatbot->carregarConversa($numeroSelecionado) : [];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teste Chatbot (Twilio)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .chat-container { height: 350px; overflow-y: auto; background: #fff; border-radius: 8px; padding: 15px; }
        .msg-sistema { background: #dcf8c6; padding: 8px 12px; border-radius: 12px; margin-bottom: 10px; max-width: 70%; align-self: flex-end; }
        .msg-cliente { background: #ececec; padding: 8px 12px; border-radius: 12px; margin-bottom: 10px; max-width: 70%; align-self: flex-start; }
    </style>
</head>
<body class="bg-gray-100">

<div class="container mt-5">
    <h3 class="text-center mb-4">Teste de Chatbot (Twilio)</h3>
    <div class="row">
        <!-- Lista de conversas -->
        <div class="col-md-4">
            <h5>Conversas</h5>
            <ul class="list-group mb-3">
                <?php foreach ($conversas as $c): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center <?= ($c['numero_telefone'] == $numeroSelecionado) ? 'active' : '' ?>">
                        <a href="?numero=<?= $c['numero_telefone'] ?>" class="text-decoration-none <?= ($c['numero_telefone'] == $numeroSelecionado) ? 'text-white' : '' ?>">
                            <?= $c['numero_telefone'] ?>
                        </a>
                        <span class="badge bg-secondary"><?= substr($c['ultima_mensagem'], 0, 15) ?>...</span>
                    </li>
                <?php endforeach; ?>
            </ul>

            <!-- Novo contato -->
            <form method="GET" class="input-group">
                <input type="text" name="numero" class="form-control" placeholder="Novo número (DDI+DDD+Num)" required>
                <button class="btn btn-success">Iniciar</button>
            </form>
        </div>

        <!-- Histórico e envio -->
        <div class="col-md-8">
            <h5>Histórico de Mensagens (<?= $numeroSelecionado ?? 'Nenhum' ?>)</h5>
            <div id="chat" class="chat-container d-flex flex-column mb-3">
                <?php foreach ($mensagens as $m): ?>
                    <div class="<?= $m['origem'] === 'sistema' ? 'msg-sistema align-self-end' : 'msg-cliente align-self-start' ?>">
                        <?= htmlspecialchars($m['mensagem']) ?>
                        <br><small class="text-muted"><?= $m['data_envio'] ?> (<?= $m['status'] ?>)</small>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($numeroSelecionado): ?>
            <!-- Formulário para enviar mensagem -->
            <form id="formChat" method="POST" class="d-flex">
                <input type="hidden" name="numero" value="<?= $numeroSelecionado ?>">
                <input type="text" name="mensagem" id="mensagem" class="form-control me-2" placeholder="Digite sua mensagem..." required>
                <button class="btn btn-primary">Enviar</button>
            </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Envio via AJAX
$('#formChat').on('submit', function(e) {
    e.preventDefault();
    $.post('../controller/Controller.class.php?action=enviarMensagemChat', $(this).serialize(), function(resp) {
        carregarChat(); // Atualiza após envio
        $('#mensagem').val('');
    }, 'json');
});

// Atualização automática do chat
function carregarChat() {
    $.get(window.location.href, function(data) {
        const html = $(data).find('#chat').html();
        $('#chat').html(html);
        $('#chat').scrollTop($('#chat')[0].scrollHeight); // rola para o fim
    });
}

setInterval(carregarChat, 5000); // Atualiza a cada 5s
</script>

</body>
</html>
