@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10 space-y-10">
    <section class="rounded-[2rem] bg-gradient-to-r from-emerald-900 via-emerald-800 to-green-700 p-8 md:p-12 text-white shadow-lg">
        <h1 class="text-3xl md:text-5xl font-extrabold leading-tight">Nasab</h1>
        <p class="max-w-md text-sm md:text-base text-emerald-50/90 leading-relaxed mt-2">
            Silsilah Garis Keturunan Pengasuh Pondok Pesantren Nurul Jadid Al Islami
        </p>
    </section>

    <div class="bg-white rounded-3xl p-8 md:p-10 border border-slate-100 shadow-sm">
        <div class="inline-flex items-center gap-2 text-emerald-700 font-bold text-xs uppercase tracking-wider mb-6">
            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
            Silsilah Nasab
        </div>

        <div class="text-slate-600 leading-relaxed">
            <p>Silakan isi teks, daftar silsilah, atau gambar bagan nasab pengasuh di sini...</p>
        </div>
    </div>
</div>
@endsection
