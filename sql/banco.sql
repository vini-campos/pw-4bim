-- STRICT_TRANS_TABLES garante que o ENUM rejeite valores inválidos em vez de gravar vazio
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO,STRICT_TRANS_TABLES";
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS Funcionario (
  Id        INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  Nome      VARCHAR(50),
  Endereco  VARCHAR(50),
  CPF       VARCHAR(11) NOT NULL UNIQUE,
  Telefone  VARCHAR(20) NOT NULL,
  Idade     INT,
  DataNasc  DATETIME,
  Foto      VARCHAR(30)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS Cliente (
  Id_Cli       INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  Nome_Cli     VARCHAR(100) NOT NULL,
  Tel_Cli      VARCHAR(20)  NULL,
  CPF_Cli      VARCHAR(14)  NOT NULL UNIQUE,
  Email_Cli    VARCHAR(100) NULL,
  Endereco_Cli VARCHAR(200) NULL,
  DataNasc_Cli DATE NOT NULL,
  Foto_Cli     VARCHAR(30) NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Nivel_usu: '0' = usuário comum, '1' = administrador
CREATE TABLE IF NOT EXISTS Usuarios (
  Id_Usu       INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  Login_usu    VARCHAR(50)  NOT NULL UNIQUE,
  Senha_usu    VARCHAR(255) NOT NULL,
  Foto_usu     VARCHAR(30)  NULL,
  DataNasc_usu DATE NOT NULL,
  CPF_usu      VARCHAR(11)  NOT NULL UNIQUE,
  Rua_usu      VARCHAR(120) NOT NULL,
  Telefone_usu VARCHAR(20)  NOT NULL,
  Nivel_usu    ENUM('0','1') NOT NULL DEFAULT '0',
  Ativo_usu    TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- senha: 123456
INSERT INTO Usuarios
  (Login_usu, Senha_usu, Foto_usu, DataNasc_usu, CPF_usu, Rua_usu, Telefone_usu, Nivel_usu, Ativo_usu) VALUES
  ('admin', '$2y$10$Zw8Rq8nZV.xsQjyjgE575.VgXN9W1WyIHNm6qLhqUOPWrzyWVmfOu', NULL, '2000-01-01', '52998224725', 'Rua Principal', '15999999999', '1', 1);