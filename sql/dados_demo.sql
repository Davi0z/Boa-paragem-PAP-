-- Dados fictícios para demonstração (sem dados pessoais reais).
USE boa_paragem;

INSERT INTO utilizadores (nome, email, password_hash)
VALUES ('Utilizador Demo', 'demo@exemplo.com', 'hash-ficticio-so-para-demo');

INSERT INTO locais (nome, morada, latitude, longitude) VALUES
('Café da Praça', 'Lisboa', 38.722252, -9.139337),
('Miradouro do Pôr do Sol', 'Sintra', 38.797483, -9.390500);

INSERT INTO publicacoes (utilizador_id, local_id, token, descricao, nota) VALUES
(1, 1, 'demo-token-0001', 'Ambiente calmo e bom café, ideal para ir com a família.', 5),
(1, 2, 'demo-token-0002', 'Vista fantástica ao fim do dia. Vale a pena chegar cedo.', 4);
