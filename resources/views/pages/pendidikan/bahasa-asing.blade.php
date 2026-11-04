@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10 space-y-10">
    <section class="rounded-[2rem] bg-gradient-to-r from-emerald-900 via-emerald-800 to-green-700 p-8 md:p-12 text-white shadow-lg">
        <div class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.2em] mb-4">
            <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
            Program Khusus
        </div>
        <h1 class="text-3xl md:text-5xl font-extrabold leading-tight">Program Bahasa Asing Nurul Jadid</h1>
        <p class="max-w-md text-sm md:text-base text-emerald-50/90 leading-relaxed mt-4">
            Program pembelajaran bahasa asing untuk memperluas wawasan dan kompetensi santri.
        </p>
    </section>

    <div class="bg-white rounded-3xl p-8 md:p-10 border border-slate-100 shadow-sm">
        <h2 class="text-2xl font-bold text-slate-800 mb-4">Profil Singkat Program Bahasa Asing</h2>
        <div class="text-slate-600 leading-relaxed space-y-4">
            <p>Silakan isi informasi lengkap mengenai bahasa yang diajarkan (seperti Bahasa Arab dan Bahasa Inggris), metode pembelajaran, program muhadatsah/conversation, serta kegiatan asrama bahasa di sini...</p>
        </div>
    </div>
</div>
@endsection
