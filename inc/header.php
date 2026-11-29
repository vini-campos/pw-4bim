<?php
include_once __DIR__ . '/validation.php';

$rotaAtual = $_SERVER['SCRIPT_NAME'] ?? '';
if (strpos($rotaAtual, '/funcionarios/') !== false) {
    $secaoAtual = 'funcionarios';
} elseif (strpos($rotaAtual, '/customers/') !== false) {
    $secaoAtual = 'clientes';
} elseif (strpos($rotaAtual, '/usuarios/') !== false) {
    $secaoAtual = 'usuarios';
} else {
    $secaoAtual = 'painel';
}
$navAtivo = function ($nome) use ($secaoAtual) {
    return $secaoAtual === $nome ? ' class="ativo" aria-current="page"' : '';
};
$horaLocal = (int) (new DateTimeImmutable('now', new DateTimeZone('-03:00')))->format('G');
$cumprimento = $horaLocal >= 5 && $horaLocal < 12
    ? 'Bom dia'
    : ($horaLocal >= 12 && $horaLocal < 18 ? 'Boa tarde' : 'Boa noite');
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="utf-8">
    <title>Gerenciador funcionários</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Gerenciador: cadastro de funcionários, clientes e usuários.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
	<link rel="icon" href="<?php echo BASEURL; ?>assets/img/favicon.jpeg" type="image/jpeg">
    <link rel="stylesheet" href="<?php echo BASEURL; ?>assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo BASEURL; ?>assets/css/all.min.css">
    <link rel="stylesheet" href="<?php echo BASEURL; ?>assets/css/style.css?v=11">
</head>

<body class="app-body">
    <nav class="sidebar-nav" aria-label="Menu principal">
        <a class="sidebar-brand" href="<?php echo BASEURL; ?>index.php" title="Gerenciador">
            <i class="fa-solid fa-building" aria-hidden="true"></i>
            <span class="sidebar-label">Gerenciador <br> de funcionários</span>
        </a>
        <button type="button" class="sidebar-toggle" aria-label="Expandir menu" aria-expanded="false">
            <i class="fa-solid fa-bars" aria-hidden="true"></i>
        </button>

        <div class="sidebar-greeting"
            title="<?php echo h($cumprimento . ', ' . (esta_logado() ? $_SESSION['usuario']['login'] : 'visitante')); ?>">
            <i class="fa-solid fa-user" aria-hidden="true"></i>
            <span class="sidebar-label">
                <?php echo $cumprimento . ', ' . (esta_logado()
                    ? h($_SESSION['usuario']['login'])
                    : 'visitante'); ?>
            </span>
        </div>

        <ul class="nav-topo">
            <li><a href="<?php echo BASEURL; ?>index.php"<?php echo $navAtivo('painel'); ?> title="Painel" aria-label="Painel">
                    <i class="fa-solid fa-house"></i><span class="sidebar-label">Painel</span></a></li>
            <li><a href="<?php echo BASEURL; ?>funcionarios/"<?php echo $navAtivo('funcionarios'); ?> title="Funcionários" aria-label="Funcionários">
                    <i class="fa-solid fa-users"></i><span class="sidebar-label">Funcionários</span></a></li>
            <li><a href="<?php echo BASEURL; ?>customers/"<?php echo $navAtivo('clientes'); ?> title="Clientes" aria-label="Clientes">
                    <i class="fa-solid fa-address-book"></i><span class="sidebar-label">Clientes</span></a></li>
            <?php if (eh_admin()): ?>
                <li><a href="<?php echo BASEURL; ?>usuarios/"<?php echo $navAtivo('usuarios'); ?> title="Usuários" aria-label="Usuários">
                        <i class="fa-solid fa-user-shield"></i><span class="sidebar-label">Usuários</span></a></li>
            <?php endif; ?>
        </ul>

        <div class="sidebar-account">
            <?php if (esta_logado()): ?>
                <?php $fotoMini = foto_usuario_url($_SESSION['usuario']['foto'] ?? null); ?>
                <button type="button" class="user-chip"
                    data-bs-toggle="modal" data-bs-target="#perfil-modal"
                    title="Perfil de <?php echo h($_SESSION['usuario']['login']); ?>"
                    aria-label="Abrir perfil de <?php echo h($_SESSION['usuario']['login']); ?>">
                    <?php if ($fotoMini): ?>
                        <img src="<?php echo h($fotoMini); ?>" alt="">
                    <?php else: ?>
                        <span class="avatar-vazio" aria-hidden="true"><i class="fa-solid fa-user"></i></span>
                    <?php endif; ?>
                    <span class="info sidebar-label">
                        <strong><?php echo h($_SESSION['usuario']['login']); ?></strong>
                        <small><?php echo h($_SESSION['usuario']['perfil']); ?></small>
                    </span>
                </button>
            <?php else: ?>
                <ul class="nav-topo sidebar-guest">
                    <li><a href="<?php echo BASEURL; ?>cadastro.php" title="Criar acesso" aria-label="Criar acesso">
                            <i class="fa-solid fa-user-plus"></i><span class="sidebar-label">Criar acesso</span></a></li>
                    <li><a href="<?php echo BASEURL; ?>login.php" title="Entrar" aria-label="Entrar">
                            <i class="fa-solid fa-right-to-bracket"></i><span class="sidebar-label">Entrar</span></a></li>
                </ul>
            <?php endif; ?>
        </div>
    </nav>

    <?php if (esta_logado()):
    $usuarioLogado = $_SESSION['usuario'];
    $ehAdmin = eh_admin();
?>
    <div class="modal fade" id="perfil-modal" tabindex="-1" aria-labelledby="perfil-titulo" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="perfil-titulo">
                        <i class="fa-solid fa-circle-user"></i> Meu perfil
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
                </div>

                <div class="modal-body">
                    <div class="text-center mb-3">
                        <?php $fotoPerfil = foto_usuario_url($usuarioLogado['foto'] ?? null); ?>
                        <?php if ($fotoPerfil): ?>
                            <img src="<?php echo h($fotoPerfil); ?>" alt="Foto de <?php echo h($usuarioLogado['login']); ?>"
                                class="perfil-foto">
                        <?php else: ?>
                            <i class="fa-solid fa-circle-user fa-4x"></i>
                        <?php endif; ?>
                    </div>

                    <dl class="row mb-0">
                        <dt class="col-sm-4">Usuário</dt>
                        <dd class="col-sm-8"><?php echo h($usuarioLogado['login']); ?></dd>

                        <dt class="col-sm-4">Perfil</dt>
                        <dd class="col-sm-8">
                            <span class="badge <?php echo $ehAdmin ? 'bg-warning text-dark' : 'bg-secondary'; ?>">
                                <?php echo h($usuarioLogado['perfil']); ?>
                            </span>
                        </dd>

                        <dt class="col-sm-4">ID</dt>
                        <dd class="col-sm-8">#<?php echo (int) $usuarioLogado['id']; ?></dd>

                        <dt class="col-sm-4">Nascimento</dt>
                        <dd class="col-sm-8"><?php echo h(formatar_data_nascimento($usuarioLogado['data_nascimento'] ?? '')); ?></dd>

                        <dt class="col-sm-4">CPF</dt>
                        <dd class="col-sm-8"><?php echo h(!empty($usuarioLogado['cpf']) ? $usuarioLogado['cpf'] : '—'); ?></dd>

                        <dt class="col-sm-4">Rua</dt>
                        <dd class="col-sm-8"><?php echo h($usuarioLogado['rua'] ?? '—'); ?></dd>

                        <dt class="col-sm-4">Telefone</dt>
                        <dd class="col-sm-8"><?php echo h($usuarioLogado['telefone'] ?? '—'); ?></dd>

                        <dt class="col-sm-4">Acesso</dt>
                        <dd class="col-sm-8">
                            <?php echo $ehAdmin
                                ? 'Acesso total.'
                                : 'Funcionários e clientes.'; ?>
                        </dd>
                    </dl>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Fechar</button>
                    <a href="<?php echo BASEURL; ?>logout.php" class="btn btn-dark">
                        <i class="fa-solid fa-right-from-bracket"></i> Sair
                    </a>
                </div>

            </div>
        </div>
    </div>
<?php endif; ?>

    <div class="app-main">
    <main class="page">
