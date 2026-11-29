<?php
include 'function.php';
index();
include HEADER_TEMPLATE;
?>

<header class="page-heading">
    <div>
        <h2>Funcionários</h2>
        <p class="page-description">Consulte e mantenha os dados da equipe atualizados.</p>
    </div>
    <div class="page-actions">
        <form class="search-form" method="get" action="index.php" role="search">
            <label class="visually-hidden" for="busca-funcionarios">Buscar funcionário pelo nome</label>
            <input type="search" class="form-control" id="busca-funcionarios" name="busca"
                placeholder="Buscar funcionário" maxlength="100" value="<?php echo h($buscaFuncionario); ?>">
            <button type="submit" class="btn btn-light"><i class="fa-solid fa-magnifying-glass"></i> Buscar</button>
        </form>
        <?php if (esta_logado()): ?>
            <a class="btn btn-primary" href="add.php"><i class="fa-solid fa-user-plus"></i> Novo funcionário</a>
        <?php endif; ?>
        <a class="btn btn-light" href="index.php"><i class="fa-solid fa-rotate"></i> Atualizar</a>
    </div>
</header>

<?php exibir_mensagem(); ?>

<?php $mostrarDadosPessoais = esta_logado(); ?>

<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>Foto</th>
                <th>Funcionário</th>
                <?php if ($mostrarDadosPessoais): ?>
                    <th>CPF</th>
                    <th>Telefone</th>
                <?php endif; ?>
                <th>Endereço</th>
                <th>Idade</th>
                <th>Nascimento</th>
                <th class="text-end">Opções</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($funcionarios): ?>
                <?php foreach ($funcionarios as $item): ?>
                    <tr>
                        <td data-label="Foto">
                            <?php if (!empty($item['Foto'])): ?>
                                <img src="<?php echo h(BASEURL . 'uploads/funcionarios/' . rawurlencode(basename($item['Foto']))); ?>"
                                    alt="Foto de <?php echo h($item['Nome']); ?>" class="employee-thumb">
                            <?php else: ?>
                                <span class="employee-thumb employee-placeholder" aria-hidden="true">
                                    <i class="fa-solid fa-user"></i>
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="fw-semibold" data-label="Funcionário"><?php echo h($item['Nome']); ?></td>
                        <?php if ($mostrarDadosPessoais): ?>
                            <td data-label="CPF"><?php echo h(formatar_cpf($item['CPF'] ?? '') ?: '—'); ?></td>
                            <td data-label="Telefone"><?php echo h(formatar_telefone($item['Telefone'] ?? '') ?: '—'); ?></td>
                        <?php endif; ?>
                        <td data-label="Endereço"><?php echo h($item['Endereco']); ?></td>
                        <td data-label="Idade"><?php echo (int) $item['Idade']; ?> anos</td>
                        <td data-label="Nascimento"><?php echo h(formatData($item['DataNasc'], 'd/m/Y')); ?></td>
                        <td class="actions text-end text-nowrap" data-label="Opções">
                            <a href="view.php?id=<?php echo (int) $item['Id']; ?>" class="btn btn-sm btn-action btn-light" title="Visualizar" aria-label="Visualizar funcionário">
                                <i class="fa-solid fa-eye"></i><span>Visualizar</span>
                            </a>
                            <?php if (esta_logado()): ?>
                                <a href="edit.php?id=<?php echo (int) $item['Id']; ?>" class="btn btn-sm btn-action btn-secondary" title="Editar" aria-label="Editar funcionário">
                                    <i class="fa-solid fa-pen"></i><span>Editar</span>
                                </a>
                                <a href="#" class="btn btn-sm btn-action btn-outline-danger" data-bs-toggle="modal"
                                    data-bs-target="#delete-modal" data-customer="<?php echo (int) $item['Id']; ?>" data-rotulo="Funcionário"
                                    data-nome="<?php echo h($item['Nome']); ?>"
                                    title="Excluir" aria-label="Excluir funcionário">
                                    <i class="fa-solid fa-trash"></i><span>Excluir</span>
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="<?php echo $mostrarDadosPessoais ? 8 : 6; ?>" class="empty-state"><?php echo h($buscaFuncionario !== '' ? 'Nenhum funcionário encontrado com esse filtro.' : 'Nenhum funcionário cadastrado ainda.'); ?></td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'modal.php'; ?>
<?php include FOOTER_TEMPLATE; ?>
