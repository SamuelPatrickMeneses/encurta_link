<!DOCTYPE html>
<html lang="pt-BR" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Autenticação') · EncurtaLink</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body class="min-h-full bg-[#F5F5F5] text-[#171717] antialiased selection:bg-[#3B82F6] selection:text-white">
    <main class="grid min-h-screen lg:grid-cols-[1.05fr_1fr]">
        <aside class="relative hidden overflow-hidden border-r border-[#262626] bg-[#0A0A0A] p-10 text-white lg:flex lg:flex-col lg:justify-between">
            <div
                class="pointer-events-none absolute inset-0 opacity-80"
                style="background-image: radial-gradient(circle at 18% 8%, rgba(59, 130, 246, 0.24), transparent 42%), linear-gradient(rgba(255, 255, 255, 0.04) 1px, transparent 1px), linear-gradient(90deg, rgba(255, 255, 255, 0.04) 1px, transparent 1px); background-size: auto, 48px 48px, 48px 48px;"
            ></div>

            <div class="relative">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#3B82F6] text-sm font-bold text-white">EL</span>
                    <span class="text-sm font-semibold tracking-tight">EncurtaLink</span>
                </a>

                <div class="mt-24 max-w-md">
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#60A5FA]">Links curtos. Resultados claros.</p>
                    <h1 class="mt-5 text-4xl font-semibold leading-[1.08] tracking-[-0.04em] text-white">
                        Sua próxima campanha começa com um link.
                    </h1>
                    <p class="mt-5 max-w-sm text-sm leading-6 text-[#A3A3A3]">
                        Crie, compartilhe e acompanhe cada acesso em uma interface direta, feita para quem precisa de respostas rápidas.
                    </p>
                </div>
            </div>

            <div class="relative grid max-w-md gap-3 text-sm text-[#D4D4D4]">
                <div class="flex items-center gap-3 rounded-xl border border-[#262626] bg-[#141414]/80 px-4 py-3">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#3B82F6]/15 text-[#60A5FA]">01</span>
                    <span>Links prontos em segundos, sem etapas desnecessárias.</span>
                </div>
                <div class="flex items-center gap-3 rounded-xl border border-[#262626] bg-[#141414]/80 px-4 py-3">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#3B82F6]/15 text-[#60A5FA]">02</span>
                    <span>Expiração e permissões sob o seu controle.</span>
                </div>
                <div class="flex items-center gap-3 rounded-xl border border-[#262626] bg-[#141414]/80 px-4 py-3">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#3B82F6]/15 text-[#60A5FA]">03</span>
                    <span>Cliques acompanhados em um painel simples.</span>
                </div>
            </div>
        </aside>

        <section class="flex min-h-screen flex-col bg-[#F5F5F5] px-6 py-8 sm:px-10">
            <div class="flex items-center justify-between gap-4">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-3 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6] lg:hidden">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#3B82F6] text-sm font-bold text-white">EL</span>
                    <span class="text-sm font-semibold tracking-tight">EncurtaLink</span>
                </a>

                <a href="{{ route('home') }}" class="ml-auto inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-medium text-[#737373] transition hover:bg-white hover:text-[#171717] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">
                    <span aria-hidden="true">←</span>
                    Voltar à home
                </a>
            </div>

            <div class="flex flex-1 items-center justify-center py-10">
                <div class="w-full max-w-[420px]">
                    @yield('content')
                </div>
            </div>

            <p class="text-center text-xs text-[#737373]">Prévia visual temporária · Os formulários não enviam dados.</p>
        </section>
    </main>

    <script>
        document.querySelectorAll('[data-password-toggle]').forEach((button) => {
            button.addEventListener('click', () => {
                const input = document.getElementById(button.dataset.passwordToggle);

                if (!input) {
                    return;
                }

                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                button.textContent = isPassword ? 'Ocultar' : 'Mostrar';
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
