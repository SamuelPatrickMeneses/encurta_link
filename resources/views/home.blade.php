@extends('layouts.preview')

@section('title', 'Home temporária')

@section('content')
    @php
        $pages = [
            [
                'title' => 'Login',
                'description' => 'Formulário de entrada com e-mail, senha e recuperação de acesso.',
                'route' => route('login'),
                'path' => 'GET /login',
                'kind' => 'Autenticação',
            ],
            [
                'title' => 'Cadastro',
                'description' => 'Criação de conta com nome, e-mail, senha e confirmação.',
                'route' => route('register'),
                'path' => 'GET /register',
                'kind' => 'Autenticação',
            ],
            [
                'title' => 'Recuperar senha',
                'description' => 'Solicitação de link de recuperação com mensagem genérica.',
                'route' => route('password.request'),
                'path' => 'GET /forgot-password',
                'kind' => 'Autenticação',
            ],
            [
                'title' => 'Redefinir senha',
                'description' => 'Definição de nova senha a partir de um token de recuperação.',
                'route' => route('password.reset', ['token' => 'preview-token']),
                'path' => 'GET /reset-password/{token}',
                'kind' => 'Autenticação',
            ],
            [
                'title' => 'Dashboard',
                'description' => 'Prévia do painel com KPIs, lista de links e ações principais. Requer login.',
                'route' => route('dashboard'),
                'path' => 'GET /dashboard',
                'kind' => 'Aplicação',
            ],
            [
                'title' => 'Link não encontrado',
                'description' => 'Página 404 para slugs inexistentes ou removidos.',
                'route' => route('preview.404'),
                'path' => '404',
                'kind' => 'Erro',
            ],
            [
                'title' => 'Link expirado',
                'description' => 'Página 410 para links cuja data de expiração já passou.',
                'route' => route('preview.410'),
                'path' => '410',
                'kind' => 'Erro',
            ],
            [
                'title' => 'Sem permissão',
                'description' => 'Página 403 para acesso negado a um recurso protegido.',
                'route' => route('preview.403'),
                'path' => '403',
                'kind' => 'Erro',
            ],
            [
                'title' => 'Erro interno',
                'description' => 'Página 500 para falhas inesperadas da aplicação.',
                'route' => route('preview.500'),
                'path' => '500',
                'kind' => 'Erro',
            ],
        ];
    @endphp

    <section class="relative overflow-hidden border-b border-[#262626]">
        <div class="pointer-events-none absolute -top-40 left-1/2 h-96 w-96 -translate-x-1/2 rounded-full bg-[#3B82F6]/15 blur-3xl"></div>

        <div class="relative mx-auto max-w-6xl px-6 py-16 lg:py-24">
            <span class="inline-flex items-center gap-2 rounded-full border border-[#404040] bg-[#141414] px-3 py-1.5 text-xs font-medium text-[#D4D4D4]">
                <span class="h-2 w-2 rounded-full bg-[#3B82F6]"></span>
                Ambiente temporário de validação
            </span>

            <h1 class="mt-6 max-w-3xl text-4xl font-semibold tracking-[-0.04em] text-white sm:text-5xl lg:text-6xl">
                Teste as telas do EncurtaLink.
            </h1>
            <p class="mt-5 max-w-2xl text-base leading-7 text-[#A3A3A3]">
                Navegue pelas páginas de autenticação, pelo dashboard e pelas telas de erro enquanto o backend ainda está em construção.
                Todos os formulários são apenas visuais.
            </p>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-xl bg-[#3B82F6] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#2563EB] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6] focus-visible:ring-offset-2 focus-visible:ring-offset-[#0A0A0A]">
                    Abrir login
                </a>
                <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-xl border border-[#404040] bg-[#141414] px-5 py-3 text-sm font-semibold text-[#F5F5F5] transition hover:border-[#525252] hover:bg-[#171717] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">
                    Criar conta
                </a>
                <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center rounded-xl border border-transparent px-5 py-3 text-sm font-semibold text-[#A3A3A3] transition hover:bg-[#171717] hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">
                    Ver dashboard
                </a>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-6 py-12 lg:py-16">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#60A5FA]">Mapa da prévia</p>
                <h2 class="mt-2 text-2xl font-semibold tracking-tight text-white">Páginas disponíveis</h2>
            </div>
            <p class="text-sm text-[#737373]">9 rotas de teste</p>
        </div>

        <div class="mt-6 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($pages as $page)
                <a
                    href="{{ $page['route'] }}"
                    class="group flex min-h-48 flex-col rounded-2xl border-2 border-[#404040] bg-[#141414] p-6 transition hover:border-[#525252] hover:bg-[#171717] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6] focus-visible:ring-offset-2 focus-visible:ring-offset-[#0A0A0A]"
                >
                    <div class="flex items-center justify-between gap-3">
                        <span class="rounded-full border border-[#404040] px-2.5 py-1 text-[10px] font-medium uppercase tracking-[0.16em] text-[#A3A3A3]">{{ $page['kind'] }}</span>
                        <span class="text-xs font-mono text-[#737373]">{{ $page['path'] }}</span>
                    </div>

                    <h3 class="mt-5 text-lg font-semibold tracking-tight text-white">{{ $page['title'] }}</h3>
                    <p class="mt-2 flex-1 text-sm leading-6 text-[#A3A3A3]">{{ $page['description'] }}</p>

                    <span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-[#60A5FA] transition group-hover:gap-3">
                        Abrir página
                        <span aria-hidden="true">→</span>
                    </span>
                </a>
            @endforeach
        </div>

        <div class="mt-10 rounded-2xl border-2 border-[#404040] bg-[#141414] p-6 sm:p-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h2 class="text-lg font-semibold tracking-tight text-white">Rotas rápidas</h2>
                    <p class="mt-2 max-w-2xl text-sm leading-6 text-[#A3A3A3]">
                        Use os endereços abaixo para abrir cada tela diretamente. As rotas de erro são disparadas por <code class="rounded bg-[#0A0A0A] px-1.5 py-0.5 font-mono text-xs text-[#D4D4D4]">abort()</code> para exercitar as views reais.
                    </p>
                </div>
                <a href="{{ route('preview.404') }}" class="inline-flex shrink-0 items-center justify-center rounded-xl border border-[#404040] px-4 py-2.5 text-sm font-semibold text-[#D4D4D4] transition hover:border-[#525252] hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">
                    Testar 404
                </a>
            </div>

            <div class="mt-6 grid gap-2 text-xs sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($pages as $page)
                    <a href="{{ $page['route'] }}" class="flex items-center justify-between gap-3 rounded-xl border border-[#262626] bg-[#0A0A0A] px-3.5 py-2.5 font-mono text-[#A3A3A3] transition hover:border-[#404040] hover:text-white">
                        <span>{{ $page['path'] }}</span>
                        <span aria-hidden="true" class="text-[#60A5FA]">→</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endsection
