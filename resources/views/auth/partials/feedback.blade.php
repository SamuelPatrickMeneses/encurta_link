@if ($errors->any())
    <div role="alert" class="mb-6 rounded-xl border border-[#FECACA] bg-[#FEF2F2] px-4 py-3 text-sm text-[#991B1B]">
        <p class="font-semibold">Não foi possível concluir.</p>
        <ul class="mt-1 list-inside list-disc space-y-1 text-xs">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (session('status'))
    <div role="status" class="mb-6 rounded-xl border border-[#BFDBFE] bg-[#EFF6FF] px-4 py-3 text-sm text-[#1E40AF]">
        {{ session('status') }}
    </div>
@endif
