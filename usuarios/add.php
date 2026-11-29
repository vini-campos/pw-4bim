<?php
include "function.php";
add();
include HEADER_TEMPLATE;
?>

<div class="form-page">
<header class="page-heading">
    <div>
        <h2>Novo usuário</h2>
        <p class="page-description">Crie um acesso ao sistema.</p>
    </div>
</header>

<?php exibir_mensagem(); ?>

<form action="add.php" method="post" enctype="multipart/form-data" class="record-form">
    <div class="row">
        <div class="form-group col-md-5">
            <label for="login">Usuário</label>
            <input type="text" class="form-control" id="login" name="usuario[Login_usu]" maxlength="50" required
                autocomplete="off" value="<?php echo h($usuario['Login_usu'] ?? ''); ?>">
        </div>

        <div class="form-group col-md-4">
            <label for="senha">Senha</label>
            <input type="password" class="form-control" id="senha" name="usuario[Senha]" maxlength="72" required
                autocomplete="new-password">
            <small class="form-hint">Mínimo de 6 caracteres.</small>
        </div>

        <div class="form-group col-md-3">
            <label for="perfil">Perfil</label>
            <select class="form-select" id="perfil" name="usuario[Nivel_usu]" required>
                <option value="0" <?php echo (string) ($usuario['Nivel_usu'] ?? '0') === '0' ? 'selected' : ''; ?>>Comum</option>
                <option value="1" <?php echo (string) ($usuario['Nivel_usu'] ?? '0') === '1' ? 'selected' : ''; ?>>Admin</option>
            </select>
        </div>
    </div>

    <div class="row">
        <div class="form-group col-md-6">
            <label for="data_nascimento">Data de nascimento</label>
            <input type="date" class="form-control" id="data_nascimento" name="usuario[DataNasc_usu]"
                max="<?php echo h(data_maxima_nascimento(IDADE_MINIMA_NASCIMENTO)); ?>"
                value="<?php echo h($usuario['DataNasc_usu'] ?? ''); ?>" required>

        </div>
        <div class="form-group col-md-6">
            <label for="cpf_usuario">CPF</label>
            <input type="text" class="form-control cpf-mask" id="cpf_usuario" name="usuario[CPF_usu]"
                inputmode="numeric" maxlength="14" placeholder="000.000.000-00" required
                value="<?php echo h(formatar_cpf($usuario['CPF_usu'] ?? '')); ?>">
        </div>
        <div class="form-group col-md-8">
            <label for="rua">Rua</label>
            <input type="text" class="form-control" id="rua" name="usuario[Rua_usu]" maxlength="120" required
                value="<?php echo h($usuario['Rua_usu'] ?? ''); ?>">
        </div>
        <div class="form-group col-md-4">
            <label for="telefone_usuario">Telefone</label>
            <input type="tel" class="form-control telefone-mask" id="telefone_usuario" name="usuario[Telefone_usu]"
                inputmode="tel" maxlength="15" placeholder="(00) 00000-0000" autocomplete="tel" required
                value="<?php echo h(formatar_telefone($usuario['Telefone_usu'] ?? '')); ?>">
        </div>
    </div>

    <div class="row mt-3">
        <div class="form-group col-md-6">
            <label for="foto">Foto</label>
            <input type="file" class="form-control" id="foto" name="foto"
                accept="image/png, image/jpeg, image/gif, image/webp">
            <small class="form-hint">JPG, PNG, GIF ou WEBP, até 2MB.</small>

            <div id="foto-preview-wrapper" class="image-preview" style="display: none;">
                <img id="foto-preview" src="" alt="Prévia da foto selecionada">
                <span>Prévia da foto selecionada</span>
            </div>
        </div>

    </div>

    <div id="actions" class="row mt-3">
        <div class="col-md-12">
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk"></i> Salvar
            </button>
            <a href="index.php" class="btn btn-light">
                <i class="fa-solid fa-rotate-left"></i> Cancelar
            </a>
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
            wrapper.style.display = 'none';
            preview.src = '';
            return;
        }

        var leitor = new FileReader();
        leitor.onload = function (e) {
            preview.src = e.target.result;
            wrapper.style.display = 'flex';
        };
        leitor.readAsDataURL(arquivo);
    });
</script>

<?php include FOOTER_TEMPLATE; ?>