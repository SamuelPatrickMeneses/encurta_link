<!DOCTYPE html>
<html lang="pt-BR" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Dashboard') · EncurtaLink</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-full bg-[#0A0A0A] text-[#F5F5F5] antialiased selection:bg-[#3B82F6] selection:text-white">
    <div class="min-h-screen lg:flex">
        <aside class="hidden w-60 shrink-0 border-r border-[#262626] bg-[#0A0A0A] p-5 lg:flex lg:flex-col">
            <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-lg px-2 py-1.5 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#3B82F6] text-sm font-bold text-white">EL</span>
                <span class="text-sm font-semibold tracking-tight">EncurtaLink</span>
            </a>

            <nav class="mt-8 space-y-1" aria-label="Navegação principal">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 rounded-xl border border-[#1E3A8A] bg-[#0B1220] px-3.5 py-2.5 text-sm font-semibold text-[#93C5FD]">
                    <span class="h-2 w-2 rounded-full bg-[#3B82F6]"></span>
                    Dashboard
                </a>
                <a href="#links-list" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium text-[#A3A3A3] transition hover:bg-[#171717] hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">
                    <span class="h-2 w-2 rounded-full border border-[#525252]"></span>
                    Links
                </a>
                <span class="flex cursor-default items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium text-[#525252]">
                    <span class="h-2 w-2 rounded-full border border-[#404040]"></span>
                    Conta
                </span>
            </nav>

            <div class="mt-auto rounded-2xl border border-[#262626] bg-[#141414] p-4">
                <p class="text-xs font-medium uppercase tracking-[0.14em] text-[#737373]">Sessão</p>
                <p class="mt-2 truncate text-sm font-semibold text-white">{{ auth()->user()?->name }}</p>
                <p class="truncate text-xs text-[#737373]">{{ auth()->user()?->email }}</p>

                <form id="logout-form" method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl border border-[#404040] px-3 py-2 text-xs font-semibold text-[#D4D4D4] transition hover:border-[#525252] hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">
                        Sair
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="border-b border-[#262626] bg-[#0A0A0A]/90 backdrop-blur lg:hidden">
                <div class="flex items-center justify-between gap-4 px-5 py-4">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#3B82F6] text-xs font-bold text-white">EL</span>
                        <span class="text-sm font-semibold tracking-tight">EncurtaLink</span>
                    </a>

                    <button type="submit" form="logout-form" class="rounded-lg border border-[#404040] px-3 py-1.5 text-xs font-semibold text-[#D4D4D4] transition hover:border-[#525252] hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">Sair</button>
                </div>
            </header>

            <main class="flex-1">
                @yield('content')
            </main>

            <footer class="border-t border-[#262626] px-6 py-5 text-xs text-[#525252]">
                <div class="mx-auto flex w-full max-w-6xl items-center justify-between gap-4">
                    <span>EncurtaLink</span>
                    <span>{{ date('Y') }}</span>
                </div>
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
