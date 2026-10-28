@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10 space-y-10">
    <section class="rounded-[2rem] bg-white border border-slate-100 p-8 md:p-10 shadow-sm">
        <span class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-700">Download</span>
        <h1 class="mt-2 text-3xl md:text-4xl font-extrabold text-slate-900">Dokumen & Formulir Resmi</h1>
        <p class="mt-3 max-w-2xl text-sm md:text-base text-slate-600">
            Akses berbagai file dan dokumen penting terkait pendidikan, pendaftaran, dan kegiatan pesantren secara cepat dan praktis.
        </p>
    </section>

    <section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
        @php
            $files = [
                ['title' => 'Panduan Pendaftaran Santri Baru', 'type' => 'PDF', 'size' => '1.2 MB'],
                ['title' => 'Proposal Kegiatan Pesantren', 'type' => 'PDF', 'size' => '840 KB'],
                ['title' => 'Formulir Data Orang Tua Santri', 'type' => 'DOCX', 'size' => '320 KB'],
                ['title' => 'Jadwal Kegiatan Semester', 'type' => 'PDF', 'size' => '624 KB'],
                ['title' => 'Brosur Program Keislaman', 'type' => 'PDF', 'size' => '1.6 MB'],
                ['title' => 'Buku Panduan Kesiswaan', 'type' => 'DOCX', 'size' => '700 KB'],
            ];
        @endphp

        @foreach($files as $file)
            <div class="rounded-3xl bg-white border border-slate-100 p-6 shadow-sm hover:shadow-md transition">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-[11px] font-bold text-emerald-700">{{ $file['type'] }}</span>
                        <h3 class="mt-4 text-lg font-bold text-slate-900">{{ $file['title'] }}</h3>
                    </div>
                    <div class="rounded-xl bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600">{{ $file['size'] }}</div>
                </div>
                <button class="mt-6 inline-flex items-center rounded-full bg-emerald-800 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-900">
                    Unduh File
                </button>
            </div>
        @endforeach
    </section>
</div>
@endsection
