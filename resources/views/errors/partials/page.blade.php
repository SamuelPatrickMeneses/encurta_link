@php
    $badgeClasses = match ($tone ?? 'blue') {
        'amber' => 'border-[#78350F] bg-[#1C1207] text-[#FBBF24]',
        'red' => 'border-[#7F1D1D] bg-[#1C0A0A] text-[#F87171]',
        default => 'border-[#1E3A8A] bg-[#0B1220] text-[#60A5FA]',
    };

    $titleClasses = match ($tone ?? 'blue') {
        'amber' => 'text-[#FBBF24]',
        'red' => 'text-[#F87171]',
        default => 'text-[#60A5FA]',
    };
@endphp

<section class="mx-auto flex min-h-[calc(100vh-12rem)] w-full max-w-3xl flex-col items-center justify-center px-6 py-20 text-center">
    <span class="inline-flex items-center justify-center rounded-full border px-3.5 py-1.5 text-xs font-semibold uppercase tracking-[0.18em] {{ $badgeClasses }}">
        {{ $code }}
    </span>

    <h1 class="mt-6 text-3xl font-semibold tracking-[-0.04em] text-white sm:text-4xl">
        {{ $title }}
    </h1>

    <p class="mt-4 max-w-xl text-base leading-7 text-[#A3A3A3]">
        {{ $description }}
    </p>

    @isset($detail)
        <p class="mt-3 max-w-xl text-sm leading-6 text-[#737373]">
            {{ $detail }}
        </p>
    @endisset

    <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
        <a href="{{ $primaryUrl }}" class="inline-flex items-center justify-center rounded-xl bg-[#3B82F6] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#2563EB] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6] focus-visible:ring-offset-2 focus-visible:ring-offset-[#0A0A0A]">
            {{ $primaryLabel }}
        </a>

        @isset($secondaryUrl)
            <a href="{{ $secondaryUrl }}" class="inline-flex items-center justify-center rounded-xl border border-[#404040] bg-[#141414] px-5 py-3 text-sm font-semibold text-[#F5F5F5] transition hover:border-[#525252] hover:bg-[#171717] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#3B82F6]">
                {{ $secondaryLabel }}
            </a>
        @endisset
    </div>

    <p class="mt-10 text-xs text-[#525252]">
        <span class="font-mono">{{ $code }}</span>
        ·
        <span class="{{ $titleClasses }}">{{ $title }}</span>
    </p>
</section>
