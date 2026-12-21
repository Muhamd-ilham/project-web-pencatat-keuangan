<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>@yield('title', 'Duitku') — Pencatat Keuangan</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Geist (ala Next.js / Vercel) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700;800&family=Geist+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Geist', 'system-ui', '-apple-system', 'sans-serif'],
                        mono: ['Geist Mono', 'ui-monospace', 'monospace'],
                    },
                },
            },
        }
    </script>

    <style>
        body, input, select, textarea, button {
            font-family: 'Geist', system-ui, -apple-system, sans-serif;
        }

        /* Sembunyikan scrollbar di horizontal scroll ala GoPay */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* Animasi Pindah Halaman (Halus ala App / Next.js) */
        @keyframes pageFadeIn {
            from {
                opacity: 0;
                transform: translateY(8px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .page-enter {
            animation: pageFadeIn 0.25s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        /* Animasi Toast Melayang ala Next.js / Sonner */
        @keyframes toastIn {
            from {
                opacity: 0;
                transform: translateY(16px) scale(0.96);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
        @keyframes toastOut {
            from {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
            to {
                opacity: 0;
                transform: translateY(12px) scale(0.96);
            }
        }
        .toast-enter {
            animation: toastIn 0.28s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .toast-exit {
            animation: toastOut 0.22s ease-in forwards;
        }
    </style>
</head>
<body class="font-sans bg-[#0d1114] text-white min-h-screen antialiased pb-24">

    <main class="max-w-md mx-auto min-h-screen bg-[#0d1114] relative shadow-2xl page-enter">
        @yield('content')
    </main>

    <!-- Bottom Navigation ala GoPay -->
    <nav class="fixed bottom-0 left-0 right-0 z-50 flex justify-center pointer-events-none">
        <div class="w-full max-w-md bg-[#161a1e]/95 backdrop-blur-md border-t border-white/5 px-2 h-16 flex items-center justify-around pointer-events-auto relative">

            <a href="{{ route('dashboard') }}" class="flex flex-col items-center gap-1 w-14 transition-all duration-200 active:scale-90 {{ request()->routeIs('dashboard') ? 'text-[#00AED6] scale-105' : 'text-zinc-400 hover:text-zinc-200' }}">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 3l9 8h-3v9h-5v-6h-2v6H6v-9H3l9-8z"/>
                </svg>
                <span class="text-[10px] font-medium">Beranda</span>
            </a>

            <a href="{{ route('wallets.index') }}" class="flex flex-col items-center gap-1 w-14 transition-all duration-200 active:scale-90 {{ request()->routeIs('wallets.*') ? 'text-[#00AED6] scale-105' : 'text-zinc-400 hover:text-zinc-200' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a2.25 2.25 0 00-2.25-2.25H15a3 3 0 11-6 0H5.25A2.25 2.25 0 003 12m18 0v6a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 9m18 0V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v3"/>
                </svg>
                <span class="text-[10px] font-medium">Dompet</span>
            </a>

            <!-- Tombol Tengah Menonjol (ala QRIS GoPay) -->
            <div class="w-16 flex justify-center">
                <a href="{{ request()->routeIs('transactions.create') ? route('dashboard') : route('transactions.create') }}"
                   title="{{ request()->routeIs('transactions.create') ? 'Kembali ke Beranda' : 'Catat Transaksi' }}"
                   class="-mt-6 w-14 h-14 rounded-2xl bg-gradient-to-b from-[#29b6f6] to-[#0288d1] border-4 border-[#0d1114] shadow-lg flex items-center justify-center text-white active:scale-90 transition-all duration-200 {{ request()->routeIs('transactions.create') ? 'ring-2 ring-[#00AED6] shadow-sky-400/50 scale-105' : 'shadow-sky-500/30 hover:scale-105' }}">
                    <svg class="w-7 h-7 transition-transform duration-200 {{ request()->routeIs('transactions.create') ? 'rotate-45' : '' }}" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                </a>
            </div>

            <!-- Hanya aktif di halaman Laporan (transactions.index) -->
            <a href="{{ route('transactions.index') }}" class="flex flex-col items-center gap-1 w-14 transition-all duration-200 active:scale-90 {{ request()->routeIs('transactions.index') ? 'text-[#00AED6] scale-105' : 'text-zinc-400 hover:text-zinc-200' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span class="text-[10px] font-medium">Laporan</span>
            </a>

            <a href="{{ route('profile.index') }}" class="flex flex-col items-center gap-1 w-14 transition-all duration-200 active:scale-90 {{ request()->routeIs('profile.*') ? 'text-[#00AED6] scale-105' : 'text-zinc-400 hover:text-zinc-200' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                </svg>
                <span class="text-[10px] font-medium">Profil</span>
            </a>

        </div>
    </nav>

    <!-- Toast Container Melayang Kiri Bawah (Style Next.js / Sonner) -->
    <div id="toast-container" class="fixed bottom-20 left-4 z-[9999] flex flex-col gap-2 w-[calc(100vw-2rem)] max-w-xs pointer-events-none"></div>

    <script>
        function showToast(message, type = 'success', duration = 4000) {
            const container = document.getElementById('toast-container');
            if (!container) return;

            const isSuccess = type === 'success';
            const toast = document.createElement('div');
            toast.className = `toast-enter pointer-events-auto flex items-center gap-3 rounded-xl px-4 py-3 text-xs font-medium shadow-2xl border backdrop-blur-md ${
                isSuccess
                    ? 'bg-[#18181b]/95 border-zinc-800 text-zinc-100'
                    : 'bg-[#18181b]/95 border-rose-500/30 text-rose-200'
            }`;

            const icon = isSuccess
                ? `<span class="w-5 h-5 rounded-full bg-emerald-500/15 text-emerald-400 flex items-center justify-center shrink-0 text-[11px] font-bold">✓</span>`
                : `<span class="w-5 h-5 rounded-full bg-rose-500/15 text-rose-400 flex items-center justify-center shrink-0 text-[11px] font-bold">!</span>`;

            toast.innerHTML = `
                ${icon}
                <span class="flex-1 leading-snug">${message}</span>
                <button type="button" class="text-zinc-500 hover:text-white text-base leading-none pl-1 transition">×</button>
            `;

            const dismiss = () => {
                if (toast.dataset.closing) return;
                toast.dataset.closing = 'true';
                toast.classList.remove('toast-enter');
                toast.classList.add('toast-exit');
                setTimeout(() => toast.remove(), 220);
            };

            toast.querySelector('button').addEventListener('click', dismiss);
            container.appendChild(toast);

            setTimeout(dismiss, duration);
        }

        // Trigger otomatis dari Laravel session / validation errors
        document.addEventListener('DOMContentLoaded', () => {
            @if(session('success'))
                showToast({!! json_encode(session('success')) !!}, 'success');
            @endif

            @if(session('error'))
                showToast({!! json_encode(session('error')) !!}, 'error');
            @endif

            @if($errors->any())
                @foreach($errors->all() as $error)
                    showToast({!! json_encode($error) !!}, 'error');
                @endforeach
            @endif
        });
    </script>

</body>
</html>
