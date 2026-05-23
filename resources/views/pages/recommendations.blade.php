@extends('layouts.app')

@section('content')
    @include('components.page-header', [
        'eyebrow' => 'Recommendation',
        'title' => 'Rekomendasi Belajar',
        'description' => 'Saran belajar dari AI berdasarkan catatan, hasil quiz, dan progres belajar.'
    ])

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        @include('components.stat-card', [
            'label' => 'Prioritas Materi',
            'value' => '3',
            'caption' => 'Topik perlu dipelajari ulang'
        ])

        @include('components.stat-card', [
            'label' => 'Target Minggu Ini',
            'value' => '5 Jam',
            'caption' => 'Estimasi belajar'
        ])

        @include('components.stat-card', [
            'label' => 'Progress',
            'value' => '68%',
            'caption' => 'Menuju target belajar'
        ])
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <section class="xl:col-span-2 space-y-4">
            @foreach ([
                [
                    'title' => 'Pelajari ulang supervised learning',
                    'desc' => 'Kamu masih perlu memperkuat perbedaan antara supervised learning dan unsupervised learning.',
                    'level' => 'Prioritas Tinggi',
                ],
                [
                    'title' => 'Latihan soal evaluasi model',
                    'desc' => 'Fokus pada accuracy, precision, recall, dan confusion matrix secara bertahap.',
                    'level' => 'Prioritas Sedang',
                ],
                [
                    'title' => 'Review kembali catatan basis data',
                    'desc' => 'Normalisasi dan relasi tabel masih relevan untuk mendukung pemahaman data.',
                    'level' => 'Tambahan',
                ],
            ] as $item)
                <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                        <div>
                            <span class="inline-flex px-3 py-1 rounded-full bg-slate-100 text-xs font-semibold text-slate-600 border border-slate-200">
                                {{ $item['level'] }}
                            </span>

                            <h2 class="text-xl font-bold text-slate-900 mt-4">
                                {{ $item['title'] }}
                            </h2>

                            <p class="text-slate-500 mt-2 leading-relaxed">
                                {{ $item['desc'] }}
                            </p>
                        </div>

                        <a href="{{ route('notes.detail') }}"
                           class="shrink-0 inline-flex px-4 py-3 rounded-2xl bg-slate-900 text-white text-sm font-semibold">
                            Buka Materi
                        </a>
                    </div>
                </div>
            @endforeach
        </section>

        <aside class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm h-fit">
            <h2 class="text-xl font-bold text-slate-900">Study Plan</h2>
            <p class="text-sm text-slate-500 mt-1">
                Rencana belajar sederhana untuk minggu ini.
            </p>

            <div class="mt-5 space-y-4">
                @foreach ([
                    'Senin: Review catatan ML',
                    'Rabu: Kerjakan quiz ulang',
                    'Jumat: Pelajari evaluasi model',
                    'Minggu: Lihat hasil progres',
                ] as $plan)
                    <div class="flex gap-3">
                        <span class="mt-1 w-2 h-2 rounded-full bg-slate-900"></span>
                        <p class="text-sm text-slate-600">{{ $plan }}</p>
                    </div>
                @endforeach
            </div>
        </aside>
    </div>
@endsection
