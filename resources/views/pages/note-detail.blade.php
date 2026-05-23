@php
use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\Table\TableExtension;
use League\CommonMark\MarkdownConverter;

$markdown = <<<'MD'
# Machine Learning Dasar

Machine learning adalah cabang dari kecerdasan buatan yang membuat sistem belajar dari data.

## Key Points

- Model belajar dari pola data.
- Dataset dibagi menjadi data training dan testing.
- Evaluasi model digunakan untuk mengukur performa prediksi.

## Contoh Kode

```php
$dataset = ['training', 'testing'];

$result = [
    'accuracy' => 0.82,
    'status' => 'Good'
];

echo $result['status'];
```

## Tabel Perbandingan

| Jenis | Tujuan | Contoh |
|---|---|---|
| Supervised Learning | Data berlabel | Klasifikasi email spam |
| Unsupervised Learning | Mencari pola | Clustering pelanggan |
| Reinforcement Learning | Belajar dari reward | Game AI |

## Rekomendasi

> Fokus ulang pada supervised learning, unsupervised learning, dan evaluasi model.
MD;

$environment = new Environment([
    'html_input' => 'strip',
    'allow_unsafe_links' => false,
]);

$environment->addExtension(new CommonMarkCoreExtension());
$environment->addExtension(new TableExtension());

$converter = new MarkdownConverter($environment);

$aiHtml = $converter->convert($markdown);
@endphp

@extends('layouts.app')

@section('content')
    @include('components.page-header', [
        'eyebrow' => 'Note Detail',
        'title' => 'Machine Learning Dasar',
        'description' => 'Detail catatan, hasil ringkasan AI, key points, dan quiz yang dihasilkan dari materi.'
    ])

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        <section class="xl:col-span-2 space-y-6">

            <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">
                <h2 class="text-xl font-bold text-slate-900">
                    Isi Catatan
                </h2>

                <p class="text-slate-600 mt-4 leading-relaxed">
                    Machine learning adalah cabang dari kecerdasan buatan yang memungkinkan sistem belajar dari data
                    tanpa harus diprogram secara eksplisit.
                </p>
            </div>

            <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">

                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900">
                            AI Generated Summary
                        </h2>

                        <p class="text-sm text-slate-500 mt-1">
                            Output AI dapat berisi teks, tabel, kode, dan format markdown lainnya.
                        </p>
                    </div>

                    <span class="px-3 py-1 rounded-full bg-slate-100 border border-slate-200 text-xs font-semibold text-slate-600">
                        Markdown
                    </span>
                </div>

<div class="
    prose prose-slate max-w-none mt-6

    prose-headings:font-bold
    prose-headings:text-slate-900
    prose-h1:text-3xl
    prose-h1:mb-4
    prose-h2:text-2xl
    prose-h2:mt-10
    prose-h2:mb-4

    prose-p:text-slate-600
    prose-p:leading-8
    prose-li:text-slate-600
    prose-li:leading-8

    prose-strong:text-slate-900

    prose-pre:bg-slate-950
    prose-pre:text-slate-100
    prose-pre:rounded-3xl
    prose-pre:px-6
    prose-pre:py-5
    prose-pre:my-6
    prose-pre:overflow-x-auto
    prose-pre:border
    prose-pre:border-slate-800
    prose-pre:shadow-lg

    prose-code:text-slate-100
    prose-code:text-sm
    prose-code:font-mono
    prose-code:before:content-none
    prose-code:after:content-none

    prose-table:w-full
    prose-table:border-separate
    prose-table:border-spacing-0
    prose-table:overflow-hidden
    prose-table:rounded-2xl
    prose-table:my-6

    prose-thead:bg-slate-100

    prose-th:border
    prose-th:border-slate-200
    prose-th:px-5
    prose-th:py-4
    prose-th:text-slate-900
    prose-th:font-bold

    prose-td:border
    prose-td:border-slate-200
    prose-td:px-5
    prose-td:py-4
    prose-td:text-slate-600

    prose-blockquote:bg-slate-50
    prose-blockquote:border-l-4
    prose-blockquote:border-slate-900
    prose-blockquote:rounded-2xl
    prose-blockquote:px-5
    prose-blockquote:py-4
    prose-blockquote:text-slate-600
    prose-blockquote:not-italic
">
    {!! $aiHtml !!}
</div>
            </div>

        </section>

        <aside class="space-y-6">

            <div class="bg-slate-900 text-white rounded-3xl p-6 shadow-sm">
                <p class="text-sm text-slate-300">
                    Generated Quiz
                </p>

                <h2 class="text-2xl font-bold mt-2">
                    5 Pertanyaan
                </h2>

                <p class="text-sm text-slate-300 mt-3">
                    Quiz tersedia berdasarkan catatan ini.
                </p>

                <a href="{{ route('quiz') }}"
                   class="inline-flex mt-6 px-4 py-3 rounded-2xl bg-white text-slate-900 text-sm font-semibold">
                    Mulai Quiz
                </a>
            </div>

            <div class="bg-white border border-slate-200 rounded-3xl p-6 shadow-sm">
                <h2 class="text-xl font-bold text-slate-900">
                    Learning Recommendation
                </h2>

                <p class="text-sm text-slate-500 mt-3 leading-relaxed">
                    Fokus belajar pada supervised learning, unsupervised learning, dan evaluasi model.
                </p>
            </div>

        </aside>

    </div>
@endsection
