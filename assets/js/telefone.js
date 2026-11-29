(function () {
  function formatarTelefone(valor) {
    var numeros = valor.replace(/\D/g, '').substring(0, 11);

    if (numeros.length === 0) {
      return '';
    }
    if (numeros.length <= 2) {
      return '(' + numeros;
    }
    if (numeros.length <= 6) {
      return '(' + numeros.substring(0, 2) + ') ' + numeros.substring(2);
    }
    if (numeros.length <= 10) {
      return '(' + numeros.substring(0, 2) + ') ' +
        numeros.substring(2, 6) + '-' + numeros.substring(6);
    }
    return '(' + numeros.substring(0, 2) + ') ' +
      numeros.substring(2, 7) + '-' + numeros.substring(7);
  }

  document.querySelectorAll('.telefone-mask').forEach(function (campo) {
    campo.value = formatarTelefone(campo.value);
    campo.addEventListener('input', function () {
      campo.value = formatarTelefone(campo.value);
    });
  });
})();
