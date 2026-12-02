<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class IncomeReportExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected Collection $transactions;

    public function __construct(Collection $transactions)
    {
        $this->transactions = $transactions;
    }

    public function collection()
    {
        return $this->transactions;
    }

    public function headings(): array
    {
        return [
            'Tanggal',
            'Keterangan',
            'Kategori',
            'Akun',
            'Nominal Pemasukan',
        ];
    }

    public function map($transaction): array
    {
        return [
            \Carbon\Carbon::parse($transaction->transaction_date)
                ->translatedFormat('d F Y'),
            $transaction->description ?: 'Pemasukan',
            $transaction->category->name ?? 'Tanpa Kategori',
            $transaction->account->name ?? '-',
            (float) $transaction->amount,
        ];
    }
}
