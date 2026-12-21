@extends('layouts.app')
@section('title', 'Edit Dompet')

@section('content')
<!-- Header Background Pemandangan Anime -->
<div class="relative overflow-hidden bg-gradient-to-b from-[#0284c7] via-[#0369a1] to-[#083e5c] px-4 pt-5 pb-10">
    <img src="{{ asset('images/hero-anime.jpg') }}"
         alt=""
         aria-hidden="true"
         class="absolute inset-0 w-full h-full object-cover object-center scale-105 pointer-events-none select-none">
    <div class="absolute inset-0 bg-gradient-to-b from-[#06243b]/65 via-[#072b45]/45 to-[#0b1520]/85 pointer-events-none"></div>

    <div class="relative z-10 flex items-center gap-3">
        <a href="{{ route('wallets.index') }}" class="w-9 h-9 rounded-full bg-white/15 backdrop-blur-sm border border-white/15 flex items-center justify-center text-white hover:bg-white/25 transition">
            ←
        </a>
        <div>
            <h1 class="text-lg font-bold tracking-tight text-white drop-shadow-sm">Edit Dompet</h1>
            <p class="text-[11px] text-sky-100/90 drop-shadow-sm">{{ $wallet->name }}</p>
        </div>
    </div>
</div>

<!-- Sheet Bawah Dark Mode -->
<div class="-mt-5 relative z-10 rounded-t-[1.75rem] bg-[#0d1114] px-4 pt-5 pb-8">
    <form action="{{ route('wallets.update', $wallet) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <!-- Card Input Saldo -->
        <div class="rounded-3xl bg-[#181c20] border border-white/5 p-5">
            <label class="block text-xs text-zinc-400 mb-2">Saldo Saat Ini</label>
            <div class="flex items-center gap-2 border-b border-white/10 pb-2 focus-within:border-[#00AED6] transition">
                <span class="text-lg font-semibold text-[#00AED6]">Rp</span>
                <input type="number" name="balance" value="{{ old('balance', $wallet->balance) }}" step="0.01" required placeholder="0"
                       class="w-full bg-transparent text-3xl font-bold text-white placeholder-zinc-600 focus:outline-none">
            </div>
        </div>

        <!-- Card Detail Dompet -->
        <div class="rounded-3xl bg-[#181c20] border border-white/5 p-5 space-y-4">
            <div>
                <label class="block text-xs text-zinc-400 mb-1.5">Nama Dompet</label>
                <input type="text" name="name" value="{{ old('name', $wallet->name) }}" required
                       class="w-full rounded-xl bg-[#0d1114] border border-white/10 px-3.5 py-3 text-sm text-white placeholder-zinc-600 focus:outline-none focus:border-[#00AED6]">
            </div>

            <div>
                <label class="block text-xs text-zinc-400 mb-1.5">Tipe Dompet</label>
                <input type="hidden" name="type" id="walletType" value="{{ old('type', $wallet->type) }}">
                <div class="grid grid-cols-2 gap-2">
                    <button type="button" data-type="cash" class="wallet-tab py-2.5 rounded-xl text-xs font-semibold border transition">Cash / Tunai</button>
                    <button type="button" data-type="bank" class="wallet-tab py-2.5 rounded-xl text-xs font-semibold border transition">Bank</button>
                    <button type="button" data-type="ewallet" class="wallet-tab py-2.5 rounded-xl text-xs font-semibold border transition">E-Wallet</button>
                    <button type="button" data-type="investment" class="wallet-tab py-2.5 rounded-xl text-xs font-semibold border transition">Investasi</button>
                </div>
            </div>

            <div>
                <label class="block text-xs text-zinc-400 mb-1.5">No. Rekening / HP (Opsional)</label>
                <input type="text" name="account_number" value="{{ old('account_number', $wallet->account_number) }}" placeholder="Contoh: 0812xxxx / 1234567890"
                       class="w-full rounded-xl bg-[#0d1114] border border-white/10 px-3.5 py-3 text-sm text-white placeholder-zinc-600 focus:outline-none focus:border-[#00AED6]">
            </div>

            <!-- Toggle Status Aktif -->
            <label class="flex items-center justify-between pt-2 border-t border-white/5 cursor-pointer">
                <div>
                    <span class="block text-sm font-medium text-white">Dompet Aktif</span>
                    <span class="block text-[11px] text-zinc-500">Hitung saldo dompet ini di total saldo</span>
                </div>
                <div class="relative">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $wallet->is_active)) class="sr-only peer">
                    <div class="w-11 h-6 bg-[#0d1114] border border-white/10 rounded-full peer peer-checked:bg-[#00AED6] peer-checked:border-[#00AED6] transition"></div>
                    <div class="absolute left-0.5 top-0.5 w-5 h-5 bg-white rounded-full transition peer-checked:translate-x-5 shadow"></div>
                </div>
            </label>
        </div>

        <button type="submit"
                class="w-full rounded-2xl bg-gradient-to-r from-[#00AED6] to-[#0284c7] py-3.5 text-sm font-semibold text-white shadow-lg shadow-sky-500/20 hover:opacity-95 active:scale-[0.98] transition">
            Simpan Perubahan
        </button>
    </form>
</div>

<script>
    const walletTypeInput = document.getElementById('walletType');
    const walletTabs = document.querySelectorAll('.wallet-tab');

    function setWalletType(type) {
        walletTypeInput.value = type;
        walletTabs.forEach(tab => {
            const isActive = tab.dataset.type === type;
            tab.className = 'wallet-tab py-2.5 rounded-xl text-xs font-semibold border transition ' + (
                isActive
                    ? 'bg-sky-500/20 text-sky-300 border-sky-500/30'
                    : 'bg-[#0d1114] text-zinc-400 border-white/10 hover:text-white'
            );
        });
    }

    walletTabs.forEach(tab => {
        tab.addEventListener('click', () => setWalletType(tab.dataset.type));
    });

    setWalletType(walletTypeInput.value || 'cash');
</script>
@endsection
