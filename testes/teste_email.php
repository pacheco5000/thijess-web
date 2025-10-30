<?php
require_once './controller/PHPMailer.class.php';
require_once './controller/SMTP.class.php';

// Cria o objeto
$mail = new PHPMailer();

// Configuração básica
$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->SMTPSecure = 'tls';
$mail->Port = 587;

// Autenticação (com senha de app)
$mail->Username = 'crmthijesssystem@gmail.com';
$mail->Password = 'dysc ewdd zudt bqqc';

// Remetente e destinatário
$mail->setFrom('crmthijesssystem@gmail.com', 'CRM ThiJess - Teste SMTP');
$mail->addAddress('tdossantoslimapacheco@gmail.com', '  Tiago'); // <- Troque pelo seu e-mail real para receber

// Conteúdo do e-mail
$mail->isHTML(true);
$mail->Subject = '✅ Teste de Envio de E-mail com PHPMailer';
$mail->Body    = '<h3>Olá, ThiJess está funcionando!</h3><p>Este é um <strong>teste de envio</strong> com Gmail + PHPMailer.</p>';
$mail->AltBody = 'Olá, ThiJess está funcionando! Este é um teste de envio com Gmail + PHPMailer.';

// Tenta enviar
if ($mail->send()) {
    echo "✅ E-mail enviado com sucesso!";
} else {
    echo "❌ Falha ao enviar e-mail: " . $mail->ErrorInfo;
}
?>

