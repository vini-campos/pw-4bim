-- Preencha CPFs válidos e telefones reais de todos os funcionários antes de executar.
ALTER TABLE Funcionario
  MODIFY COLUMN CPF VARCHAR(11) NOT NULL,
  MODIFY COLUMN Telefone VARCHAR(20) NOT NULL;
