<!DOCTYPE html>
<html lang="id" x-data="{
    darkMode: localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches),
    toggleTheme() {
        this.darkMode = !this.darkMode;
        if (this.darkMode) {
            document.documentElement.classList.add('dark');
            localStorage.setItem('theme', 'dark');
        } else {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('theme', 'light');
        }
    }
}"
x-init="if (darkMode) { document.documentElement.classList.add('dark'); } else { document.documentElement.classList.remove('dark'); }"
:class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pondok Pesantren Nurul Jadid Al Islami</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f7f9f6; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#f7f9f6] dark:bg-slate-900 text-slate-800 dark:text-slate-100 antialiased flex flex-col min-h-screen transition-colors duration-300">

    <!-- Header / Navbar dengan Tombol Mode Malam & Menu Mobile -->
    <header x-data="{ mobileMenuOpen: false, profilOpen: false }" class="sticky top-0 z-50 border-b border-slate-200/80 dark:border-slate-800 bg-[#f7f9f6]/95 dark:bg-slate-900/95 backdrop-blur-md">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-emerald-800 text-sm font-bold text-white shadow-sm">
                    NJ
                </div>
                <div>
                    <h1 class="text-sm font-bold leading-tight text-slate-900 dark:text-white">PP.NURUL JADID AL ISLAMI</h1>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400">Mengaji, Mengabdi dan Membina Akhlakul Karimah</p>
                </div>
            </a>

            <!-- Menu Desktop -->
            <nav class="hidden items-center gap-6 text-sm font-medium text-slate-600 dark:text-slate-300 lg:flex">
                <a href="{{ route('home') }}" class="transition hover:text-emerald-700 dark:hover:text-emerald-400">Home</a>

                <div class="group relative inline-block">
                    <a href="{{ route('profil') }}" class="inline-flex items-center gap-1 transition hover:text-emerald-700 dark:hover:text-emerald-400">
                        Profil
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </a>
                    <div class="absolute left-0 top-full z-50 mt-3 w-48 overflow-hidden rounded-xl border border-slate-100 dark:border-slate-800 bg-white dark:bg-slate-800 shadow-lg opacity-0 invisible transition-all duration-200 group-hover:visible group-hover:opacity-100">
                        <div class="flex flex-col text-sm text-slate-600 dark:text-slate-300">
                            <a href="/profil/visi-misi" class="px-4 py-2.5 transition hover:bg-slate-50 dark:hover:bg-slate-700 hover:text-emerald-700">Visi Misi</a>
                            <a href="/profil/sejarah" class="px-4 py-2.5 transition hover:bg-slate-50 dark:hover:bg-slate-700 hover:text-emerald-700">Sejarah</a>
                            <a href="/profil/nasab" class="px-4 py-2.5 transition hover:bg-slate-50 dark:hover:bg-slate-700 hover:text-emerald-700">Nasab</a>
                            <a href="/profil/sanad-keilmuan" class="px-4 py-2.5 transition hover:bg-slate-50 dark:hover:bg-slate-700 hover:text-emerald-700">Sanad Keilmuan</a>
                        </div>
                    </div>
                </div>

                <a href="{{ route('psb') }}" class="transition hover:text-emerald-700 dark:hover:text-emerald-400">PSB</a>
                <a href="{{ route('pendidikan') }}" class="transition hover:text-emerald-700 dark:hover:text-emerald-400">Pendidikan</a>
                <a href="{{ route('keislaman') }}" class="transition hover:text-emerald-700 dark:hover:text-emerald-400">Keislaman</a>
                <a href="{{ route('rubrik') }}" class="transition hover:text-emerald-700 dark:hover:text-emerald-400">Rubrik</a>
                <a href="{{ route('pengasuh') }}" class="transition hover:text-emerald-700 dark:hover:text-emerald-400">Pengasuh</a>
                <a href="{{ route('download') }}" class="transition hover:text-emerald-700 dark:hover:text-emerald-400">Download</a>
                <a href="{{ route('kontak') }}" class="transition hover:text-emerald-700 dark:hover:text-emerald-400">Kontak</a>
            </nav>

            <div class="flex items-center gap-2 sm:gap-3">
                <!-- Tombol Mode Malam / Siang -->
                <button @click="toggleTheme()"
                        class="p-2.5 rounded-full bg-slate-200 dark:bg-slate-800 text-slate-700 dark:text-yellow-400 transition hover:scale-105 focus:outline-none shadow-sm cursor-pointer"
                        title="Ubah Mode Tampilan">
                    <svg x-show="darkMode" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                    </svg>
                    <svg x-show="!darkMode" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                    </svg>
                </button>

                <a href="{{ route('psb') }}" class="hidden rounded-full bg-emerald-900 px-5 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-950 lg:inline-block">
                    Daftar Santri
                </a>

                <!-- Tombol Hamburger (Hanya Muncul di HP & Tablet) -->
                <button @click="mobileMenuOpen = !mobileMenuOpen"
                        type="button"
                        class="inline-flex items-center justify-center rounded-lg p-2 text-slate-700 dark:text-slate-200 hover:bg-slate-200 dark:hover:bg-slate-800 focus:outline-none lg:hidden"
                        aria-label="Buka menu navigasi">
                    <svg x-show="!mobileMenuOpen" class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg x-show="mobileMenuOpen" x-cloak class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Panel Menu Mobile -->
        <div x-show="mobileMenuOpen"
             x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="border-t border-slate-200 dark:border-slate-800 bg-[#f7f9f6] dark:bg-slate-900 px-4 pt-2 pb-5 lg:hidden">
            <nav class="flex flex-col space-y-1 text-sm font-medium text-slate-700 dark:text-slate-200">
                <a href="{{ route('home') }}" class="rounded-lg px-3 py-2.5 hover:bg-slate-200/70 dark:hover:bg-slate-800 hover:text-emerald-700 dark:hover:text-emerald-400">Home</a>

                <!-- Dropdown Profil di Mobile -->
                <div>
                    <button @click="profilOpen = !profilOpen" type="button" class="flex w-full items-center justify-between rounded-lg px-3 py-2.5 text-left hover:bg-slate-200/70 dark:hover:bg-slate-800 hover:text-emerald-700 dark:hover:text-emerald-400">
                        <span>Profil</span>
                        <svg :class="{ 'rotate-180': profilOpen }" class="h-4 w-4 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="profilOpen" x-cloak class="mt-1 ml-4 flex flex-col space-y-1 border-l-2 border-emerald-700/40 pl-3 text-xs text-slate-600 dark:text-slate-300">
                        <a href="{{ route('profil') }}" class="rounded-md px-3 py-2 hover:bg-slate-200/70 dark:hover:bg-slate-800 hover:text-emerald-700 dark:hover:text-emerald-400">Profil Pondok</a>
                        <a href="/profil/visi-misi" class="rounded-md px-3 py-2 hover:bg-slate-200/70 dark:hover:bg-slate-800 hover:text-emerald-700 dark:hover:text-emerald-400">Visi Misi</a>
                        <a href="/profil/sejarah" class="rounded-md px-3 py-2 hover:bg-slate-200/70 dark:hover:bg-slate-800 hover:text-emerald-700 dark:hover:text-emerald-400">Sejarah</a>
                        <a href="/profil/nasab" class="rounded-md px-3 py-2 hover:bg-slate-200/70 dark:hover:bg-slate-800 hover:text-emerald-700 dark:hover:text-emerald-400">Nasab</a>
                        <a href="/profil/sanad-keilmuan" class="rounded-md px-3 py-2 hover:bg-slate-200/70 dark:hover:bg-slate-800 hover:text-emerald-700 dark:hover:text-emerald-400">Sanad Keilmuan</a>
                    </div>
                </div>

                <a href="{{ route('psb') }}" class="rounded-lg px-3 py-2.5 hover:bg-slate-200/70 dark:hover:bg-slate-800 hover:text-emerald-700 dark:hover:text-emerald-400">PSB</a>
                <a href="{{ route('pendidikan') }}" class="rounded-lg px-3 py-2.5 hover:bg-slate-200/70 dark:hover:bg-slate-800 hover:text-emerald-700 dark:hover:text-emerald-400">Pendidikan</a>
                <a href="{{ route('keislaman') }}" class="rounded-lg px-3 py-2.5 hover:bg-slate-200/70 dark:hover:bg-slate-800 hover:text-emerald-700 dark:hover:text-emerald-400">Keislaman</a>
                <a href="{{ route('rubrik') }}" class="rounded-lg px-3 py-2.5 hover:bg-slate-200/70 dark:hover:bg-slate-800 hover:text-emerald-700 dark:hover:text-emerald-400">Rubrik</a>
                <a href="{{ route('pengasuh') }}" class="rounded-lg px-3 py-2.5 hover:bg-slate-200/70 dark:hover:bg-slate-800 hover:text-emerald-700 dark:hover:text-emerald-400">Pengasuh</a>
                <a href="{{ route('download') }}" class="rounded-lg px-3 py-2.5 hover:bg-slate-200/70 dark:hover:bg-slate-800 hover:text-emerald-700 dark:hover:text-emerald-400">Download</a>
                <a href="{{ route('kontak') }}" class="rounded-lg px-3 py-2.5 hover:bg-slate-200/70 dark:hover:bg-slate-800 hover:text-emerald-700 dark:hover:text-emerald-400">Kontak</a>

                <a href="{{ route('psb') }}" class="mt-3 block rounded-full bg-emerald-900 px-5 py-3 text-center text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-950">
                    Daftar Santri
                </a>
            </nav>
        </div>
    </header>

    <!-- Konten Halaman Dinamis -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer Profesional -->
    <footer class="mt-24 bg-slate-950 text-slate-300 pt-16 pb-8 border-t border-emerald-900/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-10 pb-12 border-b border-slate-800">

            <div class="space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-800 flex items-center justify-center text-white font-bold text-lg shadow-md">
                        NJ
                    </div>
                    <div>
                        <h3 class="text-white font-bold text-sm tracking-wide">PP. NURUL JADID AL ISLAMI</h3>
                        <p class="text-[11px] text-emerald-400">Mengaji, Mengabdi dan Membina Akhlakul Karimah</p>
                    </div>
                </div>
                <p class="text-xs text-slate-400 leading-relaxed">
                    Membangun Peradaban Untuk Generasi Masa Depan yang unggul dalam IPTEK dan kokoh dalam IMTAQ.
                </p>
            </div>

            <div class="space-y-3">
                <h4 class="text-white font-bold text-sm tracking-wider uppercase mb-4 border-l-2 border-emerald-500 pl-3">Hubungi Kami</h4>
                <p class="text-xs text-slate-400 flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-emerald-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Jl. KH. Salim no.99 Sumber Wringin - Sukowono - Jember</span>
                </p>
                <p class="text-xs text-slate-400 flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    <span>081234567890</span>
                </p>
                <p class="text-xs text-slate-400 flex items-center gap-2.5">
                    <svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span>info@nuruljadid.sch.id</span>
                </p>
            </div>

            <div class="space-y-4">
                <h4 class="text-white font-bold text-sm tracking-wider uppercase mb-4 border-l-2 border-emerald-500 pl-3">Media Sosial Resmi</h4>
                <div class="flex flex-col space-y-2.5 text-xs text-slate-400">
                    <a href="https://facebook.com" target="_blank" class="flex items-center gap-3 hover:text-emerald-400 transition group">
                        <span class="w-7 h-7 rounded-lg bg-slate-900 group-hover:bg-emerald-800 flex items-center justify-center text-white transition">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </span>
                        <span>Facebook Resmi Pesantren</span>
                    </a>
                    <a href="https://instagram.com" target="_blank" class="flex items-center gap-3 hover:text-emerald-400 transition group">
                        <span class="w-7 h-7 rounded-lg bg-slate-900 group-hover:bg-emerald-800 flex items-center justify-center text-white transition">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </span>
                        <span>Instagram @nuruljadid</span>
                    </a>
                    <a href="https://youtube.com" target="_blank" class="flex items-center gap-3 hover:text-emerald-400 transition group">
                        <span class="w-7 h-7 rounded-lg bg-slate-900 group-hover:bg-emerald-800 flex items-center justify-center text-white transition">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        </span>
                        <span>YouTube Official Channel</span>
                    </a>
                    <a href="https://tiktok.com" target="_blank" class="flex items-center gap-3 hover:text-emerald-400 transition group">
                        <span class="w-7 h-7 rounded-lg bg-slate-900 group-hover:bg-emerald-800 flex items-center justify-center text-white transition">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.5.18-1.92 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.35-.57.52-1.24.53-1.92.01-4.24 0-8.48.01-12.73z"/></svg>
                        </span>
                        <span>TikTok Nurul Jadid</span>
                    </a>
                </div>
            </div>

        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 text-center text-xs text-slate-500">
            <p>&copy; {{ date('Y') }} Pondok Pesantren Nurul Jadid Al Islami. Seluruh Hak Cipta Dilindungi.</p>
        </div>
    </footer>
</body>
</html>