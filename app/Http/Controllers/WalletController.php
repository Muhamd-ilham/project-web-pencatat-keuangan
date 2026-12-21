<?php

namespace App\Http\Controllers;

use App\Models\Wallet;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function index()
    {
        $wallets = Wallet::where('user_id', auth()->id())->latest()->get();
        $totalBalance = $wallets->where('is_active', true)->sum('balance');
        return view('wallets.index', compact('wallets', 'totalBalance'));
    }

    public function create()
    {
        return view('wallets.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:cash,bank,ewallet,investment',
            'balance' => 'required|numeric|min:0',
            'account_number' => 'nullable|string|max:50',
        ]);

        $validated['user_id'] = auth()->id();
        Wallet::create($validated);

        return redirect()->route('wallets.index')->with('success', 'Dompet berhasil ditambahkan.');
    }

    public function edit(Wallet $wallet)
    {
        abort_if($wallet->user_id !== auth()->id(), 403);
        return view('wallets.edit', compact('wallet'));
    }

    public function update(Request $request, Wallet $wallet)
    {
        abort_if($wallet->user_id !== auth()->id(), 403);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:cash,bank,ewallet,investment',
            'balance' => 'required|numeric',
            'account_number' => 'nullable|string|max:50',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $wallet->update($validated);

        return redirect()->route('wallets.index')->with('success', 'Dompet berhasil diperbarui.');
    }

    public function destroy(Wallet $wallet)
    {
        abort_if($wallet->user_id !== auth()->id(), 403);
        $wallet->delete();
        return redirect()->route('wallets.index')->with('success', 'Dompet berhasil dihapus.');
    }
}
