<?php
    include("function.php");
    index();
    include HEADER_TEMPLATE;
?>

<header class="page-heading">
    <div>
        <h2>Usuários</h2>
        <p class="page-description">Gerencie quem tem acesso ao sistema.</p>
    </div>
    <div class="page-actions">
        <form class="search-form" method="get" action="index.php" role="search">
            <label class="visually-hidden" for="busca-usuarios">Buscar usuário pelo nome</label>
            <input type="search" class="form-control" id="busca-usuarios" name="busca"
                placeholder="Buscar usuário" maxlength="100" value="<?php echo h($buscaUsuario); ?>">
            <button type="submit" class="btn btn-light"><i class="fa-solid fa-magnifying-glass"></i> Buscar</button>
        </form>
        <a class="btn btn-primary" href="add.php"><i class="fa-solid fa-user-plus"></i> Novo usuário</a>
        <a class="btn btn-light" href="index.php"><i class="fa-solid fa-rotate"></i> Atualizar</a>
    </div>
</header>

<?php exibir_mensagem(); ?>

<div class="table-responsive">
<table class="table table-hover align-middle">
    <thead>
        <tr>
            <th>Foto</th>
            <th>ID</th>
            <th>Usuário</th>
            <th>Nascimento</th>
            <th>CPF</th>
            <th>Rua</th>
            <th>Telefone</th>
            <th>Perfil</th>
            <th>Status</th>
            <th class="text-end">Opções</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($usuarios): ?>
            <?php foreach ($usuarios as $u): ?>
                <?php
                    $foto = foto_usuario_url($u['Foto_usu'] ?? null);
                    $perfil = nomePerfilUsuario($u['Nivel_usu']);
                    $ehEu = ((int) $u['Id_Usu'] === (int) $_SESSION['usuario']['id']);
                ?>
                <tr>
                    <td data-label="Foto">
                        <?php if ($foto): ?>
                            <img src="<?php echo h($foto); ?>" alt="" class="perfil-thumb">
                        <?php else: ?>
                            <i class="fa-solid fa-circle-user fa-2x"></i>
                        <?php endif; ?>
                    </td>
                    <td data-label="ID"><?php echo (int) $u['Id_Usu']; ?></td>
                    <td data-label="Usuário"><?php echo h($u['Login_usu']); ?><?php echo $ehEu ? ' <small>(você)</small>' : ''; ?></td>
                    <td data-label="Nascimento"><?php echo h(formatar_data_nascimento($u['DataNasc_usu'] ?? '')); ?></td>
                    <td data-label="CPF"><?php echo h(formatar_cpf($u['CPF_usu'] ?? '') ?: '—'); ?></td>
                    <td data-label="Rua"><?php echo h($u['Rua_usu'] ?: '—'); ?></td>
                    <td data-label="Telefone"><?php echo h(formatar_telefone($u['Telefone_usu'] ?? '') ?: '—'); ?></td>
                    <td data-label="Perfil">
                        <span class="badge <?php echo $perfil === 'Admin' ? 'bg-warning text-dark' : 'bg-secondary'; ?>">
                            <?php echo h($perfil); ?>
                        </span>
                    </td>
                    <td data-label="Status">
                        <span class="badge <?php echo $u['Ativo_usu'] ? 'bg-success' : 'bg-danger'; ?>">
                            <?php echo $u['Ativo_usu'] ? 'Ativo' : 'Inativo'; ?>
                        </span>
                    </td>
                    <td class="actions text-end" data-label="Opções">
                        <a href="view.php?id=<?php echo (int) $u['Id_Usu']; ?>" class="btn btn-sm btn-action btn-light" title="Visualizar" aria-label="Visualizar">
                            <i class="fa-solid fa-eye"></i><span>Visualizar</span></a>
                        <a href="edit.php?id=<?php echo (int) $u['Id_Usu']; ?>" class="btn btn-sm btn-action btn-secondary" title="Editar" aria-label="Editar">
                            <i class="fa-solid fa-pen"></i><span>Editar</span></a>
                        <?php if (!$ehEu): ?>
                            <a href="#" class="btn btn-sm btn-action btn-outline-danger" title="Excluir" aria-label="Excluir" data-bs-toggle="modal"
                                data-bs-target="#delete-modal" data-customer="<?php echo (int) $u['Id_Usu']; ?>"
                                data-rotulo="Usuário" data-nome="<?php echo h($u['Login_usu']); ?>">
                                <i class="fa-solid fa-trash"></i><span>Excluir</span></a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="10" class="empty-state"><?php echo h($buscaUsuario !== '' ? 'Nenhum usuário encontrado com esse filtro.' : 'Nenhum usuário encontrado.'); ?></td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>
</div>

<?php include "modal.php"; ?>
<?php include FOOTER_TEMPLATE; ?>