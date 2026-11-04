@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10 space-y-12">

    <!-- Header SMKNJ -->
    <section class="rounded-[2rem] bg-gradient-to-r from-emerald-900 via-emerald-800 to-green-700 p-8 md:p-12 text-white shadow-lg">
        <div class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.2em] mb-4">
            <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
            Pendidikan Formal
        </div>
        <h1 class="text-3xl md:text-5xl font-extrabold leading-tight">Sekolah Menengah Kejuruan Nurul Jadid (SMKNJ)</h1>
        <p class="max-w-md text-sm md:text-base text-emerald-50/90 leading-relaxed mt-4">
            Pendidikan menengah atas untuk mempersiapkan lulusan menuju perguruan tinggi dan masyarakat.
        </p>
    </section>

    <!-- Profil & Gambar Image Card Section -->
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">

        <!-- Kolom Gambar (Interactive Card) -->
        <div class="relative group mt-4 lg:mt-0 px-4 md:px-8 lg:px-0">
            <!-- Background dekoratif yang berputar -->
            <div class="absolute -inset-2 md:-inset-4 bg-emerald-100 rounded-[2.5rem] transform -rotate-3 group-hover:rotate-0 transition duration-500 opacity-70"></div>

            <!-- Gambar Utama -->
            <img
                src="{{ asset('images/smknj.jpg') }}"
                onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=800&q=80';"
                alt="Suasana Sekolah SMKNJ"
                class="relative rounded-3xl shadow-xl object-cover w-full h-72 md:h-96 z-10 border-4 border-white transition duration-500 group-hover:scale-[1.02]"
            >

            <!-- Floating Badge Informasi -->
            <div class="absolute -bottom-6 -left-2 md:-left-6 bg-white p-4 md:p-5 rounded-2xl shadow-xl z-20 flex items-center gap-4 border border-slate-50 animate-bounce-slow">
                <div class="bg-emerald-50 text-emerald-600 p-3 rounded-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" />
                    </svg>
                </div>
                <div>
                    <div class="text-[11px] text-slate-500 font-bold uppercase tracking-wider">Fokus Pendidikan</div>
                    <div class="text-sm font-extrabold text-slate-800">Siap Kerja & Kuliah</div>
                </div>
            </div>
        </div>

        <!-- Kolom Teks Profil -->
        <div class="space-y-6">
            <div class="inline-block px-3 py-1 bg-emerald-50 text-emerald-700 text-xs font-semibold rounded-full border border-emerald-100">
                Tentang SMKNJ
            </div>
            <h2 class="text-3xl font-extrabold text-slate-800 leading-tight">Mencetak Generasi Santri Berkeahlian Profesional</h2>

            <div class="text-slate-600 leading-relaxed space-y-4">
                <p>Sekolah Menengah Kejuruan Nurul Jadid (SMKNJ) hadir sebagai wadah pendidikan yang mengintegrasikan kecerdasan intelektual, keterampilan vokasional, dan kematangan spiritual ala santri.</p>
                <p>Silakan isi informasi tambahan mengenai program kejuruan (jurusan), fasilitas bengkel/lab, kerja sama industri, atau visi misi detail dari SMKNJ di sini...</p>
            </div>

            <div class="pt-4 border-t border-slate-100 flex gap-4">
                <button class="bg-emerald-800 text-white px-6 py-2.5 rounded-full text-sm font-medium hover:bg-emerald-900 transition shadow-sm hover:shadow-md">
                    Lihat Jurusan
                </button>
                <button class="bg-slate-50 text-slate-700 border border-slate-200 px-6 py-2.5 rounded-full text-sm font-medium hover:bg-slate-100 transition">
                    Fasilitas Lab
                </button>
            </div>
        </div>

    </section>
</div>

<style>
    /* Animasi ringan untuk floating badge */
    @keyframes bounce-slow {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
    }
    .animate-bounce-slow {
        animation: bounce-slow 4s infinite ease-in-out;
    }
</style>
@endsection
