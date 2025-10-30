<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes | CRM Salão de Beleza</title>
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
    </style>
</head>

<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <main class="flex-1 ml-64 p-6">
            <?php $this->gerarMenu(); ?>

            <div class="bg-white shadow-sm rounded-lg p-4 mb-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Clientes</h1>
                        <nav class="flex mt-2" aria-label="Navegação">
                            <ol class="inline-flex items-center space-x-1 text-sm">
                                <li class="inline-flex items-center">
                                    <a href="dashboard.php" class="text-gray-600 hover:text-purple-600">Dashboard</a>
                                </li>
                                <li aria-current="page">
                                    <div class="flex items-center">
                                        <i class="fas fa-chevron-right text-gray-400 mx-2 text-xs"></i>
                                        <span class="text-gray-400">Clientes</span>
                                    </div>
                                </li>
                            </ol>
                        </nav>
                    </div>

                    <div class="flex items-center space-x-4">
                        <form method="post" action="index.php" class="flex items-center space-x-2">
                            <div>
                                <label for="nome" class="sr-only">Nome</label>
                                <input type="text" name="nome" class="form-control py-2 px-3 border rounded" id="nome"
                                    placeholder="Digite o nome...">
                            </div>
                            <button type="submit" name="consultar_cliente"
                                class="btn btn-purple py-2 px-4 flex items-center">
                                <i class="bi bi-search mr-2"></i>Buscar
                            </button>
                        </form>

                        <button type="button" class="btn btn-purple py-2 px-4 flex items-center"
                                data-bs-toggle="modal" data-bs-target="#modalVerificarCpf">
                            <i class="fas fa-plus mr-2"></i>Inserir Cliente
                        </button>
                    </div>
                </div>
            </div>
            <?php  $this->modal_cpf_cliente();?>
            <?php $this->modal_formulario_cliente(); ?>


            <!-- Exibição dos Resultados -->
            <?php if (!empty($resultados)): ?>
  <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
    <div class="overflow-x-auto">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nome</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Observações</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Telefone</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">E-mail</th>
            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
          <?php foreach ($resultados as $cliente): ?>
            <tr class="hover:bg-gray-50 transition">
              <td class="px-6 py-4">
                <div class="flex items-center">
                  <div class="h-10 w-10 rounded-full bg-purple-100 flex items-center justify-center">
                    <span class="text-purple-600 font-medium"><?= substr($cliente->nome, 0, 1) ?></span>
                  </div>
                  <div class="ml-4">
                    <div class="text-sm font-medium text-gray-900"><?= $cliente->nome ?></div>
                    <div class="text-sm text-gray-500"><?= $cliente->telefone ?></div>
                  </div>
                </div>
              </td>
              <td class="px-6 py-4 text-sm text-gray-500"><?= $cliente->observacoes ?></td>
              <td class="px-6 py-4 text-sm text-gray-500"><?= $cliente->telefone ?></td>
              <td class="px-6 py-4 text-sm text-gray-500"><?= $cliente->email ?></td>
              <td class="px-6 py-4 text-center">
                <div class="flex justify-center gap-2">
                  <button class="flex items-center gap-1 text-purple-700 font-semibold border border-gray-300 px-3 py-1.5 rounded-md text-sm hover:bg-gray-100 transition"
                    data-bs-toggle="modal"
                    data-bs-target="#alterar_cliente<?= $cliente->id_Cliente ?>">
                    <i class="fas fa-edit"></i> Alterar
                  </button>

                  <button class="flex items-center gap-1 text-purple-700 font-semibold border border-gray-300 px-3 py-1.5 rounded-md text-sm hover:bg-gray-100 transition"
                    data-bs-toggle="modal"
                    data-bs-target="#excluir_cliente<?= $cliente->id_Cliente ?>">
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


    <?php if(!empty($resultados)):?>
        <?php foreach($resultados as $cliente ):?>
            <?php $this->modal_alterar_cliente($cliente->id_Cliente, $cliente->nome,$cliente->telefone);?>
            <?php $this->modal_excluir_cliente($cliente->id_Cliente,$cliente->nome);?>
            
            <?php endforeach; ?>
     <?php endif; ?> 

     <?php
        
        if (!empty($_SESSION['abrir_modal_formulario'])) {
            echo "<script>
                window.onload = function() {
                    let modal = new bootstrap.Modal(document.getElementById('modalFormularioCliente'));
                    modal.show();
                };
            </script>";
            unset($_SESSION['abrir_modal_formulario']);
        }
        ?>




    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
    <script>
    $(document).ready(function () {
        $('#cpfInput').mask('000.000.000-00');
        $('#formVerificarCpf').on('submit', async function (e) {
        e.preventDefault();
        const cpf = $('#cpfInput').val();
        const formData = new FormData();
        formData.append('verificar_cpf', true);
        formData.append('cpf', cpf);

        try {
            const res = await fetch('../router.php', {
            method: 'POST',
            body: formData
            });
            const data = await res.json();

            if (data.existe) {
            alert('CPF já cadastrado!');
            } else {
            alert('CPF liberado para cadastro!');
            $('#modalVerificarCpf').modal('hide'); // fecha modal
            // Aqui você pode abrir outro modal, se desejar
            }
        } catch (err) {
            console.error('Erro na verificação:', err);
            alert('Erro ao verificar CPF.');
        }
        });
    });
    </script>

    <script>
function buscarEndereco() {
    const cep = document.getElementById('cep').value.replace(/\D/g, '');

    if (cep.length !== 8) {
        alert('CEP inválido.');
        return;
    }

    fetch(`https://viacep.com.br/ws/${cep}/json/`)
        .then(res => res.json())
        .then(data => {
            if (data.erro) {
                alert('CEP não encontrado.');
                return;
            }

            document.getElementById('logradouro').value = data.logradouro || '';
            document.getElementById('bairro').value = data.bairro || '';
            document.getElementById('cidade').value = data.localidade || '';
            document.getElementById('estado').value = data.uf || '';
        })
        .catch(() => {
            alert('Erro ao buscar o CEP.');
        });
}
</script>



</body>

</html>