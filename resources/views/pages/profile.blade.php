@extends('layouts.app')

@section('content')
    @include('components.page-header', [
        'eyebrow' => 'Profile',
        'title' => 'Profil Mahasiswa',
        'description' => 'Informasi akun pengguna untuk kebutuhan tampilan frontend StudyFlow AI.'
    ])

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <section class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">
            <div class="flex flex-col items-center text-center">
                <div class="w-24 h-24 rounded-full bg-slate-900 text-white flex items-center justify-center text-3xl font-bold">
                    RB
                </div>

                <h2 class="text-2xl font-bold text-slate-900 mt-5">
                    Ryan Bagus
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Mahasiswa Informatika
                </p>

                <span class="mt-4 inline-flex px-3 py-1 rounded-full bg-slate-100 border border-slate-200 text-xs font-semibold text-slate-600">
                    Demo Account
                </span>
            </div>
        </section>

        <section class="xl:col-span-2 bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">
            <h2 class="text-xl font-bold text-slate-900">Informasi Akun</h2>

            <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-sm font-semibold text-slate-700">Nama Lengkap</label>
                    <input type="text" value="Ryan Bagus Bimantoro"
                           class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                </div>

                <div>
                    <label class="text-sm font-semibold text-slate-700">Email</label>
                    <input type="email" value="ryan@student.ac.id"
                           class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                </div>

                <div>
                    <label class="text-sm font-semibold text-slate-700">Program Studi</label>
                    <input type="text" value="Informatika"
                           class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                </div>

                <div>
                    <label class="text-sm font-semibold text-slate-700">Semester</label>
                    <input type="text" value="8"
                           class="mt-2 w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-slate-900">
                </div>
            </div>

            <div class="mt-6 flex justify-end">
                <button class="px-5 py-3 rounded-2xl bg-slate-900 text-white text-sm font-semibold">
                    Simpan Perubahan
                </button>
            </div>
        </section>
    </div>
@endsection
