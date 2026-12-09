<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fakultas Sains dan Teknik — Sistem Informasi Akreditasi LAM-INFOKOM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <style>
        .reveal {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity 0.7s ease, transform 0.7s ease;
        }
        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased" x-data="{ mobileMenuOpen: false, searchOpen: false }">

    <!-- HEADER / NAVBAR -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-slate-200 shadow-2xs">
        <div class="max-w-[1380px] mx-auto px-4 lg:px-8">
            <div class="flex items-center justify-between h-20 gap-3">
                <!-- Logo Kiri -->
                <a href="#beranda" class="flex items-center gap-3 shrink-0">
                    <div class="w-11 h-11 rounded-full bg-amber-400/20 border-2 border-amber-500 flex items-center justify-center text-amber-700 font-extrabold text-sm shadow-2xs">
                        FST
                    </div>
                    <div class="border-l-2 border-slate-300 pl-3 leading-tight">
                        <div class="text-xs font-extrabold tracking-wide text-slate-900 uppercase">FAKULTAS</div>
                        <div class="text-xs font-extrabold tracking-wide text-slate-900 uppercase">SAINS DAN TEKNIK</div>
                        <div class="text-[10px] font-medium text-slate-500">LAM-INFOKOM • UPPS</div>
                    </div>
                </a>

                <!-- Tombol aksi utama, ditempatkan dekat logo agar mudah terlihat -->
                <div class="hidden sm:flex items-center gap-2 shrink-0">
                    <a href="#profil"
                       class="px-4 py-1.5 rounded-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold shadow-2xs transition">
                        Visit Website
                    </a>
                    <a href="{{ route('login') }}"
                       class="px-4 py-1.5 rounded-full bg-amber-400 hover:bg-amber-500 text-slate-950 text-xs font-bold shadow-2xs transition">
                        Portal Akademik
                    </a>
                </div>

                <!-- Menu Navigasi Desktop dengan Dropdown -->
                <nav class="hidden xl:flex items-center gap-1 text-[13px] font-semibold text-slate-700">
                    @foreach($navMenus as $menu)
                        <div class="relative" x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false">
                            <a href="{{ $menu['href'] }}"
                               @if(count($menu['items']) > 0) @click.prevent="open = !open" @endif
                               class="inline-flex items-center gap-1 px-2.5 py-2 rounded-lg transition {{ ($menu['active'] ?? false) ? 'text-slate-950 border-b-2 border-blue-600 rounded-b-none' : 'hover:text-blue-600 hover:bg-slate-50' }}">
                                <span>{{ $menu['label'] }}</span>
                                @if(count($menu['items']) > 0)
                                    <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-200" :class="open ? 'rotate-180 text-blue-600' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                @endif
                            </a>

                            @if(count($menu['items']) > 0)
                                <div x-show="open"
                                     x-transition:enter="transition ease-out duration-150"
                                     x-transition:enter-start="opacity-0 translate-y-1"
                                     x-transition:enter-end="opacity-100 translate-y-0"
                                     x-transition:leave="transition ease-in duration-100"
                                     x-transition:leave-start="opacity-100 translate-y-0"
                                     x-transition:leave-end="opacity-0 translate-y-1"
                                     style="display: none;"
                                     class="absolute left-0 mt-1 w-80 bg-white rounded-xl shadow-xl border border-slate-200/90 p-2 z-50">
                                    @foreach($menu['items'] as $sub)
                                        <a href="{{ $sub['href'] }}"
                                           class="block px-3.5 py-2.5 rounded-lg hover:bg-blue-50/70 transition group">
                                            <div class="text-xs font-bold text-slate-900 group-hover:text-blue-700">{{ $sub['title'] }}</div>
                                            <div class="text-[11px] text-slate-500 mt-0.5 leading-snug">{{ $sub['desc'] }}</div>
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </nav>

                <!-- Aksi Kanan Atas -->
                <div class="hidden sm:flex items-center gap-2.5 shrink-0">
                    <button type="button" @click="searchOpen = !searchOpen" title="Cari Informasi"
                            class="p-2 rounded-full text-slate-600 hover:bg-slate-100 transition">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>

                </div>

                <!-- Tombol Menu Mobile -->
                <button type="button" @click="mobileMenuOpen = !mobileMenuOpen"
                        class="xl:hidden p-2 rounded-lg border border-slate-200 text-slate-700">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>

            <!-- Bar Pencarian Cepat -->
            <div x-show="searchOpen" style="display: none;" class="pb-3 border-t border-slate-100 pt-3">
                <form action="#publikasi" class="flex gap-2 max-w-xl ml-auto">
                    <input type="text" placeholder="Cari program studi, publikasi DTPR, HKI, atau dokumen LKPS..."
                           class="w-full rounded-full border border-slate-300 px-4 py-1.5 text-xs focus:outline-none focus:border-blue-600">
                    <button type="submit" class="px-4 py-1.5 rounded-full bg-blue-600 text-white text-xs font-semibold">Cari</button>
                </form>
            </div>
        </div>

        <!-- Drawer Navigasi Mobile -->
        <div x-show="mobileMenuOpen" style="display: none;" class="xl:hidden bg-white border-t border-slate-200 px-4 py-4 max-h-[80vh] overflow-y-auto">
            <div class="space-y-1">
                @foreach($navMenus as $menu)
                    <div x-data="{ subOpen: false }" class="border-b border-slate-100 pb-1">
                        <div class="flex items-center justify-between">
                            <a href="{{ $menu['href'] }}" @click="mobileMenuOpen = false" class="py-2 text-sm font-semibold text-slate-800">
                                {{ $menu['label'] }}
                            </a>
                            @if(count($menu['items']) > 0)
                                <button type="button" @click="subOpen = !subOpen" class="p-1.5 text-xs text-slate-500">
                                    <span x-text="subOpen ? '−' : '+'"></span>
                                </button>
                            @endif
                        </div>
                        @if(count($menu['items']) > 0)
                            <div x-show="subOpen" class="pl-3 pb-2 space-y-1.5">
                                @foreach($menu['items'] as $sub)
                                    <a href="{{ $sub['href'] }}" @click="mobileMenuOpen = false" class="block text-xs text-slate-600 hover:text-blue-600">
                                        • {{ $sub['title'] }}
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
            <div class="mt-4 grid grid-cols-2 gap-2">
                <a href="#profil" class="py-2 rounded-full bg-blue-600 text-white text-xs font-bold text-center">Visit Website</a>
                <a href="{{ route('login') }}" class="py-2 rounded-full bg-amber-400 text-slate-950 text-xs font-bold text-center">Portal Akademik</a>
            </div>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section id="beranda" class="relative">
        <div class="relative min-h-[540px] lg:min-h-[600px] flex items-center justify-center text-center px-4 overflow-hidden">
            <!-- Gambar Latar Gedung Kampus -->
            <img src="{{ asset('images/hero-fst.jpeg') }}"
                 alt="Gedung Fakultas Sains dan Teknik"
                 class="absolute inset-0 w-full h-full object-cover object-center">
            <!-- Overlay Gelap Biru-Slate -->
            <div class="absolute inset-0 bg-gradient-to-b from-slate-900/75 via-slate-900/70 to-slate-950/85"></div>

            <!-- Konten Tengah Hero -->
            <div class="relative z-10 max-w-4xl mx-auto pb-20 pt-10">
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/10 border border-white/20 text-amber-300 text-xs font-semibold mb-4 backdrop-blur-xs">
                    Sistem Informasi Kinerja & Akreditasi LAM-INFOKOM 2.1
                </span>
                <h1 class="text-3xl sm:text-5xl lg:text-[54px] font-extrabold tracking-tight text-white uppercase leading-tight drop-shadow">
                    FAKULTAS SAINS DAN TEKNIK
                </h1>
                <p class="mt-4 text-base sm:text-xl text-slate-200 font-medium max-w-2xl mx-auto">
                    Pusat Inovasi, Pendidikan Sains, dan Teknologi Terdepan
                </p>

                <!-- 2 Tombol CTA Sesuai Mockup -->
                <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                    <a href="#program-studi"
                       class="px-7 py-3.5 rounded-full bg-amber-400 hover:bg-amber-300 text-slate-950 text-xs sm:text-sm font-extrabold tracking-wider uppercase shadow-lg shadow-amber-500/25 transition">
                        PROGRAM STUDI
                    </a>
                    <a href="#profil"
                       class="px-7 py-3.5 rounded-full bg-slate-900/50 hover:bg-white hover:text-slate-900 text-white border-2 border-white/80 text-xs sm:text-sm font-extrabold tracking-wider uppercase backdrop-blur-xs transition">
                        TENTANG FAKULTAS
                    </a>
                </div>
            </div>
        </div>

        <!-- 4 Kartu Ringkasan Statistik Mengambang di Bawah Hero -->
        <div class="max-w-6xl mx-auto px-4 sm:px-6 -mt-20 relative z-20">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Kartu 1 -->
                <div class="bg-white rounded-2xl shadow-lg border border-slate-200/80 overflow-hidden group">
                    <div class="h-28 overflow-hidden relative">
                        <img src="{{ asset('images/card-prodi.jpeg') }}"
                             alt="Program Studi FST"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/70 to-transparent flex items-end p-3">
                            <span class="text-white text-xs font-bold">{{ $heroStats['jumlah_prodi'] }} Program Studi Aktif</span>
                        </div>
                    </div>
                    <div class="p-3.5 flex items-center justify-between">
                        <div>
                            <div class="text-xs text-slate-500">Lingkup UPPS</div>
                            <div class="text-sm font-extrabold text-slate-900">Sains & Informatika</div>
                        </div>
                        <a href="#program-studi" class="text-xs font-bold text-blue-600 hover:underline">Lihat →</a>
                    </div>
                </div>

                <!-- Kartu 2 -->
                <div class="bg-white rounded-2xl shadow-lg border border-slate-200/80 overflow-hidden group">
                    <div class="h-28 overflow-hidden relative">
                        <img src="{{ asset('images/card-sdm.jpeg') }}"
                             alt="Dosen Tetap & SDM FST"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/70 to-transparent flex items-end p-3">
                            <span class="text-white text-xs font-bold">{{ $heroStats['jumlah_dosen'] }} Dosen Tetap (DTPR)</span>
                        </div>
                    </div>
                    <div class="p-3.5 flex items-center justify-between">
                        <div>
                            <div class="text-xs text-slate-500">Rata-rata EWMP</div>
                            <div class="text-sm font-extrabold text-slate-900">{{ number_format($heroStats['total_ewmp_sks'], 1) }} SKS Aktif</div>
                        </div>
                        <a href="#visualisasi-data" class="text-xs font-bold text-blue-600 hover:underline">Grafik →</a>
                    </div>
                </div>

                <!-- Kartu 3 -->
                <div class="bg-white rounded-2xl shadow-lg border border-slate-200/80 p-5 flex flex-col justify-between text-center">
                    <div class="w-10 h-10 mx-auto rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-extrabold text-lg">
                        =
                    </div>
                    <div class="my-2">
                        <div class="text-2xl font-extrabold text-slate-900">{{ $heroStats['persen_capaian_lkps'] }}%</div>
                        <div class="text-xs font-semibold text-slate-500 mt-0.5">Kesiapan Instrumen LKPS</div>
                    </div>
                    <div class="text-[11px] text-emerald-600 font-semibold">Tersinkronisasi Real-Time</div>
                </div>

                <!-- Kartu 4 -->
                <div class="bg-white rounded-2xl shadow-lg border border-slate-200/80 p-5 flex flex-col justify-between text-center">
                    <div class="w-10 h-10 mx-auto rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <div class="my-2">
                        <div class="text-2xl font-extrabold text-slate-900">{{ $heroStats['jumlah_mahasiswa'] }}+</div>
                        <div class="text-xs font-semibold text-slate-500 mt-0.5">Mahasiswa Aktif & Luaran</div>
                    </div>
                    <div class="text-[11px] text-blue-600 font-semibold">Masa Tunggu {{ $heroStats['masa_tunggu'] }} Bulan</div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 1: PROFIL & VISI MISI FAKULTAS -->
    <section id="profil" class="py-16 lg:py-20 max-w-7xl mx-auto px-4 sm:px-6 reveal">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6">
                <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-bold uppercase tracking-wider">
                    Profil & Diferensiasi Misi (Tabel 6 LKPS)
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-3 leading-snug">
                    Membangun Ekosistem Akademik Unggul Berbasis Mutu & Teknologi Informasi
                </h2>
                <p class="text-sm sm:text-base text-slate-600 mt-4 leading-relaxed">
                    Fakultas Sains dan Teknik berkomitmen menyelenggarakan pendidikan tinggi berbasis <em>Outcome-Based Education (OBE)</em>, penelitian terapan berdampak, serta pengabdian kepada masyarakat yang terukur melalui sistem penjaminan mutu internal (SPMI) sesuai standar LAM-INFOKOM.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6">
                    <div class="bg-white p-4 rounded-xl border border-slate-200">
                        <div class="text-xs font-bold text-blue-700 uppercase">Visi Keilmuan</div>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                            Menjadi pusat pengembangan sains, rekayasa perangkat lunak, dan sistem cerdas yang adaptif terhadap kebutuhan industri dan masyarakat.
                        </p>
                    </div>
                    <div class="bg-white p-4 rounded-xl border border-slate-200">
                        <div class="text-xs font-bold text-amber-600 uppercase">Tata Kelola Akuntabel</div>
                        <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                            Integrasi pelaporan Tridarma Dosen (DTPR), verifikasi Staf, dan evaluasi Kaprodi secara transparan dan real-time.
                        </p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Ringkasan Data Terverifikasi Admin</h3>
                            <p class="text-xs text-slate-500">Rekapitulasi langsung dari database LKPS & SDM</p>
                        </div>
                        <a href="{{ route('login') }}" class="text-xs font-bold text-blue-600 hover:underline">Kelola di Portal →</a>
                    </div>
                    <div class="grid grid-cols-2 gap-4 mt-4">
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                            <div class="text-xs text-slate-500">Publikasi & HKI Approved</div>
                            <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $heroStats['total_publikasi_hki'] }}</div>
                            <div class="text-[11px] text-emerald-600 mt-0.5">Tabel 3.C.2, 3.C.3 & 4.C.3</div>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                            <div class="text-xs text-slate-500">Dana Penelitian & PkM</div>
                            <div class="text-2xl font-extrabold text-slate-900 mt-1">
                                Rp {{ number_format($chartData['pendanaanTridarma'][0] + $chartData['pendanaanTridarma'][1], 1) }} Jt
                            </div>
                            <div class="text-[11px] text-blue-600 mt-0.5">Hibah TS-2 s.d. TS</div>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                            <div class="text-xs text-slate-500">Tenaga Kependidikan</div>
                            <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $heroStats['jumlah_tendik'] }} SDM</div>
                            <div class="text-[11px] text-slate-500 mt-0.5">Laboran, Pustakawan & Admin</div>
                        </div>
                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-100">
                            <div class="text-xs text-slate-500">Rata-rata Masa Tunggu</div>
                            <div class="text-2xl font-extrabold text-slate-900 mt-1">{{ $heroStats['masa_tunggu'] }} Bln</div>
                            <div class="text-[11px] text-amber-600 mt-0.5">Tracer Study Lulusan (2.B.4)</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Struktur organisasi dan visi misi ringkas (bagian dari menu Profil) --}}
    <section id="struktur" class="py-16 bg-slate-50 border-y border-slate-200 reveal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="rounded-2xl bg-white border border-slate-200 p-6">
                    <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-bold uppercase tracking-wider">Visi &amp; Misi</span>
                    <h2 class="mt-3 text-xl font-extrabold text-slate-900">Fakultas Sains dan Teknik</h2>
                    <p class="mt-3 text-sm text-slate-600 leading-relaxed">
                        Menjadi fakultas unggul dalam pengembangan ilmu sains dan teknik yang berdaya guna bagi masyarakat,
                        dengan pembelajaran berbasis luaran, penelitian terapan, dan pengabdian yang terukur.
                    </p>
                    <ul class="mt-4 space-y-2 text-sm text-slate-600">
                        <li>1. Menyelenggarakan pendidikan sains dan teknik bermutu sesuai kebutuhan pengguna lulusan.</li>
                        <li>2. Mengembangkan penelitian yang mendukung kebutuhan daerah dan nasional.</li>
                        <li>3. Melaksanakan pengabdian kepada masyarakat berbasis keilmuan.</li>
                        <li>4. Menerapkan tata kelola fakultas yang akuntabel melalui sistem penjaminan mutu.</li>
                    </ul>
                </div>

                <div class="rounded-2xl bg-white border border-slate-200 p-6">
                    <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold uppercase tracking-wider">Struktur Organisasi</span>
                    <h2 class="mt-3 text-xl font-extrabold text-slate-900">Pimpinan dan Unit Pengelola</h2>
                    <ul class="mt-4 space-y-3 text-sm">
                        <li class="flex items-start gap-3">
                            <span class="mt-1 h-2 w-2 rounded-full bg-emerald-500"></span>
                            <div>
                                <p class="font-bold text-slate-800">Dekan Fakultas Sains dan Teknik</p>
                                <p class="text-xs text-slate-500">Pimpinan UPPS dan penanggung jawab mutu fakultas</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-1 h-2 w-2 rounded-full bg-emerald-500"></span>
                            <div>
                                <p class="font-bold text-slate-800">Wakil Dekan Bidang Akademik</p>
                                <p class="text-xs text-slate-500">Kurikulum, pembelajaran dan penjaminan mutu akademik</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-1 h-2 w-2 rounded-full bg-emerald-500"></span>
                            <div>
                                <p class="font-bold text-slate-800">Ketua Program Studi</p>
                                <p class="text-xs text-slate-500">
                                    {{ collect($prodiList ?? [])->pluck('nama')->filter()->take(4)->join(', ') ?: 'Teknik Informatika dan Sistem Informasi' }}
                                </p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-1 h-2 w-2 rounded-full bg-emerald-500"></span>
                            <div>
                                <p class="font-bold text-slate-800">Unit Penjaminan Mutu (UPM)</p>
                                <p class="text-xs text-slate-500">Audit mutu internal dan pendampingan akreditasi LAM-INFOKOM</p>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>


    <!-- SECTION 2: VISUALISASI DATA KINERJA & AKREDITASI (CHART.JS SAAT SCROLL) -->
    <section id="visualisasi-data" class="py-16 bg-white border-y border-slate-200 reveal">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            {{-- Sortir TS dan diagram target vs capaian --}}
            <div class="mb-10 rounded-2xl border border-slate-200 bg-slate-50 p-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Target dan Pencapaian Indikator LKPS</h3>
                        <p class="text-xs text-slate-500">Dihitung otomatis dari data yang diinput kaprodi dan dosen.</p>
                    </div>
                    <form method="GET" action="#visualisasi-data" class="flex items-center gap-2">
                        <label class="text-xs font-bold text-slate-600">Sortir TS</label>
                        <select name="ts" onchange="this.form.submit()"
                                class="rounded-xl border border-slate-300 px-3 py-2 text-xs font-semibold">
                            @foreach(($daftarTs ?? collect()) as $ts)
                                <option value="{{ $ts }}" @selected(($tsAktif ?? '') === $ts)>{{ $ts }}</option>
                            @endforeach
                            @if(($daftarTs ?? collect())->isEmpty())
                                <option value="{{ $tsAktif }}">{{ $tsAktif }}</option>
                            @endif
                        </select>
                    </form>
                </div>

                <div class="mt-5 space-y-3">
                    @foreach(($targetPencapaian ?? collect()) as $ind)
                        <div>
                            <div class="flex items-center justify-between text-xs font-semibold text-slate-700">
                                <span>{{ $ind['kode'] }} {{ $ind['label'] }}</span>
                                <span>{{ $ind['capaian'] }} / {{ $ind['target'] }} ({{ $ind['persen'] }}%)</span>
                            </div>
                            <div class="mt-1 h-3 w-full overflow-hidden rounded-full bg-slate-200">
                                <div class="h-3 rounded-full bg-emerald-500" style="width: {{ $ind['persen'] }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <p class="mt-4 text-[11px] font-semibold text-slate-500">
                    Tabel prodi terisi pada TS {{ $tsAktif }}: {{ $tabelProdiTerisi ?? 0 }} dari 16 tabel (1.A.1 – 2.B.6).
                </p>
            </div>

            <div class="text-center max-w-3xl mx-auto mb-12">
                <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-bold uppercase">
                    Dashboard Publik • Visualisasi Data Admin
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-3">
                    Capaian Kinerja Akademik, Riset & Luaran LKPS
                </h2>
                <p class="text-sm text-slate-500 mt-2">
                    Grafik interaktif di bawah ini disinkronkan secara otomatis dari data terverifikasi Kaprodi, Dosen (DTPR), dan Staf Verifikator.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Diagram 1: Stacked Bar Publikasi Penelitian (IB, I, S1-S4, T) -->
                <div class="lg:col-span-7 bg-slate-50 rounded-2xl border border-slate-200 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Publikasi Penelitian DTPR per Kategori (Tabel 3.C.2)</h3>
                            <p class="text-xs text-slate-500">Sebaran publikasi IB, I, Sinta 1–4, dan T pada TS-2, TS-1, dan TS</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-md bg-blue-100 text-blue-700 text-[11px] font-bold">Approved</span>
                    </div>
                    <div class="h-72">
                        <canvas id="chartPublikasi"></canvas>
                    </div>
                </div>

                <!-- Diagram 2: Bar Perolehan HKI & Diseminasi PkM -->
                <div class="lg:col-span-5 bg-slate-50 rounded-2xl border border-slate-200 p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Perolehan HKI & Diseminasi PkM</h3>
                            <p class="text-xs text-slate-500">Tabel 3.C.3, 4.C.2 & 4.C.3 per periode pelaporan</p>
                        </div>
                        <span class="px-2.5 py-1 rounded-md bg-emerald-100 text-emerald-700 text-[11px] font-bold">Luaran</span>
                    </div>
                    <div class="h-72">
                        <canvas id="chartHkiDiseminasi"></canvas>
                    </div>
                </div>

                <!-- Diagram 3: Tren Mahasiswa Baru, Aktif & Lulus (2.A.3) -->
                <div class="lg:col-span-6 bg-slate-50 rounded-2xl border border-slate-200 p-6">
                    <div class="mb-4">
                        <h3 class="text-base font-bold text-slate-900">Tren Kondisi Mahasiswa (Tabel 2.A.3)</h3>
                        <p class="text-xs text-slate-500">Perbandingan Mahasiswa Baru, Mahasiswa Aktif, dan Lulusan (TS-2 s.d. TS)</p>
                    </div>
                    <div class="h-64">
                        <canvas id="chartMahasiswa"></canvas>
                    </div>
                </div>

                <!-- Diagram 4: Kesesuaian Bidang Kerja Lulusan (2.B.5) -->
                <div class="lg:col-span-3 bg-slate-50 rounded-2xl border border-slate-200 p-6">
                    <div class="mb-4">
                        <h3 class="text-base font-bold text-slate-900">Bidang Kerja Lulusan</h3>
                        <p class="text-xs text-slate-500">Tabel 2.B.5 Tracer Study</p>
                    </div>
                    <div class="h-64">
                        <canvas id="chartKesesuaianKerja"></canvas>
                    </div>
                </div>

                <!-- Diagram 5: Pendanaan Tridarma & Kesiapan LKPS -->
                <div class="lg:col-span-3 bg-slate-50 rounded-2xl border border-slate-200 p-6">
                    <div class="mb-4">
                        <h3 class="text-base font-bold text-slate-900">Pendanaan Tridarma</h3>
                        <p class="text-xs text-slate-500">Penelitian vs PkM (Rp Juta)</p>
                    </div>
                    <div class="h-64">
                        <canvas id="chartPendanaan"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SECTION 3: PROGRAM STUDI (AKADEMIK & FAKULTAS) -->
    <section id="program-studi" class="py-16 max-w-7xl mx-auto px-4 sm:px-6 reveal">
        <div id="akademik" class="flex flex-wrap items-end justify-between gap-4 mb-8">
            <div>
                <span class="text-xs font-bold uppercase tracking-wider text-blue-600">Unit Pengelola Program Studi</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Program Studi & Kurikulum OBE</h2>
            </div>
            <a href="{{ route('login') }}" class="px-4 py-2 rounded-full bg-slate-900 text-white text-xs font-bold hover:bg-blue-600 transition">
                Lihat Detail Kurikulum di Portal
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($prodiList as $prodi)
                <div class="bg-white rounded-2xl border border-slate-200 p-6 hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-3">
                        <span class="px-2.5 py-1 rounded-md bg-blue-50 text-blue-700 text-xs font-bold">
                            {{ $prodi->kode_prodi ?? 'S1-INFOKOM' }}
                        </span>
                        <span class="text-xs font-semibold text-emerald-600">Kurikulum OBE</span>
                    </div>
                    <h3 class="text-lg font-extrabold text-slate-900">{{ $prodi->nama_prodi }}</h3>
                    <p class="text-xs text-slate-500 mt-1">{{ $prodi->fakultas ?? 'Fakultas Sains dan Teknik' }}</p>
                    <p class="text-xs text-slate-600 mt-3 leading-relaxed">
                        Menyelenggarakan pembelajaran berbasis Capaian Pembelajaran Lulusan (CPL), CPMK, dan proyek kolaboratif industri (CBL/PBL).
                    </p>
                </div>
            @empty
                @foreach([
                    ['kode' => 'S1-TI', 'nama' => 'Teknik Informatika', 'desc' => 'Fokus pada Rekayasa Perangkat Lunak, Kecerdasan Buatan, Jaringan Komputer, dan Keamanan Siber.'],
                    ['kode' => 'S1-SI', 'nama' => 'Sistem Informasi', 'desc' => 'Fokus pada Tata Kelola TI, Analisis Data Bisnis, Enterprise Architecture, dan Transformasi Digital.'],
                    ['kode' => 'S1-TK', 'nama' => 'Teknologi Informasi & Sains Data', 'desc' => 'Fokus pada Komputasi Awan, Internet of Things (IoT), dan Sains Data Terapan.'],
                ] as $item)
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 hover:shadow-md transition">
                        <div class="flex items-center justify-between mb-3">
                            <span class="px-2.5 py-1 rounded-md bg-blue-50 text-blue-700 text-xs font-bold">{{ $item['kode'] }}</span>
                            <span class="text-xs font-semibold text-emerald-600">Kurikulum OBE</span>
                        </div>
                        <h3 class="text-lg font-extrabold text-slate-900">{{ $item['nama'] }}</h3>
                        <p class="text-xs text-slate-600 mt-2 leading-relaxed">{{ $item['desc'] }}</p>
                    </div>
                @endforeach
            @endforelse
        </div>
    </section>

    <!-- SECTION 4: PUBLIKASI & HKI TERBARU (PENELITIAN & PUBLIKASI) -->
    <section id="publikasi" class="py-16 bg-slate-900 text-white reveal">
        <div id="penelitian" class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="flex flex-wrap items-end justify-between gap-4 mb-8">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-400">Repositori Luaran Terverifikasi</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold mt-1">Publikasi Penelitian & Perolehan HKI Terbaru</h2>
                </div>
                <span class="text-xs text-slate-400">Sumber: Tabel 3.C.2, 3.C.3 & 4.C.3 (Status Approved)</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @forelse($publikasiTerbaru as $pub)
                    <div class="bg-slate-800/90 border border-slate-700 rounded-2xl p-5 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 text-xs mb-3">
                                <span class="px-2.5 py-0.5 rounded bg-blue-500/20 text-blue-300 font-bold">
                                    Tabel {{ $pub->kode_tabel }}
                                </span>
                                <span class="text-amber-400 font-semibold">{{ $pub->tahun_periode }}</span>
                            </div>
                            <h3 class="text-sm font-bold text-white leading-snug">{{ $pub->judul_kegiatan }}</h3>
                            <p class="text-xs text-slate-400 mt-2">
                                DTPR: {{ $pub->user->name ?? 'Dosen Tetap PS' }}
                                @if($pub->jenis_hibah) • Kategori: {{ $pub->jenis_hibah }} @endif
                            </p>
                        </div>
                        @if($pub->link_bukti)
                            <a href="{{ $pub->link_bukti }}" target="_blank" class="mt-4 inline-block text-xs font-bold text-amber-400 hover:underline">
                                Tautan Dokumen / DOI →
                            </a>
                        @endif
                    </div>
                @empty
                    <div class="col-span-full bg-slate-800/70 border border-slate-700 rounded-2xl p-6 text-center text-sm text-slate-300">
                        Publikasi dan HKI dosen dengan status <strong>Approved</strong> akan tampil otomatis di bagian ini setelah diverifikasi Staf.
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- SECTION 5: BERITA, KEMAHASISWAAN & LAYANAN UNGGULAN -->
    <section id="berita" class="py-16 max-w-7xl mx-auto px-4 sm:px-6 reveal">
        <div id="kemahasiswaan" class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Berita & Kemahasiswaan -->
            <div class="lg:col-span-7">
                <span class="text-xs font-bold uppercase tracking-wider text-blue-600">Berita & Kemahasiswaan</span>
                <h2 class="text-2xl font-extrabold text-slate-900 mt-1 mb-6">Kabar Akademik & Kegiatan Mahasiswa</h2>

                <div class="space-y-4">
                    <article class="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col sm:flex-row gap-4">
                        <div class="sm:w-36 h-24 rounded-xl bg-blue-900 text-white flex items-center justify-center font-bold text-xs shrink-0">
                            LKPS 2.1
                        </div>
                        <div>
                            <span class="text-[11px] font-bold text-blue-600 uppercase">Akreditasi & Mutu</span>
                            <h3 class="text-base font-bold text-slate-900 mt-0.5">
                                Pemutakhiran Instrumen LKPS LAM-INFOKOM Berbasis Integrasi Data Tridarma
                            </h3>
                            <p class="text-xs text-slate-600 mt-1">
                                Seluruh capaian EWMP, penelitian hibah, publikasi bereputasi, dan HKI dosen kini terintegrasi langsung untuk mendukung asesmen akreditasi unggul.
                            </p>
                        </div>
                    </article>

                    <article class="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col sm:flex-row gap-4">
                        <div class="sm:w-36 h-24 rounded-xl bg-amber-500 text-slate-950 flex items-center justify-center font-bold text-xs shrink-0">
                            MBKM & Riset
                        </div>
                        <div>
                            <span class="text-[11px] font-bold text-amber-600 uppercase">Kemahasiswaan</span>
                            <h3 class="text-base font-bold text-slate-900 mt-0.5">
                                Pelibatan Mahasiswa dalam Penelitian DTPR & Pengabdian Kepada Masyarakat
                            </h3>
                            <p class="text-xs text-slate-600 mt-1">
                                Mahasiswa aktif berpartisipasi dalam proyek penelitian dan PkM dosen untuk memperkuat kompetensi praktis serta rekognisi pembelajaran.
                            </p>
                        </div>
                    </article>
                </div>
            </div>

            <!-- Layanan Unggulan -->
            <div id="layanan" class="lg:col-span-5">
                <span class="text-xs font-bold uppercase tracking-wider text-amber-600">Layanan Digital</span>
                <h2 class="text-2xl font-extrabold text-slate-900 mt-1 mb-6">Portal & Layanan Fakultas</h2>

                <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
                    <div class="p-4 rounded-xl bg-blue-50/70 border border-blue-100">
                        <h3 class="text-sm font-bold text-slate-900">Portal Akademik & Sistem LKPS</h3>
                        <p class="text-xs text-slate-600 mt-1">
                            Akses terpadu untuk Kaprodi, Dosen Tetap (DTPR), Staf Operator, dan Verifikator berkas akreditasi.
                        </p>
                        <a href="{{ route('login') }}"
                           class="mt-3 inline-flex items-center px-4 py-2 rounded-full bg-amber-400 hover:bg-amber-500 text-slate-950 text-xs font-extrabold transition">
                            Masuk ke Portal Akademik →
                        </a>
                    </div>

                    <div class="p-4 rounded-xl bg-slate-50 border border-slate-200">
                        <h3 class="text-sm font-bold text-slate-900">Layanan Administrasi & Laboratorium</h3>
                        <p class="text-xs text-slate-600 mt-1">
                            Pengajuan surat keterangan akademik, peminjaman laboratorium komputasi, dan layanan tracer study alumni.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER / KONTAK -->
    <footer id="kontak" class="bg-slate-950 text-slate-300 pt-14 pb-8 border-t border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 pb-10 border-b border-slate-800">
            <div>
                <div class="text-base font-extrabold text-white uppercase">Fakultas Sains dan Teknik</div>
                <p class="text-xs text-slate-400 mt-3 leading-relaxed">
                    Pusat Inovasi, Pendidikan Sains, dan Teknologi Terdepan. Sistem Informasi Kinerja Program Studi lingkup LAM-INFOKOM.
                </p>
            </div>

            <div>
                <div class="text-xs font-bold text-white uppercase tracking-wider mb-3">Navigasi Utama</div>
                <ul class="space-y-2 text-xs text-slate-400">
                    <li><a href="#beranda" class="hover:text-white">Beranda</a></li>
                    <li><a href="#akademik" class="hover:text-white">Akademik & Kurikulum</a></li>
                    <li><a href="#penelitian" class="hover:text-white">Penelitian & Hibah</a></li>
                    <li><a href="#publikasi" class="hover:text-white">Publikasi & HKI</a></li>
                </ul>
            </div>

            <div>
                <div class="text-xs font-bold text-white uppercase tracking-wider mb-3">Layanan & Informasi</div>
                <ul class="space-y-2 text-xs text-slate-400">
                    <li><a href="#kemahasiswaan" class="hover:text-white">Kemahasiswaan & Alumni</a></li>
                    <li><a href="#berita" class="hover:text-white">Berita & Agenda</a></li>
                    <li><a href="#profil" class="hover:text-white">Profil & Penjaminan Mutu</a></li>
                    <li><a href="{{ route('login') }}" class="text-amber-400 font-semibold hover:underline">Portal Akademik (Login)</a></li>
                </ul>
            </div>

            <div>
                <div class="text-xs font-bold text-white uppercase tracking-wider mb-3">Kontak Sekretariat</div>
                <ul class="space-y-2 text-xs text-slate-400">
                    <li>Gedung Fakultas Sains dan Teknik</li>
                    <li>Email: fst@kampus.ac.id</li>
                    <li>Jam Layanan: Senin – Jumat, 08.00 – 16.00</li>
                </ul>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
            <div>© {{ date('Y') }} Fakultas Sains dan Teknik — Sistem Informasi Akreditasi LAM-INFOKOM.</div>
            <a href="{{ route('login') }}" class="text-slate-300 hover:text-amber-400 font-semibold">Login Admin / Dosen / Kaprodi →</a>
        </div>
    </footer>

    <!-- SCRIPT ANIMASI SCROLL & CHART.JS -->
    <script>
        const chartPayload = @json($chartData);
        let chartsInitialized = false;

        function initCharts() {
            if (chartsInitialized) return;
            chartsInitialized = true;

            // 1. Stacked Bar Publikasi Penelitian
            const pubColors = {
                IB: '#1d4ed8',
                I: '#3b82f6',
                S1: '#059669',
                S2: '#10b981',
                S3: '#f59e0b',
                S4: '#fbbf24',
                T: '#94a3b8'
            };

            const pubDatasets = Object.keys(chartPayload.publikasiMatrix).map(key => ({
                label: key,
                data: chartPayload.publikasiMatrix[key],
                backgroundColor: pubColors[key] || '#64748b',
                borderRadius: 4
            }));

            new Chart(document.getElementById('chartPublikasi'), {
                type: 'bar',
                data: {
                    labels: chartPayload.periods,
                    datasets: pubDatasets
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        x: { stacked: true },
                        y: { stacked: true, beginAtZero: true, ticks: { precision: 0 } }
                    }
                }
            });

            // 2. Bar Perolehan HKI & Diseminasi PkM
            new Chart(document.getElementById('chartHkiDiseminasi'), {
                type: 'bar',
                data: {
                    labels: chartPayload.periods,
                    datasets: [
                        {
                            label: 'Perolehan HKI (3.C.3 & 4.C.3)',
                            data: chartPayload.hkiPerPeriode,
                            backgroundColor: '#f59e0b',
                            borderRadius: 6
                        },
                        {
                            label: 'Diseminasi PkM (4.C.2)',
                            data: chartPayload.diseminasiPerPeriode,
                            backgroundColor: '#2563eb',
                            borderRadius: 6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, ticks: { precision: 0 } }
                    }
                }
            });

            // 3. Tren Kondisi Mahasiswa (2.A.3)
            new Chart(document.getElementById('chartMahasiswa'), {
                type: 'line',
                data: {
                    labels: chartPayload.periods,
                    datasets: [
                        {
                            label: 'Mahasiswa Aktif',
                            data: chartPayload.mhsAktif,
                            borderColor: '#1d4ed8',
                            backgroundColor: 'rgba(29, 78, 216, 0.12)',
                            fill: true,
                            tension: 0.35
                        },
                        {
                            label: 'Mahasiswa Baru',
                            data: chartPayload.mhsBaru,
                            borderColor: '#f59e0b',
                            tension: 0.35
                        },
                        {
                            label: 'Lulusan',
                            data: chartPayload.mhsLulus,
                            borderColor: '#10b981',
                            tension: 0.35
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { y: { beginAtZero: true } }
                }
            });

            // 4. Doughnut Kesesuaian Bidang Kerja (2.B.5)
            new Chart(document.getElementById('chartKesesuaianKerja'), {
                type: 'doughnut',
                data: {
                    labels: ['Bidang Infokom', 'Non-Infokom', 'Wirausaha'],
                    datasets: [{
                        data: chartPayload.kesesuaianKerja,
                        backgroundColor: ['#2563eb', '#94a3b8', '#f59e0b'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 11 } } } }
                }
            });

            // 5. Doughnut Pendanaan Penelitian vs PkM
            new Chart(document.getElementById('chartPendanaan'), {
                type: 'doughnut',
                data: {
                    labels: ['Penelitian (3.A.2)', 'PkM (4.A.2)'],
                    datasets: [{
                        data: chartPayload.pendanaanTridarma,
                        backgroundColor: ['#0f172a', '#10b981'],
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 11 } } } }
                }
            });
        }

        // Trigger animasi reveal dan render Chart.js saat section di-scroll
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    if (entry.target.id === 'visualisasi-data') {
                        initCharts();
                    }
                }
            });
        }, { threshold: 0.12 });

        document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
    </script>
</body>
</html>