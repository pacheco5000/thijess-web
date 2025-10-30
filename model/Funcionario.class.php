<?php
include_once 'Conexao.class.php';

class Funcionario extends Conexao
{
    private $id_Funcionario;
    private $id_Endereco;
    private $nome;
    private $cpf;
    private $telefone;
    private $email;
    private $dt_admissao;
    private $salario;
    private $cargo;

    // Getters e Setters
    public function getIdFuncionario() { return $this->id_Funcionario; }
    public function setIdFuncionario($id) { $this->id_Funcionario = $id; }
    public function getIdEndereco() { return $this->id_Endereco; }
    public function setIdEndereco($id) { $this->id_Endereco = $id; }
    public function getNome() { return $this->nome; }
    public function setNome($nome) { $this->nome = $nome; }
    public function getCpf() { return $this->cpf; }
    public function setCpf($cpf) { $this->cpf = $cpf; }
    public function getTelefone() { return $this->telefone; }
    public function setTelefone($telefone) { $this->telefone = $telefone; }
    public function getEmail() { return $this->email; }
    public function setEmail($email) { $this->email = $email; }
    public function getDtAdmissao() { return $this->dt_admissao; }
    public function setDtAdmissao($dt_admissao) { $this->dt_admissao = $dt_admissao; }
    public function getSalario() { return $this->salario; }
    public function setSalario($salario) { $this->salario = $salario; }
    public function getCargo() { return $this->cargo; }
    public function setCargo($cargo) { $this->cargo = $cargo; }

    // Método para listar todos os funcionários
    public function listarTodos($filtro = null, $cargo = null)
    {
        $sql = "SELECT 
        f.id_Funcionario AS id_funcionario,
        f.nome,
        f.cpf,
        f.email,
        f.telefone,
        f.cargo, 
        e.logradouro,
        e.numero,
        e.bairro,
        e.cidade,
        e.estado
        FROM tb_Funcionario f
        LEFT JOIN tb_Endereco e ON f.id_Endereco = e.id_Endereco
";

        if ($filtro) {
            $sql .= " AND (f.nome LIKE :filtro OR f.cpf LIKE :filtro OR f.email LIKE :filtro)";
        }

        if ($cargo) {
            $sql .= " AND f.cargo = :cargo";
        }

        $sql .= " ORDER BY f.nome";

        try {
            $bd = $this->conectar();
            $query = $bd->prepare($sql);
            
            if ($filtro) {
                $query->bindValue(':filtro', "%$filtro%", PDO::PARAM_STR);
            }
            
            if ($cargo) {
                $query->bindValue(':cargo', $cargo, PDO::PARAM_STR);
            }
            
            $query->execute();
            return $query->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            return false;
        }
    }

    // Método para inserir funcionário
    public function inserir_funcionario($nome, $cpf, $telefone, $email, $dt_admissao, $salario, $cargo)
    {
        $this->setNome($nome);
        $this->setCpf($cpf);
        $this->setTelefone($telefone);
        $this->setEmail($email);
        $this->setDtAdmissao($dt_admissao);
        $this->setSalario($salario);
        $this->setCargo($cargo);
        //mostrar erro
        //print $this->getDtAdmissao();
        //die();

        $sql = "INSERT INTO tb_Funcionario 
                (id_Funcionario, id_Endereco, nome, cpf, telefone, email, dt_admissao, salario, cargo) 
                VALUES (null, 1, :nome, :cpf, :telefone, :email, :dt_admissao, :salario, :cargo)";

        try {
            $db = $this->conectar();
            $query = $db->prepare($sql);
            $query->bindValue(':nome', $this->getNome(), PDO::PARAM_STR);
            $query->bindValue(':cpf', $this->getCpf(), PDO::PARAM_STR);
            $query->bindValue(':telefone', $this->getTelefone(), PDO::PARAM_STR);
            $query->bindValue(':email', $this->getEmail(), PDO::PARAM_STR);
            $query->bindValue(':dt_admissao', $this->getDtAdmissao(), PDO::PARAM_STR);
            $query->bindValue(':salario', $this->getSalario(), PDO::PARAM_STR);
            $query->bindValue(':cargo', $this->getCargo(), PDO::PARAM_STR);
            $query->execute();
            return $db->lastInsertId();
        } catch (PDOException $e) { 
            //mostrar erro 
            //print $e->getMessage();
            //die();
            return false;
        }
    }

    //metodo consultar
    public function consultarFuncionarioPorNome($nome) {
        $sql = "SELECT * FROM tb_Funcionario WHERE nome LIKE :nome";
        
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

    // Método para alterar funcionário
    public function alterar_funcionario($id_Funcionario, $nome, $telefone, $email, $cargo)
{
    $this->setIdFuncionario($id_Funcionario);
    $this->setNome($nome);
    $this->setTelefone($telefone);
    $this->setEmail($email);
    $this->setCargo($cargo);

    $sql = "UPDATE tb_funcionario SET  
                nome = :nome,  
                telefone = :telefone,
                email = :email,
                cargo = :cargo 
            WHERE id_Funcionario = :id_Funcionario";

    try {
        $db = $this->conectar();
        $query = $db->prepare($sql);
        $query->bindValue(':nome', $this->getNome(), PDO::PARAM_STR);
        $query->bindValue(':telefone', $this->getTelefone(), PDO::PARAM_STR);
        $query->bindValue(':email', $this->getEmail(), PDO::PARAM_STR);
        $query->bindValue(':cargo', $this->getCargo(), PDO::PARAM_STR);
        $query->bindValue(':id_Funcionario', $this->getIdFuncionario(), PDO::PARAM_INT);
        
        return $query->execute();
    } catch (PDOException $e) {
        print "Erro ao alterar o funcionário: " . $e->getMessage();
        return false;
    }
}


    
    // Método para excluir funcionário
    public function excluir_funcionario($id_Funcionario)
    {
        $this->setIdFuncionario($id_Funcionario);

        $sql = "DELETE FROM tb_Funcionario WHERE id_Funcionario = :id_Funcionario";

        try {
            $db = $this->conectar();
            $query = $db->prepare($sql);
            $query->bindValue(':id_Funcionario', $this->getIdFuncionario(), PDO::PARAM_INT);
            return $query->execute();
        } catch (PDOException $e) {
            //mostrar erro 
           // print $e->getMessage();
            //die();
            return false;
        }
    }
    // Método para listar todos os funcionários
    public function listarTodosFuncionarios()
    {
        try {
            $db = $this->conectar();
            $sql = "SELECT id_Funcionario, nome FROM tb_funcionario";
            $query = $db->prepare($sql);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            echo "Erro ao listar funcionários: " . $e->getMessage();
            return [];
        }
    }


    public function verificarCpf($cpf)
    {
        try {
            $db = $this->conectar();
            $query = $db->prepare("SELECT id_funcionario FROM tb_funcionario WHERE cpf = :cpf");
            $query->bindValue(':cpf', $cpf);
            $query->execute();

            return $query->rowCount() > 0; // true se existe
        } catch (PDOException $e) {
            return false;
        }
    }


}
?>