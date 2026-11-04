@extends('layouts.app')

@section('content')
<div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
    <div class="mb-6 flex flex-wrap items-center gap-2 text-xs font-medium text-slate-500">
        <a href="{{ route('home') }}" class="transition hover:text-emerald-700">Home</a>
        <span>/</span>
        <span>Berita</span>
        <span>/</span>
        <span class="text-slate-700">Hari Santri 2026</span>
    </div>

    <article class="overflow-hidden rounded-[2rem] border border-slate-200 bg-white shadow-[0_18px_45px_-30px_rgba(15,23,42,0.3)]">
        <div class="relative">
            <img src="{{ asset('images/harisantri.jpg') }}" alt="Upacara Hari Santri" class="h-[260px] w-full object-cover sm:h-[340px] md:h-[430px]">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/65 via-slate-900/10 to-transparent"></div>
            <div class="absolute inset-x-0 bottom-0 p-5 sm:p-8 md:p-10">
                <span class="inline-flex rounded-full border border-white/30 bg-white/15 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.16em] text-white backdrop-blur-sm">
                    Keislaman & Wawasan
                </span>
                <h1 class="mt-3 max-w-4xl text-2xl font-extrabold leading-tight text-white sm:text-3xl md:text-5xl">
                    Santri Pesantren Nurul Jadid Al Islami Melaksanakan Upacara Peringatan Hari Santri Nasional 2026
                </h1>
            </div>
        </div>

        <div class="grid gap-8 px-5 py-6 sm:px-8 md:px-10 lg:grid-cols-[minmax(0,1.8fr)_360px]">
            <div class="space-y-6 text-base leading-8 text-slate-600">
                <div class="flex flex-wrap items-center gap-4 border-b border-slate-100 pb-4 text-sm text-slate-500">
                    <span>Oleh: Humas Pesantren</span>
                    <span class="text-slate-300">•</span>
                    <span>30 Oktober 2026</span>
                </div>

                <p>
                    Pondok pesantren terus mendorong santri untuk memiliki komitmen kebangsaan yang kokoh sejalan dengan penguasaan ilmu agama yang mendalam. Hal ini dibuktikan dengan pelaksanaan upacara bendera memperingati Hari Santri Nasional tahun 2026 yang berlangsung khidmat dan penuh makna.
                </p>

                <p>
                    Dalam kegiatan tersebut, para santri hadir dengan sikap disiplin, khidmat, dan semangat kebangsaan yang tinggi. Upacara ini bukan sekadar rutinitas tahunan, tetapi menjadi momentum untuk menegaskan bahwa santri adalah generasi yang siap menjadi teladan dalam keilmuan, akhlak, serta pengabdian bagi bangsa dan agama.
                </p>

                <div class="grid gap-4 sm:grid-cols-2">
                    <img src="{{ asset('images/warta.jpg') }}" alt="Foto kegiatan santri" class="h-56 w-full rounded-2xl object-cover shadow-sm">
                    <img src="{{ asset('images/wati.jpg') }}" alt="Foto santri berbaris" class="h-56 w-full rounded-2xl object-cover shadow-sm">
                </div>

                <p>
                    Kegiatan itu diikuti oleh seluruh santri dari berbagai tingkatan pendidikan dengan penuh kekhusyukan. Pimpinan pesantren juga menegaskan pentingnya menumbuhkan semangat nasionalisme yang tidak terpisah dari nilai-nilai keislaman. Dengan demikian, santri diharapkan menjadi insan yang cerdas secara intelektual, kuat secara spiritual, dan bermanfaat bagi masyarakat.
                </p>

                <p>
                    Semangat Hari Santri Nasional ini perlu terus dijaga dan dikembangkan dalam setiap aktivitas pembelajaran dan pengabdian. Bagi Pondok Pesantren Nurul Jadid Al Islami, momentum ini menjadi pengingat bahwa pendidikan tidak hanya mentransfer ilmu, tetapi juga membentuk karakter dan tanggung jawab sosial.
                </p>
            </div>

            <aside class="space-y-5">
                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5">
                    <h3 class="mb-4 text-lg font-bold text-slate-800">Berita Lainnya</h3>
                    <div class="space-y-4">
                        @php
                            $items = [
                                ['title' => 'Kiai Berpesan Lulusan Santri Wajib Hadirkan Manfaat dan Akhlak Terpuji', 'date' => '24 Okt 2026'],
                                ['title' => 'Capaian Akademik Santri Harus Bermuara pada Manfaat Nyata bagi Masyarakat', 'date' => '25 Okt 2026'],
                                ['title' => 'Gelar Pengabdian Masyarakat, Poskestren Layani Ratusan Warga Sekitar', 'date' => '22 Okt 2026'],
                            ];
                        @endphp

                        @foreach ($items as $item)
                            <div class="border-b border-slate-200 pb-3 last:border-0 last:pb-0">
                                <p class="text-[11px] font-semibold uppercase tracking-wide text-emerald-700">{{ $item['date'] }}</p>
                                <p class="mt-1 text-sm font-medium leading-6 text-slate-700">{{ $item['title'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                    <img src="{{ asset('images/gedung.jpg') }}" alt="Gedung pondok" class="h-52 w-full object-cover">
                </div>
            </aside>
        </div>
    </article>
</div>
@endsection
