<?php
include 'function.php';
add();
include HEADER_TEMPLATE;
?>

<div class="form-page">
<header class="page-heading">
    <div>
        <h2>Novo funcionário</h2>
        <p class="page-description">Preencha as informações para adicionar alguém à equipe.</p>
    </div>
</header>

<?php exibir_mensagem(); ?>

<form action="add.php" method="post" enctype="multipart/form-data" class="record-form">
    <div class="row">
        <div class="form-group col-md-8">
            <label for="nome">Nome completo</label>
            <input type="text" class="form-control" id="nome" name="funcionario[Nome]" maxlength="50" required
                value="<?php echo h($funcionario['Nome'] ?? ''); ?>">
        </div>
        <div class="form-group col-md-4">
            <label for="data-nasc">Data de nascimento</label>
            <input type="date" class="form-control" id="data-nasc" name="funcionario[DataNasc]"
                max="<?php echo h(data_maxima_nascimento(IDADE_MINIMA_NASCIMENTO)); ?>" required
                value="<?php echo h($funcionario['DataNasc'] ?? ''); ?>">
            <small class="form-hint" id="idade-texto"></small>
        </div>
        <div class="form-group col-md-12">
            <label for="endereco">Endereço</label>
            <input type="text" class="form-control" id="endereco" name="funcionario[Endereco]" maxlength="50" required
                value="<?php echo h($funcionario['Endereco'] ?? ''); ?>">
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
        <div class="form-group col-md-6">
            <label for="foto">Foto</label>
            <input type="file" class="form-control" id="foto" name="foto" accept="image/png, image/jpeg, image/gif, image/webp">
            <small class="form-hint">JPG, PNG, GIF ou WEBP, até 2MB.</small>
            <div id="foto-preview-wrapper" class="image-preview" hidden>
                <img id="foto-preview" src="" alt="Prévia da foto selecionada">
                <span>Prévia da foto</span>
            </div>
        </div>
    </div>

    <div id="actions" class="row">
        <div class="col-md-12">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Salvar funcionário</button>
            <a href="index.php" class="btn btn-light"><i class="fa-solid fa-arrow-left"></i> Cancelar</a>
        </div>
    </div>
</form>
</div>

<script>
    // Mostra a idade calculada só como visualização; o servidor recalcula ao salvar
    function calcularIdade(valor) {
        if (!valor) return '';
        var partes = valor.split('-');
        var ano = parseInt(partes[0], 10);
        var mes = parseInt(partes[1], 10);
        var dia = parseInt(partes[2], 10);
        var hoje = new Date();
        var idade = hoje.getFullYear() - ano;
        var jaFezAniversario = (hoje.getMonth() + 1 > mes) ||
            (hoje.getMonth() + 1 === mes && hoje.getDate() >= dia);
        if (!jaFezAniversario) idade--;
        return idade >= 0 ? idade : '';
    }

    function atualizarIdade() {
        var idade = calcularIdade(document.getElementById('data-nasc').value);
        document.getElementById('idade-texto').textContent =
            idade === '' ? '' : 'Idade: ' + idade + (idade === 1 ? ' ano' : ' anos');
    }

    document.getElementById('data-nasc').addEventListener('input', atualizarIdade);
    atualizarIdade();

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