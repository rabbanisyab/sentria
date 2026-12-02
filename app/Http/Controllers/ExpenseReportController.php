<?php

namespace App\Http\Controllers;

use App\Exports\ExpenseReportExport;
use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Maatwebsite\Excel\Facades\Excel;

class ExpenseReportController extends Controller
{
    /**
     * Menyiapkan filter dan data laporan pengeluaran.
     */
    private function getReportData(Request $request)
    {
        Carbon::setLocale('id');

        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'account_id' => ['nullable', 'integer'],
        ]);

        $startDate = $validated['start_date']
            ?? now()->startOfMonth()->toDateString();

        $endDate = $validated['end_date']
            ?? now()->endOfMonth()->toDateString();

        $categoryId = $validated['category_id'] ?? null;
        $accountId = $validated['account_id'] ?? null;

        /*
        |--------------------------------------------------------------------------
        | 1. Transaksi pengeluaran biasa
        |--------------------------------------------------------------------------
        */

        $expenseQuery = Transaction::with(['category', 'account'])
            ->where('user_id', auth()->id())
            ->where('type', 'expense')
            ->whereBetween('transaction_date', [$startDate, $endDate]);

        if ($categoryId) {
            $expenseQuery->where('category_id', $categoryId);
        }

        if ($accountId) {
            $expenseQuery->whereHas('account', function ($query) use ($accountId) {
                $query
                    ->where('id', $accountId)
                    ->where('user_id', auth()->id());
            });
        }

        $expenses = $expenseQuery
            ->orderBy('transaction_date')
            ->orderBy('created_at')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | 2. Biaya admin dari transaksi transfer
        |--------------------------------------------------------------------------
        | Biaya admin dihitung sebagai pengeluaran tersendiri.
        | Nominal transfer utama tidak ikut dihitung.
        */

        $adminFees = collect();

        // Biaya admin ditampilkan ketika filter kategori tidak dipilih.
        if (!$categoryId) {
            $transferQuery = Transaction::with([
                'fromAccount',
                'toAccount',
            ])
                ->where('user_id', auth()->id())
                ->where('type', 'transfer')
                ->where('admin_fee', '>', 0)
                ->whereBetween('transaction_date', [$startDate, $endDate]);

            if ($accountId) {
                $transferQuery->whereHas('fromAccount', function ($query) use ($accountId) {
                    $query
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

                // Ubah nominal menjadi biaya admin, bukan nominal transfer.
                $feeTransaction->setAttribute('amount', $transfer->admin_fee);

                $feeTransaction->setAttribute(
                    'description',
                    "Biaya admin transfer ({$fromAccountName} ke {$toAccountName})"
                );

                $feeTransaction->setAttribute('type', 'expense');
                $feeTransaction->setAttribute('is_admin_fee', true);

                // Akun yang menanggung biaya admin adalah akun sumber.
                $feeTransaction->setRelation(
                    'account',
                    $transfer->fromAccount
                );

                // Kategori khusus untuk tampilan laporan.
                $feeTransaction->setRelation(
                    'category',
                    (object) [
                        'name' => 'Biaya Admin Transfer',
                    ]
                );

                return $feeTransaction;
            });
        }

        /*
        |--------------------------------------------------------------------------
        | 3. Gabungkan pengeluaran biasa dan biaya admin
        |--------------------------------------------------------------------------
        */

        $allTransactions = $expenses
            ->concat($adminFees)
            ->sortBy(function ($transaction) {
                return Carbon::parse($transaction->transaction_date)
                    ->timestamp;
            })
            ->values();

        /*
        |--------------------------------------------------------------------------
        | 4. Ringkasan pengeluaran
        |--------------------------------------------------------------------------
        */

        $totalExpense = $allTransactions->sum('amount');
        $totalTransactions = $allTransactions->count();

        $averageExpense = $totalTransactions > 0
            ? $totalExpense / $totalTransactions
            : 0;

        /*
        |--------------------------------------------------------------------------
        | 5. Pengeluaran berdasarkan kategori
        |--------------------------------------------------------------------------
        */

        $expenseByCategory = $allTransactions
            ->groupBy(function ($transaction) {
                return $transaction->is_admin_fee ?? false
                    ? 'admin_fee'
                    : ($transaction->category_id ?? 'uncategorized');
            })
            ->map(function ($items) {
                return [
                    'name' => $items->first()->category->name
                        ?? 'Tanpa Kategori',
                    'total' => $items->sum('amount'),
                    'count' => $items->count(),
                ];
            })
            ->sortByDesc('total')
            ->values();

        /*
        |--------------------------------------------------------------------------
        | 6. Data grafik berdasarkan tanggal
        |--------------------------------------------------------------------------
        */

        $expenseByDate = $allTransactions
            ->groupBy(function ($transaction) {
                return Carbon::parse(
                    $transaction->transaction_date
                )->toDateString();
            })
            ->map(function ($items) {
                return $items->sum('amount');
            });

        $chartLabels = [];
        $chartData = [];

        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        $dayCount = $start->diffInDays($end) + 1;

        if ($dayCount <= 62) {
            foreach ($start->copy()->daysUntil($end->copy()->addDay()) as $date) {
                $dateString = $date->toDateString();

                $chartLabels[] = $date->translatedFormat('d M');
                $chartData[] = (float) ($expenseByDate[$dateString] ?? 0);
            }
        } else {
            $monthlyExpenses = $allTransactions
                ->groupBy(function ($transaction) {
                    return Carbon::parse($transaction->transaction_date)
                        ->format('Y-m');
                })
                ->map(fn ($items) => $items->sum('amount'));

            foreach ($start->copy()->startOfMonth()->monthsUntil(
                $end->copy()->startOfMonth()->addMonth()
            ) as $month) {
                $monthKey = $month->format('Y-m');

                $chartLabels[] = $month->translatedFormat('M Y');
                $chartData[] = (float) ($monthlyExpenses[$monthKey] ?? 0);
            }
        }

        return [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'categoryId' => $categoryId,
            'accountId' => $accountId,
            'totalExpense' => $totalExpense,
            'totalTransactions' => $totalTransactions,
            'averageExpense' => $averageExpense,
            'expenseByCategory' => $expenseByCategory,
            'chartLabels' => $chartLabels,
            'chartData' => $chartData,
            'allTransactions' => $allTransactions,
        ];
    }

    /**
     * Halaman laporan pengeluaran.
     */
    public function index(Request $request)
    {
        $report = $this->getReportData($request);

        // Pagination dari gabungan pengeluaran dan biaya admin.
        $perPage = 10;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();

        $currentItems = $report['allTransactions']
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

        $categories = Category::orderBy('name')->get();

        $accounts = Account::where('user_id', auth()->id())
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('reports.expenses', array_merge($report, [
            'transactions' => $transactions,
            'categories' => $categories,
            'accounts' => $accounts,
        ]));
    }

    /**
     * Download laporan pengeluaran dalam format Excel.
     */
    public function exportExcel(Request $request)
    {
        $report = $this->getReportData($request);

        $filename = 'Laporan-Pengeluaran-'
            . $report['startDate'] . '-'
            . $report['endDate'] . '.xlsx';

        return Excel::download(
            new ExpenseReportExport($report['allTransactions']),
            $filename
        );
    }

    /**
     * Download laporan pengeluaran dalam format PDF.
     */
    public function exportPdf(Request $request)
    {
        $report = $this->getReportData($request);

        $pdf = Pdf::loadView('reports.pdf.expenses', $report)
            ->setPaper('a4', 'landscape');

        $filename = 'Laporan-Pengeluaran-'
            . $report['startDate'] . '-'
            . $report['endDate'] . '.pdf';

        return $pdf->download($filename);
    }
}
