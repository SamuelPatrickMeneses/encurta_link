@extends('layouts.public')

@section('title', 'Links curtos. Resultados claros.')

@section('content')
    <section class="relative overflow-hidden border-b border-[#262626]">
        <div class="pointer-events-none absolute -top-48 left-1/2 h-[32rem] w-[32rem] -translate-x-1/2 rounded-full bg-[#3B82F6]/15 blur-3xl"></div>
        <div
            class="pointer-events-none absolute inset-0 opacity-40"
            style="background-image: linear-gradient(rgba(255, 255, 255, 0.04) 1px, transparent 1px), linear-gradient(90deg, rgba(255, 255, 255, 0.04) 1px, transparent 1px); background-size: 56px 56px;"
        ></div>

        <div class="relative mx-auto grid max-w-6xl gap-14 px-6 py-20 lg:grid-cols-[1.05fr_0.95fr] lg:items-center lg:py-28">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full border border-[#404040] bg-[#141414] px-3 py-1.5 text-xs font-medium text-[#D4D4D4]">
                    <span class="h-2 w-2 rounded-full bg-[#3B82F6]"></span>
                    EncurtaLink
                </span>

                <h1 class="mt-6 max-w-2xl text-4xl font-semibold leading-[1.04] tracking-[-0.05em] text-white sm:text-5xl lg:text-6xl">
                    Links curtos.<br>
                    Resultados claros.
                </h1>

                <p class="mt-6 max-w-xl text-base leading-7 text-[#A3A3A3]">
                    Encurte, compartilhe e acompanhe cada acesso em uma interface direta.
                    Crie links com expiração e veja o que realmente acontece.
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center justify-center rounded-xl bg-[#3B82F6] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#2563EB] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6] focus-visible:ring-offset-2 focus-visible:ring-offset-[#0A0A0A]">
                            Ir para o dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center rounded-xl bg-[#3B82F6] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#2563EB] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6] focus-visible:ring-offset-2 focus-visible:ring-offset-[#0A0A0A]">
                            Criar conta
                        </a>
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center rounded-xl border border-[#404040] bg-[#141414] px-5 py-3 text-sm font-semibold text-[#F5F5F5] transition hover:border-[#525252] hover:bg-[#171717] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">
                            Entrar
                        </a>
                    @endauth
                </div>

                <div class="mt-10 inline-flex max-w-full items-center gap-3 rounded-2xl border border-[#262626] bg-[#141414] px-4 py-3">
                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#3B82F6]/15 text-[#60A5FA]">
                        <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" aria-hidden="true">
                            <path d="M9.5 14.5 14.5 9.5M7.5 16.5l-1 1a3.54 3.54 0 0 1-5-5l3-3a3.54 3.54 0 0 1 5 0M16.5 7.5l1-1a3.54 3.54 0 0 1 5 5l-3 3a3.54 3.54 0 0 1-5 0" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <code class="truncate font-mono text-sm text-[#D4D4D4]">encurta.link/QWIzeA</code>
                    <span class="shrink-0 rounded-full border border-[#404040] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-[0.12em] text-[#737373]">exemplo</span>
                </div>
            </div>

            <div class="relative">
                <div class="absolute -inset-4 rounded-[2rem] bg-[#3B82F6]/10 blur-3xl"></div>

                <div class="relative overflow-hidden rounded-3xl border-2 border-[#404040] bg-[#141414] p-5">
                    <div class="flex items-center justify-between border-b border-[#262626] pb-4">
                        <div>
                            <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-[#737373]">Dashboard</p>
                            <p class="mt-1 text-sm font-semibold text-white">Seus links</p>
                        </div>
                        <span class="rounded-lg bg-[#3B82F6] px-3 py-1.5 text-[10px] font-semibold text-white">Criar link</span>
                    </div>

                    <div class="mt-4 grid grid-cols-3 gap-2">
                        <div class="rounded-xl border border-[#262626] bg-[#0A0A0A] p-3">
                            <p class="text-[9px] uppercase tracking-[0.12em] text-[#737373]">Links</p>
                            <p class="mt-1 text-lg font-semibold text-white">24</p>
                        </div>
                        <div class="rounded-xl border border-[#262626] bg-[#0A0A0A] p-3">
                            <p class="text-[9px] uppercase tracking-[0.12em] text-[#737373]">Ativos</p>
                            <p class="mt-1 text-lg font-semibold text-white">20</p>
                        </div>
                        <div class="rounded-xl border border-[#262626] bg-[#0A0A0A] p-3">
                            <p class="text-[9px] uppercase tracking-[0.12em] text-[#737373]">Cliques</p>
                            <p class="mt-1 text-lg font-semibold text-white">8.492</p>
                        </div>
                    </div>

                    <div class="mt-3 space-y-2">
                        @foreach ([
                            ['slug' => 'QWIzeA', 'url' => 'exemplo.com/campanha', 'clicks' => '1.842'],
                            ['slug' => 'SzltUA', 'url' => 'exemplo.com/artigo', 'clicks' => '731'],
                            ['slug' => 'UTJ2Tg', 'url' => 'exemplo.com/evento', 'clicks' => '426'],
                        ] as $link)
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-[#262626] bg-[#0A0A0A] px-3 py-2.5">
                                <div class="min-w-0">
                                    <p class="truncate font-mono text-xs font-semibold text-[#60A5FA]">encurta.link/{{ $link['slug'] }}</p>
                                    <p class="truncate text-[10px] text-[#737373]">{{ $link['url'] }}</p>
                                </div>
                                <span class="shrink-0 text-xs font-semibold text-white">{{ $link['clicks'] }}</span>
                            </div>
                        @endforeach
                    </div>

                    <p class="mt-4 text-center text-[10px] uppercase tracking-[0.14em] text-[#525252]">Demonstração visual</p>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-6 py-16 lg:py-20">
        <div class="max-w-2xl">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#60A5FA]">Porquê o EncurtaLink</p>
            <h2 class="mt-3 text-2xl font-semibold tracking-[-0.03em] text-white sm:text-3xl">O essencial, sem ruído.</h2>
        </div>

        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['title' => 'Links curtos', 'description' => 'Transforme URLs longas em endereços fáceis de partilhar.'],
                ['title' => 'Expiração', 'description' => 'Defina quando um link deixa de estar disponível.'],
                ['title' => 'Estatísticas', 'description' => 'Acompanhe cliques e atividade dos seus links.'],
                ['title' => 'Velocidade', 'description' => 'Resolução rápida com cache e redirecionamento imediato.'],
            ] as $benefit)
                <div class="rounded-2xl border-2 border-[#404040] bg-[#141414] p-5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#3B82F6]/15 text-[#60A5FA]">
                        <span class="h-2 w-2 rounded-full bg-[#3B82F6]"></span>
                    </span>
                    <h3 class="mt-4 text-sm font-semibold text-white">{{ $benefit['title'] }}</h3>
                    <p class="mt-2 text-sm leading-6 text-[#A3A3A3]">{{ $benefit['description'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="border-t border-[#262626]">
        <div class="mx-auto flex max-w-6xl flex-col items-start justify-between gap-6 px-6 py-14 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-2xl font-semibold tracking-[-0.03em] text-white">Pronto para encurtar?</h2>
                <p class="mt-2 text-sm text-[#A3A3A3]">Crie a sua conta e comece com os primeiros links em poucos segundos.</p>
            </div>
            <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="inline-flex shrink-0 items-center justify-center rounded-xl bg-[#3B82F6] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#2563EB] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6] focus-visible:ring-offset-2 focus-visible:ring-offset-[#0A0A0A]">
                {{ auth()->check() ? 'Ir para o dashboard' : 'Criar conta' }}
            </a>
        </div>
    </section>
@endsection
