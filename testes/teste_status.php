<?php
require_once __DIR__ . '/../autoload.php';

// Conecta ao banco e busca todas as mensagens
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
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status das Mensagens - CRM ThiJess</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
</head>
<body class="bg-light p-4">

<div class="container">
    <h2 class="mb-4">Monitor de Mensagens (ThiJess - Twilio)</h2>
    <p class="text-muted">Atualiza automaticamente a cada 5 segundos</p>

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

<script>
// Atualiza a tabela a cada 5 segundos
setInterval(() => {
    $.get(window.location.href, function(html) {
        const newTable = $(html).find('#tabelaMensagens').html();
        $('#tabelaMensagens').html(newTable);
    });
}, 5000);
</script>

</body>
</html>
