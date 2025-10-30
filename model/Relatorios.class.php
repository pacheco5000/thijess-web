<?php
include_once 'Conexao.class.php';

class Relatorios extends Conexao
{
    // Retorna o total de clientes ativos
    public function totalClientesAtivos()
    {
        $db = $this->conectar();
        $sql = "SELECT COUNT(*) AS total FROM tb_cliente";
        $stmt = $db->query($sql);
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    }


    // Retorna o total de agendamentos (pode filtrar por período)
    public function totalAgendamentos($inicio = null, $fim = null)
    {
        $db = $this->conectar();
        $sql = "SELECT COUNT(*) AS total FROM tb_agendamentos WHERE 1=1";
        $params = [];

        if ($inicio && $fim) {
            $sql .= " AND DATE(data_hora_agendamento) BETWEEN ? AND ?";
            $params = [$inicio, $fim];
        }

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    }

    // Retorna o faturamento total (somando tb_transacoes)
    public function faturamentoTotal($inicio = null, $fim = null)
    {
        $db = $this->conectar();
        $sql = "SELECT SUM(valor_final) AS total FROM tb_transacoes WHERE 1=1";
        $params = [];

        if ($inicio && $fim) {
            $sql .= " AND DATE(data_conclusao) BETWEEN ? AND ?";
            $params = [$inicio, $fim];
        }

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;
    }

    // Retorna os serviços mais populares (para gráfico e card)
    public function servicosPopulares()
    {
        $db = $this->conectar();
        $sql = "SELECT s.nome, COUNT(*) AS total 
                FROM tb_agendamentos a
                JOIN tb_servico s ON s.id_servico = a.id_servico
                GROUP BY s.nome 
                ORDER BY total DESC";
        $stmt = $db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Retorna a distribuição dos métodos de pagamento
    

    // Retorna os últimos 10 agendamentos para exibir na tabela
    public function agendamentosRecentes()
{
    $db = $this->conectar();
    $sql = "SELECT c.nome AS cliente, 
                   s.nome AS servico, 
                   f.nome AS funcionario,
                   a.data_hora_agendamento, 
                   COALESCE(t.valor_final, s.preco) AS valor
            FROM tb_agendamentos a
            JOIN tb_cliente c ON c.id_cliente = a.id_cliente
            JOIN tb_funcionario f ON f.id_funcionario = a.id_funcionario
            JOIN tb_servico s ON s.id_servico = a.id_servico
            LEFT JOIN tb_transacoes t ON t.id_agendamentos = a.id_agendamentos
            ORDER BY a.data_hora_agendamento DESC 
            LIMIT 10";
    $stmt = $db->query($sql);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}



}
