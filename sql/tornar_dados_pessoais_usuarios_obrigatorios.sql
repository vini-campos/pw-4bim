-- Preencha valores reais e válidos para todas as contas antes de executar.
ALTER TABLE Usuarios
  MODIFY COLUMN DataNasc_usu DATE NOT NULL,
  MODIFY COLUMN CPF_usu VARCHAR(11) NOT NULL,
  MODIFY COLUMN Rua_usu VARCHAR(120) NOT NULL,
  MODIFY COLUMN Telefone_usu VARCHAR(20) NOT NULL;
