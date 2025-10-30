<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Simulação de login
$senhaDigitada = "123456";
$hashDoBanco = '$2y$10$f7fhrQDIOHU2e5gIoZ.yR.2bH85j/ygN0cAsHtbThmsk..TIOlggC';


// Teste direto
echo "<h3>Teste de senha com password_verify</h3>";
echo "Senha digitada: <b>$senhaDigitada</b><br>";
echo "Hash esperada: <b>$hashDoBanco</b><br><br>";

if (password_verify($senhaDigitada, $hashDoBanco)) {
    echo "<p style='color: green;'>✅ SENHA VERIFICADA COM SUCESSO!</p>";
} else {
    echo "<p style='color: red;'>❌ SENHA INCORRETA!</p>";
}
