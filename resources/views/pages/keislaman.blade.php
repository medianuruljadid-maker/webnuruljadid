@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10 space-y-10">
    <section class="rounded-[2rem] bg-gradient-to-r from-emerald-900 via-emerald-800 to-green-700 p-8 md:p-12 text-white shadow-lg">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.2em] text-emerald-100">
                    <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
                    Keislaman
                </span>
                <h1 class="mt-4 text-3xl md:text-5xl font-extrabold leading-tight">Menebar Ilmu, Menjaga Akhlak, Menyemai Kebajikan</h1>
            </div>
            <p class="max-w-md text-sm md:text-base text-emerald-50/90 leading-relaxed">
                Program keislaman di Pondok Pesantren Nurul Jadid Al Islami dirancang agar santri tumbuh dengan pemahaman agama yang kokoh, adab yang mulia, dan semangat pengabdian.
            </p>
        </div>
    </section>

    <section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
        @php
            $programs = [
                ['title' => 'Tahfidz Al-Qur’an', 'desc' => 'Membimbing santri menghafal serta menjaga tajwid dan makna ayat.', 'icon' => '📖'],
                ['title' => 'Kitab Kuning', 'desc' => 'Kajian fiqh, akidah, tasawuf, dan nahwu sharaf secara intensif.', 'icon' => '🕌'],
                ['title' => 'Kajian Harian', 'desc' => 'Pelatihan ibadah, adab, dan pembinaan akhlak dengan metode praktis.', 'icon' => '🕊️'],
                ['title' => 'Dakwah Masyarakat', 'desc' => 'Menumbuhkan kepedulian sosial lewat kegiatan syiar dan pengabdian.', 'icon' => '🤝'],
            ];
        @endphp

        @foreach($programs as $item)
            <div class="rounded-3xl bg-white p-6 border border-slate-100 shadow-sm hover:shadow-md transition">
                <div class="text-4xl mb-4">{{ $item['icon'] }}</div>
                <h3 class="text-lg font-bold text-slate-800">{{ $item['title'] }}</h3>
                <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $item['desc'] }}</p>
            </div>
        @endforeach
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-[1.2fr_0.8fr] gap-8">
        <div class="rounded-3xl bg-white p-8 border border-slate-100 shadow-sm">
            <div class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.2em] text-emerald-700">
                <span class="h-2 w-2 rounded-full bg-emerald-600"></span>
                Agenda Keislaman
            </div>
            <h2 class="mt-3 text-2xl font-bold text-slate-900">Kegiatan Rutin Santri</h2>

            <div class="mt-6 space-y-5">
                @php
                    $agenda = [
                        ['day' => 'Senin - Jumat', 'title' => 'Pembelajaran Kitab Kuning & Bahasa Arab'],
                        ['day' => 'Setiap Hari', 'title' => 'Muroja’ah Al-Qur’an dan Dzikir Pagi'],
                        ['day' => 'Jumat', 'title' => 'Kultum dan Kajian Akhlak'],
                        ['day' => 'Minggu', 'title' => 'Pengajian Umum dan Bakti Sosial'],
                    ];
                @endphp

                @foreach($agenda as $item)
                    <div class="flex gap-4 rounded-2xl bg-slate-50 p-4">
                        <div class="min-w-[120px] rounded-xl bg-emerald-600 px-3 py-2 text-center text-xs font-bold text-white">
                            {{ $item['day'] }}
                        </div>
                        <div>
                            <h4 class="font-bold text-slate-800">{{ $item['title'] }}</h4>
                            <p class="mt-1 text-sm text-slate-600">Membangun kedisiplinan, wawasan, dan semangat ibadah sejak dini.</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="rounded-3xl bg-emerald-50 p-8 border border-emerald-100 shadow-sm">
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-700">Nasehat</span>
            <h3 class="mt-3 text-2xl font-bold text-slate-900">“Ilmu yang bermanfaat akan menuntun hati menuju kebaikan.”</h3>
            <p class="mt-4 text-sm leading-relaxed text-slate-600">
                Setiap santri didorong untuk tidak hanya pintar berbicara, tetapi juga mampu memberi manfaat bagi keluarga, komunitas, dan umat.
            </p>
            <div class="mt-6 rounded-2xl bg-white p-4">
                <p class="text-xs uppercase tracking-[0.2em] text-slate-400">Pengasuh</p>
                <p class="mt-2 text-base font-bold text-slate-800">K.H. M. Salim</p>
            </div>
        </div>
    </section>
</div>
@endsection
