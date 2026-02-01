# FlowList

Kanban simples em CodeIgniter 3 + PHP 8.4 para organizar tarefas por status, com exemplo de filtro por coluna (seleção múltipla nos chips do topo).

## Funcionalidades
- CRUD de tarefas com status Backlog/Em progresso/Em revisão/Bloqueado/Concluído.
- Login e cadastro com hash bcrypt via Postgres.
- Filtro visual: clique em um ou mais chips de coluna para comparar apenas esses status.
- Interface responsiva com cards e contagem por coluna.

## Stack
- PHP 8.4 + Apache (imagem oficial `php:8.4-apache`).
- CodeIgniter 3 (framework MVC).
- Postgres 15 (persistência) e Adminer (GUI opcional).
- Docker Compose para orquestração local.

## Subindo com Docker
1. Crie/ajuste o `.env` (já existe) com credenciais do Postgres.
2. `docker-compose up -d` (usa porta 8088 para o app, 55433 para o Postgres, 18081 para o Adminer).
3. Acesse `http://localhost:8088`.
4. Cadastre-se em `/auth/register` e faça login para criar tarefas.

## Variáveis de ambiente (.env)
- `APP_ENV` (default: development)
- `POSTGRES_DB` (default: flowlist)
- `POSTGRES_USER` (default: postgres)
- `POSTGRES_PASSWORD` (default: jamal2012)
- `POSTGRES_HOST` (default: db)

## Banco de dados
- Script de criação/seed Postgres: `postgres-flowlist.sql` (montado no container via `docker-compose.yml`).
- Índices criados em `todos.user_id` e `todos.status` para filtragem básica.
- Há um dump MySQL legado em `flowlist.sql` (não usado no ambiente Docker).

## Estrutura útil
- `application/controllers` — controladores (Auth, Todo, etc.).
- `application/models` — modelos de acesso ao banco.
- `application/views` — views; `todo/index.php` contém o grid e a lógica de filtro via JS.
- `assets/` — estáticos (CSS/JS adicionais, se aplicável).
- `docker/` — configs de Apache/PHP usados pelo container.

## Comandos rápidos
- Subir/derrubar: `docker-compose up -d` / `docker-compose down`.
- Logs do app: `docker-compose logs -f app`.
- Acessar DB via Adminer: `http://localhost:18081` (host `db`, user `POSTGRES_USER`, db `POSTGRES_DB`).

## Testes
Ainda não há suíte automatizada neste repositório; para validar, suba o ambiente e execute fluxos de login, criação/edição/exclusão de tarefas e uso do filtro por coluna.

## Licença
MIT (veja `license.txt`).
