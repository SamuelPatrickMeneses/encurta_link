@extends('layouts.auth')

@section('title', 'Redefinir senha')

@section('content')
    <div class="rounded-2xl border border-[#E5E5E5] bg-white p-7 shadow-sm sm:p-8">
        <div class="mb-8">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#EFF6FF] text-[#2563EB]">
                <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" aria-hidden="true">
                    <path d="M7.5 10V7.5a4.5 4.5 0 1 1 9 0V10M6 10h12a1.5 1.5 0 0 1 1.5 1.5v7A1.5 1.5 0 0 1 18 20H6a1.5 1.5 0 0 1-1.5-1.5v-7A1.5 1.5 0 0 1 6 10Z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <p class="mt-5 text-xs font-semibold uppercase tracking-[0.2em] text-[#3B82F6]">Novo acesso</p>
            <h1 class="mt-3 text-2xl font-semibold tracking-[-0.03em] text-[#171717]">Redefinir senha</h1>
            <p class="mt-2 text-sm leading-6 text-[#737373]">Escolha uma nova senha para concluir a recuperação da conta.</p>
        </div>

        <form onsubmit="event.preventDefault()" class="space-y-5">
            <input type="hidden" name="token" value="{{ $token }}">

            <div>
                <label for="email" class="block text-sm font-medium text-[#404040]">E-mail</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ $email }}"
                    readonly
                    class="mt-2 block w-full rounded-xl border border-[#E5E5E5] bg-[#FAFAFA] px-4 py-3 text-sm text-[#525252] outline-none"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-[#404040]">Nova senha</label>
                <div class="relative mt-2">
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="new-password"
                        placeholder="Crie uma nova senha"
                        class="block w-full rounded-xl border border-[#D4D4D4] bg-white px-4 py-3 pr-24 text-sm text-[#171717] outline-none transition placeholder:text-[#A3A3A3] focus:border-[#3B82F6] focus:ring-4 focus:ring-[#3B82F6]/10"
                    >
                    <button type="button" data-password-toggle="password" class="absolute inset-y-0 right-2 my-auto rounded-lg px-3 py-1.5 text-xs font-semibold text-[#737373] transition hover:bg-[#F5F5F5] hover:text-[#171717] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">Mostrar</button>
                </div>
                <p class="mt-2 text-xs leading-5 text-[#737373]">Use pelo menos 8 caracteres, com letras e números.</p>
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-[#404040]">Confirmar nova senha</label>
                <div class="relative mt-2">
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        autocomplete="new-password"
                        placeholder="Repita a nova senha"
                        class="block w-full rounded-xl border border-[#D4D4D4] bg-white px-4 py-3 pr-24 text-sm text-[#171717] outline-none transition placeholder:text-[#A3A3A3] focus:border-[#3B82F6] focus:ring-4 focus:ring-[#3B82F6]/10"
                    >
                    <button type="button" data-password-toggle="password_confirmation" class="absolute inset-y-0 right-2 my-auto rounded-lg px-3 py-1.5 text-xs font-semibold text-[#737373] transition hover:bg-[#F5F5F5] hover:text-[#171717] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">Mostrar</button>
                </div>
            </div>

            <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl bg-[#2563EB] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#1D4ED8] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#3B82F6]/25">
                Redefinir senha
            </button>
        </form>

        <div class="mt-5 flex flex-col gap-2 rounded-xl border border-dashed border-[#D4D4D4] bg-[#FAFAFA] px-4 py-3 text-xs leading-5 text-[#737373] sm:flex-row sm:items-center sm:justify-between">
            <span>Token de demonstração: <code class="font-mono text-[#525252]">{{ \Illuminate\Support\Str::limit($token, 24) }}</code></span>
            <a href="{{ route('password.request') }}" class="font-semibold text-[#2563EB] transition hover:text-[#1D4ED8] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">Pedir novo link</a>
        </div>

        <p class="mt-7 rounded-xl border border-dashed border-[#D4D4D4] bg-[#FAFAFA] px-4 py-3 text-center text-xs leading-5 text-[#737373]">
            Prévia visual temporária. O envio do formulário não está conectado.
        </p>
    </div>
@endsection
