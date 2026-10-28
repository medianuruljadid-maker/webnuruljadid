@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10 space-y-10">
    <section class="rounded-[2rem] bg-emerald-900 p-8 md:p-12 text-white shadow-lg">
        <div class="max-w-3xl">
            <span class="text-xs font-bold uppercase tracking-[0.2em] text-emerald-200">Pengasuh</span>
            <h1 class="mt-3 text-3xl md:text-5xl font-extrabold leading-tight">Para Pimpinan yang Menyemai Keilmuan dan Akhlak</h1>
            <p class="mt-4 text-sm md:text-base text-emerald-100 leading-relaxed">
                Mereka adalah pembimbing yang menanamkan adab, menumbuhkan semangat ibadah, dan menyiapkan santri menjadi pribadi yang bermanfaat bagi agama dan masyarakat.
            </p>
        </div>
    </section>

    <section class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
        @php
            $leaders = [
                ['name' => 'K.H. M. Salim', 'role' => 'Ketua Yayasan', 'desc' => 'Memimpin pengembangan pendidikan dan pembinaan santri dalam bingkai akhlak dan ilmiah.', 'image' => asset('images/santri.jpg')],
                ['name' => 'Ustadzah Hj. Nurul Aisyah', 'role' => 'Ketua Bidang Pendidikan', 'desc' => 'Mengarahkan program pembelajaran, karakter, dan penguatan ilmiah para santri perempuan.', 'image' => asset('images/wati.jpg')],
                ['name' => 'Ustadz H. Abdullah', 'role' => 'Pembina Keagamaan', 'desc' => 'Mengampu kajian kitab kuning dan membimbing santri dalam pembentukan amal serta ibadah.', 'image' => asset('images/gedung.jpg')],
            ];
        @endphp

        @foreach($leaders as $leader)
            <div class="overflow-hidden rounded-[2rem] bg-white border border-slate-100 shadow-sm hover:shadow-lg transition">
                <img src="{{ $leader['image'] }}" alt="{{ $leader['name'] }}" class="h-72 w-full object-cover">
                <div class="p-6">
                    <span class="text-[11px] font-bold uppercase tracking-[0.2em] text-emerald-700">{{ $leader['role'] }}</span>
                    <h3 class="mt-3 text-xl font-bold text-slate-900">{{ $leader['name'] }}</h3>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600">{{ $leader['desc'] }}</p>
                </div>
            </div>
        @endforeach
    </section>
</div>
@endsection
