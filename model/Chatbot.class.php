<?php
include_once 'Conexao.class.php';

class Chatbot extends Conexao
{
    // Lista conversas (última mensagem por número)
    public function listarConversas()
    {
        try {
            $db = $this->conectar();
            $sql = "
                SELECT numero_telefone,
                       MAX(data_envio) as ultima_data,
                       (SELECT mensagem FROM tb_chat_mensagens 
                        WHERE numero_telefone = cm.numero_telefone 
                        ORDER BY data_envio DESC LIMIT 1) as ultima_mensagem
                FROM tb_chat_mensagens cm
                GROUP BY numero_telefone
                ORDER BY ultima_data DESC
            ";
            $query = $db->prepare($sql);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    // Carrega todas as mensagens de uma conversa
    public function carregarConversa($numero)
    {
        try {
            $db = $this->conectar();
            $sql = "
                SELECT id_mensagem, numero_telefone, mensagem, origem, data_envio, status, lido, sid_twilio
                FROM tb_chat_mensagens
                WHERE numero_telefone = :numero
                ORDER BY data_envio ASC
            ";
            $query = $db->prepare($sql);
            $query->bindValue(':numero', $numero);
            $query->execute();
            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            return [];
        }
    }

    // Insere mensagem e retorna ID
    public function registrarMensagem($numero, $mensagem, $origem, $id_cliente = null, $status = 'pendente')
    {
        try {
            $db = $this->conectar();
            $sql = "
                INSERT INTO tb_chat_mensagens (id_cliente, numero_telefone, mensagem, origem, status, data_envio)
                VALUES (:id_cliente, :numero, :mensagem, :origem, :status, NOW())
            ";
            $query = $db->prepare($sql);
            $query->bindValue(':id_cliente', $id_cliente);
            $query->bindValue(':numero', $numero);
            $query->bindValue(':mensagem', $mensagem);
            $query->bindValue(':origem', $origem);
            $query->bindValue(':status', $status);
            if ($query->execute()) {
                return $db->lastInsertId();
            }
            return false;
        } catch (PDOException $e) {
            return false;
        }
    }

    // Atualiza status e vincula SID
    public function atualizarStatusMensagem($idMensagem, $status, $sid = null)
    {
        try {
            $db = $this->conectar();
            $sql = "UPDATE tb_chat_mensagens SET status = :status, sid_twilio = :sid WHERE id_mensagem = :id";
            $query = $db->prepare($sql);
            $query->bindValue(':status', $status);
            $query->bindValue(':sid', $sid);
            $query->bindValue(':id', $idMensagem);
            return $query->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    // Marca todas mensagens de um número como lidas
    public function marcarComoLido($numero)
    {
        try {
            $db = $this->conectar();
            $sql = "UPDATE tb_chat_mensagens SET lido = 1 WHERE numero_telefone = :numero";
            $query = $db->prepare($sql);
            $query->bindValue(':numero', $numero);
            return $query->execute();
        } catch (PDOException $e) {
            return false;
        }
    }
}
