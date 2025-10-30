<?php
class Conexao
{
     // Configurações do banco CRM_THIJESS
     private $host = "localhost";
     private $db_name = "db_thijess01";
     private $user = "root";  // Recomendo não usar root
     private $pwd = ""; // Senha forte
     private $link = null;
     private $options = [
         PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
         PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
         PDO::ATTR_EMULATE_PREPARES => false,
         PDO::ATTR_PERSISTENT => true // Conexões persistentes para melhor performance
     ];
    // Método de conexão
    public function conectar()
    {
        try {
            if ($this->link === null) {
                $dsn = "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4";
                $this->link = new PDO($dsn, $this->user, $this->pwd, $this->options);
            }
            return $this->link;
        } catch (PDOException $e) {
            // Log de erro em produção
            error_log("Erro de conexão: " . $e->getMessage());
            
            // Mensagem amigável para o usuário
            die("Não foi possível conectar ao sistema no momento. Por favor, tente novamente mais tarde.");
        }
    }

    // Método para transações
    public function iniciarTransacao()
    {
        return $this->conectar()->beginTransaction();
    }

    public function commit()
    {
        return $this->conectar()->commit();
    }

    public function rollback()
    {
        return $this->conectar()->rollBack();
    }

    // Singleton pattern para garantir uma única instância
    private static $instance = null;
    
    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new Conexao();
        }
        return self::$instance;
    }
    
    // Previne clonagem da instância
    private function __clone() {}
}
?>