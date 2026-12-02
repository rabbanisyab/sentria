<?php

namespace App\Http\Controllers;

use App\Exports\CashFlowReportExport;
use App\Models\Account;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class CashFlowReportController extends Controller
{
    private function getReportData(Request $request)
    {
        Carbon::setLocale('id');

        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'account_id' => ['nullable', 'integer'],
        ]);

        $startDate = $validated['start_date']
            ?? now()->startOfMonth()->toDateString();

        $endDate = $validated['end_date']
            ?? now()->endOfMonth()->toDateString();

        $accountId = $validated['account_id'] ?? null;

        $query = Transaction::with(['category', 'account'])
            ->where('user_id', auth()->id())
            ->whereIn('type', ['income', 'expense'])
            ->whereBetween('transaction_date', [$startDate, $endDate]);

        if ($accountId) {
            $query->whereHas('account', function ($accountQuery) use ($accountId) {
                $accountQuery
                    ->where('id', $accountId)
                    ->where('user_id', auth()->id());
            });
        }

        $allTransactions = (clone $query)
            ->orderBy('transaction_date')
            ->orderBy('created_at')
            ->get();

        $totalIncome = $allTransactions
            ->where('type', 'income')
            ->sum('amount');

        $totalExpense = $allTransactions
            ->where('type', 'expense')
            ->sum('amount');

        $netCashFlow = $totalIncome - $totalExpense;

        $totalTransactions = $allTransactions->count();

        $incomeByDate = $allTransactions
            ->where('type', 'income')
            ->groupBy(fn ($transaction) => Carbon::parse($transaction->transaction_date)->toDateString())
            ->map(fn ($items) => $items->sum('amount'));

        $expenseByDate = $allTransactions
            ->where('type', 'expense')
            ->groupBy(fn ($transaction) => Carbon::parse($transaction->transaction_date)->toDateString())
            ->map(fn ($items) => $items->sum('amount'));

        $chartLabels = [];
        $incomeChartData = [];
        $expenseChartData = [];

        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        $dayCount = $start->diffInDays($end) + 1;

        if ($dayCount <= 62) {
            foreach ($start->copy()->daysUntil($end->copy()->addDay()) as $date) {
                $dateString = $date->toDateString();

                $chartLabels[] = $date->translatedFormat('d M');
                $incomeChartData[] = (float) ($incomeByDate[$dateString] ?? 0);
                $expenseChartData[] = (float) ($expenseByDate[$dateString] ?? 0);
            }
        } else {
            $monthlyIncome = $allTransactions
                ->where('type', 'income')
                ->groupBy(fn ($transaction) => Carbon::parse($transaction->transaction_date)->format('Y-m'))
                ->map(fn ($items) => $items->sum('amount'));

            $monthlyExpense = $allTransactions
                ->where('type', 'expense')
                ->groupBy(fn ($transaction) => Carbon::parse($transaction->transaction_date)->format('Y-m'))
                ->map(fn ($items) => $items->sum('amount'));

            foreach ($start->copy()->startOfMonth()->monthsUntil(
                $end->copy()->startOfMonth()->addMonth()
            ) as $month) {
                $monthKey = $month->format('Y-m');

                $chartLabels[] = $month->translatedFormat('M Y');
                $incomeChartData[] = (float) ($monthlyIncome[$monthKey] ?? 0);
                $expenseChartData[] = (float) ($monthlyExpense[$monthKey] ?? 0);
            }
        }

        return [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'accountId' => $accountId,
            'totalIncome' => $totalIncome,
            'totalExpense' => $totalExpense,
            'netCashFlow' => $netCashFlow,
            'totalTransactions' => $totalTransactions,
            'chartLabels' => $chartLabels,
            'incomeChartData' => $incomeChartData,
            'expenseChartData' => $expenseChartData,
            'allTransactions' => $allTransactions,
        ];
    }

    public function index(Request $request)
    {
        $report = $this->getReportData($request);

        $transactions = Transaction::with(['category', 'account'])
            ->where('user_id', auth()->id())
            ->whereIn('type', ['income', 'expense'])
            ->whereBetween('transaction_date', [
                $report['startDate'],
                $report['endDate'],
            ])
            ->when($report['accountId'], function ($query, $accountId) {
                $query->whereHas('account', function ($accountQuery) use ($accountId) {
                    $accountQuery
                        ->where('id', $accountId)
                        ->where('user_id', auth()->id());
                });
            })
            ->orderByDesc('transaction_date')
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $accounts = Account::where('user_id', auth()->id())
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('reports.cash-flow', array_merge($report, [
            'transactions' => $transactions,
            'accounts' => $accounts,
        ]));
    }

    public function exportExcel(Request $request)
    {
        $report = $this->getReportData($request);

        $filename = 'Laporan-Arus-Kas-'
            . $report['startDate'] . '-'
            . $report['endDate'] . '.xlsx';

        return Excel::download(
            new CashFlowReportExport($report['allTransactions']),
            $filename
        );
    }

    public function exportPdf(Request $request)
    {
        $report = $this->getReportData($request);

        $pdf = Pdf::loadView('reports.pdf.cash-flow', $report)
            ->setPaper('a4', 'landscape');

        $filename = 'Laporan-Arus-Kas-'
            . $report['startDate'] . '-'
            . $report['endDate'] . '.pdf';

        return $pdf->download($filename);
    }
}
