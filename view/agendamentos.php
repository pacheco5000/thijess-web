<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendamentos | CRM Salão de Beleza</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- FullCalendar CSS -->
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />
    <style>
        /* Corrige a altura do calendário */
        #calendar {
            height: 650px;
        }
        
        /* Estilo para os eventos no calendário */
        .fc-event {
            cursor: pointer;
            padding: 2px 4px;
            font-size: 0.85rem;
        }
    </style>
    <style>
    .btn-purple {
        background-color: #6B21A8; /* Tailwind purple-700 */
        color: white;
        border-color: #6B21A8;
    }
    .btn-purple:hover {
        background-color: #581C87; /* Tailwind purple-800 */
        border-color: #581C87;
    }
</style>

</head>

<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <main class="flex-1 ml-64 p-6">
            <?php $this->gerarmenu();?>
            <!-- Cabeçalho -->
            <div class="bg-white shadow-sm rounded-lg p-4 mb-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Agendamentos</h1>
                        <nav class="flex mt-2">
                            <ol class="inline-flex items-center space-x-1 text-sm">
                                <li class="inline-flex items-center">
                                    <a href="dashboard.php" class="text-gray-600 hover:text-purple-600">Dashboard</a>
                                </li>
                                <li>
                                    <i class="bi bi-chevron-right text-gray-400 mx-2 text-xs"></i>
                                    <span class="text-gray-400">Agendamentos</span>
                                </li>
                            </ol>
                        </nav>
                    </div>
                    <div class="flex items-center space-x-2">
                        <!-- Formulário Simplificado -->
                        <form method="post" action="index.php" class="mb-0">
                            <div class="input-group flex items-center">
                                <input type="text" name="nome" class="form-control rounded-l-md border-r-0" placeholder="Digite o nome do Cliente.">
                                <button type="submit" name="consultar_agendamento" class="btn btn-purple rounded-r-md">
                                    <i class="bi bi-search"></i> Buscar
                                </button>
                            </div>
                        </form>
                        <button type="button" class="btn btn-purple ml-2" data-bs-toggle="modal"
                            data-bs-target="#modal_inserir_agendamento">
                            <i class="bi bi-plus-lg me-1"></i>Novo Agendamento
                        </button>
                    </div>
                </div>
            </div>
            <?php $clientes = (new Cliente())->listarTodosClientes();
                $funcionarios = (new Funcionario())->listarTodosFuncionarios();
                $servicos = (new Servico())->listarTodosServicos();

                $this->modal_inserir_agendamento($clientes, $funcionarios, $servicos);
?>

            <!-- Abas para alternar entre visualizações -->
            <div class="mb-4 border-b border-gray-200">
                <ul class="flex flex-wrap -mb-px" id="myTab" role="tablist">
                    <li class="mr-2" role="presentation">
                        <button class="inline-block p-4 border-b-2 rounded-t-lg active" id="calendar-tab" data-bs-toggle="tab" 
                            data-bs-target="#calendar-view" type="button" role="tab" aria-controls="calendar-view" 
                            aria-selected="true">Calendário</button>
                    </li>
                    <li class="mr-2" role="presentation">
                        <button class="inline-block p-4 border-b-2 border-transparent rounded-t-lg hover:text-gray-600 hover:border-gray-300" 
                            id="list-tab" data-bs-toggle="tab" data-bs-target="#list-view" type="button" role="tab" 
                            aria-controls="list-view" aria-selected="false">Lista</button>
                    </li>
                </ul>
            </div>

            <!-- Conteúdo das abas -->
            <div class="tab-content" id="myTabContent">
                <!-- Visualização em Calendário -->
                <div class="tab-pane fade show active" id="calendar-view" role="tabpanel" aria-labelledby="calendar-tab">
                    <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
                        <div id="calendar"></div>
                    </div>
                </div>

            <!-- Visualização em Lista -->
            <div class="tab-pane fade" id="list-view" role="tabpanel" aria-labelledby="list-tab">
  <?php if (!empty($resultados)): ?>
    <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cliente</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Telefone</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data/Hora</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Observações</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Profissional</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Serviço</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Preço</th>
              <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <?php foreach ($resultados as $agendamento): ?>
              <tr class="hover:bg-gray-50 transition">
                <td class="px-6 py-4">
                  <div class="flex items-center">
                    <div class="h-10 w-10 rounded-full bg-purple-100 flex items-center justify-center">
                      <span class="text-purple-600 font-medium"><?= substr($agendamento->nome_cliente, 0, 1) ?></span>
                    </div>
                    <div class="ml-4">
                      <div class="text-sm font-medium text-gray-900"><?= $agendamento->nome_cliente ?></div>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4 text-sm text-gray-500"><?= $agendamento->telefone_cliente ?></td>
                <td class="px-6 py-4 text-sm text-gray-500"><?= date('d/m/Y H:i', strtotime($agendamento->data_hora_agendamento)) ?></td>
                <td class="px-6 py-4 text-sm text-gray-500"><?= $agendamento->observacoes_cliente ?></td>
                <td class="px-6 py-4 text-sm text-gray-500"><?= $agendamento->nome_funcionario ?></td>
                <td class="px-6 py-4 text-sm text-gray-500"><?= $agendamento->nome_servico ?></td>
                <td class="px-6 py-4 text-sm text-gray-500">R$ <?= number_format($agendamento->preco_servico, 2, ',', '.') ?></td>
                <td class="px-6 py-4 text-center">
                  <div class="flex justify-center gap-2">
                  <button class="flex items-center gap-1 text-purple-700 font-semibold border border-gray-300 px-3 py-1.5 rounded-md text-sm hover:bg-gray-100 transition"
                    data-bs-toggle="modal"
                    data-bs-target="#modal_transacao<?= $agendamento->id_agendamento ?>">
                    <i class="bi bi-credit-card"></i>Pagamento
                     </button>

                    <button class="flex items-center gap-1 text-purple-700 font-semibold border border-gray-300 px-3 py-1.5 rounded-md text-sm hover:bg-gray-100 transition"
                      data-bs-toggle="modal"
                      data-bs-target="#modal_alterar_agendamento<?= $agendamento->id_agendamento ?>">
                      <i class="bi bi-pencil-square"></i> Alterar
                    </button>

                    <button class="flex items-center gap-1 text-purple-700 font-semibold border border-gray-300 px-3 py-1.5 rounded-md text-sm hover:bg-gray-100 transition"
                      data-bs-toggle="modal"
                      data-bs-target="#modal_excluir_agendamento<?= $agendamento->id_agendamento ?>">
                      <i class="bi bi-x-lg"></i> Excluir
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
</div>


 


    <?php if (!empty($resultados)): ?>
    <?php foreach ($resultados as $agendamento): ?>
        <?php $this->modal_alterar_agendamento($agendamento, $clientes, $servicos, $funcionarios); ?>
        <?php $this->modal_excluir_agendamento($agendamento->id_agendamento); ?>
        <?php $this->modal_transacao($agendamento, $clientes, $servicos, $funcionarios); ?>

    <?php endforeach; ?>
<?php endif; ?>
      

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- FullCalendar JS -->
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/pt-br.js'></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Inicializa as abas
            var tabElms = document.querySelectorAll('button[data-bs-toggle="tab"]');
            tabElms.forEach(function(tabEl) {
                tabEl.addEventListener('click', function(event) {
                    event.preventDefault();
                    var tabTrigger = new bootstrap.Tab(tabEl);
                    tabTrigger.show();
                });
            });

            // Verifica se o elemento do calendário existe
            if (document.getElementById('calendar')) {
                // Inicializa o calendário
                var calendarEl = document.getElementById('calendar');
                var calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'dayGridMonth',
                    locale: 'pt-br',
                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,timeGridWeek,timeGridDay'
                    },
                    buttonText: {
                        today: 'Hoje',
                        month: 'Mês',
                        week: 'Semana',
                        day: 'Dia'
                    },
                    events: [
                        <?php foreach ($resultados as $agendamento): ?>
                        {
                            id: '<?= $agendamento->id_agendamento ?>',
                            title: '<?= addslashes($agendamento->nome_cliente) ?> - <?= addslashes($agendamento->nome_servico) ?>',
                            start: '<?= $agendamento->data_hora_agendamento ?>',
                            extendedProps: {
                                cliente: '<?= addslashes($agendamento->nome_cliente) ?>',
                                telefone: '<?= addslashes($agendamento->telefone_cliente) ?>',
                                profissional: '<?= addslashes($agendamento->nome_funcionario) ?>',
                                servico: '<?= addslashes($agendamento->nome_servico) ?>',
                                preco: '<?= $agendamento->preco_servico ?>',
                                observacoes: '<?= addslashes($agendamento->observacoes_cliente) ?>'
                            },
                            color: '#6b21a8' // Cor roxa para os eventos
                        },
                        <?php endforeach; ?>
                    ],
                    eventClick: function(info) {
                        info.jsEvent.preventDefault();
                        
                        // Formata a data e hora
                        const options = { 
                            weekday: 'long', 
                            year: 'numeric', 
                            month: 'long', 
                            day: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        };
                        const dataHora = info.event.start.toLocaleDateString('pt-BR', options);
                        
                        // Exibe informações detalhadas do agendamento
                        var modalContent = `
                            <div class="p-4">
                                <h5 class="font-bold text-lg mb-2">${info.event.title}</h5>
                                <p class="mb-1"><strong>Data/Hora:</strong> ${data_Hora_agendamento}</p>
                                <p class="mb-1"><strong>Cliente:</strong> ${info.event.extendedProps.cliente}</p>
                                <p class="mb-1"><strong>Telefone:</strong> ${info.event.extendedProps.telefone}</p>
                                <p class="mb-1"><strong>Profissional:</strong> ${info.event.extendedProps.profissional}</p>
                                <p class="mb-1"><strong>Serviço:</strong> ${info.event.extendedProps.servico}</p>
                                <p class="mb-1"><strong>Preço:</strong> R$ ${parseFloat(info.event.extendedProps.preco).toFixed(2).replace('.', ',')}</p>
                                <p class="mb-1"><strong>Observações:</strong> ${info.event.extendedProps.observacoes || 'Nenhuma'}</p>
                            </div>
                        `;
                        
                        // Cria um modal temporário para exibir os detalhes
                        var modal = new bootstrap.Modal(document.createElement('div'));
                        modal._element.className = 'modal fade';
                        modal._element.innerHTML = `
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Detalhes do Agendamento</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        ${modalContent}
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" 
                                            data-bs-target="#modal_alterar_agendamento${info.event.id}">
                                            Editar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        `;
                        
                        document.body.appendChild(modal._element);
                        modal.show();
                        
                        // Remove o modal do DOM quando fechado
                        modal._element.addEventListener('hidden.bs.modal', function() {
                            document.body.removeChild(modal._element);
                        });
                    },
                    eventDisplay: 'block',
                    eventTimeFormat: { // Formato de hora
                        hour: '2-digit',
                        minute: '2-digit',
                        hour12: false
                    }
                });
                
                calendar.render();
                
                // Redimensiona o calendário quando a aba é mostrada
                document.getElementById('calendar-tab').addEventListener('shown.bs.tab', function() {
                    calendar.updateSize();
                });
            }
        });
    </script>
</body>
</html>