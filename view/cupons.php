<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Cupons | CRM ThiJess</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Bootstrap + Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    

    <!-- Estilo personalizado -->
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
    <div class="flex min-h-screen">
        <main class="flex-1 ml-64 p-6">
            <?php $this->gerarMenu(); ?>

            <!-- Cabeçalho e Botões Superiores -->
            <div class="bg-white shadow-sm rounded-lg p-4 mb-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Cupons</h1>
                        <nav class="flex mt-2" aria-label="Navegação">
                            <ol class="inline-flex items-center space-x-1 text-sm">
                                <li class="inline-flex items-center">
                                    <a href="dashboard.php" class="text-gray-600 hover:text-purple-600">Dashboard</a>
                                </li>
                                <li aria-current="page">
                                    <div class="flex items-center">
                                        <i class="fas fa-chevron-right text-gray-400 mx-2 text-xs"></i>
                                        <span class="text-gray-400">Cupons</span>
                                    </div>
                                </li>
                            </ol>
                        </nav>
                    </div>

                    <div class="flex items-center space-x-4">
                        <!-- Formulário de Busca -->
                        <form method="post" action="index.php" class="flex items-center space-x-2">
                            <div>
                                <label for="busca_cupom" class="sr-only">Buscar</label>
                                <input type="text" name="busca_cupom" class="form-control py-2 px-3 border rounded"
                                    id="busca_cupom" placeholder="Código ou descrição...">
                            </div>
                            <button type="submit" name="22consultar_cupom"
                                class="btn btn-purple py-2 px-4 flex items-center">
                                <i class="bi bi-search mr-2"></i>Buscar
                            </button>
                        </form>

                       

                        <!-- Botão Inserir Cupom -->
                        <button type="button" class="btn btn-purple py-2 px-4 flex items-center" data-bs-toggle="modal"
                            data-bs-target="#modal_novo_cupom">
                            <i class="fas fa-plus mr-2"></i>Inserir Cupom
                        </button>
                    </div>
                </div>
            </div>

            <!-- Aqui seguem cards, tabela e modais... -->
