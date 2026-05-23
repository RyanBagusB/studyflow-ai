<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'StudyFlow AI' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 text-slate-900 antialiased">
    <div class="min-h-screen flex">

        @include('components.sidebar')

        <div class="flex-1 min-w-0">

            {{-- Mobile Topbar --}}
            <header class="lg:hidden sticky top-0 z-40 bg-white/90 backdrop-blur border-b border-slate-200 px-4 py-4">
                <div class="flex items-center justify-between">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-2xl bg-slate-900 text-white flex items-center justify-center shadow-sm">
                            <span class="text-sm font-bold">SF</span>
                        </div>

                        <div>
                            <p class="text-lg font-bold tracking-tight text-slate-900">
                                StudyFlow
                            </p>
                            <p class="text-xs text-slate-500">
                                AI Learning Assistant
                            </p>
                        </div>
                    </a>

                    <a href="{{ route('profile') }}"
                       class="w-10 h-10 rounded-full bg-slate-100 border border-slate-200 flex items-center justify-center text-sm font-bold text-slate-700">
                        RB
                    </a>
                </div>

                <nav class="mt-4 flex gap-2 overflow-x-auto pb-1">
                    <a href="{{ route('dashboard') }}"
                       class="shrink-0 px-4 py-2 rounded-full text-sm font-semibold {{ request()->routeIs('dashboard') ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600' }}">
                        Dashboard
                    </a>

                    <a href="{{ route('notes') }}"
                       class="shrink-0 px-4 py-2 rounded-full text-sm font-semibold {{ request()->routeIs('notes') ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600' }}">
                        Notes
                    </a>

                    <a href="{{ route('quiz') }}"
                       class="shrink-0 px-4 py-2 rounded-full text-sm font-semibold {{ request()->routeIs('quiz') ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600' }}">
                        Quiz
                    </a>

                    <a href="{{ route('recommendations') }}"
                       class="shrink-0 px-4 py-2 rounded-full text-sm font-semibold {{ request()->routeIs('recommendations') ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600' }}">
                        Recommendation
                    </a>

                    <a href="{{ route('history') }}"
                       class="shrink-0 px-4 py-2 rounded-full text-sm font-semibold {{ request()->routeIs('history') ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600' }}">
                        History
                    </a>
                </nav>
            </header>

            <main class="p-4 sm:p-6 lg:p-8">
                <div class="max-w-7xl mx-auto space-y-6">
                    @yield('content')
                </div>
            </main>

        </div>
    </div>
</body>
</html>
