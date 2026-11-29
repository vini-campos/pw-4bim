<?php
include "function.php";
edit();
include HEADER_TEMPLATE;
?>

<div class="form-page">
    <header class="page-heading">
        <div>
            <h2>Atualizar cliente</h2>
            <p class="page-description">Altere os dados do cliente e salve.</p>
        </div>
    </header>

    <?php exibir_mensagem(); ?>

    <form action="edit.php?id=<?php echo (int) $cliente['Id_Cli']; ?>" method="post" enctype="multipart/form-data" class="record-form">

        <div class="row">
            <div class="form-group col-md-8">
                <label for="nome">Nome</label>
                <input type="text" class="form-control" id="nome"
                    name="cliente[Nome_Cli]" maxlength="100" required
                    value="<?php echo h($cliente['Nome_Cli']); ?>">
            </div>

            <div class="form-group col-md-4">
                <label for="cpf_cnpj">CPF</label>
                <input type="text" class="form-control" id="cpf_cnpj"
                    name="cliente[CPF_Cli]" maxlength="14"
                    placeholder="000.000.000-00" required
                    value="<?php echo h(formatCpf($cliente['CPF_Cli'])); ?>">
            </div>
        </div>

        <div class="row">
            <div class="form-group col-md-6">
                <label for="data_nascimento">Data de nascimento</label>
                <input type="date" class="form-control" id="data_nascimento" name="cliente[DataNasc_Cli]"
                    max="<?php echo h(data_maxima_nascimento(IDADE_MINIMA_NASCIMENTO)); ?>" required
                    value="<?php echo h($cliente['DataNasc_Cli'] ?? ''); ?>">
            </div>
            <div class="form-group col-md-4">
                <label for="phone">Telefone</label>
                <input type="text" class="form-control" id="phone"
                    name="cliente[Tel_Cli]" maxlength="15"
                    placeholder="(00) 00000-0000"
                    inputmode="numeric"
                    value="<?php echo h($cliente['Tel_Cli']); ?>">
            </div>
        </div>

        <div class="row">
            <div class="form-group col-md-8">
                <label for="email">E-mail</label>
                <input type="email" class="form-control" id="email"
                    name="cliente[Email_Cli]" maxlength="100"
                    value="<?php echo h($cliente['Email_Cli']); ?>">
            </div>
        </div>

        <div class="row">
            <div class="form-group col-md-12">
                <label for="endereco">Endereço</label>
                <input type="text" class="form-control" id="endereco"
                    name="cliente[Endereco_Cli]" maxlength="200"
                    value="<?php echo h($cliente['Endereco_Cli']); ?>">
            </div>
        </div>

        <div class="form-group col-md-6">
                <label for="foto-cliente">Alterar foto</label>
                <input type="file" class="form-control" id="foto-cliente" name="foto"
                    accept="image/png, image/jpeg, image/gif, image/webp">
                <small class="form-hint">JPG, PNG, GIF ou WEBP, até 2MB.</small>
                <?php $fotoAtual = fotoClienteUrl($cliente['Foto_Cli'] ?? null); ?>
                <div class="image-preview">
                    <?php if ($fotoAtual): ?>
                        <img src="<?php echo h($fotoAtual); ?>" alt="Foto atual de <?php echo h($cliente['Nome_Cli']); ?>">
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
document.addEventListener('DOMContentLoaded', function () {

    const telefone = document.getElementById('phone');

    function formatarTelefone(valor) {

        let numeros = valor.replace(/\D/g, '').substring(0, 11);

        if (numeros.length === 0) {
            return '';
        }

        if (numeros.length <= 2) {
            return '(' + numeros;
        }

        if (numeros.length <= 6) {
            return '(' + numeros.substring(0, 2) + ') ' +
                   numeros.substring(2);
        }

        if (numeros.length <= 10) {
            return '(' + numeros.substring(0, 2) + ') ' +
                   numeros.substring(2, 6) + '-' +
                   numeros.substring(6);
        }

        return '(' + numeros.substring(0, 2) + ') ' +
               numeros.substring(2, 7) + '-' +
               numeros.substring(7);
    }

    // Formata enquanto o usuário digita
    telefone.addEventListener('input', function () {
        this.value = formatarTelefone(this.value);
    });

    // Formata o telefone já cadastrado ao abrir a edição
    telefone.value = formatarTelefone(telefone.value);

});
</script>

<script>
document.getElementById('foto-cliente').addEventListener('change', function (event) {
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