<?php
include_once 'Conexao.class.php';

class Agendamentos extends Conexao
{
    private $id_Agendamentos;
    private $id_Cliente;
    private $id_Funcionario;
    private $id_Servico;
    private $data_hora_agendamento;

    // Getters e Setters
    public function getIdAgendamentos() { return $this->id_Agendamentos; }
    public function setIdAgendamentos($id) { $this->id_Agendamentos = $id; }
    public function getIdCliente() { return $this->id_Cliente; }
    public function setIdCliente($id) { $this->id_Cliente = $id; }
    public function getIdFuncionario() { return $this->id_Funcionario; }
    public function setIdFuncionario($id) { $this->id_Funcionario = $id; }
    public function getIdServico() { return $this->id_Servico; }
    public function setIdServico($id) { $this->id_Servico = $id; }
    public function getDataHoraagendamento() { return $this->data_hora_agendamento; }
    public function setDataHoraagendamento($data) { $this->data_hora_agendamento = $data; }

    // Inserção com verificação de conflito
    public function inserir_agendamentos($id_cliente, $id_funcionario, $id_servico, $data_hora_agendamento)
{
    echo "<script>console.log('🔧 Iniciando inserção');</script>";

    $this->setIdCliente($id_cliente);
    $this->setIdFuncionario($id_funcionario);
    $this->setIdServico($id_servico);
    $this->setDataHoraagendamento($data_hora_agendamento);

    echo "<script>console.log('👥 Cliente: $id_cliente | Funcionário: $id_funcionario | Serviço: $id_servico');</script>";
    echo "<script>console.log('🕒 Data e Hora: $data_hora_agendamento');</script>";

    // Buscar carga horária do serviço
    $carga_horaria = $this->buscarCargaHorariaServico($id_servico);
    echo "<script>console.log('⏳ Carga horária do serviço: $carga_horaria min');</script>";

    // Verificar conflito de horário
    if ($this->verificarConflito($id_funcionario, $id_cliente, $data_hora_agendamento, $carga_horaria)) {
        echo "<script>alert('❌ Conflito de horário detectado com outro agendamento.');</script>";
        return false;
    }

    // Inserir no banco
    $sql = "INSERT INTO tb_agendamentos (id_cliente, id_funcionario, id_servico, data_hora_agendamento)
            VALUES (:id_cliente, :id_funcionario, :id_servico, :data_hora_agendamento)";

    try {
        $db = $this->conectar();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(':id_cliente', $id_cliente, PDO::PARAM_INT);
        $stmt->bindValue(':id_funcionario', $id_funcionario, PDO::PARAM_INT);
        $stmt->bindValue(':id_servico', $id_servico, PDO::PARAM_INT);
        $stmt->bindValue(':data_hora_agendamento', $data_hora_agendamento, PDO::PARAM_STR);

        if ($stmt->execute()) {
           
            return true;
        } else {
            
            return false;
        }
    } catch (PDOException $e) {
        
        return false;
    }
}


    public function buscarCargaHorariaServico($id_servico)
    {
        $db = $this->conectar();
        $sql = "SELECT carga_horaria FROM tb_servico WHERE id_servico = :id";
        $stmt = $db->prepare($sql);
        $stmt->bindValue(':id', $id_servico, PDO::PARAM_INT);
        $stmt->execute();

        $res = $stmt->fetch(PDO::FETCH_ASSOC);
        return $res ? (int)$res['carga_horaria'] : 30;
    }

   public function verificarConflito($id_funcionario, $id_cliente, $data_hora_inicio, $carga_horaria)
{
    $hora_inicio = date('Y-m-d H:i:s', strtotime($data_hora_inicio));
    $hora_fim = date('Y-m-d H:i:s', strtotime("$data_hora_inicio +$carga_horaria minutes"));

    $sql = "SELECT * FROM tb_agendamentos a
            JOIN tb_servico s ON a.id_servico = s.id_servico
            WHERE (
                a.id_funcionario = :id_funcionario OR a.id_cliente = :id_cliente
            )
            AND a.data_hora_agendamento < :fim
            AND DATE_ADD(a.data_hora_agendamento, INTERVAL s.carga_horaria MINUTE) > :inicio";

    try {
        $db = $this->conectar();
        $stmt = $db->prepare($sql);
        $stmt->bindValue(':id_funcionario', $id_funcionario, PDO::PARAM_INT);
        $stmt->bindValue(':id_cliente', $id_cliente, PDO::PARAM_INT);
        $stmt->bindValue(':inicio', $hora_inicio);
        $stmt->bindValue(':fim', $hora_fim);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    } catch (PDOException $e) {
        echo "<script>alert('Erro ao verificar conflito: " . $e->getMessage() . "');</script>";
        return true;
    }
}



public function listarTodosAgendamentos()
{
    $sql = "SELECT 
                a.id_Agendamentos AS id_agendamento,
                a.id_Cliente AS id_cliente,
                a.id_Funcionario AS id_funcionario,
                a.id_Servico AS id_servico,
                a.data_hora_agendamento AS data_hora_agendamento,
                c.nome AS nome_cliente,
                f.nome AS nome_funcionario,
                s.nome AS nome_servico,
                s.preco AS preco_servico,
                s.carga_horaria AS servico_duracao
            FROM tb_agendamentos a
            INNER JOIN tb_cliente c ON a.id_Cliente = c.id_Cliente
            INNER JOIN tb_funcionario f ON a.id_Funcionario = f.id_Funcionario
            INNER JOIN tb_servico s ON a.id_Servico = s.id_Servico
            WHERE a.data_hora_agendamento >= NOW()
            ORDER BY a.data_hora_agendamento ASC";

    try {
        $db = $this->conectar();
        $query = $db->prepare($sql);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_OBJ);
    } catch (PDOException $e) {
        error_log("Erro ao listar agendamentos: " . $e->getMessage());
        return [];
    }
}


    public function excluir_agendamentos($id_agendamento)
    {
        $this->setIdAgendamentos($id_agendamento);
        $sql = "DELETE FROM tb_agendamentos WHERE id_Agendamentos = :id_agendamento";

        try {
            $db = $this->conectar();
            $query = $db->prepare($sql);
            $query->bindValue(':id_agendamento', $this->getIdAgendamentos(), PDO::PARAM_INT);
            return $query->execute();
        } catch (PDOException $e) {
            error_log("Erro ao excluir agendamento: " . $e->getMessage());
            return false;
        }
    }

    public function alterar_Agendamentos($id_agendamento, $id_cliente, $id_funcionario, $id_servico, $data_hora_agendamento)
    {
        $this->setIdAgendamentos($id_agendamento);
        $this->setIdCliente($id_cliente);
        $this->setIdFuncionario($id_funcionario);
        $this->setIdServico($id_servico);
        $this->setDataHoraagendamento($data_hora_agendamento);

        $sql = "UPDATE tb_agendamentos SET 
                    id_Cliente = :id_cliente,
                    id_Funcionario = :id_funcionario,
                    id_Servico = :id_servico,
                    data_hora_agendamento = :data_hora_agendamento
                WHERE id_Agendamentos = :id_agendamento";

        try {
            $db = $this->conectar();
            $query = $db->prepare($sql);
            $query->bindValue(':id_cliente', $this->getIdCliente(), PDO::PARAM_INT);
            $query->bindValue(':id_funcionario', $this->getIdFuncionario(), PDO::PARAM_INT);
            $query->bindValue(':id_servico', $this->getIdServico(), PDO::PARAM_INT);
            $query->bindValue(':data_hora_agendamento', $this->getDataHoraagendamento(), PDO::PARAM_STR);
            $query->bindValue(':id_agendamento', $this->getIdAgendamentos(), PDO::PARAM_INT);
            return $query->execute();
        } catch (PDOException $e) {
            
            return false;
        }
    }

    public function consultarAgendamentoPorNome($id_Agendamentos)
    {
        $sql = "SELECT 
                    ag.id_Agendamentos AS id_agendamento,
                    ag.id_Servico AS id_servico, -- ✅ ESSA LINHA FALTAVA
                    ag.data_hora_agendamento AS data_hora_agendamento,
                    cl.id_Cliente AS id_cliente,
                    cl.nome AS nome_cliente,
                    cl.telefone AS telefone_cliente,
                    cl.observacoes AS observacoes_cliente,
                    cl.pontos_fidelidade AS pontos_cliente,
                    fn.nome AS nome_funcionario,
                    sv.nome AS nome_servico,
                    sv.preco AS preco_servico
                FROM tb_Agendamentos ag
                JOIN tb_Cliente cl ON ag.id_Cliente = cl.id_Cliente
                JOIN tb_Funcionario fn ON ag.id_Funcionario = fn.id_Funcionario
                JOIN tb_Servico sv ON ag.id_Servico = sv.id_Servico
                WHERE ag.id_Agendamentos LIKE :id_Agendamentos
                  AND ag.data_hora_agendamento >= NOW()";
    
        try {
            $bd = $this->conectar();
            $stmt = $bd->prepare($sql);
            $stmt->bindValue(':id_Agendamentos', "%$id_Agendamentos%", PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log("Erro ao consultar agendamento: " . $e->getMessage());
            return false;
        }
    }
    

    public function listarPorFuncionarioEData($idFuncionario, $data)
    {
        $db = $this->conectar();
        $query = $db->prepare("SELECT data_hora_agendamento, s.carga_horaria as duracao
                               FROM tb_agendamentos a
                               JOIN tb_servico s ON a.id_servico = s.id_servico
                               WHERE a.id_funcionario = :id AND DATE(data_hora_agendamento) = :data");
        $query->bindValue(':id', $idFuncionario, PDO::PARAM_INT);
        $query->bindValue(':data', $data);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }
}
