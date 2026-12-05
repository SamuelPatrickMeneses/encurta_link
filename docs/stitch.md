# EncurtaLink — Briefing de UI para o Stitch

> Documento de design da interface-alvo. Ele descreve o produto, o sistema visual e as telas que devem ser geradas no Stitch. A implementação atual ainda não tem todas as telas; este arquivo serve como referência de produto e de UI.
>
> **Projeto no Stitch:** [EncurtaLink — Encurta Link](https://stitch.withgoogle.com/projects/7113541859369795490).
>
> **Fluxos de uso e navegação:** as transições, estados e contratos de interação estão formalizados em [`docs/fluxos-de-uso-e-navegacao.md`](fluxos-de-uso-e-navegacao.md). Este arquivo descreve a UI alvo; o outro descreve como o usuário chega a cada tela e o que acontece depois.

## 1. Resumo do produto

**EncurtaLink** é uma aplicação web para criar, compartilhar e acompanhar links curtos.

O usuário autenticado cadastra uma URL longa, recebe um endereço curto no formato `encurta.link/Ab3x` e pode editar, expirar, excluir ou consultar os cliques do link. Quem recebe a URL curta é redirecionado para o destino original sem precisar de conta.

A aplicação é server-side, feita com Blade, HTMX e Tailwind CSS. A interface deve parecer **rápida, técnica e confiável**, sem a complexidade visual de uma SPA.

### Proposta de valor

- Links curtos fáceis de compartilhar.
- Controle de expiração e gerenciamento dos próprios links.
- Estatísticas simples de cliques por link.
- Redirecionamento rápido com cache.
- Interface responsiva com tema claro e escuro.

### Público

- Profissionais que compartilham links em mensagens, redes sociais, documentos e campanhas.
- Criadores de conteúdo que querem acompanhar o desempenho de um link.
- Pequenas equipes que precisam de uma ferramenta simples, sem painel corporativo pesado.

### Personalidade da marca

- **Direta:** a ação principal é sempre evidente.
- **Técnica, mas acessível:** precisa, sem parecer um painel de infraestrutura.
- **Confiável:** contraste forte, estados claros e nenhuma ação destrutiva escondida.
- **Minimalista:** preto, cinza e azul; espaço em branco; poucos elementos decorativos.

### Princípios de design

1. **Ação primeiro.** O botão principal de cada tela deve ser o elemento de maior destaque.
2. **Azul é ação.** O azul comunica CTA, foco, seleção e dados. Não usar azul como decoração de fundo em excesso.
3. **Preto e cinza são estrutura.** Preto para marca, títulos e sidebar; cinzas para superfícies, bordas e texto secundário.
4. **Dados legíveis.** Números usam fonte tabular; gráficos têm resumo textual e tabela.
5. **Nada só por cor.** Status, erros e sucesso sempre combinam cor, texto e ícone.
6. **Sem excesso de movimento.** Transições curtas, skeletons discretos e respeito a `prefers-reduced-motion`.

## 2. Sistema de cores

A identidade é **preto, cinza e azul**. Verde, amarelo e vermelho aparecem apenas como cores semânticas de estado, nunca como cores de marca.

### Tema claro

| Token | Hex | Uso |
|---|---|---|
| `ink-950` | `#0A0A0A` | Texto principal, logo, sidebar |
| `ink-900` | `#171717` | Títulos e botões neutros |
| `gray-700` | `#404040` | Texto secundário forte |
| `gray-500` | `#737373` | Texto auxiliar, metadados |
| `gray-300` | `#D4D4D4` | Bordas e divisores |
| `gray-200` | `#E5E5E5` | Bordas de cards e inputs |
| `gray-100` | `#F5F5F5` | Superfícies suaves, hover |
| `gray-50` | `#FAFAFA` | Fundo da página |
| `white` | `#FFFFFF` | Cards de autenticação, modais e formulários |
| `blue-700` | `#1D4ED8` | Hover do CTA primário |
| `blue-600` | `#2563EB` | CTA primário, links, foco |
| `blue-100` | `#DBEAFE` | Fundo de seleção e destaque |
| `blue-950` | `#172554` | Texto sobre fundo azul claro |

### Tema escuro

| Token | Hex | Uso |
|---|---|---|
| `night-950` | `#0A0A0A` | Fundo principal |
| `night-900` | `#141414` | Sidebar e superfícies |
| `night-800` | `#1C1C1C` | Cards e modais |
| `night-700` | `#2A2A2A` | Bordas e divisores |
| `night-500` | `#737373` | Texto desabilitado |
| `night-300` | `#A3A3A3` | Texto secundário |
| `night-100` | `#F5F5F5` | Texto principal |
| `blue-500` | `#3B82F6` | CTA primário, links, foco |
| `blue-400` | `#60A5FA` | Hover e destaque |
| `blue-950` | `#172554` | Fundo de seleção |

### Cores semânticas

| Estado | Hex | Uso |
|---|---|---|
| Sucesso | `#16A34A` | Toast de criação, cópia ou exclusão concluída |
| Atenção | `#D97706` | Link a processar, expiração próxima |
| Erro | `#DC2626` | Exclusão, falha de rede, credenciais inválidas |
| Informação | `#2563EB` | Dicas, estados neutros e foco |

### Regras de aplicação

- Em telas claras, o fundo é cinza muito claro; cards de autenticação e conteúdo comum podem ser brancos.
- No dashboard, os cards de estatísticas e de links usam fundo escuro `#141414` mesmo no tema claro, criando contraste com a página.
- A sidebar autenticada é preta em ambos os temas, criando uma âncora visual.
- O azul é reservado para: CTA primário, link, foco visível, filtro selecionado, item ativo da navegação e série de dados.
- Botões destrutivos usam vermelho apenas no momento da confirmação.
- Nunca usar azul para indicar erro ou vermelho para indicar ação principal.
- Manter contraste mínimo de 4,5:1 para texto normal e 3:1 para texto grande e ícones.
- Não usar preto puro `#000000`; usar `#0A0A0A` para reduzir fadiga visual.

### Cards do dashboard

Os cards de estatísticas e de links têm uma presença mais forte que os restantes painéis. Usam fundo escuro, borda grossa num tom mais claro e bastante espaço interno.

| Token | Hex | Uso |
|---|---|---|
| `card-bg` | `#141414` | Fundo do card |
| `card-bg-elevated` | `#1C1C1C` | Áreas internas, hover e destaque |
| `card-border` | `#404040` | Borda de 2 px |
| `card-border-hover` | `#525252` | Borda de 2 px no hover |
| `card-text` | `#F5F5F5` | Texto principal |
| `card-muted` | `#A3A3A3` | Labels e metadados |
| `card-accent` | `#3B82F6` | Ícones, séries e destaques |

Regras:

- Borda de **2 px** em `#404040`; no hover, `#525252`.
- Cantos arredondados com raio de **16 px**.
- **Sem sombra**: a separação vem da borda grossa e do contraste com o fundo.
- Padding interno de **24–32 px**; nunca deixar conteúdo encostado à borda.
- Distância mínima de **20 px** entre o conteúdo e a borda, mesmo em cards compactos.
- Título, valor e ações devem ter uma hierarquia clara, com espaço vertical entre eles.
- No tema escuro, o card pode usar `#1C1C1C` para se diferenciar do fundo `#0A0A0A`.
- O azul aparece nos ícones, no valor em destaque ou numa linha/área do gráfico; não no fundo inteiro do card.

### Proporção visual

- **60%** neutros claros ou escuros: fundo, superfícies e bordas.
- **30%** preto e cinzas: texto, sidebar, títulos e estrutura.
- **10%** azul: ações, foco, seleção e dados.

## 3. Tipografia

- **Interface:** Inter, com pesos 400, 500, 600 e 700.
- **URLs, slugs e números tabulares:** JetBrains Mono, com pesos 400 e 500.
- **Títulos:** Inter 600/700, com `letter-spacing` ligeiramente negativo.
- **Texto corrido:** Inter 400/500, com altura de linha confortável.

| Elemento | Tamanho sugerido |
|---|---|
| Hero | 48–64 px |
| Título de página | 28–32 px |
| Título de seção | 20–24 px |
| Corpo | 14–16 px |
| Metadados | 12–14 px |
| Números de KPI | 28–36 px, tabulares |

## 4. Espaçamento, forma e profundidade

- Base de espaçamento: **4 px**.
- Escala principal: `4, 8, 12, 16, 24, 32, 48, 64`.
- Cards comuns: raio de **12 px**.
- Cards do dashboard: raio de **16 px**, borda de **2 px** e padding de **24–32 px**.
- Inputs e botões: raio de **8 px**.
- Badges: raio total, formato pill.
- Sidebar: sem arredondamento; faixa vertical contínua.
- **Sem sombras** em cards, botões, inputs, dropdowns e modais.
- A hierarquia vem de bordas, contraste, espaçamento e backdrop, não de `box-shadow`.
- Bordas de 1 px em cards comuns; **2 px** nos cards escuros do dashboard.
- Ícones: traço de 1,75–2 px, estilo linear, tamanho 16/20/24 px.

## 5. Estrutura de layout

### Cabeçalho público

Usado na landing e nas telas de autenticação.

- Logo “EncurtaLink” à esquerda.
- Links “Entrar” e “Criar conta” à direita.
- Alternador de tema claro/escuro.
- No mobile: logo, alternador de tema e menu compacto.

### App shell autenticado

Usado no dashboard e nas páginas de erro autenticadas.

- **Desktop:** sidebar preta fixa de 240 px, com logo, navegação e menu do usuário.
- **Mobile:** header compacto com logo, tema e menu; barra inferior com Dashboard, Links e Conta.
- Área de conteúdo com largura máxima de 1280 px e padding de 24–32 px.
- Item ativo da navegação marcado com uma barra azul e fundo cinza escuro.
- Menu do usuário exibe nome, e-mail e ação “Sair”.

### Autenticação

- Desktop: layout dividido.
  - Lado esquerdo: painel preto com marca, frase curta e ilustração abstrata de links/linhas.
  - Lado direito: fundo cinza claro com card branco centralizado.
- Mobile: apenas o card do formulário, com marca compacta no topo.
- O painel preto não deve competir com o formulário: sem imagens de banco, sem gradientes coloridos.

### Dashboard

- Cabeçalho da página com título, descrição curta e botão **Criar link** em destaque.
- Faixa de quatro cards escuros de estatísticas gerais no topo.
- Abaixo, uma única área de trabalho com busca, filtros, lista paginada de links e paginação.
- Não existe formulário fixo no dashboard: o formulário de criação abre num **modal sobre a tela**.
- No desktop, o modal fica centrado, com largura de 520–600 px.
- No mobile, o modal vira um sheet de tela inteira, mantendo o botão de fechar no topo.
- A lista de links usa cards escuros com borda grossa e padding generoso, no mesmo estilo dos cards de estatísticas.

## 6. Componentes base

### Botões

- **Primário:** fundo azul, texto branco, hover azul escuro, foco com anel azul.
- **Secundário:** fundo preto ou branco com borda cinza, texto preto.
- **Ghost:** sem fundo, texto cinza, hover cinza claro.
- **Destrutivo:** fundo vermelho ou contorno vermelho, apenas em confirmações.
- **Desabilitado:** cinza, sem hover, com `cursor: not-allowed`.
- **Loading:** spinner discreto e texto “Encurtando…”, “Salvando…” ou “Excluindo…”.

### Formulários

- Label sempre visível acima do campo.
- Placeholder apenas como exemplo, nunca como substituto do label.
- Ajuda em cinza; erro em vermelho imediatamente abaixo do campo.
- Foco com anel azul de 2 px.
- Campos de URL e slug em JetBrains Mono.
- Botão de mostrar/ocultar senha com ícone e `aria-label`.

### Cards

- Cards de autenticação e conteúdo comum podem ser brancos ou `night-800`.
- Cards do dashboard usam fundo `#141414`, borda de **2 px** em `#404040`, cantos arredondados em **16 px** e **sem sombra**.
- O padding interno é de **24–32 px**; o conteúdo nunca encosta à borda.
- Título, metadados e ações ficam bem separados, com espaço vertical entre as zonas.
- No hover, a borda passa para `#525252` e o card pode subir 1–2 px.
- Ações destrutivas não ficam escondidas apenas no hover.

### Badges de status

- **Ativo:** fundo azul claro, texto azul escuro, ponto azul.
- **Expirado:** fundo cinza, texto cinza escuro, ícone de relógio.
- **A processar:** fundo âmbar suave, texto âmbar escuro, spinner pequeno.
- Sempre com texto; não usar apenas cor.

### Feedback

- Toast no canto inferior direito, com ícone, mensagem e botão de fechar.
- `role="status"` para sucesso e `role="alert"` para erro.
- Erros de rede em faixa persistente com “Tentar novamente”.
- Skeletons na lista e nos KPIs durante carregamento.
- Modais com backdrop preto translúcido; foco preso e `Esc` para fechar.

### Visualização de dados

- KPIs com número grande, label cinza e ícone azul.
- Gráfico de linha/área azul sobre grade cinza.
- Tooltip com data e valor no hover e no foco.
- Tabela alternativa com data e total.
- Sem gráficos arco-íris; uma única cor de dados, com variações de opacidade.
- Números tabulares para evitar saltos.

## 7. Telas

### 1. Landing

**Rota:** `GET /`  
**Acesso:** público  
**Objetivo:** explicar o produto em poucos segundos e levar ao cadastro ou login.

**Layout**

- Header público.
- Hero escuro em preto carvão, com grelha sutil e brilho azul discreto.
- Título grande: “Links curtos. Resultados claros.”
- Subtítulo curto sobre encurtar, compartilhar e acompanhar cliques.
- Exemplo visual de URL curta em um chip mono: `encurta.link/Ab3x`.
- Dois CTAs: “Criar conta” (azul) e “Entrar” (secundário).
- Mockup do dashboard em um card inclinado ou flutuante, marcado como demonstração.
- Seção de benefícios com quatro cards: links curtos, expiração, estatísticas e velocidade.
- Rodapé com marca, ano e links de login/cadastro.

**Interações**

- CTA principal para `/register`.
- CTA secundário para `/login`.
- Alternador de tema.
- Logo leva para `/`.
- Se o usuário já estiver autenticado, a landing redireciona para `/dashboard`.

**Dados**

- Nenhum dado real do usuário.
- O mockup usa dados ilustrativos e precisa estar visualmente marcado como exemplo.

### 2. Login

**Rota:** `GET/POST /login`  
**Acesso:** `guest`  
**Objetivo:** iniciar sessão e voltar ao dashboard ou ao ponto de entrada.

**Layout**

- Layout dividido de autenticação.
- Card branco de aproximadamente 420 px.
- Título “Entrar” e subtítulo curto.
- Campos “E-mail” e “Senha”.
- Botão “Entrar” em largura total.
- Link “Esqueci minha senha”.
- Link “Criar conta”.

**Interações**

- Mostrar/ocultar senha.
- Erro genérico para credenciais inválidas, sem revelar se o e-mail existe.
- Erros inline por campo e resumo no topo.
- Estado de carregamento bloqueia o botão.
- Usuário autenticado que abrir `/login` vai para `/dashboard`.

**Dados**

- Pode manter o e-mail após erro de validação.
- Nunca repor a senha.

### 3. Cadastro

**Rota:** `GET/POST /register`  
**Acesso:** `guest`  
**Objetivo:** criar conta e entrar no dashboard vazio.

**Layout**

- Mesmo shell do login.
- Campos “Nome”, “E-mail”, “Senha” e “Confirmar senha”.
- Requisitos de senha visíveis antes do envio.
- Botão “Criar conta”.
- Link “Já tenho conta”.

**Interações**

- Mostrar/ocultar senha nos dois campos.
- Foco no primeiro campo inválido.
- Estado de carregamento no botão.
- Sucesso leva ao dashboard com estado vazio da lista.

### 4. Recuperar senha

**Rota:** `GET/POST /forgot-password`  
**Acesso:** `guest`  
**Objetivo:** solicitar um link de recuperação sem confirmar se a conta existe.

**Layout**

- Card centralizado no shell de autenticação.
- Título “Recuperar senha”.
- Campo “E-mail”.
- Botão “Enviar link de recuperação”.
- Link “Voltar ao login”.

**Interações**

- Mensagem de sucesso genérica: “Se o e-mail existir, você receberá um link.”
- O estado de sucesso não confirma a existência da conta.
- Erro de validação inline.

### 5. Redefinir senha

**Rota:** `GET/POST /reset-password/{token}`  
**Acesso:** `guest`  
**Objetivo:** definir uma nova senha a partir do link recebido.

**Layout**

- Card centralizado.
- E-mail pré-preenchido ou somente leitura.
- Campos “Nova senha” e “Confirmar nova senha”.
- Botão “Redefinir senha”.
- Link “Pedir novo link” em caso de token inválido.

**Interações**

- Mostrar/ocultar senha.
- Estado de carregamento.
- Token inválido/expirado mostra erro e caminho para novo link.
- Sucesso leva ao login.

### 6. Dashboard

**Rota:** `GET /dashboard`  
**Acesso:** `auth`  
**Objetivo:** criar, encontrar, gerenciar e acompanhar links.

**Layout**

- App shell autenticado com sidebar preta.
- Cabeçalho: “Seus links”, descrição curta e botão **Criar link** à direita.
- Quatro cards escuros de estatísticas gerais no topo:
  - Links totais;
  - Links ativos;
  - Links expirados;
  - Cliques totais.
- Área principal em largura total, com toolbar de busca/filtros, lista de cards e paginação.
- O formulário de criação não fica visível por padrão: abre no modal **Criar link**.
- Cards escuros com borda de 2 px, cantos arredondados de 16 px, padding de 24–32 px e sem sombra.
- No mobile: uma coluna; o botão **Criar link** abre um sheet de tela inteira.

**Interações**

- O botão **Criar link** abre o modal de criação sobre o dashboard.
- KPIs clicáveis aplicam filtro: Todos, Ativos, Expirados.
- Busca com debounce de 300 ms.
- Filtros de status e ordenação: recentes, antigos, mais clicados.
- “Limpar filtros” quando houver busca ou filtro ativo.
- A URL reflete `q`, `status`, `sort` e `page`.
- Lista atualiza via HTMX sem recarregar a página inteira.
- O dashboard mantém o contexto de busca, filtro e página quando o modal fecha.

**Dados**

- KPIs calculados a partir dos links do usuário.
- Exemplo de dados:
  - 12 links;
  - 8 ativos;
  - 4 expirados;
  - 1.284 cliques.
- Cada card mostra slug, destino, status, datas, cliques e mini gráfico.

### 6.1 Criação de link — modal

**Rota:** `POST /links`  
**Acesso:** `auth`  
**Objetivo:** criar um novo link sem sair do dashboard.

**Layout**

- Modal centrado sobre o dashboard, com backdrop preto translúcido.
- Largura de 520–600 px no desktop; sheet de tela inteira no mobile.
- Cabeçalho do modal com título “Criar link”, subtítulo curto e botão de fechar.
- Campo **URL de destino**, obrigatório, com placeholder `https://exemplo.com/pagina`.
- Campo **Expirar em**, opcional, com atalhos **Nunca**, **1 dia**, **7 dias** e **30 dias**.
- Botões **Cancelar** e **Encurtar** no rodapé.
- Padding interno de 32 px no desktop e 24 px no mobile.

**Interações**

- Abre pelo botão **Criar link** do dashboard.
- Foco inicial no campo **URL de destino**.
- `Esc`, botão de fechar e **Cancelar** fecham o modal.
- Se houver dados preenchidos, fechar pede confirmação antes de descartar.
- **Encurtar** mostra estado de carregamento e bloqueia o envio duplicado.
- Sucesso fecha o modal, insere o novo card no topo da lista e atualiza os KPIs.
- Erros de validação aparecem inline; a URL inválida não perde o valor digitado.
- Em erro de rede, o modal permanece aberto com faixa de erro e **Tentar novamente**.

**Navegação**

- Não muda de página.
- O foco volta ao botão **Criar link** ao fechar.

### 7. Lista de links — superfície

**Rota:** `GET /links`  
**Acesso:** `auth`  
**Objetivo:** renderizar o resultado da busca, filtro e paginação sem recarregar o dashboard.

**Layout**

- Cabeçalho da lista com contador: “12 links”.
- Grid de cards escuros no desktop; lista compacta no mobile.
- Cards com borda de 2 px, cantos arredondados de 16 px, padding de 24–32 px e sem sombra.
- Paginação numerada com anterior/próxima.
- Estado de carregamento com skeletons.
- Estado vazio inicial com CTA “Criar primeiro link”.
- Estado vazio filtrado: “Nenhum link corresponde” + “Limpar filtros”.

**Interações**

- Apenas `#links-list` é substituído.
- Scroll vai para o topo da lista, não da página.
- Foco permanece no controle de origem quando possível.
- Erro de rede mostra faixa com “Tentar novamente”.

### 8. Card de link — superfície

**Objetivo:** dar acesso rápido ao link curto e às ações principais.

**Layout**

- Card escuro `#141414`, borda de 2 px em `#404040`, cantos arredondados de 16 px, padding de 24–28 px e sem sombra.
- URL curta completa em destaque, com botão “Copiar”.
- URL de destino truncada com tooltip.
- Badge de status: Ativo, Expirado ou A processar.
- Data de criação e expiração.
- Total de cliques.
- Minigráfico de 7 dias quando houver dados.
- Ações: Abrir, Copiar, Editar, Estatísticas, Excluir.

**Interações**

- “Abrir” abre `/r/{slug}` em nova aba.
- “Copiar” usa Clipboard API e confirma com toast.
- “Editar” abre modal.
- “Estatísticas” abre/fecha painel.
- “Excluir” abre confirmação.
- O card inteiro não é clicável para evitar conflito com botões.

**Estado “A processar”**

- O card pode aparecer antes de ter `id`.
- Abrir e Copiar funcionam.
- Editar, Estatísticas e Excluir ficam desabilitados com explicação.
- Um indicador discreto evita parecer que a criação falhou.

### 9. Edição de link — modal

**Rota:** `GET /links/{id}/edit`  
**Acesso:** `auth`  
**Objetivo:** editar URL e expiração sem perder o contexto da lista.

**Layout**

- Modal ou drawer.
- Título “Editar link”.
- Slug em texto mono.
- Campo “URL de destino”.
- Campo “Expirar em” com atalhos: Nunca, 1 dia, 7 dias, 30 dias.
- Botões “Cancelar” e “Salvar”.

**Interações**

- Foco no primeiro campo ao abrir.
- `Esc` e “Cancelar” fecham.
- Alterações não salvas pedem confirmação.
- `PUT /links/{id}` substitui o card e fecha o modal.
- Foco volta ao botão “Editar”.

### 10. Confirmação de exclusão — modal

**Objetivo:** impedir exclusões acidentais e explicar o efeito.

**Layout**

- Título “Excluir link?”.
- Slug e destino em destaque.
- Texto: o link deixa de responder e as estatísticas ficam indisponíveis.
- Botão “Cancelar” como ação segura e primária.
- Botão “Excluir” em vermelho.

**Interações**

- Foco inicial em “Cancelar”.
- `Esc` cancela.
- Estado de carregamento em “Excluindo…”.
- Sucesso remove o card e atualiza os KPIs.
- Erro mantém o modal com mensagem e “Tentar novamente”.

### 11. Estatísticas do link — superfície

**Rota:** `GET /links/{id}/stats`  
**Acesso:** `auth`  
**Objetivo:** mostrar total e evolução diária dos cliques.

**Layout**

- Painel abaixo do card ou drawer no mobile.
- Total de cliques em número grande.
- Seletor de período: 7, 30 ou 90 dias.
- Gráfico de linha/área azul.
- Data do primeiro e do último clique.
- Tabela acessível com data e total.
- Estado vazio: “Ainda não há cliques neste link.”

**Interações**

- Abre pelo botão “Estatísticas”.
- Fecha pelo mesmo botão, por “Fechar” ou `Esc`.
- Polling a cada 30 s enquanto estiver aberto.
- Atualização do painel sem recarregar a página.
- Tooltip no hover e no foco.

### 12. Link inexistente — 404

**Objetivo:** informar que o slug não existe sem revelar informação interna.

**Layout**

- Página pública minimalista.
- Marca no topo.
- Título “Link não encontrado”.
- Texto curto: o link pode ter sido removido ou o endereço está incompleto.
- CTAs “Criar um link” e “Ir para o início”.

**Navegação**

- Entrada: `/r/{slug}` inexistente ou apagado.
- Saída: `/`, `/login`, `/register`.

### 13. Link expirado — 410

**Objetivo:** distinguir expiração de inexistência e oferecer caminho de volta.

**Layout**

- Página pública minimalista.
- Título “Este link expirou”.
- Data de expiração, se conhecida.
- CTAs “Criar um link” e “Ir para o início”.

**Navegação**

- Entrada: `/r/{slug}` com expiração no passado.
- Saída: `/`, `/register`, `/login`.

### 14. Acesso negado — 403

**Objetivo:** cobrir tentativas de editar, excluir ou ver estatísticas de um link de outro usuário.

**Layout**

- Página dentro do app shell autenticado.
- Título “Sem permissão”.
- Texto genérico, sem confirmar a existência do link.
- CTA “Voltar ao dashboard”.

**Navegação**

- Entrada: rota autenticada com política de acesso negativa.
- Saída: `/dashboard`, `/links`.

## 8. Comportamento HTMX

| Ação | Requisição | Resultado visual |
|---|---|---|
| Buscar/filtrar/paginar | `GET /links` | Substitui a lista e a paginação; pode atualizar KPIs via OOB |
| Criar link | `POST /links` | Insere card no topo; limpa formulário; atualiza KPIs |
| Abrir edição | `GET /links/{id}/edit` | Abre modal/drawer |
| Salvar edição | `PUT /links/{id}` | Substitui o card; fecha modal |
| Excluir link | `DELETE /links/{id}` | Remove card; fecha modal; atualiza KPIs |
| Ver estatísticas | `GET /links/{id}/stats?range=30` | Renderiza/atualiza painel |

Todos os pedidos devem ter estado de carregamento, tratar `401`, `403`, `419`, `422` e `500`, e nunca substituir a página inteira por uma tela de erro quando apenas uma superfície falhou.

## 9. Responsividade e acessibilidade

- Mobile primeiro para formulários e cards; desktop para visão densa do dashboard.
- Alvos de toque com pelo menos 44 × 44 px.
- Sidebar vira drawer ou barra inferior no mobile.
- Modais viram sheet de tela inteira no mobile.
- Gráficos mantêm eixo legível e tabela alternativa.
- Todos os controles devem ser alcançáveis por teclado.
- Diálogos com foco preso e retorno de foco ao elemento de origem.
- `aria-live` para toasts e resultados assíncronos.
- `aria-describedby` para mensagens de erro.
- Não comunicar estado apenas por cor.
- Respeitar `prefers-reduced-motion`.

## 10. Dados de exemplo para as telas

Usar estes exemplos para dar realismo ao mockup:

- Link ativo: `encurta.link/Ab3x` → `https://exemplo.com/artigos/como-compartilhar-melhor`
- Link ativo: `encurta.link/Qm7T` → `https://exemplo.com/produtos/plano-profissional`
- Link expirado: `encurta.link/9Jk2` → `https://exemplo.com/campanha/2025`
- Link a processar: `encurta.link/Lp4V` → `https://exemplo.com/novo-material`
- KPIs: 12 links, 8 ativos, 4 expirados, 1.284 cliques.
- Estatísticas: 1.284 cliques totais; pico de 186 cliques em um dia; últimos 30 dias.

## 11. Prompt mestre para o Stitch

Copie o texto abaixo para iniciar a geração. Gere primeiro a versão desktop e depois adapte para mobile e para o tema escuro.

```text
Crie a interface de uma aplicação web chamada EncurtaLink, um encurtador de links com autenticação, gerenciamento de links e estatísticas de cliques.

Estilo: minimalista, técnico e confiável. A identidade visual usa preto carvão (#0A0A0A), cinzas neutros (#F5F5F5, #E5E5E5, #737373) e azul (#2563EB) como cor de ação. Fundo geral em cinza muito suave, sidebar preta, tipografia Inter e URLs em JetBrains Mono. No dashboard, os cards de estatísticas e de links têm fundo escuro (#141414), borda grossa de 2 px num tom mais claro (#404040), cantos arredondados de 16 px, padding interno de 24–32 px e nenhuma sombra, para que nada fique colado à borda. O azul é usado apenas em CTAs, links, foco, seleção e gráficos. Não usar gradientes coloridos, imagens de banco de imagens ou sombras.

Crie um design system com botões primário/secundário/ghost/destrutivo, inputs com label e erro inline, badges de status, cards, modais, toasts, skeletons, KPIs e gráfico de linha azul com tabela alternativa. Inclua tema claro e escuro.

Telas necessárias:
1. Landing page com hero escuro, título “Links curtos. Resultados claros.”, exemplo de URL curta, CTAs “Criar conta” e “Entrar”, benefícios e mockup do dashboard.
2. Login em layout dividido, com painel preto à esquerda e card de formulário à direita.
3. Cadastro com nome, e-mail, senha e confirmação.
4. Recuperar senha.
5. Redefinir senha.
6. Dashboard autenticado com sidebar preta, botão “Criar link”, quatro cards escuros de estatísticas e lista paginada.
7. Modal “Criar link” sobre o dashboard, com formulário de URL e expiração.
8. Superfície da lista de links com contador, paginação, skeletons e estados vazios.
9. Card escuro de link, com borda de 2 px, padding generoso, URL curta, botão copiar, destino truncado, status, datas, cliques, minigráfico e ações.
10. Modal de edição de link.
11. Modal de confirmação de exclusão com ação destrutiva em vermelho.
12. Painel de estatísticas com total, seletor de 7/30/90 dias, gráfico azul e tabela.
13. Página 404 “Link não encontrado”.
14. Página 410 “Este link expirou”.
15. Página 403 “Sem permissão”.

Priorize clareza, contraste, estados de carregamento, foco visível e responsividade. O dashboard deve parecer uma ferramenta de trabalho rápida, não um painel corporativo pesado.
```

## 12. Ordem sugerida de geração

1. Design system e tokens de cor.
2. Landing.
3. Login, cadastro e recuperação de senha.
4. Dashboard com KPIs, lista paginada e modal de criação.
5. Lista e card de link.
6. Modais de edição e exclusão.
7. Painel de estatísticas.
8. Páginas de erro.
9. Variantes mobile.
10. Variante dark mode.

## 13. Inventário atual no Stitch

Projeto: [`projects/7113541859369795490`](https://stitch.withgoogle.com/projects/7113541859369795490) — **Encurta Link**.

| Tela | ID | Estado |
|---|---|---|
| Landing Page | `8a588fdced364cd6af060f0b6a208dc5` | Atualizada |
| Landing Page (Dark) | `c9780ec9f6a249f589c067a329659040` | Atualizada |
| Login | `b6f571cfda7045dc8696d00b79f22a7e` | Atualizada |
| Login (Dark) | `924ff086976b4e60b080c3b9ecfb7f92` | Atualizada |
| Cadastro | `ca903abd878b4d368512fb7b9ac2bee6` | Atualizada |
| Cadastro (Dark) | `b8fbd92194194fbcb2940e4bf1153653` | Atualizada |
| Recuperar senha (Dark) | `020901a3ab3e4a39b62d683dba0f4b2c` | Criada |
| Redefinir senha (Dark) | `4468dcab47e54f7f90ddbb689a81a879` | Criada |
| Dashboard de Links (Dark) | `6881513b7c4b453c985e7c8811e24936` | Atualizada |
| Criar link — Modal (Dark) | `d39d9984b63e49c194ea0ab63b170cde` | Criada |
| Editar link — Modal (Dark) | `19c429d086e94ee1981e40c4bb454d6b` | Criada |
| Excluir link — Modal (Dark) | `04572190defd4f229b9c2102d2784c38` | Criada |
| Estatísticas do link (Dark) | `1c2f9b33ddf04514a6cf8e43d0c898a1` | Criada |
| 404 — Link não encontrado (Dark) | `cba8ff0405f447c6993326807eb4bb13` | Atualizada |
| 410 — Link expirado (Dark) | `8b835e2ba701444ab70c3a1dba3349bc` | Atualizada |
| 403 — Sem permissão | `7e28045154c246859399e6cfca5090c9` | Criada |

### Diretrizes aplicadas

- Cards escuros com fundo `#141414`, borda de `2px` em `#404040`, raio de `16px`, padding de `24–32px` e sem sombra.
- Azul `#3B82F6` reservado a CTA, foco, seleção e dados.
- Login, cadastro e recuperação de senha usam layout dividido: painel preto à esquerda e card de formulário à direita.
- Landing com hero escuro, demonstração visual do dashboard, benefícios e prova social; sem jargão de infraestrutura.
- Páginas 404 e 410 simplificadas, sem detalhes técnicos de borda, cache ou traces.
- Modais de criação, edição e exclusão e a tela de estatísticas adicionados como telas próprias.

### Pendente

- Variantes mobile das telas principais.
- Revisão final de conteúdo e consistência entre tema claro e escuro.
