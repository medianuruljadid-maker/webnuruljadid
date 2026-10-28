@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-8 space-y-10">

    <!-- Card Jejak Langkah & Foto -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-7 bg-white rounded-3xl p-8 md:p-10 border border-slate-100 shadow-sm space-y-4">
            <div class="inline-flex items-center gap-2 text-emerald-700 font-bold text-xs uppercase tracking-wider">
                <span class="w-2 h-2 rounded-full bg-emerald-600"></span> Jejak Langkah
            </div>
            <h2 class="text-3xl font-bold text-slate-800">Sejarah Singkat Pesantren</h2>
            <div class="text-slate-600 space-y-3 leading-relaxed text-sm md:text-base">
                <p>
                    Pondok Pesantren Nurul Jadid Al Islami berlokasi di Jl. KH. Salim no.99 Sumber Wringin, Sukowono, Jember. Didirikan atas dedikasi para pendahulu dalam memperluas syiar dakwah Islam yang ramah, kokoh dalam aqidah, dan mendalam dalam literatur kitab kuning.
                </p>
                <p>
                    Seiring berkembangnya zaman, pesantren tidak hanya mengajarkan kajian keislaman tradisional (salaf), melainkan juga melengkapi para santri dengan kecakapan teknologi, kepemimpinan, dan bahasa agar siap berkiprah di kancah masyarakat luas.
                </p>
            </div>
        </div>

        <div class="lg:col-span-5 grid grid-cols-2 gap-4">
            <div class="h-64 rounded-2xl overflow-hidden shadow-sm">
                <img src="{{ asset('images/santri.jpg') }}" alt="Santri" class="w-full h-full object-cover">
            </div>
            <div class="h-64 rounded-2xl overflow-hidden shadow-sm mt-6">
                <img src="{{ asset('images/wati.jpg') }}" alt="Santriwati" class="w-full h-full object-cover">
            </div>
        </div>
    </div>

</div>
@endsection
