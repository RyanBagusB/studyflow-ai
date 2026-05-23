@php
    $menus = [
        [
            'label' => 'Dashboard',
            'route' => 'dashboard',
            'icon' => 'M3 13h8V3H3v10Zm10 8h8V3h-8v18ZM3 21h8v-6H3v6Z',
        ],
        [
            'label' => 'Notes',
            'route' => 'notes',
            'icon' => 'M6 3h9l5 5v13H6V3Zm8 1.5V9h4.5',
        ],
        [
            'label' => 'Quiz',
            'route' => 'quiz',
            'icon' => 'M9 7h6M9 11h6M9 15h3M5 3h14v18H5V3Z',
        ],
        [
            'label' => 'Recommendation',
            'route' => 'recommendations',
            'icon' => 'M12 3l2.4 5 5.6.8-4 3.9.9 5.5-4.9-2.6-4.9 2.6.9-5.5-4-3.9 5.6-.8L12 3Z',
        ],
        [
            'label' => 'History',
            'route' => 'history',
            'icon' => 'M12 8v5l3 2M21 12a9 9 0 1 1-3-6.7',
        ],
        [
            'label' => 'Profile',
            'route' => 'profile',
            'icon' => 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm7 9a7 7 0 0 0-14 0',
        ],
    ];
@endphp

<aside class="hidden lg:flex w-72 min-h-screen bg-white border-r border-slate-200 px-5 py-6 flex-col">
    <div class="mb-8">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-2xl bg-slate-900 text-white flex items-center justify-center shadow-sm">
                <span class="text-lg font-bold">SF</span>
            </div>

            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                    StudyFlow
                </h1>
                <p class="text-sm text-slate-500">
                    AI Learning Assistant
                </p>
            </div>
        </div>
    </div>

    <nav class="space-y-2">
        @foreach ($menus as $menu)
            @php
                $isActive = request()->routeIs($menu['route']);
            @endphp

            <a href="{{ route($menu['route']) }}"
               class="
                    flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-semibold transition
                    {{ $isActive
                        ? 'bg-slate-900 text-white shadow-sm'
                        : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900'
                    }}
               ">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path d="{{ $menu['icon'] }}" stroke-linecap="round" stroke-linejoin="round" />
                </svg>

                <span>{{ $menu['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="mt-auto space-y-4">
        <div class="rounded-3xl bg-slate-50 border border-slate-200 p-4">
            <p class="text-sm font-bold text-slate-900">
                PIBITI 2026
            </p>
            <p class="text-xs leading-5 text-slate-500 mt-1">
                Static frontend demo untuk portfolio dan Demo Day.
            </p>
        </div>

        <div class="flex items-center gap-3 p-3 rounded-2xl border border-slate-200">
            <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-sm font-bold text-slate-700">
                RB
            </div>

            <div class="min-w-0">
                <p class="text-sm font-semibold text-slate-900 truncate">
                    Ryan Bagus
                </p>
                <p class="text-xs text-slate-500 truncate">
                    Mahasiswa
                </p>
            </div>
        </div>
    </div>
</aside>
