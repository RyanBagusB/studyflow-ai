@extends('layouts.app')

@section('content')
    @include('components.page-header', [
        'eyebrow' => 'Quiz',
        'title' => 'Quiz Belajar',
        'description' => 'Latihan soal berdasarkan catatan perkuliahan yang sudah diringkas oleh AI.'
    ])

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <section class="xl:col-span-2 bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold text-slate-500">Pertanyaan 1 dari 5</p>
                    <h2 class="text-2xl font-bold text-slate-900 mt-2">
                        Apa tujuan utama dari machine learning?
                    </h2>
                </div>

                <span class="px-4 py-2 rounded-full bg-slate-100 text-sm font-semibold text-slate-600">
                    Multiple Choice
                </span>
            </div>

            <div class="mt-6 space-y-3">
                @foreach ([
                    'Membuat sistem belajar dari data',
                    'Menghapus seluruh data training',
                    'Menggantikan semua bahasa pemrograman',
                    'Membuat database relasional'
                ] as $option)
                    <label class="flex items-center gap-3 p-4 rounded-2xl border border-slate-200 hover:bg-slate-50 cursor-pointer">
                        <input type="radio" name="answer" class="w-4 h-4 text-slate-900">
                        <span class="text-sm font-medium text-slate-700">{{ $option }}</span>
                    </label>
                @endforeach
            </div>

            <div class="mt-8 flex items-center justify-between">
                <button class="px-5 py-3 rounded-2xl border border-slate-200 text-sm font-semibold text-slate-600">
                    Sebelumnya
                </button>

                <a href="{{ route('quiz.result') }}"
                   class="px-5 py-3 rounded-2xl bg-slate-900 text-white text-sm font-semibold">
                    Selesai Quiz
                </a>
            </div>
        </section>

        <aside class="space-y-6">
            <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">
                <h2 class="text-xl font-bold text-slate-900">Quiz Info</h2>

                <div class="mt-5 space-y-4">
                    <div>
                        <p class="text-sm text-slate-500">Materi</p>
                        <p class="font-semibold text-slate-900">Machine Learning Dasar</p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Jumlah Soal</p>
                        <p class="font-semibold text-slate-900">5 Pertanyaan</p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Estimasi</p>
                        <p class="font-semibold text-slate-900">10 Menit</p>
                    </div>
                </div>
            </div>
        </aside>
    </div>
@endsection
