<?php
include_once 'Conexao.class.php';

class Cliente extends Conexao
{
    private $id_Cliente;
    private $id_Endereco;
    private $nome;
    private $cpf;
    private $telefone;
    private $email;
    private $dt_nasc;
    private $dt_cadastro;
    private $status_cliente;
    private $pontos_fidelidade;
    private $observacoes;

    // Getters e Setters
    public function getIdCliente() { return $this->id_Cliente; }
    public function setIdCliente($id) { $this->id_Cliente = $id; }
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
    public function getDtNasc() { return $this->dt_nasc; }
    public function setDtNasc($dt_nasc) { $this->dt_nasc = $dt_nasc; }
    public function getDtCadastro() { return $this->dt_cadastro; }
    public function setDtCadastro($dt_cadastro) { $this->dt_cadastro = $dt_cadastro; }
    public function getStatusCliente() { return $this->status_cliente; }
    public function setStatusCliente($status_cliente) { $this->status_cliente = $status_cliente; }
    public function getPontosFidelidade() { return $this->pontos_fidelidade; }
    public function setPontosFidelidade($pontos_fidelidade) { $this->pontos_fidelidade = $pontos_fidelidade; }
    public function getObservacoes() { return $this->observacoes; }
    public function setObservacoes($observacoes) { $this->observacoes = $observacoes; }

    /**
     * Adiciona um novo cliente com endereço
     */

    public function inserirClienteComEndereco($dadosCliente, $dadosEndereco)
    {
        try {
            $db = $this->conectar();
            $db->beginTransaction();

            // 1. Inserir o endereço primeiro
            $idEndereco = $this->inserirEndereco($dadosEndereco, $db);
            if ($idEndereco === false) {
                throw new PDOException("Falha ao inserir endereço");
            }

            // 2. Inserir o cliente com a referência ao endereço
            $dadosCliente['id_Endereco'] = $idEndereco;
            $idCliente = $this->inserirCliente($dadosCliente, $db);
            if ($idCliente === false) {
                throw new PDOException("Falha ao inserir cliente");
            }

            $db->commit();
            return $idCliente;
        } catch (PDOException $e) {
            if (isset($db) && $db->inTransaction()) {
                $db->rollBack();
            }
            error_log("Erro ao cadastrar cliente: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Método privado para inserir um endereço
     */
    private function inserirEndereco($dados, $db)
    {
        $sql = "INSERT INTO tb_endereco 
                (logradouro, numero, complemento, cidade, cep, bairro, estado) 
                VALUES (:logradouro, :numero, :complemento, :cidade, :cep, :bairro, :estado)";

        try {
            $query = $db->prepare($sql);
            $query->bindValue(':logradouro', $dados['logradouro'], PDO::PARAM_STR);
            $query->bindValue(':numero', $dados['numero'], PDO::PARAM_STR);
            $query->bindValue(':complemento', $dados['complemento'], PDO::PARAM_STR);
            $query->bindValue(':cidade', $dados['cidade'], PDO::PARAM_STR);
            $query->bindValue(':cep', $dados['cep'], PDO::PARAM_STR);
            $query->bindValue(':bairro', $dados['bairro'], PDO::PARAM_STR);
            $query->bindValue(':estado', $dados['estado'], PDO::PARAM_STR);
            $query->execute();
            return $db->lastInsertId();
        } catch (PDOException $e) {
            error_log("Erro ao inserir endereço: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Método privado para inserir um cliente
     */
    private function inserirCliente($dados, $db)
    {
        $this->setNome($dados['nome']);
        $this->setCpf($dados['cpf']);
        $this->setTelefone($dados['telefone']);
        $this->setEmail($dados['email']);
        $this->setDtNasc($dados['dt_nasc']);
        $this->setDtCadastro(date('Y-m-d'));
        $this->setStatusCliente($dados['status_cliente']);
        $this->setPontosFidelidade($dados['pontos_fidelidade'] ?? 0);
        $this->setObservacoes($dados['observacoes'] ?? '');
        $this->setIdEndereco($dados['id_Endereco']);

        $sql = "INSERT INTO tb_Cliente 
                (id_Endereco, nome, cpf, telefone, email, dt_nasc, dt_cadastro, status_cliente, pontos_fidelidade, observacoes) 
                VALUES (:id_Endereco, :nome, :cpf, :telefone, :email, :dt_nasc, :dt_cadastro, :status_cliente, :pontos_fidelidade, :observacoes)";

        try {
            $query = $db->prepare($sql);
            $query->bindValue(':id_Endereco', $this->getIdEndereco(), PDO::PARAM_INT);
            $query->bindValue(':nome', $this->getNome(), PDO::PARAM_STR);
            $query->bindValue(':cpf', $this->getCpf(), PDO::PARAM_STR);
            $query->bindValue(':telefone', $this->getTelefone(), PDO::PARAM_STR);
            $query->bindValue(':email', $this->getEmail(), PDO::PARAM_STR);
            $query->bindValue(':dt_nasc', $this->getDtNasc(), PDO::PARAM_STR);
            $query->bindValue(':dt_cadastro', $this->getDtCadastro(), PDO::PARAM_STR);
            $query->bindValue(':status_cliente', $this->getStatusCliente(), PDO::PARAM_STR);
            $query->bindValue(':pontos_fidelidade', $this->getPontosFidelidade(), PDO::PARAM_INT);
            $query->bindValue(':observacoes', $this->getObservacoes(), PDO::PARAM_STR);
            $query->execute();
            return $db->lastInsertId();
        } catch (PDOException $e) {
            error_log("Erro ao inserir cliente: " . $e->getMessage());
            return false;
        }
    }
     /**
     * Método privado para atualizar endereço
     */
    public function atualizarEndereco($dados, $db)
    {
        $sql = "UPDATE tb_endereco SET 
                logradouro = :logradouro, 
                numero = :numero, 
                complemento = :complemento, 
                cidade = :cidade, 
                cep = :cep, 
                bairro = :bairro, 
                estado = :estado 
                WHERE id_Endereco = :id_Endereco";

        try {
            $query = $db->prepare($sql);
            $query->bindValue(':logradouro', $dados['logradouro'], PDO::PARAM_STR);
            $query->bindValue(':numero', $dados['numero'], PDO::PARAM_STR);
            $query->bindValue(':complemento', $dados['complemento'], PDO::PARAM_STR);
            $query->bindValue(':cidade', $dados['cidade'], PDO::PARAM_STR);
            $query->bindValue(':cep', $dados['cep'], PDO::PARAM_STR);
            $query->bindValue(':bairro', $dados['bairro'], PDO::PARAM_STR);
            $query->bindValue(':estado', $dados['estado'], PDO::PARAM_STR);
            $query->bindValue(':id_Endereco', $dados['id_Endereco'], PDO::PARAM_INT);
            return $query->execute();
        } catch (PDOException $e) {
            error_log("Erro ao atualizar endereço: " . $e->getMessage());
            return false;
        }
    }

    /**Método publico para alterar cliente*/
    
    public function alterarCliente($id_Cliente, $nome, $telefone, $email, $observacoes)
{
    $this->setNome($nome);
    $this->setTelefone($telefone);
    $this->setEmail($email);         // adicionar no seu model
    $this->setObservacoes($observacoes); // adicionar no seu model

    $sql = "UPDATE tb_cliente SET 
                nome = :nome, 
                telefone = :telefone,
                email = :email,
                observacoes = :observacoes
            WHERE id_cliente = :id_Cliente";

    try {
        $db = $this->conectar();
        $query = $db->prepare($sql);
        $query->bindValue(':nome', $this->getNome(), PDO::PARAM_STR);
        $query->bindValue(':telefone', $this->getTelefone(), PDO::PARAM_STR);
        $query->bindValue(':email', $this->getEmail(), PDO::PARAM_STR);
        $query->bindValue(':observacoes', $this->getObservacoes(), PDO::PARAM_STR);
        $query->bindValue(':id_Cliente', $id_Cliente, PDO::PARAM_INT);
        return $query->execute();
    } catch (PDOException $e) {
        error_log("Erro ao atualizar cliente: " . $e->getMessage());
        return false;
    }
}


    public function consultarClientePorNome($nome) {
        // Montar a query base
        $sql = "SELECT * FROM tb_cliente WHERE nome LIKE :nome";
    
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
    // Método para listar todos os clientes
    public function listarTodosClientes()
    {
        try {
            $db = $this->conectar();
            $sql = "SELECT id_Cliente, nome FROM tb_cliente";
            $query = $db->prepare($sql);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            echo "Erro ao listar clientes: " . $e->getMessage();
            return [];
        }
    }

    // Método para excluir cliente
    /*public function excluir_cliente($id_Cliente)
    {
        $this->setIdCliente($id_Cliente);

        $sql = "DELETE FROM tb_cliente WHERE id_Cliente = :id_Cliente";

        try {
            $db = $this->conectar();
            $query = $db->prepare($sql);
            $query->bindValue(':id_Cliente', $this->getIdCliente(), PDO::PARAM_INT);
            $query->execute();
            return true;

        } catch (PDOException $e) {
            return false;
        }
    }*/

    public function excluir_cliente($id_Cliente)
{
    echo "<pre>📦 Model recebeu o ID: $id_Cliente</pre>";

    $sql = "DELETE FROM tb_Cliente WHERE id_Cliente = :id_Cliente";

    try {
        $db = $this->conectar();
        $query = $db->prepare($sql);
        $query->bindValue(':id_Cliente', $id_Cliente, PDO::PARAM_INT);
        $executou = $query->execute();

        echo $executou ? "✅ DELETE executado com sucesso" : "❌ Falha no execute()";
        return $executou;

    } catch (PDOException $e) {
        echo "❌ Erro de PDO: " . $e->getMessage();
        return false;
    }
}

public function verificarCpf($cpf)
{
    $sql = "SELECT id_Cliente FROM tb_cliente WHERE cpf = :cpf";

    try {
        $db = $this->conectar();
        $query = $db->prepare($sql);
        $query->bindValue(':cpf', $cpf, PDO::PARAM_STR);
        $query->execute();

        return $query->rowCount() > 0; // true se existe, false se não
    } catch (PDOException $e) {
        error_log("Erro ao verificar CPF: " . $e->getMessage());
        return false;
    }
}



}
?>