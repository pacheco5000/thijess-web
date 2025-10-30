<?php
include_once 'Conexao.class.php';

class Servico extends Conexao
{
    private $id_Servico;
    private $nome;
    private $descricao;
    private $preco;
    private $carga_horaria;

    // Getters e Setters
    public function getIdServico() { return $this->id_Servico; }
    public function setIdServico($id) { $this->id_Servico = $id; }
    public function getNome() { return $this->nome; }
    public function setNome($nome) { $this->nome = $nome; }
    public function getDescricao() { return $this->descricao; }
    public function setDescricao($descricao) { $this->descricao = $descricao; }
    public function getPreco() { return $this->preco; }
    public function setPreco($preco) { $this->preco = $preco; }
    public function getCargaHoraria() { return $this->carga_horaria; }
    public function setCargaHoraria($carga_horaria) { $this->carga_horaria = $carga_horaria; }

// metodo para consultar os servicos
    public function consultarServicoPorNome($nome)
    {
        $sql="SELECT * FROM tb_Servico WHERE nome LIKE :nome";

        try {
            $bd = $this->conectar();
            $stmt = $bd->prepare($sql);
            $stmt->bindValue(':nome', "%$nome%", PDO::PARAM_STR);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_OBJ);
            
        } catch (PDOException $e) {
            error_log("Erro ao consultar funcionário: " . $e->getMessage());
            return false;
        }
    
    }
    
// Método para consultar todos os serviços

    public function listarTodosServicos() {
        $sql = "SELECT * FROM tb_Servico ORDER BY nome";
        
        try {
            $bd = $this->conectar();
            $query = $bd->prepare($sql);
            $query->execute();
            
            return $query->fetchAll(PDO::FETCH_OBJ);
            
        } catch (PDOException $e) {
            error_log("Erro ao listar serviços: " . $e->getMessage());
            return false;
        }
    }

// Método para inserir serviço

    public function inserir_servico($nome, $descricao, $preco, $carga_horaria)
    {
        $this->setNome($nome);
        $this->setDescricao($descricao);
        $this->setPreco($preco);
        $this->setCargaHoraria($carga_horaria);

        $sql = "INSERT INTO tb_Servico 
                (nome, descricao, preco, carga_horaria) 
                VALUES (:nome, :descricao, :preco, :carga_horaria)";

        try {
            $db = $this->conectar();
            $query = $db->prepare($sql);
            $query->bindValue(':nome', $this->getNome(), PDO::PARAM_STR);
            $query->bindValue(':descricao', $this->getDescricao(), PDO::PARAM_STR);
            $query->bindValue(':preco', $this->getPreco(), PDO::PARAM_STR);
            $query->bindValue(':carga_horaria', $this->getCargaHoraria(), PDO::PARAM_INT);
            $query->execute();
            return $db->lastInsertId();
        } catch (PDOException $e) {
            return false;
        }
    }

    // Método para alterar serviço
    public function alterar_servico($id_Servico, $nome, $descricao, $preco, $carga_horaria)
    {
        $this->setIdServico($id_Servico);
        $this->setNome($nome);
        $this->setDescricao($descricao);
        $this->setPreco($preco);
        $this->setCargaHoraria($carga_horaria);
    
        $sql = "UPDATE tb_servico SET 
                    nome = :nome, 
                    descricao = :descricao,
                    preco = :preco,
                    carga_horaria = :carga_horaria
                WHERE id_Servico = :id_Servico";
    
        try {
            $db = $this->conectar();
            $query = $db->prepare($sql);
            $query->bindValue(':nome', $this->getNome(), PDO::PARAM_STR);
            $query->bindValue(':descricao', $this->getDescricao(), PDO::PARAM_STR);
            $query->bindValue(':preco', $this->getPreco());
            $query->bindValue(':carga_horaria', $this->getCargaHoraria(), PDO::PARAM_INT);
            $query->bindValue(':id_Servico', $this->getIdServico(), PDO::PARAM_INT);
            return $query->execute();
        } catch (PDOException $e) {
            error_log("Erro ao alterar serviço: " . $e->getMessage());
            return false;
        }
    }
    


    // Método para excluir serviço
    public function excluir_servico($id_Servico)
    {
        $this->setIdServico($id_Servico);

        $sql = "DELETE FROM tb_servico WHERE id_Servico = :id_Servico";

        try {
            $db = $this->conectar();
            $query = $db->prepare($sql);
            $query->bindValue(':id_Servico', $this->getIdServico(), PDO::PARAM_INT);
            return $query->execute();
        } catch (PDOException $e) {
            return false;
        }
    }


    public function buscarDuracaoPorId($idServico) {
    $db = $this->conectar();
    $query = $db->prepare("SELECT carga_horaria FROM tb_servico WHERE id_servico = :id");
    $query->bindValue(':id', $idServico, PDO::PARAM_INT);
    $query->execute();
    return $query->fetchColumn(); // já retorna em minutos
}


}


?>