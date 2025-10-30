<?php
include_once 'Conexao.class.php';

class Usuario extends Conexao
{
    private $id_usuario;
    private $nome;
    private $email;
    private $senha;
    private $cpf;
    private $data_nascimento;
    private $genero;
    private $telefone;
    private $nivel_acesso;
    private $foto_perfil;
    private $id_endereco;
    private $data_cadastro;
    private $ultimo_acesso;
    private $ativo;
    private $notificacoes_email;
    private $lembretes_agendamento;
    private $tema_preferido;

    // Getters e Setters (mantive os seus)
    public function getIdUsuario() { return $this->id_usuario; }
    public function setIdUsuario($id) { $this->id_usuario = $id; }
    public function getNome() { return $this->nome; }
    public function setNome($nome) { $this->nome = $nome; }
    public function getEmail() { return $this->email; }
    public function setEmail($email) { $this->email = $email; }
    public function getSenha() { return $this->senha; }
    public function setSenha($senha) { $this->senha = $senha; }
    public function getCpf() { return $this->cpf; }
    public function setCpf($cpf) { $this->cpf = $cpf; }
    public function getDataNascimento() { return $this->data_nascimento; }
    public function setDataNascimento($data) { $this->data_nascimento = $data; }
    public function getGenero() { return $this->genero; }
    public function setGenero($genero) { $this->genero = $genero; }
    public function getTelefone() { return $this->telefone; }
    public function setTelefone($telefone) { $this->telefone = $telefone; }
    public function getNivelAcesso() { return $this->nivel_acesso; }
    public function setNivelAcesso($nivel) { $this->nivel_acesso = $nivel; }
    public function getFotoPerfil() { return $this->foto_perfil; }
    public function setFotoPerfil($foto) { $this->foto_perfil = $foto; }
    public function getIdEndereco() { return $this->id_endereco; }
    public function setIdEndereco($id) { $this->id_endereco = $id; }
    public function getDataCadastro() { return $this->data_cadastro; }
    public function setDataCadastro($data) { $this->data_cadastro = $data; }
    public function getUltimoAcesso() { return $this->ultimo_acesso; }
    public function setUltimoAcesso($data) { $this->ultimo_acesso = $data; }
    public function getAtivo() { return $this->ativo; }
    public function setAtivo($ativo) { $this->ativo = $ativo; }
    public function getNotificacoesEmail() { return $this->notificacoes_email; }
    public function setNotificacoesEmail($notificar) { $this->notificacoes_email = $notificar; }
    public function getLembretesAgendamento() { return $this->lembretes_agendamento; }
    public function setLembretesAgendamento($lembrar) { $this->lembretes_agendamento = $lembrar; }
    public function getTemaPreferido() { return $this->tema_preferido; }
    public function setTemaPreferido($tema) { $this->tema_preferido = $tema; }

    /* ====================== CRUD BÁSICO / LOGIN ====================== */

    public function cadastrarUsuario($dadosUsuario)
    {
        try {
            $db = $this->conectar();

            $nome  = trim($dadosUsuario['nome'] ?? '');
            $email = strtolower(trim($dadosUsuario['email'] ?? ''));
            $cpf   = isset($dadosUsuario['cpf']) ? preg_replace('/\D+/', '', $dadosUsuario['cpf']) : null;

            if ($nome === '' || $email === '' || empty($dadosUsuario['senha'])) {
                return ['erro' => true, 'mensagem' => 'Campos obrigatórios ausentes.'];
            }

            $emailExistente = $db->prepare("SELECT id_usuario FROM tb_usuario WHERE email = :email");
            $emailExistente->bindValue(':email', $email, PDO::PARAM_STR);
            $emailExistente->execute();
            if ($emailExistente->rowCount() > 0) {
                return ['erro' => true, 'mensagem' => 'E-mail já cadastrado.'];
            }

            $this->setNome($nome);
            $this->setEmail($email);
            $this->setSenha(password_hash($dadosUsuario['senha'], PASSWORD_DEFAULT));
            $this->setCpf($cpf);
            $this->setDataNascimento($dadosUsuario['data_nascimento'] ?? null);
            $this->setGenero($dadosUsuario['genero'] ?? null);
            $this->setTelefone($dadosUsuario['telefone'] ?? null);
            $this->setNivelAcesso($dadosUsuario['nivel_acesso'] ?? 'cliente');
            $this->setFotoPerfil($dadosUsuario['foto_perfil'] ?? null);
            $this->setIdEndereco($dadosUsuario['id_endereco'] ?? null);
            $this->setNotificacoesEmail($dadosUsuario['notificacoes_email'] ?? 1);
            $this->setLembretesAgendamento($dadosUsuario['lembretes_agendamento'] ?? 1);
            $this->setTemaPreferido($dadosUsuario['tema_preferido'] ?? 'claro');

            $sql = "INSERT INTO tb_usuario 
                    (nome, email, senha, cpf, data_nascimento, genero, telefone, nivel_acesso, 
                     foto_perfil, id_endereco, notificacoes_email, lembretes_agendamento, tema_preferido, ativo, data_cadastro) 
                    VALUES 
                    (:nome, :email, :senha, :cpf, :data_nascimento, :genero, :telefone, :nivel_acesso, 
                     :foto_perfil, :id_endereco, :notificacoes_email, :lembretes_agendamento, :tema_preferido, 1, NOW())";

            $q = $db->prepare($sql);
            $q->bindValue(':nome', $this->getNome(), PDO::PARAM_STR);
            $q->bindValue(':email', $this->getEmail(), PDO::PARAM_STR);
            $q->bindValue(':senha', $this->getSenha(), PDO::PARAM_STR);

            // campos opcionais
            $cpf = $this->getCpf(); $q->bindValue(':cpf', $cpf ?: null, $cpf ? PDO::PARAM_STR : PDO::PARAM_NULL);
            $dn  = $this->getDataNascimento(); $q->bindValue(':data_nascimento', $dn ?: null, $dn ? PDO::PARAM_STR : PDO::PARAM_NULL);
            $gen = $this->getGenero(); $q->bindValue(':genero', $gen ?: null, $gen ? PDO::PARAM_STR : PDO::PARAM_NULL);
            $tel = $this->getTelefone(); $q->bindValue(':telefone', $tel ?: null, $tel ? PDO::PARAM_STR : PDO::PARAM_NULL);

            $q->bindValue(':nivel_acesso', $this->getNivelAcesso(), PDO::PARAM_STR);

            $foto = $this->getFotoPerfil(); $q->bindValue(':foto_perfil', $foto ?: null, $foto ? PDO::PARAM_STR : PDO::PARAM_NULL);

            if ($this->getIdEndereco() === null || $this->getIdEndereco() === '') {
                $q->bindValue(':id_endereco', null, PDO::PARAM_NULL);
            } else {
                $q->bindValue(':id_endereco', (int)$this->getIdEndereco(), PDO::PARAM_INT);
            }

            $q->bindValue(':notificacoes_email', $this->getNotificacoesEmail() ? 1 : 0, PDO::PARAM_INT);
            $q->bindValue(':lembretes_agendamento', $this->getLembretesAgendamento() ? 1 : 0, PDO::PARAM_INT);
            $q->bindValue(':tema_preferido', $this->getTemaPreferido(), PDO::PARAM_STR);

            $q->execute();

            return ['erro' => false, 'mensagem' => 'Cadastro com sucesso', 'id_usuario' => $db->lastInsertId()];
        } catch (PDOException $e) {
            error_log("Erro ao cadastrar usuário: " . $e->getMessage());
            return ['erro' => true, 'mensagem' => 'Erro ao cadastrar usuário.'];
        }
    }

    public function buscarPorEmail($email)
    {
        $email = strtolower(trim($email));
        try {
            $db = $this->conectar();
            $q = $db->prepare("SELECT * FROM tb_usuario WHERE email = :email LIMIT 1");
            $q->bindValue(':email', $email, PDO::PARAM_STR);
            $q->execute();
            return $q->fetch(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log("Erro ao buscar usuário por email: " . $e->getMessage());
            return false;
        }
    }

    public function listarUsuarios($filtros = [])
    {
        $sql = "SELECT id_usuario, nome, email, nivel_acesso, ativo, data_cadastro FROM tb_usuario WHERE 1=1";
        if (!empty($filtros['nivel_acesso'])) $sql .= " AND nivel_acesso = :nivel_acesso";
        if (isset($filtros['ativo']) && $filtros['ativo'] !== '') $sql .= " AND ativo = :ativo";
        $sql .= " ORDER BY nome ASC";

        try {
            $db = $this->conectar();
            $q = $db->prepare($sql);
            if (!empty($filtros['nivel_acesso'])) $q->bindValue(':nivel_acesso', $filtros['nivel_acesso'], PDO::PARAM_STR);
            if (isset($filtros['ativo']) && $filtros['ativo'] !== '') $q->bindValue(':ativo', (int)$filtros['ativo'], PDO::PARAM_INT);
            $q->execute();
            return $q->fetchAll(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log("Erro ao listar usuários: " . $e->getMessage());
            return [];
        }
    }

    public function desativarUsuario($id_usuario)
    {
        try {
            $db = $this->conectar();
            $q = $db->prepare("UPDATE tb_usuario SET ativo = 0 WHERE id_usuario = :id");
            $q->bindValue(':id', $id_usuario, PDO::PARAM_INT);
            return $q->execute();
        } catch (PDOException $e) {
            error_log("Erro ao desativar usuário: " . $e->getMessage());
            return false;
        }
    }

    public function ativarUsuario($id_usuario)
    {
        try {
            $db = $this->conectar();
            $q = $db->prepare("UPDATE tb_usuario SET ativo = 1 WHERE id_usuario = :id");
            $q->bindValue(':id', $id_usuario, PDO::PARAM_INT);
            return $q->execute();
        } catch (PDOException $e) {
            error_log("Erro ao ativar usuário: " . $e->getMessage());
            return false;
        }
    }

    public function registrarAcesso($id_usuario)
    {
        try {
            $db = $this->conectar();
            $q = $db->prepare("UPDATE tb_usuario SET ultimo_acesso = NOW() WHERE id_usuario = :id");
            $q->bindValue(':id', $id_usuario, PDO::PARAM_INT);
            return $q->execute();
        } catch (PDOException $e) {
            error_log("Erro ao registrar acesso do usuário: " . $e->getMessage());
            return false;
        }
    }

    /* =============== RECUPERAÇÃO DE SENHA (token + 1h) =============== */

    public function salvarTokenRecuperacao($email, $token)
    {
        try {
            $db = $this->conectar();
            $q = $db->prepare("UPDATE tb_usuario SET token_recuperacao = :t, token_data = NOW() WHERE email = :e LIMIT 1");
            $q->bindValue(':t', $token, PDO::PARAM_STR);
            $q->bindValue(':e', strtolower(trim($email)), PDO::PARAM_STR);
            return $q->execute();
        } catch (PDOException $e) {
            error_log("Erro ao salvar token: ".$e->getMessage());
            return false;
        }
    }

    public function buscarPorToken($token)
    {
        try {
            $db = $this->conectar();
            $q = $db->prepare("SELECT * FROM tb_usuario WHERE token_recuperacao = :t AND token_data >= NOW() - INTERVAL 1 HOUR LIMIT 1");
            $q->bindValue(':t', $token, PDO::PARAM_STR);
            $q->execute();
            return $q->fetch(PDO::FETCH_OBJ);
        } catch (PDOException $e) {
            error_log("Erro ao buscar por token: ".$e->getMessage());
            return false;
        }
    }

    public function atualizarSenhaPorToken($token, $novaSenha)
    {
        try {
            $db = $this->conectar();
            $db->beginTransaction();

            // valida token ainda no prazo
            $valido = $this->buscarPorToken($token);
            if (!$valido) {
                $db->rollBack();
                return ['erro' => true, 'mensagem' => 'Token inválido ou expirado.'];
            }

            $hash = password_hash($novaSenha, PASSWORD_DEFAULT);
            $q = $db->prepare("UPDATE tb_usuario 
                               SET senha = :s, token_recuperacao = NULL, token_data = NULL 
                               WHERE token_recuperacao = :t LIMIT 1");
            $q->bindValue(':s', $hash, PDO::PARAM_STR);
            $q->bindValue(':t', $token, PDO::PARAM_STR);
            $q->execute();

            $db->commit();
            return ['erro' => false, 'mensagem' => 'Senha atualizada com sucesso.'];
        } catch (PDOException $e) {
            if (isset($db) && $db->inTransaction()) $db->rollBack();
            error_log("Erro ao atualizar senha por token: ".$e->getMessage());
            return ['erro' => true, 'mensagem' => 'Erro ao atualizar a senha.'];
        }
    }

    public function invalidarToken($token)
    {
        try {
            $db = $this->conectar();
            $q = $db->prepare("UPDATE tb_usuario SET token_recuperacao = NULL, token_data = NULL WHERE token_recuperacao = :t LIMIT 1");
            $q->bindValue(':t', $token, PDO::PARAM_STR);
            return $q->execute();
        } catch (PDOException $e) {
            error_log("Erro ao invalidar token: ".$e->getMessage());
            return false;
        }
    }

    /* ===================== PERFIL & ENDEREÇO ===================== */

    public function completarCadastro($dados)
    {
        $db = $this->conectar();
        $sql = "UPDATE tb_usuario SET 
                    data_nascimento = :data_nascimento,
                    genero = :genero,
                    telefone = :telefone,
                    foto_perfil = :foto_perfil,
                    notificacoes_email = :notificacoes_email,
                    lembretes_agendamento = :lembretes_agendamento,
                    id_endereco = :id_endereco,
                    cadastro_completo = 1
                WHERE id_usuario = :id_usuario";
        $st = $db->prepare($sql);
        $st->bindValue(':data_nascimento', $dados['data_nascimento']);
        $st->bindValue(':genero', $dados['genero']);
        $st->bindValue(':telefone', $dados['telefone']);
        $st->bindValue(':foto_perfil', $dados['foto_perfil']);
        $st->bindValue(':notificacoes_email', (int)$dados['notificacoes_email'], PDO::PARAM_INT);
        $st->bindValue(':lembretes_agendamento', (int)$dados['lembretes_agendamento'], PDO::PARAM_INT);
        $st->bindValue(':id_endereco', (int)$dados['id_endereco'], PDO::PARAM_INT);
        $st->bindValue(':id_usuario', (int)$dados['id_usuario'], PDO::PARAM_INT);
        $st->execute();
    }

    public function salvarEndereco($endereco)
    {
        $db = $this->conectar();
        $sql = "INSERT INTO tb_endereco (cep, logradouro, numero, bairro, cidade, estado) 
                VALUES (:cep, :logradouro, :numero, :bairro, :cidade, :estado)";
        $st = $db->prepare($sql);
        $st->bindValue(':cep', $endereco['cep']);
        $st->bindValue(':logradouro', $endereco['rua']); // seu front envia 'rua'
        $st->bindValue(':numero', $endereco['numero']);
        $st->bindValue(':bairro', $endereco['bairro']);
        $st->bindValue(':cidade', $endereco['cidade']);
        $st->bindValue(':estado', $endereco['estado']);
        $st->execute();
        return $db->lastInsertId();
    }

    public function buscarPorId($id_usuario)
    {
        $this->setIdUsuario($id_usuario);
        try {
            $db = $this->conectar();
            $sql = "SELECT u.*,
                           e.cep, e.logradouro AS endereco, e.numero, e.complemento, e.bairro, e.cidade, e.estado AS uf
                      FROM tb_usuario u
                 LEFT JOIN tb_endereco e ON u.id_endereco = e.id_endereco
                     WHERE u.id_usuario = :id
                     LIMIT 1";
            $st = $db->prepare($sql);
            $st->bindValue(':id', $this->getIdUsuario(), PDO::PARAM_INT);
            $st->execute();
            return $st->fetch(PDO::FETCH_ASSOC) ?: [];
        } catch (PDOException $e) {
            error_log("Erro ao buscar usuário por ID: " . $e->getMessage());
            return [];
        }
    }

    public function buscarUsuarioComEndereco($id_usuario)
    {
        try {
            $db = $this->conectar();
            $sql = "SELECT u.*,
                           e.cep, e.logradouro AS endereco, e.numero, e.complemento, e.bairro, e.cidade, e.estado AS uf
                      FROM tb_usuario u
                 LEFT JOIN tb_endereco e ON u.id_endereco = e.id_endereco
                     WHERE u.id_usuario = :id
                     LIMIT 1";
            $st = $db->prepare($sql);
            $st->bindValue(':id', (int)$id_usuario, PDO::PARAM_INT);
            $st->execute();
            $dados = $st->fetch(PDO::FETCH_ASSOC);
            return $dados ?: null;
        } catch (PDOException $e) {
            error_log("Erro ao buscar usuário+endereço: ".$e->getMessage());
            return null;
        }
    }

    public function editar_perfil($dadosUsuario, $dadosEndereco)
    {
        try {
            $db = $this->conectar();
            $db->beginTransaction();

            $sqlEndereco = "UPDATE tb_endereco SET
                                cep = :cep,
                                logradouro = :logradouro,
                                numero = :numero,
                                complemento = :complemento,
                                bairro = :bairro,
                                cidade = :cidade,
                                estado = :estado
                            WHERE id_endereco = :id_endereco";
            $stE = $db->prepare($sqlEndereco);
            $stE->bindValue(':cep', $dadosEndereco['cep']);
            $stE->bindValue(':logradouro', $dadosEndereco['endereco']);
            $stE->bindValue(':numero', $dadosEndereco['numero']);
            $stE->bindValue(':complemento', $dadosEndereco['complemento']);
            $stE->bindValue(':bairro', $dadosEndereco['bairro']);
            $stE->bindValue(':cidade', $dadosEndereco['cidade']);
            $stE->bindValue(':estado', $dadosEndereco['estado']);
            $stE->bindValue(':id_endereco', (int)$dadosUsuario['id_endereco'], PDO::PARAM_INT);
            $stE->execute();

            $sqlUsuario = "UPDATE tb_usuario SET
                                nome = :nome,
                                email = :email,
                                telefone = :telefone,
                                data_nascimento = :data_nascimento,
                                genero = :genero
                           WHERE id_usuario = :id_usuario";
            $stU = $db->prepare($sqlUsuario);
            $stU->bindValue(':nome', $dadosUsuario['nome']);
            $stU->bindValue(':email', $dadosUsuario['email']);
            $stU->bindValue(':telefone', $dadosUsuario['telefone']);
            $stU->bindValue(':data_nascimento', $dadosUsuario['data_nascimento']);
            $stU->bindValue(':genero', $dadosUsuario['genero']);
            $stU->bindValue(':id_usuario', (int)$dadosUsuario['id_usuario'], PDO::PARAM_INT);
            $stU->execute();

            $db->commit();
            return ['erro' => false, 'mensagem' => 'Perfil atualizado com sucesso!'];
        } catch (PDOException $e) {
            if ($db->inTransaction()) $db->rollBack();
            error_log("Erro ao editar perfil: " . $e->getMessage());
            return ['erro' => true, 'mensagem' => 'Erro ao atualizar o perfil.'];
        }
    }

    // === Adapte o Model para o Controller atual ===

// Gera token (64 chars), valida usuário ativo e salva com NOW(); retorna o token ou false
public function gerarTokenRecuperacao($email, $minutosValidade = 60)
{
    try {
        $db = $this->conectar();

        $email = strtolower(trim($email));
        // Confere existência e ativo=1
        $st = $db->prepare("SELECT id_usuario FROM tb_usuario WHERE email = :email AND ativo = 1 LIMIT 1");
        $st->bindValue(':email', $email, PDO::PARAM_STR);
        $st->execute();
        $user = $st->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            return false; // não revela existência
        }

        // Gera token e salva timestamp agora (validade checada por buscarPorToken)
        $token = bin2hex(random_bytes(32)); // 64 caracteres
        $ok = $this->salvarTokenRecuperacao($email, $token);

        return $ok ? $token : false;
    } catch (Throwable $e) {
        error_log("Erro gerarTokenRecuperacao: ".$e->getMessage());
        return false;
    }
}

// Compatível com o Controller: apenas delega para buscarPorToken (TTL de 1h)
public function buscarPorTokenValido($token)
{
    $res = $this->buscarPorToken($token);
    return $res ?: false;
}

}
?>
