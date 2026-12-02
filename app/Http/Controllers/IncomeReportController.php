<?php

namespace App\Http\Controllers;

use App\Exports\IncomeReportExport;
use App\Models\Account;
use App\Models\Category;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class IncomeReportController extends Controller
{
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

        $query = Transaction::with(['category', 'account'])
            ->where('user_id', auth()->id())
            ->where('type', 'income')
            ->whereBetween('transaction_date', [$startDate, $endDate]);

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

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

        $totalIncome = $allTransactions->sum('amount');
        $totalTransactions = $allTransactions->count();

        $averageIncome = $totalTransactions > 0
            ? $totalIncome / $totalTransactions
            : 0;

        $incomeByCategory = $allTransactions
            ->groupBy(function ($transaction) {
                return $transaction->category_id ?? 'uncategorized';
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

        $incomeByDate = $allTransactions
            ->groupBy(function ($transaction) {
                return Carbon::parse($transaction->transaction_date)->toDateString();
            })
            ->map(fn ($items) => $items->sum('amount'));

        $chartLabels = [];
        $chartData = [];

        $start = Carbon::parse($startDate);
        $end = Carbon::parse($endDate);
        $dayCount = $start->diffInDays($end) + 1;

        if ($dayCount <= 62) {
            foreach ($start->copy()->daysUntil($end->copy()->addDay()) as $date) {
                $dateString = $date->toDateString();

                $chartLabels[] = $date->translatedFormat('d M');
                $chartData[] = (float) ($incomeByDate[$dateString] ?? 0);
            }
        } else {
            $monthlyIncome = $allTransactions
                ->groupBy(fn ($transaction) => Carbon::parse($transaction->transaction_date)->format('Y-m'))
                ->map(fn ($items) => $items->sum('amount'));

            foreach ($start->copy()->startOfMonth()->monthsUntil(
                $end->copy()->startOfMonth()->addMonth()
            ) as $month) {
                $monthKey = $month->format('Y-m');

                $chartLabels[] = $month->translatedFormat('M Y');
                $chartData[] = (float) ($monthlyIncome[$monthKey] ?? 0);
            }
        }

        return [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'categoryId' => $categoryId,
            'accountId' => $accountId,
            'totalIncome' => $totalIncome,
            'totalTransactions' => $totalTransactions,
            'averageIncome' => $averageIncome,
            'incomeByCategory' => $incomeByCategory,
            'chartLabels' => $chartLabels,
            'chartData' => $chartData,
            'allTransactions' => $allTransactions,
        ];
    }

    public function index(Request $request)
    {
        $report = $this->getReportData($request);

        $transactions = Transaction::with(['category', 'account'])
            ->where('user_id', auth()->id())
            ->where('type', 'income')
            ->whereBetween('transaction_date', [
                $report['startDate'],
                $report['endDate'],
            ])
            ->when($report['categoryId'], function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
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

        $categories = Category::orderBy('name')->get();

        $accounts = Account::where('user_id', auth()->id())
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('reports.income', array_merge($report, [
            'transactions' => $transactions,
            'categories' => $categories,
            'accounts' => $accounts,
        ]));
    }

    public function exportExcel(Request $request)
    {
        $report = $this->getReportData($request);

        $filename = 'Laporan-Pemasukan-'
            . $report['startDate'] . '-'
            . $report['endDate'] . '.xlsx';

        return Excel::download(
            new IncomeReportExport($report['allTransactions']),
            $filename
        );
    }

    public function exportPdf(Request $request)
    {
        $report = $this->getReportData($request);

        $pdf = Pdf::loadView('reports.pdf.income', $report)
            ->setPaper('a4', 'landscape');

        $filename = 'Laporan-Pemasukan-'
            . $report['startDate'] . '-'
            . $report['endDate'] . '.pdf';

        return $pdf->download($filename);
    }
}
