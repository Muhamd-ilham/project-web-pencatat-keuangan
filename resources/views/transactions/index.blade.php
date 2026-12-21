@extends('layouts.app')
@section('title', 'Laporan Keuangan')

@section('content')
<!-- Header Background Pemandangan Anime -->
<div class="relative overflow-hidden bg-gradient-to-b from-[#0284c7] via-[#0369a1] to-[#083e5c] px-4 pt-5 pb-10">
    <img src="{{ asset('images/hero-anime.jpg') }}"
         alt=""
         aria-hidden="true"
         class="absolute inset-0 w-full h-full object-cover object-center scale-105 pointer-events-none select-none">
    <div class="absolute inset-0 bg-gradient-to-b from-[#06243b]/65 via-[#072b45]/45 to-[#0b1520]/85 pointer-events-none"></div>

    <div class="relative z-10">
        <div class="flex items-center justify-between gap-3 mb-5">
            <div>
                <h1 class="text-lg font-bold tracking-tight text-white drop-shadow-sm">Laporan Keuangan</h1>
                <p class="text-[11px] text-sky-100/90 mt-0.5 drop-shadow-sm">
                    Periode {{ \Carbon\Carbon::createFromFormat('Y-m', $month)->translatedFormat('F Y') }}
                </p>
            </div>
        </div>

        <!-- Card Ringkasan Pemasukan / Pengeluaran / Selisih -->
        <div class="grid grid-cols-2 gap-2.5">
            <div class="rounded-2xl bg-white/10 backdrop-blur-sm border border-white/15 p-3.5">
                <p class="text-[11px] text-sky-100/90 flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> Pemasukan
                </p>
                <p class="text-base font-bold text-white mt-1 drop-shadow-sm">
                    Rp {{ number_format($totalIncome, 0, ',', '.') }}
                </p>
            </div>

            <div class="rounded-2xl bg-white/10 backdrop-blur-sm border border-white/15 p-3.5">
                <p class="text-[11px] text-sky-100/90 flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-rose-400"></span> Pengeluaran
                </p>
                <p class="text-base font-bold text-white mt-1 drop-shadow-sm">
                    Rp {{ number_format($totalExpense, 0, ',', '.') }}
                </p>
            </div>
        </div>

        <div class="mt-2.5 rounded-2xl bg-black/25 backdrop-blur-sm border border-white/15 px-4 py-2.5 flex items-center justify-between text-xs">
            <span class="text-sky-100/90">Selisih Bersih Bulan Ini</span>
            <span class="font-bold {{ $netCashflow >= 0 ? 'text-emerald-300' : 'text-rose-300' }}">
                {{ $netCashflow >= 0 ? '+' : '-' }}Rp {{ number_format(abs($netCashflow), 0, ',', '.') }}
            </span>
        </div>
    </div>
</div>

<!-- Sheet Bawah Dark Mode -->
<div class="-mt-5 relative z-10 rounded-t-[1.75rem] bg-[#0d1114] px-4 pt-5 pb-8 space-y-4">

    <!-- Filter Bulan, Tipe, & Dompet -->
    <form method="GET" action="{{ route('transactions.index') }}" class="space-y-2.5">
        <div>
            <label class="block text-[11px] text-zinc-400 mb-1 px-1">Pilih Bulan</label>
            <input type="month" name="month" value="{{ $month }}" onchange="this.form.submit()"
                   class="w-full rounded-xl bg-[#181c20] border border-white/10 px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-[#00AED6] [color-scheme:dark]">
        </div>

        <div class="flex items-center gap-2">
            <select name="type" onchange="this.form.submit()"
                    class="flex-1 rounded-xl bg-[#181c20] border border-white/10 px-3 py-2.5 text-xs text-zinc-200 focus:outline-none focus:border-[#00AED6]">
                <option value="">Semua Tipe</option>
                <option value="income" @selected(request('type') === 'income')>Pemasukan</option>
                <option value="expense" @selected(request('type') === 'expense')>Pengeluaran</option>
                <option value="transfer" @selected(request('type') === 'transfer')>Transfer</option>
            </select>

            <select name="wallet_id" onchange="this.form.submit()"
                    class="flex-1 rounded-xl bg-[#181c20] border border-white/10 px-3 py-2.5 text-xs text-zinc-200 focus:outline-none focus:border-[#00AED6]">
                <option value="">Semua Dompet</option>
                @foreach($wallets as $w)
                    <option value="{{ $w->id }}" @selected(request('wallet_id') == $w->id)>{{ $w->name }}</option>
                @endforeach
            </select>

            @if(request()->hasAny(['type', 'wallet_id']) || $month !== now()->format('Y-m'))
                <a href="{{ route('transactions.index') }}"
                   class="shrink-0 px-3 py-2.5 rounded-xl bg-[#181c20] border border-white/10 text-xs text-zinc-400 hover:text-white transition">
                    Reset
                </a>
            @endif
        </div>
    </form>

    <!-- Daftar Transaksi Bulan Ini -->
    <div>
        <h2 class="text-xs font-semibold text-zinc-400 px-1 mb-2">
            Rincian Transaksi ({{ $transactions->total() }})
        </h2>

        <div class="rounded-3xl bg-[#181c20] border border-white/5 divide-y divide-white/5 overflow-hidden">
            @forelse($transactions as $trx)
                <div class="flex items-center justify-between gap-3 px-4 py-3.5 hover:bg-white/[0.02] transition">
                    <!-- Kiri: Ikon + Info -->
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 text-sm font-bold
                            {{ $trx->type === 'income' ? 'bg-emerald-500/15 text-emerald-400' : ($trx->type === 'expense' ? 'bg-rose-500/15 text-rose-400' : 'bg-sky-500/15 text-sky-400') }}">
                            @if($trx->type === 'income') ↓
                            @elseif($trx->type === 'expense') ↑
                            @else ⇄ @endif
                        </div>

                        <div class="min-w-0">
                            <p class="text-sm font-medium text-white truncate">
                                @if($trx->type === 'transfer')
                                    Transfer ke {{ $trx->toWallet?->name ?? '-' }}
                                @else
                                    {{ $trx->category?->name ?? 'Tanpa Kategori' }}
                                @endif
                            </p>
                            @if($trx->description)
                                <p class="text-xs text-zinc-400 truncate mt-0.5">{{ $trx->description }}</p>
                            @endif
                            <p class="text-[11px] text-zinc-500 mt-0.5">
                                {{ $trx->transaction_date->format('d M Y') }} · {{ $trx->wallet?->name ?? '-' }}
                            </p>
                        </div>
                    </div>

                    <!-- Kanan: Nominal + Hapus -->
                    <div class="text-right shrink-0 flex flex-col items-end gap-1">
                        <div class="text-sm font-semibold whitespace-nowrap">
                            @if($trx->type === 'income')
                                <span class="text-emerald-400">+Rp {{ number_format($trx->amount, 0, ',', '.') }}</span>
                            @elseif($trx->type === 'expense')
                                <span class="text-white">-Rp {{ number_format($trx->amount, 0, ',', '.') }}</span>
                            @else
                                <span class="text-sky-400">Rp {{ number_format($trx->amount, 0, ',', '.') }}</span>
                            @endif
                        </div>

                        <form action="{{ route('transactions.destroy', $trx) }}" method="POST"
                              onsubmit="return confirm('Hapus transaksi ini dan kembalikan saldo?')" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-[11px] font-medium text-rose-400/80 hover:text-rose-300 transition">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                
            @endforelse
        </div>
    </div>

    <!-- Pagination -->
    <div class="pt-1">
        {{ $transactions->links() }}
    </div>
</div>
@endsection
