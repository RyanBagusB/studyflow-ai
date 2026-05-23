@extends('layouts.app')

@section('content')
    @include('components.page-header', [
        'eyebrow' => 'Quiz Result',
        'title' => 'Hasil Quiz Belajar',
        'description' => 'Evaluasi hasil latihan berdasarkan jawaban quiz dari catatan perkuliahan.'
    ])

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <section class="xl:col-span-2 bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div>
                    <p class="text-sm font-semibold text-slate-500">Machine Learning Dasar</p>
                    <h2 class="text-5xl font-bold tracking-tight text-slate-900 mt-3">
                        80%
                    </h2>
                    <p class="text-slate-500 mt-2">
                        4 dari 5 jawaban benar.
                    </p>
                </div>

                <div class="px-5 py-3 rounded-2xl bg-slate-100 border border-slate-200">
                    <p class="text-sm font-semibold text-slate-700">
                        Status: Baik
                    </p>
                </div>
            </div>

            <div class="mt-8">
                <h3 class="text-xl font-bold text-slate-900">Evaluasi AI</h3>
                <p class="text-slate-600 mt-3 leading-relaxed">
                    Pemahaman kamu terhadap konsep dasar machine learning sudah cukup baik. Namun, kamu masih perlu
                    memperkuat bagian evaluasi model dan perbedaan jenis pembelajaran seperti supervised learning dan
                    unsupervised learning.
                </p>
            </div>

            <div class="mt-8 space-y-3">
                @foreach ([
                    ['q' => 'Tujuan utama machine learning', 's' => 'Benar'],
                    ['q' => 'Fungsi data training', 's' => 'Benar'],
                    ['q' => 'Perbedaan supervised dan unsupervised learning', 's' => 'Salah'],
                    ['q' => 'Evaluasi performa model', 's' => 'Benar'],
                    ['q' => 'Contoh penerapan machine learning', 's' => 'Benar'],
                ] as $item)
                    <div class="flex items-center justify-between gap-4 p-4 rounded-2xl border border-slate-200">
                        <p class="text-sm font-medium text-slate-700">{{ $item['q'] }}</p>

                        <span class="px-3 py-1 rounded-full text-xs font-semibold border
                            {{ $item['s'] === 'Benar'
                                ? 'bg-emerald-50 text-emerald-700 border-emerald-200'
                                : 'bg-rose-50 text-rose-700 border-rose-200'
                            }}">
                            {{ $item['s'] }}
                        </span>
                    </div>
                @endforeach
            </div>
        </section>

        <aside class="space-y-6">
            <div class="bg-slate-900 text-white rounded-3xl p-6 shadow-sm">
                <p class="text-sm text-slate-300">Next Step</p>
                <h2 class="text-2xl font-bold mt-2">Lanjutkan Belajar</h2>
                <p class="text-sm text-slate-300 mt-3 leading-relaxed">
                    Buka rekomendasi belajar untuk melihat materi yang perlu dipelajari ulang.
                </p>

                <a href="{{ route('recommendations') }}"
                   class="inline-flex mt-6 px-4 py-3 rounded-2xl bg-white text-slate-900 text-sm font-semibold">
                    Lihat Rekomendasi
                </a>
            </div>

            <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">
                <h2 class="text-xl font-bold text-slate-900">Ringkasan</h2>

                <div class="mt-5 space-y-4">
                    <div>
                        <p class="text-sm text-slate-500">Benar</p>
                        <p class="font-semibold text-slate-900">4 Jawaban</p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Salah</p>
                        <p class="font-semibold text-slate-900">1 Jawaban</p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Durasi</p>
                        <p class="font-semibold text-slate-900">7 Menit</p>
                    </div>
                </div>
            </div>
        </aside>
    </div>
@endsection