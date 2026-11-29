<?php
    include("function.php");
    index();
    include HEADER_TEMPLATE;
?>

<header class="page-heading">
    <div>
        <h2>Clientes</h2>
        <p class="page-description">Consulte e mantenha os cadastros de clientes.</p>
    </div>
    <div class="page-actions">
        <form class="search-form" method="get" action="index.php" role="search">
            <label class="visually-hidden" for="busca-clientes">Buscar cliente pelo nome</label>
            <input type="search" class="form-control" id="busca-clientes" name="busca"
                placeholder="Buscar cliente" maxlength="100" value="<?php echo h($buscaCliente); ?>">
            <button type="submit" class="btn btn-light"><i class="fa-solid fa-magnifying-glass"></i> Buscar</button>
        </form>
        <?php if (esta_logado()): ?>
            <a class="btn btn-primary" href="add.php"><i class="fa-solid fa-user-plus"></i> Novo cliente</a>
        <?php endif; ?>
        <a class="btn btn-light" href="index.php"><i class="fa-solid fa-rotate"></i> Atualizar</a>
    </div>
</header>

<?php exibir_mensagem(); ?>

<?php $mostrarDataNascimento = esta_logado(); ?>

<div class="table-responsive">
<table class="table table-hover">
    <thead>
        <tr>
            <th>ID</th>
            <th>Foto</th>
            <th width="12%">Nome</th>
            <?php if ($mostrarDataNascimento): ?>
                <th>Nascimento</th>
            <?php endif; ?>
            <th>CPF</th>
            <th>Telefone</th>
            <th>E-mail</th>
            <th class="text-end">Opções</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($clientes): ?>
            <?php foreach ($clientes as $c): ?>
                <tr>
                    <td data-label="ID"><?php echo (int) $c['Id_Cli']; ?></td>
                    <td data-label="Foto">
                        <?php $foto = fotoClienteUrl($c['Foto_Cli'] ?? null); ?>
                        <?php if ($foto): ?>
                            <img src="<?php echo h($foto); ?>" alt="Foto de <?php echo h($c['Nome_Cli']); ?>" class="perfil-thumb">
                        <?php else: ?>
                            <span class="employee-thumb employee-placeholder" aria-hidden="true"><i class="fa-solid fa-user"></i></span>
                        <?php endif; ?>
                    </td>
                    <td data-label="Nome"><?php echo h($c['Nome_Cli']); ?></td>
                    <?php if ($mostrarDataNascimento): ?>
                        <td data-label="Nascimento"><?php echo h(formatar_data_nascimento($c['DataNasc_Cli'] ?? '')); ?></td>
                    <?php endif; ?>
                    <td data-label="CPF"><?php echo h($c['CPF_Cli']); ?></td>
                    <td data-label="Telefone"><?php echo h(formatTelefone($c['Tel_Cli'])); ?></td>
                    <td data-label="E-mail"><?php echo h($c['Email_Cli'] ?: '—'); ?></td>
                    <td class="actions text-end" data-label="Opções">
                        <a href="view.php?id=<?php echo (int) $c['Id_Cli']; ?>" class="btn btn-sm btn-action btn-light" title="Visualizar" aria-label="Visualizar">
                            <i class="fa-solid fa-eye"></i><span>Visualizar</span></a>

                        <?php if (esta_logado()): ?>
                            <a href="edit.php?id=<?php echo (int) $c['Id_Cli']; ?>" class="btn btn-sm btn-action btn-secondary" title="Editar" aria-label="Editar">
                                <i class="fa-solid fa-pen"></i><span>Editar</span></a>
                            <a href="#" class="btn btn-sm btn-action btn-outline-danger" title="Excluir" aria-label="Excluir" data-bs-toggle="modal"
                                data-bs-target="#delete-modal" data-customer="<?php echo (int) $c['Id_Cli']; ?>"
                                data-rotulo="Cliente" data-nome="<?php echo h($c['Nome_Cli']); ?>">
                                <i class="fa-solid fa-trash"></i><span>Excluir</span></a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="<?php echo $mostrarDataNascimento ? 8 : 7; ?>" class="empty-state"><?php echo h($buscaCliente !== '' ? 'Nenhum cliente encontrado com esse filtro.' : 'Nenhum cliente encontrado.'); ?></td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
</div>

<?php include "modal.php"; ?>
<?php include FOOTER_TEMPLATE; ?>