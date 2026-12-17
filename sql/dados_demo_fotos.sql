-- Fotografias e ajustes aos dados fictícios de demonstração.
-- Correr DEPOIS de dados_demo.sql.
USE boa_paragem;

UPDATE locais SET nome = 'Restaurante Vista Mar', morada = 'Cascais' WHERE id = 2;
UPDATE publicacoes
   SET descricao = 'Experiência incrível em família. A comida estava maravilhosa e a vista para o mar é insuperável.'
 WHERE id = 2;

INSERT INTO fotografias (publicacao_id, ficheiro) VALUES
(1, 'img/demo/cafe.jpg'),
(2, 'img/demo/restaurante.jpg');
