

# Sistema de Jogos de Futebol

Aplicação que consulta a API pública [football-data.org](https://www.football-data.org) e exibe campeonatos,
próximas partidas e resultados recentes, com busca de times.

**Stack:** PHP 8.3 + Laravel · PostgreSQL 16 · Redis · Vue 3 + Vite · Docker Compose

## Como executar

Pré-requisitos: Docker e Docker Compose.

```bash
# 1. Variáveis do Docker
cp .env.example .env            # ajuste UID/GID com `id -u` e `id -g`

# 2. Build e dependências do backend
docker compose build app
docker compose run --rm -u dev app composer install

# 3. Configuração do Laravel
cp backend/.env.example backend/.env
# edite backend/.env e preencha FOOTBALL_API_TOKEN (e DB_PASSWORD igual ao .env da raiz)

# 4. Subir os serviços, gerar chave e criar tabelas
docker compose up -d
docker compose exec -u dev app php artisan key:generate
docker compose exec -u dev app php artisan migrate

# 5. (Opcional) pré-carregar dados do Brasileirão
docker compose exec -u dev app php artisan football:sync BSA
```

- Frontend: http://localhost:5173
- API: http://localhost:8080/api

> Os dados também são sincronizados sob demanda: ao abrir um campeonato, o backend busca na API
> externa se o cache expirou. A busca de times só encontra times de campeonatos já sincronizados.

## Endpoints

| Método | Rota | Descrição |
|---|---|---|
| GET | `/api/championships` | Campeonatos disponíveis |
| GET | `/api/championships/{id}/fixtures` | Próximas partidas |
| GET | `/api/championships/{id}/results` | Resultados (somente `FINISHED`) |
| GET | `/api/teams/search?q=` | Busca por nome (parcial, sem acento) |
| GET | `/api/teams/{id}/fixtures` | Próximas partidas do time |
| GET | `/api/teams/{id}/results` | Resultados do time |

Listagens aceitam `?limit=` (1 a 50, padrão 20). Toda resposta traz `meta.stale` e `meta.last_synced_at`.

## Testes

```bash
docker compose exec db psql -U football -d football -c "CREATE DATABASE football_testing;"   # uma vez
docker compose exec -u dev app php artisan test
```

Os testes usam `Http::fake()` e `Http::preventStrayRequests()`: nenhuma chamada real é feita.

## Decisões técnicas

- **Camadas:** Controller → Service → Repository, e `FootballApiClient` isolando a integração externa.
  Controllers só traduzem HTTP.
- **Banco como fonte de leitura:** a API externa só alimenta o banco. As consultas sempre leem do banco.
- **Unicidade de partidas:** coluna `external_id` (ID na API) com índice `unique` + `updateOrCreate`.
  Reexecutar a sincronização atualiza registros sem duplicar.
- **Resultados:** apenas `status = FINISHED`. Adiadas, canceladas, suspensas e em andamento nunca entram.
- **Datas:** `timestamptz`, `APP_TIMEZONE=UTC`. A conversão para `America/Sao_Paulo` ocorre só na camada de
  apresentação (`MatchResource`).
- **Busca de times:** a API não possui busca, então é feita no banco usando `name_search`
  (nome sem acento e em minúsculas). Mais de um resultado → o frontend pede a seleção.
- **`match` é palavra reservada no PHP 8:** por isso o model se chama `FootballMatch`.

## Estratégia de cache

| Dado | TTL | Chave Redis |
|---|---|---|
| Partidas de um campeonato | **5 min** (`FOOTBALL_CACHE_TTL`) | `football:fresh:matches:{code}` |
| Lista de campeonatos | **24 h** (`FOOTBALL_CHAMPIONSHIPS_CACHE_TTL`) | `football:fresh:championships` |
| Pausa após falha da API | **60 s** (`FOOTBALL_FAILURE_BACKOFF`) | `football:failed:*` |

- O cache guarda um *marcador de frescor*. Enquanto ele existir, nenhuma chamada externa é feita.
- Um `Cache::lock` impede que requisições simultâneas disparem várias sincronizações.
- **Fallback:** se a API falhar, respondemos com os últimos dados do banco e `meta.stale = true`
  (o frontend exibe um aviso). Sem nenhum dado armazenado, a resposta é `503`.
- Falhas de rede/5xx têm até 2 tentativas; `429` e erros 4xx não são repetidos.

## Limitações conhecidas

- **Plano gratuito:** 10 requisições/minuto, apenas competições `TIER_ONE`, e sem partidas ao vivo em tempo real.
- **Estádio (`venue`):** a rota de listagem de partidas normalmente não informa o estádio.
  Exibimos "Não informado". Buscar o detalhe de cada partida custaria 1 requisição por jogo.
- **Busca de times:** só encontra times já sincronizados (a API externa não tem busca por nome).
- **Mata-mata:** partidas com times ainda indefinidos são ignoradas até a API informá-los.
- **Fuso:** o fuso de exibição é fixo (`America/Sao_Paulo`), como pede o desafio.


## Em validação

- Encontrei um erro nos testes passando no || Tests\Unit\FootballApiClientTest > maps server error to unavailable


## Documentos para pesquisas

-- https://stackoverflow.com/questions/37971961/docker-error-bind-address-already-in-use
-- https://www.football-data.org/