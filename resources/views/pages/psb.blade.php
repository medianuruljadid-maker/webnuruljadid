@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 space-y-12">

    <!-- 1. Hero Section -->
    <section class="relative overflow-hidden rounded-[2.5rem] bg-gradient-to-br from-emerald-950 via-emerald-900 to-green-900 p-8 md:p-14 text-white shadow-2xl">
        <!-- Elemen Dekorasi Background Blur -->
        <div class="absolute inset-0 bg-[radial-gradient(#34d399_1px,transparent_1px)] [background-size:20px_20px] opacity-10 pointer-events-none"></div>
        <div class="absolute -right-20 -top-20 h-80 w-80 rounded-full bg-emerald-500/20 blur-3xl pointer-events-none"></div>
        <div class="absolute -left-20 -bottom-20 h-80 w-80 rounded-full bg-green-500/10 blur-3xl pointer-events-none"></div>

        <div class="relative z-10 flex flex-col lg:flex-row lg:items-end lg:justify-between gap-8">
            <div class="max-w-2xl space-y-4">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 backdrop-blur-md px-4 py-1.5 text-xs font-bold uppercase tracking-[0.2em] text-emerald-200 border border-white/15">
                    <span class="h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Pendaftaran Santri Baru 2026/2027
                </span>
                <h1 class="text-3xl md:text-5xl font-extrabold leading-[1.15] tracking-tight">
                    Mari Bergabung dan <span class="text-emerald-300">Menyemai Ilmu</span> di Pondok Pesantren
                </h1>
            </div>
            <p class="max-w-md text-sm md:text-base text-emerald-100/90 leading-relaxed border-l-2 border-emerald-500/50 pl-5">
                Proses pendaftaran dirancang agar calon santri mendapat informasi jelas, cepat, dan nyaman dalam menyiapkan masa depan yang berkah.
            </p>
        </div>
    </section>

    <!-- 2. Main Content & Sidebar -->
    <section class="grid grid-cols-1 lg:grid-cols-[1.2fr_0.8fr] gap-8 items-start">

        <!-- Formulir Pendaftaran -->
        <div class="rounded-[2rem] bg-white border border-slate-100 p-8 md:p-10 shadow-xl shadow-slate-100 space-y-8">
            <div class="border-b border-slate-100 pb-5">
                <span class="text-xs font-bold uppercase tracking-widest text-emerald-600 block mb-1">Formulir Elektronik</span>
                <h2 class="text-2xl font-black text-slate-900 tracking-tight">Pendaftaran Calon Santri</h2>
            </div>

            <form action="#" method="POST" class="space-y-6">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600">Nama Lengkap</label>
                        <input type="text" class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3.5 text-sm font-medium text-slate-800 focus:border-emerald-600 focus:bg-white focus:outline-none transition-all shadow-inner" placeholder="Masukkan nama lengkap santri">
                    </div>

                    <div class="space-y-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600">Tempat, Tanggal Lahir</label>
                        <input type="text" class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3.5 text-sm font-medium text-slate-800 focus:border-emerald-600 focus:bg-white focus:outline-none transition-all shadow-inner" placeholder="Contoh: Jember, 12 Januari 2012">
                    </div>

                    <div class="space-y-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600">Asal Sekolah</label>
                        <input type="text" class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3.5 text-sm font-medium text-slate-800 focus:border-emerald-600 focus:bg-white focus:outline-none transition-all shadow-inner" placeholder="Nama sekolah sebelumnya (SD/SMP)">
                    </div>

                    <div class="space-y-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600">Nomor HP / WhatsApp (Aktif)</label>
                        <input type="text" class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3.5 text-sm font-medium text-slate-800 focus:border-emerald-600 focus:bg-white focus:outline-none transition-all shadow-inner" placeholder="08xxxxxxxxx">
                    </div>

                    <div class="md:col-span-2 space-y-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600">Alamat Rumah Lengkap</label>
                        <textarea rows="4" class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-4 py-3.5 text-sm font-medium text-slate-800 focus:border-emerald-600 focus:bg-white focus:outline-none transition-all shadow-inner resize-none" placeholder="Tuliskan dusun, desa, kecamatan, kabupaten..."></textarea>
                    </div>
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full md:w-auto inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-emerald-800 to-emerald-950 px-8 py-4 text-sm font-bold text-white shadow-lg hover:from-emerald-900 hover:to-black transition-all duration-300">
                        <span>Kirim Pendaftaran</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>
                </div>
            </form>
        </div>

        <!-- Sidebar (Keunggulan & Jadwal) -->
        <aside class="space-y-6">

            <!-- Box Keunggulan -->
            <div class="rounded-[2rem] bg-gradient-to-br from-emerald-50 to-green-50/50 border border-emerald-100 p-8 shadow-sm space-y-6">
                <div class="flex items-center gap-3">
                    <div class="p-3 rounded-2xl bg-emerald-600 text-white shadow-md">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-slate-900 tracking-tight">Keunggulan Pesantren</h3>
                        <p class="text-xs text-slate-500">Kenapa memilih institusi kami?</p>
                    </div>
                </div>

                <ul class="space-y-4 text-sm font-medium text-slate-700">
                    <li class="flex items-start gap-3 bg-white/80 backdrop-blur-sm p-3.5 rounded-2xl border border-emerald-100/60 shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-emerald-600 mt-2 flex-shrink-0"></span>
                        <span>Pembinaan akhlak dan ibadah harian intensif secara langsung.</span>
                    </li>
                    <li class="flex items-start gap-3 bg-white/80 backdrop-blur-sm p-3.5 rounded-2xl border border-emerald-100/60 shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-emerald-600 mt-2 flex-shrink-0"></span>
                        <span>Program kelas khusus tahfidzul Quran dan kajian kitab kuning.</span>
                    </li>
                    <li class="flex items-start gap-3 bg-white/80 backdrop-blur-sm p-3.5 rounded-2xl border border-emerald-100/60 shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-emerald-600 mt-2 flex-shrink-0"></span>
                        <span>Lingkungan asrama yang aman, kondusif, dan islami.</span>
                    </li>
                    <li class="flex items-start gap-3 bg-white/80 backdrop-blur-sm p-3.5 rounded-2xl border border-emerald-100/60 shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-emerald-600 mt-2 flex-shrink-0"></span>
                        <span>Pendampingan akademik karakter dan pengembangan skill santri.</span>
                    </li>
                </ul>
            </div>

            <!-- Box Jadwal Pendaftaran -->
            <div class="rounded-[2rem] bg-white border border-slate-100 p-8 shadow-xl shadow-slate-100 space-y-6">
                <div class="flex items-center gap-3">
                    <div class="p-3 rounded-2xl bg-slate-900 text-white shadow-md">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-slate-900 tracking-tight">Jadwal Pendaftaran</h3>
                        <p class="text-xs text-slate-500">Catat tanggal penting berikut</p>
                    </div>
                </div>

                <div class="space-y-3.5 text-sm text-slate-600 divide-y divide-slate-100">
                    <div class="flex justify-between items-center pt-2">
                        <span class="font-semibold text-slate-700">Gelombang 1</span>
                        <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-800 font-bold text-xs">1 - 15 Nov 2026</span>
                    </div>
                    <div class="flex justify-between items-center pt-3.5">
                        <span class="font-semibold text-slate-700">Gelombang 2</span>
                        <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 font-bold text-xs">16 - 30 Nov 2026</span>
                    </div>
                    <div class="flex justify-between items-center pt-3.5">
                        <span class="font-semibold text-slate-700">Tes Wawancara</span>
                        <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-900 font-bold text-xs">Setiap Hari Sabtu</span>
                    </div>
                </div>
            </div>

        </aside>
    </section>

</div>
@endsection
