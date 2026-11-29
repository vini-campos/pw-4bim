<?php
ob_start();

include('../config.php');
include(DBAPI);
include_once('../inc/auth.php');
include_once('../inc/upload.php');
include_once __DIR__ . '/../inc/validation.php';

const USUARIOS_TABELA = 'Usuarios';
const USUARIOS_PK = 'Id_Usu';

$usuarios = null;
$usuario = null;
$buscaUsuario = '';

function definir_erro($mensagens)
{
	$_SESSION['message'] = is_array($mensagens) ? implode('<br>', $mensagens) : $mensagens;
	$_SESSION['type'] = 'danger';
}

function nomePerfilUsuario($nivel)
{
	return (string) $nivel === '1' ? 'Admin' : ((string) $nivel === '0' ? 'Comum' : '—');
}

function dadosUsuario($origem)
{
	$dataNascimento = $origem['DataNasc_usu'] ?? '';
	$cpf = $origem['CPF_usu'] ?? '';
	$rua = $origem['Rua_usu'] ?? '';
	$telefone = $origem['Telefone_usu'] ?? '';

	return [
		'Login_usu' => trim($origem['Login_usu'] ?? ''),
		'Ativo_usu' => !empty($origem['Ativo_usu']) ? 1 : 0,
		'Senha' => (string) ($origem['Senha'] ?? ''),
		'Nivel_usu' => isset($origem['Nivel_usu']) ? (string) $origem['Nivel_usu'] : null,
		'DataNasc_usu' => is_string($dataNascimento) ? trim($dataNascimento) : '',
		'CPF_usu' => preg_replace('/\D/', '', is_string($cpf) ? $cpf : ''),
		'CPF_EntradaValida' => is_string($cpf) && preg_match('/^[0-9.\-\s]*$/', $cpf) === 1,
		'Rua_usu' => is_string($rua) ? trim($rua) : '',
		'Telefone_usu' => is_string($telefone) ? preg_replace('/\D/', '', $telefone) : '',
		'Telefone_EntradaValida' => is_string($telefone) && validar_telefone($telefone),
	];
}

function validarUsuario($dados, $idAtual = 0)
{
	$erros = [];

	if ($dados['Login_usu'] === '') {
		$erros[] = 'O campo Usuário é obrigatório.';
	} elseif (strlen($dados['Login_usu']) < 3 || strlen($dados['Login_usu']) > 50) {
		$erros[] = 'O Usuário deve ter de 3 a 50 caracteres.';
	} elseif (!preg_match('/^[\p{L}\p{M}0-9._ -]+$/u', $dados['Login_usu'])) {
    	$erros[] = 'O Usuário aceita letras, acentos, números, espaços, ponto, hífen e sublinhado.';
    } else {
		$outro = find_by(USUARIOS_TABELA, 'Login_usu', $dados['Login_usu']);
		if ($outro && (int) $outro[USUARIOS_PK] !== (int) $idAtual) {
			$erros[] = 'Já existe um usuário com esse login.';
		}
	}

	if (isset($dados['Nivel_usu']) && !in_array($dados['Nivel_usu'], ['0', '1'], true)) {
		$erros[] = 'Perfil inválido.';
	}

	if (!validar_data_nascimento($dados['DataNasc_usu'])) {
		$erros[] = 'Informe uma data de nascimento válida, que não seja futura.';
	} elseif (!validar_idade_minima($dados['DataNasc_usu'], IDADE_MINIMA_NASCIMENTO)) {
		$erros[] = 'O usuário deve ter pelo menos 16 anos completos.';
	}

	if (empty($dados['CPF_EntradaValida'])) {
		$erros[] = 'Informe o CPF apenas com números, pontos e hífen.';
	} elseif ($dados['CPF_usu'] === '') {
		$erros[] = 'O campo CPF é obrigatório.';
	} elseif (!validar_cpf($dados['CPF_usu'])) {
		$erros[] = 'CPF inválido.';
	} else {
		$outro = find_by(USUARIOS_TABELA, 'CPF_usu', $dados['CPF_usu']);
		if ($outro && (int) $outro[USUARIOS_PK] !== (int) $idAtual) {
			$erros[] = 'Já existe um usuário cadastrado com esse CPF.';
		}
	}

	if ($dados['Rua_usu'] === '') {
		$erros[] = 'O campo Rua é obrigatório.';
	} elseif (mb_strlen($dados['Rua_usu']) > 120) {
		$erros[] = 'A Rua aceita no máximo 120 caracteres.';
	}
	if (empty($dados['Telefone_EntradaValida'])) {
		$erros[] = 'Informe um telefone válido com DDD e 10 ou 11 dígitos.';
	}

	if ((int) $idAtual === 0 && $dados['Senha'] === '') {
		$erros[] = 'O campo Senha é obrigatório.';
	}
	if ($dados['Senha'] !== '') {
		if (strlen($dados['Senha']) < 6) {
			$erros[] = 'A senha deve ter pelo menos 6 caracteres.';
		} elseif (strlen($dados['Senha']) > 72) {
			$erros[] = 'A senha aceita no máximo 72 caracteres.';
		}
	}

	return $erros;
}

function index()
{
	global $usuarios, $buscaUsuario;
	exigir_admin();
	$buscaUsuario = isset($_GET['busca']) && is_string($_GET['busca']) ? trim($_GET['busca']) : '';
	$usuarios = find_all_by_name(USUARIOS_TABELA, 'Login_usu', $buscaUsuario, 'Login_usu');
}

function view($id = null)
{
	global $usuario;
	exigir_admin();

	$id = (int) $id;
	$usuario = $id > 0 ? find(USUARIOS_TABELA, $id, USUARIOS_PK) : null;
	if (!$usuario) {
		$_SESSION['message'] = 'Usuário não encontrado.';
		$_SESSION['type'] = 'warning';
		header('Location: index.php');
		exit;
	}
}

function add()
{
	global $usuario;
	exigir_admin();

	if (empty($_POST['usuario'])) {
		return;
	}

	$dados = dadosUsuario($_POST['usuario']);
	if ($dados['Nivel_usu'] === null) {
		$dados['Nivel_usu'] = '0';
	}
	$usuario = $dados;
	$erros = validarUsuario($dados);
	if ($erros) {
		definir_erro($erros);
		return;
	}

	$foto = upload_foto_usuario();
	if ($foto === false) {
		return;
	}

	$registro = [
		'Login_usu' => $dados['Login_usu'],
		'Senha_usu' => password_hash($dados['Senha'], PASSWORD_DEFAULT),
		'Nivel_usu' => $dados['Nivel_usu'],
		'Ativo_usu' => 1,
		'DataNasc_usu' => $dados['DataNasc_usu'],
		'CPF_usu' => $dados['CPF_usu'],
		'Rua_usu' => $dados['Rua_usu'],
		'Telefone_usu' => $dados['Telefone_usu'],
	];
	if ($foto) {
		$registro['Foto_usu'] = $foto;
	}

	if (save(USUARIOS_TABELA, $registro)) {
		header('Location: index.php');
		exit;
	}
	apagar_foto_usuario($foto);
}

function edit()
{
	global $usuario;
	exigir_admin();

	$id = (int) ($_GET['id'] ?? 0);
	if ($id <= 0) {
		header('Location: index.php');
		exit;
	}

	$atual = find(USUARIOS_TABELA, $id, USUARIOS_PK);
	if (!$atual) {
		$_SESSION['message'] = 'Usuário não encontrado.';
		$_SESSION['type'] = 'warning';
		header('Location: index.php');
		exit;
	}

	$ehEu = $id === (int) $_SESSION['usuario']['id'];
	if (isset($_POST['usuario'])) {
		$dados = dadosUsuario($_POST['usuario']);
		if ($ehEu) {
			$dados['Ativo_usu'] = 1;
		}
		// o próprio usuário não muda o seu perfil; sem valor enviado, mantém o atual
		if ($ehEu || $dados['Nivel_usu'] === null) {
			$dados['Nivel_usu'] = (string) $atual['Nivel_usu'];
		}

		$erros = validarUsuario($dados, $id);
		if ($erros) {
			definir_erro($erros);
			$usuario = array_merge($atual, $dados);
			return;
		}

		$foto = upload_foto_usuario($atual['Foto_usu'] ?? null);
		if ($foto === false) {
			$usuario = array_merge($atual, $dados);
			return;
		}

		$registro = [
			'Login_usu' => $dados['Login_usu'],
			'Nivel_usu' => $dados['Nivel_usu'],
			'Ativo_usu' => $dados['Ativo_usu'],
			'DataNasc_usu' => $dados['DataNasc_usu'],
			'CPF_usu' => $dados['CPF_usu'],
			'Rua_usu' => $dados['Rua_usu'],
			'Telefone_usu' => $dados['Telefone_usu'],
		];
		if ($dados['Senha'] !== '') {
			$registro['Senha_usu'] = password_hash($dados['Senha'], PASSWORD_DEFAULT);
		}
		if ($foto) {
			$registro['Foto_usu'] = $foto;
		}

		$fotoMudou = $foto && $foto !== ($atual['Foto_usu'] ?? null);
		if (update(USUARIOS_TABELA, $id, $registro, USUARIOS_PK)) {
			if ($fotoMudou) {
				apagar_foto_usuario($atual['Foto_usu'] ?? null);
			}
			if ($ehEu) {
				$_SESSION['usuario']['login'] = $dados['Login_usu'];
				$_SESSION['usuario']['foto'] = $foto;
				$_SESSION['usuario']['data_nascimento'] = $dados['DataNasc_usu'];
				$_SESSION['usuario']['cpf'] = $dados['CPF_usu'] !== '' ? formatar_cpf($dados['CPF_usu']) : null;
				$_SESSION['usuario']['rua'] = $dados['Rua_usu'];
				$_SESSION['usuario']['telefone'] = formatar_telefone($dados['Telefone_usu']);
			}
			header('Location: index.php');
			exit;
		}

		if ($fotoMudou) {
			apagar_foto_usuario($foto);
		}
		$usuario = array_merge($atual, $dados);
		return;
	}

	$usuario = $atual;
}

function delete($id = null)
{
	exigir_admin();

	$id = (int) $id;
	if ($id > 0) {
		if ($id === (int) $_SESSION['usuario']['id']) {
			definir_erro('Você não pode excluir a sua própria conta.');
		} else {
			$atual = find(USUARIOS_TABELA, $id, USUARIOS_PK);
			if ($atual) {
				if (remove(USUARIOS_TABELA, $id, USUARIOS_PK)) {
					apagar_foto_usuario($atual['Foto_usu'] ?? null);
				}
			} else {
				$_SESSION['message'] = 'Usuário não encontrado.';
				$_SESSION['type'] = 'warning';
			}
		}
	}

	header('Location: index.php');
	exit;
}
?>
