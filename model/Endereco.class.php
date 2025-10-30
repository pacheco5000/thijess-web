<?php
include_once 'Conexao.class.php';

class Endereco extends Conexao
{
    private $id_Endereco;
    private $logradouro;
    private $numero;
    private $complemento;
    private $cidade;
    private $cep;
    private $bairro;
    private $estado;

    // Getters e Setters
    public function getIdEndereco() { return $this->id_Endereco; }
    public function setIdEndereco($id) { $this->id_Endereco = $id; }
    public function getLogradouro() { return $this->logradouro; }
    public function setLogradouro($logradouro) { $this->logradouro = $logradouro; }
    public function getNumero() { return $this->numero; }
    public function setNumero($numero) { $this->numero = $numero; }
    public function getComplemento() { return $this->complemento; }
    public function setComplemento($complemento) { $this->complemento = $complemento; }
    public function getCidade() { return $this->cidade; }
    public function setCidade($cidade) { $this->cidade = $cidade; }
    public function getCep() { return $this->cep; }
    public function setCep($cep) { $this->cep = $cep; }
    public function getBairro() { return $this->bairro; }
    public function setBairro($bairro) { $this->bairro = $bairro; }
    public function getEstado() { return $this->estado; }
    public function setEstado($estado) { $this->estado = $estado; }

    // Método para inserir endereço
    public function inserir($logradouro, $numero, $complemento, $cidade, $cep, $bairro, $estado)
    {
        $this->setLogradouro($logradouro);
        $this->setNumero($numero);
        $this->setComplemento($complemento);
        $this->setCidade($cidade);
        $this->setCep($cep);
        $this->setBairro($bairro);
        $this->setEstado($estado);

        $sql = "INSERT INTO tb_Endereco 
                (logradouro, numero, complemento, cidade, cep, bairro, estado) 
                VALUES (:logradouro, :numero, :complemento, :cidade, :cep, :bairro, :estado)";

        try {
            $bd = $this->conectar();
            $query = $bd->prepare($sql);
            $query->bindValue(':logradouro', $this->getLogradouro(), PDO::PARAM_STR);
            $query->bindValue(':numero', $this->getNumero(), PDO::PARAM_STR);
            $query->bindValue(':complemento', $this->getComplemento(), PDO::PARAM_STR);
            $query->bindValue(':cidade', $this->getCidade(), PDO::PARAM_STR);
            $query->bindValue(':cep', $this->getCep(), PDO::PARAM_STR);
            $query->bindValue(':bairro', $this->getBairro(), PDO::PARAM_STR);
            $query->bindValue(':estado', $this->getEstado(), PDO::PARAM_STR);
            $query->execute();
            return $bd->lastInsertId();
        } catch (PDOException $e) {
            return false;
        }
    }

    // Método para atualizar endereço
    public function atualizar($id_Endereco, $logradouro, $numero, $complemento, $cidade, $cep, $bairro, $estado)
    {
        $this->setIdEndereco($id_Endereco);
        $this->setLogradouro($logradouro);
        $this->setNumero($numero);
        $this->setComplemento($complemento);
        $this->setCidade($cidade);
        $this->setCep($cep);
        $this->setBairro($bairro);
        $this->setEstado($estado);

        $sql = "UPDATE tb_Endereco SET 
                logradouro = :logradouro, 
                numero = :numero, 
                complemento = :complemento, 
                cidade = :cidade, 
                cep = :cep, 
                bairro = :bairro, 
                estado = :estado 
                WHERE id_Endereco = :id_Endereco";

        try {
            $bd = $this->conectar();
            $query = $bd->prepare($sql);
            $query->bindValue(':logradouro', $this->getLogradouro(), PDO::PARAM_STR);
            $query->bindValue(':numero', $this->getNumero(), PDO::PARAM_STR);
            $query->bindValue(':complemento', $this->getComplemento(), PDO::PARAM_STR);
            $query->bindValue(':cidade', $this->getCidade(), PDO::PARAM_STR);
            $query->bindValue(':cep', $this->getCep(), PDO::PARAM_STR);
            $query->bindValue(':bairro', $this->getBairro(), PDO::PARAM_STR);
            $query->bindValue(':estado', $this->getEstado(), PDO::PARAM_STR);
            $query->bindValue(':id_Endereco', $this->getIdEndereco(), PDO::PARAM_INT);
            return $query->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    // Método para buscar endereço por ID
    public function buscarPorId($id_Endereco)
    {
        $this->setIdEndereco($id_Endereco);

        $sql = "SELECT * FROM tb_Endereco WHERE id_Endereco = :id_Endereco";

        try {
            $bd = $this->conectar();
            $query = $bd->prepare($sql);
            $query->bindValue(':id_Endereco', $this->getIdEndereco(), PDO::PARAM_INT);
            $query->execute();
            return $query->fetch(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return false;
        }
    }

    // Método para listar todos os endereços
    public function listarTodos()
    {
        $sql = "SELECT * FROM tb_Endereco ORDER BY logradouro";

        try {
            $bd = $this->conectar();
            $query = $bd->prepare($sql);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return false;
        }
    }

    // Método para deletar endereço
    public function deletar($id_Endereco)
    {
        $this->setIdEndereco($id_Endereco);

        $sql = "DELETE FROM tb_Endereco WHERE id_Endereco = :id_Endereco";

        try {
            $bd = $this->conectar();
            $query = $bd->prepare($sql);
            $query->bindValue(':id_Endereco', $this->getIdEndereco(), PDO::PARAM_INT);
            return $query->execute();
        } catch (PDOException $e) {
            return false;
        }
    }
}
?>