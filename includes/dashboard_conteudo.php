<?php
// includes/componentes/dashboard_conteudo.php
?>

<!-- Gráfico de Faturamento Mensal e Calendário -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <!-- Gráfico de Faturamento -->
    <div class="bg-white shadow-sm rounded-lg p-6 lg:col-span-2">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-semibold text-gray-800">Faturamento Mensal</h2>
            <select class="form-control form-control-sm w-auto">
                <option>Ultimos 6 meses</option>
                <option>Este ano</option>
                <option>Ano passado</option>
            </select>
        </div>
        <div class="h-64">
            <canvas id="graficoFaturamento"></canvas>
        </div>
    </div>

    <!-- Calendário de Agendamentos -->
    <div class="bg-white shadow-sm rounded-lg p-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Agenda</h2>
        <div id="calendar"></div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Gráfico
        const ctx = document.getElementById('graficoFaturamento');
        if (ctx) {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun'],
                    datasets: [{
                        label: 'Faturamento (R$)',
                        data: [18500, 19200, 21000, 19800, 22400, 24850],
                        backgroundColor: '#8b5cf6',
                        borderRadius: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: val => 'R$ ' + val.toLocaleString('pt-BR')
                            }
                        },
                        x: { grid: { display: false } }
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: ctx => 'R$ ' + ctx.raw.toLocaleString('pt-BR')
                            }
                        }
                    }
                }
            });
        }

        // Calendário
        const calendarEl = document.getElementById('calendar');
        if (calendarEl) {
            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'timeGridDay',
                locale: 'pt-br',
                slotMinTime: '08:00:00',
                slotMaxTime: '20:00:00',
                slotDuration: '00:30:00',
                allDaySlot: false,
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                events: [
                    {
                        title: 'Corte - Ana',
                        start: new Date().setHours(10, 0),
                        end: new Date().setHours(11, 0),
                        color: '#8b5cf6'
                    },
                    {
                        title: 'Manicure - Joana',
                        start: new Date().setHours(14, 0),
                        end: new Date().setHours(14, 30),
                        color: '#ec4899'
                    }
                ],
                height: 'auto'
            });
            calendar.render();
        }
    });
</script>

<!-- Importar idioma PT-BR para o FullCalendar -->
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/locales-all.global.min.js"></script>
