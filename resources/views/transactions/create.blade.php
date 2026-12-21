@extends('layouts.app')
@section('title', 'Catat Transaksi')

@section('content')
<!-- Header Background Pemandangan Anime -->
<div class="relative overflow-hidden bg-gradient-to-b from-[#0284c7] via-[#0369a1] to-[#083e5c] px-4 pt-5 pb-10">
    <img src="{{ asset('images/hero-anime.jpg') }}"
         alt=""
         aria-hidden="true"
         class="absolute inset-0 w-full h-full object-cover object-center scale-105 pointer-events-none select-none">
    <div class="absolute inset-0 bg-gradient-to-b from-[#06243b]/65 via-[#072b45]/45 to-[#0b1520]/85 pointer-events-none"></div>

    <div class="relative z-10 flex items-center gap-3">
        <div>
            <h1 class="text-lg font-bold tracking-tight text-white drop-shadow-sm">Catat Transaksi</h1>
            <p class="text-[11px] text-sky-100/90 drop-shadow-sm">Pemasukan, pengeluaran, atau transfer saldo</p>
        </div>
    </div>
</div>

<!-- Sheet Bawah Dark Mode -->
<div class="-mt-5 relative z-10 rounded-t-[1.75rem] bg-[#0d1114] px-4 pt-5 pb-8">
    <form action="{{ route('transactions.store') }}" method="POST" class="space-y-4">
        @csrf

        <input type="hidden" name="type" id="trxType" value="{{ old('type', request('type', 'expense')) }}">

        <!-- Tab Pill Tipe Transaksi -->
        <div class="grid grid-cols-3 gap-1.5 p-1.5 rounded-2xl bg-[#181c20] border border-white/5">
            <button type="button" data-type="expense" class="type-tab py-2.5 rounded-xl text-xs font-semibold transition">
                Pengeluaran
            </button>
            <button type="button" data-type="income" class="type-tab py-2.5 rounded-xl text-xs font-semibold transition">
                Pemasukan
            </button>
            <button type="button" data-type="transfer" class="type-tab py-2.5 rounded-xl text-xs font-semibold transition">
                Transfer
            </button>
        </div>

        <!-- Card Input Nominal -->
        <div class="rounded-3xl bg-[#181c20] border border-white/5 p-5">
            <label class="block text-xs text-zinc-400 mb-2">Nominal</label>
            <div class="flex items-center gap-2 border-b border-white/10 pb-2 focus-within:border-[#00AED6] transition">
                <span class="text-lg font-semibold text-[#00AED6]">Rp</span>
                <input type="number" name="amount" value="{{ old('amount') }}" min="1" step="0.01" required placeholder="0"
                       class="w-full bg-transparent text-3xl font-bold text-white placeholder-zinc-600 focus:outline-none">
            </div>
        </div>

        <!-- Card Detail Transaksi -->
        <div class="rounded-3xl bg-[#181c20] border border-white/5 p-5 space-y-4">
            <div>
                <label class="block text-xs text-zinc-400 mb-1.5" id="walletLabel">Dari Dompet</label>
                <select name="wallet_id" required
                        class="w-full rounded-xl bg-[#0d1114] border border-white/10 px-3.5 py-3 text-sm text-white focus:outline-none focus:border-[#00AED6]">
                    @foreach($wallets as $w)
                        <option value="{{ $w->id }}" @selected(old('wallet_id') == $w->id)>
                            {{ $w->name }} — Rp {{ number_format($w->balance, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div id="toWalletWrapper" class="hidden">
                <label class="block text-xs text-zinc-400 mb-1.5">Ke Dompet Tujuan</label>
                <select name="to_wallet_id" id="toWalletSelect"
                        class="w-full rounded-xl bg-[#0d1114] border border-white/10 px-3.5 py-3 text-sm text-white focus:outline-none focus:border-[#00AED6]">
                    <option value="">-- Pilih Dompet Tujuan --</option>
                    @foreach($wallets as $w)
                        <option value="{{ $w->id }}" @selected(old('to_wallet_id') == $w->id)>{{ $w->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- KATEGORI + TOMBOL KELOLA LANGSUNG -->
            <div id="categoryWrapper">
                <div class="flex items-center justify-between mb-1.5">
                    <label class="block text-xs text-zinc-400">Kategori</label>
                    <button type="button" onclick="openCategoryModal()"
                            class="text-[11px] font-semibold text-[#00AED6] hover:text-sky-300 flex items-center gap-1">
                        <span>+ Tambah / Hapus</span>
                    </button>
                </div>
                <select name="category_id" id="categorySelect"
                        class="w-full rounded-xl bg-[#0d1114] border border-white/10 px-3.5 py-3 text-sm text-white focus:outline-none focus:border-[#00AED6]">
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" data-type="{{ $c->type }}" @selected(old('category_id', $selectedCategoryId ?? null) == $c->id)>
                            {{ $c->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs text-zinc-400 mb-1.5">Tanggal</label>
                <input type="date" name="transaction_date" value="{{ old('transaction_date', date('Y-m-d')) }}" required
                       class="w-full rounded-xl bg-[#0d1114] border border-white/10 px-3.5 py-3 text-sm text-white focus:outline-none focus:border-[#00AED6] [color-scheme:dark]">
            </div>

            <div>
                <label class="block text-xs text-zinc-400 mb-1.5">Keterangan (Opsional)</label>
                <textarea name="description" rows="2" placeholder="Contoh: Jajan cilok, bayar kost..."
                          class="w-full rounded-xl bg-[#0d1114] border border-white/10 px-3.5 py-3 text-sm text-white placeholder-zinc-600 focus:outline-none focus:border-[#00AED6]">{{ old('description') }}</textarea>
            </div>
        </div>

        <button type="submit" id="submitBtn"
                class="w-full rounded-2xl bg-gradient-to-r from-[#00AED6] to-[#0284c7] py-3.5 text-sm font-semibold text-white shadow-lg shadow-sky-500/20 hover:opacity-95 active:scale-[0.98] transition">
            Simpan Transaksi
        </button>
    </form>
</div>

<!-- MODAL BOTTOM-SHEET KELOLA KATEGORI -->
<div id="categoryModal" class="fixed inset-0 z-50 hidden items-end justify-center bg-black/70 backdrop-blur-sm">
    <div class="w-full max-w-md rounded-t-[1.75rem] bg-[#181c20] border-t border-white/10 p-5 space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-base font-bold text-white" id="modalTitle">Kelola Kategori</h3>
                <p class="text-[11px] text-zinc-400">Tambah atau hapus tanpa keluar dari form ini</p>
            </div>
            <button type="button" onclick="closeCategoryModal()"
                    class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-zinc-300 hover:text-white">
                ×
            </button>
        </div>

        <!-- Form Tambah Kategori Cepat -->
        <div class="flex items-center gap-2">
            <input type="text" id="newCategoryName" placeholder="Nama kategori baru..."
                   class="flex-1 rounded-xl bg-[#0d1114] border border-white/10 px-3.5 py-2.5 text-sm text-white placeholder-zinc-600 focus:outline-none focus:border-[#00AED6]">
            <button type="button" id="addCategoryBtn" onclick="addCategory()"
                    class="px-4 py-2.5 rounded-xl bg-[#00AED6] text-white text-xs font-semibold hover:bg-sky-500 active:scale-95 transition shrink-0">
                Tambah
            </button>
        </div>

        <!-- Daftar Kategori Aktif (Bisa Langsung Hapus) -->
        <div id="categoryList" class="max-h-56 overflow-y-auto divide-y divide-white/5 rounded-2xl bg-[#0d1114] border border-white/5">
            <!-- Diisi otomatis oleh JavaScript -->
        </div>
    </div>
</div>

<script>
    const csrfToken = '{{ csrf_token() }}';
    const trxTypeInput = document.getElementById('trxType');
    const typeTabs = document.querySelectorAll('.type-tab');
    const toWalletWrapper = document.getElementById('toWalletWrapper');
    const categoryWrapper = document.getElementById('categoryWrapper');
    const categorySelect = document.getElementById('categorySelect');
    const walletLabel = document.getElementById('walletLabel');
    const submitBtn = document.getElementById('submitBtn');

    function setActiveType(type) {
        trxTypeInput.value = type;

        typeTabs.forEach(tab => {
            const isActive = tab.dataset.type === type;
            tab.className = 'type-tab py-2.5 rounded-xl text-xs font-semibold transition ';
            if (isActive) {
                if (type === 'expense') tab.className += 'bg-rose-500/20 text-rose-300 border border-rose-500/30';
                else if (type === 'income') tab.className += 'bg-emerald-500/20 text-emerald-300 border border-emerald-500/30';
                else tab.className += 'bg-sky-500/20 text-sky-300 border border-sky-500/30';
            } else {
                tab.className += 'text-zinc-400 hover:text-white border border-transparent';
            }
        });

        if (type === 'transfer') {
            toWalletWrapper.classList.remove('hidden');
            categoryWrapper.classList.add('hidden');
            walletLabel.textContent = 'Dari Dompet Asal';
            submitBtn.textContent = 'Transfer Saldo';
        } else {
            toWalletWrapper.classList.add('hidden');
            categoryWrapper.classList.remove('hidden');
            walletLabel.textContent = type === 'income' ? 'Masuk ke Dompet' : 'Dari Dompet';
            submitBtn.textContent = type === 'income' ? 'Simpan Pemasukan' : 'Simpan Pengeluaran';
            filterCategoryOptions(type);
        }
    }

    function filterCategoryOptions(type) {
        let firstVisible = null;
        Array.from(categorySelect.options).forEach(opt => {
            const match = opt.dataset.type === type;
            opt.hidden = !match;
            if (match && !firstVisible) firstVisible = opt;
        });
        if (firstVisible && (!categorySelect.selectedOptions[0] || categorySelect.selectedOptions[0].hidden)) {
            categorySelect.value = firstVisible.value;
        }
    }

    function openCategoryModal() {
        const type = trxTypeInput.value;
        document.getElementById('modalTitle').textContent = type === 'income' ? 'Kategori Pemasukan' : 'Kategori Pengeluaran';
        renderCategoryList();
        const modal = document.getElementById('categoryModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.getElementById('newCategoryName').focus();
    }

    function closeCategoryModal() {
        const modal = document.getElementById('categoryModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function renderCategoryList() {
        const type = trxTypeInput.value;
        const listEl = document.getElementById('categoryList');
        const matchingOptions = Array.from(categorySelect.options).filter(o => o.dataset.type === type);

        if (matchingOptions.length === 0) {
            listEl.innerHTML = '<div class="p-4 text-center text-xs text-zinc-500">Belum ada kategori.</div>';
            return;
        }

        listEl.innerHTML = matchingOptions.map(opt => `
            <div class="flex items-center justify-between px-4 py-3">
                <span class="text-sm text-white">${opt.text}</span>
                <button type="button" onclick="deleteCategory(${opt.value})"
                        class="text-xs font-medium text-rose-400 hover:text-rose-300 px-2.5 py-1 rounded-lg bg-rose-500/10">
                    Hapus
                </button>
            </div>
        `).join('');
    }

    async function addCategory() {
        const input = document.getElementById('newCategoryName');
        const name = input.value.trim();
        const type = trxTypeInput.value;
        if (!name) return;

        const res = await fetch('{{ route("categories.store") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ name, type })
        });

        if (res.ok) {
            const data = await res.json();
            const cat = data.category;
            const opt = new Option(cat.name, cat.id);
            opt.dataset.type = cat.type;
            categorySelect.add(opt);
            categorySelect.value = cat.id;
            input.value = '';
            filterCategoryOptions(type);
            renderCategoryList();
        }
    }

    async function deleteCategory(id) {
        if (!confirm('Hapus kategori ini?')) return;

        const res = await fetch(`/categories/${id}`, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        });

        if (res.ok) {
            const opt = Array.from(categorySelect.options).find(o => o.value == id);
            if (opt) opt.remove();
            filterCategoryOptions(trxTypeInput.value);
            renderCategoryList();
        }
    }

    typeTabs.forEach(tab => {
        tab.addEventListener('click', () => setActiveType(tab.dataset.type));
    });

    setActiveType(trxTypeInput.value || 'expense');
</script>
@endsection
