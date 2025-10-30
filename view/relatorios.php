<?php
// Defaults pra evitar notices
$clientesAtivos                = $clientesAtivos                ?? 0;
$totalAgendamentos             = $totalAgendamentos             ?? 0;
$faturamento                   = $faturamento                   ?? 0.00;
$servicosLabels                = $servicosLabels                ?? [];
$servicosValores               = $servicosValores               ?? [];
$agendamentosRecentes          = $agendamentosRecentes          ?? [];
$rankingProfissionais          = $rankingProfissionais          ?? []; // ['funcionario','qtd','valor']
$faturamentoMensalLabels       = $faturamentoMensalLabels       ?? []; // ex: ['Jan','Fev',...]
$faturamentoMensalValores      = $faturamentoMensalValores      ?? []; // ex: [1000, 2000, ...]
$dataInicio                    = $dataInicio                    ?? null;
$dataFim                       = $dataFim                       ?? null;

$ticketMedio = ($totalAgendamentos > 0) ? ($faturamento / $totalAgendamentos) : 0.0;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Relatórios | CRM Salão de Beleza</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

  <style>
    .btn-purple{ background-color:#6b46c1; color:#fff; border-color:#6b46c1; }
    .btn-purple:hover{ background-color:#5e3ab1; border-color:#5e3ab1; }
    .chart-container{ height:300px; }

    @page { margin:12mm; }
    @media print {
      .shadow, .shadow-sm, .shadow-md, .shadow-lg, .shadow-xl { box-shadow:none !important; }
      .bg-white { background:#fff !important; }
      body { background:#fff !important; }
      a[href]:after { content:""; }
      .chart-container { height:220px !important; }
    }
  </style>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100">
<div class="flex min-h-screen">

  <main class="flex-1 ml-64 print:ml-0 p-6">

    <!-- Sidebar (oculta na impressão) -->
    <div class="print:hidden">
      <?php $this->gerarmenu(); ?>
    </div>

    <!-- Cabeçalho / filtros (oculta na impressão) -->
    <div class="bg-white shadow-sm rounded-lg p-4 mb-6 print:hidden">
      <div class="flex justify-between items-center">
        <div>
          <h1 class="text-2xl font-bold text-gray-800">Relatórios</h1>
          <nav class="flex mt-2" aria-label="Navegação">
            <ol class="inline-flex items-center space-x-1 text-sm">
              <li class="inline-flex items-center">
                <a href="dashboard.php" class="text-gray-600 hover:text-purple-600">Dashboard</a>
              </li>
              <li aria-current="page">
                <div class="flex items-center">
                  <i class="fas fa-chevron-right text-gray-400 mx-2 text-xs"></i>
                  <span class="text-gray-400">Relatórios</span>
                </div>
              </li>
            </ol>
          </nav>
        </div>

        <div class="flex items-center space-x-4">
          <form method="post" action="index.php?pagina=relatorios" class="flex items-center space-x-2">
            <div>
              <label for="data_inicio" class="sr-only">Data Início</label>
              <input type="date" name="data_inicio" id="data_inicio"
                     class="form-control py-2 px-3 border rounded"
                     value="<?= htmlspecialchars($dataInicio ?? '') ?>">
            </div>
            <div>
              <label for="data_fim" class="sr-only">Data Fim</label>
              <input type="date" name="data_fim" id="data_fim"
                     class="form-control py-2 px-3 border rounded"
                     value="<?= htmlspecialchars($dataFim ?? '') ?>">
            </div>
            <button type="submit" name="filtrar_relatorio" class="btn btn-purple py-2 px-4 flex items-center">
              <i class="bi bi-funnel mr-2"></i>Filtrar
            </button>
          </form>

          <!-- Botão mantido exatamente igual -->
          <button type="button" class="btn btn-purple py-2 px-4 flex items-center print:hidden"
                  onclick="window.print()">
            <i class="fas fa-print mr-2"></i>Imprimir
          </button>
        </div>
      </div>
    </div>

    <!-- Cabeçalho só na impressão -->
    <div class="hidden print:block mb-4">
      <div class="text-center">
        <h1 class="text-2xl font-bold text-gray-900">Relatório — CRM Salão de Beleza</h1>
        <p class="text-sm text-gray-700 mt-1">
          Período:
          <?php if ($dataInicio || $dataFim): ?>
            <?= $dataInicio ? date('d/m/Y', strtotime($dataInicio)) : 'início' ?> à
            <?= $dataFim ? date('d/m/Y', strtotime($dataFim)) : 'hoje' ?>
          <?php else: ?>
            Não filtrado
          <?php endif; ?>
          • Gerado em <?= date('d/m/Y H:i') ?>
        </p>
      </div>
      <hr class="my-3">
    </div>

    <!-- ========== MIOLO NOVO ========== -->

    <!-- KPIs -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
      <div class="bg-white shadow-sm rounded-lg p-4">
        <p class="text-sm text-gray-500">Clientes Ativos</p>
        <p class="text-2xl font-bold text-gray-800"><?= (int)$clientesAtivos ?></p>
      </div>

      <div class="bg-white shadow-sm rounded-lg p-4">
        <p class="text-sm text-gray-500">Agendamentos</p>
        <p class="text-2xl font-bold text-gray-800"><?= (int)$totalAgendamentos ?></p>
      </div>

      <div class="bg-white shadow-sm rounded-lg p-4">
        <p class="text-sm text-gray-500">Faturamento</p>
        <p class="text-2xl font-bold text-gray-800">R$ <?= number_format($faturamento, 2, ',', '.') ?></p>
      </div>

      <div class="bg-white shadow-sm rounded-lg p-4">
        <p class="text-sm text-gray-500">Ticket Médio</p>
        <p class="text-2xl font-bold text-gray-800">R$ <?= number_format($ticketMedio, 2, ',', '.') ?></p>
      </div>
    </div>

    <!-- Linha do tempo de faturamento -->
    <div class="bg-white shadow-sm rounded-lg p-4 mb-6">
      <div class="flex items-center justify-between mb-2">
        <h2 class="text-lg font-semibold text-gray-800">Faturamento por Mês</h2>
        <span class="text-xs text-gray-500">
          <?= count($faturamentoMensalLabels) ? 'Baseado no período selecionado' : 'Sem dados suficientes' ?>
        </span>
      </div>
      <div class="chart-container">
        <canvas id="faturamentoLinha"></canvas>
      </div>
    </div>

    <!-- Top serviços + Ranking de profissionais -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
      <div class="bg-white shadow-sm rounded-lg p-4">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Serviços Mais Procurados</h2>
        <div class="chart-container">
          <canvas id="servicosChart"></canvas>
        </div>
      </div>

      <div class="bg-white shadow-sm rounded-lg p-4">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Ranking de Profissionais</h2>
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Profissional</th>
                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Atend.</th>
                <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">Faturamento</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <?php if (!empty($rankingProfissionais)): ?>
                <?php foreach ($rankingProfissionais as $row): ?>
                  <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 text-sm text-gray-900"><?= htmlspecialchars($row['funcionario']) ?></td>
                    <td class="px-4 py-3 text-sm text-gray-700 text-right"><?= (int)($row['qtd'] ?? 0) ?></td>
                    <td class="px-4 py-3 text-sm text-gray-700 text-right">
                      R$ <?= number_format((float)($row['valor'] ?? 0), 2, ',', '.') ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr><td colspan="3" class="px-4 py-4 text-center text-gray-500">Sem dados de ranking.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Agendamentos recentes -->
    <div class="bg-white shadow-sm rounded-lg p-6 mb-6">
      <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-semibold text-gray-800">Agendamentos Recentes</h2>
        <span class="text-xs text-gray-500">
          Total no período: <strong><?= (int)$totalAgendamentos ?></strong>
        </span>
      </div>
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Cliente</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Serviço</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Profissional</th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Data/Hora</th>
              <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Valor</th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <?php if (!empty($agendamentosRecentes)): ?>
              <?php foreach ($agendamentosRecentes as $ag): ?>
                <tr class="hover:bg-gray-50 transition">
                  <td class="px-6 py-4 text-sm text-gray-900"><?= htmlspecialchars($ag['cliente']) ?></td>
                  <td class="px-6 py-4 text-sm text-gray-700"><?= htmlspecialchars($ag['servico']) ?></td>
                  <td class="px-6 py-4 text-sm text-gray-700"><?= htmlspecialchars($ag['funcionario']) ?></td>
                  <td class="px-6 py-4 text-sm text-gray-700">
                    <?= date('d/m/Y - H:i', strtotime($ag['data_hora_agendamento'])) ?>
                  </td>
                  <td class="px-6 py-4 text-sm text-gray-700 text-right">
                    R$ <?= number_format((float)$ag['valor'], 2, ',', '.') ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="5" class="text-center py-4 text-gray-500">Nenhum agendamento encontrado.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Rodapé -->
    <div class="text-center text-xs text-gray-400 mt-8">
      <p>CRM ThiJess — Relatórios</p>
    </div>

    <!-- ========== /MIOLO NOVO ========== -->

  </main>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  // Faturamento por mês (linha)
  (function () {
    const el = document.getElementById('faturamentoLinha');
    if (!el) return;
    const labels = <?= json_encode(array_values($faturamentoMensalLabels), JSON_UNESCAPED_UNICODE) ?>;
    const dataVals = <?= json_encode(array_values($faturamentoMensalValores), JSON_UNESCAPED_UNICODE) ?>;

    if (!Array.isArray(labels) || !labels.length || !Array.isArray(dataVals) || !dataVals.length) {
      el.parentElement.innerHTML = '<p class="text-sm text-gray-500">Sem dados suficientes para exibir o gráfico de faturamento mensal.</p>';
      return;
    }

    new Chart(el.getContext('2d'), {
      type: 'line',
      data: {
        labels,
        datasets: [{
          label: 'Faturamento',
          data: dataVals,
          fill: false,
          borderWidth: 2,
          tension: 0.25,
          pointRadius: 3
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          y: {
            ticks: {
              callback: (v)=> 'R$ ' + Number(v).toLocaleString('pt-BR', {minimumFractionDigits:0})
            }
          }
        }
      }
    });
  })();

  // Serviços mais procurados (doughnut)
  (function () {
    const el = document.getElementById('servicosChart');
    if (!el) return;
    const labels = <?= json_encode(array_values($servicosLabels), JSON_UNESCAPED_UNICODE) ?>;
    const dataVals = <?= json_encode(array_values($servicosValores), JSON_UNESCAPED_UNICODE) ?>;

    if (!Array.isArray(labels) || !labels.length || !Array.isArray(dataVals) || !dataVals.length) {
      el.parentElement.innerHTML = '<p class="text-sm text-gray-500">Sem dados suficientes para exibir os serviços mais procurados.</p>';
      return;
    }

    new Chart(el.getContext('2d'), {
      type: 'doughnut',
      data: {
        labels,
        datasets: [{
          data: dataVals,
          backgroundColor: [
            'rgba(107, 70, 193, 0.7)',
            'rgba(74, 85, 162, 0.7)',
            'rgba(65, 105, 225, 0.7)',
            'rgba(102, 51, 153, 0.7)',
            'rgba(147, 112, 219, 0.7)',
            'rgba(186, 104, 200, 0.7)'
          ],
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom' } }
      }
    });
  })();
</script>
</body>
</html>
