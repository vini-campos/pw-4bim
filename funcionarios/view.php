<?php
include 'function.php';
view($_GET['id'] ?? null);
include HEADER_TEMPLATE;

$foto = !empty($funcionario['Foto'])
    ? BASEURL . 'uploads/funcionarios/' . rawurlencode(basename($funcionario['Foto']))
    : null;
?>

<header class="page-heading">
    <div>
        <h2><?php echo h($funcionario['Nome']); ?></h2>
        <p class="page-description">Registro #<?php echo (int) $funcionario['Id']; ?></p>
    </div>
</header>

<?php exibir_mensagem(); ?>

<div class="detail-panel">
    <div class="detail-grid">
        <div class="detail-item">
            <span class="detail-label">Foto</span>
            <span class="detail-value">
                <?php if ($foto): ?>
                    <img src="<?php echo h($foto); ?>" alt="Foto de <?php echo h($funcionario['Nome']); ?>"
                        class="detail-image">
                <?php else: ?>
                    <span class="detail-image detail-image-placeholder" aria-hidden="true">
                        <i class="fa-solid fa-user"></i>
                    </span>
                <?php endif; ?>
            </span>
        </div>
        <div class="detail-item">
            <span class="detail-label">Nome</span>
            <span class="detail-value"><?php echo h($funcionario['Nome']); ?></span>
        </div>
        <div class="detail-item">
            <span class="detail-label">Idade</span>
            <span class="detail-value"><?php echo (int) $funcionario['Idade']; ?> anos</span>
        </div>
        <div class="detail-item">
            <span class="detail-label">Data de nascimento</span>
            <span class="detail-value"><?php echo h(formatData($funcionario['DataNasc'], 'd/m/Y')); ?></span>
        </div>
        <?php if (esta_logado()): ?>
            <div class="detail-item">
                <span class="detail-label">CPF</span>
                <span class="detail-value"><?php echo h(formatar_cpf($funcionario['CPF'] ?? '') ?: '—'); ?></span>
            </div>
            <div class="detail-item">
                <span class="detail-label">Telefone</span>
                <span class="detail-value"><?php echo h(formatar_telefone($funcionario['Telefone'] ?? '') ?: '—'); ?></span>
            </div>
        <?php endif; ?>
        <div class="detail-item">
            <span class="detail-label">Endereço</span>
            <span class="detail-value"><?php echo h($funcionario['Endereco']); ?></span>
        </div>
    </div>
</div>

<div id="actions" class="row">
    <div class="col-md-12">
        <?php if (esta_logado()): ?>
            <a href="edit.php?id=<?php echo (int) $funcionario['Id']; ?>" class="btn btn-secondary">
                <i class="fa-solid fa-pen-to-square"></i> Editar
            </a>
        <?php endif; ?>
        <a href="index.php" class="btn btn-light">
            <i class="fa-solid fa-arrow-rotate-left"></i> Voltar à lista
        </a>
    </div>
</div>

<?php include FOOTER_TEMPLATE; ?>
