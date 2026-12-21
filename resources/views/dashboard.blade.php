@extends('layouts.app')
@section('title', 'Beranda')

@section('content')
<!-- HERO HEADER DENGAN BACKGROUND PEMANDANGAN ANIME -->
<div class="relative overflow-hidden bg-gradient-to-b from-[#0284c7] via-[#0369a1] to-[#083e5c] px-4 pt-5 pb-10">
    <!-- Background pemandangan anime (pengganti garis-garis) -->
    <img src="{{ asset('images/hero-anime.jpg') }}"
         alt=""
         aria-hidden="true"
         class="absolute inset-0 w-full h-full object-cover object-center scale-105 pointer-events-none select-none">
    <!-- Overlay gradasi tipis agar teks saldo & tombol tetap jelas terbaca -->
    <div class="absolute inset-0 bg-gradient-to-b from-[#06243b]/65 via-[#072b45]/45 to-[#0b1520]/85 pointer-events-none"></div>

    <div class="relative z-10">
        <!-- Baris Logo & Status Pill -->
        <div class="flex items-center justify-between gap-2 mb-6">
            <div class="flex items-center gap-1.5 font-bold text-lg tracking-tight text-white">
                <span class="w-6 h-6 rounded-lg bg-[#00AED6] flex items-center justify-center text-xs font-extrabold">D</span>
                <span>duitku</span>
            </div>

            <div class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 backdrop-blur-sm border border-white/15 text-[11px] font-medium text-white truncate">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                <span>Keuangan terpantau rapi</span>
            </div>

            <button type="button" onclick="openGuideModal()" aria-label="Notifikasi panduan penggunaan"
                    class="relative w-9 h-9 rounded-xl bg-white/10 hover:bg-white/20 backdrop-blur-sm border border-white/15 flex items-center justify-center text-white transition active:scale-95">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>
                </svg>
                <span id="guideNotifDot" class="w-2 h-2 rounded-full bg-rose-500 ring-2 ring-[#0b2a42] absolute -top-0.5 -right-0.5 transition-opacity duration-200"></span>
            </button>
        </div>

        <!-- Baris Saldo & Tombol Kanan -->
        <div class="flex items-start justify-between gap-3">
            <!-- Kiri: Saldo -->
            <div class="pt-1">
                <div class="flex items-center gap-2">
                    <div class="flex items-start">
                        <span class="text-sm font-semibold mt-1 mr-0.5 text-sky-100 drop-shadow-sm">Rp</span>
                       <span id="balanceText" class="text-2xl sm:text-3xl font-bold tracking-tight tabular-nums text-white drop-shadow-sm">
    {{ number_format($totalBalance, 0, ',', '.') }}
</span>

                    </div>
                    <button type="button" onclick="toggleBalance()" aria-label="Sembunyikan atau tampilkan saldo" class="text-white/85 hover:text-white mt-2">
                        <svg id="eyeOpen" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 5c-7 0-10 7-10 7s3 7 10 7 10-7 10-7-3-7-10-7zm0 11a4 4 0 110-8 4 4 0 010 8zm0-2a2 2 0 100-4 2 2 0 000 4z"/>
                        </svg>
                        <svg id="eyeClosed" class="w-5 h-5 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/>
                        </svg>
                    </button>
                </div>

                <!-- Terapkan status langsung sebelum elemen bawah di-render supaya saldo nggak kedip pas reload -->
                <script>
                    (function () {
                        try {
                            if (localStorage.getItem('duitku_hide_balance') === '1') {
                                document.getElementById('balanceText').textContent = '••••••';
                                document.getElementById('eyeOpen').classList.add('hidden');
                                document.getElementById('eyeClosed').classList.remove('hidden');
                            }
                        } catch (e) {}
                    })();
                </script>

                <p class="text-xs font-medium text-sky-100/95 mt-1.5 drop-shadow-sm">
                    Terpakai bulan ini: <span class="font-bold text-white">Rp {{ number_format($monthlyExpense, 0, ',', '.') }}</span>
                </p>

                <!-- Info Strip Ala Rekap GoPay -->
                <a href="{{ route('transactions.index') }}" class="inline-flex items-center gap-1.5 mt-4 text-xs font-medium text-white/95 hover:text-white drop-shadow-sm">
                    <span class="w-5 h-5 rounded-full bg-[#00AED6]/40 flex items-center justify-center text-[10px]">«</span>
                    <span>Pemasukan bulan ini Rp {{ number_format($monthlyIncome, 0, ',', '.') }}</span>
                    <span class="text-white/70">›</span>
                </a>
            </div>

            <!-- Kanan: 2 Tombol Kotak Vertikal (Top up & Pengeluaran) -->
            <div class="flex flex-col gap-2.5 w-24 shrink-0">
                <a href="{{ route('transactions.create', ['type' => 'income']) }}"
                   class="flex flex-col items-center justify-center gap-1 rounded-2xl bg-white/10 hover:bg-white/20 backdrop-blur-sm border border-white/20 py-2.5 px-2 text-white transition">
                    <span class="w-6 h-6 rounded-full border border-white/70 flex items-center justify-center text-sm leading-none">+</span>
                    <span class="text-[11px] font-medium">Top up</span>
                </a>

                <a href="{{ route('transactions.create', ['type' => 'expense']) }}"
                   class="flex flex-col items-center justify-center gap-1 rounded-2xl bg-white/10 hover:bg-white/20 backdrop-blur-sm border border-white/20 py-2.5 px-2 text-white transition">
                    <span class="w-6 h-6 flex items-center justify-center text-base leading-none">↓</span>
                    <span class="text-[11px] font-medium">Keluar</span>
                </a>
            </div>
        </div>

        <!-- Horizontal Pill Badges -->
        <div class="flex items-center gap-2.5 overflow-x-auto no-scrollbar mt-5 pb-1">
            <a href="{{ route('wallets.index') }}" class="shrink-0 flex items-center gap-2 px-3.5 py-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/15 text-xs font-medium text-white">
                <span class="w-4 h-4 rounded-full bg-amber-400/20 text-amber-300 flex items-center justify-center text-[10px]">★</span>
                <span>Dompet Aktif ›</span>
            </a>
            <a href="{{ route('transactions.create', ['type' => 'transfer']) }}" class="shrink-0 flex items-center gap-2 px-3.5 py-2 rounded-full bg-white/10 backdrop-blur-sm border border-white/15 text-xs font-medium text-white">
                <span class="w-4 h-4 rounded-full bg-sky-400/20 text-sky-300 flex items-center justify-center text-[10px]">⇄</span>
                <span>Transfer Saldo ›</span>
            </a>
        </div>
    </div>
</div>

<!-- SHEET BAWAH DARK MODE (Melengkung di atas Hero) -->
<div class="-mt-5 relative z-20 rounded-t-[1.75rem] bg-[#0d1114] px-4 pt-5 pb-6 space-y-5">

    <!-- Grid Menu 4x2 -->
    <div class="rounded-3xl bg-[#181c20] border border-white/5 p-4">
        <div class="grid grid-cols-4 gap-y-5 gap-x-2 text-center">

            <!-- 1. Transfer -->
            <a href="{{ route('transactions.create', ['type' => 'transfer']) }}" class="flex flex-col items-center gap-1.5 group">
                <div class="w-12 h-12 rounded-2xl bg-[#22272c] group-hover:bg-[#2b3138] flex items-center justify-center text-sky-400 transition active:scale-95">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5"/>
                    </svg>
                </div>
                <span class="text-[11px] text-zinc-300 leading-tight">Transfer</span>
            </a>

            <!-- 2. Gojek (otomatis Pengeluaran - kategori Gojek) -->
            <a href="{{ route('transactions.create', ['type' => 'expense', 'category' => 'Gojek']) }}" class="flex flex-col items-center gap-1.5 group">
                <div class="w-12 h-12 rounded-2xl bg-[#22272c] group-hover:bg-[#2b3138] flex items-center justify-center text-emerald-400 transition active:scale-95">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <circle cx="6.5" cy="17" r="2.5"/>
                        <circle cx="17.5" cy="17" r="2.5"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.5 14.5L5.5 12h4l1.5 4.5h4l1.3-4.5M17.5 17L15 6.5h-2"/>
                    </svg>
                </div>
                <span class="text-[11px] text-zinc-300 leading-tight">Gojek</span>
            </a>

            <!-- 3. Makan (otomatis Pengeluaran - kategori Makan) -->
            <a href="{{ route('transactions.create', ['type' => 'expense', 'category' => 'Makan']) }}" class="flex flex-col items-center gap-1.5 group">
                <div class="w-12 h-12 rounded-2xl bg-[#22272c] group-hover:bg-[#2b3138] flex items-center justify-center text-amber-400 transition active:scale-95">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 3v18M5 3v4a2 2 0 004 0V3"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 3v18M16.5 3c-1.8 1.2-2.5 3.8-2.5 6.5V12h2.5"/>
                    </svg>
                </div>
                <span class="text-[11px] text-zinc-300 leading-tight">Makan</span>
            </a>

            <!-- 4. Tabungan (otomatis Pengeluaran - kategori Tabungan) -->
            <a href="{{ route('transactions.create', ['type' => 'expense', 'category' => 'Tabungan']) }}" class="flex flex-col items-center gap-1.5 group">
                <div class="w-12 h-12 rounded-2xl bg-[#22272c] group-hover:bg-[#2b3138] flex items-center justify-center text-[#00AED6] transition active:scale-95">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <ellipse cx="12" cy="6.5" rx="6.5" ry="2.5"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.5 6.5v5c0 1.38 2.91 2.5 6.5 2.5s6.5-1.12 6.5-2.5v-5"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5.5 11.5v5c0 1.38 2.91 2.5 6.5 2.5s6.5-1.12 6.5-2.5v-5"/>
                    </svg>
                </div>
                <span class="text-[11px] text-zinc-300 leading-tight">Tabungan</span>
            </a>

            <!-- 5. Kalkulator (buka popup langsung di Beranda) -->
            <button type="button" onclick="openCalcModal()" class="flex flex-col items-center gap-1.5 group">
                <div class="w-12 h-12 rounded-2xl bg-[#22272c] group-hover:bg-[#2b3138] flex items-center justify-center text-indigo-400 transition active:scale-95">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <rect x="4.5" y="2.5" width="15" height="19" rx="2.5"/>
                        <rect x="7.5" y="5.5" width="9" height="4" rx="1"/>
                        <path stroke-linecap="round" stroke-width="2" d="M8.5 13h.01M12 13h.01M15.5 13h.01M8.5 16.5h.01M12 16.5h.01M15.5 16.5h.01"/>
                    </svg>
                </div>
                <span class="text-[11px] text-zinc-300 leading-tight">Kalkulator</span>
            </button>

            <!-- 6. Rekap Masuk (bulan ini) -->
            <a href="{{ route('transactions.index', ['type' => 'income', 'month' => now()->format('Y-m')]) }}" class="flex flex-col items-center gap-1.5 group">
                <div class="w-12 h-12 rounded-2xl bg-[#22272c] group-hover:bg-[#2b3138] flex items-center justify-center text-emerald-400 transition active:scale-95">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 4.5l-15 15m0 0h11.25m-11.25 0V8.25"/>
                    </svg>
                </div>
                <span class="text-[11px] text-zinc-300 leading-tight">Rekap Masuk</span>
            </a>

            <!-- 7. Rekap Keluar (bulan ini) -->
            <a href="{{ route('transactions.index', ['type' => 'expense', 'month' => now()->format('Y-m')]) }}" class="flex flex-col items-center gap-1.5 group">
                <div class="w-12 h-12 rounded-2xl bg-[#22272c] group-hover:bg-[#2b3138] flex items-center justify-center text-rose-400 transition active:scale-95">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/>
                    </svg>
                </div>
                <span class="text-[11px] text-zinc-300 leading-tight">Rekap Keluar</span>
            </a>

            <!-- 8. Tambah Dompet -->
            <a href="{{ route('wallets.create') }}" class="flex flex-col items-center gap-1.5 group">
                <div class="w-12 h-12 rounded-2xl bg-[#22272c] group-hover:bg-[#2b3138] flex items-center justify-center text-zinc-200 transition active:scale-95">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2v-1"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 12h5m-2.5-2.5v5"/>
                    </svg>
                </div>
                <span class="text-[11px] text-zinc-300 leading-tight">Tambah Dompet</span>
            </a>

        </div>
    </div>

    <!-- Riwayat Transaksi Terbaru -->
    <div>
        <div class="flex items-center justify-between mb-3 px-1">
            <h2 class="text-base font-bold text-white">Riwayat Terakhir</h2>
            <a href="{{ route('transactions.index') }}" class="text-xs font-medium text-[#00AED6]">Lihat semua</a>
        </div>

        <div class="rounded-3xl bg-[#181c20] border border-white/5 divide-y divide-white/5 overflow-hidden">
            @forelse($recentTransactions as $trx)
                <div class="flex items-center justify-between px-4 py-3.5">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 text-sm font-bold
                            {{ $trx->type === 'income' ? 'bg-emerald-500/15 text-emerald-400' : ($trx->type === 'expense' ? 'bg-rose-500/15 text-rose-400' : 'bg-sky-500/15 text-sky-400') }}">
                            @if($trx->type === 'income') ↓
                            @elseif($trx->type === 'expense') ↑
                            @else ⇄ @endif
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-white truncate">
                                @if($trx->description) {{ $trx->description }}
                                @elseif($trx->type === 'transfer') Transfer ke {{ $trx->toWallet?->name ?? '-' }}
                                @else {{ $trx->category?->name ?? 'Tanpa Kategori' }} @endif
                            </p>
                            <p class="text-[11px] text-zinc-500 mt-0.5">
                                {{ $trx->transaction_date->format('d M Y') }} · {{ $trx->wallet?->name ?? '-' }}
                            </p>
                        </div>
                    </div>
                    <div class="text-sm font-semibold whitespace-nowrap ml-2">
                        @if($trx->type === 'income')
                            <span class="text-emerald-400">+Rp {{ number_format($trx->amount, 0, ',', '.') }}</span>
                        @elseif($trx->type === 'expense')
                            <span class="text-white">-Rp {{ number_format($trx->amount, 0, ',', '.') }}</span>
                        @else
                            <span class="text-sky-400">Rp {{ number_format($trx->amount, 0, ',', '.') }}</span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="px-4 py-8 text-center text-xs text-zinc-500">
                    Belum ada transaksi. Tekan tombol <strong class="text-sky-400">+</strong> di bawah untuk mulai.
                </div>
            @endforelse
        </div>
    </div>

    <!-- Grafik Bulanan -->
    <div class="rounded-3xl bg-[#181c20] border border-white/5 p-4">
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-sm font-bold text-white">Grafik Bulanan</h2>
            <span class="text-[11px] text-[#00AED6]">6 Bulan</span>
        </div>
        <div class="relative h-48">
            <canvas id="monthlyChart"></canvas>
        </div>
    </div>

</div>

<style>
    .guide-overlay {
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transition: opacity 0.18s ease, visibility 0s linear 0.18s;
    }
    .guide-overlay.is-open {
        opacity: 1;
        visibility: visible;
        pointer-events: auto;
        transition: opacity 0.22s cubic-bezier(0.16, 1, 0.3, 1), visibility 0s linear 0s;
    }
    .guide-dialog {
        opacity: 0;
        transform: translateY(10px) scale(0.95);
        transition: opacity 0.16s ease-in, transform 0.16s ease-in;
    }
    .guide-overlay.is-open .guide-dialog {
        opacity: 1;
        transform: translateY(0) scale(1);
        transition: opacity 0.24s cubic-bezier(0.16, 1, 0.3, 1), transform 0.24s cubic-bezier(0.16, 1, 0.3, 1);
    }
</style>

<!-- Modal Notifikasi Panduan Penggunaan -->
<div id="guideModal" role="dialog" aria-modal="true" aria-labelledby="guideModalTitle"
     onclick="if (event.target === this) closeGuideModal()"
     class="guide-overlay fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/65 backdrop-blur-sm">

    <div class="guide-dialog w-full max-w-sm rounded-2xl bg-[#14181c] border border-white/10 shadow-2xl overflow-hidden">
        <!-- Header Modal -->
        <div class="flex items-start justify-between gap-3 px-5 pt-5 pb-4 border-b border-white/[0.06]">
            <div class="flex items-center gap-3 min-w-0">
                <div class="w-9 h-9 rounded-xl bg-[#00AED6]/15 text-[#00AED6] border border-[#00AED6]/20 flex items-center justify-center shrink-0">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>
                    </svg>
                </div>
                <div class="min-w-0">
                    <h3 id="guideModalTitle" class="text-sm font-semibold text-white">Panduan Duitku</h3>
                    <p class="text-[11px] text-zinc-400 mt-0.5">Cara singkat mengelola keuangan di sini</p>
                </div>
            </div>

            <button type="button" onclick="closeGuideModal()" aria-label="Tutup panduan"
                    class="w-7 h-7 rounded-lg text-zinc-400 hover:text-white hover:bg-white/[0.06] flex items-center justify-center transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Isi Langkah Penggunaan -->
        <div class="px-5 py-4 space-y-3.5 max-h-[65vh] overflow-y-auto no-scrollbar">
            <div class="flex items-start gap-3">
                <span class="w-6 h-6 rounded-lg bg-[#1c2127] border border-white/10 text-[11px] font-semibold text-[#00AED6] flex items-center justify-center shrink-0 mt-0.5">1</span>
                <div>
                    <p class="text-xs font-semibold text-white">Siapkan Dompet & Rekening</p>
                    <p class="text-[11px] text-zinc-400 leading-relaxed mt-0.5">Buka menu <span class="text-zinc-200">Dompet</span> untuk menambahkan sumber uang seperti Tunai, Bank, E-Wallet, atau Investasi.</p>
                </div>
            </div>

            <div class="flex items-start gap-3">
                <span class="w-6 h-6 rounded-lg bg-[#1c2127] border border-white/10 text-[11px] font-semibold text-emerald-400 flex items-center justify-center shrink-0 mt-0.5">2</span>
                <div>
                    <p class="text-xs font-semibold text-white">Catat Transaksi Cepat</p>
                    <p class="text-[11px] text-zinc-400 leading-relaxed mt-0.5">Tekan tombol <span class="text-zinc-200">+</span> di tengah bawah atau shortcut <span class="text-zinc-200">Gojek / Makan / Tabungan</span> untuk langsung mengisi kategori pengeluaran.</p>
                </div>
            </div>

            <div class="flex items-start gap-3">
                <span class="w-6 h-6 rounded-lg bg-[#1c2127] border border-white/10 text-[11px] font-semibold text-sky-400 flex items-center justify-center shrink-0 mt-0.5">3</span>
                <div>
                    <p class="text-xs font-semibold text-white">Pindah Saldo via Transfer</p>
                    <p class="text-[11px] text-zinc-400 leading-relaxed mt-0.5">Saat top up E-Wallet dari Bank, pilih tipe <span class="text-zinc-200">Transfer</span> agar total saldo tetap akurat dan tidak terhitung sebagai pemasukan baru.</p>
                </div>
            </div>

            <div class="flex items-start gap-3">
                <span class="w-6 h-6 rounded-lg bg-[#1c2127] border border-white/10 text-[11px] font-semibold text-amber-400 flex items-center justify-center shrink-0 mt-0.5">4</span>
                <div>
                    <p class="text-xs font-semibold text-white">Pantau di Menu Laporan</p>
                    <p class="text-[11px] text-zinc-400 leading-relaxed mt-0.5">Filter per bulan, tipe, atau dompet di <span class="text-zinc-200">Laporan</span> untuk melihat ringkasan arus kas dan selisih bersih.</p>
                </div>
            </div>

            <div class="flex items-start gap-3">
                <span class="w-6 h-6 rounded-lg bg-[#1c2127] border border-white/10 text-[11px] font-semibold text-zinc-300 flex items-center justify-center shrink-0 mt-0.5">5</span>
                <div>
                    <p class="text-xs font-semibold text-white">Privasi Saldo Otomatis</p>
                    <p class="text-[11px] text-zinc-400 leading-relaxed mt-0.5">Klik ikon mata di samping saldo untuk menyembunyikan nominal. Statusnya tetap tersimpan meski halaman di-reload.</p>
                </div>
            </div>
        </div>

        <!-- Footer Modal -->
        <div class="px-5 py-3.5 border-t border-white/[0.06] bg-[#101418]">
            <button type="button" onclick="closeGuideModal()"
                    class="w-full rounded-xl bg-white text-zinc-950 hover:bg-zinc-200 py-2.5 text-xs font-semibold transition active:scale-[0.98]">
                Mengerti
            </button>
        </div>
    </div>
</div>

<!-- Modal Kalkulator -->
<div id="calcModal" role="dialog" aria-modal="true" aria-labelledby="calcModalTitle"
     onclick="if (event.target === this) closeCalcModal()"
     class="guide-overlay fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/65 backdrop-blur-sm">

    <div class="guide-dialog w-full max-w-xs rounded-2xl bg-[#14181c] border border-white/10 shadow-2xl overflow-hidden">
        <!-- Header -->
        <div class="flex items-center justify-between px-4 py-3.5 border-b border-white/[0.06]">
            <h3 id="calcModalTitle" class="text-sm font-semibold text-white">Kalkulator</h3>
            <div class="flex items-center gap-1.5">
                <button type="button" onclick="calcCopy()"
                        class="text-[11px] font-medium px-2.5 py-1 rounded-lg bg-[#22272c] hover:bg-[#2b3138] text-zinc-200 transition">
                    Salin
                </button>
                <button type="button" onclick="closeCalcModal()" aria-label="Tutup kalkulator"
                        class="w-7 h-7 rounded-lg text-zinc-400 hover:text-white hover:bg-white/[0.06] flex items-center justify-center transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Layar -->
        <div class="px-4 pt-4 pb-3 text-right bg-[#0f1317]">
            <div id="calcExpr" class="text-xs text-zinc-500 h-4 font-mono truncate"></div>
            <div id="calcDisplay" class="text-3xl font-bold tracking-tight text-white tabular-nums truncate mt-1">0</div>
        </div>

        <!-- Keypad -->
        <div class="grid grid-cols-4 gap-2 p-4">
            <button type="button" onclick="calcClear()" class="h-12 rounded-xl bg-rose-500/15 hover:bg-rose-500/25 text-rose-400 text-sm font-semibold active:scale-95 transition">C</button>
            <button type="button" onclick="calcBackspace()" class="h-12 rounded-xl bg-[#22272c] hover:bg-[#2b3138] text-zinc-200 text-sm font-semibold active:scale-95 transition">&larr;</button>
            <button type="button" onclick="calcPercent()" class="h-12 rounded-xl bg-[#22272c] hover:bg-[#2b3138] text-zinc-200 text-sm font-semibold active:scale-95 transition">%</button>
            <button type="button" onclick="calcSetOp('/')" class="h-12 rounded-xl bg-[#00AED6]/20 hover:bg-[#00AED6]/30 text-[#00AED6] text-lg font-semibold active:scale-95 transition">&divide;</button>

            <button type="button" onclick="calcDigit('7')" class="h-12 rounded-xl bg-[#1c2127] hover:bg-[#252c34] text-white text-base font-medium active:scale-95 transition">7</button>
            <button type="button" onclick="calcDigit('8')" class="h-12 rounded-xl bg-[#1c2127] hover:bg-[#252c34] text-white text-base font-medium active:scale-95 transition">8</button>
            <button type="button" onclick="calcDigit('9')" class="h-12 rounded-xl bg-[#1c2127] hover:bg-[#252c34] text-white text-base font-medium active:scale-95 transition">9</button>
            <button type="button" onclick="calcSetOp('*')" class="h-12 rounded-xl bg-[#00AED6]/20 hover:bg-[#00AED6]/30 text-[#00AED6] text-lg font-semibold active:scale-95 transition">&times;</button>

            <button type="button" onclick="calcDigit('4')" class="h-12 rounded-xl bg-[#1c2127] hover:bg-[#252c34] text-white text-base font-medium active:scale-95 transition">4</button>
            <button type="button" onclick="calcDigit('5')" class="h-12 rounded-xl bg-[#1c2127] hover:bg-[#252c34] text-white text-base font-medium active:scale-95 transition">5</button>
            <button type="button" onclick="calcDigit('6')" class="h-12 rounded-xl bg-[#1c2127] hover:bg-[#252c34] text-white text-base font-medium active:scale-95 transition">6</button>
            <button type="button" onclick="calcSetOp('-')" class="h-12 rounded-xl bg-[#00AED6]/20 hover:bg-[#00AED6]/30 text-[#00AED6] text-lg font-semibold active:scale-95 transition">&minus;</button>

            <button type="button" onclick="calcDigit('1')" class="h-12 rounded-xl bg-[#1c2127] hover:bg-[#252c34] text-white text-base font-medium active:scale-95 transition">1</button>
            <button type="button" onclick="calcDigit('2')" class="h-12 rounded-xl bg-[#1c2127] hover:bg-[#252c34] text-white text-base font-medium active:scale-95 transition">2</button>
            <button type="button" onclick="calcDigit('3')" class="h-12 rounded-xl bg-[#1c2127] hover:bg-[#252c34] text-white text-base font-medium active:scale-95 transition">3</button>
            <button type="button" onclick="calcSetOp('+')" class="h-12 rounded-xl bg-[#00AED6]/20 hover:bg-[#00AED6]/30 text-[#00AED6] text-lg font-semibold active:scale-95 transition">+</button>

            <button type="button" onclick="calcDigit('0')" class="col-span-2 h-12 rounded-xl bg-[#1c2127] hover:bg-[#252c34] text-white text-base font-medium active:scale-95 transition">0</button>
            <button type="button" onclick="calcDigit('.')" class="h-12 rounded-xl bg-[#1c2127] hover:bg-[#252c34] text-white text-base font-medium active:scale-95 transition">,</button>
            <button type="button" onclick="calcEquals(true)" class="h-12 rounded-xl bg-[#00AED6] hover:bg-[#009bbf] text-white text-lg font-bold active:scale-95 transition">=</button>
        </div>
    </div>
</div>

<script>
    // Toggle sembunyikan saldo (simpan di localStorage)
    const realBalance = "{{ number_format($totalBalance, 0, ',', '.') }}";
    const balanceText = document.getElementById('balanceText');
    const eyeOpen = document.getElementById('eyeOpen');
    const eyeClosed = document.getElementById('eyeClosed');

    let hidden = false;
    try {
        hidden = localStorage.getItem('duitku_hide_balance') === '1';
    } catch (e) {}

    function applyBalanceState() {
        balanceText.textContent = hidden ? '••••••' : realBalance;
        eyeOpen.classList.toggle('hidden', hidden);
        eyeClosed.classList.toggle('hidden', !hidden);
    }

    function toggleBalance() {
        hidden = !hidden;
        try {
            localStorage.setItem('duitku_hide_balance', hidden ? '1' : '0');
        } catch (e) {}
        applyBalanceState();
    }

    applyBalanceState();
</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('monthlyChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [
                { label: 'Masuk', data: {!! json_encode($chartIncome) !!}, backgroundColor: '#00AED6', borderRadius: 6 },
                { label: 'Keluar', data: {!! json_encode($chartExpense) !!}, backgroundColor: '#3f3f46', borderRadius: 6 }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { position: 'bottom', labels: { color: '#a1a1aa', boxWidth: 10, font: { size: 11 } } } },
            scales: {
                x: { ticks: { color: '#71717a', font: { size: 10 } }, grid: { display: false } },
                y: { beginAtZero: true, ticks: { color: '#71717a', font: { size: 10 }, callback: v => v >= 1000 ? (v/1000)+'k' : v }, grid: { color: '#27272a' } }
            }
        }
    });
</script>

<script>
    // Modal Panduan & Kalkulator
    const guideModal = document.getElementById('guideModal');
    const guideNotifDot = document.getElementById('guideNotifDot');
    const calcModal = document.getElementById('calcModal');

    // Pindahkan kedua modal ke <body> agar tidak terjebak animasi transform <main class="page-enter">
    if (guideModal && guideModal.parentElement !== document.body) {
        document.body.appendChild(guideModal);
    }
    if (calcModal && calcModal.parentElement !== document.body) {
        document.body.appendChild(calcModal);
    }

    // Sembunyikan titik merah kalau panduan sudah pernah dibuka
    try {
        if (guideNotifDot && localStorage.getItem('duitku_guide_seen') === '1') {
            guideNotifDot.classList.add('opacity-0', 'pointer-events-none');
        }
    } catch (e) {}

    function syncBodyScroll() {
        const anyOpen = (guideModal && guideModal.classList.contains('is-open'))
            || (calcModal && calcModal.classList.contains('is-open'));
        document.body.classList.toggle('overflow-hidden', anyOpen);
    }

    function openGuideModal() {
        if (!guideModal) return;
        guideModal.classList.add('is-open');
        syncBodyScroll();

        if (guideNotifDot) {
            guideNotifDot.classList.add('opacity-0', 'pointer-events-none');
        }
        try {
            localStorage.setItem('duitku_guide_seen', '1');
        } catch (e) {}
    }

    function closeGuideModal() {
        if (!guideModal) return;
        guideModal.classList.remove('is-open');
        syncBodyScroll();
    }

    // Logika Kalkulator
    const calcState = { current: '0', previous: null, operator: null, resetNext: false };
    const opSymbols = { '+': '+', '-': '−', '*': '×', '/': '÷' };

    function formatCalc(val) {
        if (val === 'Error') return 'Error';
        const neg = val.startsWith('-');
        const clean = neg ? val.slice(1) : val;
        const [intPart, decPart] = clean.split('.');
        const formattedInt = (intPart || '0').replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        return (neg ? '-' : '') + formattedInt + (decPart !== undefined ? ',' + decPart : '');
    }

    function renderCalc() {
        document.getElementById('calcDisplay').textContent = formatCalc(calcState.current);
        const expr = (calcState.previous !== null && calcState.operator)
            ? `${formatCalc(String(calcState.previous))} ${opSymbols[calcState.operator]}`
            : '';
        document.getElementById('calcExpr').textContent = expr;
    }

    function calcDigit(d) {
        if (calcState.current === 'Error' || calcState.resetNext) {
            calcState.current = (d === '.') ? '0.' : d;
            calcState.resetNext = false;
        } else if (d === '.') {
            if (!calcState.current.includes('.')) calcState.current += '.';
        } else if (calcState.current.length < 14) {
            calcState.current = calcState.current === '0' ? d : calcState.current + d;
        }
        renderCalc();
    }

    function calcSetOp(op) {
        if (calcState.current === 'Error') return;
        if (calcState.operator && !calcState.resetNext && calcState.previous !== null) {
            calcEquals(false);
        }
        calcState.previous = parseFloat(calcState.current);
        calcState.operator = op;
        calcState.resetNext = true;
        renderCalc();
    }

    function calcEquals(clearOp) {
        if (calcState.operator === null || calcState.previous === null) return;
        const a = calcState.previous;
        const b = parseFloat(calcState.current);
        let res = 0;

        if (calcState.operator === '+') res = a + b;
        else if (calcState.operator === '-') res = a - b;
        else if (calcState.operator === '*') res = a * b;
        else if (calcState.operator === '/') {
            if (b === 0) {
                calcState.current = 'Error';
                calcState.previous = null;
                calcState.operator = null;
                calcState.resetNext = true;
                renderCalc();
                return;
            }
            res = a / b;
        }

        res = Math.round(res * 1e10) / 1e10;
        calcState.current = String(res);
        if (clearOp) {
            calcState.previous = null;
            calcState.operator = null;
            calcState.resetNext = true;
        }
        renderCalc();
    }

    function calcPercent() {
        if (calcState.current === 'Error') return;
        const res = Math.round((parseFloat(calcState.current) / 100) * 1e10) / 1e10;
        calcState.current = String(res);
        renderCalc();
    }

    function calcBackspace() {
        if (calcState.resetNext || calcState.current === 'Error') {
            calcState.current = '0';
            calcState.resetNext = false;
        } else {
            calcState.current = calcState.current.length > 1 ? calcState.current.slice(0, -1) : '0';
        }
        renderCalc();
    }

    function calcClear() {
        calcState.current = '0';
        calcState.previous = null;
        calcState.operator = null;
        calcState.resetNext = false;
        renderCalc();
    }

    function calcCopy() {
        if (calcState.current === 'Error') return;
        const value = calcState.current;
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(value).then(() => {
                if (typeof showToast === 'function') showToast('Hasil disalin: ' + formatCalc(value), 'success');
            }).catch(() => {});
        }
    }

    function openCalcModal() {
        if (!calcModal) return;
        calcModal.classList.add('is-open');
        syncBodyScroll();
        renderCalc();
    }

    function closeCalcModal() {
        if (!calcModal) return;
        calcModal.classList.remove('is-open');
        syncBodyScroll();
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            if (calcModal && calcModal.classList.contains('is-open')) closeCalcModal();
            else if (guideModal && guideModal.classList.contains('is-open')) closeGuideModal();
        }
    });
</script>

@endsection
