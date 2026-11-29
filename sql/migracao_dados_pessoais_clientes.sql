-- Adiciona a data de nascimento como opcional para preservar os clientes existentes.
-- Preencha datas reais (clientes com pelo menos 18 anos) antes de torná-la obrigatória.
ALTER TABLE Cliente
  ADD COLUMN DataNasc_Cli DATE NULL AFTER Endereco_Cli,
  ADD COLUMN Foto_Cli VARCHAR(30) NULL AFTER DataNasc_Cli;
