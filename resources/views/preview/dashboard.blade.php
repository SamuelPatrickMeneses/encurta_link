@extends('layouts.preview')

@section('title', 'Dashboard')

@section('content')
    @php
        $links = [
            ['slug' => 'Ab3x', 'url' => 'https://exemplo.com/campanha-de-lancamento', 'clicks' => 1842, 'status' => 'Ativo'],
            ['slug' => 'K9mP', 'url' => 'https://exemplo.com/artigo/guia-de-links', 'clicks' => 731, 'status' => 'Ativo'],
            ['slug' => 'Q2vN', 'url' => 'https://exemplo.com/evento/inscricao', 'clicks' => 426, 'status' => 'Ativo'],
            ['slug' => 'Z7tR', 'url' => 'https://exemplo.com/relatorio-trimestral', 'clicks' => 118, 'status' => 'Expira em 3 dias'],
        ];

        $links = array_map(
            static fn (array $link): array => [
                ...$link,
                'short_url' => \App\Models\Link::shortUrlFor($link['slug']),
            ],
            $links,
        );

        $created = session('created_link');

        if (is_array($created) && isset($created['slug'], $created['url']) && is_string($created['slug']) && is_string($created['url'])) {
            $createdExpiresAt = isset($created['expires_at']) && is_string($created['expires_at'])
                ? \Carbon\CarbonImmutable::parse($created['expires_at'])
                : null;

            array_unshift($links, [
                'slug' => $created['slug'],
                'url' => $created['url'],
                'clicks' => 0,
                'status' => $createdExpiresAt === null ? 'Ativo' : 'Expira em ' . $createdExpiresAt->diffForHumans(),
                'short_url' => \App\Models\Link::shortUrlFor($created['slug']),
            ]);
        }
    @endphp

    <section class="mx-auto max-w-6xl px-6 py-10 lg:py-14">
        <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#60A5FA]">Prévia do dashboard</p>
                <h1 class="mt-2 text-3xl font-semibold tracking-[-0.04em] text-white">Visão geral</h1>
                <p class="mt-2 text-sm leading-6 text-[#A3A3A3]">Acompanhe os links e os cliques da sua conta.</p>
            </div>

            <button type="button" data-open-create-link class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#3B82F6] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#2563EB] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6] focus-visible:ring-offset-2 focus-visible:ring-offset-[#0A0A0A]">
                <span class="text-lg leading-none">+</span>
                Criar link
            </button>
        </div>

        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['label' => 'Links ativos', 'value' => '24', 'detail' => '+3 este mês'],
                ['label' => 'Cliques totais', 'value' => '8.492', 'detail' => 'Todos os links'],
                ['label' => 'Cliques hoje', 'value' => '327', 'detail' => '+18% vs. ontem'],
                ['label' => 'Taxa de conclusão', 'value' => '98,2%', 'detail' => 'Redirecionamentos'],
            ] as $kpi)
                <div class="rounded-2xl border-2 border-[#404040] bg-[#141414] p-5">
                    <p class="text-xs font-medium uppercase tracking-[0.14em] text-[#737373]">{{ $kpi['label'] }}</p>
                    <p class="mt-3 text-3xl font-semibold tracking-[-0.04em] text-white">{{ $kpi['value'] }}</p>
                    <p class="mt-2 text-xs text-[#60A5FA]">{{ $kpi['detail'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-6 rounded-2xl border-2 border-[#404040] bg-[#141414]">
            <div class="flex flex-col gap-4 border-b border-[#262626] p-6 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-lg font-semibold tracking-tight text-white">Seus links</h2>
                    <p class="mt-1 text-sm text-[#737373]">Busca, filtros e paginação entram na versão final.</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="rounded-lg border border-[#404040] bg-[#0A0A0A] px-3 py-2 text-xs text-[#A3A3A3]">Todos</span>
                    <span class="rounded-lg border border-[#262626] px-3 py-2 text-xs text-[#737373]">Ativos</span>
                </div>
            </div>

            <div id="links-list" class="divide-y divide-[#262626]">
                @foreach ($links as $link)
                    @include('links._card', ['link' => $link])
                @endforeach
            </div>

            <div class="flex items-center justify-between border-t border-[#262626] px-6 py-4 text-xs text-[#737373]">
                <span>Mostrando 4 de 24 links</span>
                <div class="flex items-center gap-2">
                    <span class="rounded-lg border border-[#262626] px-2.5 py-1.5">Anterior</span>
                    <span class="rounded-lg bg-[#1D4ED8] px-2.5 py-1.5 font-semibold text-white">1</span>
                    <span class="rounded-lg border border-[#262626] px-2.5 py-1.5">Próxima</span>
                </div>
            </div>
        </div>

        <dialog
            id="create-link-modal"
            data-has-errors="{{ $errors->any() ? 'true' : 'false' }}"
            class="inset-0 m-auto max-h-[calc(100vh-2rem)] w-full max-w-lg overflow-y-auto rounded-2xl border border-[#404040] bg-[#141414] p-0 text-left text-white backdrop:bg-black/70 backdrop:backdrop-blur-sm"
        >
            <div class="p-6">
                <div class="mb-5 flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#60A5FA]">Novo link</p>
                        <h2 class="mt-2 text-xl font-semibold tracking-tight text-white">Criar link</h2>
                        <p class="mt-1 text-sm text-[#A3A3A3]">Cole a URL de destino e escolha uma expiração opcional.</p>
                    </div>
                    <button
                        type="button"
                        data-close-create-link
                        aria-label="Fechar"
                        class="rounded-lg border border-[#404040] px-2.5 py-1.5 text-sm text-[#A3A3A3] transition hover:border-[#525252] hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]"
                    >
                        ×
                    </button>
                </div>

                @include('links._form')
            </div>
        </dialog>

        <p class="mt-6 rounded-xl border border-dashed border-[#404040] px-4 py-3 text-center text-xs text-[#737373]">
            Prévia visual temporária. As ações do dashboard ainda não estão conectadas.
        </p>
    </section>
@endsection
