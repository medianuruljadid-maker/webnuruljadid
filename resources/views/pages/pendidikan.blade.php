@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10 space-y-10">

    {{-- Hero Section --}}
    <section class="rounded-[2rem] bg-gradient-to-r from-emerald-900 via-emerald-800 to-green-700 p-8 md:p-12 text-white shadow-lg">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.2em] text-emerald-100">
                    <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
                    Pendidikan Terkait
                </span>
                <h1 class="mt-4 text-3xl md:text-5xl font-extrabold leading-tight">Mengaji, Mengabdi dan Membina Akhlakul Karimah</h1>
            </div>
            <p class="max-w-md text-sm md:text-base text-emerald-50/90 leading-relaxed">
                Pondok Pesantren Nurul Jadid Al Islami memadukan kurikulum nasional dan kurikulum pesantren untuk melahirkan lulusan yang unggul dalam IPTEK dan kokoh dalam IMTAQ.
            </p>
        </div>
    </section>

   {{-- Cards Pendidikan Section --}}
    <section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
        @php
            $pendidikan = [
                ['title' => 'Sekolah Dasar Nurul Jadid (SDNJ)', 'desc' => 'Pendidikan dasar yang menanamkan fondasi keagamaan dan pengetahuan umum sejak dini.', 'icon' => ''],
                ['title' => 'Sekolah Menengah Pertama Nurul Jadid (SMPNJ)', 'desc' => 'Pendidikan menengah pertama dengan penguatan karakter dan wawasan sains-sosial.', 'icon' => ''],
                ['title' => 'Sekolah Menengah Kejuruan Nurul Jadid (SMKNJ)', 'desc' => 'Pendidikan menengah atas untuk mempersiapkan lulusan menuju perguruan tinggi dan masyarakat.', 'icon' => ''],
                ['title' => 'Akademi Komunitas Nurul Jadid Diploma2 (AKNJ)', 'desc' => 'Pendidikan ini ditempuh dalam waktu singkat, yaitu 2 tahun (4 semester), dan dirancang khusus untuk mencetak tenaga kerja tingkat menengah yang terampil, praktis, dan siap terjun ke dunia industri.', 'icon' => ''],
                ['title' => 'Madrasah Diniyah Wustha Nurul Jadid', 'desc' => 'Pendidikan non-formal pesantren yang fokus pada pendalaman ilmu agama (Tafaqquh Fiddin).', 'icon' => ''],
                ['title' => 'Program Tahsin AlQuran Nurul Jadid', 'desc' => 'Program pembinaan yang difokuskan untuk memperbaiki dan menyempurnakan kualitas bacaan Al-Quran santri agar sesuai dengan kaidah tajwid dan makharijul huruf.', 'icon' => ''],
                ['title' => 'Tahfidzul Qur\'an Nurul Jadid', 'desc' => 'Program khusus untuk menghafal Al-Qur\'an dengan metode yang efektif dan menyenangkan.', 'icon' => ''],
                ['title' => 'Program Bahasa Asing Nurul Jadid', 'desc' => 'Program pembelajaran bahasa asing untuk memperluas wawasan dan kompetensi santri.', 'icon' => '']
            ];
        @endphp

        @foreach($pendidikan as $item)
            <div class="rounded-3xl bg-white p-6 border border-slate-100 shadow-sm hover:shadow-md transition">
                <div class="text-4xl mb-4">{{ $item['icon'] }}</div>
                <h3 class="text-lg font-bold text-slate-800">{{ $item['title'] }}</h3>
                <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $item['desc'] }}</p>
            </div>
        @endforeach
    </section>

</div>
@endsection
