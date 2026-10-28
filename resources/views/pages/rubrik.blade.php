@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10 space-y-10">
    <section class="rounded-[2rem] bg-white border border-slate-100 p-8 md:p-10 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-5">
            <div>
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-700">Rubrik</span>
                <h1 class="mt-2 text-3xl md:text-4xl font-extrabold text-slate-900">Catatan, Refleksi, dan Wawasan Santri</h1>
            </div>
            <a href="{{ route('home') }}" class="inline-flex items-center rounded-full bg-emerald-800 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-900">
                Kembali ke Beranda
            </a>
        </div>
    </section>

    <section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
        @php
            $articles = [
                ['title' => 'Bagaimana Santri Menjaga Konsistensi Ibadah di Tengah Kesibukan', 'tag' => 'Akhlak', 'date' => '27 Okt 2026'],
                ['title' => 'Mendidik Generasi dengan Adab dan Ilmu yang Bermanfaat', 'tag' => 'Pendidikan', 'date' => '24 Okt 2026'],
                ['title' => 'Peran Keluarga dalam Menumbuhkan Kecintaan pada Al-Qur’an', 'tag' => 'Keluarga', 'date' => '20 Okt 2026'],
                ['title' => 'Pesantren sebagai Ladang Dakwah dan Pemberdayaan Masyarakat', 'tag' => 'Dakwah', 'date' => '16 Okt 2026'],
                ['title' => 'Memaknai Keikhlasan dalam Setiap Aktivitas Harian', 'tag' => 'Tazkiyah', 'date' => '13 Okt 2026'],
                ['title' => 'Menjadi Santri Produktif di Era Digital Tanpa Melupakan Nilai', 'tag' => 'Teknologi', 'date' => '10 Okt 2026'],
            ];
        @endphp

        @foreach($articles as $article)
            <article class="rounded-3xl overflow-hidden bg-white border border-slate-100 shadow-sm hover:shadow-md transition">
                <img src="{{ asset('images/leb.jpg') }}" alt="Rubrik" class="h-48 w-full object-cover">
                <div class="p-6">
                    <div class="flex items-center justify-between gap-4">
                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-[11px] font-bold text-emerald-700">{{ $article['tag'] }}</span>
                        <span class="text-[11px] text-slate-400">{{ $article['date'] }}</span>
                    </div>
                    <h3 class="mt-4 text-lg font-bold leading-snug text-slate-900">{{ $article['title'] }}</h3>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">
                        Refleksi ringkas yang mengajak pembaca memperbaiki diri dalam menjalani kehidupan dengan nilai keislaman yang kuat.
                    </p>
                    <button class="mt-5 text-sm font-semibold text-emerald-700 hover:text-emerald-800">Baca Selengkapnya →</button>
                </div>
            </article>
        @endforeach
    </section>
</div>
@endsection
