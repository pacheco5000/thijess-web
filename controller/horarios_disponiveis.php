<?php
require_once '../model/Agendamentos.class.php';
header('Content-Type: application/json');

// Recebe os dados da requisição
$id_funcionario = $_POST['id_funcionario'] ?? null;
$id_servico = $_POST['id_servico'] ?? null;
$data = $_POST['data'] ?? null;

if (!$id_funcionario || !$id_servico || !$data) {
    echo json_encode([]);
    exit;
}

$agendamento = new Agendamentos();

// Pega os agendamentos já marcados para o funcionário nesse dia
$agendamentos = $agendamento->listarPorFuncionarioEData($id_funcionario, $data);

// Pega a carga horária do serviço a ser agendado
$carga_horaria = $agendamento->buscarCargaHorariaServico($id_servico);

// Gera todos os horários possíveis (de 08:00 às 16:00, por ex.)
$inicio = new DateTime($data . ' 08:00');
$fim = new DateTime($data . ' 18:00');
$intervalo = new DateInterval("PT{$carga_horaria}M");

$horariosDisponiveis = [];
for ($hora = clone $inicio; $hora <= $fim; $hora->add($intervalo)) {
    $inicioNovo = clone $hora;
    $fimNovo = (clone $hora)->add($intervalo);

    $temConflito = false;
    foreach ($agendamentos as $ag) {
        $inicioExistente = new DateTime($ag['data_hora_agendamento']);
        $fimExistente = (clone $inicioExistente)->add(new DateInterval("PT{$ag['duracao']}M"));

        if (
            $inicioNovo < $fimExistente &&
            $fimNovo > $inicioExistente
        ) {
            $temConflito = true;
            break;
        }
    }

    if (!$temConflito) {
        $horariosDisponiveis[] = $hora->format('H:i');
    }
}

echo json_encode($horariosDisponiveis);
