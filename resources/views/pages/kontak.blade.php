@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10 space-y-10">
    <section class="rounded-[2rem] bg-gradient-to-r from-slate-900 via-slate-800 to-emerald-900 p-8 md:p-12 text-white shadow-lg">
        <span class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-200">Kontak</span>
        <h1 class="mt-3 text-3xl md:text-5xl font-extrabold leading-tight">Hubungi Kami</h1>
        <p class="mt-4 max-w-xl text-sm md:text-base text-slate-200 leading-relaxed">
            Kami siap melayani pertanyaan terkait pendaftaran santri, program keislaman, dan kebutuhan informasi lainnya.
        </p>
    </section>

    <section class="grid grid-cols-1 lg:grid-cols-[0.9fr_1.1fr] gap-8">
        <div class="space-y-6">
            <div class="rounded-3xl bg-white border border-slate-100 p-6 shadow-sm">
                <h3 class="text-xl font-bold text-slate-900">Informasi Kontak</h3>
                <div class="mt-5 space-y-4 text-sm text-slate-600">
                    <p><span class="font-semibold text-slate-900">Alamat:</span> Jl. KH. Salim No. 99, Sumber Wringin, Sukowono, Jember</p>
                    <p><span class="font-semibold text-slate-900">Telepon:</span> +62 812-3456-7890</p>
                    <p><span class="font-semibold text-slate-900">Email:</span> admin@nuruljadid.sch.id</p>
                    <p><span class="font-semibold text-slate-900">Jam Layanan:</span> Senin - Sabtu, 08.00 - 15.00 WIB</p>
                </div>
            </div>

            <div class="rounded-3xl bg-emerald-50 border border-emerald-100 p-6 shadow-sm">
                <h3 class="text-xl font-bold text-slate-900">Media Sosial</h3>
                <div class="mt-4 flex gap-3">
                    <span class="rounded-full bg-white px-4 py-2 text-sm font-semibold text-emerald-700 shadow-sm">Instagram</span>
                    <span class="rounded-full bg-white px-4 py-2 text-sm font-semibold text-emerald-700 shadow-sm">Facebook</span>
                    <span class="rounded-full bg-white px-4 py-2 text-sm font-semibold text-emerald-700 shadow-sm">YouTube</span>
                </div>
            </div>
        </div>

        <div class="rounded-3xl bg-white border border-slate-100 p-6 md:p-8 shadow-sm">
            <h3 class="text-xl font-bold text-slate-900">Kirim Pesan</h3>
            <form class="mt-6 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-emerald-500 focus:outline-none" placeholder="Masukkan nama Anda">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                    <input type="email" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-emerald-500 focus:outline-none" placeholder="nama@email.com">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Pesan</label>
                    <textarea rows="5" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-emerald-500 focus:outline-none" placeholder="Tulis pertanyaan atau kebutuhan Anda..."></textarea>
                </div>
                <button type="button" class="inline-flex rounded-full bg-emerald-800 px-6 py-3 text-sm font-semibold text-white hover:bg-emerald-900">
                    Kirim Pesan
                </button>
            </form>
        </div>
    </section>
</div>
@endsection
