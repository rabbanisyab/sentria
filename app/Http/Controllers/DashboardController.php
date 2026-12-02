<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\Transaction;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        Carbon::setLocale('id');

        $now = Carbon::now();
        $userId = auth()->id();

        // Accounts
        $accounts = Account::where('user_id', $userId)->get();

        $totalAssets = $accounts->sum('balance');

        // Income bulan ini
        $income = Transaction::where('user_id', $userId)
            ->where('type', 'income')
            ->whereMonth('transaction_date', $now->month)
            ->whereYear('transaction_date', $now->year)
            ->sum('amount');

        // Expense bulan ini
        $expense = Transaction::where('user_id', $userId)
            ->where('type', 'expense')
            ->whereMonth('transaction_date', $now->month)
            ->whereYear('transaction_date', $now->year)
            ->sum('amount');

        // Expense berdasarkan kategori
        $expenseByCategory = Transaction::selectRaw('
                category_id,
                SUM(amount) as total
            ')
            ->with('category')
            ->where('user_id', $userId)
            ->where('type', 'expense')
            ->whereMonth('transaction_date', $now->month)
            ->whereYear('transaction_date', $now->year)
            ->groupBy('category_id')
            ->orderByDesc('total')
            ->get();

        $topCategory = $expenseByCategory->first();

        // Cash flow per lima hari
        $cashFlowRows = Transaction::selectRaw('
                DAY(transaction_date) as day,
                type,
                SUM(amount) as total
            ')
            ->where('user_id', $userId)
            ->whereIn('type', ['income', 'expense'])
            ->whereMonth('transaction_date', $now->month)
            ->whereYear('transaction_date', $now->year)
            ->groupBy('day', 'type')
            ->orderBy('day')
            ->get();

        $cashFlowLabels = [];
        $cashFlowIncome = [];
        $cashFlowExpense = [];

        $daysInMonth = $now->daysInMonth;
        $periodCount = (int) ceil($daysInMonth / 5);

        for ($period = 0; $period < $periodCount; $period++) {
            $startDay = ($period * 5) + 1;
            $endDay = min($startDay + 4, $daysInMonth);

            $cashFlowLabels[] = $startDay . '–' . $endDay;

            $periodRows = $cashFlowRows->filter(function ($row) use ($startDay, $endDay) {
                return $row->day >= $startDay && $row->day <= $endDay;
            });

            $cashFlowIncome[] = (float) $periodRows
                ->where('type', 'income')
                ->sum('total');

            $cashFlowExpense[] = (float) $periodRows
                ->where('type', 'expense')
                ->sum('total');
        }

        // Data diagram pengeluaran
        $expenseChartLabels = $expenseByCategory->map(function ($item) {
            return $item->category?->name ?? 'Uncategorized';
        })->values();

        $expenseChartData = $expenseByCategory
            ->pluck('total')
            ->map(fn ($total) => (float) $total)
            ->values();

        // Komposisi aset berdasarkan jenis akun
        $accountTypeNames = [
            'bank' => 'Bank',
            'ewallet' => 'E-Wallet',
            'electronic_card' => 'Electronic Card',
            'cash' => 'Cash',
        ];

        $assetGroups = $accounts
            ->groupBy('type')
            ->map(fn ($group) => (float) $group->sum('balance'))
            ->filter(fn ($balance) => $balance > 0);

        $assetChartLabels = $assetGroups->keys()
            ->map(fn ($type) => $accountTypeNames[$type] ?? ucfirst(str_replace('_', ' ', $type)))
            ->values();

        $assetChartData = $assetGroups->values();

        // Transaksi terbaru
        $recentTransactions = Transaction::with([
                'account',
                'category',
                'fromAccount',
                'toAccount'
            ])
            ->where('user_id', $userId)
            ->latest()
            ->take(3)
            ->get();

        return view('dashboard', compact(
            'accounts',
            'totalAssets',
            'income',
            'expense',
            'recentTransactions',
            'expenseByCategory',
            'topCategory',
            'cashFlowLabels',
            'cashFlowIncome',
            'cashFlowExpense',
            'expenseChartLabels',
            'expenseChartData',
            'assetChartLabels',
            'assetChartData',
            'now'
        ));
    }
}
