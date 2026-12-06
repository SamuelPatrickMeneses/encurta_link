# Fluxos de uso e navegação

Este documento formaliza **como o EncurtaLink é usado e como o usuário se move entre telas**. Ele separa três camadas que hoje convivem no repositório:

- o **estado atual da prévia**, que já tem rotas, views e navegação parcial;
- o **comportamento alvo** descrito em [`docs/stitch.md`](stitch.md) e na wiki;
- as **lacunas de implementação**, para que nenhuma tela pareça pronta quando ainda é apenas visual.

A fonte de verdade das rotas é [`routes/web.php`](../routes/web.php). Os fluxos técnicos de backend continuam em [`docs/wiki/fluxos-00-visao-geral.md`](wiki/fluxos-00-visao-geral.md); este documento foca na experiência de uso, na navegação e nos contratos de interação da interface.

## 1. Convenções

### Estado das telas

| Símbolo | Significado |
|---|---|
| ✅ | Implementado e navegável na prévia |
| ◐ | Implementado visualmente, mas com ações inertes ou dados estáticos |
| ○ | Planejado; ainda não existe rota, view ou comportamento |

### Atores

| Ator | O que pode fazer |
|---|---|
| **Visitante** | Ver a landing, autenticar-se, recuperar senha e abrir links curtos. |
| **Usuário autenticado** | Gerenciar os próprios links, acompanhar estatísticas e terminar sessão. |
| **Destinatário** | Abrir `/r/{slug}` e ser redirecionado para o destino original, sem conta. |

### Regras de acesso

- Rotas de autenticação devem usar `guest` no alvo: quem já tem sessão vai para `/dashboard`.
- `/dashboard` e todas as rotas de links usam `auth`: visitantes vão para `/login`.
- Operações de escrita exigem autenticação **e** posse do link.
- Rotas públicas de redirecionamento não expõem dados internos.
- Nenhum fluxo deve terminar sem uma saída clara: voltar, tentar novamente ou seguir para o dashboard.

## 2. Mapa atual da prévia

O estado atual é uma prévia navegável. Login, cadastro, recuperação e redefinição de senha usam o guard de sessão nativo; o dashboard usa dados estáticos e as rotas de erro existem apenas para validar as views.

```mermaid
flowchart TD
    HOME["/ — índice de prévia"]
    LOGIN["/login"]
    REGISTER["/register"]
    FORGOT["/forgot-password"]
    RESET["/reset-password/{token}"]
    DASH["/dashboard (auth)"]
    E403["/preview/403"]
    E404["/preview/404"]
    E410["/preview/410"]
    E500["/preview/500"]

    HOME --> LOGIN
    HOME --> REGISTER
    HOME --> FORGOT
    HOME --> RESET
    HOME --> DASH
    HOME --> E403
    HOME --> E404
    HOME --> E410
    HOME --> E500

    LOGIN --> REGISTER
    LOGIN --> FORGOT
    REGISTER --> LOGIN
    FORGOT --> LOGIN
    FORGOT --> RESET
    RESET --> FORGOT

    LOGIN -->|credenciais válidas| DASH
    DASH -->|POST /logout| HOME

    LOGIN --> HOME
    REGISTER --> HOME
    FORGOT --> HOME
    RESET --> HOME

    E403 --> DASH
    E403 --> HOME
    E404 --> HOME
    E404 --> REGISTER
    E410 --> HOME
    E410 --> REGISTER
    E500 --> HOME

    DASH -.->|visitante| LOGIN
```

### Rotas atuais

| Método | Rota | Acesso atual | Estado | Tela |
|---|---|---|---|---|
| `GET` | `/` | público | ◐ | Índice da prévia, com 9 telas |
| `GET` | `/login` | `guest` | ✅ | Login funcional |
| `POST` | `/login` | `guest` | ✅ | Autentica e redireciona |
| `POST` | `/logout` | `auth` | ✅ | Encerra a sessão |
| `GET` | `/register` | `guest` | ✅ | Formulário de cadastro |
| `POST` | `/register` | `guest` | ✅ | Cria usuário, autentica e redireciona |
| `GET` | `/forgot-password` | `guest` | ✅ | Formulário de recuperação |
| `POST` | `/forgot-password` | `guest` | ✅ | Envia link com resposta genérica |
| `GET` | `/reset-password/{token}` | `guest` | ✅ | Formulário com token e e-mail |
| `POST` | `/reset-password` | `guest` | ✅ | Redefine a senha e volta ao login |
| `GET` | `/r/{slug}` | público | ✅ | Redireciona para o destino ou devolve 404/410 |
| `GET` | `/dashboard` | `auth` | ◐ | Dashboard estático |
| `POST` | `/links` | `auth` | ✅ | Cria o link e devolve o card |
| `GET` | `/preview/403` | público | ◐ | View real de 403 |
| `GET` | `/preview/404` | público | ◐ | View real de 404 |
| `GET` | `/preview/410` | público | ◐ | View real de 410 |
| `GET` | `/preview/500` | público | ◐ | View real de 500 |

### Navegação atual, tela por tela

#### `/` — índice de prévia

- Lista os cards de login, cadastro, recuperação, redefinição, dashboard e erros 403/404/410/500.
- Cada card e cada rota rápida abrem a tela correspondente.
- O botão “Ver dashboard” aponta para `/dashboard`; como a rota exige `auth`, o visitante acaba em `/login`.
- A home atual **não é a landing definitiva** e não redireciona usuários autenticados.

#### `/login`

- Tem e-mail, senha, “Lembrar de mim”, botão de mostrar/ocultar senha e botão “Entrar”.
- Link para recuperação de senha, link para cadastro e link para a home.
- O formulário envia `POST /login` com CSRF, valida as credenciais no guard `web` e regenera a sessão.
- Credenciais inválidas voltam ao formulário com erro genérico e o e-mail preservado.
- Em sucesso, redireciona para o URL pretendido ou para `/dashboard`.
- O botão de senha alterna entre “Mostrar” e “Ocultar”.
- Em `local`/`testing`, a tela mostra as contas criadas por `TestUsersSeeder`.

#### `/register`

- Tem nome, e-mail, senha, confirmação e aceite dos termos.
- Dois botões de mostrar/ocultar senha.
- Links para login e para a home.
- O formulário envia `POST /register` com CSRF, cria o usuário, inicia a sessão e redireciona para `/dashboard`.
- E-mail duplicado, senha fraca ou termos não aceitos voltam ao formulário com erros inline e os dados válidos preservados.

#### `/forgot-password`

- Tem e-mail e botão “Enviar link de recuperação”.
- Exibe a mensagem genérica “Se o e-mail existir, você receberá um link”.
- Links para voltar ao login e para a home.
- O formulário envia `POST /forgot-password` com CSRF. A resposta é sempre genérica, independentemente de o e-mail existir, para evitar enumeração de contas.

#### `/reset-password/{token}`

- Recebe `token` pela rota e `email` opcional pela query string.
- O token vai num input oculto; o e-mail aparece como somente leitura.
- Tem nova senha, confirmação e dois botões de mostrar/ocultar.
- Links para pedir novo link e para a home.
- O formulário envia `POST /reset-password` com CSRF. Token válido altera a senha e redireciona para o login; token inválido ou expirado volta ao formulário com erro e caminho para pedir um novo link.

#### `/dashboard`

- Exige sessão; sem sessão redireciona para `/login`.
- Mostra quatro KPIs estáticos, filtros estáticos (“Todos” e “Ativos”), quatro cards de links e paginação estática.
- “Criar link”, “Editar”, “Estatísticas”, “Anterior” e “Próxima” são botões ou spans sem ação.
- O slug de cada card é montado com o domínio atual e aponta para `/r/{slug}`; a rota de redirecionamento já existe.
- Quando autenticado, o cabeçalho da prévia mostra o nome do usuário e o botão “Sair”; ainda não existe sidebar.
- Não há modal de criação, busca funcional, filtros reais nem HTMX.

#### Erros de prévia

| Rota | Saídas |
|---|---|
| `/preview/403` | Dashboard e home |
| `/preview/404` | Home e cadastro |
| `/preview/410` | Home e cadastro |
| `/preview/500` | Home |

As views de 404 e 410 já são usadas por `/r/{slug}`. As views de 403 e 500 continuam acessíveis apenas pelas rotas `/preview/*`.

## 3. Fluxo alvo do produto

O fluxo abaixo é o contrato de navegação que a implementação deve seguir. Ele incorpora as telas de [`docs/stitch.md`](stitch.md).

### 3.1 Entrada e landing

```mermaid
flowchart TD
    A["GET /"] --> B{Usuário autenticado?}
    B -- Não --> C["Landing pública"]
    B -- Sim --> D["/dashboard"]
    C --> E["/login"]
    C --> F["/register"]
```

- **Entrada:** campanha, link partilhado, acesso direto ou retorno após logout.
- **Saídas:** login, cadastro e, para usuários autenticados, dashboard.
- **Regra:** usuário autenticado não deve ver a landing; é redirecionado para `/dashboard`.
- **Estado atual:** a home é um índice de prévia, não a landing alvo.

### 3.2 Login

```mermaid
sequenceDiagram
    autonumber
    actor U as Usuário
    participant B as Navegador
    participant L as Laravel

    U->>B: Abre /login
    B->>L: GET /login
    L-->>B: Formulário
    U->>B: E-mail + senha
    B->>L: POST /login
    alt Credenciais inválidas
        L-->>B: Erro genérico + formulário
        B-->>U: Permanece no login
    else Credenciais válidas
        L-->>B: Sessão + redirect
        B-->>U: /dashboard ou URL pretendido
    end
```

- **Entrada:** link “Entrar” na landing, link no cadastro, redirecionamento de rota `auth`.
- **Saídas:** dashboard em caso de sucesso; recuperação de senha; cadastro; home.
- **Erros:** mensagem genérica para credenciais inválidas, sem revelar se o e-mail existe; erros inline por campo.
- **Regra:** rota `guest`; usuário autenticado vai para `/dashboard`.
- **Redirecionamento:** `redirect()->intended()` devolve o usuário ao URL pretendido; sem URL guardado, vai para `/dashboard`.
- **Estado atual:** ✅ login funcional com `SessionGuard`, CSRF, validação e regeneração de sessão.

### 3.3 Cadastro

- **Entrada:** CTA “Criar conta” na landing, link no login.
- **Campos:** nome, e-mail, senha, confirmação e aceite dos termos.
- **Sucesso:** usuário criado, sessão iniciada e redirecionamento para `/dashboard`.
- **Falha:** permanece no formulário, preserva os campos válidos e exibe erros inline.
- **Saídas:** login e home.
- **Regra:** rota `guest`.
- **Estado atual:** ✅ cadastro funcional com validação, criação do usuário, login automático e regeneração de sessão.

### 3.4 Recuperação de senha

- **Entrada:** link “Esqueci minha senha” no login.
- **Ação:** informar o e-mail e pedir o link.
- **Sucesso:** mensagem genérica, sem confirmar a existência da conta.
- **Falha:** erro de validação inline.
- **Saídas:** login e home.
- **Estado atual:** ✅ envio real via broker de senha, com resposta genérica para evitar enumeração de contas.

### 3.5 Redefinição de senha

- **Entrada:** link recebido por e-mail, com token válido.
- **Campos:** e-mail somente leitura, nova senha e confirmação.
- **Sucesso:** senha alterada e redirecionamento para o login.
- **Token inválido ou expirado:** mensagem de erro e caminho para pedir novo link.
- **Saídas:** pedir novo link e login.
- **Estado atual:** ✅ redefinição real via broker de senha, com atualização do hash e revogação do token.

### 3.6 Logout

- **Entrada:** menu do usuário no app shell.
- **Ação:** `POST /logout`.
- **Efeito:** sessão destruída e redirecionamento para `/`.
- **Regra:** `POST`, não `GET`, para não permitir logout por prefetch ou imagem.
- **Estado atual:** ✅ implementado com invalidação de sessão e regeneração do token CSRF.

### 3.7 Dashboard

```mermaid
flowchart LR
    D["GET /dashboard"] --> C["Modal Criar link"]
    D --> S["Busca e filtros"]
    D --> L["Lista de links"]
    D --> O["Menu do usuário"]

    C -->|"POST /links"| L
    S -->|"GET /links?q&status&sort&page"| L
    L --> E["Modal Editar"]
    L --> X["Modal Excluir"]
    L --> T["Painel Estatísticas"]
    O -->|"POST /logout"| H["/"]

    E -->|"PUT /links/{id}"| L
    X -->|"DELETE /links/{id}"| L
    T -->|"GET /links/{id}/stats"| T
```

- **Entrada:** login, cadastro ou acesso direto autenticado.
- **Estrutura alvo:** app shell com sidebar preta, header, KPIs, toolbar e lista.
- **Ações:** criar link, buscar, filtrar, ordenar, paginar, editar, excluir, ver estatísticas e sair.
- **Estado vazio inicial:** CTA “Criar primeiro link”.
- **Estado vazio filtrado:** “Nenhum link corresponde” + “Limpar filtros”.
- **Estado de carregamento:** skeletons na lista e nos KPIs.
- **Estado atual:** ◐ dashboard estático; as ações de links são inertes, mas o logout já funciona.

### 3.8 Criar link — modal

- **Abertura:** botão “Criar link” no dashboard.
- **Campos:** URL de destino obrigatória; expiração opcional com atalhos Nunca, 1 dia, 7 dias e 30 dias.
- **Ações:** “Cancelar” e “Encurtar”.
- **Sucesso:** fecha o modal, insere o novo card no topo da lista e atualiza os KPIs.
- **Validação:** erros inline; o valor digitado não é perdido.
- **Erro de rede:** modal permanece aberto, com faixa de erro e “Tentar novamente”.
- **Fechamento:** `Esc`, botão de fechar e “Cancelar”; se houver dados preenchidos, pedir confirmação.
- **Foco:** entra no campo de URL ao abrir e volta ao botão “Criar link” ao fechar.
- **Mobile:** o modal vira um sheet de tela inteira.
- **Estado atual:** ✅ modal e `POST /links` funcionais; a lista do dashboard continua estática.

### 3.9 Busca, filtros, ordenação e paginação

- **Busca:** debounce de 300 ms; atualiza apenas a lista.
- **Sensibilidade à caixa:** a busca é `slug LIKE %termo%` sobre collation `utf8mb4_0900_as_cs`, portanto `PROMO` não encontra `promo`. O comportamento deve ser explicado na interface ou revisto antes da implementação.
- **Filtros:** status Todos, Ativos e Expirados; ordenação por recentes, antigos e mais clicados.
- **URL:** reflete `q`, `status`, `sort` e `page` para permitir partilhar e recarregar sem perder contexto.
- **HTMX:** `GET /links` devolve apenas o partial da lista; `#links-list` é substituído.
- **Scroll:** volta ao topo da lista, não da página.
- **Foco:** permanece no controle de origem sempre que possível.
- **Erro de rede:** faixa com “Tentar novamente”.
- **Estado atual:** ◐ filtros “Todos” e “Ativos” são apenas visuais; não há busca, ordenação, HTMX nem paginação funcional.

### 3.10 Editar link — modal

- **Abertura:** ação “Editar” no card.
- **Campos:** URL de destino e expiração; slug exibido em texto mono.
- **Ações:** “Cancelar” e “Salvar”.
- **Sucesso:** substitui o card e fecha o modal; foco volta ao botão “Editar”.
- **Alterações não salvas:** pedir confirmação ao fechar.
- **Estado atual:** ○ modal e rota de edição não existem.

### 3.11 Excluir link — confirmação

- **Abertura:** ação “Excluir” no card.
- **Conteúdo:** slug, destino e aviso de que o link deixa de responder e as estatísticas ficam indisponíveis.
- **Ações:** “Cancelar” como ação segura e “Excluir” em vermelho.
- **Sucesso:** remove o card e atualiza os KPIs.
- **Erro:** mantém o modal com mensagem e “Tentar novamente”.
- **Estado atual:** ○ confirmação, rota e ação não existem.

### 3.12 Estatísticas do link

- **Abertura:** ação “Estatísticas” no card.
- **Conteúdo:** total de cliques, período de 7, 30 ou 90 dias, gráfico e tabela acessível.
- **Atualização:** polling a cada 30 s enquanto o painel estiver aberto.
- **Estado vazio:** “Ainda não há cliques neste link.”
- **Fechamento:** mesmo botão, “Fechar” ou `Esc`.
- **Estado atual:** ○ painel e rota não existem.

### 3.13 Redirecionamento público e erros

```mermaid
flowchart TD
    R["GET /r/{slug}"] --> C{Slug existe?}
    C -- Não --> E404["404 — Link não encontrado"]
    C -- Sim --> X{Expirado?}
    X -- Sim --> E410["410 — Link expirado"]
    X -- Não --> OK["302 — URL original"]
    E404 --> H["/"]
    E404 --> R2["/register"]
    E410 --> H
    E410 --> R2
```

- **Entrada:** visitante abre um link curto.
- **Sucesso:** `302` para o destino original. O registo assíncrono do clique ainda não faz parte desta entrega.
- **Slug inexistente ou removido:** `404`.
- **Slug expirado:** `410`, com data de expiração quando conhecida.
- **Acesso negado a recurso de outro usuário:** `403`, sem confirmar a existência do link.
- **Erro inesperado:** `500` com saída para a home.
- **Estado atual:** ✅ `/r/{slug}` implementado com cache, stream pendente e fallback MySQL; o registo de cliques continua pendente.
- **Formato público:** o `{slug}` da URL é base64url sem padding do slug canónico. Os slugs antigos em base 62 continuam aceites como fallback.

## 4. Matriz de navegação alvo

| Origem | Ação | Destino | Tipo |
|---|---|---|---|
| `/` | CTA “Criar conta” | `/register` | Navegação |
| `/` | CTA “Entrar” | `/login` | Navegação |
| `/` | Usuário já autenticado | `/dashboard` | Redirecionamento |
| `/login` | “Esqueci minha senha” | `/forgot-password` | Navegação |
| `/login` | “Criar conta” | `/register` | Navegação |
| `/login` | Envio válido | `/dashboard` ou URL pretendido | Redirecionamento |
| `/register` | “Entrar” | `/login` | Navegação |
| `/register` | Envio válido | `/dashboard` | Redirecionamento |
| `/forgot-password` | “Voltar ao login” | `/login` | Navegação |
| `/forgot-password` | Envio válido | Mensagem genérica | Estado |
| `/reset-password/{token}` | “Pedir novo link” | `/forgot-password` | Navegação |
| `/reset-password/{token}` | Envio válido | `/login` | Redirecionamento |
| `/dashboard` | “Criar link” | Modal de criação | Modal |
| `/dashboard` | Busca/filtro/página | `GET /links` | HTMX |
| `/dashboard` | “Editar” | Modal de edição | Modal |
| `/dashboard` | “Excluir” | Modal de confirmação | Modal |
| `/dashboard` | “Estatísticas” | Painel de estatísticas | HTMX |
| `/dashboard` | “Sair” | `/` | Redirecionamento |
| `/r/{slug}` | Slug válido | URL original | `302` |
| `/r/{slug}` | Slug inexistente | `404` | Erro |
| `/r/{slug}` | Slug expirado | `410` | Erro |
| Recurso de outro usuário | Ação protegida | `403` | Erro |

## 5. Contratos de interação

### Páginas completas

| Rota | Resposta |
|---|---|
| `GET /` | Landing ou índice de prévia |
| `GET /login` | Página de login |
| `GET /register` | Página de cadastro |
| `GET /forgot-password` | Página de recuperação |
| `GET /reset-password/{token}` | Página de redefinição |
| `GET /dashboard` | Página completa do dashboard |

### Partials HTMX

| Rota | Pedido | Resposta |
|---|---|---|
| `GET /links` | `HX-Request` | Partial da lista, filtrada e paginada |
| `POST /links` | `HX-Request` | Partial do card criado |
| `GET /links/{id}/edit` | `HX-Request` | Modal de edição |
| `PUT /links/{id}` | `HX-Request` | Card atualizado |
| `DELETE /links/{id}` | `HX-Request` | Confirmação de remoção |
| `GET /links/{id}/stats` | `HX-Request` | Partial de estatísticas |

### Escritas

| Rota | Corpo | Efeito |
|---|---|---|
| `POST /login` | E-mail, senha, `remember` opcional | Autentica e regenera a sessão |
| `POST /register` | Nome, e-mail, senha, confirmação e termos | Cria usuário e inicia a sessão |
| `POST /forgot-password` | E-mail | Envia link de recuperação com resposta genérica |
| `POST /reset-password` | Token, e-mail, senha e confirmação | Redefine a senha e revoga o token |
| `POST /links` | URL, expiração opcional | Cria link e devolve card |
| `PUT /links/{id}` | URL, expiração | Atualiza link e devolve card |
| `DELETE /links/{id}` | — | Remove link e seus cliques |
| `POST /logout` | — | Destrói sessão |

`POST /login`, `POST /register`, `POST /forgot-password` e `POST /reset-password` são `guest`; as restantes escritas exigem `auth`. `PUT` e `DELETE` exigem também que o link pertença ao usuário autenticado.

## 6. Estados e feedback

| Estado | Onde aparece | Comportamento |
|---|---|---|
| Carregando | Lista, KPIs, botões de escrita | Skeleton ou botão bloqueado com texto de progresso |
| Vazio inicial | Dashboard | CTA “Criar primeiro link” |
| Vazio filtrado | Lista | “Nenhum link corresponde” + “Limpar filtros” |
| Validação | Formulários e modais | Erro inline abaixo do campo; foco no primeiro inválido |
| Erro de rede | Lista, modais | Faixa persistente com “Tentar novamente” |
| Sucesso | Criação, cópia, edição, exclusão | Toast com `role="status"` |
| Erro de credenciais | Login | Mensagem genérica, sem revelar existência do e-mail |
| Token inválido | Redefinição | Erro e caminho para novo link |
| Link a processar | Card recém-criado | Abrir e Copiar funcionam; editar, estatísticas e excluir desabilitados |
| Expiração próxima | Card | Badge de atenção com texto, não apenas cor |

### Regras de foco e teclado

- Modais prendem o foco, fecham com `Esc` e devolvem o foco ao botão de origem.
- O primeiro campo do modal recebe foco ao abrir.
- Ações destrutivas abrem confirmação com “Cancelar” como foco inicial.
- Nenhum estado depende apenas de cor; status e erros combinam texto, cor e ícone.
- O dashboard deve ser navegável por teclado, incluindo busca, filtros, paginação e cards.

## 7. Cobertura das telas

| Tela do Stitch | Rota | View atual | Estado |
|---|---|---|---|
| Landing | `/` | `home.blade.php` (índice de prévia) | ◐ |
| Login | `/login` | `auth/login.blade.php` | ✅ |
| Logout | `POST /logout` | — | ✅ |
| Cadastro | `/register` | `auth/register.blade.php` | ✅ |
| Recuperar senha | `/forgot-password` | `auth/forgot-password.blade.php` | ✅ |
| Redefinir senha | `/reset-password/{token}` | `auth/reset-password.blade.php` | ✅ |
| Dashboard | `/dashboard` | `preview/dashboard.blade.php` | ◐ |
| Modal Criar link | `POST /links` | — | ✅ |
| Lista de links | `GET /links` | — | ○ |
| Card de link | — | — | ○ |
| Modal Editar link | `GET/PUT /links/{id}` | — | ○ |
| Confirmação de exclusão | `DELETE /links/{id}` | — | ○ |
| Estatísticas | `GET /links/{id}/stats` | — | ○ |
| Link inexistente | `/r/{slug}` | `errors/404.blade.php` | ✅ |
| Link expirado | `/r/{slug}` | `errors/410.blade.php` | ✅ |
| Acesso negado | política de acesso | `errors/403.blade.php` | ◐ |
| Erro interno | falha não tratada | `errors/500.blade.php` | ◐ |

## 8. Lacunas e próximos passos

### Lacunas atuais

1. **Redirecionamento da home:** `/` ainda não manda usuários autenticados para `/dashboard`.
2. **Dashboard estático:** KPIs, filtros, cards e paginação não usam dados reais.
3. **Sem `/links`:** não há partial de lista, busca, filtro ou paginação.
4. **Sem registo de cliques:** `/r/{slug}` redireciona, mas ainda não grava a linha em `clicks`.
5. **Sem edição, exclusão ou estatísticas:** as ações são botões sem destino.
6. **Sem app shell autenticado:** o dashboard usa o header público da prévia.
7. **Erros de prévia parciais:** 403 e 500 só são acessíveis por `/preview/*`; 404 e 410 já nascem de `/r/{slug}`.
8. **Sem landing definitiva:** `/` ainda é o índice de prévia.
9. **Sem estados de carregamento, vazio ou erro:** a prévia não os exercita.
10. **Acesso direto a `/links` sem `HX-Request`:** o contrato ainda não define se deve redirecionar para `/dashboard` ou renderizar uma página completa.

### Ordem sugerida de implementação

1. Redirecionamento de `/` para autenticados e landing definitiva.
2. Dashboard com dados reais e app shell autenticado.
3. `GET /links` com busca, filtros, ordenação e paginação.
4. Edição, exclusão e estatísticas.
5. Registo assíncrono de cliques para `/r/{slug}`.

### Critérios de aceitação transversais

- Todo formulário tem estado de erro, carregamento e sucesso.
- Toda ação destrutiva pede confirmação.
- Todo modal fecha com `Esc` e devolve o foco.
- Toda lista tem estado vazio e estado de erro.
- Toda rota autenticada é inacessível sem sessão.
- Toda rota `guest` redireciona usuários autenticados.
- Nenhum link interno aponta para `#` no produto final.
- Nenhuma tela de erro deixa o usuário sem saída.
