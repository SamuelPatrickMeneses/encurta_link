# Demonstração em produção (Coolify self-hosted)

## Acesso

| Item | Valor |
|------|-------|
| Aplicação | `https://encurtalink.test` (TLS no Traefik/Coolify) |
| Traefik/Coolify UI | `https://coolify.test` |
| GitLab CI | `https://gitlab.test/labuser/encurta_link/-/pipelines` |

> **Nota:** o certificado é o `mkcert` local (SAN `*.test`). O navegador avisa "não seguro" até instalar o `ci/ca/rootCA.pem` como CA confiável.

## Usuário de demonstração (produção)

| Campo | Valor |
|-------|-------|
| Nome | Professor |
| E-mail | `professor@encurta.test` |
| Senha | `professor123` |
| E-mail verificado | ✅ |

Criado diretamente no banco de produção (`labuser/encurta_link`). Usá-lo para entrar no dashboard e testar o botão **"+ Criar link"**.

## Links de exemplo (válidos em produção)

| Slug público | Destino real | Status |
|--------------|--------------|--------|
| `https://encurtalink.test/r/QWIzeA` | `https://laravel.com/docs` | Ativo |
| `https://encurtalink.test/r/SzltUA` | `https://github.com/` | Ativo |
| `https://encurtalink.test/r/UTJ2Tg` | `https://www.php.net` | Ativo |
| `https://encurtalink.test/r/Wjd0Ug` | `https://tailwindcss.com` | Expira em 3 dias |

Criados pelo `DemoLinksSeeder` (usuário `professor@encurta.test`).

## Estado das PRs e Issues

| PR | Título | Estado | Issue |
|----|--------|--------|-------|
| #18 | ci: configurar GitLab CI e deploy no Coolify self-hosted | aberta | `Closes #17` |
| #16 | feat: criação de links, slugs ofuscados e alinhamento dark | mergeada | `Closes #15` |

A PR #18 ainda aguarda merge em `develop`. A #16 já está mergeada e traz o endpoint `POST /links`, o modal "Criar link", o slug ofuscado e a landing escura.

## Como testar a criação de link ao vivo

1. Abra `https://encurtalink.test/login`.
2. Entre com `professor@encurta.test` / `professor123`.
3. No dashboard, clique **+ Criar link**.
4. Cole uma URL (ex.: `https://laravel.com/docs`) e, opcionalmente, uma expiração.
5. Envie — o card do link aparece no topo da lista (HTMX) e o link curto redireciona imediatamente.

## Variáveis de ambiente relevantes

| Variável | Valor (produção) |
|----------|------------------|
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `APP_URL` | `https://encurtalink.test` |
| `DB_HOST` | `db` |
| `REDIS_HOST` | `redis` |

## Logs úteis

```bash
# GitLab pipeline (último)
gitlab test/labuser/encurta_link/-/pipelines

# Coolify deployment (via API local)
curl -fsS -H "Authorization: Bearer $COOLIFY_TOKEN" \
  http://127.0.0.1:8000/api/v1/deployments | jq

# Logs da aplicação (container)
docker logs -f app-jjsp2erkpvyqkjuioylyqagd-*
```
