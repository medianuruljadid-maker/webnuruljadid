<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pondok Pesantren Nurul Jadid Al Islami</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f7f9f6; }
    </style>
</head>
<body class="text-slate-800 antialiased bg-[#f7f9f6]">

    <!-- Topbar Persis Halaman Home (Sticky di Atas) -->
    <header class="sticky top-0 z-50 bg-[#f7f9f6]/95 backdrop-blur-md transition-all py-4">
        <div class="max-w-7xl mx-auto px-6 flex items-center justify-between">
            <!-- Brand / Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-emerald-800 flex items-center justify-center text-white font-bold text-sm shrink-0 shadow-sm">
                    NJ
                </div>
                <div>
                    <h1 class="text-sm font-bold text-slate-900 leading-tight">PP.NURUL JADID AL ISLAMI</h1>
                    <p class="text-[11px] text-slate-500">Mengaji, Mengabdi dan Membina Akhlakul Karimah</p>
                </div>
            </a>

            <!-- Navigasi Menu -->
            <nav class="hidden md:flex items-center space-x-7 text-sm font-medium text-slate-600">
                <a href="{{ route('home') }}" class="hover:text-emerald-700 transition">Home</a>
                <a href="{{ route('profil') }}" class="hover:text-emerald-700 transition">Profil</a>
                <a href="{{ route('psb') }}" class="hover:text-emerald-700 transition">PSB</a>
                <a href="{{ route('pendidikan') }}" class="hover:text-emerald-700 transition">Pendidikan</a>
                <a href="{{ route('keislaman') }}" class="hover:text-emerald-700 transition">Keislaman</a>
                <a href="{{ route('rubrik') }}" class="hover:text-emerald-700 transition">Rubrik</a>
                <a href="{{ route('pengasuh') }}" class="hover:text-emerald-700 transition">Pengasuh</a>
                <a href="{{ route('download') }}" class="hover:text-emerald-700 transition">Download</a>
                <a href="{{ route('kontak') }}" class="hover:text-emerald-700 transition">Kontak</a>
            </nav>

            <!-- Tombol CTA -->
            <div class="shrink-0">
                <a href="{{ route('psb') }}" class="bg-emerald-900 hover:bg-emerald-950 text-white text-xs font-semibold px-6 py-2.5 rounded-full transition shadow-sm">
                    Daftar Santri
                </a>
            </div>
        </div>
    </header>

    <!-- Konten Halaman -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="mt-20 border-t border-slate-200 bg-white py-8 text-center text-xs text-slate-400">
        &copy; {{ date('Y') }} Pondok Pesantren Nurul Jadid Al Islami. Seluruh Hak Cipta Dilindungi.
    </footer>

</body>
</html>
