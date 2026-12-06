<form
    id="create-link-form"
    method="POST"
    action="{{ route('links.store') }}"
    hx-post="{{ route('links.store') }}"
    hx-target="#links-list"
    hx-swap="afterbegin"
    class="space-y-5"
>
    @csrf

    @if ($errors->any())
        <div role="alert" class="rounded-xl border border-[#7F1D1D] bg-[#2A1212] px-4 py-3 text-sm text-[#FCA5A5]">
            <p class="font-semibold">Não foi possível criar o link.</p>
            <ul class="mt-1 list-inside list-disc space-y-1 text-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div>
        <label for="url" class="block text-sm font-medium text-[#D4D4D4]">URL de destino</label>
        <input
            id="url"
            name="url"
            type="url"
            required
            maxlength="65535"
            value="{{ old('url', request('url')) }}"
            placeholder="https://exemplo.com/pagina"
            @error('url') aria-invalid="true" aria-describedby="url-error" @enderror
            class="mt-2 block w-full rounded-xl border border-[#404040] bg-[#0A0A0A] px-4 py-3 text-sm text-white outline-none transition placeholder:text-[#525252] focus:border-[#3B82F6] focus:ring-4 focus:ring-[#3B82F6]/10"
        >
        @error('url')
            <p id="url-error" class="mt-1.5 text-xs text-[#FCA5A5]">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="expires_at" class="block text-sm font-medium text-[#D4D4D4]">Expiração</label>
        <input
            id="expires_at"
            name="expires_at"
            type="datetime-local"
            value="{{ old('expires_at', request('expires_at')) }}"
            @error('expires_at') aria-invalid="true" aria-describedby="expires-at-error" @enderror
            class="mt-2 block w-full rounded-xl border border-[#404040] bg-[#0A0A0A] px-4 py-3 text-sm text-white outline-none transition focus:border-[#3B82F6] focus:ring-4 focus:ring-[#3B82F6]/10"
        >
        <p class="mt-2 text-xs leading-5 text-[#737373]">Deixe vazio para um link permanente.</p>
        @error('expires_at')
            <p id="expires-at-error" class="mt-1.5 text-xs text-[#FCA5A5]">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
        <button
            type="button"
            data-close-create-link
            class="rounded-xl border border-[#404040] px-4 py-2.5 text-sm font-semibold text-[#D4D4D4] transition hover:border-[#525252] hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]"
        >
            Cancelar
        </button>
        <button
            type="submit"
            class="rounded-xl bg-[#3B82F6] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#2563EB] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6] focus-visible:ring-offset-2 focus-visible:ring-offset-[#141414]"
        >
            Encurtar
        </button>
    </div>
</form>
