<?php

##rotas de paginas (navegação do sistema)
//index.php?pagina
//exemplo> index.php?cliente
//pegar a url
// ROTAS DE PAGINAS (NAVEGAÇÃO)






#ROTAS DE ACAO
if (isset($_POST['login'])) {
    $objController = new Controller();
    $email = htmlspecialchars($_POST['email']);
    $senha = htmlspecialchars($_POST['senha']);
    $objController->validarLogin($email, $senha);
    exit; // <-- evita cair na navegação GET
}


//recuperar senha

// SOLICITAR RECUPERAÇÃO (envia link por e-mail)
if (isset($_POST['recuperar_senha'])) {
    $objController = new Controller();
    $email = htmlspecialchars($_POST['email']);
    $objController->recuperarSenha($email);
    exit;
}


// REDEFINIR SENHA (via token)
if (isset($_POST['redefinir_senha'])) {
    $objController = new Controller();
    $token     = $_POST['token'] ?? '';
    $nova      = $_POST['nova_senha'] ?? '';
    $confirmar = $_POST['confirmar_senha'] ?? '';
    $objController->processarResetSenha($token, $nova, $confirmar);
    exit;
}

//=========================================== CLIENTE ========================================================
// Inserir Cliente 

if (isset($_POST['verificar_cpf_cliente'])) {
    // DEBUG temporário
    //var_dump($_POST); exit;


    $objController = new Controller();

    $cpf = htmlspecialchars($_POST['cpf']);

    $objController->verificar_cpf_cliente($cpf);
}




if (isset($_POST['inserir_cliente'])) {
    //instanciar controller
    $objController = new Controller();

    // Dados do cliente
    $nome = htmlspecialchars($_POST['nome']);
    $cpf = htmlspecialchars($_POST['cpf']);
    $telefone = htmlspecialchars($_POST['telefone']);
    $email = htmlspecialchars($_POST['email']);
    $dt_nasc = htmlspecialchars($_POST['dt_nasc']);
    $status = htmlspecialchars($_POST['status']);
    $pontos_fidelidade = isset($_POST['pontos_fidelidade']) ? (int)$_POST['pontos_fidelidade'] : 0;
    $observacoes = htmlspecialchars($_POST['observacoes'] ?? '');

    // Dados do endereço
    $logradouro = htmlspecialchars($_POST['logradouro']);
    $numero = htmlspecialchars($_POST['numero']);
    $complemento = htmlspecialchars($_POST['complemento'] ?? '');
    $cidade = htmlspecialchars($_POST['cidade']);
    $cep = htmlspecialchars($_POST['cep']);
    $bairro = htmlspecialchars($_POST['bairro']);
    $estado = htmlspecialchars($_POST['estado']);

    //invocar o método de inserir_cliente
    $objController->inserir_cliente(
        $nome,
        $cpf,
        $telefone,
        $email,
        $dt_nasc,
        $status,
        $logradouro,
        $numero,
        $complemento,
        $cidade,
        $cep,
        $bairro,
        $estado,
        $pontos_fidelidade,
        $observacoes
    );
}

//consultar cliente "ATENÇÃO ERRO"
if (isset($_POST['consultar_cliente'])) {
    //instanciar controller
    $objController = new Controller();
    //dados
    $nome = htmlspecialchars($_POST['nome']);

    //invocar o método de consultar_cliente
    $objController->consultar_cliente($nome);
}

//alterar cliente
if (isset($_POST['alterar_cliente'])) {
    //instanciar controller
    $objController = new Controller();
    //dados
    $id_cliente = htmlspecialchars($_POST['id_cliente']);
    $nome = htmlspecialchars($_POST['nome']);
    $telefone = htmlspecialchars($_POST['telefone']);
    $email = htmlspecialchars($_POST['email']);
    $observacoes = htmlspecialchars($_POST['observacoes']);

    //invocar o método de alterar_cliente
    $objController->alterar_cliente($id_cliente, $nome, $telefone, $email, $observacoes);
}

//excluir cliente
if (isset($_POST['excluir_cliente'])) {
    //instanciar controller
    $objController = new Controller();
    //dados
    $id_cliente = htmlspecialchars($_POST['id_cliente']);
    //invocar o método de excluir_cliente
    $objController->excluir_cliente($id_cliente);
}

//========================================= FUNCIONÁRIO ======================================================
// consultar funcionário
if (isset($_POST['consultar_funcionario'])) {
    $nome = htmlspecialchars($_POST['nome']);
    $objController = new Controller();
    $objController->consultar_funcionario($nome);
}

// verificar CPF do funcionário
if (isset($_POST['verificar_cpf_funcionario'])) {
    $cpf = preg_replace('/[^0-9]/', '', $_POST['cpf']); // remove pontos e traços
    $objController = new Controller();
    $objController->verificar_cpf_funcionario($cpf);
}


// inserir funcionário
if (isset($_POST['inserir_funcionario'])) {
    $objController = new Controller();
    $nome = htmlspecialchars($_POST['nome']);
    $cpf = htmlspecialchars($_POST['cpf']);
    $telefone = htmlspecialchars($_POST['telefone']);
    $email = htmlspecialchars($_POST['email']);
    $dt_admissao = htmlspecialchars($_POST['dt_admissao']);
    $salario = htmlspecialchars($_POST['salario']);
    $cargo = htmlspecialchars($_POST['cargo']);
    $objController->inserir_funcionario($nome, $cpf, $telefone, $email, $dt_admissao, $salario, $cargo);
}

// alterar funcionário
if (isset($_POST['alterar_funcionario'])) {
    $objController = new Controller();
    $id_funcionario = htmlspecialchars($_POST['id_funcionario']);
    $nome = htmlspecialchars($_POST['nome']);
    $telefone = htmlspecialchars($_POST['telefone']);
    $email = htmlspecialchars($_POST['email']);
    $cargo = htmlspecialchars($_POST['cargo']);
    $objController->alterar_funcionario($id_funcionario, $nome, $telefone, $email, $cargo);
}

// excluir funcionário
if (isset($_POST['excluir_funcionario'])) {
    $objController = new Controller();
    $id_funcionario = htmlspecialchars($_POST['id_funcionario']);
    $objController->excluir_funcionario($id_funcionario);
}


//==========================================  SERVIÇO ========================================================

//inserir servico
if (isset($_POST['inserir_servico'])) {
    //instanciar controller
    $objController = new Controller();
    //dados
    $nome = htmlspecialchars($_POST['nome']);
    $descricao = htmlspecialchars($_POST['descricao']);
    $preco = htmlspecialchars($_POST['preco']);
    $carga_horaria = htmlspecialchars($_POST['carga_horaria']);
    //invocar o método de inserir_servico
    $objController->inserir_servico($nome, $descricao, $preco, $carga_horaria);
}


//consultar funcionario "ATENÇÃO ERRO"
if (isset($_POST['consultar_servico'])) {
    //instanciar controller
    $objController = new Controller();
    //dados
    $nome = htmlspecialchars($_POST['nome']);
    //invocar o método de consultar_funcionario
    $objController->consultar_servico($nome);
}

//alterar serviço
if (isset($_POST['alterar_servico'])) {
    //instanciar controller
    $objController = new Controller();
    //dados
    $id_Servico = htmlspecialchars($_POST['id_Servico']);
    $nome = htmlspecialchars($_POST['nome']);
    $descricao = htmlspecialchars($_POST['descricao']);
    $preco = htmlspecialchars($_POST['preco']);
    $carga_horaria = htmlspecialchars($_POST['carga_horaria']);
    //invocar o método de alterar_funcionario
    $objController->alterar_servico($id_Servico, $nome, $descricao, $preco, $carga_horaria);
}

//excluir funcionario
// excluir servico
if (isset($_POST['excluir_servico'])) {
    $objController = new Controller();
    $id_Servico = htmlspecialchars($_POST['id_servico']); // nome correto do campo
    $objController->excluir_servico($id_Servico);
}
//========================================= AGENDAMENTO ======================================================

//inserir agendamento
if (isset($_POST['inserir_agendamento'])) {
    $id_cliente = htmlspecialchars($_POST['id_cliente']);
    $id_funcionario = htmlspecialchars($_POST['id_funcionario']);
    $id_servico = htmlspecialchars($_POST['id_servico']);
    $data = htmlspecialchars($_POST['data_agendamento']);
    $hora = htmlspecialchars($_POST['hora_agendamento']);
    $data_hora_agendamento = $data . ' ' . $hora;
    $objController = new Controller();
    $objController->inserir_agendamentos($id_cliente, $id_funcionario, $id_servico, $data_hora_agendamento);
}



//consultar agendamento
if (isset($_POST['consultar_agendamento'])) {
    // sanitizar a entrada
    $id_agendamento = htmlspecialchars($_POST['id_agendamentos'] ?? '');


    // instanciar controller
    $objController = new Controller();
    $objController->consultar_agendamento($id_agendamento);
}


//alterar agendamento
if (isset($_POST['alterar_agendamento'])) {
    // Instanciar controller
    $objController = new Controller();

    // Receber os dados do formulário
    $id_agendamento = htmlspecialchars($_POST['id_agendamento']);
    $id_cliente = htmlspecialchars($_POST['id_cliente']);
    $id_funcionario = htmlspecialchars($_POST['id_funcionario']);
    $id_servico = htmlspecialchars($_POST['id_servico']);
    $data_hora_agendamento = htmlspecialchars($_POST['data_hora_agendamento']);

    // Invocar o método alterar_agendamentos
    $objController->alterar_agendamentos(
        $id_agendamento,
        $id_cliente,
        $id_funcionario,
        $id_servico,
        $data_hora_agendamento
    );
}


//excluir agendamento
if (isset($_POST['excluir_agendamento'])) {
    //instanciar controller
    $objController = new Controller();
    //dados
    $id_agendamento = htmlspecialchars($_POST['id_agendamento']);
    //invocar o método de excluir_agendamento
    $objController->excluir_agendamentos($id_agendamento);
}
//========================================= TRANSAÇÕES ======================================================

if (isset($_POST['registrar_transacao'])) {
    $controller = new Controller();
    $controller->registrar_transacao(
        $_POST['id_cliente'],
        $_POST['id_servico'],
        $_POST['id_agendamento'],
        $_POST['valor_final'],
        $_POST['forma_pagamento'],
        $_POST['satisfacao'] ?? 5
    );
}



//=========================================Promoções=======================================================
//consultar cliente "ATENÇÃO ERRO"
if (isset($_POST['consultar_promocoes'])) {
    //instanciar controller
    $objController = new Controller();
    //dados
    $nome = htmlspecialchars($_POST['nome']);

    //invocar o método de consultar_cliente
    $objController->consultar_promocoes($nome);
}

//inserir servico
if (isset($_POST['inserir_promocao'])) {
    //instanciar controller
    $objController = new Controller();
    //dados
    $nome = htmlspecialchars($_POST['nome']);
    $descricao = htmlspecialchars($_POST['descricao']);
    $desconto_percentual = htmlspecialchars($_POST['desconto_percentual']);
    $data_inicio = htmlspecialchars($_POST['data_inicio']);
    $data_fim = htmlspecialchars($_POST['data_fim']);

    //invocar o método de inserir_servico
    $objController->inserir_promocao($nome, $descricao, $desconto_percentual, $data_fim, $data_inicio);
}

//alterar serviço
if (isset($_POST['alterar_promocao'])) {
    $objController = new Controller();

    $id = htmlspecialchars($_POST['id']);
    $nome = htmlspecialchars($_POST['nome']);
    $descricao = htmlspecialchars($_POST['descricao']);
    $desconto_percentual = htmlspecialchars($_POST['desconto_percentual']);
    $data_inicio = htmlspecialchars($_POST['data_inicio']);
    $data_fim = htmlspecialchars($_POST['data_fim']);

    $objController->alterar_promocao($id, $nome, $descricao, $desconto_percentual, $data_inicio, $data_fim);
}


//excluir funcionario
if (isset($_POST['excluir_promocao'])) {
    //instanciar controller
    $objController = new Controller();
    //dados
    $id = htmlspecialchars($_POST['id']);
    //invocar o método de excluir_funcionario
    $objController->excluir_promocao($id);
}


//=========================================== USUÁRIO ========================================================
if (isset($_POST['inserir_usuario'])) {
    require_once 'Controller/Controller.class.php';
    $controller = new Controller();
    $controller->cadastrarUsuario($_POST); // ✅ passe os dados
    exit; // evita reprocessar a página
}




//Completar cadastro 
if (isset($_POST['completar_cadastro'])) {
    $dados = [
        'id_usuario' => $_POST['id_usuario'],
        'data_nascimento' => $_POST['data_nascimento'],
        'genero' => $_POST['genero'],
        'telefone' => $_POST['telefone'],
        'notificacoes_email' => isset($_POST['notificacoes_email']) ? 1 : 0,
        'lembretes_agendamento' => isset($_POST['lembretes_agendamento']) ? 1 : 0,
        'foto_perfil' => $_FILES['foto_perfil'] ?? null
    ];

    $endereco = [
        'cep' => $_POST['cep'],
        'rua' => $_POST['rua'],
        'numero' => $_POST['numero'],
        'bairro' => $_POST['bairro'],
        'cidade' => $_POST['cidade'],
        'estado' => $_POST['estado']
    ];

    $controller = new Controller();
    $controller->completar_cadastro($dados, $endereco);
}



// // Consultar Usuário
// if (isset($_POST['consultar_usuario'])) {
//     // Instanciar controller
//     $objController = new Controller();
//     // Dados
//     $nome = htmlspecialchars($_POST['nome']);

//     // Invocar o método de consultar_usuario
//     $objController->consultar_usuario($nome);
// }

// // Alterar Usuário
// if (isset($_POST['alterar_usuario'])) {
//     // Instanciar controller
//     $objController = new Controller();

//     // Dados básicos
//     $id_usuario = (int)$_POST['id_usuario'];
//     $nome = htmlspecialchars($_POST['nome']);
//     $email = htmlspecialchars($_POST['email']);
//     $nivel_acesso = htmlspecialchars($_POST['nivel_acesso']);

//     // Dados opcionais
//     $cpf = isset($_POST['cpf']) ? htmlspecialchars($_POST['cpf']) : null;
//     $telefone = isset($_POST['telefone']) ? htmlspecialchars($_POST['telefone']) : null;

//     // Tratamento da foto de perfil
//     $foto_perfil = null;
//     if (isset($_FILES['foto_perfil']) && $_FILES['foto_perfil']['error'] === UPLOAD_ERR_OK) {
//         $foto_perfil = $this->uploadFoto($_FILES['foto_perfil']);
//     }

//     // Preparar array de dados para atualização
//     $dadosUsuario = [
//         'nome' => $nome,
//         'email' => $email,
//         'nivel_acesso' => $nivel_acesso,
//         'cpf' => $cpf,
//         'telefone' => $telefone
//     ];

//     // Se uma nova foto foi enviada, adicionar ao array
//     if ($foto_perfil) {
//         $dadosUsuario['foto_perfil'] = $foto_perfil;
//     }

//     // Se senha foi fornecida, atualizar
//     if (!empty($_POST['senha'])) {
//         $senha = $_POST['senha'];
//         $confirmar_senha = $_POST['confirmar_senha'];

//         if ($senha === $confirmar_senha) {
//             $dadosUsuario['senha'] = password_hash($senha, PASSWORD_DEFAULT);
//         } else {
//             $objController->mostrarMensagem("As senhas não coincidem!", 'error');
//             exit;
//         }
//     }

//     // Invocar o método de alterar_usuario
//     $objController->alterar_usuario($id_usuario, $dadosUsuario);
// }

// // Excluir Usuário
// if (isset($_POST['excluir_usuario'])) {
//     // Instanciar controller
//     $objController = new Controller();
//     // Dados
//     $id_usuario = (int)$_POST['id_usuario'];

//     // Invocar o método de excluir_usuario
//     $objController->excluir_usuario($id_usuario);
// }

// // Ativar/Desativar Usuário
// if (isset($_POST['toggle_status_usuario'])) {
//     // Instanciar controller
//     $objController = new Controller();
//     // Dados
//     $id_usuario = (int)$_POST['id_usuario'];
//     $status = $_POST['status'] === 'true';

//     // Invocar o método de toggle_status_usuario
//     $objController->toggle_status_usuario($id_usuario, $status);
// }

// Detecta corretamente a URL index.php?perfil
if (isset($_GET['pagina']) && $_GET['pagina'] === 'perfil') {
    require_once 'controller/Controller.class.php';
    $controller = new Controller();
    $controller->exibirPerfil(); // ou carregarPerfil($_SESSION['id_usuario']);
}


if (isset($_POST['editar_perfil'])) {
    // Instancia o controller
    $objController = new Controller();

    // Sanitiza os dados de entrada (protege contra XSS)
    $dados = array_map('htmlspecialchars', $_POST);

    // Chama o método passando todos os dados de forma segura
    $objController->editar_perfil($dados);
}


if (isset($_GET['pagina']) && $_GET['pagina'] === 'dashboard') {
    require_once 'controller/Controller.class.php';

    $controller = new Controller();
    $controller->exibirDashboard();
}




// Rota para Relatórios
// Exibir Relatórios
if (isset($_GET['pagina']) && $_GET['pagina'] === 'relatorios') {
    // Instanciar controller
    $objController = new Controller();

    // Capturar filtros (se enviados)
    $dataInicio = isset($_POST['data_inicio']) ? htmlspecialchars($_POST['data_inicio']) : null;
    $dataFim = isset($_POST['data_fim']) ? htmlspecialchars($_POST['data_fim']) : null;

    // Invocar o método específico para relatórios
    $objController->exibirRelatorios($dataInicio, $dataFim);
}



// Exibe o chatbot
if (isset($_GET['pagina']) && $_GET['pagina'] === 'chatbot') {
    require_once 'controller/Controller.class.php';
    $controller = new Controller();
    $controller->exibirChatbot();
}



// Carregar conversa (AJAX)
// Carregar conversa
if (isset($_POST['acao']) && $_POST['acao'] === 'carregar_conversa') {
    require_once __DIR__ . '/controller/Controller.class.php';
    $controller = new Controller();
    $controller->carregarConversa($_POST['numero']);
    exit;
}

// Enviar mensagem
if (isset($_POST['acao']) && $_POST['acao'] === 'enviar_mensagem_chat') {
    $controller = new Controller();
    $controller->enviarMensagemChat();
    exit;
}


// Rota para Webhook do WhatsApp
// if ($uri === '/webhook/whatsapp') {
//     $ctrl = new WebhookController();
//     if ($method === 'GET') {
//         $ctrl->verify();
//     }
//     if ($method === 'POST') {
//         $ctrl->receive();
//     }
//     exit;
// }

// Rota para envio manual de mensagem
// if ($uri === '/whatsapp/send') {
//     (new WhatsAppController())->send();
//     exit;
// }



if (isset($_GET['pagina'])) {
    $pagina = $_GET['pagina'];

    if ($pagina === 'perfil') {
        $controller = new Controller();
        $controller->exibirPerfil();
    } else {
        $controller = new Controller();
        $controller->mostrarView($pagina);
    }
}
