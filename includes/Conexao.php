hp
// Arquivo: Conexao.php

class 
{
    // Atributos
    private $host = "localhost"; // Endereço do servidor
    private $db_name = "CRM_THIJESS"; // Nome do banco de dados
    private $user = "root"; // Usuário do banco de dados
    private $pwd = ""; // Senha do banco de dados
    private $link = null; // Armazenará a conexão

    // Método para conectar ao banco de dados
    public function conectar()
    {
        try {
            // Cria uma instância do PDO para conectar ao banco de dados
            $pdo = new PDO("mysql:host={$this->host};dbname={$this->db_name}", $this->user, $this->pwd);
            
            // Configura o PDO para lançar exceções em caso de erros
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Armazena a conexão no atributo $link
            $this->link = $pdo;
            
            // Retorna a conexão
            return $this->link;
        } catch (PDOException $e) {
            // Em caso de erro, exibe uma mensagem e retorna false
            echo "Erro ao conectar ao banco de dados: " . $e->getMessage();
            return false;
        }
    }

    // Método para fechar a conexão (opcional, pois o PDO fecha automaticamente ao final do script)
    public function desconectar()
    {
        $this->link = null;
    }
}
?>