<?php
include_once 'Conexao.class.php';

class Dashboard extends Conexao
{
    public function totalAgendamentosHoje()
    {
        try {
            $db = $this->conectar();
            $sql = "SELECT COUNT(*) as total FROM tb_agendamentos WHERE DATE(data_hora_agendamento) = CURDATE()";
            $query = $db->prepare($sql);
            $query->execute();
            $resultado = $query->fetch(PDO::FETCH_ASSOC);
            return $resultado['total'] ?? 0;
        } catch (PDOException $e) {
            error_log("Erro ao buscar agendamentos de hoje: " . $e->getMessage());
            return 0;
        }
    }

    public function faturamentoMensal()
    {
        try {
            $db = $this->conectar();
            $sql = "SELECT SUM(valor_final) as total FROM tb_transacoes 
                    WHERE MONTH(data_conclusao) = MONTH(CURDATE()) 
                    AND YEAR(data_conclusao) = YEAR(CURDATE())";
            $query = $db->prepare($sql);
            $query->execute();
            $resultado = $query->fetch(PDO::FETCH_ASSOC);
            return $resultado['total'] ?? 0;
        } catch (PDOException $e) {
            error_log("Erro ao buscar faturamento mensal: " . $e->getMessage());
            return 0;
        }
    }

    public function novosClientesMes()
    {
        try {
            $db = $this->conectar();
            $sql = "SELECT COUNT(*) as total FROM tb_cliente 
                    WHERE MONTH(dt_cadastro) = MONTH(CURDATE()) 
                    AND YEAR(dt_cadastro) = YEAR(CURDATE())";
            $query = $db->prepare($sql);
            $query->execute();
            $resultado = $query->fetch(PDO::FETCH_ASSOC);
            return $resultado['total'] ?? 0;
        } catch (PDOException $e) {
            error_log("Erro ao buscar novos clientes do mês: " . $e->getMessage());
            return 0;
        }
    }

    public function mediaAvaliacoes()
    {
        try {
            $db = $this->conectar();
            $sql = "SELECT ROUND(AVG(nota), 1) as media, COUNT(*) as total FROM tb_feedback";
            $query = $db->prepare($sql);
            $query->execute();
            return $query->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erro ao calcular média de avaliações: " . $e->getMessage());
            return [
                'media' => 0,
                'total' => 0
            ];
        }
    }

    /** NOVOS MÉTODOS **/

    // 1. Taxa de ocupação de hoje
    public function taxaOcupacaoHoje()
    {
        try {
            $db = $this->conectar();
            $sqlFunc = "SELECT COUNT(*) FROM tb_funcionario";
            $sqlAgendados = "SELECT COUNT(*) FROM tb_agendamentos WHERE DATE(data_hora_agendamento) = CURDATE()";

            $totalFunc = $db->query($sqlFunc)->fetchColumn();
            $agendados = $db->query($sqlAgendados)->fetchColumn();

            $slotsDia = $totalFunc * 10; // supondo 10 horários/dia por funcionário
            return $slotsDia > 0 ? round(($agendados / $slotsDia) * 100, 1) : 0;
        } catch (PDOException $e) {
            error_log("Erro ao calcular taxa de ocupação: " . $e->getMessage());
            return 0;
        }
    }

    // 2. Agendamentos nos próximos 7 dias
    public function agendamentosProximos7Dias()
    {
        try {
            $db = $this->conectar();
            $sql = "SELECT COUNT(*) FROM tb_agendamentos WHERE data_hora_agendamento BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)";
            return $db->query($sql)->fetchColumn();
        } catch (PDOException $e) {
            error_log("Erro ao buscar agendamentos futuros: " . $e->getMessage());
            return 0;
        }
    }

    // 3. Faturamento dos últimos 7 dias (para gráfico)
    public function faturamentoUltimos7Dias()
    {
        try {
            $db = $this->conectar();
            $sql = "SELECT DATE(data_conclusao) as dia, SUM(valor_final) as total 
                    FROM tb_transacoes 
                    WHERE data_conclusao >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
                    GROUP BY DATE(data_conclusao) ORDER BY dia ASC";
            return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erro ao buscar faturamento últimos 7 dias: " . $e->getMessage());
            return [];
        }
    }

    // 4. Agendamentos últimos 30 dias (para gráfico)
    public function agendamentosUltimos30Dias()
    {
        try {
            $db = $this->conectar();
            $sql = "SELECT DATE(data_hora_agendamento) as dia, COUNT(*) as total 
                    FROM tb_agendamentos 
                    WHERE data_hora_agendamento >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
                    GROUP BY DATE(data_hora_agendamento) ORDER BY dia ASC";
            return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erro ao buscar agendamentos últimos 30 dias: " . $e->getMessage());
            return [];
        }
    }

    // 5. Próximos 5 agendamentos (cliente, serviço, data/hora)
    public function proximosAgendamentos()
    {
        try {
            $db = $this->conectar();
            $sql = "SELECT a.data_hora_agendamento, c.nome as cliente, s.nome as servico 
                    FROM tb_agendamentos a
                    JOIN tb_cliente c ON a.id_cliente = c.id_cliente
                    JOIN tb_servico s ON a.id_servico = s.id_servico
                    WHERE a.data_hora_agendamento >= NOW()
                    ORDER BY a.data_hora_agendamento ASC LIMIT 5";
            return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erro ao buscar próximos agendamentos: " . $e->getMessage());
            return [];
        }
    }

    // Método de teste já existente
    public function popularTransacoesTeste()
    {
        try {
            $db = $this->conectar();
            $sql = "INSERT INTO tb_transacoes (id_Cliente, id_Servico, id_Agendamentos, data_conclusao, valor_final, satisfacao, pontos_gerados)
                    VALUES (:id_Cliente, :id_Servico, :id_Agendamentos, NOW(), :valor_final, :satisfacao, :pontos_gerados)";
            $query = $db->prepare($sql);
            $query->bindValue(':id_Cliente', 1, PDO::PARAM_INT);
            $query->bindValue(':id_Servico', 1, PDO::PARAM_INT);
            $query->bindValue(':id_Agendamentos', 45, PDO::PARAM_INT);
            $query->bindValue(':valor_final', 150.00, PDO::PARAM_STR);
            $query->bindValue(':satisfacao', '5', PDO::PARAM_STR);
            $query->bindValue(':pontos_gerados', 10, PDO::PARAM_INT);
            return $query->execute();
        } catch (PDOException $e) {
            error_log("Erro ao inserir transação de teste: " . $e->getMessage());
            return false;
        }
    }
}
?>
