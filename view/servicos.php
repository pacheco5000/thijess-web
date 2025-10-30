<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Serviços | CRM Salão de Beleza</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <style>
    /* Botão Roxo */
    .btn-purple {
        background-color: #6b46c1;
        color: white;
        border-color: #6b46c1;
    }

    .btn-purple:hover {
        background-color: #5e3ab1;
        border-color: #5e3ab1;
        color: white;
    }

    /* Botão Amarelo (Editar) */
    .btn-yellow {
        background-color: #f59e0b;
        color: white;
        border-color: #f59e0b;
    }

    .btn-yellow:hover {
        background-color: #d97706;
        border-color: #d97706;
        color: white;
    }

    /* Botão Vermelho (Excluir) */
    .btn-red {
        background-color: #ef4444;
        color: white;
        border-color: #ef4444;
    }

    .btn-red:hover {
        background-color: #dc2626;
        border-color: #dc2626;
        color: white;
    }
    </style>
</head>

<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <main class="flex-1 ml-64 p-6">
        <?php $this->gerarMenu(); ?>

            <!-- Cabeçalho -->
            <div class="bg-white shadow-sm rounded-lg p-4 mb-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Serviços</h1>
                        <nav class="flex mt-2">
                            <ol class="inline-flex items-center space-x-1 text-sm">
                                <li class="inline-flex items-center">
                                    <a href="dashboard.php" class="text-gray-600 hover:text-purple-600">Dashboard</a>
                                </li>
                                <li>
                                    <i class="fas fa-chevron-right text-gray-400 mx-2 text-xs"></i>
                                    <span class="text-gray-400">Serviços</span>
                                </li>
                            </ol>
                        </nav>
                    </div>
                    <div class="flex items-center gap-4">
                        <!-- Formulário Simplificado -->
                        <form method="post" action="index.php" class="mb-0">
                            <div class="flex gap-2">
                                <input type="text" name="nome" class="form-control flex-grow rounded-md border-gray-300"
                                    placeholder="Digite o nome do Serviço...">
                                    <button type="submit" name="consultar_servico" class="btn btn-purple px-4 py-2 rounded-md d-flex align-items-center">
                                        <i class="bi bi-search me-2"></i> Buscar
                                    </button>

                            </div>
                        </form>
                        <!-- Botão Novo Serviço -->
                        <button type="button" class="btn btn-purple px-4 py-2 rounded-md" data-bs-toggle="modal"
                            data-bs-target="#modal_inserir_servico">
                            <i class="fas fa-plus mr-2"></i>Novo Serviço
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- Exibição dos Resultados -->
            <?php if (!empty($resultados)): ?>
  <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nome</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Descrição</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Preço</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Duração em Minutos</th>
            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <?php foreach ($resultados as $servico): ?>
            <tr class="hover:bg-gray-50 transition">
              <td class="px-6 py-4">
                <div class="flex items-center">
                  <div class="h-10 w-10 rounded-full bg-purple-100 flex items-center justify-center">
                    <span class="text-purple-600 font-medium"><?= substr($servico->nome, 0, 1) ?></span>
                  </div>
                  <div class="ml-4">
                    <div class="text-sm font-medium text-gray-900"><?= $servico->nome ?></div>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4 text-sm text-gray-500"><?= $servico->descricao ?></td>
              <td class="px-6 py-4 text-sm text-gray-500">R$ <?= number_format($servico->preco, 2, ',', '.') ?></td>
              <td class="px-6 py-4 text-sm text-gray-500 text-justify"><?= $servico->carga_horaria ?> min</td>
              <td class="px-6 py-4 text-center">
                <div class="flex justify-center gap-2">
                  <button class="flex items-center gap-1 text-purple-700 font-semibold border border-gray-300 px-3 py-1.5 rounded-md text-sm hover:bg-gray-100 transition"
                    data-bs-toggle="modal"
                    data-bs-target="#modal_alterar_servico<?= $servico->id_Servico ?>">
                    <i class="fas fa-edit"></i> Alterar
                  </button>
                  <button class="flex items-center gap-1 text-purple-700 font-semibold border border-gray-300 px-3 py-1.5 rounded-md text-sm hover:bg-gray-100 transition"
                    data-bs-toggle="modal"
                    data-bs-target="#modal_excluir_servico<?= $servico->id_Servico ?>">
                    <i class="fas fa-times"></i> Excluir
                  </button>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>
        </main>
        <?php
        $resultados = $resultados ?? [];
    foreach ($resultados as $servico) {
    $this->modal_alterar_servico($servico->id_Servico, $servico->nome, $servico->descricao);
    $this->modal_excluir_servico($servico->id_Servico, $servico->nome);
    }
    $this->modal_inserir_servico();
?>
    </div>

   