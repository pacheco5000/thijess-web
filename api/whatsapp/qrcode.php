<?php
header('Content-Type: application/json');

// URL do endpoint do Venom Bot que retorna o QR Code
$url = 'http://localhost:3000/qrcode';

// Usa file_get_contents para obter o conteúdo
$resposta = @file_get_contents($url);

// Se conseguir obter resposta, imprime
if ($resposta !== false) {
    echo $resposta;
} else {
    echo json_encode(['erro' => 'Não foi possível obter o QR Code. Certifique-se de que o bot está rodando.']);
}
