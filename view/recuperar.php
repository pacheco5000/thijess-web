<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Senha | THIJESS CRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="css/styles.css">
</head>
<body class="min-h-screen relative overflow-hidden bg-gray-900">
    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat z-0"
        style="background-image: url('../assets/img/background.jpeg')">
        <div class="absolute inset-0 bg-black/50"></div>
    </div>

    <div class="relative z-10 flex items-center justify-center min-h-screen p-4">
        <div class="w-full max-w-sm p-6 bg-white/90 backdrop-blur-lg rounded-3xl shadow-2xl">
            <div class="flex justify-center mb-6">
                <img src="../assets/img/logo.gif" alt="Logo ThiJess"
                    class="w-32 h-32 rounded-full object-cover border-4 border-indigo-500 shadow-lg">
            </div>

            <h2 class="text-center text-lg text-violet-700 font-bold mb-4">Recuperar Senha</h2>

           <form method="post" action="/Thijess/index.php">

                <div class="mb-4">
                    <label class="block text-violet-700 text-sm font-bold mb-2" for="email">
                        E-mail cadastrado
                    </label>
                    <input type="email" id="email" name="email" placeholder="Digite seu e-mail"
                        class="w-full p-3 border border-violet-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
                </div>

                <button type="submit" name="recuperar_senha" value="recuperar_senha"
                        class="w-full bg-violet-500 text-white p-3 rounded-lg hover:bg-violet-600 transition duration-300">
                    Enviar link de recuperação
                </button>
            </form>

            <div class="text-center mt-4">
                <a href="login.php" class="text-indigo-500 hover:underline">← Voltar para o login</a>
            </div>
        </div>
    </div>
</body>
</html>
