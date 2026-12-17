\# Boa Paragem — Requisitos



Estado: proposta inicial, ainda por validar com o professor orientador.



\## Tipos de utilizador

\- Visitante: consulta o feed e links públicos, sem conta.

\- Utilizador registado: publica e gere as suas experiências.

\- Administrador: modera conteúdos e utilizadores.



\## Requisitos funcionais essenciais

| ID | Descrição |

|---|---|

| RF01 | Registo de conta |

| RF02 | Iniciar e terminar sessão |

| RF03 | Criar publicação (descrição, nota, local) |

| RF04 | Adicionar fotografias, com limite de tamanho |

| RF05 | Link público único por publicação, sem login |

| RF06 | Feed com as publicações mais recentes |

| RF07 | Pesquisar local por nome e vê-lo no mapa (Leaflet + OpenStreetMap + Nominatim) |

| RF08 | Perfil: consultar e atualizar dados; ver, editar e eliminar as próprias publicações |

| RF09 | Denunciar uma publicação |

| RF10 | Painel de administração: ver denúncias, ocultar ou remover publicações, bloquear utilizadores |



\## Requisitos funcionais opcionais (por ordem de prioridade)

1\. Agrupar publicações em viagens

2\. Vídeos

3\. Comentários

4\. Locais próximos do ponto pesquisado



\## Requisitos não funcionais

\- Palavras-passe guardadas com hash; consultas à base de dados protegidas contra SQL Injection.

\- Sessões seguras; áreas privadas e de administração protegidas.

\- Validação de tipo e tamanho dos ficheiros (limites a confirmar com o professor).

\- Interface responsiva e consistente.

\- Respeito pela política de utilização do Nominatim e atribuição ao OpenStreetMap.

\- Cuidados de privacidade (RGPD); sem credenciais nem dados reais no repositório.

\- Código organizado e versionado no GitHub.

