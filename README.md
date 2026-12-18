# Boa Paragem

**Descobre. Vive. Partilha.**

Plataforma web para descobrir lugares, partilhar experiências de viagem e guardar memórias, com fotografias, avaliações e links públicos para cada publicação.

Projeto da Prova de Aptidão Profissional (PAP) 2026/2027, Curso Profissional de Técnico de Gestão e Programação de Sistemas Informáticos, Escola Secundária de Vergílio Ferreira.

## Estado do projeto

1.ª fase (planeamento e primeiro elemento demonstrável).

Já existe:

- Documentação de requisitos, planeamento e modelo de dados em `docs/`.
- Base de dados MySQL `boa_paragem`, com 5 tabelas: utilizadores, locais, publicações, fotografias e denúncias.
- Página inicial em `public/index.php` (Bootstrap + PHP/PDO) que lê as publicações mais recentes da base de dados e as mostra em cartões.
- Scripts SQL de criação da base de dados e de dados fictícios de demonstração em `sql/`.

Ainda não existe (planeado para as fases seguintes): registo e login, criar/editar/eliminar publicações, upload de fotografias, link público por publicação, pesquisa de locais com mapa, perfil, denúncias e painel de administração.

## Tecnologias

HTML, CSS, Bootstrap 5, PHP (PDO), MySQL, Git e GitHub. Ambiente local: WAMP.
Planeado: JavaScript, Leaflet, OpenStreetMap e Nominatim para mapas e pesquisa de locais.

## Documentação

- [Requisitos](docs/requisitos.md)
- [Planeamento](docs/planeamento.md)
- [Modelo de dados](docs/modelo-dados.md)

## Estrutura atual

```
Boa-paragem-PAP-/
├── docs/                  documentação (requisitos, planeamento, modelo de dados)
├── public/                páginas acessíveis no browser
│   ├── index.php          página inicial (feed das últimas experiências)
│   ├── css/estilo.css     estilos
│   └── img/demo/          fotografias de demonstração
├── sql/                   criar_bd.sql, dados_demo.sql, dados_demo_fotos.sql
├── src/
│   ├── db.example.php     modelo da ligação à base de dados
│   └── db.php             ligação real (só local, ignorado pelo Git)
├── .gitignore
└── README.md
```

## Como executar localmente (WAMP)

1. Clonar o repositório para dentro de `C:\wamp64\www`.
2. Iniciar o WAMP e confirmar que os serviços estão ativos.
3. No phpMyAdmin, importar por esta ordem: `sql/criar_bd.sql`, `sql/dados_demo.sql` e `sql/dados_demo_fotos.sql`.
4. Copiar `src/db.example.php` para `src/db.php` e preencher os dados da ligação da máquina local.
5. Abrir no browser: `http://localhost/Boa-paragem-PAP-/public/index.php`

## Notas

O repositório não contém palavras-passe, chaves nem dados pessoais reais. Os dados de demonstração são fictícios e o ficheiro `src/db.php`, com a ligação real, está ignorado pelo Git (`.gitignore`).
