<div class="flex flex-col gap-4 p-6 sm:flex-row sm:items-center sm:justify-between">
    <div class="min-w-0">
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ $link['short_url'] }}" class="font-mono text-sm font-semibold text-[#60A5FA] hover:text-[#93C5FD]">{{ $link['short_url'] }}</a>
            <button
                type="button"
                data-copy="{{ $link['short_url'] }}"
                aria-label="Copiar link {{ $link['slug'] }}"
                class="rounded-lg border border-[#404040] px-2.5 py-1.5 text-[10px] font-semibold uppercase tracking-[0.12em] text-[#A3A3A3] transition hover:border-[#525252] hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]"
            >
                Copiar
            </button>
            <span class="rounded-full border border-[#404040] bg-[#0A0A0A] px-2.5 py-1 text-[10px] font-medium uppercase tracking-[0.12em] text-[#A3A3A3]">{{ $link['status'] }}</span>
        </div>
        <p class="mt-2 truncate text-sm text-[#737373]">{{ $link['url'] }}</p>
    </div>

    <div class="flex items-center justify-between gap-6 sm:justify-end">
        <div class="text-right">
            <p class="text-lg font-semibold text-white">{{ number_format($link['clicks'], 0, ',', '.') }}</p>
            <p class="text-[10px] uppercase tracking-[0.14em] text-[#737373]">cliques</p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" class="rounded-lg border border-[#404040] px-3 py-2 text-xs font-semibold text-[#D4D4D4] transition hover:border-[#525252] hover:text-white">Editar</button>
            <button type="button" class="rounded-lg border border-[#404040] px-3 py-2 text-xs font-semibold text-[#D4D4D4] transition hover:border-[#525252] hover:text-white">Estatísticas</button>
        </div>
    </div>
</div>
