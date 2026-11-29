<?php
include 'function.php';
edit();
include HEADER_TEMPLATE;
?>

<div class="form-page">
<header class="page-heading">
    <div>
        <h2>Editar funcionário</h2>
        <p class="page-description">Atualize as informações de <?php echo h($funcionario['Nome']); ?>.</p>
    </div>
</header>

<?php exibir_mensagem(); ?>

<form action="edit.php?id=<?php echo (int) $funcionario['Id']; ?>" method="post" enctype="multipart/form-data" class="record-form">
    <div class="row">
        <div class="form-group col-md-8">
            <label for="nome">Nome completo</label>
            <input type="text" class="form-control" id="nome" name="funcionario[Nome]" maxlength="50" required
                value="<?php echo h($funcionario['Nome']); ?>">
        </div>
        <div class="form-group col-md-4">
            <label for="data-nasc">Data de nascimento</label>
            <input type="date" class="form-control" id="data-nasc" name="funcionario[DataNasc]"
                max="<?php echo h(data_maxima_nascimento(IDADE_MINIMA_NASCIMENTO)); ?>" required
                value="<?php echo h(formatData($funcionario['DataNasc'], 'Y-m-d')); ?>">
        </div>
        <div class="form-group col-md-12">
            <label for="endereco">Endereço</label>
            <input type="text" class="form-control" id="endereco" name="funcionario[Endereco]" maxlength="50" required
                value="<?php echo h($funcionario['Endereco']); ?>">
        </div>
        <div class="form-group col-md-6">
            <label for="cpf-funcionario">CPF</label>
            <input type="text" class="form-control cpf-mask" id="cpf-funcionario" name="funcionario[CPF]"
                inputmode="numeric" maxlength="14" placeholder="000.000.000-00" required
                value="<?php echo h(formatar_cpf($funcionario['CPF'] ?? '')); ?>">
        </div>
        <div class="form-group col-md-6">
            <label for="telefone-funcionario">Telefone</label>
            <input type="tel" class="form-control telefone-mask" id="telefone-funcionario" name="funcionario[Telefone]"
                inputmode="tel" maxlength="15" placeholder="(00) 00000-0000" autocomplete="tel" required
                value="<?php echo h(formatar_telefone($funcionario['Telefone'] ?? '')); ?>">
        </div>
    </div>

    <div class="form-group col-md-6">
        <label for="foto">Alterar foto</label>
        <input type="file" class="form-control" id="foto" name="foto" accept="image/png, image/jpeg, image/gif, image/webp">
        <small class="form-hint">JPG, PNG, GIF ou WEBP, até 2MB.</small>
        <div class="image-preview">
            <?php if (!empty($funcionario['Foto'])): ?>
                <img src="<?php echo h(BASEURL . 'uploads/funcionarios/' . rawurlencode(basename($funcionario['Foto']))); ?>"
                    alt="Foto atual de <?php echo h($funcionario['Nome']); ?>">
                <span>Foto atual</span>
            <?php else: ?>
                <span class="employee-thumb employee-placeholder" style="width:64px;height:64px;flex:0 0 64px;" aria-hidden="true"><i class="fa-solid fa-user"></i></span>
                <span>Sem foto cadastrada</span>
            <?php endif; ?>
        </div>
        <div id="foto-preview-wrapper" class="image-preview" hidden>
            <img id="foto-preview" src="" alt="Prévia da nova foto selecionada">
            <span>Prévia da nova foto</span>
        </div>
    </div>

    <div id="actions" class="row">
        <div class="col-md-12">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Salvar alterações</button>
            <a href="index.php" class="btn btn-light"><i class="fa-solid fa-arrow-left"></i> Cancelar</a>
        </div>
    </div>
</form>
</div>

<script>
    document.getElementById('foto').addEventListener('change', function (event) {
        var wrapper = document.getElementById('foto-preview-wrapper');
        var preview = document.getElementById('foto-preview');
        var arquivo = event.target.files[0];
        if (!arquivo) {
            wrapper.hidden = true;
            preview.src = '';
            return;
        }
        var leitor = new FileReader();
        leitor.onload = function (e) {
            preview.src = e.target.result;
            wrapper.hidden = false;
        };
        leitor.readAsDataURL(arquivo);
    });
</script>

<?php include FOOTER_TEMPLATE; ?>