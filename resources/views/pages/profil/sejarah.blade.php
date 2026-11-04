@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10 space-y-10">
    <section class="rounded-[2rem] bg-gradient-to-r from-emerald-900 via-emerald-800 to-green-700 p-8 md:p-12 text-white shadow-lg">
        <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
            <div class="space-y-4">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.2em]">
                    <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
                    Sejarah dan Perkembangan
                </span>
                <h1 class="ml-4 text-3xl md:text-5xl font-extrabold leading-tight">Pondok Pesantren Nurul Jadid Al Islami</h1>
            </div>
            <p class="max-w-md text-sm md:text-base text-emerald-50/90 leading-relaxed">
                Jl. KH. Salim no.99 Sumber Wringin, Sukowono, Jember
            </p>
        </div>
    </section>

    <div class="bg-white rounded-3xl p-8 md:p-10 border border-slate-100 shadow-sm space-y-6">
        <div class="inline-flex items-center gap-2 text-emerald-700 font-bold text-xs uppercase tracking-wider">
            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
            Jejak Langkah
        </div>

        <h2 class="text-2xl md:text-3xl font-bold text-slate-800">Mengenal Desa Sumber Wringin</h2>

        <div class="text-sm font-semibold text-slate-500">
            Desa Sumber Wringin - Sukowono - Jember
        </div>

        <div class="space-y-4 text-slate-600 leading-relaxed text-justify">
            <p>
                Menikahlah pasangan muda Lora Abd. Muhaimin putra pertama KH. Fauzi Salim dan Ny. Hj. Miskiyah dengan Ning Najmatul Millah Putri ke 2 dari KH. Abd Ghoni Halim dan Ny. Hj. Umi Hannah Adra'i Syarif. Sekitar 2 bulan setelah menikah Lora Muhaimin meneruskan mondoknya di Makkah Al Mukarramah di bawah tarbiyah Syeikh Muhammad Ismail Zain. 2 tahun kemudian beliau meminta ridho sang guru untuk pulang ke Indonesia. Setelah di Istikhoroi oleh Syeikh Muhammad dengan istikhoro baik, maka pulang lah beliau ke tanah air.
            </p>
            <p>
                Pada tahun 2006 kyai Muhaimin kembali ke tanah kelahirannya PP Bustanul Ulum. Beliau dan istri mulai berpikir keras tentang bagaimana ilmu yang sudah dimilikinya bisa bermanfaat untuk masyarakat. Dengan latar belakang pendidikan yang sama, bak gayung bersambut bersama sang istri bersepakat untuk memulai langkah besar untuk mendirikan lembaga pendidikan formal SMP di pondok pesantren Bustanul ulum.
            </p>
        </div>
    </div>
</div>
@endsection
