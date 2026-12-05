@extends('layouts.auth')

@section('title', 'Criar conta')

@section('content')
    <div class="rounded-2xl border border-[#E5E5E5] bg-white p-7 shadow-sm sm:p-8">
        <div class="mb-8">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-[#3B82F6]">Nova conta</p>
            <h1 class="mt-3 text-2xl font-semibold tracking-[-0.03em] text-[#171717]">Criar conta</h1>
            <p class="mt-2 text-sm leading-6 text-[#737373]">Comece a encurtar e acompanhar seus links em poucos segundos.</p>
        </div>

        <form onsubmit="event.preventDefault()" class="space-y-5">
            <div>
                <label for="name" class="block text-sm font-medium text-[#404040]">Nome</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    autocomplete="name"
                    placeholder="Seu nome"
                    class="mt-2 block w-full rounded-xl border border-[#D4D4D4] bg-white px-4 py-3 text-sm text-[#171717] outline-none transition placeholder:text-[#A3A3A3] focus:border-[#3B82F6] focus:ring-4 focus:ring-[#3B82F6]/10"
                >
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-[#404040]">E-mail</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    autocomplete="email"
                    placeholder="voce@exemplo.com"
                    class="mt-2 block w-full rounded-xl border border-[#D4D4D4] bg-white px-4 py-3 text-sm text-[#171717] outline-none transition placeholder:text-[#A3A3A3] focus:border-[#3B82F6] focus:ring-4 focus:ring-[#3B82F6]/10"
                >
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-[#404040]">Senha</label>
                <div class="relative mt-2">
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="new-password"
                        placeholder="Crie uma senha"
                        class="block w-full rounded-xl border border-[#D4D4D4] bg-white px-4 py-3 pr-24 text-sm text-[#171717] outline-none transition placeholder:text-[#A3A3A3] focus:border-[#3B82F6] focus:ring-4 focus:ring-[#3B82F6]/10"
                    >
                    <button type="button" data-password-toggle="password" class="absolute inset-y-0 right-2 my-auto rounded-lg px-3 py-1.5 text-xs font-semibold text-[#737373] transition hover:bg-[#F5F5F5] hover:text-[#171717] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">Mostrar</button>
                </div>
                <p class="mt-2 text-xs leading-5 text-[#737373]">Use pelo menos 8 caracteres, com letras e números.</p>
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-[#404040]">Confirmar senha</label>
                <div class="relative mt-2">
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        autocomplete="new-password"
                        placeholder="Repita a senha"
                        class="block w-full rounded-xl border border-[#D4D4D4] bg-white px-4 py-3 pr-24 text-sm text-[#171717] outline-none transition placeholder:text-[#A3A3A3] focus:border-[#3B82F6] focus:ring-4 focus:ring-[#3B82F6]/10"
                    >
                    <button type="button" data-password-toggle="password_confirmation" class="absolute inset-y-0 right-2 my-auto rounded-lg px-3 py-1.5 text-xs font-semibold text-[#737373] transition hover:bg-[#F5F5F5] hover:text-[#171717] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">Mostrar</button>
                </div>
            </div>

            <label class="flex items-start gap-2.5 text-sm leading-6 text-[#525252]">
                <input type="checkbox" name="terms" value="1" class="mt-0.5 h-4 w-4 rounded border-[#D4D4D4] accent-[#3B82F6]">
                Concordo com os termos de uso e a política de privacidade.
            </label>

            <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl bg-[#2563EB] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#1D4ED8] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#3B82F6]/25">
                Criar conta
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-[#737373]">
            Já tenho conta.
            <a href="{{ route('login') }}" class="font-semibold text-[#2563EB] transition hover:text-[#1D4ED8] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">Entrar</a>
        </p>

        <p class="mt-7 rounded-xl border border-dashed border-[#D4D4D4] bg-[#FAFAFA] px-4 py-3 text-center text-xs leading-5 text-[#737373]">
            Prévia visual temporária. O envio do formulário não está conectado.
        </p>
    </div>
@endsection
