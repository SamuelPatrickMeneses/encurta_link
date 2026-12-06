<!DOCTYPE html>
<html lang="pt-BR" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'EncurtaLink') · EncurtaLink</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-full bg-[#0A0A0A] text-[#F5F5F5] antialiased selection:bg-[#3B82F6] selection:text-white">
    <div class="flex min-h-screen flex-col">
        <header class="border-b border-[#262626] bg-[#0A0A0A]/90 backdrop-blur">
            <div class="mx-auto flex w-full max-w-6xl items-center justify-between gap-4 px-6 py-4">
                <a href="{{ route('home') }}" class="flex items-center gap-3 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#3B82F6] text-sm font-bold text-white">EL</span>
                    <span class="text-sm font-semibold tracking-tight">EncurtaLink</span>
                </a>

                <nav class="flex items-center gap-2">
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-[#D4D4D4] transition hover:bg-[#171717] hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-lg border border-[#404040] px-3.5 py-2 text-sm font-semibold text-[#D4D4D4] transition hover:border-[#525252] hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">Sair</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-[#D4D4D4] transition hover:bg-[#171717] hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">Entrar</a>
                        <a href="{{ route('register') }}" class="rounded-lg bg-[#3B82F6] px-3.5 py-2 text-sm font-semibold text-white transition hover:bg-[#2563EB] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6] focus-visible:ring-offset-2 focus-visible:ring-offset-[#0A0A0A]">Criar conta</a>
                    @endauth
                </nav>
            </div>
        </header>

        <main class="flex-1">
            @yield('content')
        </main>

        <footer class="border-t border-[#262626]">
            <div class="mx-auto flex w-full max-w-6xl flex-col gap-3 px-6 py-8 text-xs text-[#737373] sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-3">
                    <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-[#3B82F6] text-[10px] font-bold text-white">EL</span>
                    <span>EncurtaLink · Links curtos. Resultados claros.</span>
                </div>
                <div class="flex items-center gap-4">
                    <a href="{{ route('login') }}" class="transition hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">Entrar</a>
                    <a href="{{ route('register') }}" class="transition hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">Criar conta</a>
                    <span>{{ date('Y') }}</span>
                </div>
            </div>
        </footer>
    </div>

    @stack('scripts')
</body>
</html>
