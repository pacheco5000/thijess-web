<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sair do Sistema | CRM Salão de Beleza</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .btn-purple {
            background-color: #6b46c1;
            color: white;
            border-color: #6b46c1;
        }
        .btn-purple:hover {
            background-color: #5e3ab1;
            border-color: #5e3ab1;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="bg-white p-8 rounded-lg shadow-lg max-w-md w-full">
            <div class="text-center mb-6">
                <i class="fas fa-sign-out-alt text-5xl text-purple-600 mb-4"></i>
                <h1 class="text-2xl font-bold text-gray-800">Você foi desconectado</h1>
                <p class="text-gray-600 mt-2">Sua sessão foi encerrada com segurança</p>
            </div>
            
            <div class="text-center">
                <a href="login.php" class="btn btn-purple py-2 px-6 inline-block">
                    <i class="fas fa-sign-in-alt mr-2"></i> Voltar para o Login
                </a>
            </div>
        </div>
    </div>

    <!-- Script para limpar localStorage/sessionStorage se necessário -->
    <script>
        // Limpa dados locais do navegador
        localStorage.clear();
        sessionStorage.clear();
        
        // Opcional: Força recarregamento para limpar cache
        setTimeout(function() {
            window.location.href = 'login.php';
        }, 5000); // Redireciona após 5 segundos
    </script>
</body>
</html>