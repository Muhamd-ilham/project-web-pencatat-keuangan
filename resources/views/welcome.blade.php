<!DOCTYPE html>
<html lang="id" class="dark scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Duitku — Sistem Pencatat Keuangan Pribadi</title>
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
    </style>
</head>
<body class="font-sans bg-[#0d1114] text-white min-h-screen antialiased">

    <!-- Navbar -->
    <nav class="sticky top-0 z-40 border-b border-white/5 bg-[#0d1114]/85 backdrop-blur-md">
        <div class="max-w-5xl mx-auto px-5 h-16 flex items-center justify-between gap-4">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 font-bold text-lg tracking-tight shrink-0">
                <span class="w-8 h-8 rounded-xl bg-gradient-to-br from-[#29b6f6] to-[#0288d1] flex items-center justify-center text-sm font-extrabold shadow-md shadow-sky-500/20">D</span>
                <span>duitku</span>
            </a>

            <div class="hidden md:flex items-center gap-6 text-xs font-medium text-zinc-400">
                <a href="#fitur" class="hover:text-white transition">Fitur</a>
                <a href="#alur" class="hover:text-white transition">Alur Kerja</a>
                <a href="#mekanisme" class="hover:text-white transition">Cara Kerja Saldo</a>
                <a href="#faq" class="hover:text-white transition">FAQ</a>
            </div>

            <div class="flex items-center gap-2 text-xs sm:text-sm shrink-0">
                <a href="{{ route('login') }}" class="px-3.5 sm:px-4 py-2 rounded-xl text-zinc-300 hover:text-white transition">
                    Masuk
                </a>
                <a href="{{ route('register') }}" class="px-4 py-2 rounded-xl bg-gradient-to-r from-[#00AED6] to-[#0284c7] font-semibold text-white hover:opacity-95 transition">
                    Daftar
                </a>
            </div>
        </div>
    </nav>

    <!-- Hero Section dengan Background Pemandangan Anime -->
    <section class="relative overflow-hidden pt-20 pb-20 px-5 border-b border-white/5">
        <img src="{{ asset('images/hero-anime.jpg') }}"
             alt=""
             aria-hidden="true"
             class="absolute inset-0 w-full h-full object-cover object-center scale-105 pointer-events-none select-none">
        <div class="absolute inset-0 bg-gradient-to-b from-[#06243b]/75 via-[#072236]/75 to-[#0d1114] pointer-events-none"></div>

        <div class="relative z-10 max-w-5xl mx-auto">
            <div class="text-center max-w-3xl mx-auto">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 backdrop-blur-sm border border-white/15 text-[11px] sm:text-xs text-sky-200 font-medium mb-6">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    <span>Multi-dompet · Pemisahan Arus Kas · Mobile-first</span>
                </div>

                <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight leading-[1.12] text-white drop-shadow-sm">
                    Sistem Pencatatan Keuangan <span class="text-[#00AED6]">Terstruktur</span> untuk Arus Kas Harian
                </h1>

                <p class="text-sm sm:text-base text-zinc-200/90 max-w-2xl mx-auto mt-5 leading-relaxed">
                    Duitku memisahkan pencatatan saldo berdasarkan rekening fisik maupun digital, membedakan mutasi internal (transfer) dari pemasukan baru, serta menyajikan laporan bulanan dan grafik perbandingan 6 bulan terakhir dalam satu antarmuka gelap yang ringan.
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-center gap-3 mt-8">
                    <a href="{{ route('register') }}"
                       class="w-full sm:w-auto px-7 py-3.5 rounded-2xl bg-gradient-to-r from-[#00AED6] to-[#0284c7] font-semibold text-sm text-white shadow-lg shadow-sky-500/25 hover:opacity-95 active:scale-[0.98] transition">
                        Buat Akun Gratis
                    </a>
                    <a href="{{ route('login') }}"
                       class="w-full sm:w-auto px-7 py-3.5 rounded-2xl bg-[#181c20]/90 backdrop-blur-sm border border-white/15 font-semibold text-sm text-zinc-100 hover:bg-[#22272c] transition">
                        Masuk ke Dasbor
                    </a>
                </div>
            </div>

            <!-- Strip Ringkasan Kapabilitas -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-14 max-w-4xl mx-auto">
                <div class="rounded-2xl bg-[#14181c]/80 backdrop-blur-sm border border-white/10 p-4 text-center">
                    <p class="text-lg font-bold text-white font-mono">4 Tipe</p>
                    <p class="text-[11px] text-zinc-400 mt-0.5">Tunai, Bank, E-Wallet, Investasi</p>
                </div>
                <div class="rounded-2xl bg-[#14181c]/80 backdrop-blur-sm border border-white/10 p-4 text-center">
                    <p class="text-lg font-bold text-white font-mono">3 Mutasi</p>
                    <p class="text-[11px] text-zinc-400 mt-0.5">Masuk, Keluar, Transfer Internal</p>
                </div>
                <div class="rounded-2xl bg-[#14181c]/80 backdrop-blur-sm border border-white/10 p-4 text-center">
                    <p class="text-lg font-bold text-white font-mono">6 Bulan</p>
                    <p class="text-[11px] text-zinc-400 mt-0.5">Grafik Perbandingan Arus Kas</p>
                </div>
                <div class="rounded-2xl bg-[#14181c]/80 backdrop-blur-sm border border-white/10 p-4 text-center">
                    <p class="text-lg font-bold text-white font-mono">Real-time</p>
                    <p class="text-[11px] text-zinc-400 mt-0.5">Kalkulasi & Rollback Saldo Otomatis</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Fitur Utama (6 Modul) -->
    <section id="fitur" class="max-w-5xl mx-auto px-5 py-16">
        <div class="max-w-2xl mb-10">
            <p class="text-xs font-semibold uppercase tracking-widest text-[#00AED6] mb-2">Modul Aplikasi</p>
            <h2 class="text-2xl sm:text-3xl font-bold tracking-tight">Dirancang agar Setiap Rupiah Terlacak Jelas</h2>
            <p class="text-sm text-zinc-400 mt-2 leading-relaxed">
                Setiap fitur saling terhubung langsung ke saldo dompet dan laporan bulanan, sehingga kamu tidak perlu lagi menghitung ulang secara manual di catatan atau spreadsheet terpisah.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <!-- Fitur 1 -->
            <div class="rounded-3xl bg-[#181c20] border border-white/5 p-6">
                <div class="w-11 h-11 rounded-2xl bg-sky-500/15 text-sky-400 flex items-center justify-center mb-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a2.25 2.25 0 00-2.25-2.25H15a3 3 0 11-6 0H5.25A2.25 2.25 0 003 12m18 0v6a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 9m18 0V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v3"/>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-white">Manajemen Multi-Dompet</h3>
                <p class="text-xs text-zinc-400 mt-2 leading-relaxed">
                    Kelompokkan sumber uang menjadi Tunai, Bank, E-Wallet, dan Investasi lengkap dengan nomor rekening opsional serta sakelar status aktif agar saldo yang tidak dipakai tidak ikut terhitung di total bersih.
                </p>
            </div>

            <!-- Fitur 2 -->
            <div class="rounded-3xl bg-[#181c20] border border-white/5 p-6">
                <div class="w-11 h-11 rounded-2xl bg-emerald-500/15 text-emerald-400 flex items-center justify-center mb-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5"/>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-white">Transfer Antar Dompet Akurat</h3>
                <p class="text-xs text-zinc-400 mt-2 leading-relaxed">
                    Pindahkan saldo dari rekening bank ke E-Wallet atau tabungan dalam satu transaksi. Sistem memotong dompet asal dan menambah dompet tujuan tanpa menggelembungkan laporan pemasukan maupun pengeluaran.
                </p>
            </div>

            <!-- Fitur 3 -->
            <div class="rounded-3xl bg-[#181c20] border border-white/5 p-6">
                <div class="w-11 h-11 rounded-2xl bg-indigo-500/15 text-indigo-400 flex items-center justify-center mb-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-white">Kategori Dinamis & Pintasan Cepat</h3>
                <p class="text-xs text-zinc-400 mt-2 leading-relaxed">
                    Tambah atau hapus kategori langsung dari modal di dalam form transaksi tanpa berpindah halaman. Tersedia pintasan harian seperti Gojek, Makan, dan Tabungan yang otomatis memilih tipe serta kategorinya.
                </p>
            </div>

            <!-- Fitur 4 -->
            <div class="rounded-3xl bg-[#181c20] border border-white/5 p-6">
                <div class="w-11 h-11 rounded-2xl bg-amber-500/15 text-amber-400 flex items-center justify-center mb-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-white">Laporan & Filter Multi-Dimensi</h3>
                <p class="text-xs text-zinc-400 mt-2 leading-relaxed">
                    Periksa rincian transaksi per bulan, saring berdasarkan tipe mutasi (masuk/keluar/transfer), dan fokus pada dompet tertentu. Total pemasukan, pengeluaran, serta selisih bersih dihitung otomatis mengikuti filter.
                </p>
            </div>

            <!-- Fitur 5 -->
            <div class="rounded-3xl bg-[#181c20] border border-white/5 p-6">
                <div class="w-11 h-11 rounded-2xl bg-teal-500/15 text-teal-400 flex items-center justify-center mb-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <rect x="4.5" y="2.5" width="15" height="19" rx="2.5"/>
                        <rect x="7.5" y="5.5" width="9" height="4" rx="1"/>
                        <path stroke-linecap="round" stroke-width="2" d="M8.5 13h.01M12 13h.01M15.5 13h.01M8.5 16.5h.01M12 16.5h.01M15.5 16.5h.01"/>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-white">Kalkulator & Utilitas Langsung</h3>
                <p class="text-xs text-zinc-400 mt-2 leading-relaxed">
                    Hitung total belanja, pajak, atau pembagian patungan langsung lewat modal kalkulator di Beranda, lengkap dengan tombol salin hasil agar nominal bisa segera ditempel ke form pencatatan.
                </p>
            </div>

            <!-- Fitur 6 -->
            <div class="rounded-3xl bg-[#181c20] border border-white/5 p-6">
                <div class="w-11 h-11 rounded-2xl bg-rose-500/15 text-rose-400 flex items-center justify-center mb-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-white">Privasi Saldo Persisten</h3>
                <p class="text-xs text-zinc-400 mt-2 leading-relaxed">
                    Saat membuka aplikasi di tempat umum, sembunyikan total saldo hanya dengan satu ketukan ikon mata. Preferensi ini tersimpan di perangkat sehingga saldo tetap tersembunyi meski halaman dimuat ulang.
                </p>
            </div>
        </div>
    </section>

    <!-- Penjelasan Mendalam: Mekanisme Pencatatan Saldo -->
    <section id="mekanisme" class="max-w-5xl mx-auto px-5 py-12">
        <div class="rounded-3xl bg-[#14181c] border border-white/5 p-6 sm:p-10">
            <div class="max-w-2xl mb-8">
                <p class="text-xs font-semibold uppercase tracking-widest text-[#00AED6] mb-2">Logika Akuntansi Sederhana</p>
                <h2 class="text-2xl font-bold tracking-tight">Bagaimana Duitku Menjaga Saldo Tetap Konsisten</h2>
                <p class="text-sm text-zinc-400 mt-2 leading-relaxed">
                    Kesalahan paling umum dalam pencatatan pribadi adalah menghitung top up E-Wallet sebagai pengeluaran baru, atau menghapus riwayat tanpa mengembalikan saldo dompet. Duitku menangani tiga skenario tersebut secara otomatis.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="rounded-2xl bg-[#181c20] border border-white/5 p-5 space-y-2.5">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-emerald-500/15 text-emerald-400 text-[11px] font-semibold">
                        Pemasukan (Income)
                    </span>
                    <h3 class="text-sm font-bold text-white">Menambah Saldo Bersih</h3>
                    <p class="text-xs text-zinc-400 leading-relaxed">
                        Digunakan untuk uang yang benar-benar baru masuk seperti gaji, bonus, hasil proyek, atau kiriman. Saldo dompet tujuan bertambah dan tercatat pada grafik pemasukan bulan berjalan.
                    </p>
                </div>

                <div class="rounded-2xl bg-[#181c20] border border-white/5 p-5 space-y-2.5">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-rose-500/15 text-rose-400 text-[11px] font-semibold">
                        Pengeluaran (Expense)
                    </span>
                    <h3 class="text-sm font-bold text-white">Mengurangi Saldo Bersih</h3>
                    <p class="text-xs text-zinc-400 leading-relaxed">
                        Digunakan untuk konsumsi atau kewajiban yang keluar dari kepemilikanmu seperti makan, transportasi, dan tagihan. Jika transaksi ini dihapus, nominalnya otomatis dikembalikan ke dompet asal.
                    </p>
                </div>

                <div class="rounded-2xl bg-[#181c20] border border-white/5 p-5 space-y-2.5">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-sky-500/15 text-sky-400 text-[11px] font-semibold">
                        Transfer (Mutasi Internal)
                    </span>
                    <h3 class="text-sm font-bold text-white">Netral pada Arus Kas</h3>
                    <p class="text-xs text-zinc-400 leading-relaxed">
                        Digunakan saat memindahkan uang antar dompet milikmu sendiri. Dompet asal berkurang, dompet tujuan bertambah, namun total saldo keseluruhan dan grafik pemasukan/pengeluaran tidak berubah.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Alur Kerja 4 Langkah -->
    <section id="alur" class="max-w-5xl mx-auto px-5 py-14">
        <div class="text-center max-w-2xl mx-auto mb-10">
            <p class="text-xs font-semibold uppercase tracking-widest text-[#00AED6] mb-2">Alur Penggunaan</p>
            <h2 class="text-2xl sm:text-3xl font-bold tracking-tight">Empat Langkah Memulai dari Nol</h2>
            <p class="text-sm text-zinc-400 mt-2">Struktur data rapi sejak hari pertama agar laporan bulanan langsung terbaca.</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-3xl bg-[#181c20] border border-white/5 p-5">
                <span class="w-8 h-8 rounded-xl bg-[#00AED6]/15 text-[#00AED6] border border-[#00AED6]/20 flex items-center justify-center text-xs font-bold font-mono mb-4">01</span>
                <h3 class="text-sm font-bold text-white">Registrasi Akun</h3>
                <p class="text-xs text-zinc-400 mt-2 leading-relaxed">
                    Daftar menggunakan email dan password. Setiap akun memiliki ruang data dompet, kategori, dan transaksi yang terisolasi penuh.
                </p>
            </div>

            <div class="rounded-3xl bg-[#181c20] border border-white/5 p-5">
                <span class="w-8 h-8 rounded-xl bg-emerald-500/15 text-emerald-400 border border-emerald-500/20 flex items-center justify-center text-xs font-bold font-mono mb-4">02</span>
                <h3 class="text-sm font-bold text-white">Tambahkan Dompet</h3>
                <p class="text-xs text-zinc-400 mt-2 leading-relaxed">
                    Masukkan saldo awal masing-masing rekening, E-Wallet, atau uang tunai di menu Dompet agar total saldo sesuai kondisi nyata.
                </p>
            </div>

            <div class="rounded-3xl bg-[#181c20] border border-white/5 p-5">
                <span class="w-8 h-8 rounded-xl bg-indigo-500/15 text-indigo-400 border border-indigo-500/20 flex items-center justify-center text-xs font-bold font-mono mb-4">03</span>
                <h3 class="text-sm font-bold text-white">Catat Setiap Mutasi</h3>
                <p class="text-xs text-zinc-400 mt-2 leading-relaxed">
                    Gunakan tombol tambah di navigasi bawah atau pintasan Beranda untuk merekam pemasukan, pengeluaran, dan transfer dalam hitungan detik.
                </p>
            </div>

            <div class="rounded-3xl bg-[#181c20] border border-white/5 p-5">
                <span class="w-8 h-8 rounded-xl bg-amber-500/15 text-amber-400 border border-amber-500/20 flex items-center justify-center text-xs font-bold font-mono mb-4">04</span>
                <h3 class="text-sm font-bold text-white">Evaluasi Bulanan</h3>
                <p class="text-xs text-zinc-400 mt-2 leading-relaxed">
                    Buka menu Laporan dan grafik 6 bulan untuk membandingkan selisih bersih, mendeteksi kebocoran pengeluaran, dan merencanakan bulan depan.
                </p>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section id="faq" class="max-w-3xl mx-auto px-5 py-12">
        <div class="text-center mb-8">
            <p class="text-xs font-semibold uppercase tracking-widest text-[#00AED6] mb-2">Pertanyaan Umum</p>
            <h2 class="text-2xl font-bold tracking-tight">Hal yang Sering Ditanyakan</h2>
        </div>

        <div class="space-y-3">
            <details class="group rounded-2xl bg-[#181c20] border border-white/5 p-5">
                <summary class="flex items-center justify-between gap-4 cursor-pointer list-none text-sm font-semibold text-white">
                    <span>Apakah menghapus transaksi akan mengembalikan saldo dompet?</span>
                    <svg class="w-4 h-4 text-zinc-400 shrink-0 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                    </svg>
                </summary>
                <p class="text-xs text-zinc-400 leading-relaxed mt-3">
                    Ya. Saat sebuah transaksi dihapus dari halaman Laporan, sistem otomatis melakukan penyesuaian balik: pemasukan akan mengurangi saldo dompet, pengeluaran akan dikembalikan ke dompet, dan transfer akan membatalkan perpindahan di kedua dompet terkait.
                </p>
            </details>

            <details class="group rounded-2xl bg-[#181c20] border border-white/5 p-5">
                <summary class="flex items-center justify-between gap-4 cursor-pointer list-none text-sm font-semibold text-white">
                    <span>Apa bedanya menonaktifkan dompet dengan menghapusnya?</span>
                    <svg class="w-4 h-4 text-zinc-400 shrink-0 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                    </svg>
                </summary>
                <p class="text-xs text-zinc-400 leading-relaxed mt-3">
                    Menonaktifkan dompet hanya mengecualikan saldonya dari total saldo aktif serta menyembunyikannya dari pilihan transaksi baru tanpa menghapus riwayat lama. Sementara menghapus dompet akan ikut menghapus seluruh transaksi yang terikat pada dompet tersebut.
                </p>
            </details>

            <details class="group rounded-2xl bg-[#181c20] border border-white/5 p-5">
                <summary class="flex items-center justify-between gap-4 cursor-pointer list-none text-sm font-semibold text-white">
                    <span>Apakah Duitku nyaman dibuka dari layar smartphone?</span>
                    <svg class="w-4 h-4 text-zinc-400 shrink-0 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                    </svg>
                </summary>
                <p class="text-xs text-zinc-400 leading-relaxed mt-3">
                    Ya. Seluruh halaman inti setelah login dirancang dengan tata letak mobile-first, navigasi bawah yang mudah dijangkau ibu jari, serta mode gelap kontras tinggi agar nyaman dipakai kapan saja.
                </p>
            </details>
        </div>
    </section>

    <!-- CTA Penutup -->
    <section class="max-w-5xl mx-auto px-5 pt-6 pb-20">
        <div class="relative overflow-hidden rounded-3xl border border-white/10 bg-[#14181c] p-8 sm:p-12 text-center">
            <img src="{{ asset('images/hero-anime.jpg') }}"
                 alt=""
                 aria-hidden="true"
                 class="absolute inset-0 w-full h-full object-cover object-center opacity-25 pointer-events-none select-none">
            <div class="absolute inset-0 bg-gradient-to-t from-[#0d1114] via-[#0d1114]/70 to-[#06243b]/70 pointer-events-none"></div>

            <div class="relative z-10 max-w-xl mx-auto">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-white">
                    Mulai Rapikan Arus Kas Hari Ini
                </h2>
                <p class="text-sm text-zinc-300 mt-3 leading-relaxed">
                    Buat akun dalam hitungan detik, atur dompet pertamamu, dan pantau pergerakan uang dengan data yang selalu akurat.
                </p>
                <div class="flex flex-col sm:flex-row items-center justify-center gap-3 mt-7">
                    <a href="{{ route('register') }}"
                       class="w-full sm:w-auto px-7 py-3.5 rounded-2xl bg-gradient-to-r from-[#00AED6] to-[#0284c7] font-semibold text-sm text-white shadow-lg shadow-sky-500/25 hover:opacity-95 active:scale-[0.98] transition">
                        Daftar Sekarang
                    </a>
                    <a href="{{ route('login') }}"
                       class="w-full sm:w-auto px-7 py-3.5 rounded-2xl bg-[#181c20] border border-white/10 font-semibold text-sm text-zinc-200 hover:bg-[#22272c] transition">
                        Sudah Punya Akun
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-white/5 py-8 px-5">
        <div class="max-w-5xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-zinc-500">
            <div class="flex items-center gap-2 text-zinc-400 font-semibold">
                <span class="w-5 h-5 rounded-md bg-[#00AED6] flex items-center justify-center text-[10px] font-extrabold text-white">D</span>
                <span>duitku</span>
            </div>
            <p>© {{ date('Y') }} Duitku. Aplikasi Pencatat Keuangan Pribadi.</p>
        </div>
    </footer>

</body>
</html>
