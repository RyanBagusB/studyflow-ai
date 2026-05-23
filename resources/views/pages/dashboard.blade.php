@extends('layouts.app')

@section('content')
    @include('components.page-header', [
        'eyebrow' => 'Dashboard',
        'title' => 'Selamat datang kembali, Ryan',
        'description' => 'Pantau catatan perkuliahan, kuis belajar, dan rekomendasi AI dalam satu dashboard.'
    ])

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        @include('components.stat-card', [
            'label' => 'Total Notes',
            'value' => '12',
            'caption' => 'Catatan perkuliahan tersimpan'
        ])

        @include('components.stat-card', [
            'label' => 'Generated Quiz',
            'value' => '8',
            'caption' => 'Quiz dibuat dari catatan'
        ])

        @include('components.stat-card', [
            'label' => 'Average Score',
            'value' => '82%',
            'caption' => 'Rata-rata hasil latihan'
        ])

        @include('components.stat-card', [
            'label' => 'Study Streak',
            'value' => '5 Hari',
            'caption' => 'Aktif belajar minggu ini'
        ])
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <section class="xl:col-span-2 bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Recent Notes</h2>
                    <p class="text-sm text-slate-500 mt-1">Catatan terakhir yang sedang dipelajari.</p>
                </div>

                <a href="{{ route('notes') }}" class="text-sm font-semibold text-slate-700 hover:text-slate-900">
                    Lihat semua
                </a>
            </div>

            <div class="mt-5 space-y-3">
                @foreach (['Machine Learning Dasar', 'Basis Data Relasional', 'Jaringan Komputer'] as $note)
                    <a href="{{ route('notes.detail') }}"
                       class="block p-4 rounded-2xl border border-slate-200 hover:bg-slate-50 transition">
                        <h3 class="font-semibold text-slate-900">{{ $note }}</h3>
                        <p class="text-sm text-slate-500 mt-1">
                            AI summary, key points, dan quiz tersedia.
                        </p>
                    </a>
                @endforeach
            </div>
        </section>

        <section class="bg-slate-900 text-white rounded-3xl p-6 shadow-sm">
            <p class="text-sm text-slate-300">AI Recommendation</p>
            <h2 class="text-2xl font-bold mt-2">Pelajari ulang Basis Data</h2>
            <p class="text-sm text-slate-300 mt-3 leading-relaxed">
                Skor quiz terakhir menunjukkan kamu perlu memperkuat materi normalisasi, relasi tabel, dan primary key.
            </p>

            <a href="{{ route('recommendations') }}"
               class="inline-flex mt-6 px-4 py-3 rounded-2xl bg-white text-slate-900 text-sm font-semibold">
                Lihat Rekomendasi
            </a>
        </section>
    </div>
@endsection
