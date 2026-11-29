-- Adiciona o novo campo sem converter Numero_usu em telefone.
-- Torna o campo antigo opcional para que não bloqueie novos cadastros.
-- Preencha telefones reais e válidos antes de torná-lo obrigatório.
ALTER TABLE Usuarios
  ADD COLUMN Telefone_usu VARCHAR(20) NULL AFTER Rua_usu,
  MODIFY COLUMN Numero_usu VARCHAR(10) NULL;
