-- MIGRACAO DESTRUTIVA: apaga todos os registros de Usuarios, Funcionario e Cliente.
-- Faça um backup antes de executar e confirme que esses dados podem ser descartados.
-- Execute este arquivo uma única vez no banco BD, criado com o esquema-base.
-- As tabelas e os arquivos do banco.sql não são apagados/recriados.
-- Não execute banco.sql novamente: ele contém DROP TABLE para Usuarios.

USE `BD`;
SET NAMES utf8mb4;

-- Remove contas antigas; será necessário cadastrar e promover um novo administrador.
DELETE FROM Usuarios;
DELETE FROM Funcionario;
DELETE FROM Cliente;

-- Dados pessoais dos usuários.
ALTER TABLE Usuarios
  ADD COLUMN DataNasc_usu DATE NOT NULL AFTER Foto_usu,
  ADD COLUMN CPF_usu VARCHAR(11) NOT NULL AFTER DataNasc_usu,
  ADD COLUMN Rua_usu VARCHAR(120) NOT NULL AFTER CPF_usu,
  ADD COLUMN Telefone_usu VARCHAR(20) NOT NULL AFTER Rua_usu,
  ADD UNIQUE KEY uq_Usuarios_CPF_usu (CPF_usu);

-- CPF e telefone dos funcionários.
ALTER TABLE Funcionario
  ADD COLUMN CPF VARCHAR(11) NOT NULL AFTER Endereco,
  ADD COLUMN Telefone VARCHAR(20) NOT NULL AFTER CPF,
  ADD UNIQUE KEY uq_Funcionario_CPF (CPF);

-- Data de nascimento obrigatória no cadastro; foto opcional.
ALTER TABLE Cliente
  ADD COLUMN DataNasc_Cli DATE NOT NULL AFTER Endereco_Cli,
  ADD COLUMN Foto_Cli VARCHAR(30) NULL AFTER DataNasc_Cli;

-- Crie a primeira conta pelo cadastro.php e promova-a a administradora:
-- UPDATE Usuarios SET Nivel_usu = '1' WHERE Login_usu = 'seu_login';
