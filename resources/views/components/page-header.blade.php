<div class="flex flex-col gap-3">
    @isset($eyebrow)
        <p class="text-sm font-semibold tracking-wide uppercase text-slate-500">
            {{ $eyebrow }}
        </p>
    @endisset

    <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-4">
        <div>
            <h1 class="text-3xl lg:text-4xl font-bold tracking-tight text-slate-900">
                {{ $title ?? 'StudyFlow AI' }}
            </h1>

            @isset($description)
                <p class="text-base lg:text-lg text-slate-500 max-w-3xl mt-3 leading-relaxed">
                    {{ $description }}
                </p>
            @endisset
        </div>

        @isset($action)
            <div>
                {!! $action !!}
            </div>
        @endisset
    </div>
</div>
