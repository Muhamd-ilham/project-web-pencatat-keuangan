<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Wallet;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
        public function index(Request $request)
    {
        $userId = auth()->id();

        // Default bulan ini (format: YYYY-MM, contoh: 2026-12)
        $month = $request->input('month', now()->format('Y-m'));
        $parsedDate = \Carbon\Carbon::createFromFormat('Y-m', $month);

        $query = Transaction::with(['wallet', 'toWallet', 'category'])
            ->where('user_id', $userId)
            ->whereYear('transaction_date', $parsedDate->year)
            ->whereMonth('transaction_date', $parsedDate->month)
            ->latest('transaction_date')
            ->latest('id');

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('wallet_id')) {
            $query->where('wallet_id', $request->wallet_id);
        }

        // Hitung ringkasan khusus bulan yang dipilih (sebelum pagination)
        $summaryQuery = Transaction::where('user_id', $userId)
            ->whereYear('transaction_date', $parsedDate->year)
            ->whereMonth('transaction_date', $parsedDate->month);

        if ($request->filled('wallet_id')) {
            $summaryQuery->where('wallet_id', $request->wallet_id);
        }

        $totalIncome = (clone $summaryQuery)->where('type', 'income')->sum('amount');
        $totalExpense = (clone $summaryQuery)->where('type', 'expense')->sum('amount');
        $netCashflow = $totalIncome - $totalExpense;

        $transactions = $query->paginate(20)->withQueryString();
        $wallets = Wallet::where('user_id', $userId)->where('is_active', true)->get();
        $categories = Category::where('user_id', $userId)->orderBy('name')->get();

        return view('transactions.index', compact(
            'transactions',
            'wallets',
            'categories',
            'month',
            'totalIncome',
            'totalExpense',
            'netCashflow'
        ));
    }


    public function create()
    {
        $userId = auth()->id();
        $wallets = Wallet::where('user_id', $userId)->where('is_active', true)->get();
        $categories = Category::where('user_id', $userId)->orderBy('name')->get();
        return view('transactions.create', compact('wallets', 'categories'));
    }

        public function store(Request $request)
    {
        $userId = auth()->id();

        $validated = $request->validate([
            'type' => 'required|in:income,expense,transfer',
            'wallet_id' => 'required|exists:wallets,id',
            'to_wallet_id' => 'nullable|required_if:type,transfer|different:wallet_id|exists:wallets,id',
            'category_id' => 'nullable|required_unless:type,transfer|exists:categories,id',
            'amount' => 'required|numeric|min:1',
            'transaction_date' => 'required|date',
            'description' => 'nullable|string|max:500',
        ]);

        // Pastikan dompet asal milik user yang sedang login
        $wallet = Wallet::where('user_id', $userId)->findOrFail($validated['wallet_id']);

        // Cek saldo cukup untuk Pengeluaran & Transfer
        if (in_array($validated['type'], ['expense', 'transfer']) && $validated['amount'] > $wallet->balance) {
            return back()
                ->withInput()
                ->withErrors([
                    'amount' => 'Saldo ' . $wallet->name . ' tidak mencukupi! Saldo saat ini: Rp ' . number_format($wallet->balance, 0, ',', '.'),
                ]);
        }

        if ($validated['type'] === 'transfer') {
            Wallet::where('user_id', $userId)->findOrFail($validated['to_wallet_id']);
        } else {
            Category::where('user_id', $userId)->findOrFail($validated['category_id']);
        }

        $validated['user_id'] = $userId;

        DB::transaction(function () use ($validated, $wallet) {
            Transaction::create($validated);

            if ($validated['type'] === 'income') {
                $wallet->increment('balance', $validated['amount']);
            } elseif ($validated['type'] === 'expense') {
                $wallet->decrement('balance', $validated['amount']);
            } elseif ($validated['type'] === 'transfer') {
                $wallet->decrement('balance', $validated['amount']);
                $toWallet = Wallet::where('user_id', $validated['user_id'])->findOrFail($validated['to_wallet_id']);
                $toWallet->increment('balance', $validated['amount']);
            }
        });

        return redirect()->route('transactions.index')->with('success', 'Transaksi berhasil dicatat.');
    }


    public function destroy(Transaction $transaction)
    {
        abort_if($transaction->user_id !== auth()->id(), 403);

        DB::transaction(function () use ($transaction) {
            $wallet = Wallet::where('user_id', auth()->id())->findOrFail($transaction->wallet_id);

            if ($transaction->type === 'income') {
                $wallet->decrement('balance', $transaction->amount);
            } elseif ($transaction->type === 'expense') {
                $wallet->increment('balance', $transaction->amount);
            } elseif ($transaction->type === 'transfer') {
                $wallet->increment('balance', $transaction->amount);
                if ($transaction->to_wallet_id) {
                    $toWallet = Wallet::where('user_id', auth()->id())->findOrFail($transaction->to_wallet_id);
                    $toWallet->decrement('balance', $transaction->amount);
                }
            }

            $transaction->delete();
        });

        return back()->with('success', 'Transaksi dihapus dan saldo telah dikembalikan.');
    }
}
