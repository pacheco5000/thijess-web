<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar | THIJESS CRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="min-h-screen relative overflow-hidden bg-gray-900">
    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat z-0" style="background-image: url('./assets/img/background.jpeg')">
        <div class="absolute inset-0 bg-black/50"></div>
    </div>

    <div class="relative z-10 flex items-center justify-center min-h-screen p-4">
        <!-- Container reduzido -->
<div class="w-full max-w-sm p-4 bg-white/90 backdrop-blur-lg rounded-3xl shadow-2xl">
    <div class="flex justify-center mb-4">
        <img src="./assets/img/logo.gif" alt="Logo ThiJess" class="w-20 h-20 rounded-full object-cover border-4 border-indigo-500 shadow-lg">
    </div>

    <h2 class="text-center text-base text-violet-700 font-bold mb-3">Criar Conta</h2>

    <form action="index.php" method="POST">
        <div class="mb-3">
            <label class="block text-violet-700 text-sm font-bold mb-1">CPF</label>
            <input type="text" id="cpf" name="cpf" placeholder="000.000.000-00"
                class="w-full p-2 border border-violet-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
        </div>

        <div class="mb-3">
            <label class="block text-violet-700 text-sm font-bold mb-1">Nome completo</label>
            <input type="text" id="nome" name="nome" placeholder="Digite seu nome"
                class="w-full p-2 border border-violet-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
        </div>

        <div class="mb-3">
            <label class="block text-violet-700 text-sm font-bold mb-1">E-mail</label>
            <input type="email" id="email" name="email" placeholder="Digite seu e-mail"
                class="w-full p-2 border border-violet-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
        </div>

        <div class="mb-3 relative">
            <label class="block text-violet-700 text-sm font-bold mb-1">Senha</label>
            <input type="password" id="senha" name="senha" placeholder="Crie uma senha"
                class="w-full p-2 pr-10 border border-violet-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
            <button type="button" onclick="toggleSenha()" class="absolute right-3 top-9 text-sm text-violet-500">
                <i id="iconSenha" class="fa-solid fa-eye text-violet-600 hover:text-violet-800 transition"></i>
            </button>
            <div id="forcaSenha" class="mt-1 text-sm text-gray-700 font-semibold"></div>
        </div>

        <div class="mb-4 relative">
            <label class="block text-violet-700 text-sm font-bold mb-1">Confirmar senha</label>
            <input type="password" id="confirmar" name="confirmar" placeholder="Confirme sua senha"
                class="w-full p-2 pr-10 border border-violet-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
            <button type="button" onclick="toggleConfirmarSenha()" class="absolute right-3 top-9 text-sm text-violet-500">
                <i id="iconConfirmarSenha" class="fa-solid fa-eye text-violet-600 hover:text-violet-800 transition"></i>
            </button>
        </div>


        <button type="submit" name="inserir_usuario" value="inserir_usuario"
            class="w-full bg-violet-500 text-white p-2 rounded-lg hover:bg-violet-600 transition duration-300">
            Registrar
        </button>
    </form>

    <div class="text-center mt-3">
        <a href="login.php" class="text-indigo-500 hover:underline text-sm">← Já tem conta? Faça login</a>
    </div>
</div>

    </div>

    <!-- Scripts -->
    <script>
        // Máscara CPF
        document.getElementById('cpf').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 11) value = value.slice(0, 11);
            value = value.replace(/(\d{3})(\d)/, '$1.$2')
                .replace(/(\d{3})(\d)/, '$1.$2')
                .replace(/(\d{3})(\d{1,2})$/, '$1-$2');
            e.target.value = value;
        });

        // Mostrar/ocultar senha
        function toggleSenha() {
            const senhaInput = document.getElementById('senha');
            senhaInput.type = senhaInput.type === 'password' ? 'text' : 'password';
        }
        function toggleConfirmarSenha() {
            const confirmarInput = document.getElementById('confirmar');
            confirmarInput.type = confirmarInput.type === 'password' ? 'text' : 'password';
        }


        // Verificar força da senha
        document.getElementById('senha').addEventListener('input', function() {
            const senha = this.value;
            const forcaEl = document.getElementById('forcaSenha');
            let forca = 0;

            if (senha.length >= 8) forca++;
            if (/[A-Z]/.test(senha)) forca++;
            if (/[a-z]/.test(senha)) forca++;
            if (/\d/.test(senha)) forca++;
            if (/[\W]/.test(senha)) forca++;

            let texto = '';
            let cor = '';
            switch (forca) {
                case 0:
                case 1:
                case 2:
                    texto = 'Fraca';
                    cor = 'text-red-600';
                    break;
                case 3:
                case 4:
                    texto = 'Média';
                    cor = 'text-yellow-600';
                    break;
                case 5:
                    texto = 'Forte';
                    cor = 'text-green-600';
                    break;
            }

            forcaEl.textContent = 'Senha: ' + texto;
            forcaEl.className = `mt-2 text-sm font-semibold ${cor}`;
        });
    </script>
</body>

</html>