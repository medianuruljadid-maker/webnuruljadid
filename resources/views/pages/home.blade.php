@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-20">

    <!-- 1. Hero Section dengan CSS Pure Slideshow -->
    <section class="relative rounded-[3rem] overflow-hidden min-h-[560px] shadow-2xl flex flex-col justify-between p-8 md:p-16 text-white group border border-emerald-900/30 hero-slideshow">

        <!-- CSS Animasi Slideshow Background -->
        <style>
            .hero-slideshow::before {
                content: "";
                position: absolute;
                inset: 0;
                background-image: linear-gradient(135deg, rgba(3, 47, 36, 0.92), rgba(2, 29, 21, 0.88)), url('{{ asset('images/gedung.jpg') }}');
                background-size: cover;
                background-position: center;
                z-index: -2;
                animation: slideShow 15s infinite;
            }
            @keyframes slideShow {
                0% { background-image: linear-gradient(135deg, rgba(3, 47, 36, 0.92), rgba(2, 29, 21, 0.88)), url('{{ asset('images/gedung.jpg') }}'); }
                33% { background-image: linear-gradient(135deg, rgba(3, 47, 36, 0.92), rgba(2, 29, 21, 0.88)), url('{{ asset('images/santri.jpg') }}'); }
                66% { background-image: linear-gradient(135deg, rgba(3, 47, 36, 0.92), rgba(2, 29, 21, 0.88)), url('{{ asset('images/wati.jpg') }}'); }
                100% { background-image: linear-gradient(135deg, rgba(3, 47, 36, 0.92), rgba(2, 29, 21, 0.88)), url('{{ asset('images/gedung.jpg') }}'); }
            }
        </style>

        <!-- Elemen Dekorasi Cahaya Abstrak & Grid Pattern -->
        <div class="absolute inset-0 bg-[radial-gradient(#34d399_1px,transparent_1px)] [background-size:24px_24px] opacity-10 pointer-events-none -z-10"></div>
        <div class="absolute -right-24 -top-24 h-96 w-96 rounded-full bg-emerald-400/20 blur-3xl pointer-events-none -z-10"></div>
        <div class="absolute -left-24 -bottom-24 h-96 w-96 rounded-full bg-green-500/10 blur-3xl pointer-events-none -z-10"></div>

        <div class="relative z-10 max-w-3xl space-y-4">
            <span class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full bg-white/10 backdrop-blur-xl text-xs font-bold uppercase tracking-[0.25em] text-emerald-200 border border-white/15 shadow-sm">
                <span class="h-2 w-2 rounded-full bg-emerald-400 animate-ping"></span>
                Portal Resmi Pondok Pesantren
            </span>
            <h1 class="text-3xl sm:text-5xl md:text-6xl font-black tracking-tight leading-[1.08] text-white">
                PONDOK PESANTREN <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-300 via-green-200 to-emerald-100">NURUL JADID</span> AL ISLAMI
            </h1>
            <p class="text-emerald-100/90 text-sm md:text-base font-medium flex items-center gap-2.5 pt-2">
                <span class="p-1.5 rounded-full bg-emerald-500/20 text-emerald-300">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </span>
                Jl. KH. Salim no.99 Sumber Wringin - Sukowono - Jember
            </p>
        </div>

        <!-- Floating Search & Info Box -->
        <div class="relative z-10 bg-white/95 backdrop-blur-2xl text-slate-800 p-3.5 rounded-2xl md:rounded-full shadow-2xl flex flex-col md:flex-row items-center gap-3 max-w-3xl border border-white/40 mt-8">
            <div class="flex-1 px-5 w-full py-1">
                <span class="block text-[10px] text-emerald-800 font-black uppercase tracking-widest">Pencarian Cepat</span>
                <input type="text" placeholder="Cari kajian, jadwal sambang, artikel..." class="w-full text-sm text-slate-900 outline-none bg-transparent placeholder:text-slate-400 font-semibold mt-0.5">
            </div>
            <div class="hidden md:block w-[1px] h-9 bg-slate-200/80"></div>
            <button class="w-full md:w-auto bg-gradient-to-r from-emerald-800 to-emerald-950 hover:from-emerald-900 hover:to-black text-white font-bold px-8 py-3.5 rounded-full text-sm transition-all duration-300 shadow-lg hover:shadow-emerald-900/30 flex items-center justify-center gap-2.5 group/btn">
                <span>Telusuri</span>
                <svg class="w-4 h-4 transform group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </button>
        </div>
    </section>

    <!-- 2. Portal Berita & Informasi Terkini -->
    <section class="grid grid-cols-1 lg:grid-cols-3 gap-10 items-start">
        <div class="lg:col-span-2 space-y-6">
            <div class="flex items-center justify-between border-b border-slate-200 pb-4">
                <div class="space-y-1">
                    <span class="text-xs font-bold uppercase tracking-widest text-emerald-700">Warta Utama</span>
                    <h2 class="text-2xl font-black text-slate-900 tracking-tight">Informasi & Kegiatan Pesantren</h2>
                </div>
                <span class="text-xs font-extrabold uppercase tracking-wider text-emerald-800 bg-emerald-50 border border-emerald-100 px-3.5 py-1.5 rounded-full shadow-sm">Pilihan Redaksi</span>
            </div>

            <a href="{{ route('berita.hari-santri') }}" class="block bg-white rounded-[2.5rem] overflow-hidden border border-slate-100 shadow-sm hover:shadow-2xl hover:border-emerald-200 transition-all duration-500 group cursor-pointer">
                <div class="overflow-hidden h-72 md:h-96 relative">
                    <img src="{{ asset('images/harisantri.jpg') }}" alt="Hari Santri" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-slate-950/10 to-transparent"></div>
                    <div class="absolute bottom-6 left-6">
                        <span class="inline-block bg-emerald-600/90 backdrop-blur-md text-white px-4 py-1.5 rounded-full text-xs font-bold tracking-wide shadow-md">
                            Keislaman & Wawasan
                        </span>
                    </div>
                </div>

                <div class="p-8 md:p-10 space-y-4">
                    <h3 class="text-2xl md:text-3xl font-black text-slate-900 group-hover:text-emerald-700 transition-colors leading-snug">
                        Santri Pesantren Nurul Jadid Al Islami Melaksanakan Upacara Peringatan Hari Santri Nasional 2026
                    </h3>
                    <p class="text-slate-600 text-sm md:text-base leading-relaxed font-normal line-clamp-2">
                        Pondok pesantren terus mendorong santri untuk memiliki komitmen kebangsaan yang kokoh sejalan dengan penguasaan ilmu agama mendalam...
                    </p>
                    <div class="flex items-center justify-between text-xs font-semibold text-slate-500 border-t border-slate-100 pt-6">
                        <span class="flex items-center gap-2 text-slate-700">
                            <div class="w-7 h-7 rounded-full bg-emerald-100 text-emerald-800 flex items-center justify-center font-bold">H</div>
                            Oleh: Humas Pesantren
                        </span>
                        <span class="flex items-center gap-1.5 bg-slate-50 px-3 py-1.5 rounded-lg border border-slate-100">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            30 October 2026
                        </span>
                    </div>
                </div>
            </a>
        </div>

        <div class="space-y-6">
            <div class="border-b border-slate-200 pb-4">
                <h2 class="text-xl font-black text-slate-900 tracking-tight">Kabar Terbaru</h2>
                <p class="text-xs text-slate-500 mt-0.5">Pengumuman & agenda terkini pondok</p>
            </div>

            <div class="bg-white rounded-[2.5rem] p-6 md:p-8 border border-slate-100 shadow-sm space-y-6">
                @php
                    $sampleList = [
                        ['date' => '25 Okt 2026', 'title' => 'Capaian Akademik Santri Harus Bermuara pada Manfaat Nyata bagi Masyarakat'],
                        ['date' => '24 Okt 2026', 'title' => 'Kiai Berpesan Lulusan Santri Wajib Hadirkan Manfaat dan Akhlak Terpuji'],
                        ['date' => '22 Okt 2026', 'title' => 'Gelar Pengabdian Masyarakat, Poskestren Layani Ratusan Warga Sekitar'],
                        ['date' => '20 Okt 2026', 'title' => 'Surat Edaran Libur Santri dan Ketentuan Jadwal Sambang Wali Santri']
                    ];
                @endphp

                @foreach($sampleList as $item)
                <div class="flex gap-4 items-center group cursor-pointer pb-5 border-b border-slate-100/80 last:border-0 last:pb-0">
                    <div class="w-20 h-20 rounded-2xl bg-slate-100 flex-shrink-0 overflow-hidden shadow-inner relative">
                        <img src="https://images.unsplash.com/photo-1519452635265-7b1fbfd1e4e0?auto=format&fit=crop&w=300&q=80" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" alt="">
                    </div>
                    <div class="space-y-1.5 flex-1">
                        <span class="inline-block text-[10px] font-extrabold uppercase tracking-widest text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full">{{ $item['date'] }}</span>
                        <h4 class="text-xs font-bold text-slate-900 group-hover:text-emerald-700 transition-colors leading-snug line-clamp-2">
                            {{ $item['title'] }}
                        </h4>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- 3. Section Tiga Kartu / Pengasuh -->
    <section class="space-y-10 pt-6">
        <div class="text-center max-w-2xl mx-auto space-y-3">
            <span class="inline-block text-xs font-extrabold text-emerald-700 uppercase tracking-[0.25em] bg-emerald-50 px-4 py-1.5 rounded-full border border-emerald-100">Hikmah & Tausiyah</span>
            <h2 class="text-3xl md:text-4xl font-black text-slate-900 tracking-tight">Dawuh & Nasihat Pengasuh</h2>
            <p class="text-sm md:text-base text-slate-500 leading-relaxed">Mutiara nasihat pengasuh pondok pesantren sebagai pelita rohani bagi santri, wali santri, dan umat.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-[2.5rem] p-7 border border-slate-100 shadow-sm hover:shadow-2xl hover:border-emerald-200 transition-all duration-500 flex flex-col justify-between group">
                <div class="space-y-5">
                    <div class="rounded-2xl overflow-hidden h-52 bg-slate-100 relative shadow-inner">
                        <img src="{{ asset('images/santri.jpg') }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" alt="Pengasuh">
                    </div>
                    <div class="space-y-2">
                        <span class="text-[11px] font-black uppercase tracking-wider text-emerald-700 bg-emerald-50 px-3 py-1 rounded-full">Tausiyah Harian</span>
                        <h3 class="text-lg font-black text-slate-900 group-hover:text-emerald-700 transition-colors leading-snug">Khusyu' Saat Raga Mematung dan Hati Menghadap Ilahi</h3>
                        <p class="text-xs text-slate-500 leading-relaxed line-clamp-3 pt-1">
                            Ibadah bukan sekadar rutinitas lahiriah, melainkan ketundukan batin yang tercermin dalam perbuatan sehari-hari.
                        </p>
                    </div>
                </div>
                <div class="mt-8 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-600">K.H. Penasihat</span>
                    <button class="text-xs font-bold text-emerald-700 bg-emerald-50 px-4 py-2 rounded-xl group-hover:bg-emerald-700 group-hover:text-white transition-all duration-300 shadow-sm">Baca Selengkapnya</button>
                </div>
            </div>

            <div class="bg-white rounded-[2.5rem] p-7 border border-slate-100 shadow-sm hover:shadow-2xl hover:border-emerald-200 transition-all duration-500 flex flex-col justify-between group">
                <div class="space-y-5">
                    <div class="rounded-2xl overflow-hidden h-52 bg-slate-100 relative shadow-inner">
                        <img src="{{ asset('images/wati.jpg') }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" alt="Pengasuh">
                    </div>
                    <div class="space-y-2">
                        <span class="text-[11px] font-black uppercase tracking-wider text-emerald-700 bg-emerald-50 px-3 py-1 rounded-full">Akhlak Santri</span>
                        <h3 class="text-lg font-black text-slate-900 group-hover:text-emerald-700 transition-colors leading-snug">Ilmu Tidak Ditentukan oleh Simbol Lahiriah Semata</h3>
                        <p class="text-xs text-slate-500 leading-relaxed line-clamp-3 pt-1">
                            Keluasan ilmu seorang penuntut ilmu tercermin dari kerendahan hati, adab terhadap guru, dan manfaatnya bagi sesama.
                        </p>
                    </div>
                </div>
                <div class="mt-8 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-600">Majelis Keilmuan</span>
                    <button class="text-xs font-bold text-emerald-700 bg-emerald-50 px-4 py-2 rounded-xl group-hover:bg-emerald-700 group-hover:text-white transition-all duration-300 shadow-sm">Baca Selengkapnya</button>
                </div>
            </div>

            <div class="bg-white rounded-[2.5rem] p-7 border border-slate-100 shadow-sm hover:shadow-2xl hover:border-emerald-200 transition-all duration-500 flex flex-col justify-between group">
                <div class="space-y-5">
                    <div class="rounded-2xl overflow-hidden h-52 bg-slate-100 relative shadow-inner">
                        <img src="{{ asset('images/leb.jpg') }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700" alt="Pengasuh">
                    </div>
                    <div class="space-y-2">
                        <span class="text-[11px] font-black uppercase tracking-wider text-emerald-700 bg-emerald-50 px-3 py-1 rounded-full">Pendidikan Karakter</span>
                        <h3 class="text-lg font-black text-slate-900 group-hover:text-emerald-700 transition-colors leading-snug">Menjaga Amanah Tradisi di Era Transformasi Digital</h3>
                        <p class="text-xs text-slate-500 leading-relaxed line-clamp-3 pt-1">
                            Santri masa depan harus cakap teknologi namun tetap memegang teguh sanad keilmuan dan adab turats pesantren.
                        </p>
                    </div>
                </div>
                <div class="mt-8 pt-4 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-xs font-bold text-slate-600">Dewan Pengasuh</span>
                    <button class="text-xs font-bold text-emerald-700 bg-emerald-50 px-4 py-2 rounded-xl group-hover:bg-emerald-700 group-hover:text-white transition-all duration-300 shadow-sm">Baca Selengkapnya</button>
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
