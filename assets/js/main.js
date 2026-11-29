/**
 * Passa os dados do cliente para o Modal, e atualiza o link para exclusão
 */
$('#delete-modal').on('show.bs.modal', function (event) {

  var button = $(event.relatedTarget);
  var id = button.data('customer');
  var rotulo = button.data('rotulo') || 'Item';
  var nome = (button.data('nome') || '').toString().trim();

  var modal = $(this);
  modal.find('.modal-title').text(nome ? 'Excluir ' + rotulo + ': ' + nome : 'Excluir ' + rotulo + ' #' + id);
  modal.find('.modal-body').text('Deseja realmente excluir este ' + rotulo.toLowerCase() + '?');
  modal.find('#confirm').attr('href', 'delete.php?id=' + id);
})
/**
 * Máscara de CPF (000.000.000-00) / CNPJ (00.000.000/0000-00),
 * aplicada conforme a quantidade de dígitos digitados.
 */
function maskCpfCnpj(valor) {
  valor = valor.replace(/\D/g, '').slice(0, 14);

  if (valor.length <= 11) {
    valor = valor.replace(/(\d{3})(\d)/, '$1.$2');
    valor = valor.replace(/(\d{3})(\d)/, '$1.$2');
    valor = valor.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
  } else {
    valor = valor.replace(/(\d{2})(\d)/, '$1.$2');
    valor = valor.replace(/(\d{3})(\d)/, '$1.$2');
    valor = valor.replace(/(\d{3})(\d)/, '$1/$2');
    valor = valor.replace(/(\d{4})(\d{1,2})$/, '$1-$2');
  }

  return valor;
}

/**
 * Aplica a máscara de CPF/CNPJ em tempo real
 */
$('#cpf_cnpj').on('input', function () {
  $(this).val(maskCpfCnpj($(this).val()));
});
$('.cpf-mask').on('input', function () {
  $(this).val(maskCpfCnpj($(this).val()));
});

/**
 * Bloqueia letras/símbolos em campos que só podem ter número
 * (CEP, Telefone, Celular, Inscrição Estadual)
 */
$('#zip_code, #phone, #mobile, #ie').on('input', function () {
  $(this).val($(this).val().replace(/\D/g, ''));
});

var sidebar = document.querySelector('.sidebar-nav');
var sidebarToggle = document.querySelector('.sidebar-toggle');
if (sidebar && sidebarToggle) {
  sidebarToggle.addEventListener('click', function () {
    var expanded = sidebar.classList.toggle('is-expanded');
    sidebarToggle.setAttribute('aria-expanded', String(expanded));
    sidebarToggle.setAttribute('aria-label', expanded ? 'Recolher menu' : 'Expandir menu');
    if (!expanded) {
      sidebarToggle.blur();
    }
  });
}

/**
 * Ao carregar a página (ex.: tela de edição), formata o que já
 * estiver preenchido, sem exigir que o usuário digite de novo.
 */
$(function () {
  $('#cpf_cnpj').trigger('input');
  $('.cpf-mask').trigger('input');
  $('#zip_code, #phone, #mobile, #ie').trigger('input');
});