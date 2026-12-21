@extends('layouts.app')
@section('title', 'Dompet')

@section('content')
<!-- Header Background Pemandangan Anime -->
<div class="relative overflow-hidden bg-gradient-to-b from-[#0284c7] via-[#0369a1] to-[#083e5c] px-4 pt-5 pb-10">
    <img src="{{ asset('images/hero-anime.jpg') }}"
         alt=""
         aria-hidden="true"
         class="absolute inset-0 w-full h-full object-cover object-center scale-105 pointer-events-none select-none">
    <div class="absolute inset-0 bg-gradient-to-b from-[#06243b]/65 via-[#072b45]/45 to-[#0b1520]/85 pointer-events-none"></div>

    <div class="relative z-10 flex items-start justify-between gap-3">
        <div>
            <p class="text-xs font-medium text-sky-100/90 drop-shadow-sm">Total Saldo Aktif</p>
            <div class="flex items-start gap-1 mt-1">
                <span class="text-sm font-semibold mt-1 text-sky-100 drop-shadow-sm">Rp</span>
                <span class="text-3xl font-bold tracking-tight text-white drop-shadow-sm">
                    {{ number_format($totalBalance, 0, ',', '.') }}
                </span>
            </div>
            <p class="text-[11px] text-sky-100/85 mt-1 drop-shadow-sm">{{ $wallets->count() }} dompet terdaftar</p>
        </div>

        <a href="{{ route('wallets.create') }}"
           class="shrink-0 inline-flex items-center gap-1.5 rounded-2xl bg-white/15 hover:bg-white/25 backdrop-blur-sm border border-white/20 px-3.5 py-2.5 text-xs font-semibold text-white transition active:scale-95">
            <span class="text-sm leading-none">+</span>
            <span>Tambah</span>
        </a>
    </div>
</div>

<!-- Sheet Bawah Dark Mode -->
<div class="-mt-5 relative z-10 rounded-t-[1.75rem] bg-[#0d1114] px-4 pt-5 pb-8 space-y-3">
    <h2 class="text-sm font-bold text-white px-1 mb-2">Daftar Dompet & Rekening</h2>

    @forelse($wallets as $wallet)
        @php
            $typeStyles = [
                'cash' => ['label' => 'Tunai', 'bg' => 'bg-emerald-500/15 text-emerald-400'],
                'bank' => ['label' => 'Bank', 'bg' => 'bg-sky-500/15 text-sky-400'],
                'ewallet' => ['label' => 'E-Wallet', 'bg' => 'bg-indigo-500/15 text-indigo-400'],
                'investment' => ['label' => 'Investasi', 'bg' => 'bg-amber-500/15 text-amber-400'],
            ];
            $style = $typeStyles[$wallet->type] ?? $typeStyles['cash'];
        @endphp

        <div class="rounded-3xl bg-[#181c20] border border-white/5 p-4 flex flex-col gap-3">
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-11 h-11 rounded-2xl {{ $style['bg'] }} flex items-center justify-center shrink-0">
                        @switch($wallet->type)
                            @case('bank')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5L12 4l9 6.5M4.5 10.5h15M6 10.5v7M10 10.5v7M14 10.5v7M18 10.5v7M4 17.5h16M3 20h18"/>
                                </svg>
                                @break

                            @case('ewallet')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <rect x="6.5" y="2.5" width="11" height="19" rx="2.5"/>
                                    <path stroke-linecap="round" d="M10.5 18h3"/>
                                </svg>
                                @break

                            @case('investment')
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 17l5.5-5.5 4 4L20.5 7.5M15.5 7.5h5v5"/>
                                </svg>
                                @break

                            @default
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <rect x="2.5" y="6" width="19" height="12" rx="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <circle cx="12" cy="12" r="2.75"/>
                                    <path stroke-linecap="round" d="M6.5 9.5v5m11-5v5"/>
                                </svg>
                        @endswitch
                    </div>

                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <h3 class="text-sm font-bold text-white truncate">{{ $wallet->name }}</h3>
                            @if(!$wallet->is_active)
                                <span class="text-[10px] px-2 py-0.5 rounded-full bg-rose-500/15 text-rose-400 font-medium">Nonaktif</span>
                            @endif
                        </div>
                        <p class="text-[11px] text-zinc-400 mt-0.5">
                            {{ $style['label'] }}
                            @if($wallet->account_number)
                                · <span class="font-mono text-zinc-500">{{ $wallet->account_number }}</span>
                            @endif
                        </p>
                    </div>
                </div>

                <div class="text-right shrink-0">
                    <p class="text-base font-bold text-white">Rp {{ number_format($wallet->balance, 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-white/5">
                <a href="{{ route('wallets.edit', $wallet) }}"
                   class="text-xs font-medium px-3.5 py-1.5 rounded-xl bg-[#22272c] hover:bg-[#2b3138] text-zinc-200 transition">
                    Edit
                </a>
                <form action="{{ route('wallets.destroy', $wallet) }}" method="POST"
                      onsubmit="return confirm('Hapus dompet ini? Semua transaksi di dalamnya juga akan terhapus.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="text-xs font-medium px-3.5 py-1.5 rounded-xl bg-rose-500/15 hover:bg-rose-500/25 text-rose-400 transition">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="rounded-3xl bg-[#181c20] border border-dashed border-white/10 p-10 text-center">
            <p class="text-sm text-zinc-400 mb-3">Belum ada dompet yang ditambahkan.</p>
            <a href="{{ route('wallets.create') }}"
               class="inline-flex items-center gap-1.5 rounded-2xl bg-gradient-to-r from-[#00AED6] to-[#0284c7] px-5 py-2.5 text-xs font-semibold text-white">
                + Tambah Dompet Pertama
            </a>
        </div>
    @endforelse
</div>
@endsection
