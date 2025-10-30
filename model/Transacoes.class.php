<?php
include_once 'Conexao.class.php';

class Transacoes extends Conexao
{
    private $id_Transacoes;
    private $id_Cliente;
    private $id_Servico;
    private $id_Agendamentos;
    private $data_conclusao;
    private $valor_final;
    private $satisfacao;
    private $pontos_gerados;

    // Getters e Setters
    public function getIdTransacoes() { return $this->id_Transacoes; }
    public function setIdTransacoes($id) { $this->id_Transacoes = $id; }
    public function getIdCliente() { return $this->id_Cliente; }
    public function setIdCliente($id) { $this->id_Cliente = $id; }
    public function getIdServico() { return $this->id_Servico; }
    public function setIdServico($id) { $this->id_Servico = $id; }
    public function getIdAgendamentos() { return $this->id_Agendamentos; }
    public function setIdAgendamentos($id) { $this->id_Agendamentos = $id; }
    public function getDataConclusao() { return $this->data_conclusao; }
    public function setDataConclusao($data) { $this->data_conclusao = $data; }
    public function getValorFinal() { return $this->valor_final; }
    public function setValorFinal($valor) { $this->valor_final = $valor; }
    public function getSatisfacao() { return $this->satisfacao; }
    public function setSatisfacao($satisfacao) { $this->satisfacao = $satisfacao; }
    public function getPontosGerados() { return $this->pontos_gerados; }
    public function setPontosGerados($pontos) { $this->pontos_gerados = $pontos; }

    // Método para registrar transação
    public function inserir_transacao($id_cliente, $id_servico, $id_agendamento, $data_conclusao, $valor_final, $forma_pagamento, $satisfacao, $pontos_gerados)
{
    $sql = "INSERT INTO tb_transacoes 
            (id_Cliente, id_Servico, id_Agendamentos, data_conclusao, valor_final, forma_pagamento, satisfacao, pontos_gerados) 
            VALUES 
            (:id_cliente, :id_servico, :id_agendamento, :data_conclusao, :valor_final, :forma_pagamento, :satisfacao, :pontos_gerados)";

    try {
        $db = $this->conectar();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(':id_cliente', $id_cliente, PDO::PARAM_INT);
        $stmt->bindValue(':id_servico', $id_servico, PDO::PARAM_INT);
        $stmt->bindValue(':id_agendamento', $id_agendamento, PDO::PARAM_INT);
        $stmt->bindValue(':data_conclusao', $data_conclusao);
        $stmt->bindValue(':valor_final', str_replace(',', '.', $valor_final));
        $stmt->bindValue(':forma_pagamento', $forma_pagamento);
        $stmt->bindValue(':satisfacao', $satisfacao, PDO::PARAM_INT);
        $stmt->bindValue(':pontos_gerados', $pontos_gerados, PDO::PARAM_INT);
        return $stmt->execute();
    } 
    catch (PDOException $e) {
        return false;
    }
     
}


    // Método para buscar transação por ID
    public function buscarPorId($id_Transacoes)
    {
        $this->setIdTransacoes($id_Transacoes);

        $sql = "SELECT t.*, c.nome as cliente_nome, s.nome as servico_nome 
                FROM tb_Transacoes t
                JOIN tb_Cliente c ON t.id_Cliente = c.id_Cliente
                JOIN tb_Servico s ON t.id_Servico = s.id_Servico
                WHERE id_Transacoes = :id_Transacoes";

        try {
            $bd = $this->conectar();
            $query = $bd->prepare($sql);
            $query->bindValue(':id_Transacoes', $this->getIdTransacoes(), PDO::PARAM_INT);
            $query->execute();
            return $query->fetch(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return false;
        }
    }

    // Método para listar todas as transações
    public function listarTodos($filtro = null, $data_inicio = null, $data_fim = null)
    {
        $sql = "SELECT t.*, c.nome as cliente_nome, s.nome as servico_nome 
                FROM tb_Transacoes t
                JOIN tb_Cliente c ON t.id_Cliente = c.id_Cliente
                JOIN tb_Servico s ON t.id_Servico = s.id_Servico
                WHERE 1=1";

        if ($filtro) {
            $sql .= " AND (c.nome LIKE :filtro OR s.nome LIKE :filtro)";
        }

        if ($data_inicio && $data_fim) {
            $sql .= " AND t.data_conclusao BETWEEN :data_inicio AND :data_fim";
        }

        $sql .= " ORDER BY t.data_conclusao DESC";

        try {
            $bd = $this->conectar();
            $query = $bd->prepare($sql);
            
            if ($filtro) {
                $query->bindValue(':filtro', "%$filtro%", PDO::PARAM_STR);
            }
            
            if ($data_inicio && $data_fim) {
                $query->bindValue(':data_inicio', $data_inicio, PDO::PARAM_STR);
                $query->bindValue(':data_fim', $data_fim, PDO::PARAM_STR);
            }
            
            $query->execute();
            return $query->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return false;
        }
    }

    // Método para listar transações por cliente
    public function listarPorCliente($id_Cliente)
    {
        $this->setIdCliente($id_Cliente);

        $sql = "SELECT t.*, s.nome as servico_nome 
                FROM tb_Transacoes t
                JOIN tb_Servico s ON t.id_Servico = s.id_Servico
                WHERE t.id_Cliente = :id_Cliente
                ORDER BY t.data_conclusao DESC";

        try {
            $bd = $this->conectar();
            $query = $bd->prepare($sql);
            $query->bindValue(':id_Cliente', $this->getIdCliente(), PDO::PARAM_INT);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return false;
        }
    }
}
?>