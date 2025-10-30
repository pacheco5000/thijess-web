<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promoções | CRM Salão de Beleza</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <!-- Ícones do Bootstrap Icons (opcional) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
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

<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <main class="flex-1 ml-64 p-6">
            <!-- Cabeçalho -->
            <?php $this->gerarMenu(); ?>
            <div class="bg-white shadow-sm rounded-lg p-4 mb-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800"> Promoções</h1>
                        <nav class="flex mt-2">
                            <ol class="inline-flex items-center space-x-1 text-sm">
                                <li class="inline-flex items-center">
                                    <a href="dashboard.php" class="text-gray-600 hover:text-purple-600">Dashboard</a>
                                </li>
                                <li>
                                    <i class="fas fa-chevron-right text-gray-400 mx-2 text-xs"></i>
                                    <span class="text-gray-400">Promoções</span>
                                </li>
                            </ol>
                        </nav>
                    </div>
                    <div class="flex items-center gap-4">
                        <!-- Formulário Simplificado -->
                        <form method="post" action="index.php" class="mb-0">
                            <div class="flex gap-2">
                                <input type="text" name="nome" class="form-control" placeholder="Digite o nome da Promoção...">
                                <button type="submit" name="consultar_promocoes" class="btn btn-purple d-flex align-items-center gap-2">
                                    <i class="bi bi-search"></i> <span>Buscar</span>
                                </button>

                            </div>
                        </form>
                        <!-- Botão para nova promoção -->
                        <button type="button" class="btn btn-purple" data-bs-toggle="modal"
                            data-bs-target="#modal_inserir_promocoes">
                            <i class="fas fa-plus mr-2"></i>Nova Promoção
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
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Desconto Percentual</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data Inicial</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data Final</th>
            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <?php foreach ($resultados as $promocoes): ?>
            <tr class="hover:bg-gray-50 transition">
              <td class="px-6 py-4">
                <div class="flex items-center">
                  <div class="h-10 w-10 rounded-full bg-purple-100 flex items-center justify-center">
                    <span class="text-purple-600 font-medium"><?= substr($promocoes->nome, 0, 1) ?></span>
                  </div>
                  <div class="ml-4">
                    <div class="text-sm font-medium text-gray-900"><?= $promocoes->nome ?></div>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4 text-sm text-gray-500"><?= $promocoes->descricao ?></td>
              <td class="px-6 py-4 text-sm text-gray-500"><?= $promocoes->desconto_percentual ?>%</td>
              <td class="px-6 py-4 text-sm text-gray-500"><?= $promocoes->data_inicio ?></td>
              <td class="px-6 py-4 text-sm text-gray-500"><?= $promocoes->data_fim ?></td>
              <td class="px-6 py-4 text-center">
                <div class="flex justify-center gap-2">
                  <button class="flex items-center gap-1 text-purple-700 font-semibold border border-gray-300 px-3 py-1.5 rounded-md text-sm hover:bg-gray-100 transition"
                    data-bs-toggle="modal"
                    data-bs-target="#modal_alterar_promocao<?= $promocoes->id ?>">
                    <i class="fas fa-edit"></i> Alterar
                  </button>
                  <button class="flex items-center gap-1 text-purple-700 font-semibold border border-gray-300 px-3 py-1.5 rounded-md text-sm hover:bg-gray-100 transition"
                    data-bs-toggle="modal"
                    data-bs-target="#modal_excluir_promocao<?= $promocoes->id ?>">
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
    </div>

    <?php
    foreach ($resultados as $promocoes) {
      $this->modal_alterar_promocao($promocoes->id, $promocoes->nome, $promocoes->descricao);
      $this->modal_excluir_promocao($promocoes->id, $promocoes->nome);
    }
    $this->modal_inserir_promocao();
?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>