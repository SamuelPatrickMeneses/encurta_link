@extends('layouts.auth')

@section('title', 'Entrar')

@section('content')
    <div class="rounded-2xl border border-[#E5E5E5] bg-white p-7 shadow-sm sm:p-8">
        <div class="mb-8">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#3B82F6]">Acessar conta</p>
            <h1 class="mt-3 text-2xl font-semibold tracking-[-0.03em] text-[#171717]">Entrar</h1>
            <p class="mt-2 text-sm leading-6 text-[#737373]">Use seu e-mail e senha para acessar o dashboard.</p>
        </div>

        @if ($errors->any())
            <div role="alert" class="mb-6 rounded-xl border border-[#FECACA] bg-[#FEF2F2] px-4 py-3 text-sm text-[#991B1B]">
                <p class="font-semibold">Não foi possível entrar.</p>
                <ul class="mt-1 list-inside list-disc space-y-1 text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('status'))
            <div role="status" class="mb-6 rounded-xl border border-[#BFDBFE] bg-[#EFF6FF] px-4 py-3 text-sm text-[#1E40AF]">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-[#404040]">E-mail</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    autocomplete="email"
                    autofocus
                    value="{{ old('email') }}"
                    placeholder="voce@exemplo.com"
                    @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                    class="mt-2 block w-full rounded-xl border border-[#D4D4D4] bg-white px-4 py-3 text-sm text-[#171717] outline-none transition placeholder:text-[#A3A3A3] focus:border-[#3B82F6] focus:ring-4 focus:ring-[#3B82F6]/10"
                >
                @error('email')
                    <p id="email-error" class="mt-1.5 text-xs text-[#DC2626]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <div class="flex items-center justify-between gap-3">
                    <label for="password" class="block text-sm font-medium text-[#404040]">Senha</label>
                    <a href="{{ route('password.request') }}" class="rounded text-xs font-semibold text-[#2563EB] transition hover:text-[#1D4ED8] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">Esqueci minha senha</a>
                </div>
                <div class="relative mt-2">
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        placeholder="Sua senha"
                        @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                        class="block w-full rounded-xl border border-[#D4D4D4] bg-white px-4 py-3 pr-24 text-sm text-[#171717] outline-none transition placeholder:text-[#A3A3A3] focus:border-[#3B82F6] focus:ring-4 focus:ring-[#3B82F6]/10"
                    >
                    <button type="button" data-password-toggle="password" class="absolute inset-y-0 right-2 my-auto rounded-lg px-3 py-1.5 text-xs font-semibold text-[#737373] transition hover:bg-[#F5F5F5] hover:text-[#171717] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">Mostrar</button>
                </div>
                @error('password')
                    <p id="password-error" class="mt-1.5 text-xs text-[#DC2626]">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2.5 text-sm text-[#525252]">
                <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="h-4 w-4 rounded border-[#D4D4D4] accent-[#3B82F6]">
                Lembrar de mim
            </label>

            <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl bg-[#2563EB] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#1D4ED8] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#3B82F6]/25">
                Entrar
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-[#737373]">
            Ainda não tem conta?
            <a href="{{ route('register') }}" class="font-semibold text-[#2563EB] transition hover:text-[#1D4ED8] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">Criar conta</a>
        </p>

        @if (app()->environment(['local', 'testing']))
            <div class="mt-7 rounded-xl border border-dashed border-[#BFDBFE] bg-[#EFF6FF] px-4 py-3 text-xs leading-6 text-[#1E40AF]">
                <p class="font-semibold uppercase tracking-[0.14em]">Contas de teste</p>
                <p class="mt-1 font-mono">admin@encurta.test · password</p>
                <p class="font-mono">samuel@encurta.test · password</p>
                <p class="font-mono">demo@encurta.test · demo1234</p>
            </div>
        @endif
    </div>
@endsection
