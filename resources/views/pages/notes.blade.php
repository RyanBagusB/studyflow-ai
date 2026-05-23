@extends('layouts.app')

@section('content')
    @include('components.page-header', [
        'eyebrow' => 'Notes',
        'title' => 'Catatan Perkuliahan',
        'description' => 'Kelola catatan belajar, upload gambar catatan, lalu gunakan AI untuk membuat summary dan quiz.'
    ])

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        @include('components.stat-card', [
            'label' => 'Total Notes',
            'value' => '12',
            'caption' => 'Semua mata kuliah'
        ])

        @include('components.stat-card', [
            'label' => 'AI Summary',
            'value' => '9',
            'caption' => 'Sudah diringkas AI'
        ])

        @include('components.stat-card', [
            'label' => 'Quiz Ready',
            'value' => '8',
            'caption' => 'Siap digunakan belajar'
        ])
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <section class="xl:col-span-1 bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">
            <h2 class="text-xl font-bold text-slate-900">Tambah Catatan</h2>
            <p class="text-sm text-slate-500 mt-1">Static form untuk kebutuhan mockup frontend.</p>

            <div class="mt-5 space-y-4">
                <div>
                    <label class="text-sm font-semibold text-slate-700">Judul Catatan</label>
                    <input type="text" placeholder="Contoh: Machine Learning Dasar"
                           class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                </div>

                <div>
                    <label class="text-sm font-semibold text-slate-700">Mata Kuliah</label>
                    <input type="text" placeholder="Contoh: Kecerdasan Buatan"
                           class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                </div>

                <div>
                    <label class="text-sm font-semibold text-slate-700">Isi Catatan</label>
                    <textarea rows="5" placeholder="Tulis ringkasan materi perkuliahan..."
                              class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900"></textarea>
                </div>

                <div class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-5 text-center">
                    <p class="text-sm font-semibold text-slate-700">Upload Gambar Catatan</p>
                    <p class="text-xs text-slate-500 mt-1">PNG, JPG, atau screenshot PPT</p>
                </div>

                <button class="w-full rounded-2xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white">
                    Simpan Catatan
                </button>
            </div>
        </section>

        <section class="xl:col-span-2 space-y-5">
            <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">
                <h2 class="text-xl font-bold text-slate-900">Recent Notes</h2>

                <div class="mt-5 grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach (['Machine Learning Dasar', 'Basis Data Relasional', 'Jaringan Komputer', 'Pemrograman Web'] as $note)
                        <a href="{{ route('notes.detail') }}"
                           class="p-5 rounded-3xl border border-slate-200 hover:bg-slate-50 transition">
                            <p class="text-xs font-semibold text-slate-500">Catatan Perkuliahan</p>
                            <h3 class="text-lg font-bold text-slate-900 mt-2">{{ $note }}</h3>
                            <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                                Summary dan quiz sudah tersedia untuk membantu proses belajar.
                            </p>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    </div>
@endsection
