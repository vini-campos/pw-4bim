-- Adiciona os campos sem exigir dados retroativos imediatamente.
-- Preencha CPFs válidos e telefones reais antes de torná-los obrigatórios.
ALTER TABLE Funcionario
  ADD COLUMN CPF VARCHAR(11) NULL AFTER Endereco,
  ADD COLUMN Telefone VARCHAR(20) NULL AFTER CPF,
  ADD UNIQUE KEY uq_Funcionario_CPF (CPF);
