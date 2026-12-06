@extends('layouts.auth')

@section('title', 'Criar conta')

@section('content')
    <div class="rounded-2xl border border-[#404040] bg-[#141414] p-7 sm:p-8">
        <div class="mb-8">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#60A5FA]">Nova conta</p>
            <h1 class="mt-3 text-2xl font-semibold tracking-[-0.03em] text-[#F5F5F5]">Criar conta</h1>
            <p class="mt-2 text-sm leading-6 text-[#A3A3A3]">Comece a encurtar e acompanhar seus links em poucos segundos.</p>
        </div>

        @include('auth.partials.feedback')

        <form method="POST" action="{{ route('register.store') }}" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-[#D4D4D4]">Nome</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    autocomplete="name"
                    value="{{ old('name') }}"
                    placeholder="Seu nome"
                    @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                    class="mt-2 block w-full rounded-xl border border-[#404040] bg-[#141414] px-4 py-3 text-sm text-[#F5F5F5] outline-none transition placeholder:text-[#A3A3A3] focus:border-[#3B82F6] focus:ring-4 focus:ring-[#3B82F6]/10"
                >
                @error('name')
                    <p id="name-error" class="mt-1.5 text-xs text-[#DC2626]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-[#D4D4D4]">E-mail</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    autocomplete="email"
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
                <label for="password" class="block text-sm font-medium text-[#D4D4D4]">Senha</label>
                <div class="relative mt-2">
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="new-password"
                        placeholder="Crie uma senha"
                        @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                        class="block w-full rounded-xl border border-[#404040] bg-[#141414] px-4 py-3 pr-24 text-sm text-[#F5F5F5] outline-none transition placeholder:text-[#A3A3A3] focus:border-[#3B82F6] focus:ring-4 focus:ring-[#3B82F6]/10"
                    >
                    <button type="button" data-password-toggle="password" class="absolute inset-y-0 right-2 my-auto rounded-lg px-3 py-1.5 text-xs font-semibold text-[#A3A3A3] transition hover:bg-[#262626] hover:text-[#F5F5F5] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">Mostrar</button>
                </div>
                <p class="mt-2 text-xs leading-5 text-[#A3A3A3]">Use pelo menos 8 caracteres, com letras e números.</p>
                @error('password')
                    <p id="password-error" class="mt-1.5 text-xs text-[#DC2626]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-[#D4D4D4]">Confirmar senha</label>
                <div class="relative mt-2">
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        autocomplete="new-password"
                        placeholder="Repita a senha"
                        class="block w-full rounded-xl border border-[#404040] bg-[#141414] px-4 py-3 pr-24 text-sm text-[#F5F5F5] outline-none transition placeholder:text-[#A3A3A3] focus:border-[#3B82F6] focus:ring-4 focus:ring-[#3B82F6]/10"
                    >
                    <button type="button" data-password-toggle="password_confirmation" class="absolute inset-y-0 right-2 my-auto rounded-lg px-3 py-1.5 text-xs font-semibold text-[#A3A3A3] transition hover:bg-[#262626] hover:text-[#F5F5F5] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">Mostrar</button>
                </div>
            </div>

            <label class="flex items-start gap-2.5 text-sm leading-6 text-[#D4D4D4]">
                <input type="checkbox" name="terms" value="1" @checked(old('terms')) @error('terms') aria-invalid="true" aria-describedby="terms-error" @enderror class="mt-0.5 h-4 w-4 rounded border-[#404040] accent-[#3B82F6]">
                Concordo com os termos de uso e a política de privacidade.
            </label>
            @error('terms')
                <p id="terms-error" class="text-xs text-[#DC2626]">{{ $message }}</p>
            @enderror

            <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl bg-[#2563EB] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#1D4ED8] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#3B82F6]/25">
                Criar conta
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-[#A3A3A3]">
            Já tenho conta.
            <a href="{{ route('login') }}" class="font-semibold text-[#60A5FA] transition hover:text-[#93C5FD] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">Entrar</a>
        </p>

    </div>
@endsection
