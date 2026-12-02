<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Arus Kas Sentria</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #26345C;
            font-size: 10px;
        }

        .header {
            border-bottom: 3px solid #526FE5;
            padding-bottom: 14px;
            margin-bottom: 18px;
        }

        .brand {
            color: #526FE5;
            font-size: 22px;
            font-weight: bold;
        }

        .subtitle {
            color: #8791AD;
            margin-top: 5px;
        }

        .period {
            margin-top: 12px;
            font-size: 11px;
        }

        .summary {
            width: 100%;
            margin-bottom: 20px;
        }

        .summary td {
            width: 33.33%;
            padding: 12px;
            background: #F5F6FF;
            border: 1px solid #E5E9FA;
        }

        .summary-label {
            color: #8791AD;
            font-size: 9px;
        }

        .summary-value {
            margin-top: 7px;
            font-size: 16px;
            font-weight: bold;
        }

        .income {
            color: #21966B;
        }

        .expense {
            color: #D65B7A;
        }

        .net {
            color: #526FE5;
        }

        h3 {
            margin-bottom: 10px;
            color: #26345C;
        }

        table.transactions {
            width: 100%;
            border-collapse: collapse;
        }

        .transactions th {
            background: #526FE5;
            color: white;
            padding: 9px 7px;
            text-align: left;
        }

        .transactions td {
            border-bottom: 1px solid #E9ECF5;
            padding: 8px 7px;
        }

        .amount {
            text-align: right;
            font-weight: bold;
            white-space: nowrap;
        }

        .total-row td {
            background: #F0F2FC;
            font-weight: bold;
        }

        .footer {
            margin-top: 20px;
            color: #9AA4BD;
            font-size: 8px;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="brand">SENTRIA</div>
        <div class="subtitle">Personal Finance Report · Cash Flow Report</div>

        <div class="period">
            Periode:
            {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d F Y') }}
            –
            {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d F Y') }}
        </div>
    </div>

    <table class="summary">
        <tr>
            <td>
                <div class="summary-label">Total Pemasukan</div>
                <div class="summary-value income">
                    Rp {{ number_format($totalIncome, 0, ',', '.') }}
                </div>
            </td>
            <td>
                <div class="summary-label">Total Pengeluaran</div>
                <div class="summary-value expense">
                    Rp {{ number_format($totalExpense, 0, ',', '.') }}
                </div>
            </td>
            <td>
                <div class="summary-label">Arus Kas Bersih</div>
                <div class="summary-value net">
                    {{ $netCashFlow < 0 ? '- ' : '+ ' }}Rp {{ number_format(abs($netCashFlow), 0, ',', '.') }}
                </div>
            </td>
        </tr>
    </table>

    <h3>Rincian Transaksi</h3>

    <table class="transactions">
        <thead>
            <tr>
                <th style="width: 13%;">Tanggal</th>
                <th style="width: 15%;">Jenis</th>
                <th style="width: 25%;">Keterangan</th>
                <th style="width: 18%;">Kategori</th>
                <th style="width: 14%;">Akun</th>
                <th style="width: 15%; text-align: right;">Nominal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($allTransactions as $transaction)
                <tr>
                    <td>
                        {{ \Carbon\Carbon::parse($transaction->transaction_date)->translatedFormat('d M Y') }}
                    </td>
                    <td class="{{ $transaction->type === 'income' ? 'income' : 'expense' }}">
                        {{ $transaction->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }}
                    </td>
                    <td>{{ $transaction->description ?: ucfirst($transaction->type) }}</td>
                    <td>{{ $transaction->category->name ?? 'Tanpa Kategori' }}</td>
                    <td>{{ $transaction->account->name ?? '-' }}</td>
                    <td class="amount {{ $transaction->type === 'income' ? 'income' : 'expense' }}">
                        {{ $transaction->type === 'income' ? '+' : '-' }}
                        Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 20px;">
                        Tidak ada transaksi pada periode ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dibuat melalui Sentria · {{ now()->translatedFormat('d F Y, H:i') }}
    </div>
</body>
</html>
