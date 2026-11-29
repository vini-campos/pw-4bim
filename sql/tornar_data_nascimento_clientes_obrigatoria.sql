-- Execute somente após preencher a data real de nascimento de todos os clientes.
ALTER TABLE Cliente
  MODIFY COLUMN DataNasc_Cli DATE NOT NULL;
