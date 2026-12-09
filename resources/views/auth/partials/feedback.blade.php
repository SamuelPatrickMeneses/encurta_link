@if ($errors->any())
    <div role="alert" class="mb-6 rounded-xl border border-[#7F1D1D] bg-[#2A1212] px-4 py-3 text-sm text-[#FCA5A5]">
        <p class="font-semibold">Não foi possível concluir.</p>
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
