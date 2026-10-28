@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10 space-y-10">
    <section class="rounded-[2rem] bg-gradient-to-r from-emerald-900 via-emerald-800 to-green-700 p-8 md:p-12 text-white shadow-lg">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.2em] text-emerald-100">
                    <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
                    Pendaftaran Santri Baru
                </span>
                <h1 class="mt-4 text-3xl md:text-5xl font-extrabold leading-tight">Mari Bergabung dan Menyemai Ilmu di Pondok Pesantren</h1>
            </div>
            <p class="max-w-md text-sm md:text-base text-emerald-50/90 leading-relaxed">
                Proses pendaftaran dirancang agar calon santri mendapat informasi jelas, cepat, dan nyaman dalam menyiapkan masa depan yang berkah.
            </p>
        </div>
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-[1.2fr_0.8fr] gap-8">
        <div class="rounded-3xl bg-white border border-slate-100 p-7 md:p-8 shadow-sm">
            <h2 class="text-2xl font-bold text-slate-900">Formulir Pendaftaran</h2>
            <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-emerald-500 focus:outline-none" placeholder="Masukkan nama lengkap">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tempat, Tanggal Lahir</label>
                    <input type="text" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-emerald-500 focus:outline-none" placeholder="Contoh: Jember, 12 Januari 2012">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Asal Sekolah</label>
                    <input type="text" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-emerald-500 focus:outline-none" placeholder="Nama sekolah sebelumnya">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nomor HP</label>
                    <input type="text" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-emerald-500 focus:outline-none" placeholder="08xxxxxxxxx">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Alamat Rumah</label>
                    <textarea rows="4" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-emerald-500 focus:outline-none" placeholder="Tuliskan alamat lengkap"></textarea>
                </div>
            </div>
            <button type="button" class="mt-6 inline-flex rounded-full bg-emerald-800 px-6 py-3 text-sm font-semibold text-white hover:bg-emerald-900">
                Daftar Sekarang
            </button>
        </div>

        <aside class="space-y-6">
            <div class="rounded-3xl bg-emerald-50 border border-emerald-100 p-6 shadow-sm">
                <h3 class="text-xl font-bold text-slate-900">Keunggulan</h3>
                <ul class="mt-4 space-y-3 text-sm text-slate-700">
                    <li>• Pembinaan akhlak dan ibadah intensif</li>
                    <li>• Kelas tahfidz dan kajian kitab kuning</li>
                    <li>• Lingkungan aman dan kondusif</li>
                    <li>• Pendampingan karakter dan skill</li>
                </ul>
            </div>

            <div class="rounded-3xl bg-white border border-slate-100 p-6 shadow-sm">
                <h3 class="text-xl font-bold text-slate-900">Jadwal Pendaftaran</h3>
                <div class="mt-4 space-y-3 text-sm text-slate-600">
                    <p><span class="font-semibold text-slate-900">Gelombang 1:</span> 1 - 15 November 2026</p>
                    <p><span class="font-semibold text-slate-900">Gelombang 2:</span> 16 - 30 November 2026</p>
                    <p><span class="font-semibold text-slate-900">Tes Wawancara:</span> Setiap Sabtu</p>
                </div>
            </div>
        </aside>
    </section>
</div>
@endsection
