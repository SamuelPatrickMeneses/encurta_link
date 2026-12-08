# CI/CD GitLab + Coolify

Este projeto usa o modelo do laboratório `projeto_devops1`: o GitLab Runner
executa build/testes, e o job `deploy` chama a API do Coolify. O Runner não
precisa de falar diretamente com o Coolify.

## Pipeline

| Stage | O que faz |
|---|---|
| `build` | Constrói as imagens `app` e `web` do profile `prod`. |
| `test` | Sobe o profile `test` via socket Docker e corre PHPCS, PHPStan e PHPUnit. |
| `deploy` | Na branch padrão, chama `POST /api/v1/deploy` no Coolify. |

A branch padrão do projeto GitLab deve ser `main`, porque o job de deploy usa
`$CI_DEFAULT_BRANCH`.

O ficheiro é [`.gitlab-ci.yml`](../.gitlab-ci.yml).

## Rede

- Produção: `encurta-link-network`, interna do Compose. O Coolify cria a rede.
- Desenvolvimento/testes locais: `encurta-link-dev`, externa.

No host do Runner/local, criar a rede de desenvolvimento:

```bash
docker network create encurta-link-dev || true
```

O profile `prod` não depende de redes externas.

## GitLab Runner

O job `test` usa Docker Compose dentro do container do job. O Runner precisa de:

- executor Docker;
- rede `coolify` (para resolver `coolify` e o GitLab interno);
- socket Docker montado;
- diretório de builds montado no mesmo caminho absoluto no host e no container;
- CA local, se o GitLab usar HTTPS interno.

Exemplo de `config.toml`:

```toml
[[runners]]
  executor = "docker"
  [runners.docker]
    image = "docker:29-cli"
    network_mode = "coolify"
    privileged = false
    volumes = [
      "/var/run/docker.sock:/var/run/docker.sock",
      "/home/samuel/gitlab-runner/builds:/home/samuel/gitlab-runner/builds",
      "/etc/gitlab-runner/certs/ca.crt:/etc/gitlab-runner/certs/ca.crt:ro",
      "/cache"
    ]
    builds_dir = "/home/samuel/gitlab-runner/builds"
    tls-ca-file = "/etc/gitlab-runner/certs/ca.crt"
```

O mount do socket dá ao container de job o equivalente a root no daemon Docker.
Use um Runner dedicado e não execute pipelines de forks não confiáveis.

Validar:

```bash
docker exec gitlab-runner gitlab-runner verify
docker exec gitlab-runner docker info
docker exec gitlab-runner docker compose version
```

## Variáveis GitLab

Configurar no projeto GitLab, em **Settings → CI/CD → Variables**.

| Variável | Obrigatória | Notas |
|---|---|---|
| `COOLIFY_URL` | Sim | Normalmente `http://coolify:8080` dentro da rede do Runner. |
| `COOLIFY_TOKEN_B64` | Sim | Token do Coolify em base64; deve ser **masked**. |
| `COOLIFY_TOKEN` | Alternativa | Só para uso manual; menos seguro. |
| `COOLIFY_RESOURCE_UUID` | Uma das duas | UUID da aplicação no Coolify. |
| `COOLIFY_RESOURCE_TAG` | Uma das duas | Alternativa ao UUID. |
| `COOLIFY_FORCE` | Não | `true` força o deploy. |
| `MKCERT_ROOT_CA` | Não | Variável do tipo File com o `rootCA.pem`, se o Coolify usar HTTPS local. |

O token deve ter apenas as abilities necessárias: `read`, `write` e `deploy`.
Não usar `root`/`delete` no CI.

Segredos de runtime do Laravel ficam no Coolify, não no GitLab:

```text
APP_KEY, APP_ENV, APP_DEBUG, APP_URL
DB_*, REDIS_*
CACHE_STORE, SESSION_DRIVER, QUEUE_CONNECTION
MAIL_*
TRUSTED_PROXIES
```

## Coolify

Criar o recurso como **Docker Compose**, apontando para o repositório GitLab e
para `docker-compose.yml`.

### Build command

```bash
docker compose --env-file .env --profile prod build
```

### Start command

```bash
docker compose --env-file .env --profile prod up -d --remove-orphans
```

O Coolify injeta o `-f` e o diretório do projeto; não repetir.

### Domínio

Associar o domínio ao serviço `web`, porta interna `80`:

```json
{
  "name": "web",
  "domain": "https://app.exemplo.test"
}
```

O serviço `web` é o único alvo do proxy. `app`, `queue`, `scheduler`, `db` e
`redis` ficam na rede interna.

### Ambiente

- O Coolify grava `.env` no diretório da aplicação; o Compose usa `env_file: .env`.
- Não montar o `.env` do host como bind mount.
- Garantir `APP_KEY`, `APP_URL`, `DB_*`, `REDIS_*`, `CACHE_STORE`,
  `SESSION_DRIVER` e `QUEUE_CONNECTION` no ambiente.
- `APP_URL` deve usar HTTPS público.

### Release

Executar migrations uma única vez, fora de `web`, `queue` e `scheduler`:

```bash
php artisan migrate --force
```

Comandos de cache, se usados, devem correr **depois** de as variáveis de
ambiente estarem disponíveis:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan storage:link
```

## Validação local

```bash
docker network create encurta-link-dev || true

docker compose -f docker-compose.yml --profile test build test
docker compose -f docker-compose.yml --profile test run --rm test \
  sh -lc 'php vendor/bin/phpcs && php vendor/bin/phpstan analyse --no-progress && php vendor/bin/phpunit'
```

Validar a topologia de produção:

```bash
docker compose -f docker-compose.yml --profile prod config --services
docker compose -f docker-compose.yml --profile prod config | grep -nE 'published|ports'
```

Esperado: `app`, `web`, `queue`, `scheduler`, `db`, `redis`; sem portas
publicadas em `db`/`redis`.

## Problemas comuns

- **`/var/run/docker.sock` ausente:** o job não consegue usar Docker Compose.
- **Bind mounts com caminhos errados:** montar o builds dir no mesmo caminho do
  host e do container do Runner.
- **`No services to build`:** o Coolify não ativou `--profile prod`.
- **`Server is not functional`:** o servidor local do Coolify não tem chave SSH.
- **`401`/timeout no deploy:** `COOLIFY_URL` ou token errados.
- **`404` no deploy:** UUID/tag desatualizado depois de recriar a app.
- **`deployment_uuid` ausente:** o endpoint respondeu, mas o deploy não foi
  criado; verificar logs do Coolify.
- **Portas ocupadas:** o override `ci/docker-compose.ci.yml` remove a publicação
  do Mailpit no CI.

## Automação do laboratório

Os helpers usados para preparar o GitLab/Coolify estão no repositório de
referência `projeto_devops1`:

- `ci/coolify-token.sh` — cria o token e registra as variáveis `COOLIFY_*` no projeto GitLab.
- `ci/runner-setup.sh` — registra o Runner com socket Docker, rede `coolify` e builds dir.
- `lab-up.sh` — orquestra a subida do laboratório.

Ao reutilizá-los, apontar `LAB_PROJECT_*`/`COOLIFY_RESOURCE_UUID` para este
projeto e confirmar que o Compose usa `--profile prod`.

## GitHub Actions

O workflow `.github/workflows/ci.yml` continua a existir para o espelho GitHub.
O fluxo principal de entrega é o GitLab + Coolify descrito aqui.
