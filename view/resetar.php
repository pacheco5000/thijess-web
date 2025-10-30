<?php
$token = $_GET['token'] ?? '';
if (empty($token)) {
 echo "<script>alert('Token inválido ou expirado!'); window.location.href='../login.php';</script>";

    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Redefinir Senha | CRM ThiJess</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-900 text-white flex items-center justify-center min-h-screen">

<div class="bg-white text-gray-800 p-8 rounded-xl shadow-lg w-full max-w-sm">
    <h2 class="text-xl font-bold text-center text-purple-700 mb-6">Redefinir Senha</h2>
    <form action="../index.php" method="POST">
        <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

        <div class="mb-4">
            <label for="nova_senha" class="block mb-1 font-medium">Nova Senha</label>
            <input type="password" name="nova_senha" required
                   class="w-full px-4 py-2 rounded border border-purple-300 focus:ring-2 focus:ring-purple-600">
        </div>

        <div class="mb-6">
            <label for="confirmar_senha" class="block mb-1 font-medium">Confirmar Senha</label>
            <input type="password" name="confirmar_senha" required
                   class="w-full px-4 py-2 rounded border border-purple-300 focus:ring-2 focus:ring-purple-600">
        </div>

        <button type="submit" name="redefinir_senha"
                class="w-full bg-purple-700 hover:bg-purple-800 text-white font-semibold py-2 px-4 rounded transition">
            Atualizar Senha
        </button>
    </form>
</div>

</body>
</html>
