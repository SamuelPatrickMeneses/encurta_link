@extends('layouts.auth')

@section('title', 'Recuperar senha')

@section('content')
    <div class="rounded-2xl border border-[#E5E5E5] bg-white p-7 shadow-sm sm:p-8">
        <div class="mb-8">
            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#EFF6FF] text-[#2563EB]">
                <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" aria-hidden="true">
                    <path d="M4 7.5 12 13l8-5.5M5.5 5h13A1.5 1.5 0 0 1 20 6.5v11a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 17.5v-11A1.5 1.5 0 0 1 5.5 5Z" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
            <p class="mt-5 text-xs font-semibold uppercase tracking-[0.2em] text-[#3B82F6]">Acesso à conta</p>
            <h1 class="mt-3 text-2xl font-semibold tracking-[-0.03em] text-[#171717]">Recuperar senha</h1>
            <p class="mt-2 text-sm leading-6 text-[#737373]">Informe o e-mail da conta. Enviaremos um link para definir uma nova senha.</p>
        </div>

        @include('auth.partials.feedback')

        <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-[#404040]">E-mail</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    autocomplete="email"
                    value="{{ old('email') }}"
                    placeholder="voce@exemplo.com"
                    @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                    class="mt-2 block w-full rounded-xl border border-[#D4D4D4] bg-white px-4 py-3 text-sm text-[#171717] outline-none transition placeholder:text-[#A3A3A3] focus:border-[#3B82F6] focus:ring-4 focus:ring-[#3B82F6]/10"
                >
                @error('email')
                    <p id="email-error" class="mt-1.5 text-xs text-[#DC2626]">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="inline-flex w-full items-center justify-center rounded-xl bg-[#2563EB] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#1D4ED8] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#3B82F6]/25">
                Enviar link de recuperação
            </button>
        </form>

        <div class="mt-5 rounded-xl border border-[#BFDBFE] bg-[#EFF6FF] px-4 py-3 text-sm leading-6 text-[#1E40AF]">
            Por segurança, a confirmação será sempre genérica: “Se o e-mail existir, você receberá um link.”
        </div>

        <p class="mt-6 text-center text-sm text-[#737373]">
            <a href="{{ route('login') }}" class="font-semibold text-[#2563EB] transition hover:text-[#1D4ED8] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">Voltar ao login</a>
        </p>

    </div>
@endsection
