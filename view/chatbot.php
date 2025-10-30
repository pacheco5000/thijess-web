<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chatbot | CRM Salão de Beleza</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>

<body class="bg-gray-100">
<div class="flex min-h-screen">
    <?php $this->gerarMenu(); ?>
    <main class="flex-1 ml-64 p-6">

        <!-- Cabeçalho -->
        <div class="bg-white shadow-sm rounded-lg p-4 mb-6 flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Chat WhatsApp</h1>
                <p class="text-sm text-gray-500">Envie mensagens para qualquer número (DDI+DDD+número)</p>
            </div>
            <div class="flex gap-2">
                <input type="text" id="novoNumero" placeholder="Ex: 5511999999999" class="border rounded-lg p-2 text-sm" style="width:220px;">
                <button onclick="iniciarConversa()" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg">
                    <i class="fas fa-plus"></i> Iniciar Conversa
                </button>
                <button onclick="abrirQrCode()" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg" data-bs-toggle="modal" data-bs-target="#modalQrCode">
                    <i class="fas fa-qrcode"></i> Conectar WhatsApp
                </button>
            </div>
        </div>

        <!-- Conteúdo do Chat -->
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
            <!-- Lista de Conversas -->
            <aside class="bg-white shadow-sm rounded-lg p-4 col-span-1">
                <h2 class="text-lg font-semibold mb-4">Conversas</h2>
                <div class="space-y-3" id="conversationList">
                    <?php if (!empty($conversas)): ?>
                        <?php foreach ($conversas as $c): ?>
                            <div class="flex items-center cursor-pointer hover:bg-gray-50 p-2 rounded-lg" onclick="abrirConversa('<?= $c['numero_telefone'] ?>')">
                                <div class="w-10 h-10 bg-purple-600 text-white flex items-center justify-center rounded-full mr-3">
                                    <?= strtoupper(substr($c['numero_telefone'], -2, 1)) ?>
                                </div>
                                <div class="flex-1">
                                    <p class="font-medium"><?= $c['numero_telefone'] ?></p>
                                    <p class="text-sm text-gray-500 truncate"><?= $c['ultima_mensagem'] ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-gray-500">Nenhuma conversa registrada.</p>
                    <?php endif; ?>
                </div>
            </aside>

            <!-- Janela de Mensagens -->
            <section class="bg-white shadow-sm rounded-lg p-4 col-span-3 flex flex-col">
                <div class="flex items-center border-b pb-3 mb-3">
                    <div class="w-10 h-10 bg-purple-600 text-white flex items-center justify-center rounded-full mr-3">C</div>
                    <div>
                        <h2 class="text-lg font-semibold" id="chatNome">Selecione ou inicie uma conversa</h2>
                        <p class="text-sm text-gray-500">
                            <span class="bg-green-500 text-white rounded-full px-2 py-0.5 text-xs">WhatsApp</span>
                            <span class="ml-2" id="chatNumero"></span>
                        </p>
                    </div>
                </div>

                <div id="chatMessages" class="flex-1 flex flex-col space-y-3 p-4 mb-3 overflow-y-auto h-96 bg-gray-50 rounded-lg">
                    <p class="text-gray-400 text-center mt-20">Escolha ou inicie um contato para visualizar as mensagens.</p>
                </div>

                <div class="flex gap-2 mt-auto">
                    <textarea id="messageInput" rows="2" placeholder="Digite sua mensagem..." class="flex-1 p-2 rounded-lg border border-gray-300"></textarea>
                    <button onclick="enviarMensagemIndividual()" class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </section>
        </div>
    </main>
</div>

<!-- Modal QR -->
<div class="modal fade" id="modalQrCode" tabindex="-1" aria-labelledby="modalQrCodeLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-lg shadow">
      <div class="modal-header bg-purple-600 text-white">
        <h5 class="modal-title" id="modalQrCodeLabel">Conectar WhatsApp</h5>
        <button type="button" class="btn-close bg-light" data-bs-dismiss="modal" aria-label="Fechar"></button>
      </div>
      <div class="modal-body text-center">
        <p class="mb-3 text-gray-600">Escaneie o QR Code abaixo com o WhatsApp Web:</p>
        <div id="qrcodeContainer" class="p-2 border rounded bg-white inline-block">
          <span class="text-gray-500">Carregando QR Code...</span>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
let numeroAtual = '';

function iniciarConversa() {
    const numero = $('#novoNumero').val().trim();
    if (!numero.match(/^\d{12,13}$/)) {
        alert('Digite um número válido (DDI+DDD+Número).');
        return;
    }
    numeroAtual = numero;
    $('#chatNumero').text(`+${numero}`);
    $('#chatNome').text(`Contato ${numero.slice(-4)}`);
    $('#chatMessages').html('<p class="text-gray-400 text-center mt-20">Nova conversa iniciada.</p>');
}

function abrirConversa(numero) {
    numeroAtual = numero;
    $('#chatNumero').text(`+${numero}`);
    $('#chatNome').text(`Contato ${numero.slice(-4)}`);
    $('#chatMessages').html('<p class="text-gray-400 text-center mt-20">Carregando mensagens...</p>');

    $.post('router.php', { acao: 'carregar_conversa', numero: numero }, function(res) {
        if (res.sucesso) {
            $('#chatMessages').empty();
            res.mensagens.forEach(m => {
                const classe = m.origem === 'cliente'
                    ? 'bg-white border border-gray-200 rounded-lg p-3 self-start'
                    : 'bg-purple-600 text-white rounded-lg p-3 self-end';
                const statusLabel = m.origem === 'sistema'
                    ? `<small class="block text-gray-300 mt-1 text-right">Status: ${m.status}</small>` : '';
                $('#chatMessages').append(`
                    <div class="${classe}">
                        <p>${m.mensagem}</p>
                        <p class="text-xs text-right mt-1 text-gray-400">${m.data_envio}</p>
                        ${statusLabel}
                    </div>
                `);
            });
            $('#chatMessages').scrollTop($('#chatMessages')[0].scrollHeight);
        } else {
            $('#chatMessages').html('<p class="text-red-500 text-center">Erro ao carregar conversa.</p>');
        }
    }, 'json');
}

function enviarMensagemIndividual() {
    const mensagem = $('#messageInput').val().trim();
    if (!mensagem || !numeroAtual) {
        alert('Digite uma mensagem e selecione/inicie uma conversa.');
        return;
    }

    $.post('router.php', { acao: 'enviar_mensagem_chat', numero: numeroAtual, mensagem: mensagem }, function(res) {
        try {
            const data = JSON.parse(res);
            if (data.sucesso || data.sid) {
                abrirConversa(numeroAtual);
                $('#messageInput').val('');
            } else {
                alert('Erro ao enviar: ' + (data.erro || 'desconhecido'));
            }
        } catch (e) {
            alert('Erro inesperado ao enviar mensagem.');
        }
    });
}

function abrirQrCode() {
    $('#qrcodeContainer').html('<span class="text-gray-500">Carregando QR Code...</span>');

    $.get('api/whatsapp/qrcode.php', function(res) {
        if (res.qr) {
            $('#qrcodeContainer').html(`<img src="${res.qr}" alt="QR Code WhatsApp" class="rounded shadow"/>`);
        } else {
            $('#qrcodeContainer').html('<span class="text-danger">Erro ao carregar QR Code.</span>');
        }
    }, 'json');
}

setInterval(() => {
    if (numeroAtual) abrirConversa(numeroAtual);
}, 5000);
</script>
</body>
</html>
