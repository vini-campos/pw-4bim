<?php

/** O nome do banco de dados*/
// define('DB_NAME', 'wda_crud');
const DB_NAME = "bd"; // hospedado: b7_43545932_funcionarios

/** Usuário do banco de dados MySQL */
define('DB_USER', 'root'); // hospedado: b7_43545932

/** Senha do banco de dados MySQL */
define('DB_PASSWORD', ''); // hospedado: Xx_414097879

/** nome do host do MySQL */
define('DB_HOST', 'localhost'); // hospedado: sql103.byethost7.com

/** caminho absoluto para a pasta do sistema **/
if ( !defined('ABSPATH') )
	define('ABSPATH', dirname(__FILE__) . '/'); // não pode const aqui dentro
	
/** caminho no server para o sistema **/
if ( !defined('BASEURL') )
	define('BASEURL', '/PW-4BIM/'); //raiz do projeto. trocar para "/" quando hospedado
	
/** caminho do arquivo de banco de dados **/
if ( !defined('DBAPI') )
	define("DBAPI", ABSPATH . 'inc/database.php');

const HEADER_TEMPLATE = ABSPATH . "inc/header.php";
const FOOTER_TEMPLATE = ABSPATH . "inc/footer.php";