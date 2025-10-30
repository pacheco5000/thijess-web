<?php
// Garante que a sessão foi iniciada

function jaExibido($chave = 'DASHBOARD_JA_EXIBIDO') {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
        echo "<pre style='background:#000;color:#0f0;padding:10px'>";
var_dump([
  'totalAgendamentosHoje' => $totalAgendamentosHoje ?? null,
  'novosClientesMes' => $novosClientesMes ?? null,
  'taxaOcupacaoHoje' => $taxaOcupacaoHoje ?? null,
  'proximosAgendamentos' => $proximosAgendamentos ?? null
]);
echo "</pre>";

    }


    if (!isset($_SESSION[$chave])) {
        $_SESSION[$chave] = true;
        return false; // Ainda não foi exibido
    }

    return true; // Já foi exibido
}
?>


<?php
// DEBUG
echo "<!-- DEBUG: VIEW dashboard.php carregada em " . date('H:i:s') . " -->";

if (!function_exists('preencherPeriodos')) {
    function preencherPeriodos($dados, $dias) {
        $resultado = [];
        $map = [];
        foreach ($dados as $d) {
            $map[date('Y-m-d', strtotime($d['dia']))] = $d['total'];
        }
        for ($i = $dias - 1; $i >= 0; $i--) {
            $dia = date('Y-m-d', strtotime("-{$i} day"));
            $resultado[] = [
                'dia' => date('d/m', strtotime($dia)),
                'total' => isset($map[$dia]) ? (float)$map[$dia] : 0
            ];
        }
        return $resultado;
    }
}

$faturamentoData = preencherPeriodos($faturamentoUltimos7Dias ?? [], 7);
$agendamentosData = preencherPeriodos($agendamentosUltimos30Dias ?? [], 30);

$totalFaturamento = array_sum(array_column($faturamentoData, 'total'));
$mediaFaturamento = count($faturamentoData) ? round($totalFaturamento / count($faturamentoData), 2) : 0;
$totalAgendamentos = array_sum(array_column($agendamentosData, 'total'));
$mediaAgendamentos = count($agendamentosData) ? round($totalAgendamentos / count($agendamentosData), 2) : 0;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | CRM ThiJess</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet' />
    <style>
        #calendar {
            max-height: 400px;
            overflow-y: auto;
        }
    </style>
</head>
<body class="bg-gray-100">
<div class="flex min-h-screen">
    <?php $this->gerarMenu(); ?>

    <main class="flex-1 ml-64 p-6">
        <div class="bg-white shadow-sm rounded-lg p-4 mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
            <p class="text-sm text-gray-500 mt-1">Visão geral do sistema</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div class="bg-white shadow-sm rounded-lg p-6 border-l-4 border-blue-500">
                <p class="text-sm font-medium text-gray-500">Agendamentos Hoje</p>
                <p class="text-2xl font-semibold text-gray-800"><?= $totalAgendamentosHoje ?? '0' ?></p>
            </div>
            <div class="bg-white shadow-sm rounded-lg p-6 border-l-4 border-purple-500">
                <p class="text-sm font-medium text-gray-500">Novos Clientes (Mês)</p>
                <p class="text-2xl font-semibold text-gray-800"><?= $novosClientesMes ?? '0' ?></p>
            </div>
            <div class="bg-white shadow-sm rounded-lg p-6 border-l-4 border-yellow-500">
                <p class="text-sm font-medium text-gray-500">Taxa de Ocupação Hoje</p>
                <p class="text-2xl font-semibold text-gray-800"><?= $taxaOcupacaoHoje ?? '0' ?>%</p>
            </div>
        </div>

        <div class="bg-white shadow-sm rounded-lg p-4 mb-6">
            <h2 class="text-lg font-semibold mb-3">Calendário de Agendamentos</h2>
            <div id="calendar"></div>
        </div>

        <div class="bg-white shadow-sm rounded-lg p-4">
            <h2 class="text-lg font-semibold mb-3">Próximos Agendamentos</h2>
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>Data e Hora</th>
                            <th>Cliente</th>
                            <th>Serviço</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($proximosAgendamentos)): ?>
                            <?php foreach ($proximosAgendamentos as $ag): ?>
                                <tr>
                                    <td><?= date('d/m/Y H:i', strtotime($ag['data_hora_agendamento'])) ?></td>
                                    <td><?= htmlspecialchars($ag['cliente']) ?></td>
                                    <td><?= htmlspecialchars($ag['servico']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="3" class="text-center text-gray-500">Nenhum agendamento futuro.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/pt-br.js"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {
    // Inicializa o calendário
    const calendarEl = document.getElementById('calendar');
    const calendar = new FullCalendar.Calendar(calendarEl, {
        locale: 'pt-br',
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth'
        },
        events: [
            <?php foreach ($proximosAgendamentos as $a): ?>
            {
                title: '<?= addslashes($a['cliente']) ?> - <?= addslashes($a['servico']) ?>',
                start: '<?= $a['data_hora_agendamento'] ?>',
                color: '#6b21a8'
            },
            <?php endforeach; ?>
        ]
    });
    calendar.render();
});
</script>
</body>
</html>