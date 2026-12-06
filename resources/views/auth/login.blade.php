@extends('layouts.auth')

@section('title', 'Entrar')

@section('content')
    <div class="rounded-2xl border border-[#404040] bg-[#141414] p-7 sm:p-8">
        <div class="mb-8">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#60A5FA]">Acessar conta</p>
            <h1 class="mt-3 text-2xl font-semibold tracking-[-0.03em] text-[#F5F5F5]">Entrar</h1>
            <p class="mt-2 text-sm leading-6 text-[#A3A3A3]">Use seu e-mail e senha para acessar o dashboard.</p>
        </div>

        @if ($errors->any())
            <div role="alert" class="mb-6 rounded-xl border border-[#7F1D1D] bg-[#2A1212] px-4 py-3 text-sm text-[#FCA5A5]">
                <p class="font-semibold">Não foi possível entrar.</p>
                <ul class="mt-1 list-inside list-disc space-y-1 text-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('status'))
            <div role="status" class="mb-6 rounded-xl border border-[#1E3A8A] bg-[#0B1220] px-4 py-3 text-sm text-[#93C5FD]">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-[#D4D4D4]">E-mail</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    autocomplete="email"
                    autofocus
                    value="{{ old('email') }}"
                    placeholder="voce@exemplo.com"
                    @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                    class="mt-2 block w-full rounded-xl border border-[#404040] bg-[#141414] px-4 py-3 text-sm text-[#F5F5F5] outline-none transition placeholder:text-[#A3A3A3] focus:border-[#3B82F6] focus:ring-4 focus:ring-[#3B82F6]/10"
                >
                @error('email')
                    <p id="email-error" class="mt-1.5 text-xs text-[#DC2626]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <div class="flex items-center justify-between gap-3">
                    <label for="password" class="block text-sm font-medium text-[#D4D4D4]">Senha</label>
                    <a href="{{ route('password.request') }}" class="rounded text-xs font-semibold text-[#60A5FA] transition hover:text-[#93C5FD] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">Esqueci minha senha</a>
                </div>
                <div class="relative mt-2">
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        placeholder="Sua senha"
                        @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                        class="block w-full rounded-xl border border-[#404040] bg-[#141414] px-4 py-3 pr-24 text-sm text-[#F5F5F5] outline-none transition placeholder:text-[#A3A3A3] focus:border-[#3B82F6] focus:ring-4 focus:ring-[#3B82F6]/10"
                    >
                    <button type="button" data-password-toggle="password" class="absolute inset-y-0 right-2 my-auto rounded-lg px-3 py-1.5 text-xs font-semibold text-[#A3A3A3] transition hover:bg-[#262626] hover:text-[#F5F5F5] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">Mostrar</button>
                </div>
                @error('password')
                    <p id="password-error" class="mt-1.5 text-xs text-[#DC2626]">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2.5 text-sm text-[#D4D4D4]">
                <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="h-4 w-4 rounded border-[#404040] accent-[#3B82F6]">
                Lembrar de mim
            </label>

            <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl bg-[#2563EB] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#1D4ED8] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#3B82F6]/25">
                Entrar
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-[#A3A3A3]">
            Ainda não tem conta?
            <a href="{{ route('register') }}" class="font-semibold text-[#60A5FA] transition hover:text-[#93C5FD] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">Criar conta</a>
        </p>

        @if (app()->environment(['local', 'testing']))
            <div class="mt-7 rounded-xl border border-dashed border-[#1E3A8A] bg-[#0B1220] px-4 py-3 text-xs leading-6 text-[#93C5FD]">
                <p class="font-semibold uppercase tracking-[0.14em]">Contas de teste</p>
                <p class="mt-1 font-mono">admin@encurta.test · password</p>
                <p class="font-mono">samuel@encurta.test · password</p>
                <p class="font-mono">demo@encurta.test · demo1234</p>
            </div>
        @endif
    </div>
@endsection
