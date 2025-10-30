<?php
require_once 'controller/PHPMailer/PHPMailer.class.php';
require_once 'controller/PHPMailer/SMTP.class.php';

$mail = new PHPMailer();
$mail->IsSMTP();
$mail->SMTPAuth   = true;
$mail->SMTPSecure = 'tls';
$mail->Host       = 'smtp.gmail.com';
$mail->Port       = 587;

$mail->Username   = 'crmthijesssystem@gmail.com';
$mail->Password   = 'crmthijess00'; // senha de app do Gmail

$mail->SetFrom('crmthijesssystem@gmail.com', 'ThiJess CRM');
$mail->AddAddress('crmthijesssystem@gmail.com', 'Usuário');
$mail->Subject = 'Teste de Recuperação';
$mail->MsgHTML('Este é um teste de envio de e-mail com PHPMailer');

if ($mail->Send()) {
    echo '✅ E-mail enviado com sucesso!';
} else {
    echo '❌ Erro: ' . $mail->ErrorInfo;
}
