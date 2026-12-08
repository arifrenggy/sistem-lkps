<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Fakultas Sains dan Teknologi - Universitas Kristen Wira Wacana Sumba</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

        <!-- Tailwind CSS -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
        @endif
    </head>
    <body class="bg-slate-50 text-slate-800 font-sans antialiased min-h-screen flex flex-col selection:bg-indigo-600 selection:text-white">
        
        {{-- Header / Navbar Instansi --}}
        <header class="bg-[#0f172a] text-white shadow-md sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-6 py-4 flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="h-12 w-12 rounded-xl bg-indigo-600 flex items-center justify-center font-bold text-lg text-white shadow-inner shrink-0">
                        FST
                    </div>
                    <div>
                        <h1 class="font-bold text-base md:text-lg leading-tight">Fakultas Sains dan Teknologi</h1>
                        <p class="text-xs text-indigo-300 font-medium">Universitas Kristen Wira Wacana Sumba</p>
                    </div>
                </div>
                
                {{-- Tombol Login untuk Portal Akademik (Dosen, Kaprodi, Staf) --}}
                <div>
                    @if (Route::has('login'))
                        @auth
                            <a href="{{ url('/dashboard') }}" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-xs font-semibold text-white hover:bg-indigo-700 transition shadow-sm">
                                Dashboard Internal ➔
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-xs font-semibold text-white hover:bg-indigo-700 transition shadow-sm">
                                Login Portal Akademik ➔
                            </a>
                        @endauth
                    @endif
                </div>
            </div>
            
            {{-- Navigasi Menu Publik --}}
            <nav class="bg-[#1e293b] border-t border-slate-700/80 px-6">
                <div class="max-w-7xl mx-auto flex items-center gap-8 py-3 text-xs font-semibold">
                    <a href="{{ url('/') }}" class="text-indigo-400 hover:text-white transition">Beranda</a>
                    <a href="#visimisi" class="text-slate-300 hover:text-white transition">Visi &amp; Misi</a>
                    <a href="#struktur" class="text-slate-300 hover:text-white transition">Struktur Organisasi</a>
                    <a href="#kontak" class="text-slate-300 hover:text-white transition">Kontak</a>
                </div>
            </nav>
        </header>

        {{-- Hero Section dengan Background Foto Lokal Unkriswina Sumba --}}
        <section class="relative bg-slate-900 text-white py-32 px-6 bg-cover bg-center" style="background-image: linear-gradient(rgba(15, 23, 42, 0.8), rgba(15, 23, 42, 0.85)), url('{{ asset('images/kampus-unkriswina.jpg') }}');">
            <div class="max-w-4xl mx-auto text-center space-y-4">
                <span class="inline-block rounded-full bg-indigo-500/20 text-indigo-300 border border-indigo-400/30 px-4 py-1 text-xs font-semibold backdrop-blur-sm">
                    Website Resmi Fakultas
                </span>
                <h2 class="text-3xl md:text-5xl font-extrabold tracking-tight">Fakultas Sains dan Teknologi</h2>
                <p class="text-sm md:text-base text-slate-300 max-w-2xl mx-auto leading-relaxed">
                    Pusat pengembangan ilmu pengetahuan, riset, teknologi, dan kewirausahaan berbasis potensi lokal berkarakter di Pulau Sumba.
                </p>
            </div>
        </section>

        {{-- Konten Utama: Profil, Visi-Misi, & Struktur Organisasi --}}
        <main class="flex-1 max-w-7xl w-full mx-auto px-6 py-12 space-y-10">
            
            {{-- Bagian Visi & Misi --}}
            <section id="visimisi" class="bg-white rounded-2xl p-6 md:p-8 border border-slate-200/90 shadow-2xs space-y-6 scroll-mt-24">
                <div class="border-b border-slate-100 pb-4">
                    <span class="text-xs font-bold text-indigo-600 uppercase tracking-wider">Profil FST</span>
                    <h3 class="text-xl font-bold text-slate-900 mt-1">Visi &amp; Misi Fakultas Sains dan Teknologi</h3>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 text-xs md:text-sm text-slate-700 leading-relaxed">
                    <div class="space-y-3 bg-slate-50 p-6 rounded-2xl border border-slate-200/60">
                        <h4 class="font-bold text-indigo-900 text-base flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-indigo-600"></span> Visi
                        </h4>
                        <p class="text-slate-600">
                            Menjadi fakultas yang unggul dalam penyelenggaraan tridharma perguruan tinggi di bidang sains, teknologi, dan kewirausahaan yang berbasis potensi lokal serta berkarakter.
                        </p>
                    </div>
                    
                    <div class="space-y-3 bg-slate-50 p-6 rounded-2xl border border-slate-200/60">
                        <h4 class="font-bold text-indigo-900 text-base flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-indigo-600"></span> Misi
                        </h4>
                        <ul class="list-disc pl-5 space-y-2 text-slate-600">
                            <li>Menyelenggarakan pendidikan dan pengajaran yang bermutu di bidang sains dan teknologi.</li>
                            <li>Melaksanakan penelitian dan pengabdian kepada masyarakat yang solutif bagi pengembangan wilayah Sumba dan nasional.</li>
                            <li>Membangun tata kelola fakultas yang transparan, akuntabel, serta menjalin kerja sama strategis.</li>
                        </ul>
                    </div>
                </div>
            </section>

            {{-- Bagian Struktur Organisasi --}}
            <section id="struktur" class="bg-white rounded-2xl p-6 md:p-8 border border-slate-200/90 shadow-2xs space-y-6 scroll-mt-24">
                <div class="border-b border-slate-100 pb-4">
                    <span class="text-xs font-bold text-indigo-600 uppercase tracking-wider">Kelembagaan</span>
                    <h3 class="text-xl font-bold text-slate-900 mt-1">Struktur Organisasi</h3>
                </div>
                
                <div class="flex flex-col items-center justify-center p-8 bg-slate-50 rounded-2xl border border-slate-200/60 text-center space-y-4">
                    <div class="h-56 w-full max-w-2xl rounded-xl bg-slate-200/80 flex items-center justify-center text-slate-500 text-xs font-semibold border border-slate-300 shadow-inner">
                        [ Bagan Struktur Organisasi FST Unkriswina Sumba ]
                    </div>
                    <p class="text-xs text-slate-500 italic max-w-md">
                        Bagan hierarki kepemimpinan mulai dari Dekan, Wakil Dekan, Ketua Program Studi, hingga Tenaga Kependidikan FST.
                    </p>
                </div>
            </section>

        </main>

        {{-- Footer Sesuai Permintaan --}}
        <footer id="kontak" class="bg-[#0f172a] text-slate-300 border-t border-slate-800 py-12 px-6">
            <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-start justify-between gap-8 text-xs">
                
                <div class="space-y-2 max-w-sm">
                    <p class="font-bold text-white text-sm">Fakultas Sains dan Teknologi</p>
                    <p class="text-indigo-300 font-medium">Universitas Kristen Wira Wacana Sumba</p>
                    <p class="text-slate-400 leading-relaxed pt-1">
                        Jl. R. Suprapto No.35, Payeti, Kec. Kambera, Kabupaten Sumba Timur, Nusa Tenggara Timur (NTT).
                    </p>
                </div>

                {{-- Akun Sosial Media di Footer --}}
                <div class="space-y-3">
                    <p class="font-bold text-white uppercase tracking-wider text-[11px]">Media Sosial &amp; Kontak</p>
                    <div class="flex flex-col gap-2 text-indigo-300">
                        <span class="flex items-center gap-1.5">📸 Instagram: @fst.unkriswina</span>
                        <span class="flex items-center gap-1.5">📘 Facebook: Fakultas Sains dan Teknologi Unkriswina</span>
                        <span class="flex items-center gap-1.5">✉️ Email: fst@unkriswina.ac.id</span>
                    </div>
                </div>

            </div>
            <div class="max-w-7xl mx-auto mt-10 pt-6 border-t border-slate-800/80 text-center text-[11px] text-slate-500">
                &copy; {{ date('Y') }} Fakultas Sains dan Teknologi Universitas Kristen Wira Wacana Sumba. All rights reserved.
            </div>
        </footer>

    </body>
</html>