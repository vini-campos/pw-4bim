<?php

const IDADE_MINIMA_NASCIMENTO = 16;

function validar_cpf($cpf)
{
	$cpf = (string) $cpf;
	if (!preg_match('/^[0-9.\-\s]*$/', $cpf)) {
		return false;
	}
	$cpf = preg_replace('/\D/', '', $cpf);

	if (strlen($cpf) !== 11 || preg_match('/^(\d)\1{10}$/', $cpf)) {
		return false;
	}

	for ($t = 9; $t < 11; $t++) {
		$soma = 0;
		for ($c = 0; $c < $t; $c++) {
			$soma += $cpf[$c] * (($t + 1) - $c);
		}
		$digito = ((10 * $soma) % 11) % 10;
		if ($cpf[$c] != $digito) {
			return false;
		}
	}
	return true;
}

function formatar_cpf($cpf)
{
	$cpf = preg_replace('/\D/', '', (string) $cpf);
	if (strlen($cpf) !== 11) {
		return $cpf;
	}
	return substr($cpf, 0, 3) . '.' . substr($cpf, 3, 3) . '.' . substr($cpf, 6, 3) . '-' . substr($cpf, 9, 2);
}

function validar_telefone($telefone)
{
	$telefone = (string) $telefone;
	if (strlen($telefone) > 20 || !preg_match('/^[0-9()+\-\s]*$/', $telefone)) {
		return false;
	}

	return in_array(strlen(preg_replace('/\D/', '', $telefone)), [10, 11], true);
}

function formatar_telefone($telefone)
{
	$digitos = preg_replace('/\D/', '', (string) $telefone);
	if (strlen($digitos) === 11) {
		return sprintf('(%s) %s-%s', substr($digitos, 0, 2), substr($digitos, 2, 5), substr($digitos, 7));
	}
	if (strlen($digitos) === 10) {
		return sprintf('(%s) %s-%s', substr($digitos, 0, 2), substr($digitos, 2, 4), substr($digitos, 6));
	}
	return (string) $telefone;
}

function validar_data_nascimento($data)
{
	if ($data === '') {
		return false;
	}

	$nascimento = DateTimeImmutable::createFromFormat('!Y-m-d', $data);
	$erros = DateTimeImmutable::getLastErrors();
	$hoje = new DateTimeImmutable('today', new DateTimeZone('America/Sao_Paulo'));

	return $nascimento !== false
		&& (!$erros || !$erros['warning_count'] && !$erros['error_count'])
		&& $nascimento->format('Y-m-d') === $data
		&& $nascimento <= $hoje;
}

function data_maxima_nascimento($idadeMinima)
{
	$hoje = new DateTimeImmutable('today', new DateTimeZone('America/Sao_Paulo'));
	return $hoje->modify('-' . (int) $idadeMinima . ' years')->format('Y-m-d');
}

function validar_idade_minima($data, $idadeMinima)
{
	if ((int) $idadeMinima < 0 || !validar_data_nascimento($data)) {
		return false;
	}

	$nascimento = DateTimeImmutable::createFromFormat('!Y-m-d', $data);
	$limite = DateTimeImmutable::createFromFormat('!Y-m-d', data_maxima_nascimento($idadeMinima));
	return $nascimento !== false && $limite !== false && $nascimento <= $limite;
}

function formatar_data_nascimento($data)
{
	if ($data === '' || $data === null) {
		return '—';
	}

	$nascimento = DateTimeImmutable::createFromFormat('!Y-m-d', $data);
	return $nascimento ? $nascimento->format('d/m/Y') : '—';
}
