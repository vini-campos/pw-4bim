<?php
ob_start();

include('../config.php');
include(DBAPI);
include_once('../inc/auth.php');
include_once __DIR__ . '/../inc/validation.php';

const CLIENTES_TABELA = 'Cliente';
const CLIENTES_PK = 'Id_Cli';

$clientes = null;
$cliente = null;
$buscaCliente = '';

/** (00) 00000-0000 ou (00) 0000-0000 */
function formatTelefone($tel)
{
	$d = preg_replace('/\D/', '', (string) $tel);
	if (strlen($d) === 11) {
		return sprintf('(%s) %s-%s', substr($d, 0, 2), substr($d, 2, 5), substr($d, 7));
	}
	if (strlen($d) === 10) {
		return sprintf('(%s) %s-%s', substr($d, 0, 2), substr($d, 2, 4), substr($d, 6));
	}
	return $tel ? $tel : '—';
}

/** 000.000.000-00 */
function formatCpf($cpf)
{
	$d = preg_replace('/\D/', '', (string) $cpf);
	if (strlen($d) !== 11) {
		return $cpf;
	}
	return substr($d, 0, 3) . '.' . substr($d, 3, 3) . '.' . substr($d, 6, 3) . '-' . substr($d, 9, 2);
}

/** Pega só os campos permitidos do formulário */
function dadosCliente($origem)
{
	$dataNascimento = $origem['DataNasc_Cli'] ?? '';
	return [
		'Nome_Cli'     => trim($origem['Nome_Cli'] ?? ''),
		'Tel_Cli'      => preg_replace('/\D/', '', $origem['Tel_Cli'] ?? ''),
		'CPF_Cli'      => preg_replace('/\D/', '', $origem['CPF_Cli'] ?? ''),
		'Email_Cli'    => trim($origem['Email_Cli'] ?? ''),
		'Endereco_Cli' => trim($origem['Endereco_Cli'] ?? ''),
		'DataNasc_Cli' => is_string($dataNascimento) ? trim($dataNascimento) : '',
	];
}

/** Validação dos campos. $idAtual = ID do cliente sendo editado (0 no cadastro) */
function validarCliente($d, $idAtual = 0)
{
	$erros = [];

	if ($d['Nome_Cli'] === '') {
		$erros[] = "O campo Nome é obrigatório.";
	} elseif (mb_strlen($d['Nome_Cli']) > 100) {
		$erros[] = "O Nome aceita no máximo 100 caracteres.";
	}

	if (!validar_data_nascimento($d['DataNasc_Cli'])) {
		$erros[] = "Informe uma data de nascimento válida, que não seja futura.";
	} elseif (!validar_idade_minima($d['DataNasc_Cli'], IDADE_MINIMA_NASCIMENTO)) {
		$erros[] = "O cliente deve ter pelo menos 16 anos completos.";
	}

	if ($d['CPF_Cli'] === '') {
		$erros[] = "O campo CPF é obrigatório.";
	} elseif (!validar_cpf($d['CPF_Cli'])) {
		$erros[] = "CPF inválido.";
	} else {
		$outro = find_by(CLIENTES_TABELA, 'CPF_Cli', formatCpf($d['CPF_Cli']));
		if ($outro && (int) $outro[CLIENTES_PK] !== (int) $idAtual) {
			$erros[] = "Já existe um cliente cadastrado com esse CPF.";
		}
	}

	if ($d['Tel_Cli'] !== '' && !in_array(strlen($d['Tel_Cli']), [10, 11])) {
		$erros[] = "Telefone inválido. Informe DDD + número (10 ou 11 dígitos).";
	}

	if ($d['Email_Cli'] !== '') {
		if (mb_strlen($d['Email_Cli']) > 100) {
			$erros[] = "O E-mail aceita no máximo 100 caracteres.";
		} elseif (!filter_var($d['Email_Cli'], FILTER_VALIDATE_EMAIL)) {
			$erros[] = "E-mail inválido.";
		}
	}

	if (mb_strlen($d['Endereco_Cli']) > 200) {
		$erros[] = "O Endereço aceita no máximo 200 caracteres.";
	}

	return $erros;
}

/** Deixa os dados no formato que vai para o banco (CPF formatado, vazios viram NULL) */
function prepararCliente($d, $foto = null)
{
	return [
		'Nome_Cli'     => $d['Nome_Cli'],
		'Tel_Cli'      => $d['Tel_Cli'] !== '' ? $d['Tel_Cli'] : null,
		'CPF_Cli'      => formatCpf($d['CPF_Cli']),
		'Email_Cli'    => $d['Email_Cli'] !== '' ? $d['Email_Cli'] : null,
		'Endereco_Cli' => $d['Endereco_Cli'] !== '' ? $d['Endereco_Cli'] : null,
		'DataNasc_Cli' => $d['DataNasc_Cli'],
		'Foto_Cli'     => $foto,
	];
}

function fotoClienteUrl($nomeArquivo)
{
	if (empty($nomeArquivo)) {
		return null;
	}
	return BASEURL . 'uploads/clientes/' . rawurlencode(basename($nomeArquivo));
}

function uploadFotoCliente($fotoAtual = null)
{
	if (empty($_FILES['foto']['name']) || $_FILES['foto']['error'] === UPLOAD_ERR_NO_FILE) {
		return $fotoAtual;
	}

	if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
		definir_erro('Não foi possível enviar a foto do cliente.');
		return false;
	}

	$extensao = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
	if (!in_array($extensao, ['jpg', 'jpeg', 'png', 'gif', 'webp'], true)) {
		definir_erro('Formato não permitido. Use JPG, PNG, GIF ou WEBP.');
		return false;
	}
	if ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
		definir_erro('A foto deve ter no máximo 2MB.');
		return false;
	}
	if (@getimagesize($_FILES['foto']['tmp_name']) === false) {
		definir_erro('O arquivo enviado não é uma imagem válida.');
		return false;
	}

	$pasta = ABSPATH . 'uploads/clientes/';
	if (!is_dir($pasta) && !mkdir($pasta, 0755, true) && !is_dir($pasta)) {
		definir_erro('Não foi possível preparar a pasta para salvar a foto.');
		return false;
	}

	$nomeArquivo = bin2hex(random_bytes(8)) . '.' . $extensao;
	if (!move_uploaded_file($_FILES['foto']['tmp_name'], $pasta . $nomeArquivo)) {
		definir_erro('Não foi possível salvar a foto no servidor.');
		return false;
	}

	return $nomeArquivo;
}

function apagarFotoCliente($nomeArquivo)
{
	if (empty($nomeArquivo)) {
		return;
	}
	$caminho = ABSPATH . 'uploads/clientes/' . basename($nomeArquivo);
	if (is_file($caminho)) {
		unlink($caminho);
	}
}

function definir_erro($mensagens)
{
	$_SESSION['message'] = is_array($mensagens) ? implode('<br>', $mensagens) : $mensagens;
	$_SESSION['type'] = "danger";
}

/** Listagem (pública) */
function index()
{
	global $clientes, $buscaCliente;
	$buscaCliente = isset($_GET['busca']) && is_string($_GET['busca']) ? trim($_GET['busca']) : '';
	$clientes = find_all_by_name(CLIENTES_TABELA, 'Nome_Cli', $buscaCliente, 'Nome_Cli');
}

/** Visualização (pública) */
function view($id = null)
{
	global $cliente;

	$id = (int) $id;
	$cliente = $id > 0 ? find(CLIENTES_TABELA, $id, CLIENTES_PK) : null;

	if (!$cliente) {
		$_SESSION['message'] = "Cliente não encontrado.";
		$_SESSION['type'] = "warning";
		header('location: index.php');
		exit;
	}
}

/** Cadastro (exige login) */
function add()
{
	exigir_login();

	if (empty($_POST['cliente'])) {
		return;
	}

	$dados = dadosCliente($_POST['cliente']);
	$erros = validarCliente($dados);
	if ($erros) {
		definir_erro($erros);
		global $cliente;
		$cliente = $dados; // mantém o que foi digitado
		return;
	}

	$foto = uploadFotoCliente();
	if ($foto === false) {
		return;
	}

	if (save(CLIENTES_TABELA, prepararCliente($dados, $foto))) {
		header('location: index.php');
		exit;
	}
	apagarFotoCliente($foto);
}

/** Edição (exige login) */
function edit()
{
	global $cliente;
	exigir_login();

	$id = (int) ($_GET['id'] ?? 0);
	if ($id <= 0) {
		header('location: index.php');
		exit;
	}

	$atual = find(CLIENTES_TABELA, $id, CLIENTES_PK);
	if (!$atual) {
		$_SESSION['message'] = "Cliente não encontrado.";
		$_SESSION['type'] = "warning";
		header('location: index.php');
		exit;
	}

	if (isset($_POST['cliente'])) {
		$dados = dadosCliente($_POST['cliente']);
		$erros = validarCliente($dados, $id);

		if ($erros) {
			definir_erro($erros);
			$cliente = array_merge($atual, $dados);
			return;
		}

		$foto = uploadFotoCliente($atual['Foto_Cli'] ?? null);
		if ($foto === false) {
			$cliente = array_merge($atual, $dados);
			return;
		}

		$fotoMudou = $foto && $foto !== ($atual['Foto_Cli'] ?? null);
		if (update(CLIENTES_TABELA, $id, prepararCliente($dados, $foto), CLIENTES_PK)) {
			if ($fotoMudou) {
				apagarFotoCliente($atual['Foto_Cli'] ?? null);
			}
			header('location: index.php');
			exit;
		}
		if ($fotoMudou) {
			apagarFotoCliente($foto);
		}
		$cliente = array_merge($atual, $dados);
		return;
	}

	$cliente = $atual;
}

/** Exclusão (exige login) */
function delete($id = null)
{
	exigir_login();

	$id = (int) $id;
	if ($id > 0) {
		$atual = find(CLIENTES_TABELA, $id, CLIENTES_PK);
		if ($atual) {
			if (remove(CLIENTES_TABELA, $id, CLIENTES_PK)) {
				apagarFotoCliente($atual['Foto_Cli'] ?? null);
			}
		} else {
			$_SESSION['message'] = "Cliente não encontrado.";
			$_SESSION['type'] = "warning";
		}
	}

	header("location: index.php");
	exit;
}
?>