<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Configurações | CRM Salão de Beleza</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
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
        .cursor-pointer {
            cursor: pointer;
        }
        .transform {
            transition: all 0.15s ease;
        }
    </style>
</head>

<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <main class="flex-1 ml-64 p-6">
            <?php $this->gerarMenu(); ?>

            <!-- Navegação Superior -->
            <div class="bg-white shadow-sm rounded-lg p-4 mb-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Configurações</h1>
                        <nav class="flex mt-2" aria-label="Navegação">
                            <ol class="inline-flex items-center space-x-1 text-sm">
                                <li class="inline-flex items-center">
                                    <a href="dashboard.php" class="text-gray-600 hover:text-purple-600">Dashboard</a>
                                </li>
                                <li aria-current="page">
                                    <div class="flex items-center">
                                        <i class="fas fa-chevron-right text-gray-400 mx-2 text-xs"></i>
                                        <span class="text-gray-400">Configurações</span>
                                    </div>
                                </li>
                            </ol>
                        </nav>
                    </div>

                    <div class="flex items-center space-x-4">
                        <div class="relative">
                            <input
                                type="text"
                                placeholder="Pesquisar..."
                                class="bg-gray-100 rounded-full py-2 px-4 pl-10 text-gray-700 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent w-64 transition duration-200"
                            >
                            <div class="absolute left-3 top-2.5 text-gray-400">
                                <i class="fas fa-search"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Conteúdo Principal -->
            <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                <!-- Cabeçalho -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-800">Configurações</h1>
                    <p class="text-gray-600">Gerencie suas preferências e configurações de conta</p>
                </div>

                <!-- Seção de Perfil -->
                <section class="mb-8">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-semibold text-gray-700">Perfil</h2>
                        <span class="text-sm text-gray-500">Configurações pessoais</span>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Cartão Editar Perfil -->
                        <div onclick="openModal('profileModal')" class="bg-white p-6 rounded-lg shadow hover:shadow-md transition duration-200 border-l-4 border-purple-600 cursor-pointer transform">
                            <div class="flex items-center">
                                <div class="p-3 bg-purple-100 rounded-full mr-4">
                                    <i class="fas fa-user-edit text-purple-600 text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="font-medium text-gray-800">Editar Perfil</h3>
                                    <p class="text-sm text-gray-500">Atualize suas informações pessoais</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Cartão Configurar Notificações -->
                        <div onclick="openModal('notificationModal')" class="bg-white p-6 rounded-lg shadow hover:shadow-md transition duration-200 border-l-4 border-blue-600 cursor-pointer transform">
                            <div class="flex items-center">
                                <div class="p-3 bg-blue-100 rounded-full mr-4">
                                    <i class="fas fa-bell text-blue-600 text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="font-medium text-gray-800">Configurar Notificações</h3>
                                    <p class="text-sm text-gray-500">Gerencie suas preferências de notificação</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Seção de Segurança -->
                <section class="mb-8">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-semibold text-gray-700">Segurança</h2>
                        <span class="text-sm text-gray-500">Proteja sua conta</span>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Cartão Alterar Senha -->
                        <div onclick="openModal('securityModal')" class="bg-white p-6 rounded-lg shadow hover:shadow-md transition duration-200 border-l-4 border-red-600 cursor-pointer transform">
                            <div class="flex items-center">
                                <div class="p-3 bg-red-100 rounded-full mr-4">
                                    <i class="fas fa-lock text-red-600 text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="font-medium text-gray-800">Alterar Senha</h3>
                                    <p class="text-sm text-gray-500">Atualize sua senha regularmente</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Cartão Preferências -->
                        <div onclick="openModal('preferencesModal')" class="bg-white p-6 rounded-lg shadow hover:shadow-md transition duration-200 border-l-4 border-green-600 cursor-pointer transform">
                            <div class="flex items-center">
                                <div class="p-3 bg-green-100 rounded-full mr-4">
                                    <i class="fas fa-sliders-h text-green-600 text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="font-medium text-gray-800">Preferências</h3>
                                    <p class="text-sm text-gray-500">Personalize sua experiência</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Seção de Backup -->
                <section class="mb-8">
                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-semibold text-gray-700">Backup</h2>
                        <span class="text-sm text-gray-500">Proteja seus dados</span>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Cartão Criar Backup -->
                        <div onclick="openModal('backupModal')" class="bg-white p-6 rounded-lg shadow hover:shadow-md transition duration-200 border-l-4 border-yellow-600 cursor-pointer transform">
                            <div class="flex items-center">
                                <div class="p-3 bg-yellow-100 rounded-full mr-4">
                                    <i class="fas fa-database text-yellow-600 text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="font-medium text-gray-800">Criar Backup</h3>
                                    <p class="text-sm text-gray-500">Salve uma cópia dos seus dados</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Cartão Restaurar Backup -->
                        <div onclick="openModal('restoreModal')" class="bg-white p-6 rounded-lg shadow hover:shadow-md transition duration-200 border-l-4 border-indigo-600 cursor-pointer transform">
                            <div class="flex items-center">
                                <div class="p-3 bg-indigo-100 rounded-full mr-4">
                                    <i class="fas fa-history text-indigo-600 text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="font-medium text-gray-800">Restaurar Backup</h3>
                                    <p class="text-sm text-gray-500">Recupere dados de um backup</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Função para abrir modais
        function openModal(modalId) {
            // Implementação real mostraria o modal
            console.log(`Abrindo modal: ${modalId}`);
            // Exemplo: document.getElementById(modalId).classList.remove('hidden');
            
            // Adiciona efeito visual de clique
            const card = event.currentTarget;
            card.classList.add('scale-95');
            setTimeout(() => {
                card.classList.remove('scale-95');
            }, 150);
        }

        // Adiciona efeitos hover aos cartões
        document.querySelectorAll('[onclick^="openModal"]').forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.classList.add('shadow-lg', 'border-l-6');
            });
            
            card.addEventListener('mouseleave', () => {
                card.classList.remove('shadow-lg', 'border-l-6');
            });
        });
    </script>
</body>

</html>