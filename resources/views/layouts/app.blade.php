<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Pendalaman Infokom - LKPS LAM-INFOKOM')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 text-slate-800 antialiased">

    {{-- Notifikasi Toast Otomatis Rata Tengah di Paling Atas --}}
    @if(session('success_popup'))
        <div id="successToastBanner" class="fixed top-4 left-1/2 -translate-x-1/2 z-50 w-full max-w-md px-4 pointer-events-none transition-opacity duration-300 opacity-100">
            <div class="flex items-center gap-3 rounded-2xl bg-emerald-600 px-4 py-3.5 text-white shadow-xl border border-emerald-500">
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white/20 font-bold text-base">
                    ✓
                </div>
                <div class="text-sm leading-snug">
                    <p class="font-bold">Berhasil</p>
                    <p class="text-emerald-50 text-xs sm:text-sm mt-0.5">{{ session('success_popup') }}</p>
                </div>
            </div>
        </div>
    @endif

    @yield('content')

    <script>
        function openModal(id) {
            const el = document.getElementById(id);
            if (el) el.classList.remove('hidden');
        }
        function closeModal(id) {
            const el = document.getElementById(id);
            if (el) el.classList.add('hidden');
        }

        document.addEventListener('DOMContentLoaded', () => {
            const toast = document.getElementById('successToastBanner');
            if (toast) {
                setTimeout(() => {
                    toast.classList.add('opacity-0');
                    setTimeout(() => toast.remove(), 300);
                }, 3500);
            }
        });
    </script>
    @stack('scripts')
</body>
</html>