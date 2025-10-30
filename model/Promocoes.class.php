<?php
include_once 'Conexao.class.php';

class Promocoes extends Conexao
{
    private $id;
    private $nome;
    private $descricao;
    private $desconto_percentual;
    private $data_inicio;
    private $data_fim;
    private $ativa;

    // Getters e Setters
    public function getId() {
        return $this->id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function getNome() {
        return $this->nome;
    }

    public function setNome($nome) {
        $this->nome = $nome;
    }

    public function getDescricao() {
        return $this->descricao;
    }

    public function setDescricao($descricao) {
        $this->descricao = $descricao;
    }

    public function getDesconto_percentual() {
        return $this->desconto_percentual;
    }

    public function setDesconto_percentual($desconto_percentual) {
        $this->desconto_percentual = $desconto_percentual;
    }

    public function getData_inicio() {
        return $this->data_inicio;
    }

    public function setData_inicio($data_inicio) {
        $this->data_inicio = $data_inicio;
    }

    public function getData_fim() {
        return $this->data_fim;
    }

    public function setData_fim($data_fim) {
        $this->data_fim = $data_fim;
    }

    public function getAtiva() {
        return $this->ativa;
    }

    public function setAtiva($ativa) {
        $this->ativa = $ativa;
    }


    // Método para inserir promoção
    public function inserir_promocao($nome, $descricao, $desconto_percentual, $data_inicio, $data_fim)
{
    // Corrigido: usar setNome, setDescricao e setDesconto_Percentual (não get)
    $this->setNome($nome);
    $this->setDescricao($descricao);
    $this->setDesconto_Percentual($desconto_percentual);
    $this->setData_inicio($data_inicio);
    $this->setData_fim($data_fim);

    // Corrigido: o SQL estava com erro de digitação (;descricao -> :descricao)
    $sql = "INSERT INTO tb_promocoes 
            (nome, descricao, desconto_percentual, data_inicio, data_fim) 
            VALUES (:nome, :descricao, :desconto_percentual, :data_inicio, :data_fim)";

    try {
        $db = $this->conectar();
        $query = $db->prepare($sql);
        
        $query->bindValue(':nome', $this->getNome(), PDO::PARAM_STR);
        $query->bindValue(':descricao', $this->getDescricao(), PDO::PARAM_STR);
        $query->bindValue(':desconto_percentual', $this->getDesconto_Percentual(), PDO::PARAM_STR);
        $query->bindValue(':data_inicio', $this->getData_inicio(), PDO::PARAM_STR);
        $query->bindValue(':data_fim', $this->getData_fim(), PDO::PARAM_STR);

        $query->execute();
        return $db->lastInsertId(); // retorna o ID da nova promoção inserida
    } catch (PDOException $e) {
        error_log("Erro ao inserir promoção: " . $e->getMessage());
        return false;
    }
}


    //consultar promocoes por nome 

    public function consultarPromocoesPorNome($nome){
        $sql = "SELECT * FROM tb_promocoes WHERE nome LIKE :nome";

        try {
            $bd = $this->conectar();
            $stmt = $bd->prepare($sql);
            $stmt->bindValue(':nome', "%$nome%", PDO::PARAM_STR);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_OBJ);
            
        } catch (PDOException $e) {
            error_log("Erro ao consultar Promoçoes: " . $e->getMessage());
            return false;
        }
    }

     // Método para alterar serviço
     public function alterar_promocao($id, $nome, $descricao, $desconto_percentual, $data_inicio, $data_fim)
{
    $this->setId($id);
    $this->setNome($nome);
    $this->setDescricao($descricao);
    $this->setDesconto_Percentual($desconto_percentual);
    $this->setData_Inicio($data_inicio);
    $this->setData_Fim($data_fim);

    $sql = "UPDATE tb_promocoes SET 
                nome = :nome, 
                descricao = :descricao,
                desconto_percentual = :desconto_percentual,
                data_inicio = :data_inicio,
                data_fim = :data_fim
            WHERE id = :id";

    try {
        $db = $this->conectar();
        $query = $db->prepare($sql);
        $query->bindValue(':nome', $this->getNome(), PDO::PARAM_STR);
        $query->bindValue(':descricao', $this->getDescricao(), PDO::PARAM_STR);
        $query->bindValue(':desconto_percentual', $this->getDesconto_Percentual(), PDO::PARAM_STR);
        $query->bindValue(':data_inicio', $this->getData_Inicio(), PDO::PARAM_STR);
        $query->bindValue(':data_fim', $this->getData_Fim(), PDO::PARAM_STR);
        $query->bindValue(':id', $this->getId(), PDO::PARAM_INT);
        return $query->execute();
    } catch (PDOException $e) {
        error_log("Erro ao alterar promoção: " . $e->getMessage());
        return false;
    }
}

 
 
     // Método para excluir serviço
     public function excluir_promocao($id)
    {
        $this->setId($id);
 
        $sql = "DELETE FROM tb_Promocoes WHERE id = :id";
 
        try {
            $db = $this->conectar();
            $query = $db->prepare($sql);
            $query->bindValue(':id', $this->getId(), PDO::PARAM_INT);
            return $query->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    

}