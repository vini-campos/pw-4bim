<?php
include 'config.php';
include DBAPI;
include_once ABSPATH . 'inc/auth.php';
include_once ABSPATH . 'inc/validation.php';

if (esta_logado()) {
	header('Location: ' . BASEURL . 'index.php');
	exit;
}

if (empty($_SESSION['csrf_cadastro'])) {
	$_SESSION['csrf_cadastro'] = bin2hex(random_bytes(32));
}

$erro = null;
$loginDigitado = '';
$dadosPessoais = [
	'DataNasc_usu' => '',
	'CPF_usu' => '',
	'Rua_usu' => '',
	'Telefone_usu' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$loginDigitado = trim($_POST['login'] ?? '');
	$senha = $_POST['senha'] ?? '';
	$confirmacao = $_POST['confirmacao'] ?? '';
	$token = $_POST['csrf'] ?? '';
	$dataNascimento = $_POST['DataNasc_usu'] ?? '';
	$cpf = $_POST['CPF_usu'] ?? '';
	$rua = $_POST['Rua_usu'] ?? '';
	$telefone = $_POST['Telefone_usu'] ?? '';
	$dadosPessoais = [
		'DataNasc_usu' => is_string($dataNascimento) ? trim($dataNascimento) : '',
		'CPF_usu' => preg_replace('/\D/', '', is_string($cpf) ? $cpf : ''),
		'CPF_EntradaValida' => is_string($cpf) && preg_match('/^[0-9.\-\s]*$/', $cpf) === 1,
		'Rua_usu' => is_string($rua) ? trim($rua) : '',
		'Telefone_usu' => is_string($telefone) ? preg_replace('/\D/', '', $telefone) : '',
		'Telefone_EntradaValida' => is_string($telefone) && validar_telefone($telefone),
	];

	if (!hash_equals($_SESSION['csrf_cadastro'], $token)) {
		$erro = 'Sessão expirada. Atualize a página e tente novamente.';
	} elseif (!preg_match('/^[A-Za-z0-9._ -]{3,50}$/', $loginDigitado)) {
		$erro = 'O usuário deve ter de 3 a 50 caracteres: letras, números, espaços, ponto, hífen ou sublinhado.';
	} elseif (strlen($senha) < 6 || strlen($senha) > 72) {
		$erro = 'A senha deve ter entre 6 e 72 caracteres.';
	} elseif ($senha !== $confirmacao) {
		$erro = 'As senhas informadas não coincidem.';
	} elseif (!validar_data_nascimento($dadosPessoais['DataNasc_usu'])) {
		$erro = 'Informe uma data de nascimento válida, que não seja futura.';
	} elseif (!validar_idade_minima($dadosPessoais['DataNasc_usu'], IDADE_MINIMA_NASCIMENTO)) {
		$erro = 'O usuário deve ter pelo menos 16 anos completos.';
	} elseif (empty($dadosPessoais['CPF_EntradaValida'])) {
		$erro = 'Informe o CPF apenas com números, pontos e hífen.';
	} elseif ($dadosPessoais['CPF_usu'] === '') {
		$erro = 'O campo CPF é obrigatório.';
	} elseif (!validar_cpf($dadosPessoais['CPF_usu'])) {
		$erro = 'CPF inválido.';
	} elseif ($dadosPessoais['Rua_usu'] === '') {
		$erro = 'O campo Rua é obrigatório.';
	} elseif (mb_strlen($dadosPessoais['Rua_usu']) > 120) {
		$erro = 'A rua aceita até 120 caracteres.';
	} elseif (empty($dadosPessoais['Telefone_EntradaValida'])) {
		$erro = 'Informe um telefone válido com DDD e 10 ou 11 dígitos.';
	} elseif ($dadosPessoais['CPF_usu'] !== '' && find_by('Usuarios', 'CPF_usu', $dadosPessoais['CPF_usu'])) {
		$erro = 'Já existe um usuário cadastrado com esse CPF.';
	} else {
		$db = null;
		$stmt = null;

		try {
			$db = open_database();
			$hash = password_hash($senha, PASSWORD_DEFAULT);
			$stmt = $db->prepare(
				"INSERT INTO Usuarios
					(Login_usu, Senha_usu, Nivel_usu, Ativo_usu, DataNasc_usu, CPF_usu, Rua_usu, Telefone_usu)
				VALUES (?, ?, '0', 1, ?, ?, ?, ?)"
			);
			$dataNascimento = $dadosPessoais['DataNasc_usu'];
			$cpf = $dadosPessoais['CPF_usu'];
			$rua = $dadosPessoais['Rua_usu'];
			$telefone = $dadosPessoais['Telefone_usu'];
			$stmt->bind_param('ssssss', $loginDigitado, $hash, $dataNascimento, $cpf, $rua, $telefone);
			$stmt->execute();

			$idUsuario = $stmt->insert_id;
			$stmt->close();
			$stmt = null;

			session_regenerate_id(true);
			unset($_SESSION['visitante']);
			$_SESSION['csrf_cadastro'] = bin2hex(random_bytes(32));
			$_SESSION['usuario'] = [
				'id'     => (int) $idUsuario,
				'login'  => $loginDigitado,
				'perfil' => 'Comum',
				'foto'   => null,
				'data_nascimento' => $dadosPessoais['DataNasc_usu'],
				'cpf' => $cpf !== null ? formatar_cpf($cpf) : null,
				'rua' => $dadosPessoais['Rua_usu'],
				'telefone' => formatar_telefone($dadosPessoais['Telefone_usu']),
			];
			$_SESSION['message'] = 'Cadastro realizado. Você já está conectado.';
			$_SESSION['type'] = 'success';
			header('Location: ' . BASEURL . 'index.php');
			exit;
		} catch (mysqli_sql_exception $e) {
			if ((int) $e->getCode() === 1062) {
				$erro = 'Esse nome de usuário ou CPF já está em uso.';
			} else {
				error_log($e->getMessage());
				$erro = 'Não foi possível concluir o cadastro agora. Tente novamente.';
			}
		} catch (Exception $e) {
			error_log($e->getMessage());
			$erro = 'Não foi possível acessar o sistema agora. Tente novamente.';
		} finally {
			if ($stmt instanceof mysqli_stmt) {
				$stmt->close();
			}
			if ($db instanceof mysqli) {
				$db->close();
			}
		}
	}
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
	<meta charset="utf-8">
	<title>Criar acesso | Gerenciador</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
	<link rel="icon" href="<?php echo BASEURL; ?>assets/img/favicon.jpeg" type="image/jpeg">

	<link rel="stylesheet" href="<?php echo BASEURL; ?>assets/css/bootstrap.min.css">
	<link rel="stylesheet" href="<?php echo BASEURL; ?>assets/css/all.min.css">
	<link rel="stylesheet" href="<?php echo BASEURL; ?>assets/css/style.css?v=11">
	<link rel="stylesheet" href="<?php echo BASEURL; ?>assets/css/login.css?v=5">
</head>

<body class="auth-body">
	<div class="auth auth-register">

		<a class="auth-brand" href="<?php echo BASEURL; ?>index.php">Gerenciador</a>

		<div class="auth-card">
			<h1>Criar acesso</h1>
			<p class="auth-sub">Cadastre-se para acessar como funcionário.</p>

			<?php if ($erro): ?>
				<div class="alert alert-danger" role="alert"><?php echo htmlspecialchars($erro, ENT_QUOTES, 'UTF-8'); ?></div>
			<?php endif; ?>

			<form action="cadastro.php" method="post" class="registration-form">
				<input type="hidden" name="csrf" value="<?php echo htmlspecialchars($_SESSION['csrf_cadastro'], ENT_QUOTES, 'UTF-8'); ?>">

				<div class="form-group">
					<label for="login">Usuário</label>
					<input type="text" class="form-control" id="login" name="login" minlength="3" maxlength="50"
						pattern="[A-Za-z0-9._ -]+" autocomplete="username" required autofocus
						value="<?php echo htmlspecialchars($loginDigitado, ENT_QUOTES, 'UTF-8'); ?>">
				</div>

				<div class="form-group">
					<label for="senha">Senha</label>
					<input type="password" class="form-control" id="senha" name="senha" minlength="6" maxlength="72"
						autocomplete="new-password" required>
				</div>

				<div class="form-group">
					<label for="confirmacao">Confirmar senha</label>
					<input type="password" class="form-control" id="confirmacao" name="confirmacao" minlength="6" maxlength="72"
						autocomplete="new-password" required>
				</div>

				<div class="form-group">
					<label for="data_nascimento">Data de nascimento</label>
					<input type="date" class="form-control" id="data_nascimento" name="DataNasc_usu"
						max="<?php echo h(data_maxima_nascimento(IDADE_MINIMA_NASCIMENTO)); ?>"
						required
						value="<?php echo htmlspecialchars($dadosPessoais['DataNasc_usu'], ENT_QUOTES, 'UTF-8'); ?>">
				</div>

				<div class="form-group">
					<label for="cpf_usuario">CPF</label>
					<input type="text" class="form-control cpf-mask" id="cpf_usuario" name="CPF_usu"
						inputmode="numeric" maxlength="14" placeholder="000.000.000-00" required
						value="<?php echo htmlspecialchars(formatar_cpf($dadosPessoais['CPF_usu']), ENT_QUOTES, 'UTF-8'); ?>">
				</div>

				<div class="form-group">
					<label for="rua">Rua</label>
					<input type="text" class="form-control" id="rua" name="Rua_usu" maxlength="120" required
						value="<?php echo htmlspecialchars($dadosPessoais['Rua_usu'], ENT_QUOTES, 'UTF-8'); ?>">
				</div>

				<div class="form-group">
					<label for="telefone_usuario">Telefone</label>
					<input type="tel" class="form-control telefone-mask" id="telefone_usuario" name="Telefone_usu"
						inputmode="tel" maxlength="15" placeholder="(00) 00000-0000" autocomplete="tel" required
						value="<?php echo htmlspecialchars(formatar_telefone($dadosPessoais['Telefone_usu']), ENT_QUOTES, 'UTF-8'); ?>">
				</div>

				<button type="submit" class="btn btn-primary w-100">
					<i class="fa-solid fa-user-plus"></i> Cadastrar
				</button>
			</form>

			<div class="auth-links">
				<a href="login.php">Já tem acesso? Entrar</a>
			</div>
		</div>

		<p class="auth-footer">&copy; <?php echo date('Y'); ?> Vinicius Raphael &amp; Caio Henrique</p>

	</div>
	<script src="<?php echo BASEURL; ?>assets/js/telefone.js"></script>
	<script src="<?php echo BASEURL; ?>assets/js/no-drag.js"></script>
</body>

</html>
