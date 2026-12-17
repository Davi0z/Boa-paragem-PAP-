\# Boa Paragem — Modelo de dados



Estado: proposta inicial (planeado). A base de dados ainda não foi criada.



\## Diagrama ER



```mermaid

erDiagram

&#x20;   UTILIZADORES ||--o{ PUBLICACOES : cria

&#x20;   LOCAIS ||--o{ PUBLICACOES : tem

&#x20;   PUBLICACOES ||--o{ FOTOGRAFIAS : contem

&#x20;   PUBLICACOES ||--o{ DENUNCIAS : recebe

&#x20;   UTILIZADORES ||--o{ DENUNCIAS : faz



&#x20;   UTILIZADORES {

&#x20;       int id PK

&#x20;       varchar nome

&#x20;       varchar email

&#x20;       varchar password\_hash

&#x20;       varchar tipo

&#x20;       varchar estado

&#x20;       datetime criado\_em

&#x20;   }

&#x20;   LOCAIS {

&#x20;       int id PK

&#x20;       varchar nome

&#x20;       varchar morada

&#x20;       decimal latitude

&#x20;       decimal longitude

&#x20;   }

&#x20;   PUBLICACOES {

&#x20;       int id PK

&#x20;       int utilizador\_id FK

&#x20;       int local\_id FK

&#x20;       varchar token

&#x20;       text descricao

&#x20;       tinyint nota

&#x20;       varchar estado

&#x20;       datetime criado\_em

&#x20;   }

&#x20;   FOTOGRAFIAS {

&#x20;       int id PK

&#x20;       int publicacao\_id FK

&#x20;       varchar ficheiro

&#x20;       datetime criado\_em

&#x20;   }

&#x20;   DENUNCIAS {

&#x20;       int id PK

&#x20;       int publicacao\_id FK

&#x20;       int utilizador\_id FK

&#x20;       varchar motivo

&#x20;       varchar estado

&#x20;       datetime criado\_em

&#x20;   }

```



\## Notas

\- `tipo` do utilizador: utilizador ou admin. `estado`: ativo ou bloqueado.

\- `token` é um código aleatório único, usado no link público (RF05).

\- `estado` da publicação: visivel ou oculta (moderação, RF10).

\- `estado` da denúncia: pendente ou resolvida.

\- A tabela de viagens (opcional) só será acrescentada se a funcionalidade for aprovada.

