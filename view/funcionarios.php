<?php
// Evita warnings se $resultados não foi definido no controller
if (!isset($resultados) || !is_array($resultados)) {
    $resultados = [];
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Funcionários | CRM Salão de Beleza</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>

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
    <!-- Menu lateral -->
    <?php $this->gerarMenu(); ?>

    <!-- Cabeçalho -->
    <div class="bg-white shadow-sm rounded-lg p-4 mb-6">
      <div class="flex justify-between items-center">
        <div>
          <h1 class="text-2xl font-bold text-gray-800">Funcionário</h1>
          <nav class="flex mt-2">
            <ol class="inline-flex items-center space-x-1 text-sm">
              <li class="inline-flex items-center">
                <a href="dashboard.php" class="text-gray-600 hover:text-purple-600">Dashboard</a>
              </li>
              <li>
                <i class="fas fa-chevron-right text-gray-400 mx-2 text-xs"></i>
                <span class="text-gray-400">Funcionários</span>
              </li>
            </ol>
          </nav>
        </div>
        <div class="flex gap-2">
          <!-- Busca -->
          <form method="post" action="index.php" class="mb-0">
            <div class="input-group">
              <input type="text" name="nome" class="form-control" placeholder="Digite o nome do funcionário...">
              <button type="submit" name="consultar_funcionario" class="btn btn-purple">
                <i class="bi bi-search"></i> Buscar
              </button>
            </div>
          </form>
          <!-- Novo funcionário -->
          <button class="btn btn-purple" data-bs-toggle="modal" data-bs-target="#modalVerificarCpfFuncionario">
              Inserir Funcionário
          </button>
        </div>
      </div>
    </div>

    <?php $this->modal_inserir_funcionario(); ?>
    <?php $this->modal_verificar_cpf_funcionario(); ?>

    <!-- Resultados -->
    <?php if (!empty($resultados)): ?>
      <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nome</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cargo</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Telefone</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">E-mail</th>
                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">Ações</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <?php foreach ($resultados as $funcionario): ?>
                <tr class="hover:bg-gray-50 transition">
                  <td class="px-6 py-4">
                    <div class="flex items-center">
                      <div class="h-10 w-10 rounded-full bg-purple-100 flex items-center justify-center">
                        <span class="text-purple-600 font-medium"><?= substr($funcionario->nome ?? '', 0, 1) ?></span>
                      </div>
                      <div class="ml-4">
                        <div class="text-sm font-medium text-gray-900"><?= $funcionario->nome ?? '---' ?></div>
                        <div class="text-sm text-gray-500"><?= $funcionario->telefone ?? '' ?></div>
                      </div>
                    </div>
                  </td>
                  <td class="px-6 py-4 text-sm text-gray-500"><?= $funcionario->cargo ?? '---' ?></td>
                  <td class="px-6 py-4 text-sm text-gray-500"><?= $funcionario->telefone ?? '' ?></td>
                  <td class="px-6 py-4 text-sm text-gray-500"><?= $funcionario->email ?? '' ?></td>
                  <td class="px-6 py-4 text-center">
                    <div class="flex justify-center gap-2">
                      <button class="flex items-center gap-1 text-purple-700 font-semibold border border-gray-300 px-3 py-1.5 rounded-md text-sm hover:bg-gray-100"
                        data-bs-toggle="modal" data-bs-target="#modal_alterar_funcionario<?= $funcionario->id_Funcionario ?>">
                        <i class="fas fa-edit"></i> Alterar
                      </button>
                      <button class="flex items-center gap-1 text-purple-700 font-semibold border border-gray-300 px-3 py-1.5 rounded-md text-sm hover:bg-gray-100"
                        data-bs-toggle="modal" data-bs-target="#modal_excluir_funcionario<?= $funcionario->id_Funcionario ?>">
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
    <?php else: ?>
      <div class="text-center py-6 text-gray-500">
        <i class="fas fa-info-circle"></i> Nenhum funcionário encontrado.
      </div>
    <?php endif; ?>

    <?php 
    // Garante que não dá erro se $resultados estiver vazio
    foreach ($resultados as $funcionario) {
        $this->modal_excluir_funcionario($funcionario->id_Funcionario, $funcionario->nome ?? '');
        $this->modal_alterar_funcionario($funcionario->id_Funcionario, $funcionario->nome ?? '', $funcionario->telefone ?? '');
    }

    if (isset($_SESSION['abrir_modal_formulario_funcionario'])) {
        echo "<script>window.onload = () => new bootstrap.Modal(document.getElementById('modal_inserir_funcionario')).show();</script>";
        unset($_SESSION['abrir_modal_formulario_funcionario']);
    }
    ?>
  </main>
</div>

<script>
  $(document).ready(function(){
    $('#cpf_verificar').mask('000.000.000-00');
  });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
