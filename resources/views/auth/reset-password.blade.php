@extends('layouts.auth')

@section('title', 'Redefinir senha')

@section('content')
    <div class="rounded-2xl border border-[#404040] bg-[#141414] p-7 sm:p-8">
        <div class="mb-8">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#0B1220] text-[#60A5FA]">
                <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" aria-hidden="true">
                    <path d="M7.5 10V7.5a4.5 4.5 0 1 1 9 0V10M6 10h12a1.5 1.5 0 0 1 1.5 1.5v7A1.5 1.5 0 0 1 18 20H6a1.5 1.5 0 0 1-1.5-1.5v-7A1.5 1.5 0 0 1 6 10Z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <p class="mt-5 text-xs font-semibold uppercase tracking-[0.2em] text-[#60A5FA]">Novo acesso</p>
            <h1 class="mt-3 text-2xl font-semibold tracking-[-0.03em] text-[#F5F5F5]">Redefinir senha</h1>
            <p class="mt-2 text-sm leading-6 text-[#A3A3A3]">Escolha uma nova senha para concluir a recuperação da conta.</p>
        </div>

        @include('auth.partials.feedback')

        <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
            @csrf
            <input type="hidden" name="token" value="{{ old('token', $token) }}">

            <div>
                <label for="email" class="block text-sm font-medium text-[#D4D4D4]">E-mail</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email', $email) }}"
                    readonly
                    @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                    class="mt-2 block w-full rounded-xl border border-[#404040] bg-[#0A0A0A] px-4 py-3 text-sm text-[#D4D4D4] outline-none"
                >
                @error('email')
                    <p id="email-error" class="mt-1.5 text-xs text-[#DC2626]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-[#D4D4D4]">Nova senha</label>
                <div class="relative mt-2">
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="new-password"
                        placeholder="Crie uma nova senha"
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
                <label for="password_confirmation" class="block text-sm font-medium text-[#D4D4D4]">Confirmar nova senha</label>
                <div class="relative mt-2">
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        autocomplete="new-password"
                        placeholder="Repita a nova senha"
                        class="block w-full rounded-xl border border-[#404040] bg-[#141414] px-4 py-3 pr-24 text-sm text-[#F5F5F5] outline-none transition placeholder:text-[#A3A3A3] focus:border-[#3B82F6] focus:ring-4 focus:ring-[#3B82F6]/10"
                    >
                    <button type="button" data-password-toggle="password_confirmation" class="absolute inset-y-0 right-2 my-auto rounded-lg px-3 py-1.5 text-xs font-semibold text-[#A3A3A3] transition hover:bg-[#262626] hover:text-[#F5F5F5] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">Mostrar</button>
                </div>
            </div>

            <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl bg-[#2563EB] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#1D4ED8] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#3B82F6]/25">
                Redefinir senha
            </button>
        </form>

        <p class="mt-5 text-center text-sm text-[#A3A3A3]">
            O link expirou ou não funciona?
            <a href="{{ route('password.request') }}" class="font-semibold text-[#60A5FA] transition hover:text-[#93C5FD] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">Pedir novo link</a>
        </p>
    </div>
@endsection
