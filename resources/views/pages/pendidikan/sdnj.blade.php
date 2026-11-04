@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10 space-y-12">

    <!-- Header SDNJ -->
    <section class="rounded-[2rem] bg-gradient-to-r from-emerald-900 via-emerald-800 to-green-700 p-8 md:p-12 text-white shadow-lg">
        <div class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.2em] mb-4">
            <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
            Pendidikan Formal
        </div>
        <h1 class="text-3xl md:text-5xl font-extrabold leading-tight">Sekolah Dasar Nurul Jadid (SDNJ)</h1>
        <p class="max-w-md text-sm md:text-base text-emerald-50/90 leading-relaxed mt-4">
            Pendidikan dasar yang menanamkan fondasi keagamaan dan pengetahuan umum sejak dini.
        </p>
    </section>

    <!-- Profil & Gambar Image Card Section -->
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-start">

        <!-- Kolom Gambar (Interactive Card) -->
        <div class="relative group mt-4 lg:mt-0 px-4 md:px-8 lg:px-0 lg:sticky lg:top-24">
            <!-- Background dekoratif yang berputar -->
            <div class="absolute -inset-2 md:-inset-4 bg-emerald-100 rounded-[2.5rem] transform -rotate-3 group-hover:rotate-0 transition duration-500 opacity-70"></div>

            <!-- Gambar Utama -->
            <img
                src="{{ asset('images/sdnj.jpg') }}"
                onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=800&q=80';"
                alt="Suasana Sekolah SDNJ"
                class="relative rounded-3xl shadow-xl object-cover w-full h-72 md:h-96 z-10 border-4 border-white transition duration-500 group-hover:scale-[1.02]"
            >

            <!-- Floating Badge Informasi -->
            <div class="absolute -bottom-6 -left-2 md:-left-6 bg-white p-4 md:p-5 rounded-2xl shadow-xl z-20 flex items-center gap-4 border border-slate-50 animate-bounce-slow">
                <div class="bg-emerald-50 text-emerald-600 p-3 rounded-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path d="M12 14l9-5-9-5-9 5 9 5z" />
                        <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5zm0 0v6m0-6l-9-5m9 5l9-5" />
                    </svg>
                </div>
                <div>
                    <div class="text-[11px] text-slate-500 font-bold uppercase tracking-wider">Fokus Pendidikan</div>
                    <div class="text-sm font-extrabold text-slate-800">Karakter & Qur'ani</div>
                </div>
            </div>
        </div>

        <!-- Kolom Teks Profil & Visi Misi -->
        <div class="space-y-6">
            <div class="inline-block px-3 py-1 bg-emerald-50 text-emerald-700 text-xs font-semibold rounded-full border border-emerald-100">
                Tentang SDNJ
            </div>
            <h2 class="text-3xl font-extrabold text-slate-800 leading-tight">Membentuk Generasi Cerdas & Berakhlakul Karimah</h2>

            <div class="text-slate-600 leading-relaxed space-y-6">
                <!-- Visi -->
                <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100">
                    <h3 class="font-bold text-emerald-800 text-lg mb-3">Visi</h3>
                    <p class="font-medium text-slate-700 italic">
                        “Mewujudkan Generasi Qur’ani yang Cerdas, Berakhlakul Karimah, dan Berdaya Saing Global.”
                    </p>
                    <p class="mt-3 text-sm">
                        Visi tersebut menjadi arah dan cita-rama SD Nurul Jadid dalam menyelenggarakan pendidikan yang seimbang antara kecerdasan intelektual, kekuatan spiritual, dan kemuliaan akhlak. Sekolah berupaya membentuk peserta didik yang mencintai Al-Qur’an, memiliki kepribadian Islami, mampu mengembangkan potensi diri, serta siap menghadapi tantangan perkembangan zaman.
                    </p>
                </div>

                <!-- Misi -->
                <div>
                    <h3 class="font-bold text-slate-800 text-lg mb-3">Misi</h3>
                    <ol class="list-decimal list-inside space-y-2 text-sm md:text-base">
                        <li>Menanamkan nilai-nilai keimanan dan ketakwaan kepada Allah Swt. dalam kehidupan sehari-hari.</li>
                        <li>Membiasakan peserta didik untuk mencintai dan mempelajari Al-Qur’an.</li>
                        <li>Mengembangkan kemampuan literasi, numerasi, kreativitas, dan berpikir kritis.</li>
                        <li>Membentuk karakter peserta didik yang disiplin, jujur, mandiri, santun, dan bertanggung jawab.</li>
                        <li>Menciptakan suasana pembelajaran yang aktif, menyenangkan, kreatif, dan berpusat pada peserta didik.</li>
                        <li>Mengembangkan potensi, bakat, dan minat peserta didik melalui kegiatan pembelajaran maupun kegiatan pengembangan diri.</li>
                        <li>Membangun kerja sama yang baik antara sekolah, orang tua, masyarakat, dan lingkungan sekitar.</li>
                    </ol>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 flex flex-wrap gap-4">
                <button class="bg-emerald-800 text-white px-6 py-2.5 rounded-full text-sm font-medium hover:bg-emerald-900 transition shadow-sm hover:shadow-md">
                    Program Belajar
                </button>
                <button class="bg-slate-50 text-slate-700 border border-slate-200 px-6 py-2.5 rounded-full text-sm font-medium hover:bg-slate-100 transition">
                    Ekstrakurikuler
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
