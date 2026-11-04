@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-12" x-data="{ activeTab: 'all' }">

    {{-- Hero Section dengan Pola & Statistik Mini --}}
    <section class="relative overflow-hidden rounded-[2.5rem] bg-gradient-to-br from-emerald-950 via-emerald-900 to-green-900 p-8 md:p-14 text-white shadow-2xl">
        {{-- Dekorasi Background Abstrak & Grid --}}
        <div class="absolute inset-0 bg-[radial-gradient(#34d399_1px,transparent_1px)] [background-size:16px_16px] opacity-10 pointer-events-none"></div>
        <div class="absolute -right-20 -top-20 h-80 w-80 rounded-full bg-emerald-500/20 blur-3xl pointer-events-none"></div>
        <div class="absolute -left-20 -bottom-20 h-80 w-80 rounded-full bg-green-500/10 blur-3xl pointer-events-none"></div>

        <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-7 space-y-4">
                <span class="inline-flex items-center gap-2 rounded-full bg-emerald-800/60 backdrop-blur-md px-4 py-1.5 text-xs font-semibold uppercase tracking-[0.2em] text-emerald-300 border border-emerald-700/50">
                    <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Portal Pendidikan Terpadu
                </span>
                <h1 class="text-3xl md:text-5xl font-extrabold leading-[1.15] tracking-tight">
                    Mengaji, Mengabdi dan <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-300 to-green-200">Membina Akhlakul Karimah</span>
                </h1>
                <p class="text-sm md:text-base text-emerald-100/90 leading-relaxed max-w-xl">
                    Pondok Pesantren Nurul Jadid Al Islami memadukan kurikulum nasional dan kurikulum pesantren untuk melahirkan generasi yang unggul dalam IPTEK dan kokoh dalam IMTAQ.
                </p>
            </div>

            <div class="lg:col-span-5 grid grid-cols-2 gap-4 border-t lg:border-t-0 lg:border-l border-emerald-800/80 pt-6 lg:pt-0 lg:pl-8">
                <div class="p-4 rounded-2xl bg-white/5 backdrop-blur-sm border border-white/10">
                    <span class="block text-2xl md:text-3xl font-black text-emerald-300">8+</span>
                    <span class="text-xs text-emerald-200/80 mt-1 block">Jalur & Jenjang Pendidikan</span>
                </div>
                <div class="p-4 rounded-2xl bg-white/5 backdrop-blur-sm border border-white/10">
                    <span class="block text-2xl md:text-3xl font-black text-emerald-300">100%</span>
                    <span class="text-xs text-emerald-200/80 mt-1 block">Berbasis Pesantren & Sains</span>
                </div>
                <div class="col-span-2 p-4 rounded-2xl bg-white/5 backdrop-blur-sm border border-white/10 flex items-center gap-3">
                    <div class="w-2.5 h-2.5 rounded-full bg-emerald-400 animate-ping"></div>
                    <span class="text-xs font-medium text-emerald-100">Pendaftaran Santri Baru Tahun Ajaran Aktif Dibuka</span>
                </div>
            </div>
        </div>
    </section>

   {{-- Cards Pendidikan Section dengan Filter Interaktif --}}
    <section class="space-y-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-slate-200/80 pb-6">
            <div>
                <span class="text-xs font-bold uppercase tracking-widest text-emerald-600 block mb-1">Direktori Lembaga</span>
                <h2 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">Pilihan Program & Jenjang</h2>
            </div>

            {{-- Tombol Filter Kategori (Alpine.js) --}}
            <div class="flex flex-wrap gap-2 bg-slate-100/80 p-1.5 rounded-2xl border border-slate-200/60">
                <button @click="activeTab = 'all'"
                        :class="activeTab === 'all' ? 'bg-white text-emerald-700 shadow-sm font-semibold' : 'text-slate-600 hover:text-slate-900 font-medium'"
                        class="px-4 py-2 rounded-xl text-xs transition-all">
                    Semua Program
                </button>
                <button @click="activeTab = 'Formal'"
                        :class="activeTab === 'Formal' ? 'bg-white text-emerald-700 shadow-sm font-semibold' : 'text-slate-600 hover:text-slate-900 font-medium'"
                        class="px-4 py-2 rounded-xl text-xs transition-all">
                    Formal
                </button>
                <button @click="activeTab = 'Perguruan Tinggi'"
                        :class="activeTab === 'Perguruan Tinggi' ? 'bg-white text-emerald-700 shadow-sm font-semibold' : 'text-slate-600 hover:text-slate-900 font-medium'"
                        class="px-4 py-2 rounded-xl text-xs transition-all">
                    Perguruan Tinggi
                </button>
                <button @click="activeTab = 'Pesantren'"
                        :class="activeTab === 'Pesantren' ? 'bg-white text-emerald-700 shadow-sm font-semibold' : 'text-slate-600 hover:text-slate-900 font-medium'"
                        class="px-4 py-2 rounded-xl text-xs transition-all">
                    Pesantren & Khusus
                </button>
            </div>
        </div>

        @php
            $pendidikan = [
                [
                    'title' => 'Sekolah Dasar Nurul Jadid (SDNJ)',
                    'desc' => 'Pendidikan dasar yang menanamkan fondasi keagamaan dan pengetahuan umum sejak dini.',
                    'category' => 'Formal',
                    'url' => '/pendidikan/sdnj',
                    'icon' => '<svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>'
                ],
                [
                    'title' => 'Sekolah Menengah Pertama Nurul Jadid (SMPNJ)',
                    'desc' => 'Pendidikan menengah pertama dengan penguatan karakter dan wawasan sains-sosial.',
                    'category' => 'Formal',
                    'url' => '/pendidikan/smpnj',
                    'icon' => '<svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>'
                ],
                [
                    'title' => 'Sekolah Menengah Kejuruan Nurul Jadid (SMKNJ)',
                    'desc' => 'Pendidikan menengah atas untuk mempersiapkan lulusan menuju perguruan tinggi dan dunia kerja.',
                    'category' => 'Formal',
                    'url' => '/pendidikan/smknj',
                    'icon' => '<svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>'
                ],
                [
                    'title' => 'Akademi Komunitas Nurul Jadid Diploma 2 (AKNJ)',
                    'desc' => 'Pendidikan 2 tahun (4 semester) untuk mencetak tenaga kerja tingkat menengah yang terampil, praktis, dan siap industri.',
                    'category' => 'Perguruan Tinggi',
                    'url' => '/pendidikan/aknj',
                    'icon' => '<svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>'
                ],
                [
                    'title' => 'Madrasah Diniyah Wustha Nurul Jadid',
                    'desc' => 'Pendidikan non-formal pesantren yang fokus pada pendalaman ilmu agama (Tafaqquh Fiddin).',
                    'category' => 'Pesantren',
                    'url' => '/pendidikan/madrasah-diniyah',
                    'icon' => '<svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>'
                ],
                [
                    'title' => 'Program Tahsin Al-Quran Nurul Jadid',
                    'desc' => 'Pembinaan untuk memperbaiki kualitas bacaan Al-Quran santri agar sesuai dengan kaidah tajwid dan makharijul huruf.',
                    'category' => 'Pesantren',
                    'url' => '/pendidikan/tahsin',
                    'icon' => '<svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>'
                ],
                [
                    'title' => 'Tahfidzul Qur\'an Nurul Jadid',
                    'desc' => 'Program khusus untuk menghafal Al-Qur\'an dengan metode yang efektif, terstruktur, dan menyenangkan.',
                    'category' => 'Pesantren',
                    'url' => '/pendidikan/tahfidz',
                    'icon' => '<svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>'
                ],
                [
                    'title' => 'Program Bahasa Asing Nurul Jadid',
                    'desc' => 'Program pembelajaran bahasa asing (Arab & Inggris) untuk memperluas wawasan dan kompetensi global santri.',
                    'category' => 'Pesantren',
                    'url' => '/pendidikan/bahasa-asing',
                    'icon' => '<svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
                ]
            ];
        @endphp

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
            @foreach($pendidikan as $item)
                <a href="{{ $item['url'] }}"
                   x-show="activeTab === 'all' || activeTab === '{{ $item['category'] }}' || (activeTab === 'Pesantren' && '{{ $item['category'] }}' === 'Pesantren')"
                   x-transition:enter="transition ease-out duration-300"
                   x-transition:enter-start="opacity-0 transform scale-95"
                   x-transition:enter-end="opacity-100 transform scale-100"
                   class="flex flex-col justify-between rounded-3xl bg-white p-7 border border-slate-100 shadow-sm hover:shadow-2xl hover:border-emerald-200 transition-all duration-300 group cursor-pointer relative overflow-hidden">

                    {{-- Aksen Garis Atas Dinamis --}}
                    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-emerald-500 to-green-400 opacity-0 group-hover:opacity-100 transition-opacity"></div>

                    <div>
                        <div class="flex items-center justify-between mb-5">
                            <div class="p-3.5 rounded-2xl bg-emerald-50/80 group-hover:bg-emerald-100/80 transition-colors shadow-inner">
                                {!! $item['icon'] !!}
                            </div>
                            <span class="text-[10px] font-extrabold uppercase tracking-widest px-3 py-1 rounded-full bg-slate-100 text-slate-600 group-hover:bg-emerald-50 group-hover:text-emerald-700 transition">
                                {{ $item['category'] }}
                            </span>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 group-hover:text-emerald-700 transition leading-snug">
                            {{ $item['title'] }}
                        </h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-500 line-clamp-3">
                            {{ $item['desc'] }}
                        </p>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100/80 flex items-center justify-between text-xs font-bold text-emerald-600 group-hover:text-emerald-700">
                        <span class="tracking-wide">Jelajahi Program</span>
                        <div class="w-7 h-7 rounded-full bg-emerald-50 flex items-center justify-center group-hover:bg-emerald-600 group-hover:text-white transition-all">
                            <svg class="w-3.5 h-3.5 transform group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

</div>
@endsection
