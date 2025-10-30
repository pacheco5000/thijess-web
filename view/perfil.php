<?php
require_once 'controller/Controller.class.php';
$controller = new Controller();

// $dados pode vir do controller; garanta array
$dados = $dados ?? [];
$usuario = $dados; // mantém compatibilidade com seu uso atual

// Helpers
function h($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function fmtData($raw, $mask = 'd/m/Y H:i'){
    if (!$raw) return '—';
    $ts = is_numeric($raw) ? (int)$raw : strtotime((string)$raw);
    if (!$ts || $ts <= 0) return '—';
    return date($mask, $ts);
}
function orDash($v){ $v = trim((string)$v); return $v !== '' ? $v : '—'; }

// Valores seguros (com fallback)
$nivelAcesso   = $dados['nivel_acesso']   ?? 'Usuário';
$nome          = $dados['nome']           ?? 'Usuário';
$email         = $dados['email']          ?? '';
$telefone      = $dados['telefone']       ?? '';
$dataCadastro  = $dados['data_cadastro']  ?? null;
$ultimoAcesso  = $dados['ultimo_acesso']  ?? null;
$cpf           = $dados['cpf']            ?? '';
$dataNasc      = $dados['data_nascimento']?? null;

// Endereço (podem não existir)
$endereco      = $dados['endereco']       ?? '';
$complemento   = $dados['complemento']    ?? '';
$cidade        = $dados['cidade']         ?? '';
$uf            = $dados['uf']             ?? '';
$cep           = $dados['cep']            ?? '';

// Formatações
$dataCadastroFmt = fmtData($dataCadastro, 'd/m/Y');
$ultimoAcessoFmt = fmtData($ultimoAcesso, 'd/m/Y H:i');
$dataNascFmt     = fmtData($dataNasc, 'd/m/Y');

// Avatar seguro
$avatarUrl = 'https://ui-avatars.com/api/?name=' . urlencode($nome) . '&background=6b46c1&color=fff&size=128';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil | CRM Salão de Beleza</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .avatar-upload:hover .edit { transform: scale(1.1); transition: all 0.3s ease; }
        .nav-tabs .nav-link { color:#6b7280; border-bottom:3px solid transparent; transition:all .3s ease; }
        .nav-tabs .nav-link:hover { color:#7c3aed; background-color:#f3f4f6; }
        .nav-tabs .nav-link.active { color:#7c3aed; border-bottom-color:#7c3aed; font-weight:600; }
        .btn-purple { background-color:#7c3aed; color:#fff; transition:all .3s ease; }
        .btn-purple:hover { background-color:#6d28d9; color:#fff; }
        .btn-outline-purple { border-color:#7c3aed; color:#7c3aed; }
        .btn-outline-purple:hover { background-color:#7c3aed; color:#fff; }
        .info-card { transition: transform .3s ease, box-shadow .3s ease; }
        .info-card:hover { transform: translateY(-5px); box-shadow:0 10px 15px -3px rgba(0,0,0,.1); }
    </style>
</head>
<body class="bg-gray-50">
    <?php $controller->gerarMenu(); ?>

    <div class="flex min-h-screen">
        <main class="flex-1 ml-64 p-6">
            <!-- Cabeçalho -->
            <div class="bg-white shadow-sm rounded-lg p-4 mb-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">Meu Perfil</h1>
                        <nav class="flex mt-2" aria-label="Navegação">
                            <ol class="inline-flex items-center space-x-1 text-sm">
                                <li class="inline-flex items-center">
                                    <a href="dashboard.php" class="text-gray-600 hover:text-purple-600 inline-flex items-center">
                                        <i class="fas fa-home mr-2"></i> Dashboard
                                    </a>
                                </li>
                                <li aria-current="page">
                                    <div class="flex items-center">
                                        <i class="fas fa-chevron-right text-gray-400 mx-2 text-xs"></i>
                                        <span class="text-gray-400">Meu Perfil</span>
                                    </div>
                                </li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <!-- Último acesso seguro -->
                        <span class="text-sm text-gray-500">Último acesso: <?= h($ultimoAcessoFmt) ?></span> <!-- <-- -->
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Coluna esquerda - Perfil -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow-sm overflow-hidden info-card">
                        <div class="p-6 text-center text-white bg-gradient-to-r from-purple-600 to-purple-400 relative">
                            <div class="absolute top-4 right-4">
                                <span class="bg-white text-purple-600 text-xs font-semibold px-2 py-1 rounded-full">
                                    <?= h($nivelAcesso) ?> <!-- <-- -->
                                </span>
                            </div>
                            <div class="avatar-upload mx-auto mb-4 relative">
                                <img src="<?= h($avatarUrl) ?>" 
                                     class="rounded-full w-32 h-32 border-4 border-white object-cover shadow-md"
                                     alt="Avatar"> <!-- <-- -->
                                <div class="edit absolute right-2 bottom-2 bg-white rounded-full p-2 shadow cursor-pointer hover:bg-purple-100" 
                                     data-bs-toggle="modal" data-bs-target="#modalAlterarFoto" title="Alterar foto">
                                    <i class="fas fa-camera text-purple-600"></i>
                                </div>
                            </div>
                            <h2 class="text-xl font-bold text-white"><?= h($nome) ?></h2> <!-- <-- -->
                            <p class="text-sm opacity-80 mt-1"><?= $email ? h($email) : '—' ?></p> <!-- <-- -->
                        </div>
                        <div class="p-6">
                            <div class="mb-6">
                                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-3 flex items-center">
                                    <i class="fas fa-id-card mr-2"></i> Informações Pessoais
                                </h3>
                                <div class="space-y-3">
                                    <div class="flex items-center">
                                        <div class="bg-purple-100 p-2 rounded-full mr-3">
                                            <i class="fas fa-phone-alt text-purple-600 w-5"></i>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500">Telefone</p>
                                            <p class="text-gray-600 font-medium"><?= $telefone ? h($telefone) : 'Não informado' ?></p> <!-- <-- -->
                                        </div>
                                    </div>
                                    <div class="flex items-center">
                                        <div class="bg-purple-100 p-2 rounded-full mr-3">
                                            <i class="fas fa-calendar-alt text-purple-600 w-5"></i>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500">Membro desde</p>
                                            <p class="text-gray-600 font-medium"><?= h($dataCadastroFmt) ?></p> <!-- <-- -->
                                        </div>
                                    </div>
                                    <?php if (!empty($dataNascFmt) && $dataNascFmt !== '—'): ?>
                                    <div class="flex items-center">
                                        <div class="bg-purple-100 p-2 rounded-full mr-3">
                                            <i class="fas fa-birthday-cake text-purple-600 w-5"></i>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500">Data de Nascimento</p>
                                            <p class="text-gray-600 font-medium"><?= h($dataNascFmt) ?></p> <!-- <-- -->
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <button class="btn btn-purple w-full mt-4 py-2 rounded-lg flex items-center justify-center" 
                                    data-bs-toggle="modal" data-bs-target="#modalEditarPerfil">
                                <i class="fas fa-edit mr-2"></i> Editar Perfil
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Coluna direita - Conteúdo -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- Abas -->
                    <div class="bg-white rounded-lg shadow-sm overflow-hidden info-card">
                        <ul class="nav nav-tabs flex border-b" id="profileTabs" role="tablist">
                            <li class="nav-item flex-1" role="presentation">
                                <button class="nav-link w-full py-3 px-4 text-center active" id="sobre-tab" data-bs-toggle="tab" data-bs-target="#sobre" type="button" role="tab">
                                    <i class="fas fa-user mr-2"></i> Sobre
                                </button>
                            </li>
                            <li class="nav-item flex-1" role="presentation">
                                <button class="nav-link w-full py-3 px-4 text-center" id="config-tab" data-bs-toggle="tab" data-bs-target="#config" type="button" role="tab">
                                    <i class="fas fa-cog mr-2"></i> Configurações
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content p-6" id="profileTabsContent">
                            <div class="tab-pane fade show active" id="sobre" role="tabpanel">
                                <h4 class="font-medium text-gray-800 mb-4 flex items-center">
                                    <i class="fas fa-info-circle text-purple-500 mr-2"></i> Informações Pessoais
                                </h4>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                                    <div class="bg-gray-50 p-4 rounded-lg">
                                        <p class="text-sm text-gray-500 mb-1">Nome Completo</p>
                                        <p class="text-gray-700 font-medium"><?= h($nome) ?></p> <!-- <-- -->
                                    </div>
                                    <div class="bg-gray-50 p-4 rounded-lg">
                                        <p class="text-sm text-gray-500 mb-1">CPF</p>
                                        <p class="text-gray-700 font-medium"><?= $cpf ? h($cpf) : 'Não informado' ?></p> <!-- <-- -->
                                    </div>
                                    <div class="bg-gray-50 p-4 rounded-lg">
                                        <p class="text-sm text-gray-500 mb-1">E-mail</p>
                                        <p class="text-gray-700 font-medium"><?= $email ? h($email) : '—' ?></p> <!-- <-- -->
                                    </div>
                                    <div class="bg-gray-50 p-4 rounded-lg">
                                        <p class="text-sm text-gray-500 mb-1">Telefone</p>
                                        <p class="text-gray-700 font-medium"><?= $telefone ? h($telefone) : 'Não informado' ?></p> <!-- <-- -->
                                    </div>
                                </div>
                                
                                <?php if ($endereco || $cidade || $uf || $cep): ?>
                                <h4 class="font-medium text-gray-800 mb-4 flex items-center">
                                    <i class="fas fa-map-marker-alt text-purple-500 mr-2"></i> Endereço
                                </h4>
                                <div class="bg-gray-50 p-4 rounded-lg mb-6">
                                    <?php if ($endereco): ?>
                                        <p class="text-gray-700"><?= h($endereco) ?></p>
                                    <?php endif; ?>
                                    <?php if ($complemento): ?>
                                        <p class="text-gray-700">Complemento: <?= h($complemento) ?></p>
                                    <?php endif; ?>
                                    <?php if ($cidade || $uf): ?>
                                        <p class="text-gray-700"><?= h(orDash($cidade)) ?><?= ($cidade && $uf) ? ' - ' : '' ?><?= h(orDash($uf)) ?></p>
                                    <?php endif; ?>
                                    <?php if ($cep): ?>
                                        <p class="text-gray-700">CEP: <?= h($cep) ?></p>
                                    <?php endif; ?>
                                </div>
                                <?php endif; ?>
        
                            </div>
                            
                            <div class="tab-pane fade" id="config" role="tabpanel">
                                <div class="space-y-6">
                                    <div>
                                        <h4 class="font-medium text-gray-800 mb-3 flex items-center">
                                            <i class="fas fa-lock text-purple-500 mr-2"></i> Segurança
                                        </h4>
                                        <div class="bg-gray-50 p-4 rounded-lg">
                                            <p class="text-sm text-gray-500 mb-2">Para manter sua conta segura, recomendamos que você altere sua senha periodicamente.</p>
                                            <button class="btn btn-outline-purple" data-bs-toggle="modal" data-bs-target="#modalAlterarSenha">
                                                <i class="fas fa-key mr-2"></i> Alterar Senha
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <div>
                                        <h4 class="font-medium text-gray-800 mb-3 flex items-center">
                                            <i class="fas fa-bell text-purple-500 mr-2"></i> Notificações
                                        </h4>
                                        <div class="bg-gray-50 p-4 rounded-lg">
                                            <div class="flex items-center justify-between mb-3">
                                                <div>
                                                    <p class="font-medium text-gray-700">Notificações por e-mail</p>
                                                    <p class="text-sm text-gray-500">Receber alertas e novidades por e-mail</p>
                                                </div>
                                                <label class="relative inline-flex items-center cursor-pointer">
                                                    <input type="checkbox" value="" class="sr-only peer" checked>
                                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-600"></div>
                                                </label>
                                            </div>
                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <p class="font-medium text-gray-700">Notificações por SMS</p>
                                                    <p class="text-sm text-gray-500">Receber lembretes de agendamentos por SMS</p>
                                                </div>
                                                <label class="relative inline-flex items-center cursor-pointer">
                                                    <input type="checkbox" value="" class="sr-only peer">
                                                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-600"></div>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Exemplo de atividades (mantido como mock) -->
                            <div class="tab-pane fade" id="atividades" role="tabpanel">
                                <h4 class="font-medium text-gray-800 mb-4 flex items-center">
                                    <i class="fas fa-history text-purple-500 mr-2"></i> Histórico Recente
                                </h4>
                                
                                <div class="space-y-4">
                                    <div class="flex items-start border-b pb-4">
                                        <div class="bg-purple-100 p-2 rounded-full mr-3 mt-1">
                                            <i class="fas fa-sign-in-alt text-purple-600"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-700">Login realizado</p>
                                            <p class="text-sm text-gray-500"><?= h($ultimoAcessoFmt) ?></p> <!-- <-- -->
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-start border-b pb-4">
                                        <div class="bg-purple-100 p-2 rounded-full mr-3 mt-1">
                                            <i class="fas fa-calendar-check text-purple-600"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-700">Agendamento confirmado</p>
                                            <p class="text-sm text-gray-500">Corte de cabelo - 15/11/2023 às 14:00</p>
                                            <p class="text-xs text-gray-400">12/11/2023 às 10:30</p>
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-start border-b pb-4">
                                        <div class="bg-purple-100 p-2 rounded-full mr-3 mt-1">
                                            <i class="fas fa-user-edit text-purple-600"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-700">Perfil atualizado</p>
                                            <p class="text-sm text-gray-500">Telefone alterado</p>
                                            <p class="text-xs text-gray-400">05/11/2023 às 16:45</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <button class="btn btn-outline-purple w-full mt-4">
                                    <i class="fas fa-list mr-2"></i> Ver todas as atividades
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <?php
        // Modais (usam os mesmos dados já tratados)
        $controller->modalEditarPerfil($usuario);
        $controller->modalAlterarFoto($usuario);
        $controller->modalAlterarSenha($usuario);
    ?>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(function() {
            // Máscaras - só aplica se os inputs existirem (estão no modal)
            if ($('#cpf').length)      $('#cpf').mask('000.000.000-00');
            if ($('#telefone').length) $('#telefone').mask('(00) 00000-0000');
            if ($('#cep').length)      $('#cep').mask('00000-000');

            // Efeito hover nas abas
            $('.nav-link').hover(function() {
                $(this).css('border-bottom-color', '#e9d5ff');
            }, function() {
                if (!$(this).hasClass('active')) {
                    $(this).css('border-bottom-color', 'transparent');
                }
            });
        });
    </script>
</body>
</html>
