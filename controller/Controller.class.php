<?php
//classe de controle
class Controller
{
    //atributos

    //métodos

    //redirecionar pagina
    public function mostrarView($pagina)
{
    // Caso seja a página de relatórios, chama o método correto
    if ($pagina === 'relatorios') {
        $dataInicio = $_POST['data_inicio'] ?? null;
        $dataFim = $_POST['data_fim'] ?? null;
        $this->exibirRelatorios($dataInicio, $dataFim);
        return;
    }

    // Para as outras páginas, apenas inclui a view normalmente
    require_once 'view/' . $pagina . '.php';
}


    public function validarLogin($email, $senha)
    {
        $objUsuario = new Usuario();
        $usuario = $objUsuario->buscarPorEmail($email);

        if (!$usuario) {
            die("Usuário não encontrado no banco!");
        }

        if (!password_verify($senha, $usuario->senha)) {
            header("Location: login.php?erro=1");
            exit;
        }

        // Inicia sessão
        $_SESSION['id_usuario'] = $usuario->id_usuario;
        $_SESSION['nome'] = $usuario->nome;
        $_SESSION['email'] = $usuario->email;
        $_SESSION['nivel_acesso'] = $usuario->nivel_acesso;
        $_SESSION['telefone'] = $usuario->telefone ?? null; // Adiciona telefone se for usado
        $_SESSION['cadastro_completo'] = $usuario->cadastro_completo ?? 0;

        // Se o cadastro ainda não foi completado, marca para exibir o modal
        if ($usuario->cadastro_completo == 0) {
            $_SESSION['mostrar_modal_primeiro_acesso'] = true;
        }

        // Atualiza último acesso
        $objUsuario->registrarAcesso($usuario->id_usuario);

        // Redireciona para o dashboard
        header("Location: index.php?pagina=dashboard");
        exit;
    }


       



    

//=============================================== modal para mensagem ==================================================================================== 
    public function mostrarMensagem($mensagem)
    {
        //<!-- Modal -->
        print '<div class="modal fade" id="mensagem" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">';
        print '  <div class="modal-dialog">';
        print '    <div class="modal-content">';
        print '      <div class="modal-header">';
        print '        <h5 class="modal-title" id="exampleModalLabel">Informação</h5>';
        print '        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>';
        print '      </div>';
        print '      <div class="modal-body">';
        print '        <div class="alert alert-warning" role="alert">';
        print $mensagem;
        print '        </div>';
        print '      </div>';
        print '      <div class="modal-footer">';
        print '        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">X</button>';
        print '      </div>';
        print '    </div>';
        print '  </div>';
        print '</div>';

        //JS
        print '<script>';
        print '    document.addEventListener("DOMContentLoaded", function() {';
        print '    var myModal = new bootstrap.Modal(document.getElementById("mensagem"));';
        print '    myModal.show();});';
        print '</script>';
    }


//=============================================== mostrar menu============================================================================================
    private function gerarMenu()
    {
    print '<aside id="sidebar" class="fixed top-0 left-0 w-64 h-screen bg-purple-800 text-white flex flex-col shadow-lg z-50">';
    print '<div class="p-4 border-b border-purple-700">';
    print '    <h3 class="text-lg font-bold">CRM Salão</h3>';
    print '</div>';

    print '<nav class="mt-6 flex-1 overflow-y-auto">';

    // Dashboard
    print '<a href="index.php?pagina=dashboard" class="flex items-center py-3 px-5 text-white hover:text-gray-100 hover:bg-violet-700 rounded transition-colors">';
    print '    <i class="fas fa-tachometer-alt"></i>';
    print '    <span class="ml-4">Dashboard</span>';
    print '</a>';

    // Agendamentos
    print '<a href="index.php?pagina=agendamentos" class="flex items-center py-3 px-5 text-white hover:text-gray-100 hover:bg-violet-700 rounded transition-colors">';
    print '    <i class="fas fa-calendar-alt"></i>';
    print '    <span class="ml-4">Agendamento</span>';
    print '</a>';

    // Clientes
    print '<a href="index.php?pagina=clientes" class="flex items-center py-3 px-5 text-white hover:text-gray-100 hover:bg-violet-700 rounded transition-colors">';
    print '    <i class="fas fa-users"></i>';
    print '    <span class="ml-4">Cliente</span>';
    print '</a>';

    // Funcionários
    print '<a href="index.php?pagina=funcionarios" class="flex items-center py-3 px-5 text-white hover:text-gray-100 hover:bg-violet-700 rounded transition-colors">';
    print '    <i class="fas fa-user-tie"></i>';
    print '    <span class="ml-4">Funcionário</span>';
    print '</a>';

    // Serviços
    print '<a href="index.php?pagina=servicos" class="flex items-center py-3 px-5 text-white hover:text-gray-100 hover:bg-violet-700 rounded transition-colors">';
    print '    <i class="fas fa-cut"></i>';
    print '    <span class="ml-4">Serviços</span>';
    print '</a>';

    // Relatórios
    print '<a href="index.php?pagina=relatorios" class="flex items-center py-3 px-5 text-white hover:text-gray-100 hover:bg-violet-700 rounded transition-colors">';
    print '    <i class="fas fa-chart-line"></i>';
    print '    <span class="ml-4">Relatório</span>';
    print '</a>';

    // Promoções
    print '<a href="index.php?pagina=promocoes" class="flex items-center py-3 px-5 text-white hover:text-gray-100 hover:bg-violet-700 rounded transition-colors">';
    print '    <i class="fas fa-tags"></i>';
    print '    <span class="ml-4">Promoções</span>';
    print '</a>';

    // Chat
    print '<a href="index.php?pagina=chatbot" class="flex items-center py-3 px-5 text-white hover:text-gray-100 hover:bg-violet-700 rounded transition-colors">';
    print '    <i class="fas fa-comments"></i>';
    print '    <span class="ml-4">Chat</span>';
    print '</a>';

    print '</nav>';

    // Menu inferior
    print '<div class="mt-auto p-4 border-t border-purple-700">';
    print '    <div class="relative">';
    print '        <button class="flex items-center w-full py-2 px-4 text-white hover:bg-violet-700 rounded transition-colors">';
    print '            <i class="fas fa-user-circle"></i>';
    print '            <span class="ml-3">Minha Conta</span>';
    print '            <i class="fas fa-chevron-down ml-auto"></i>';
    print '        </button>';
    print '        <div class="absolute bottom-full left-0 mb-2 w-full bg-purple-700 rounded shadow-lg hidden">';
    print '            <a href="index.php?pagina=perfil" class="block py-2 px-4 text-white hover:bg-violet-600 transition-colors">';
    print '                <i class="fas fa-user mr-2"></i> Meu Perfil';
    print '            </a>';
    print '            <a href="index.php?pagina=logout" class="block py-2 px-4 text-white hover:bg-violet-600 transition-colors">';
    print '                <i class="fas fa-sign-out-alt mr-2"></i> Sair';
    print '            </a>';
    print '        </div>';
    print '    </div>';
    print '</div>';

    print '</aside>';

    // Script para dropdown da conta
    print '<script>';
    print 'document.querySelector(".relative button").addEventListener("click", function() {';
    print '    this.nextElementSibling.classList.toggle("hidden");';
    print '});';
    print '</script>';
    }



//=============================================== Usuario Inicio de cadastro =================================================================================================    

    public function recuperarSenha($email)
{
    require_once __DIR__ . '/../model/Usuario.class.php';
    require_once __DIR__ .  './PHPMailer.class.php';
    require_once __DIR__ .  './SMTP.class.php';

    // BASE dinâmica (http/https + host + pasta do projeto)
    $scheme  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host    = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $baseUri = rtrim(dirname($_SERVER['PHP_SELF'] ?? '/'), '/\\');
    $BASE    = $scheme . '://' . $host . ($baseUri === '/' ? '' : $baseUri);

    $email   = strtolower(trim($email));
    $usuario = new Usuario();

    // 1) Verifica se o e-mail está cadastrado
    $dados = $usuario->buscarPorEmail($email);
    if (!$dados) {
        echo "<script>alert('E-mail não cadastrado.'); window.location='{$BASE}/view/recuperar.php';</script>";
        exit;
    }

    // 2) Gera token (uso único) com validade
    $token = $usuario->gerarTokenRecuperacao($email, 60);
    if (!$token) {
        echo "<script>alert('Não foi possível gerar o link de recuperação. Tente novamente.'); history.back();</script>";
        exit;
    }

    // 3) Monta link p/ resetar (ajuste o caminho conforme onde está seu resetar.php)
    $link = "{$BASE}/view/resetar.php?token={$token}";

    // 4) Envia o e-mail
    $assunto  = "Recuperação de senha - CRM ThiJess";
    $mensagem = "
        <p>Você solicitou a redefinição de senha do CRM ThiJess.</p>
        <p>Use o link (válido por 60 minutos):<br>
        <a href='{$link}' target='_blank'>{$link}</a></p>
        <p>Se você não solicitou, ignore este e-mail.</p>
    ";

    $enviado = false;
    try {
        $mail = new PHPMailer(true);
        $mail->CharSet   = 'UTF-8';
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;
        $mail->Username   = 'crmthijesssystem@gmail.com';
        $mail->Password   = 'dysc ewdd zudt bqqc'; // use senha de app do Gmail (não deixe em branco)

        $mail->setFrom('crmthijesssystem@gmail.com', 'ThiJess CRM');
        $mail->addAddress($email, $dados->nome ?? '');
        $mail->isHTML(true);
        $mail->Subject = $assunto;
        $mail->Body    = $mensagem;

        $enviado = $mail->send();
    } catch (Throwable $e) {
        error_log('Erro envio recuperação: ' . $e->getMessage());
    }

    if ($enviado) {
        echo "<script>alert('Enviamos um link de recuperação para o e-mail cadastrado.'); window.location='{$BASE}/login.php';</script>";
    } else {
        echo "<script>alert('Não foi possível enviar o e-mail agora. Tente novamente em instantes.'); history.back();</script>";
    }
    exit;
}


public function processarResetSenha($token, $novaSenha, $confirmarSenha)
{
    require_once 'model/Usuario.class.php';

    $token       = trim($token);
    $novaSenha   = (string)$novaSenha;
    $confirmar   = (string)$confirmarSenha;

    if ($token === '' || $novaSenha === '' || $confirmar === '') {
        echo "<script>alert('Preencha todos os campos.'); history.back();</script>";
        return;
    }
    if ($novaSenha !== $confirmar) {
        echo "<script>alert('As senhas não coincidem.'); history.back();</script>";
        return;
    }
    if (strlen($novaSenha) < 8) {
        echo "<script>alert('A nova senha deve ter pelo menos 8 caracteres.'); history.back();</script>";
        return;
    }

    $usuario = new Usuario();
    // Confirma validade/expiração do token
    if (!$usuario->buscarPorTokenValido($token)) {
        echo "<script>alert('Token inválido ou expirado.'); window.location.href='recuperar.php';</script>";
        return;
    }

    // Passa senha PURA; o Model faz password_hash e invalida o token
    $ret = $usuario->atualizarSenhaPorToken($token, $novaSenha);

    if (is_array($ret) && ($ret['erro'] ?? true) === false) {
        echo "<script>alert('Senha atualizada com sucesso!'); window.location.href='login.php';</script>";
    } else {
        $msg = is_array($ret) ? ($ret['mensagem'] ?? 'Erro ao atualizar a senha.') : 'Erro ao atualizar a senha.';
        echo "<script>alert('{$msg}'); history.back();</script>";
    }
}


//=============================================== CLIENTE ================================================================================================ 

    public function listartodosClientes()
        {
        $objCliente = new Cliente();
        if (!empty($filtros)) {
            $clientes = $objCliente->listarTodosClientes($filtros);
        } else {
            $clientes = $objCliente->listarTodosClientes();
        }

        return $clientes;
        }
    //Consultar cliente "ATENÇÃO ERRO"
    public function consultar_cliente($nome)
    {
        $objCliente = new Cliente();
        $resultados = $objCliente->consultarClientePorNome($nome);

        if ($resultados === false) {
            $this->mostrarMensagem("Erro na consulta!");
        } elseif (empty($resultados)) {
            $this->mostrarMensagem("Nenhum  cliente encontrado.");
        }

        include_once 'view/clientes.php';
    }

    //Inserir cliente
    public function inserir_cliente(
        $nome,
        $cpf,
        $telefone,
        $email,
        $dt_nasc,
        $status_cliente,
        $logradouro,
        $numero,
        $complemento,
        $cidade,
        $cep,
        $bairro,
        $estado,
        $pontos_fidelidade = 0,
        $observacoes = ''
    ) {
        try {
            // Prepara dados do cliente
            $dadosCliente = [
                'nome' => $nome,
                'cpf' => $cpf,
                'telefone' => $telefone,
                'email' => $email,
                'dt_nasc' => $dt_nasc,
                'status_cliente' => $status_cliente,
                'pontos_fidelidade' => $pontos_fidelidade,
                'observacoes' => $observacoes
            ];

            // Prepara dados do endereço
            $dadosEndereco = [
                'logradouro' => $logradouro,
                'numero' => $numero,
                'complemento' => $complemento,
                'cidade' => $cidade,
                'cep' => $cep,
                'bairro' => $bairro,
                'estado' => $estado
            ];

            //instanciar a classe adicionar_cliente
            $objCliente = new Cliente();
            //invocar o metodo
            $id = $objCliente->inserirClienteComEndereco($dadosCliente, $dadosEndereco);

            if ($id) {
                $this->mostrarView('clientes');
                $this->mostrarMensagem("Cliente cadastrado com sucesso! ID: $id", 'success');
                return $id;
            } else {
                throw new Exception("Falha ao cadastrar cliente");
            }
        } catch (Exception $e) {
            $this->mostrarMensagem("Erro ao cadastrar cliente: " . $e->getMessage(), 'error');
            return false;
        }
    }

    //Modal inserir cliente
    public function modal_cpf_cliente()
    {
        print '<div class="modal fade" id="modalVerificarCpf" tabindex="-1" aria-labelledby="modalVerificarCpfLabel" aria-hidden="true">';
        print '  <div class="modal-dialog modal-dialog-centered">';
        print '    <div class="modal-content rounded-xl">';
        print '      <div class="modal-header bg-purple-600 text-white rounded-t-xl">';
        print '        <h5 class="modal-title" id="modalVerificarCpfLabel">Verificar CPF do Cliente</h5>';
        print '        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>';
        print '      </div>';
        print '      <form action="index.php" method="POST">';
        print '        <div class="modal-body">';
        print '          <div class="mb-3">';
        print '            <label for="cpfInput" class="form-label">CPF</label>';
        print '            <input type="text" class="form-control" id="cpfInput" name="cpf" placeholder="000.000.000-00" required>';
        print '          </div>';
        print '        </div>';
        print '        <div class="modal-footer">';
        print '          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>';
        print '          <button type="submit" name="verificar_cpf_cliente" class="btn btn-purple">Verificar</button>';
        print '        </div>';
        print '      </form>';
        print '    </div>';
        print '  </div>';
        print '</div>';
    
        // Adiciona script da máscara
        print '<script>
            document.addEventListener("DOMContentLoaded", function() {
                const cpfInput = document.getElementById("cpfInput");
                cpfInput.addEventListener("input", function(e) {
                    let value = e.target.value.replace(/\\D/g, "");
                    if (value.length > 11) value = value.slice(0, 11);
                    value = value.replace(/(\\d{3})(\\d)/, "$1.$2");
                    value = value.replace(/(\\d{3})(\\d)/, "$1.$2");
                    value = value.replace(/(\\d{3})(\\d{1,2})$/, "$1-$2");
                    e.target.value = value;
                });
            });
        </script>';
    }
    

   public function verificar_cpf_cliente($cpf)
    {
   // ← Isso é necessário antes de usar $_SESSION

    $objCliente = new Cliente();
    $resultado = $objCliente->verificarCpf($cpf);

    if ($resultado === true) {
        $this->mostrarMensagem("CPF já cadastrado no sistema.");
    } else {
        $_SESSION['cpf_temp'] = $cpf;
        $_SESSION['abrir_modal_formulario'] = true;
        $this->mostrarView('clientes');
    }
    }




    public function modal_formulario_cliente()
{
    $cpf = $_SESSION['cpf_temp'] ?? '';
    unset($_SESSION['cpf_temp']); // Limpa após uso

    print '<div class="modal fade" id="modalFormularioCliente" tabindex="-1" aria-labelledby="modalFormularioClienteLabel" aria-hidden="true">';
    print '  <div class="modal-dialog modal-xl modal-dialog-centered">';
    print '    <div class="modal-content">';
    print '      <div class="modal-header bg-purple-600 text-white">';
    print '        <h5 class="modal-title" id="modalFormularioClienteLabel">Cadastrar Cliente</h5>';
    print '        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>';
    print '      </div>';
    print '      <form method="post" action="index.php">';
    print '        <div class="modal-body row g-3">';

    // Campo CPF visível e readonly
    print '          <div class="col-md-6">';
    print '            <label for="cpf" class="form-label">CPF</label>';
    print '            <input type="text" name="cpf" id="cpf" value="' . htmlspecialchars($cpf) . '" class="form-control" readonly>';
    print '          </div>';

    print '          <div class="col-md-6">';
    print '            <label for="nome" class="form-label">Nome Completo</label>';
    print '            <input type="text" name="nome" placeholder="Nome Completo" required class="form-control">';
    print '          </div>';

    print '          <div class="col-md-6"><input type="text" name="telefone" placeholder="Telefone" class="form-control"></div>';
    print '          <div class="col-md-6"><input type="email" name="email" placeholder="Email" class="form-control"></div>';
    print '          <div class="col-md-6"><input type="date" name="dt_nasc" max="' . date('Y-m-d') . '" class="form-control"></div>';
    print '          <div class="col-md-6"><select name="status" class="form-select"><option value="Ativo">Ativo</option><option value="Inativo">Inativo</option></select></div>';

    // Endereço com campos da API ViaCEP em readonly
    print '          <div class="col-md-6"><input type="text" name="cep" id="cep" placeholder="CEP" class="form-control" onblur="buscarEndereco()"></div>';
    print '          <div class="col-md-6"><input type="text" name="logradouro" id="logradouro" placeholder="Rua" class="form-control" readonly></div>';
    print '          <div class="col-md-6"><input type="text" name="numero" placeholder="Número" class="form-control"></div>';
    print '          <div class="col-md-6"><input type="text" name="complemento" placeholder="Complemento" class="form-control"></div>';
    print '          <div class="col-md-6"><input type="text" name="bairro" id="bairro" placeholder="Bairro" class="form-control" readonly></div>';
    print '          <div class="col-md-6"><input type="text" name="cidade" id="cidade" placeholder="Cidade" class="form-control" readonly></div>';
    print '          <div class="col-md-6"><input type="text" name="estado" id="estado" placeholder="Estado" class="form-control" readonly></div>';

    print '          <div class="col-md-6"><input type="number" name="pontos_fidelidade" placeholder="Pontos de Fidelidade" value="0" class="form-control"></div>';
    print '          <div class="col-12"><textarea name="observacoes" placeholder="Observações" rows="2" class="form-control"></textarea></div>';

    print '        </div>';
    print '        <div class="modal-footer">';
    print '          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>';
    print '          <button type="submit" name="inserir_cliente" class="btn btn-purple">Salvar</button>';
    print '        </div>';
    print '      </form>';
    print '    </div>';
    print '  </div>';
    print '</div>';
}





    //Alterar cliente
    public function alterar_cliente($id_Cliente, $nome, $telefone, $email, $observacoes)
    {
        $objCliente = new Cliente();

        $resultado = $objCliente->alterarCliente($id_Cliente, $nome,  $telefone, $email, $observacoes);

        if ($resultado === false) {
            $this->mostrarMensagem("Erro ao atualizar cliente!");
        } else {
            $this->mostrarView('clientes');
            $this->mostrarMensagem("Cliente atualizado com sucesso!");
        }
    }

    //Modal alterar cliente
    public function modal_alterar_cliente($id_Cliente, $nome, $telefone, $email = '', $observacoes = '')
{
    // Valores padrão
    $email = $email ?: '';
    $observacoes = $observacoes ?: '';

    print '<div class="modal fade" id="alterar_cliente' . $id_Cliente . '" tabindex="-1" aria-labelledby="modalLabelAlterarCliente" aria-hidden="true">';
    print '  <div class="modal-dialog modal-lg">';
    print '    <div class="modal-content">';
    print '      <div class="modal-header bg-purple-700 text-white">';
    print '        <h5 class="modal-title" id="modalLabelAlterarCliente">Alterar Cliente</h5>';
    print '        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>';
    print '      </div>';
    print '      <form method="post" action="index.php" onsubmit="return validarFormulario' . $id_Cliente . '()">';

    print '        <div class="modal-body row">';
    print '          <div class="col-12 mb-3"><h6 class="border-bottom pb-2">Dados Pessoais</h6></div>';

    print '          <div class="form-group col-md-6 mb-3">';
    print '            <label for="nome_alterar' . $id_Cliente . '">Nome</label>';
    print '            <input type="text" class="form-control" id="nome_alterar' . $id_Cliente . '" name="nome" value="' . $nome . '" required>';
    print '          </div>';

    print '          <div class="form-group col-md-6 mb-3">';
    print '            <label for="telefone_alterar' . $id_Cliente . '">Telefone</label>';
    print '            <input type="text" class="form-control" id="telefone_alterar' . $id_Cliente . '" name="telefone" value="' . $telefone . '" required>';
    print '          </div>';

    print '          <div class="form-group col-md-6 mb-3">';
    print '            <label for="email_alterar' . $id_Cliente . '">E-mail</label>';
    print '            <input type="email" class="form-control" id="email_alterar' . $id_Cliente . '" name="email" value="' . $email . '" required>';
    print '          </div>';

    print '          <div class="form-group col-md-6 mb-3">';
    print '            <label for="obs_alterar' . $id_Cliente . '">Observações</label>';
    print '            <textarea class="form-control" id="obs_alterar' . $id_Cliente . '" name="observacoes" rows="2">' . $observacoes . '</textarea>';
    print '          </div>';

    print '          <input type="hidden" name="id_cliente" value="' . $id_Cliente . '">';
    print '        </div>';

    print '        <div class="modal-footer">';
    print '          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>';
    print '          <button type="submit" name="alterar_cliente" class="btn btn-purple">Salvar Alterações</button>';
    print '        </div>';

    print '      </form>';
    print '    </div>';
    print '  </div>';
    print '</div>';

    // Scripts
    print '<script>
        document.addEventListener("DOMContentLoaded", function() {
            const telInput = document.getElementById("telefone_alterar' . $id_Cliente . '");
            telInput.addEventListener("input", function(e) {
                let value = e.target.value.replace(/\\D/g, "");
                if (value.length > 11) value = value.slice(0, 11);
                value = value.replace(/(\\d{2})(\\d)/, "($1) $2");
                value = value.replace(/(\\d{5})(\\d)/, "$1-$2");
                e.target.value = value;
            });
        });

        function validarFormulario' . $id_Cliente . '() {
            const nome = document.getElementById("nome_alterar' . $id_Cliente . '").value.trim();
            const telefone = document.getElementById("telefone_alterar' . $id_Cliente . '").value.trim();
            const email = document.getElementById("email_alterar' . $id_Cliente . '").value.trim();

            if (!nome || !telefone || !email) {
                alert("Preencha todos os campos obrigatórios.");
                return false;
            }
            return true;
        }
    </script>';
}



    //Excluir cliente
   public function excluir_cliente($id_Cliente)
    {
        $objCliente = new Cliente();

        //invocar o método
        if ($objCliente->excluir_cliente($id_Cliente) == true) {
            //iniciar sessao
            //session_start();
            //inserir menu
            //$menu = $this->gerarMenu();
            //incluir a view
            include_once 'view/clientes.php';
            //mostrar mensagem
            $this->mostrarMensagem("Cliente excluído com sucesso!");
        } else {
            
            //inserir menu
            $menu = $this->gerarMenu();
            //incluir a view
            include_once 'view/clientes.php';
            //mostrar mensagem
            $this->mostrarMensagem("Erro ao excluir cliente, verifique se possui agendamento em aberto!");
        }
    }

    

  


    //Modal excluir cliente
    public function modal_excluir_cliente($id_Cliente, $nome)
    {
    print '<!-- Modal Excluir Cliente -->';
    print '<div class="modal fade" id="excluir_cliente' . $id_Cliente . '" tabindex="-1" aria-labelledby="modalLabelExcluirCliente" aria-hidden="true">';
    print '  <div class="modal-dialog">';
    print '    <div class="modal-content">';
    print '      <form method="post" action="index.php">';
    print '        <div class="modal-header bg-danger text-white">';
    print '          <h5 class="modal-title" id="modalLabelExcluirCliente">Excluir Cliente</h5>';
    print '          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>';
    print '        </div>';
    print '        <div class="modal-body">';
    print '          <p>Você tem certeza que deseja excluir o cliente <strong>' . $nome . '</strong>?</p>';
    print '          <p><strong>Atenção:</strong> Esta ação não poderá ser desfeita.</p>';
    print '          <input type="hidden" name="id_cliente" value="' . $id_Cliente . '">';
    print '        </div>';
    print '        <div class="modal-footer">';
    print '          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>';
    print '          <button type="submit" name="excluir_cliente" class="btn btn-danger">Excluir</button>';
    print '        </div>';
    print '      </form>';
    print '    </div>';
    print '  </div>';
    print '</div>';
    }


    public function modal_transacao($agendamento)
    {
        print '<div class="modal fade" id="modal_transacao' . $agendamento->id_agendamento . '" tabindex="-1" aria-labelledby="modalLabelTransacao" aria-hidden="true">';
        print '  <div class="modal-dialog modal-lg">';
        print '    <div class="modal-content">';
        print '      <div class="modal-header bg-purple-700 text-white">';
        print '        <h5 class="modal-title" id="modalLabelTransacao"> Registrar Transação</h5>';
        print '        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>';
        print '      </div>';
    
        print '      <form method="post" action="index.php">';
        print '        <input type="hidden" name="id_agendamento" value="' . $agendamento->id_agendamento . '">';
        print '        <input type="hidden" name="id_cliente" value="' . $agendamento->id_cliente . '">';
        print '        <input type="hidden" name="id_servico" value="' . $agendamento->id_servico . '">';
        print '        <div class="modal-body row g-3">';
    
        print '          <div class="col-md-6">';
        print '            <label class="form-label">Valor Final (R$)</label>';
        print '            <input type="text" name="valor_final" class="form-control" value="' . number_format($agendamento->preco_servico, 2, ',', '.') . '" readonly>';
        print '          </div>';
    
        print '          <div class="col-md-6">';
        print '            <label class="form-label">Forma de Pagamento</label>';
        print '            <select name="forma_pagamento" class="form-select" required>';
        print '              <option value="">Selecione</option>';
        print '              <option value="Dinheiro">Dinheiro</option>';
        print '              <option value="Pix">Pix</option>';
        print '              <option value="Débito">Débito</option>';
        print '              <option value="Crédito">Crédito</option>';
        print '            </select>';
        print '          </div>';
    
        print '          <div class="col-md-6">';
        print '            <label class="form-label">Satisfação (0 a 5)</label>';
        print '            <input type="number" name="satisfacao" class="form-control" min="0" max="5" value="5">';
        print '          </div>';
    
        print '        </div>';
        print '        <div class="modal-footer">';
        print '          <button type="submit" name="registrar_transacao" class="btn btn-purple">';
        print '            <i class="bi bi-check-circle me-1"></i> Confirmar Pagamento';
        print '          </button>';
        print '          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>';
        print '        </div>';
        print '      </form>';
        print '    </div>';
        print '  </div>';
        print '</div>';
    }

    
    public function registrar_transacao($id_cliente, $id_servico, $id_agendamento, $valor_final, $forma_pagamento, $satisfacao)
{
    $pontos_gerados = floor(floatval(str_replace(',', '.', $valor_final)) / 10);
    $data_conclusao = date('Y-m-d');

    // Classe correta com "s"
    $objTransacoes = new Transacoes();

    if ($objTransacoes->inserir_transacao(
        $id_cliente,
        $id_servico,
        $id_agendamento,
        $data_conclusao,
        $valor_final,
        $forma_pagamento,
        $satisfacao,
        $pontos_gerados
    )) {
        $menu = $this->gerarMenu();
        include 'view/agendamentos.php';
        $this->mostrarMensagem(" Transação registrada com sucesso!");
    } else {
        $menu = $this->gerarMenu();
        include 'view/agendamentos.php';
        $this->mostrarMensagem(" Erro ao registrar transação.");
    }
}





//=============================================== FUNCIONÁRIO ============================================================================================
    //Consultar Geral

    public function listarFuncionarios()
{
    require_once 'model/Funcionario.class.php';
    $objFuncionario = new Funcionario();

    // Obtém os resultados do model
    $resultados = $objFuncionario->listarTodosFuncionarios();

    
    $menu = $this->gerarMenu();

    // Carrega a view com os resultados
    include_once 'view/funcionarios.php';
}


    //Consultar funcionário      
    public function consultar_funcionario($nome)
    {
        $objFuncionario = new Funcionario();
        $resultados = $objFuncionario->consultarFuncionarioPorNome($nome);

        if ($resultados === false) {
            $this->mostrarMensagem("Erro na consulta!");
        } elseif (empty($resultados)) {
            $this->mostrarMensagem("Nenhum funcionário encontrado.");
        }

        include_once 'view/funcionarios.php';
    }

    //Inserir Funcionario

    public function inserir_funcionario($nome, $cpf, $telefone, $email, $dt_admissao, $salario, $cargo)
    {

        //instanciar a classe Funcionario
        $objFuncionario = new Funcionario();
        //invocar o método
        if ($objFuncionario->inserir_funcionario($nome, $cpf, $telefone, $email, $dt_admissao, $salario, $cargo) == true) {
            
            //inserir menu
            $menu = $this->gerarMenu();
            //incluir a view
            include 'view/funcionarios.php';
            //mostrar mensagem
            $this->mostrarMensagem("Funcionario inserido com sucesso!");
        } else {
          
            //inserir menu
            $menu = $this->gerarMenu();
            //incluir a view
            include 'view/funcionarios.php';
            $this->mostrarMensagem("Erro ao inserir funcionario!");
        }
    }

    //Modal inserir funcionário

    public function modal_inserir_funcionario()
    {
        $cpf = $_SESSION['cpf_temp_funcionario'] ?? '';
        unset($_SESSION['cpf_temp_funcionario']); // limpa após uso

        print '<div class="modal fade" id="modal_inserir_funcionario" tabindex="-1" aria-labelledby="modalLabelFuncionario" aria-hidden="true">';
        print '<div class="modal-dialog modal-lg">';
        print '<div class="modal-content">';
        print ' <div class="modal-header bg-purple-600 text-white">';
        print ' <h5 class="modal-title" id="modalLabelFuncionario">Inserir Funcionário</h5>';
        print ' <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>';
        print ' </div>';
        print ' <form method="post" action="index.php">';
        print ' <div class="modal-body row g-3 p-3">';

        print '  <div class="form-group col-md-6">';
        print '   <label>Nome Completo</label>';
        print '    <input type="text" class="form-control" name="nome" required>';
        print '  </div>';

        print '  <div class="form-group col-md-6">';
        print '    <label>CPF</label>';
        print '    <input type="text" class="form-control" name="cpf" value="' . $cpf . '" readonly>';
        print '  </div>';

        print '  <div class="form-group col-md-6">';
        print '   <label>Telefone</label>';
        print '   <input type="text" class="form-control" name="telefone" required>';
        print ' </div>';

        print ' <div class="form-group col-md-6">';
        print '    <label>E-mail</label>';
        print '    <input type="email" class="form-control" name="email">';
        print '  </div>';

        print '  <div class="form-group col-md-6">';
        print '    <label>Cargo</label>';
        print '   <select class="form-control" name="cargo" required>';
        print '     <option value="">Selecione</option>';
        print '     <option value="Cabeleireiro(a)">Cabeleireiro(a)</option>';
        print '      <option value="Manicure">Manicure</option>';
        print '      <option value="Esteticista">Esteticista</option>';
        print '      <option value="Recepcionista">Recepcionista</option>';
        print '    </select>';
        print '  </div>';

        print '  <div class="form-group col-md-6">';
        print '    <label>Data de Admissão</label>';
        print '    <input type="date" class="form-control" name="dt_admissao" required>';
        print '  </div>';

        print '  <div class="form-group col-md-6">';
        print '    <label>Salário</label>';
        print '    <input type="text" class="form-control" name="salario" placeholder="R$ 0,00">';
        print '  </div>';

        print ' </div>';
        print '  <div class="modal-footer">';
        print '     <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>';
        print '      <button type="submit" name="inserir_funcionario" class="btn btn-primary">Salvar</button>';
        print '    </div>';
        print '  </form>';
        print ' </div>';
        print '  </div>';
        print '</div>';
    }


    public function modal_verificar_cpf_funcionario()
    {
        print '<div class="modal fade" id="modalVerificarCpfFuncionario" tabindex="-1" aria-labelledby="modalVerificarCpfFuncionarioLabel" aria-hidden="true">';
        print '  <div class="modal-dialog modal-dialog-centered">';
        print '    <div class="modal-content rounded-xl shadow">';
        print '      <div class="modal-header bg-purple-600 text-white">';
        print '        <h5 class="modal-title" id="modalVerificarCpfFuncionarioLabel">Verificar CPF do Funcionário</h5>';
        print '        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>';
        print '      </div>';
        print '      <form method="post" action="index.php">';
        print '        <div class="modal-body p-4">';
        print '          <label for="cpf_verificar" class="form-label">Digite o CPF:</label>';
        print '          <input type="text" name="cpf" id="cpf_verificar" class="form-control" placeholder="000.000.000-00" required>';
        print '        </div>';
        print '        <div class="modal-footer">';
        print '          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>';
        print '          <button type="submit" name="verificar_cpf_funcionario" class="btn btn-purple">Verificar CPF</button>';
        print '        </div>';
        print '      </form>';
        print '    </div>';
        print '  </div>';
        print '</div>';
    }


    //Alterar funcionário

    public function alterar_funcionario($id_Funcionario, $nome, $telefone, $email, $cargo)
    {
        //Instanciar a classe Funcionario
        $objFuncionario = new Funcionario();
        //invocar o método
        if ($objFuncionario->alterar_funcionario($id_Funcionario, $nome, $telefone, $email, $cargo) == true) {
            
            //inserir menu
            $menu = $this->gerarMenu();
            //incluir a view
            include_once 'view/funcionarios.php';
            //mostrar mensagem
            $this->mostrarMensagem("Funcionário alterado com sucesso!");
        } else {
            
            //inserir menu
            $menu = $this->gerarMenu();
            //incluir a view
            include_once 'view/funcionarios.php';
            //mostrar mensagem
            $this->mostrarMensagem("Erro ao alterar funcionário!");
        }
    }

    //Modal alterar funcionário
    public function modal_alterar_funcionario($id_Funcionario, $nome, $telefone, $email = '', $cargo = '')
{
    $email = $email ?: '';
    $cargo = $cargo ?: '';

    print '<!-- Modal alterar Funcionário -->';
    print '<div class="modal fade" id="modal_alterar_funcionario' . $id_Funcionario . '" tabindex="-1" aria-labelledby="modalLabelAlterarFuncionario' . $id_Funcionario . '" aria-hidden="true">';
    print '  <div class="modal-dialog modal-lg">';
    print '    <div class="modal-content">';
    print '      <div class="modal-header bg-purple-700 text-white">';
    print '        <h5 class="modal-title" id="modalLabelAlterarFuncionario' . $id_Funcionario . '">Alterar Funcionário</h5>';
    print '        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>';
    print '      </div>';

    print '      <form method="post" action="index.php" onsubmit="return validarFormularioFuncionario' . $id_Funcionario . '()">';

    print '        <input type="hidden" name="id_funcionario" value="' . $id_Funcionario . '">';

    print '        <div class="modal-body row">';

    print '          <div class="form-group col-md-6 mb-3">';
    print '            <label for="nome_func' . $id_Funcionario . '">Nome Completo</label>';
    print '            <input type="text" class="form-control" name="nome" id="nome_func' . $id_Funcionario . '" value="' . $nome . '" required>';
    print '          </div>';

    print '          <div class="form-group col-md-6 mb-3">';
    print '            <label for="telefone_func' . $id_Funcionario . '">Telefone</label>';
    print '            <input type="text" class="form-control" name="telefone" id="telefone_func' . $id_Funcionario . '" value="' . $telefone . '" required>';
    print '          </div>';

    print '          <div class="form-group col-md-6 mb-3">';
    print '            <label for="email_func' . $id_Funcionario . '">E-mail</label>';
    print '            <input type="email" class="form-control" name="email" id="email_func' . $id_Funcionario . '" value="' . $email . '" required>';
    print '          </div>';

    print '          <div class="form-group col-md-6 mb-3">';
    print '            <label for="cargo_func' . $id_Funcionario . '">Cargo</label>';
    print '            <select class="form-control" name="cargo" id="cargo_func' . $id_Funcionario . '" required>';
    print '              <option value="">Selecione</option>';
    print '              <option value="Cabeleireiro" ' . ($cargo == 'Cabeleireiro' ? 'selected' : '') . '>Cabeleireiro</option>';
    print '              <option value="Manicure" ' . ($cargo == 'Manicure' ? 'selected' : '') . '>Manicure</option>';
    print '              <option value="Recepcionista" ' . ($cargo == 'Recepcionista' ? 'selected' : '') . '>Recepcionista</option>';
    print '              <option value="Outro" ' . ($cargo == 'Outro' ? 'selected' : '') . '>Outro</option>';
    print '            </select>';
    print '          </div>';

    print '        </div>'; // fecha modal-body

    print '        <div class="modal-footer">';
    print '          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>';
    print '          <button type="submit" name="alterar_funcionario" class="btn btn-purple">Salvar Alterações</button>';
    print '        </div>';

    print '      </form>';
    print '    </div>';
    print '  </div>';
    print '</div>';

    // Scripts
    print '<script>
        document.addEventListener("DOMContentLoaded", function() {
            const telInput = document.getElementById("telefone_func' . $id_Funcionario . '");
            telInput.addEventListener("input", function(e) {
                let value = e.target.value.replace(/\\D/g, "");
                if (value.length > 11) value = value.slice(0, 11);
                value = value.replace(/(\\d{2})(\\d)/, "($1) $2");
                value = value.replace(/(\\d{5})(\\d)/, "$1-$2");
                e.target.value = value;
            });
        });

        function validarFormularioFuncionario' . $id_Funcionario . '() {
            const nome = document.getElementById("nome_func' . $id_Funcionario . '").value.trim();
            const telefone = document.getElementById("telefone_func' . $id_Funcionario . '").value.trim();
            const email = document.getElementById("email_func' . $id_Funcionario . '").value.trim();
            const cargo = document.getElementById("cargo_func' . $id_Funcionario . '").value;

            if (!nome || !telefone || !email || !cargo) {
                alert("Preencha todos os campos obrigatórios.");
                return false;
            }
            return true;
        }
    </script>';
}


    //Excluir funcionário
    public function excluir_funcionario($id_Funcionario)
    {
        //instanciar a classe funcionario
        $objFuncionario = new Funcionario();
        //invocar o método
        if ($objFuncionario->excluir_Funcionario($id_Funcionario) == true) {
            
            //inserir menu
            $menu = $this->gerarMenu();
            //incluir a view
            include_once 'view/funcionarios.php';
            //mostrar mensagem
            $this->mostrarMensagem("Funcionario excluído com sucesso!");
        } else {
           
            //inserir menu
            $menu = $this->gerarMenu();
            //incluir a view
            include_once 'view/funcionarios.php';
            //mostrar mensagem
            $this->mostrarMensagem("Erro ao excluir funcionario, verifique se possui agendamento em aberto!");
        }
    }

    //Modal excluir funcionário
    public function modal_excluir_funcionario($id_Funcionario, $nome)
    {
        print '<!-- Modal Excluir Funcionário -->';
        print ' <div class="modal fade" id="modal_excluir_funcionario' . $id_Funcionario . '" tabindex="-1" aria-labelledby="modalLabelExcluirFuncionario" aria-hidden="true">';
        print '     <form method="post" action="index.php">';
        print '  <div class="modal-dialog">';
        print '    <div class="modal-content">';
        print '   <div class="modal-header bg-purple-700 text-white">';
        print '        <h5 class="modal-title" id="modalLabelExcluirFuncionario">Excluir Funcionário</h5>';
        print '        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>';
        print '      </div>';
        print '        <input type="hidden" name="id_funcionario" id="id_funcionario" value="' . $id_Funcionario . '">';
        print '        <div class="modal-body">';
        print '          <p>Tem certeza que deseja excluir este funcionário: ' . $nome . '?</p>';
        print '        </div>';
        print '        <div class="modal-footer">';
        print '          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>';
        print '          <button type="submit" name="excluir_funcionario" class="btn btn-danger">Confirmar Exclusão</button>';
        print '        </div>';
        print '      </form>';
        print '    </div>';
        print '  </div>';
        print '</div>';
    }

    public function verificar_cpf_funcionario($cpf)
    {
        $objFuncionario = new Funcionario();

        $resultado = $objFuncionario->verificarCpf($cpf);

        if ($resultado === true) {
            $this->mostrarMensagem("CPF já cadastrado para um funcionário.");
        } else {
            $_SESSION['cpf_temp_funcionario'] = $cpf;
            $_SESSION['abrir_modal_formulario_funcionario'] = true;
            $this->mostrarView('funcionarios');
        }
    }


//=============================================== SERVIÇOS =============================================================================================== 

    //Consulta Geral
    public function listartodosServicos()
    {
        $objServico = new Servico();
        return $objServico->listarTodosServicos();
    }

    // consultar servicos
    public function consultar_servico($nome)
    {
        $objServico = new Servico();
        $resultados = $objServico->consultarServicoPorNome($nome);
        if ($resultados === false) {
            $this->mostrarMensagem("erro ao consulta!");
            # code...
        } elseif (empty($resultados)) {
            $this->mostrarMensagem("nenhum Servico Encontrando.");
            # code...
        }
        include_once 'view/servicos.php';
    }

    //Inserir Serviço
    public function inserir_servico($nome, $descricao, $preco, $carga_horaria)
    {
        //instanciar a classe Servico
        $objServico = new Servico();
        //invocar o método
        if ($objServico->inserir_servico($nome, $descricao, $preco, $carga_horaria) == true) {
            
            //inserir menu
            $menu = $this->gerarMenu();
            //incluir a view
            include 'view/servicos.php';
            //mostrar mensagem
            $this->mostrarMensagem("Serviço inserido com sucesso!");
        } else {
           
            //inserir menu
            $menu = $this->gerarMenu();
            //incluir a view
            include 'view/servicos.php';
            $this->mostrarMensagem("Erro ao inserir serviço!");
        }
    }

    //Modal inserir serviço

    public function modal_inserir_servico()
    {
        print '<div class="modal fade" id="modal_inserir_servico" tabindex="-1" aria-labelledby="modalLabelServico" aria-hidden="true">';
        print '<div class="modal-dialog modal-lg">';
        print '<div class="modal-content">';
        print ' <div class="modal-header">';
        print ' <h5 class="modal-title" id="modalLabelServico">Inserir Serviço</h5>';
        print ' <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>';
        print ' </div>';
        print ' <form method="post" action="index.php">';
        print ' <div class="modal-body row">';
        print '  <div class="form-group col-md-6">';
        print '   <label>Nome do serviço</label>';
        print '    <input type="text" class="form-control" name="nome" required>';
        print '  </div>';
        print '  <div class="form-group col-md-6">';
        print '    <label>Descrição</label>';
        print '    <input type="text" class="form-control" name="descricao" required>';
        print '  </div>';
        print '  <div class="form-group col-md-6">';
        print '   <label>Preço</label>';
        print '   <input type="text" class="form-control" name="preco" required>';
        print ' </div>';
        print ' <div class="form-group col-md-6">';
        print '    <label>Carga Horária</label>';
        print '    <input type="number" class="form-control" name="carga_horaria">';
        print '  </div>';

        print ' </div>';
        print '  <div class="modal-footer">';
        print '     <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>';
        print '      <button type="submit" name="inserir_servico" class="btn btn-primary">Salvar</button>';
        print '    </div>';
        print '  </form>';
        print ' </div>';
        print '  </div>';
        print '</div>';
    }
    //Alterar serviço

    public function alterar_servico($id_Servico, $nome, $descricao, $preco, $carga_horaria)
    {
        //Instanciar a classe Servico
        $objServico = new Servico();
        //invocar o método
        if ($objServico->alterar_servico($id_Servico, $nome, $descricao, $preco, $carga_horaria) == true) {
            
            //inserir menu
            $menu = $this->gerarMenu();
            //incluir a view
            include_once 'view/servicos.php';
            //mostrar mensagem
            $this->mostrarMensagem("Servico alterado com sucesso!");
        } else {
            
            //inserir menu
            $menu = $this->gerarMenu();
            //incluir a view
            include_once 'view/servicos.php';
            //mostrar mensagem
            $this->mostrarMensagem("Erro ao alterar servico!");
        }
    }

    //Modal alterar serviço
    public function modal_alterar_servico($id_Servico, $nome, $descricao, $preco = '', $carga_horaria = '')
{
    $preco = $preco ?: '';
    $carga_horaria = $carga_horaria ?: '';

    print '<!-- Modal alterar servico -->';
    print '<div class="modal fade" id="modal_alterar_servico' . $id_Servico . '" tabindex="-1" aria-labelledby="modalLabelAlterarServico' . $id_Servico . '" aria-hidden="true">';
    print '  <div class="modal-dialog modal-lg">';
    print '    <div class="modal-content">';

    // Cabeçalho
    print '      <div class="modal-header bg-purple-700 text-white">';
    print '        <h5 class="modal-title" id="modalLabelAlterarServico' . $id_Servico . '">Alterar Serviço</h5>';
    print '        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>';
    print '      </div>';

    // Formulário
    print '      <form method="post" action="index.php" onsubmit="return validarFormularioServico' . $id_Servico . '()">';

    print '        <input type="hidden" name="id_Servico" value="' . $id_Servico . '">';

    print '        <div class="modal-body row">';

    // Nome
    print '          <div class="form-group col-md-6 mb-3">';
    print '            <label for="nome_servico' . $id_Servico . '">Nome do Serviço</label>';
    print '            <input type="text" class="form-control" name="nome" id="nome_servico' . $id_Servico . '" value="' . $nome . '" required>';
    print '          </div>';

    // Descrição
    print '          <div class="form-group col-md-6 mb-3">';
    print '            <label for="descricao_servico' . $id_Servico . '">Descrição</label>';
    print '            <input type="text" class="form-control" name="descricao" id="descricao_servico' . $id_Servico . '" value="' . $descricao . '" required>';
    print '          </div>';

    // Preço
    print '          <div class="form-group col-md-6 mb-3">';
    print '            <label for="preco_servico' . $id_Servico . '">Preço (R$)</label>';
    print '            <input type="text" class="form-control" name="preco" id="preco_servico' . $id_Servico . '" value="' . $preco . '" required>';
    print '          </div>';

    // Duração (carga horária)
    print '          <div class="form-group col-md-6 mb-3">';
    print '            <label for="carga_horaria' . $id_Servico . '">Duração (minutos)</label>';
    print '            <input type="number" class="form-control" name="carga_horaria" id="carga_horaria' . $id_Servico . '" value="' . $carga_horaria . '" min="1" required>';
    print '          </div>';

    print '        </div>'; // modal-body

    // Rodapé
    print '        <div class="modal-footer">';
    print '          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>';
    print '          <button type="submit" name="alterar_servico" class="btn btn-purple">Salvar Alterações</button>';
    print '        </div>';

    print '      </form>';
    print '    </div>';
    print '  </div>';
    print '</div>';

    // Script JS
    print '<script>
        document.addEventListener("DOMContentLoaded", function() {
            const precoInput = document.getElementById("preco_servico' . $id_Servico . '");
            precoInput.addEventListener("input", function(e) {
                let value = e.target.value.replace(/[^\\d]/g, "");
                if (value.length < 3) value = value.padStart(3, "0");
                value = (parseInt(value) / 100).toFixed(2).replace(".", ",");
                e.target.value = value;
            });
        });

        function validarFormularioServico' . $id_Servico . '() {
            const nome = document.getElementById("nome_servico' . $id_Servico . '").value.trim();
            const descricao = document.getElementById("descricao_servico' . $id_Servico . '").value.trim();
            const preco = document.getElementById("preco_servico' . $id_Servico . '").value.trim();
            const carga_horaria = document.getElementById("carga_horaria' . $id_Servico . '").value.trim();

            if (!nome || !descricao || !preco || !carga_horaria || carga_horaria <= 0) {
                alert("Preencha todos os campos corretamente.");
                return false;
            }
            return true;
        }
    </script>';
}



    //Excluir servico
    public function excluir_servico($id_Servico)
    {
        //instanciar a classe serviço
        $objServico = new Servico();
        //invocar o método
        if ($objServico->excluir_servico($id_Servico) == true) {
            //inserir menu
            $menu = $this->gerarMenu();
            //incluir a view
            include_once 'view/servicos.php';
            //mostrar mensagem
            $this->mostrarMensagem("Serviço excluído com sucesso!");
        } else {
            
            //inserir menu
            $menu = $this->gerarMenu();
            //incluir a view
            include_once 'view/servicos.php';
            //mostrar mensagem
            $this->mostrarMensagem("Erro ao excluir servico, verifique se possui agendamento em aberto!");
        }
    }

    //Modal excluir serviço
    public function modal_excluir_servico($id_Servico, $nome)
    {
        print '<!-- Modal Excluir Serviço -->';
        print '<div class="modal fade" id="modal_excluir_servico' . $id_Servico . '" tabindex="-1" aria-labelledby="modalLabelExcluirServico" aria-hidden="true">';
        print '  <div class="modal-dialog">';
        print '    <div class="modal-content">';
        print '      <form method="post" action="index.php">'; // FORM dentro do modal-content
        print '   <div class="modal-header bg-purple-700 text-white">';
        print '          <h5 class="modal-title" id="modalLabelExcluirServico">Excluir Serviço</h5>';
        print '          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>';
        print '        </div>';
        print '        <div class="modal-body">';
        print '          <p>Tem certeza que deseja excluir este serviço: <strong>' . $nome . '</strong>?</p>';
        print '          <input type="hidden" name="id_servico" value="' . $id_Servico . '">';
        print '        </div>';
        print '        <div class="modal-footer">';
        print '          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>';
        print '          <button type="submit" name="excluir_servico" class="btn btn-danger">Confirmar Exclusão</button>';
        print '        </div>';
        print '      </form>';
        print '    </div>';
        print '  </div>';
        print '</div>';

    }



//=============================================== FIDELIDADE (CUPOM) ==================================================================================== 
// ============================================== AGENDAMENTOS =========================================================================================== //

    // Consulta Geral
    public function listarTodosAgendamentos()
    {
        require_once 'model/Agendamentos.class.php';
        $objAgendamento = new Agendamentos();
        return $objAgendamento->listarTodosAgendamentos();
    }

    // consultar Agendamnetos
    public function consultar_agendamento($id_agendamento)
    {
        //instanciar a classe agendamento
        $objAgendamento = new Agendamentos();
        $resultados = $objAgendamento->consultarAgendamentoPorNome($id_agendamento);

        if ($resultados === false) {
            $this->mostrarMensagem("Erro na consulta!");
        } elseif (empty($resultados)) {
            $this->mostrarMensagem("Nenhum Agendamento encontrado.");
        }

        include_once 'view/agendamentos.php';
    }


    //Inserir Agendamento
    public function inserir_agendamentos($id_cliente, $id_funcionario, $id_servico, $data_hora_agendamento)
    {
        // Instanciar a classe Agendamentos
        $objAgendamento = new Agendamentos();

        // Invocar o método de inserção do Model
        if ($objAgendamento->inserir_agendamentos($id_cliente, $id_funcionario, $id_servico, $data_hora_agendamento)) {
            // Iniciar sessão
            if (session_status() !== PHP_SESSION_ACTIVE) {
                session_start();
            }

            // Inserir o menu
            $menu = $this->gerarMenu();

            // Incluir a view
            include 'view/agendamentos.php';

            // Mostrar mensagem de sucesso
            $this->mostrarMensagem("Agendamento inserido com sucesso!");
        } else {
            // Iniciar sessão
            if (session_status() !== PHP_SESSION_ACTIVE) {
                
            }

            // Inserir o menu
            $menu = $this->gerarMenu();

            // Incluir a view
            include 'view/agendamentos.php';

            // Mostrar mensagem de erro
            $this->mostrarMensagem("Erro ao inserir agendamento!");
        }
    }

    

    // Modal para inserir Agendamento

    public function modal_inserir_agendamento($clientes, $funcionarios, $servicos)
    {
        ?>
        <div class="modal fade" id="modal_inserir_agendamento" tabindex="-1" aria-labelledby="modalLabelInserirAgendamento" aria-hidden="true">
            <form method="post" action="index.php">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content rounded-xl shadow-lg">
                        <div class="modal-header bg-violet-800 text-white">
                            <h5 class="modal-title" id="modalLabelInserirAgendamento"><i class="bi bi-calendar-plus"></i> Novo Agendamento</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>
                        </div>

                        <div class="modal-body">
                            <div class="row g-3">
                                <!-- Cliente -->
                                <div class="col-md-6">
                                    <label for="id_cliente" class="form-label">Cliente</label>
                                    <select class="form-select" id="id_cliente" name="id_cliente" required>
                                        <option value="">Selecione o cliente</option>
                                        <?php foreach ($clientes as $cliente): ?>
                                            <option value="<?= $cliente->id_Cliente ?>"><?= $cliente->nome ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- Funcionário -->
                                <div class="col-md-6">
                                    <label for="id_funcionario" class="form-label">Funcionário</label>
                                    <select class="form-select" id="id_funcionario" name="id_funcionario" required>
                                        <option value="">Selecione o profissional</option>
                                        <?php foreach ($funcionarios as $funcionario): ?>
                                            <option value="<?= $funcionario->id_Funcionario ?>"><?= $funcionario->nome ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- Serviço -->
                                <div class="col-md-6">
                                    <label for="id_servico" class="form-label">Serviço</label>
                                    <select class="form-select" id="id_servico" name="id_servico" required>
                                        <option value="">Selecione o serviço</option>
                                        <?php foreach ($servicos as $servico): ?>
                                            <option value="<?= $servico->id_Servico ?>">
                                                <?= $servico->nome ?> - R$ <?= number_format($servico->preco, 2, ',', '.') ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <!-- Data -->
                                <div class="col-md-6">
                                    <label for="data_agendamento" class="form-label">Data</label>
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                                        <input type="text" class="form-control" id="data_agendamento" name="data_agendamento" placeholder="Selecione a data" required>
                                    </div>
                                </div>

                                <!-- Hora -->
                                <!-- Novo campo visual de horários -->
                                <div class="col-md-12">
                                    <label for="hora_agendamento" class="form-label">Horários disponíveis</label>
                                    <div id="horarios_disponiveis" class="d-flex flex-wrap gap-2"></div>
                                    <input type="hidden" name="hora_agendamento" id="hora_agendamento" required>
                                    <small class="text-muted" id="msg_horarios">Selecione uma data, funcionário e serviço.</small>
                                </div>

                            </div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" name="inserir_agendamento" class="btn text-white" style="background-color: #6b21a8;">
                                <i class="bi bi-check-circle me-1"></i> Confirmar Agendamento
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Flatpickr CSS/JS -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

        <script>
            flatpickr("#data_agendamento", {
                dateFormat: "Y-m-d",
                minDate: "today",
                locale: "pt",
                disable: [function(date) {
                    return date.getDay() === 0;
                }]
            });

            flatpickr("#hora_agendamento", {
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i",
                time_24hr: true,
                minTime: "08:00",
                maxTime: "16:00",
                enable: []
            });

            function carregarHorariosDisponiveis() {
                const data = document.querySelector("#data_agendamento").value;
                const funcionario = document.querySelector("#id_funcionario").value;
                const servico = document.querySelector("#id_servico").value;

                if (!data || !funcionario || !servico) return;

                document.querySelector("#msg_horarios").textContent = "Carregando horários disponíveis...";

                fetch("controller/horarios_disponiveis.php", {
                    method: "POST",
                    headers: {"Content-Type": "application/x-www-form-urlencoded"},
                    body: `id_funcionario=${funcionario}&id_servico=${servico}&data=${data}`
                })
                .then(res => res.json())
                .then(horarios => {
                    const flatpickrHora = document.querySelector("#hora_agendamento")._flatpickr;
                    flatpickrHora.set("enable", horarios);

                    if (horarios.length > 0) {
                        document.querySelector("#msg_horarios").textContent = "Selecione o horário desejado.";
                    } else {
                        document.querySelector("#msg_horarios").textContent = "❌ Nenhum horário disponível neste dia.";
                    }
                });
            }

            document.addEventListener("DOMContentLoaded", () => {
                document.querySelector("#data_agendamento").addEventListener("change", carregarHorariosDisponiveis);
                document.querySelector("#id_funcionario").addEventListener("change", carregarHorariosDisponiveis);
                document.querySelector("#id_servico").addEventListener("change", carregarHorariosDisponiveis);
            });
        </script>
        <script>
        // Esta função carrega os horários disponíveis via AJAX
            function carregarHorariosDisponiveis() {
                const data = document.querySelector("#data_agendamento").value;
                const funcionario = document.querySelector("#id_funcionario").value;
                const servico = document.querySelector("#id_servico").value;
                const container = document.querySelector("#horarios_disponiveis");
                const inputHidden = document.querySelector("#hora_agendamento");

                container.innerHTML = "";
                inputHidden.value = "";
                document.querySelector("#msg_horarios").textContent = "Carregando horários...";

                if (!data || !funcionario || !servico) return;

                fetch("controller/horarios_disponiveis.php", {
                    method: "POST",
                    headers: { "Content-Type": "application/x-www-form-urlencoded" },
                    body: `id_funcionario=${funcionario}&id_servico=${servico}&data=${data}`
                })
                .then(res => res.json())
                .then(horarios => {
                    if (horarios.length === 0) {
                        document.querySelector("#msg_horarios").textContent = "❌ Nenhum horário disponível.";
                        return;
                    }

                    horarios.forEach(hora => {
                        const btn = document.createElement("button");
                        btn.type = "button";
                        btn.className = "btn btn-outline-primary btn-sm";
                        btn.textContent = hora;

                        btn.addEventListener("click", () => {
                            document.querySelectorAll("#horarios_disponiveis button").forEach(b => b.classList.remove("active"));
                            btn.classList.add("active");
                            inputHidden.value = hora;
                        });

                        container.appendChild(btn);
                    });

                    document.querySelector("#msg_horarios").textContent = "Clique para selecionar um horário.";
                });
            }

            // Chama a função quando o usuário seleciona data, funcionário ou serviço
            document.addEventListener("DOMContentLoaded", () => {
                document.querySelector("#data_agendamento").addEventListener("change", carregarHorariosDisponiveis);
                document.querySelector("#id_funcionario").addEventListener("change", carregarHorariosDisponiveis);
                document.querySelector("#id_servico").addEventListener("change", carregarHorariosDisponiveis);
            });
        </script>
        <script>
            document.addEventListener("DOMContentLoaded", () => {
                const form = document.querySelector("#modal_inserir_agendamento form");

                form.addEventListener("submit", (e) => {
                    const horaSelecionada = document.querySelector("#hora_agendamento").value;

                    if (!horaSelecionada) {
                        e.preventDefault();
                        alert("⚠️ Por favor, selecione um horário disponível.");
                        return false;
                    }
                });
            });
        </script>


        <?php
    }

    //Alterar agendamento
    public function alterar_agendamentos($id_agendamento, $id_cliente, $id_funcionario, $id_servico, $data_hora_agendamento)
    {

        // Instanciar a classe Agendamentos
        $objAgendamento = new Agendamentos();
        //invocar o método
        // Invocar o método de alterar no model
        if ($objAgendamento->alterar_Agendamentos($id_agendamento, $id_cliente, $id_funcionario, $id_servico, $data_hora_agendamento)) {
            //iniciar sessao
            
            //inserir menu
            $menu = $this->gerarMenu();
            // Incluir a view
            include_once 'view/agendamentos.php';
            // Mostrar mensagem de sucesso
            $this->mostrarMensagem("Agendamento alterado com sucesso!");
        } else {
            //iniciar sessao
           
            //inserir menu
            $menu = $this->gerarMenu();
            // Incluir a view
            include_once 'view/agendamentos.php';
            // Mostrar mensagem de erro
            $this->mostrarMensagem("Erro ao alterar agendamento!");
        }
    }
    // Modal para alterar agendamento
   
   
 
    
    public function modal_alterar_agendamento($agendamento, $clientes, $servicos, $funcionarios)
    {
        print '<div class="modal fade" id="modal_alterar_agendamento' . $agendamento->id_agendamento . '" tabindex="-1" aria-labelledby="modalLabelAlterarAgendamento" aria-hidden="true">';
        print ' <div class="modal-dialog modal-lg">';
        print '  <div class="modal-content">';
    
        print '   <div class="modal-header bg-purple-700 text-white">';
        print '    <h5 class="modal-title" id="modalLabelAlterarAgendamento">Alterar Agendamento</h5>';
        print '    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>';
        print '   </div>';
    
        print '   <form method="post" action="index.php">';
        print '    <input type="hidden" name="id_agendamento" value="' . $agendamento->id_agendamento . '">';
        print '    <input type="hidden" name="id_cliente" value="' . (isset($agendamento->id_cliente) ? $agendamento->id_cliente : '') . '">';
    
        // ✅ Adicionado campo oculto com data e hora combinadas
        $valorDataHora = date('Y-m-d H:i:s', strtotime($agendamento->data_hora_agendamento));
        print '    <input type="hidden" name="data_hora_agendamento" value="' . $valorDataHora . '">';
    
        print '    <div class="modal-body row">';
    
        print '     <div class="form-group col-md-6">';
        print '      <label for="id_cliente_visivel">Cliente</label>';
        print '      <select class="form-control" id="id_cliente_visivel" disabled>';
        foreach ($clientes as $cliente) {
            $selected = ($cliente->id_Cliente == $agendamento->id_cliente) ? 'selected' : '';
            print '<option value="' . $cliente->id_Cliente . '" ' . $selected . '>' . htmlspecialchars($cliente->nome) . '</option>';
        }
        print '      </select>';
        print '     </div>';
    
        print '     <div class="form-group col-md-6">';
        print '      <label for="id_funcionario">Funcionário</label>';
        print '      <select class="form-control" name="id_funcionario" id="id_funcionario" required>';
        foreach ($funcionarios as $funcionario) {
            $selected = ($funcionario->id_Funcionario == $agendamento->id_funcionario) ? 'selected' : '';
            print '<option value="' . $funcionario->id_Funcionario . '" ' . $selected . '>' . htmlspecialchars($funcionario->nome) . '</option>';
        }
        print '      </select>';
        print '     </div>';
    
        print '     <div class="form-group col-md-6">';
        print '      <label for="id_servico">Serviço</label>';
        print '      <select class="form-control" name="id_servico" id="id_servico" required>';
        foreach ($servicos as $servico) {
            $selected = ($servico->id_Servico == $agendamento->id_servico) ? 'selected' : '';
            print '<option value="' . $servico->id_Servico . '" ' . $selected . '>' . htmlspecialchars($servico->nome) . '</option>';
        }
        print '      </select>';
        print '     </div>';
    
        print '     <div class="form-group col-md-3">';
        print '      <label>Data</label>';
        print '      <input type="date" class="form-control" value="' . date('Y-m-d', strtotime($agendamento->data_hora_agendamento)) . '" disabled readonly>';
        print '     </div>';
    
        print '     <div class="form-group col-md-3">';
        print '      <label>Horário</label>';
        print '      <input type="time" class="form-control" value="' . date('H:i', strtotime($agendamento->data_hora_agendamento)) . '" disabled readonly>';
        print '     </div>';
    
        print '    </div>'; // fecha modal-body
    
        print '    <div class="modal-footer">';
        print '     <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>';
        print '     <button type="submit" name="alterar_agendamento" class="btn btn-purple">Salvar Alterações</button>';
        print '    </div>';
    
        print '   </form>';
        print '  </div>';
        print ' </div>';
        print '</div>';
    }
    





    //Excluir agendamento
    public function excluir_agendamentos($id_agendamento)
    {
        $objAgendamento = new Agendamentos();

        if ($objAgendamento->excluir_agendamentos($id_agendamento)) {
          
            $menu = $this->gerarMenu();
            include_once 'view/agendamentos.php';
            $this->mostrarMensagem("Agendamento excluído com sucesso!");
        } else {
            
            $menu = $this->gerarMenu();
            include_once 'view/agendamentos.php';
            $this->mostrarMensagem("Erro ao excluir agendamento!");
        }
    }


    // Modal excluir Agendamento
    public function modal_excluir_agendamento($id_agendamento)
    {
        print '<div class="modal fade" id="modal_excluir_agendamento' . $id_agendamento . '" tabindex="-1"
            aria-labelledby="modalLabelExcluirAgendamento" aria-hidden="true">';
        print ' <div class="modal-dialog">';
        print ' <div class="modal-content">';
        print ' <div class="modal-header bg-purple-700 text-white">';
        print ' <h5 class="modal-title" id="modalLabelExcluirAgendamento">Cancelar Agendamento</h5>';
        print ' <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>';
        print ' </div>';
        print ' <form method="post" action="index.php">';
        print ' <input type="hidden" name="id_agendamento" id="id_agendamento" value="' . $id_agendamento . '">';
        print ' <div class="modal-body">';
        print ' <p>Tem certeza que deseja cancelar este agendamento?</p>';
        print ' <div class="form-group mt-3">';
        print ' <label for="motivo_cancelamento">Motivo do cancelamento</label>';
        print ' <textarea class="form-control" name="motivo_cancelamento" rows="3"
                                    required></textarea>';
        print ' </div>';
        print ' </div>';
        print ' <div class="modal-footer">';
        print ' <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Voltar</button>';
        print ' <button type="submit" name="excluir_agendamento" class="btn btn-danger">Confirmar
                                Cancelamento</button>';
        print ' </div>';
        print ' </form>';
        print ' </div>';
        print ' </div>';
        print '</div>';
    }
//=============================================== TRANSAÇÕES =============================================================================================
    
//=============================================== OUTROS MODAIS REVER=====================================================================================
    public function modal_adicionar_servico($categorias = [])
    {
        print '
        <!-- Modal Adicionar Serviço -->';
        print '<div class="modal fade" id="modal_adicionar_servico" tabindex="-1" aria-labelledby="modalLabelAdicionarServico"
            aria-hidden="true">';
        print ' <div class="modal-dialog modal-lg">';
        print ' <div class="modal-content">';
        print ' <div class="modal-header">';
        print ' <h5 class="modal-title" id="modalLabelAdicionarServico">Adicionar Novo Serviço</h5>';
        print ' <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>';
        print ' </div>';
        print ' <form method="post" action="index.php">';
        print ' <div class="modal-body row">';

        print ' <div class="form-group col-md-6">';
        print ' <label for="nome">Nome do Serviço</label>';
        print ' <input type="text" class="form-control" name="nome" required>';
        print ' </div>';

        print ' <div class="form-group col-md-6">';
        print ' <label for="codigo">Código</label>';
        print ' <input type="text" class="form-control" name="codigo" required>';
        print ' </div>';

        print ' <div class="form-group col-md-6">';
        print ' <label for="id_categoria">Categoria</label>';
        print ' <select class="form-control" name="id_categoria" required>';
        print ' <option value="">Selecione uma categoria</option>';
        foreach ($categorias as $categoria) {
            print ' <option value="' . $categoria[" id"] . '">' . $categoria["nome"] . '</option>';
        }
        print '            </select>';
        print '          </div>';
        print '          <div class="form-group col-md-6">';
        print '            <label for="icone">Ícone</label>';
        print '            <select class="form-control" name="icone" required>';
        print '              <option value="">Selecione um ícone</option>';
        print '              <option value="cut">Tesoura (Corte)</option>';
        print '              <option value="spa">Spa (Tratamento)</option>';
        print '              <option value="hand-scissors">Mão com tesoura (Manicure)</option>';
        print '              <option value="eye">Olho (Design de sobrancelhas)</option>';
        print '              <option value="smile">Sorriso (Clareamento dental)</option>';
        print '            </select>';
        print '          </div>';
        print '          <div class="form-group col-md-4">';
        print '            <label for="duracao">Duração (minutos)</label>';
        print '            <input type="number" class="form-control" name="duracao" required>';
        print '          </div>';
        print '          <div class="form-group col-md-4">';
        print '            <label for="preco">Preço (R$)</label>';
        print '            <input type="text" class="form-control" name="preco" required>';
        print '          </div>';
        print '          <div class="form-group col-md-4">';
        print '            <label for="preco_promocional">Preço Promocional (R$)</label>';
        print '            <input type="text" class="form-control" name="preco_promocional">';
        print '          </div>';
        print '          <div class="form-group col-md-6">';
        print '            <label for="pontos_fidelidade">Pontos para Fidelidade</label>';
        print '            <input type="number" class="form-control" name="pontos_fidelidade" value="0">';
        print '          </div>';
        print '          <div class="form-group col-md-6">';
        print '            <label for="status">Status</label>';
        print '            <select class="form-control" name="status" required>';
        print '              <option value="ativo">Ativo</option>';
        print '              <option value="inativo">Inativo</option>';
        print '              <option value="promocional">Promocional</option>';
        print '            </select>';
        print '          </div>';
        print '          <div class="form-group col-12">';
        print '            <label for="descricao">Descrição</label>';
        print '            <textarea class="form-control" name="descricao" rows="3"></textarea>';
        print '          </div>';
        print '          <div class="form-group col-12">';
        print '            <label for="observacoes">Observações Internas</label>';
        print '            <textarea class="form-control" name="observacoes" rows="2"></textarea>';
        print '          </div>';
        print '        </div>';
        print '        <div class="modal-footer">';
        print '          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>';
        print '          <button type="submit" name="adicionar_servico" class="btn btn-primary">Salvar Serviço</button>';
        print '        </div>';
        print '      </form>';
        print '    </div>';
        print '  </div>';
        print '</div>';
    }
    public function modal_editar_servico()
    {
        print '<!-- Modal Editar Serviço -->';
        print '<div class="modal fade" id="modal_editar_servico" tabindex="-1" aria-labelledby="modalLabelEditarServico" aria-hidden="true">';
        print '  <div class="modal-dialog modal-lg">';
        print '    <div class="modal-content">';
        print '      <div class="modal-header">';
        print '        <h5 class="modal-title" id="modalLabelEditarServico">Editar Serviço</h5>';
        print '        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>';
        print '      </div>';
        print '      <form method="post" action="index.php">';
        print '        <input type="hidden" name="id_servico" id="edit_id_servico">';
        print '        <div class="modal-body row">';
        print '          <div class="form-group col-md-6">';
        print '            <label for="edit_nome">Nome do Serviço</label>';
        print '            <input type="text" class="form-control" name="nome" id="edit_nome" required>';
        print '          </div>';
        print '          <div class="form-group col-md-6">';
        print '            <label for="edit_codigo">Código</label>';
        print '            <input type="text" class="form-control" name="codigo" id="edit_codigo" required>';
        print '          </div>'; // Outros campos similares ao modal de adição, mas com
        print '          <div class="form-group col-12">';
        print '            <label for="edit_descricao">Descrição</label>';
        print '            <textarea class="form-control" name="descricao" id="edit_descricao" rows="3"></textarea>';
        print '          </div>';
        print '        </div>';
        print '        <div class="modal-footer">';
        print '          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>';
        print '          <button type="submit" name="atualizar_servico" class="btn btn-primary">Salvar Alterações</button>';
        print '        </div>';
        print '      </form>';
        print '    </div>';
        print '  </div>';
        print '</div>';
    }
    public function modal_categorias()
    {
        print '<!-- Modal Categorias -->';
        print '<div class="modal fade" id="modal_categorias" tabindex="-1" aria-labelledby="modalLabelCategorias" aria-hidden="true">';
        print '  <div class="modal-dialog modal-lg">';
        print '    <div class="modal-content">';
        print '      <div class="modal-header">';
        print '        <h5 class="modal-title" id="modalLabelCategorias">Gerenciar Categorias</h5>';
        print '        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>';
        print '      </div>';
        print '      <div class="modal-body">';
        print '        <div class="mb-4">';
        print '          <button type="button" class="btn btn-sm btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#modal_nova_categoria">';
        print '            <i class="fas fa-plus mr-1"></i> Nova Categoria';
        print '          </button>';
        print '          <div class="overflow-x-auto">';
        print '            <table class="min-w-full divide-y divide-gray-200">';
        print '              <thead class="bg-gray-50">';
        print '                <tr>';
        print '                  <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nome</th>';
        print '                  <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Serviços</th>';
        print '                  <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>';
        print '                  <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>';
        print '                </tr>';
        print '              </thead>';
        print '              <tbody class="bg-white divide-y divide-gray-200">';
        print '                <?php foreach($categorias as $categoria): ?>';
        print '                <tr>';
        print '                  <td class="px-6 py-4 whitespace-nowrap">';
        print '                    <div class="flex items-center">';
        print '                      <div class="flex-shrink-0 h-10 w-10 rounded-full bg-purple-100 flex items-center justify-center mr-3">';
        print '                        <i class="fas fa-<?= $categoria["icone"] ?> text-purple-600"></i>';
        print '                      </div>';
        print '                      <div class="text-sm font-medium text-gray-900"><?= $categoria["nome"] ?></div>';
        print '                    </div>';
        print '                  </td>';
        print '                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500"><?= $categoria["total_servicos"] ?></td>';
        print '                  <td class="px-6 py-4 whitespace-nowrap">';
        print '                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full <?= $categoria["status"] === "ativo" ? "bg-green-100 text-green-800" : "bg-red-100 text-red-800" ?>">';
        print '                      <?= ucfirst($categoria["status"]) ?>';
        print '                    </span>';
        print '                  </td>';
        print '                  <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">';
        print '                    <button class="btn btn-sm btn-outline-primary mr-2" onclick="editarCategoria(<?= $categoria["id"] ?>)">';
        print '                      <i class="fas fa-edit"></i>';
        print '                    </button>';
        print '                    <button class="btn btn-sm btn-outline-danger" onclick="confirmarExclusaoCategoria(<?= $categoria["id"] ?>, \'
                                        <?= addslashes($categoria["nome"]) ?>\')">';
        print ' <i class="fas fa-trash-alt"></i>';
        print ' </button>';
        print ' </td>';
        print ' </tr>';
        print ' <?php endforeach; ?>';
        print ' </tbody>';
        print ' </table>';
        print ' </div>';
        print ' </div>';

        print ' </div>';
        print ' <div class="modal-footer">';
        print ' <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>';
        print ' </div>';
        print ' </div>';
        print ' </div>';
        print '</div>';

        // Modal para nova categoria (aninhado)
        print '
        <!-- Modal Nova Categoria -->';
        print '<div class="modal fade" id="modal_nova_categoria" tabindex="-1" aria-hidden="true">';
        print ' <div class="modal-dialog">';
        print ' <div class="modal-content">';
        print ' <div class="modal-header">';
        print ' <h5 class="modal-title">Nova Categoria</h5>';
        print ' <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>';
        print ' </div>';
        print ' <form method="post" action="index.php">';
        print ' <div class="modal-body">';

        print ' <div class="form-group mb-3">';
        print ' <label for="nome_categoria">Nome da Categoria</label>';
        print ' <input type="text" class="form-control" name="nome" required>';
        print ' </div>';

        print ' <div class="form-group mb-3">';
        print ' <label for="icone_categoria">Ícone</label>';
        print ' <select class="form-control" name="icone" required>';
        print ' <option value="cut">Tesoura</option>';
        print ' <option value="spa">Spa</option>';
        print ' <option value="hand-scissors">Mão com tesoura</option>';
        print ' <option value="eye">Olho</option>';
        print ' </select>';
        print ' </div>';

        print ' <div class="form-group">';
        print ' <label for="status_categoria">Status</label>';
        print ' <select class="form-control" name="status" required>';
        print ' <option value="ativo">Ativo</option>';
        print ' <option value="inativo">Inativo</option>';
        print ' </select>';
        print ' </div>';

        print ' </div>';
        print ' <div class="modal-footer">';
        print ' <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>';
        print ' <button type="submit" name="adicionar_categoria" class="btn btn-primary">Salvar</button>';
        print ' </div>';
        print ' </form>';
        print ' </div>';
        print ' </div>';
        print '</div>';
    }

//=============================================== PROMOÇÕES===============================================================================================        
    // CONSULTAR PROMOCOES
    public function consultar_promocoes($nome)
    {
        $objPromocoes = new Promocoes();
        $resultados = $objPromocoes->consultarPromocoesPorNome($nome);
        if ($resultados === false) {
            $this->mostrarMensagem("erro ao consulta!");
            # code...
        } elseif (empty($resultados)) {
            $this->mostrarMensagem("nenhum Servico Encontrando.");
            # code...
        }
        include_once 'view/promocoes.php';
    }

    public function inserir_promocao($nome, $descricao, $desconto_percentual, $data_inicio, $data_fim)
    {
        //instanciar a classe Servico
        $objPromocoes = new Promocoes();
        //invocar o método
        if ($objPromocoes->inserir_promocao($nome, $descricao, $desconto_percentual, $data_inicio , $data_fim) == true) {
            //iniciar sessao session_start();
            //inserir menu
            $menu = $this->gerarMenu();
            //incluir a view
            include 'view/promocoes.php';
            //mostrar mensagem
            $this->mostrarMensagem("Promoção  inserido com sucesso!");
        } else {
            //iniciar sessao 
            session_start();
            //inserir menu
            $menu = $this->gerarMenu();
            //incluir a view
            include 'view/promocoes.php';
            $this->mostrarMensagem("Erro ao inserir Promoção!");
        }
    }

    public function modal_inserir_promocao()
    {
        $hoje = date('Y-m-d'); // Pega a data atual

        print '<div class="modal fade" id="modal_inserir_promocoes" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">';
        print '  <div class="modal-dialog modal-lg">';
        print '    <div class="modal-content">';
        print '      <div class="modal-header">';
        print '        <h5 class="modal-title">Cadastrar Promoção</h5>';
        print '        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>';
        print '      </div>';
        print '      <form method="post" action="index.php" onsubmit="return validarDatasPromocao()">';
        print '        <div class="modal-body row">';

        print '          <div class="col-md-6">';
        print '            <label for="nome" class="form-label">Nome</label>';
        print '            <input type="text" class="form-control" name="nome" required>';
        print '          </div>';

        print '          <div class="col-md-6">';
        print '            <label for="descricao" class="form-label">Descrição</label>';
        print '            <input type="text" class="form-control" name="descricao">';
        print '          </div>';

        print '          <div class="col-md-4 mt-3">';
        print '            <label for="desconto_percentual" class="form-label">Desconto (%)</label>';
        print '            <input type="number" step="0.01" class="form-control" name="desconto_percentual">';
        print '          </div>';

        print '          <div class="col-md-4 mt-3">';
        print '            <label for="data_inicio" class="form-label">Data Início</label>';
        print '            <input type="date" class="form-control" name="data_inicio" id="data_inicio" required min="' . $hoje . '">';
        print '          </div>';

        print '          <div class="col-md-4 mt-3">';
        print '            <label for="data_fim" class="form-label">Data Final</label>';
        print '            <input type="date" class="form-control" name="data_fim" id="data_fim" required min="' . $hoje . '">';
        print '          </div>';

        print '          <div class="col-12 mt-2">';
        print '            <span id="mensagemErroData" class="text-danger" style="display: none;">A data final deve ser igual ou posterior à data de início.</span>';
        print '          </div>';

        print '        </div>';
        print '        <div class="modal-footer">';
        print '          <button type="submit" name="inserir_promocao" class="btn btn-primary">Cadastrar</button>';
        print '          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>';
        print '        </div>';
        print '      </form>';
        print '    </div>';
        print '  </div>';
        print '</div>';

        // Script de validação de datas
        print '<script>
            function validarDatasPromocao() {
                const inicio = document.getElementById("data_inicio").value;
                const fim = document.getElementById("data_fim").value;
                const mensagemErro = document.getElementById("mensagemErroData");

                if (inicio && fim && fim < inicio) {
                    mensagemErro.style.display = "block";
                    return false;
                }

                mensagemErro.style.display = "none";
                return true;
            }
        </script>';
    }



    public function alterar_promocao($id, $nome, $descricao, $desconto_percentual, $data_inicio, $data_fim)
    {
        //Instanciar a classe Servico
        $objPromocoes = new Promocoes();
        //invocar o método
        if ($objPromocoes->alterar_promocao($id, $nome, $descricao, $desconto_percentual, $data_inicio, $data_fim) == true) {
            //iniciar sessaosession_start();
            //inserir menu
            $menu = $this->gerarMenu();
            //incluir a view
            include_once 'view/promocoes.php';
            //mostrar mensagem
            $this->mostrarMensagem("Promoção alterado com sucesso!");
        } else {
            //iniciar sessaosession_start();
            //inserir menu
            $menu = $this->gerarMenu();
            //incluir a view
            include_once 'view/promocoes.php';
            //mostrar mensagem
            $this->mostrarMensagem("Erro ao alterar Promoção!");
        }
    }


    public function modal_alterar_promocao($id, $nome, $descricao, $desconto_percentual = '', $data_inicio = '', $data_fim = '')
    {
        $desconto_percentual = $desconto_percentual ?: '';
        $data_inicio = $data_inicio ?: '';
        $data_fim = $data_fim ?: '';
    
        print '<!-- Modal alterar Promoção -->';
        print '<div class="modal fade" id="modal_alterar_promocao' . $id . '" tabindex="-1" aria-labelledby="modalLabelAlterarPromocao' . $id . '" aria-hidden="true">';
        print '  <div class="modal-dialog modal-lg">';
        print '    <div class="modal-content">';
        print '      <div class="modal-header bg-purple-700 text-white">';
        print '        <h5 class="modal-title" id="modalLabelAlterarPromocao' . $id . '">Alterar Promoção</h5>';
        print '        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>';
        print '      </div>';
    
        print '      <form method="post" action="index.php" onsubmit="return validarFormularioPromocao' . $id . '()">';
    
        print '        <input type="hidden" name="id" value="' . $id . '">';
    
        print '        <div class="modal-body row">';
    
        // Nome
        print '          <div class="form-group col-md-6 mb-3">';
        print '            <label for="nome_promocao' . $id . '">Nome da Promoção</label>';
        print '            <input type="text" class="form-control" name="nome" id="nome_promocao' . $id . '" value="' . $nome . '" required>';
        print '          </div>';
    
        // Descrição
        print '          <div class="form-group col-md-6 mb-3">';
        print '            <label for="descricao_promocao' . $id . '">Descrição</label>';
        print '            <input type="text" class="form-control" name="descricao" id="descricao_promocao' . $id . '" value="' . $descricao . '" required>';
        print '          </div>';
    
        // Desconto
        print '          <div class="form-group col-md-4 mb-3">';
        print '            <label for="desconto_promocao' . $id . '">Desconto (%)</label>';
        print '            <input type="number" class="form-control" name="desconto_percentual" id="desconto_promocao' . $id . '" value="' . $desconto_percentual . '" min="1" max="100" required>';
        print '          </div>';
    
        // Data início
        print '          <div class="form-group col-md-4 mb-3">';
        print '            <label for="data_inicio_promocao' . $id . '">Data de Início</label>';
        print '            <input type="date" class="form-control" name="data_inicio" id="data_inicio_promocao' . $id . '" value="' . $data_inicio . '" required>';
        print '          </div>';
    
        // Data fim
        print '          <div class="form-group col-md-4 mb-3">';
        print '            <label for="data_fim_promocao' . $id . '">Data de Término</label>';
        print '            <input type="date" class="form-control" name="data_fim" id="data_fim_promocao' . $id . '" value="' . $data_fim . '" required>';
        print '          </div>';
    
        print '        </div>'; // modal-body
    
        print '        <div class="modal-footer">';
        print '          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>';
        print '          <button type="submit" name="alterar_promocao" class="btn btn-purple">Salvar Alterações</button>';
        print '        </div>';
    
        print '      </form>';
        print '    </div>';
        print '  </div>';
        print '</div>';
    
        // JS
        print '<script>
            function validarFormularioPromocao' . $id . '() {
                const nome = document.getElementById("nome_promocao' . $id . '").value.trim();
                const descricao = document.getElementById("descricao_promocao' . $id . '").value.trim();
                const desconto = parseFloat(document.getElementById("desconto_promocao' . $id . '").value);
                const dataInicio = document.getElementById("data_inicio_promocao' . $id . '").value;
                const dataFim = document.getElementById("data_fim_promocao' . $id . '").value;
    
                if (!nome || !descricao || isNaN(desconto) || !dataInicio || !dataFim) {
                    alert("Preencha todos os campos obrigatórios.");
                    return false;
                }
    
                if (desconto < 1 || desconto > 100) {
                    alert("O desconto deve estar entre 1% e 100%.");
                    return false;
                }
    
                if (dataFim < dataInicio) {
                    alert("A data final não pode ser anterior à data de início.");
                    return false;
                }
    
                return true;
            }
        </script>';
    }
    


    public function excluir_promocao($id)
    {
        //instanciar a classe serviço
        $objPromocoes = new Promocoes();
        //invocar o método
        if ($objPromocoes->excluir_promocao($id) == true) {
           
            //inserir menu
            $menu = $this->gerarMenu();
            //incluir a view
            include_once 'view/promocoes.php';
            //mostrar mensagem
            $this->mostrarMensagem("Promoção excluído com sucesso!");
        } else {
            //iniciar sessao
            
            //inserir menu
            $menu = $this->gerarMenu();
            //incluir a view
            include_once 'view/promocoes.php';
            //mostrar mensagem
            $this->mostrarMensagem("Erro ao excluir Promoção!");
        }
    }

    //Modal excluir serviço
    public function modal_excluir_promocao($id, $nome)
    {
        print '<!-- Modal Excluir Funcionário -->';
        print ' <div class="modal fade" id="modal_excluir_promocao' . $id . '" tabindex="-1" aria-labelledby="modalLabelExcluirPromocao' . $id . '" aria-hidden="true">';
        print '     <form method="post" action="index.php">';
        print '  <div class="modal-dialog">';
        print '    <div class="modal-content">';
        print '   <div class="modal-header bg-purple-700 text-white">';
        print '        <h5 class="modal-title" id="modalLabelExcluirPromocao">Excluir Promoção</h5>';
        print '        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fechar"></button>';
        print '      </div>';
        print '        <input type="hidden" name="id" id="id" value="' . $id . '">';
        print '        <div class="modal-body">';
        print '          <p>Tem certeza que deseja excluir esta Promoção : ' . $nome . '?</p>';
        print '        </div>';
        print '        <div class="modal-footer">';
        print '          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>';
        print '          <button type="submit" name="excluir_promocao" class="btn btn-danger">Confirmar Exclusão</button>';
        print '        </div>';
        print '      </form>';
        print '    </div>';
        print '  </div>';
        print '</div>';
    }

//=============================================== USUÁRIO ================================================================================================ 

    public function listarTodosUsuarios($filtros = [])
    {
        $objUsuario = new Usuario();
        $usuarios = $objUsuario->listarUsuarios($filtros);
        return $usuarios;
    }

    // Função auxiliar para upload de foto (deve ser implementada no Controller)
    private function uploadFoto($arquivo)
    {
        $diretorio = 'uploads/usuarios/';
        $extensao = pathinfo($arquivo['name'], PATHINFO_EXTENSION);
        $nomeUnico = uniqid() . '.' . $extensao;
        $caminhoCompleto = $diretorio . $nomeUnico;

        // Verificar se o diretório existe, se não, criar
        if (!is_dir($diretorio)) {
            mkdir($diretorio, 0755, true);
        }

        // Mover arquivo para o diretório de uploads
        if (move_uploaded_file($arquivo['tmp_name'], $caminhoCompleto)) {
            return $nomeUnico;
        }

        return null;
    }


    public function modal_primeiro_acesso()
    {
        $id = $_SESSION['id_usuario'];

        print '
        <div class="modal fade" id="modalPrimeiroAcesso" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content bg-white rounded-2xl shadow-2xl">
            <form method="POST" action="index.php" enctype="multipart/form-data">
                <div class="modal-header bg-purple-700 text-white rounded-t-2xl">
                <h5 class="modal-title text-lg font-semibold" id="modalLabel">Complete seu Cadastro</h5>
                </div>

                <div class="modal-body p-4">
                <input type="hidden" name="id_usuario" value="' . $id . '">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                    <label class="form-label">Data de Nascimento</label>
                    <input type="date" name="data_nascimento" class="form-control" required>
                    </div>

                    <div>
                    <label class="form-label">Gênero</label>
                    <select name="genero" class="form-control" required>
                        <option value="">Selecione</option>
                        <option value="Masculino">Masculino</option>
                        <option value="Feminino">Feminino</option>
                        <option value="Outro">Outro</option>
                    </select>
                    </div>

                    <div>
                    <label class="form-label">Telefone</label>
                    <input type="text" name="telefone" class="form-control" required>
                    </div>

                    <div>
                    <label class="form-label">Foto de Perfil</label>
                    <input type="file" name="foto_perfil" class="form-control">
                    </div>

                    <div>
                    <label class="form-label">Tema Preferido</label>
                    <select name="tema_preferido" class="form-control" required>
                        <option value="claro">Claro</option>
                        <option value="escuro">Escuro</option>
                    </select>
                    </div>

                    <div class="flex items-center space-x-4">
                    <div>
                        <input type="checkbox" name="notificacoes_email" class="form-check-input" checked>
                        <label class="form-check-label">Notificações por E-mail</label>
                    </div>
                    <div>
                        <input type="checkbox" name="lembretes_agendamento" class="form-check-input" checked>
                        <label class="form-check-label">Lembretes de Agendamento</label>
                    </div>
                    </div>
                </div>

                <hr class="my-4">
                <h6 class="text-purple-700 font-semibold">Endereço</h6>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-3">
                    <div>
                    <label>CEP</label>
                    <input type="text" name="cep" id="cep" class="form-control" required>
                    </div>
                    <div>
                    <label>Rua</label>
                    <input type="text" name="rua" id="rua" class="form-control" required>
                    </div>
                    <div>
                    <label>Número</label>
                    <input type="text" name="numero" class="form-control" required>
                    </div>
                    <div>
                    <label>Bairro</label>
                    <input type="text" name="bairro" id="bairro" class="form-control" required>
                    </div>
                    <div>
                    <label>Cidade</label>
                    <input type="text" name="cidade" id="cidade" class="form-control" required>
                    </div>
                    <div>
                    <label>Estado</label>
                    <input type="text" name="estado" id="uf" class="form-control" required>
                    </div>
                </div>
                </div>

                <div class="modal-footer justify-end p-3">
                <button type="submit" name="completar_cadastro" class="btn btn-purple">
                    <i class="bi bi-check-circle me-2"></i> Salvar e Concluir
                </button>
                </div>
            </form>
            </div>
        </div>
        </div>

        <script>
        document.getElementById("cep").addEventListener("blur", function () {
            const cep = this.value.replace(/\\D/g, "");
            if (cep.length !== 8) return;

            fetch(`https://viacep.com.br/ws/${cep}/json/`)
            .then(response => response.json())
            .then(data => {
                if (!data.erro) {
                document.getElementById("rua").value = data.logradouro;
                document.getElementById("bairro").value = data.bairro;
                document.getElementById("cidade").value = data.localidade;
                document.getElementById("uf").value = data.uf;
                }
            });
        });
        </script>
        ';
    }

     public function completar_cadastro($dados, $endereco)
{
    $usuario = new Usuario();

    // Salva endereço
    $idEndereco = $usuario->salvarEndereco($endereco);
    $dados['id_endereco'] = $idEndereco;

    // Upload da imagem
    if ($dados['foto_perfil'] && $dados['foto_perfil']['error'] == 0) {
        $nomeArquivo = 'perfil_' . time() . '.jpg';
        move_uploaded_file($dados['foto_perfil']['tmp_name'], 'assets/img/usuarios/' . $nomeArquivo);
        $dados['foto_perfil'] = $nomeArquivo;
    } else {
        $dados['foto_perfil'] = null;
    }

    // Atualiza dados do usuário
    $usuario->completarCadastro($dados);

    $_SESSION['cadastro_completo'] = 1;
    $this->mostrarMensagem("Cadastro atualizado com sucesso!");

    // Redireciona para evitar duplicação
    header('Location: index.php?pagina=dashboard');
    exit;
}

     
    
    
    public function exibirPerfil()
{
    // Verifica se o usuário está logado
    if (!isset($_SESSION['id_usuario'])) {
        echo "<script>alert('Você precisa estar logado para acessar o perfil.'); window.location.href='login.php';</script>";
        return;
    }

    // Instancia o model
    $usuario = new Usuario();

    // Busca os dados do usuário logado com endereço
    $dados = $usuario->buscarUsuarioComEndereco($_SESSION['id_usuario']);

    // Verifica se os dados foram encontrados
    if ($dados) {
        // Carrega a view e passa os dados
        include_once 'view/perfil.php';
    } else {
        $this->mostrarMensagem('Dados do perfil não encontrados.', 'erro');
    }
}



public function modalAlterarFoto($dados)
{
    print '<div class="modal fade" id="modalAlterarFoto" tabindex="-1" aria-hidden="true">';
    print '  <div class="modal-dialog">';
    print '    <div class="modal-content">';
    print '      <div class="modal-header">';
    print '        <h5 class="modal-title">Alterar Foto do Perfil</h5>';
    print '        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>';
    print '      </div>';
    print '      <div class="modal-body">';
    print '        <form id="formFotoPerfil" action="index.php" method="post" enctype="multipart/form-data">';
    print '          <div class="mb-4 text-center">';
    print '            <img id="previewFoto" src="https://ui-avatars.com/api/?name=' . urlencode($dados['nome']) . '&background=6b46c1&size=128" class="rounded-full w-32 h-32 border-4 border-white object-cover">';
    print '            <input type="file" id="fotoPerfil" name="fotoPerfil" class="hidden" accept="image/*">';
    print '            <button type="button" onclick="document.getElementById(\'fotoPerfil\').click()" class="btn btn-outline-purple mt-3">';
    print '              <i class="fas fa-upload me-2"></i> Selecionar Imagem';
    print '            </button>';
    print '            <p class="text-xs text-gray-500 mt-2">Formatos: JPG, PNG (máx. 2MB)</p>';
    print '          </div>';
    print '        </form>';
    print '      </div>';
    print '      <div class="modal-footer">';
    print '        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>';
    print '        <button type="submit" name="editar_foto" class="btn btn-purple">Salvar Alterações</button>';
    print '      </div>';
    print '    </div>';
    print '  </div>';
    print '</div>';
}


//========================================modal para editar perfil =================================================================================
public function editar_perfil($post)
{
    // Monta o array com os dados do usuário
    $dadosUsuario = [
        'id_usuario' => $post['id_usuario'],
        'id_endereco' => $post['id_endereco'],
        'nome' => $post['nome'],
        'email' => $post['email'],
        'telefone' => $post['telefone'],
        'data_nascimento' => $post['dataNascimento'],
        'genero' => $post['genero']
    ];

    // Monta o array com os dados do endereço
    $dadosEndereco = [
        'cep' => $post['cep'],
        'endereco' => $post['endereco'],
        'numero' => $post['numero'],
        'complemento' => $post['complemento'],
        'bairro' => $post['bairro'],
        'cidade' => $post['cidade'],
        'estado' => $post['uf']
    ];

    // Instancia o model de usuário
    $objUsuario = new Usuario();

    // Tenta editar o perfil
    $resultado = $objUsuario->editar_perfil($dadosUsuario, $dadosEndereco);

    // Recarrega a tela com o menu e a view
   
    $menu = $this->gerarMenu();
    include_once 'view/perfil.php';

    // Exibe a mensagem de sucesso ou erro
    if (!$resultado['erro']) {
        $this->mostrarMensagem("Perfil alterado com sucesso!");
    } else {
        $this->mostrarMensagem("Erro ao alterar Perfil: " . $resultado['mensagem']);
    }
}





public function modalEditarPerfil($dados)
{
    print '<div class="modal fade" id="modalEditarPerfil" tabindex="-1" aria-hidden="true">';
    print '  <div class="modal-dialog modal-lg">';
    print '    <div class="modal-content">';
    print '      <div class="modal-header">';
    print '        <h5 class="modal-title">Editar Perfil</h5>';
    print '        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>';
    print '      </div>';
    print '      <div class="modal-body">';
    print '        <form action="index.php" method="post">';
    print '          <input type="hidden" name="id_usuario" value="' . $dados['id_usuario'] . '">';
    print '          <input type="hidden" name="id_endereco" value="' . ($dados['id_endereco'] ?? '') . '">';

    // Linha 1: Nome e CPF
    print '          <div class="row mb-3">';
    print '            <div class="col-md-6">';
    print '              <label for="nome" class="form-label">Nome Completo*</label>';
    print '              <input type="text" class="form-control" id="nome" name="nome" value="' . htmlspecialchars($dados['nome']) . '" required>';
    print '            </div>';
    print '            <div class="col-md-6">';
    print '              <label for="cpf" class="form-label">CPF*</label>';
    print '              <input type="text" class="form-control" id="cpf" name="cpf" value="' . htmlspecialchars($dados['cpf']) . '" readonly>';
    print '            </div>';
    print '          </div>';

    // Linha 2: Data de nascimento e Gênero
    print '          <div class="row mb-3">';
    print '            <div class="col-md-6">';
    print '              <label for="dataNascimento" class="form-label">Data de Nascimento*</label>';
    print '              <input type="date" class="form-control" id="dataNascimento" name="dataNascimento" value="' . $dados['data_nascimento'] . '" required>';
    print '            </div>';
    print '            <div class="col-md-6">';
    print '              <label for="genero" class="form-label">Gênero*</label>';
    print '              <select class="form-select" id="genero" name="genero" required>';
                        $generos = ['masculino' => 'Masculino', 'feminino' => 'Feminino', 'outro' => 'Outro'];
                        foreach ($generos as $valor => $label) {
                            $selected = ($dados['genero'] === $valor) ? 'selected' : '';
                            print "<option value=\"$valor\" $selected>$label</option>";
                        }
    print '              </select>';
    print '            </div>';
    print '          </div>';

    // Linha 3: Email e Telefone
    print '          <div class="row mb-3">';
    print '            <div class="col-md-6">';
    print '              <label for="email" class="form-label">E-mail*</label>';
    print '              <input type="email" class="form-control" id="email" name="email" value="' . htmlspecialchars($dados['email']) . '" required>';
    print '            </div>';
    print '            <div class="col-md-6">';
    print '              <label for="telefone" class="form-label">Telefone*</label>';
    print '              <input type="tel" class="form-control" id="telefone" name="telefone" value="' . htmlspecialchars($dados['telefone']) . '" required>';
    print '            </div>';
    print '          </div>';

    // Endereço
    print '          <h5 class="font-semibold mb-3">Endereço</h5>';

    // Linha 4: CEP
    print '          <div class="row mb-3">';
    print '            <div class="col-md-6">';
    print '              <label for="cep" class="form-label">CEP</label>';
    print '              <input type="text" class="form-control" id="cep" name="cep" inputmode="numeric" maxlength="9" placeholder="00000-000" value="' . htmlspecialchars($dados['cep']) . '">';
    print '              <div id="cepHelp" class="form-text">Digite o CEP e saia do campo para buscar o endereço.</div>';
    print '            </div>';
    print '          </div>';

    // Linha 5: Endereço completo (readonly)
    print '          <div class="row mb-3">';
    print '            <div class="col-md-12">';
    print '              <label for="endereco" class="form-label">Endereço (auto)</label>';
    print '              <input type="text" class="form-control" id="endereco" name="endereco" value="' . htmlspecialchars($dados['endereco']) . '" readonly>';
    print '            </div>';
    print '          </div>';

    // Linha 6: Número e Complemento
    print '          <div class="row mb-3">';
    print '            <div class="col-md-6">';
    print '              <label for="numero" class="form-label">Número</label>';
    print '              <input type="text" class="form-control" id="numero" name="numero" value="' . htmlspecialchars($dados['numero']) . '">';
    print '            </div>';
    print '            <div class="col-md-6">';
    print '              <label for="complemento" class="form-label">Complemento</label>';
    print '              <input type="text" class="form-control" id="complemento" name="complemento" value="' . htmlspecialchars($dados['complemento']) . '">';
    print '            </div>';
    print '          </div>';

    // Linha 7: Bairro, Cidade, UF (readonly)
    print '          <div class="row mb-3">';
    print '            <div class="col-md-4">';
    print '              <label for="bairro" class="form-label">Bairro (auto)</label>';
    print '              <input type="text" class="form-control" id="bairro" name="bairro" value="' . htmlspecialchars($dados['bairro']) . '" readonly>';
    print '            </div>';
    print '            <div class="col-md-5">';
    print '              <label for="cidade" class="form-label">Cidade (auto)</label>';
    print '              <input type="text" class="form-control" id="cidade" name="cidade" value="' . htmlspecialchars($dados['cidade']) . '" readonly>';
    print '            </div>';
    print '            <div class="col-md-3">';
    print '              <label for="uf" class="form-label">UF (auto)</label>';
    print '              <input type="text" class="form-control" id="uf" name="uf" value="' . htmlspecialchars($dados['uf'] ?? '') . '" maxlength="2" readonly>';
    print '            </div>';
    print '          </div>';

    // Alertas CEP
    print '          <div id="cepAlert" class="alert alert-warning d-none" role="alert"></div>';

    print '      </div>';
    print '      <div class="modal-footer">';
    print '        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>';
    print '        <button type="submit" name="editar_perfil" class="btn btn-purple">Salvar Alterações</button>';
    print '      </div>';
    print '        </form>';
    print '    </div>';
    print '  </div>';
    print '</div>';

    // --- JS: máscara + ViaCEP + bloqueio de edição ---
    print "<script>
    (function() {
      const cepInput = document.getElementById('cep');
      const endereco = document.getElementById('endereco');
      const bairro   = document.getElementById('bairro');
      const cidade   = document.getElementById('cidade');
      const uf       = document.getElementById('uf');
      const alertEl  = document.getElementById('cepAlert');

      // Helper: bloquear digitação em campos readonly (extra, para impedir tentativas via teclado)
      [endereco, bairro, cidade, uf].forEach(el => {
        if (!el) return;
        el.setAttribute('readonly', 'readonly');
        el.addEventListener('keydown', e => e.preventDefault());
        el.addEventListener('paste',   e => e.preventDefault());
      });

      if (!cepInput) return;

      // Máscara 00000-000
      cepInput.addEventListener('input', function() {
        let v = this.value.replace(/\\D/g, '').slice(0, 8);
        if (v.length > 5) v = v.slice(0,5) + '-' + v.slice(5);
        this.value = v;

        // se o usuário alterou o CEP, limpa os campos auto
        clearAutoFields();
        clearAlert();
      });

      // Busca ViaCEP ao perder o foco
      cepInput.addEventListener('blur', async function() {
        clearAlert();
        const digits = this.value.replace(/\\D/g, '');
        if (digits.length !== 8) {
          showAlert('CEP inválido. Use o formato 00000-000.');
          clearAutoFields();
          return;
        }

        setLoading(true);
        try {
          const resp = await fetch('https://viacep.com.br/ws/' + digits + '/json/');
          if (!resp.ok) throw new Error('Falha ao consultar o ViaCEP.');
          const data = await resp.json();

          if (data.erro) {
            showAlert('CEP não encontrado.');
            clearAutoFields();
            return;
          }

          // Preenche campos automáticos (mantidos readonly)
          if (endereco) endereco.value = (data.logradouro || '');
          if (bairro)   bairro.value   = (data.bairro || '');
          if (cidade)   cidade.value   = (data.localidade || '');
          if (uf)       uf.value       = (data.uf || '');
        } catch (e) {
          showAlert('Não foi possível buscar o endereço. Tente novamente.');
          console.error(e);
          clearAutoFields();
        } finally {
          setLoading(false);
        }
      });

      function clearAutoFields() {
        if (endereco) endereco.value = '';
        if (bairro)   bairro.value   = '';
        if (cidade)   cidade.value   = '';
        if (uf)       uf.value       = '';
      }

      function showAlert(msg) {
        if (!alertEl) return;
        alertEl.textContent = msg;
        alertEl.classList.remove('d-none', 'alert-success');
        alertEl.classList.add('alert-warning');
      }
      function clearAlert() {
        if (!alertEl) return;
        alertEl.textContent = '';
        alertEl.classList.add('d-none');
      }
      function setLoading(isLoading) {
        if (isLoading) {
          cepInput.setAttribute('disabled', 'disabled');
        } else {
          cepInput.removeAttribute('disabled');
        }
      }
    })();
    </script>";
}





//========================================modal para alterar senha =================================================================================
public function modalAlterarSenha($dados)
{
    print '<div class="modal fade" id="modalAlterarSenha" tabindex="-1" aria-hidden="true">';
    print '  <div class="modal-dialog">';
    print '    <div class="modal-content">';
    print '      <div class="modal-header">';
    print '        <h5 class="modal-title">Alterar Senha</h5>';
    print '        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>';
    print '      </div>';
    print '      <div class="modal-body">';
    print '        <form id="formAlterarSenha" action="index.php" method="post">';
    print '          <input type="hidden" name="id_usuario" value="' . $dados['id_usuario'] . '">';
    print '          <div class="mb-3">';
    print '            <label for="senhaAtual" class="form-label">Senha Atual*</label>';
    print '            <div class="input-group">';
    print '              <input type="password" class="form-control" id="senhaAtual" name="senhaAtual" required>';
    print '              <button class="btn btn-outline-secondary" type="button" id="toggleSenhaAtual"><i class="fas fa-eye"></i></button>';
    print '            </div>';
    print '          </div>';
    print '          <div class="mb-3">';
    print '            <label for="novaSenha" class="form-label">Nova Senha*</label>';
    print '            <div class="input-group">';
    print '              <input type="password" class="form-control" id="novaSenha" name="novaSenha" required>';
    print '              <button class="btn btn-outline-secondary" type="button" id="toggleNovaSenha"><i class="fas fa-eye"></i></button>';
    print '            </div>';
    print '          </div>';
    print '          <div class="mb-3">';
    print '            <label for="confirmarSenha" class="form-label">Confirmar Nova Senha*</label>';
    print '            <div class="input-group">';
    print '              <input type="password" class="form-control" id="confirmarSenha" name="confirmarSenha" required>';
    print '              <button class="btn btn-outline-secondary" type="button" id="toggleConfirmarSenha"><i class="fas fa-eye"></i></button>';
    print '            </div>';
    print '          </div>';
    print '      </div>';
    print '      <div class="modal-footer">';
    print '        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>';
    print '        <button type="submit" name="alterar_senha" class="btn btn-purple">Alterar Senha</button>';
    print '        </form>';
    print '      </div>';
    print '    </div>';
    print '  </div>';
    print '</div>';
}



public function cadastrarUsuario()
{
    try {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['inserir_usuario'])) {
            return $this->mostrarMensagem('Requisição inválida.');
        }

        // Sanitização / coleta segura
        $cpf       = isset($_POST['cpf']) ? preg_replace('/\D+/', '', $_POST['cpf']) : '';
        $nome      = trim($_POST['nome'] ?? '');
        $email     = strtolower(trim($_POST['email'] ?? ''));
        $senha     = (string)($_POST['senha'] ?? '');
        $confirmar = (string)($_POST['confirmar'] ?? '');

        // Validações básicas
        if ($nome === '' || $email === '' || $senha === '' || $confirmar === '' || $cpf === '') {
            return $this->mostrarMensagem('Preencha todos os campos obrigatórios.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return $this->mostrarMensagem('E-mail inválido.');
        }
        if ($senha !== $confirmar) {
            return $this->mostrarMensagem('As senhas não coincidem.');
        }
        if (strlen($cpf) !== 11) {
            return $this->mostrarMensagem('CPF inválido.');
        }

        // Model
        require_once 'model/Usuario.class.php';
        $usuario = new Usuario();

        // Duplicidade
        if ($usuario->buscarPorEmail($email)) {
            return $this->mostrarMensagem('Já existe um usuário com este e-mail.');
        }
        if (method_exists($usuario, 'buscarPorCpf') && $usuario->buscarPorCpf($cpf)) {
            return $this->mostrarMensagem('Já existe um usuário com este CPF.');
        }
        // Monta payload de acordo com teu Model
        $dados = [
            'cpf'           => $cpf,
            'nome'          => $nome,
            'email'         => $email,
            'senha'         => $senha,
            'nivel_acesso'  => 'cliente', // ajuste se quiser
            'ativo'         => 1
            // 'id_endereco' => null // cuidado com FK, ver observação abaixo
        ];

        // Inserção
        $ok = $usuario->cadastrarUsuario($dados);
        if (!$ok) {
            return $this->mostrarMensagem('Erro ao cadastrar usuário. Verifique os dados e tente novamente.');
        }

        // Sucesso + redirect
        echo "<script>
                alert('Usuário cadastrado com sucesso! Faça login para continuar.');
                window.location.href = 'login.php';
              </script>";
        exit;

    } catch (Throwable $e) {
        return $this->mostrarMensagem('Erro ao processar o cadastro: ' . $e->getMessage());
    }
}


//=======================================dashboard=======================================================

public function exibirDashboard()
{
    $dashboard = new Dashboard();

    $dados = [
        'totalAgendamentosHoje'    => $dashboard->totalAgendamentosHoje(),
        'faturamentoMensal'        => $dashboard->faturamentoMensal(),
        'novosClientesMes'         => $dashboard->novosClientesMes(),
        'taxaOcupacaoHoje'         => $dashboard->taxaOcupacaoHoje(),
        'agendamentosProximos7Dias'=> $dashboard->agendamentosProximos7Dias(),
        'faturamentoUltimos7Dias'  => $dashboard->faturamentoUltimos7Dias(),
        'agendamentosUltimos30Dias'=> $dashboard->agendamentosUltimos30Dias(),
        'proximosAgendamentos'     => $dashboard->proximosAgendamentos(),
    ];

    extract($dados);


    // Aqui testamos o menu e view
    ob_start();
    $this->gerarMenu();
    $menuLateral = ob_get_clean();
    
    include 'view/dashboard.php';


}




//=============================================Relatorios=====================================================

    public function exibirRelatorios($dataInicio = null, $dataFim = null)
{
    // Instancia o model
    $relatorios = new Relatorios();

    // Coleta os dados principais
    $clientesAtivos = $relatorios->totalClientesAtivos();
    $totalAgendamentos = $relatorios->totalAgendamentos($dataInicio, $dataFim);
    $faturamento = $relatorios->faturamentoTotal($dataInicio, $dataFim);

    // Dados para gráficos
    $servicosPopulares = $relatorios->servicosPopulares();

    // Lista dos agendamentos recentes
    $agendamentosRecentes = $relatorios->agendamentosRecentes();

    // Monta arrays para os gráficos do Chart.js
    $labelsServicos = array_column($servicosPopulares, 'nome');
    $valoresServicos = array_column($servicosPopulares, 'total');

    // Pacote de dados para a view
    $dados = [
        'clientesAtivos' => $clientesAtivos,
        'totalAgendamentos' => $totalAgendamentos,
        'faturamento' => $faturamento,
        'servicosLabels' => $labelsServicos,
        'servicosValores' => $valoresServicos,
        'agendamentosRecentes' => $agendamentosRecentes,
        'dataInicio' => $dataInicio,
        'dataFim' => $dataFim
    ];

    // Extrai as variáveis e carrega a view
    extract($dados);
    require_once 'view/relatorios.php';
}
//=========================================================Chatbot===============================================================

public function exibirChatbot()
{
    $chatbot = new Chatbot();

    // Busca todas as conversas (última mensagem de cada número)
    $conversas = $chatbot->listarConversas();

    // Torna $conversas acessível na view
    extract(['conversas' => $conversas]);

    // Exibe a view sem duplicação
    $this->mostrarView('chatbot');
}


 
// Carregar conversa (usado pelo router e AJAX)
public function carregarConversa($numero)
{
    $numero = preg_replace('/\D/', '', $numero);
    $chatbot = new Chatbot();
    $mensagens = $chatbot->carregarConversa($numero);
    echo json_encode(['sucesso' => true, 'mensagens' => $mensagens]);
}


public function enviarMensagemChat()
{
    if (!isset($_POST['numero']) || !isset($_POST['mensagem'])) {
        echo json_encode(['erro' => 'Número e mensagem obrigatórios']);
        return;
    }

    $numero = preg_replace('/\D/', '', $_POST['numero']);
    $mensagem = trim($_POST['mensagem']);

    // Registrar no banco (opcional)
    $chatbot = new Chatbot();
    $chatbot->registrarMensagem($numero, $mensagem, 'sistema', null, 'enviado');

    // Enviar via API local do Venom
    $apiUrl = 'http://localhost:3000/send';
    $payload = json_encode([
        'numero' => $numero,
        'mensagem' => $mensagem
    ]);

    $ch = curl_init($apiUrl);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $resposta = curl_exec($ch);
    curl_close($ch);

    echo $resposta;
}


}

