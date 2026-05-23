@extends('layouts.app')

@section('content')
    @include('components.page-header', [
        'eyebrow' => 'Study History',
        'title' => 'Riwayat Belajar',
        'description' => 'Lihat aktivitas belajar, catatan yang dibuka, dan hasil quiz sebelumnya.'
    ])

    <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Aktivitas Terbaru</h2>
                <p class="text-sm text-slate-500 mt-1">
                    Riwayat ini masih berupa data static untuk mockup frontend.
                </p>
            </div>

            <button class="px-4 py-3 rounded-2xl border border-slate-200 text-sm font-semibold text-slate-600">
                Filter Aktivitas
            </button>
        </div>

        <div class="mt-6 overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b border-slate-200">
                        <th class="py-4 pr-4 text-sm font-semibold text-slate-500">Aktivitas</th>
                        <th class="py-4 pr-4 text-sm font-semibold text-slate-500">Materi</th>
                        <th class="py-4 pr-4 text-sm font-semibold text-slate-500">Hasil</th>
                        <th class="py-4 pr-4 text-sm font-semibold text-slate-500">Waktu</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @foreach ([
                        ['a' => 'Mengerjakan Quiz', 'm' => 'Machine Learning Dasar', 'h' => '80%', 'w' => 'Hari ini'],
                        ['a' => 'Membuka Catatan', 'm' => 'Basis Data Relasional', 'h' => 'Dibaca', 'w' => 'Kemarin'],
                        ['a' => 'Generate Summary', 'm' => 'Jaringan Komputer', 'h' => 'Selesai', 'w' => '2 hari lalu'],
                        ['a' => 'Upload Catatan', 'm' => 'Pemrograman Web', 'h' => 'Berhasil', 'w' => '3 hari lalu'],
                    ] as $row)
                        <tr>
                            <td class="py-4 pr-4 text-sm font-semibold text-slate-900">{{ $row['a'] }}</td>
                            <td class="py-4 pr-4 text-sm text-slate-600">{{ $row['m'] }}</td>
                            <td class="py-4 pr-4">
                                <span class="inline-flex px-3 py-1 rounded-full bg-slate-100 border border-slate-200 text-xs font-semibold text-slate-600">
                                    {{ $row['h'] }}
                                </span>
                            </td>
                            <td class="py-4 pr-4 text-sm text-slate-500">{{ $row['w'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
