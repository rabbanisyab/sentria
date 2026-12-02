<?php

namespace App\Http\Controllers;

use App\Exports\CashFlowReportExport;
use App\Models\Account;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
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

        /*
        |--------------------------------------------------------------------------
        | 1. Ambil transaksi pemasukan dan pengeluaran
        |--------------------------------------------------------------------------
        */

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

        $transactions = $query
            ->orderBy('transaction_date')
            ->orderBy('created_at')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 2. Ambil biaya admin dari transaksi transfer
        |--------------------------------------------------------------------------
        */

        $transferQuery = Transaction::with([
            'fromAccount',
            'toAccount',
        ])
            ->where('user_id', auth()->id())
            ->where('type', 'transfer')
            ->where('admin_fee', '>', 0)
            ->whereBetween('transaction_date', [$startDate, $endDate]);

        if ($accountId) {
            $transferQuery->whereHas('fromAccount', function ($accountQuery) use ($accountId) {
                $accountQuery
                    ->where('id', $accountId)
                    ->where('user_id', auth()->id());
            });
        }

        $transfers = $transferQuery
            ->orderBy('transaction_date')
            ->orderBy('created_at')
            ->get();

        $adminFees = $transfers->map(function ($transfer) {
            $feeTransaction = clone $transfer;

            $fromAccountName = $transfer->fromAccount?->name ?? 'Akun';
            $toAccountName = $transfer->toAccount?->name ?? 'Akun tujuan';

            $feeTransaction->setAttribute('amount', $transfer->admin_fee);

            $feeTransaction->setAttribute(
                'description',
                "Biaya admin transfer ({$fromAccountName} ke {$toAccountName})"
            );

            $feeTransaction->setAttribute('type', 'expense');
            $feeTransaction->setAttribute('is_admin_fee', true);

            $feeTransaction->setRelation(
                'account',
                $transfer->fromAccount
            );

            $feeTransaction->setRelation(
                'category',
                (object) [
                    'name' => 'Biaya Admin',
                ]
            );

            return $feeTransaction;
        });

        /*
        |--------------------------------------------------------------------------
        | 3. Gabungkan seluruh transaksi laporan
        |--------------------------------------------------------------------------
        */

        $allTransactions = $transactions
            ->concat($adminFees)
            ->sortBy(function ($transaction) {
                return Carbon::parse($transaction->transaction_date)->timestamp;
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | 4. Hitung ringkasan arus kas
        |--------------------------------------------------------------------------
        */

        $totalIncome = $allTransactions
            ->where('type', 'income')
            ->sum('amount');

        $totalExpense = $allTransactions
            ->where('type', 'expense')
            ->sum('amount');

        $netCashFlow = $totalIncome - $totalExpense;

        $totalTransactions = $allTransactions->count();

        /*
        |--------------------------------------------------------------------------
        | 5. Kelompokkan transaksi berdasarkan tanggal
        |--------------------------------------------------------------------------
        */

        $incomeByDate = $allTransactions
            ->where('type', 'income')
            ->groupBy(function ($transaction) {
                return Carbon::parse($transaction->transaction_date)->toDateString();
            })
            ->map(fn ($items) => $items->sum('amount'));

        $expenseByDate = $allTransactions
            ->where('type', 'expense')
            ->groupBy(function ($transaction) {
                return Carbon::parse($transaction->transaction_date)->toDateString();
            })
            ->map(fn ($items) => $items->sum('amount'));

        /*
        |--------------------------------------------------------------------------
        | 6. Siapkan data grafik
        |--------------------------------------------------------------------------
        */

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
                ->groupBy(function ($transaction) {
                    return Carbon::parse($transaction->transaction_date)->format('Y-m');
                })
                ->map(fn ($items) => $items->sum('amount'));

            $monthlyExpense = $allTransactions
                ->where('type', 'expense')
                ->groupBy(function ($transaction) {
                    return Carbon::parse($transaction->transaction_date)->format('Y-m');
                })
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

    /**
     * Halaman laporan arus kas.
     */
    public function index(Request $request)
    {
        $report = $this->getReportData($request);

        $perPage = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();

        $currentItems = $report['allTransactions']
            ->sortByDesc(function ($transaction) {
                return Carbon::parse($transaction->transaction_date)->timestamp;
            })
            ->values()
            ->forPage($currentPage, $perPage)
            ->values();

        $transactions = new LengthAwarePaginator(
            $currentItems,
            $report['allTransactions']->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        $accounts = Account::where('user_id', auth()->id())
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('reports.cash-flow', array_merge($report, [
            'transactions' => $transactions,
            'accounts' => $accounts,
        ]));
    }

    /**
     * Download laporan arus kas dalam format Excel.
     */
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

    /**
     * Download laporan arus kas dalam format PDF.
     */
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
