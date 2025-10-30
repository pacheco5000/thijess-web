<?php
require __DIR__ . '/../vendor/autoload.php';

use Twilio\Rest\Client;

$sid   = getenv('TWILIO_ACCOUNT_SID');
$token = getenv('TWILIO_AUTH_TOKEN');
$from  = getenv('TWILIO_FROM_NUMBER');
$to    = getenv('TWILIO_TEST_TO_NUMBER') ?: 'whatsapp:+55XXXXXXXXXXX';
$mensagem = 'Teste do CRM ThiJess via Twilio';

if (!$sid || !$token || !$from) {
    fwrite(STDERR, "Configure TWILIO_ACCOUNT_SID, TWILIO_AUTH_TOKEN e TWILIO_FROM_NUMBER antes de executar.\n");
    exit(1);
}

$client = new Client($sid, $token);

try {
    $message = $client->messages->create($to, [
        'from' => $from,
        'body' => $mensagem
    ]);

    echo "Mensagem enviada com sucesso! SID: " . $message->sid . PHP_EOL;
} catch (Exception $e) {
    fwrite(STDERR, "Erro ao enviar: " . $e->getMessage() . PHP_EOL);
    exit(1);
}
