<div class="bg-white border border-slate-200 rounded-3xl p-5 shadow-sm">
    <div class="flex items-start justify-between gap-4">
        <div>
            <p class="text-sm font-medium text-slate-500">
                {{ $label ?? 'Label' }}
            </p>

            <h3 class="text-3xl font-bold tracking-tight text-slate-900 mt-3">
                {{ $value ?? '0' }}
            </h3>
        </div>

        @isset($icon)
            <div class="w-12 h-12 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-center text-slate-700">
                {!! $icon !!}
            </div>
        @endisset
    </div>

    @isset($caption)
        <p class="text-sm text-slate-500 mt-4">
            {{ $caption }}
        </p>
    @endisset

    @isset($trend)
        <div class="mt-4 inline-flex items-center px-3 py-1 rounded-full bg-slate-50 border border-slate-200 text-xs font-semibold text-slate-600">
            {{ $trend }}
        </div>
    @endisset
</div>
