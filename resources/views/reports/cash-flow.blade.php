<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-[0.18em] text-[#7C8BC5]">
                    <span class="h-2 w-2 rounded-full bg-[#526FE5]"></span>
                    Sentria · Reports
                </div>
                <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-[#26345C]">
                    Cash Flow Report
                </h2>
                <p class="mt-1 text-sm text-[#8791AD]">
                    Lihat keseimbangan uang masuk dan keluar.
                </p>
            </div>

            <a href="{{ route('dashboard') }}"
               class="hidden sm:inline-flex items-center gap-2 rounded-2xl bg-white px-4 py-3 text-sm font-bold text-[#526FE5] shadow-[5px_5px_12px_#dce2f2,-5px_-5px_12px_#ffffff]">
                <i class="fa-solid fa-arrow-left"></i>
                Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-5 sm:py-7">
        <div class="mx-auto max-w-7xl space-y-5 px-4 sm:px-6 lg:px-8">

            {{-- Period banner --}}
            <section class="relative isolate overflow-hidden rounded-[28px] bg-gradient-to-br from-[#526FE5] via-[#6674E8] to-[#8565DB] px-5 py-5 text-white shadow-[0_14px_30px_rgba(82,111,229,0.20)] sm:px-7 sm:py-6">
                <div class="pointer-events-none absolute -right-8 -top-16 h-48 w-48 rounded-full border-[24px] border-white/10"></div>
                <div class="relative flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
                    <div>
                        <p class="text-sm font-semibold text-white/75">Periode laporan</p>
                        <h3 class="mt-1 text-xl font-extrabold sm:text-2xl">
                            {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }}
                            <span class="font-medium text-white/60">—</span>
                            {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}
                        </h3>
                        <p class="mt-2 text-sm text-white/80">
                            Ringkasan arus kas dari seluruh pemasukan dan pengeluaranmu.
                        </p>
                    </div>
                    <div class="flex h-16 w-16 items-center justify-center self-start rounded-[22px] border border-white/20 bg-white/15 text-3xl shadow-inner sm:h-20 sm:w-20 sm:self-center">
                        <i class="fa-solid fa-scale-balanced"></i>
                    </div>
                </div>
            </section>

            {{-- Summary --}}
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                <div class="rounded-[26px] bg-white p-5 shadow-[7px_7px_18px_#dce2f2,-7px_-7px_18px_#ffffff] sm:p-6">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-[#8791AD]">Total Pemasukan</p>
                            <h3 class="mt-3 break-words text-2xl font-extrabold text-[#21966B]">
                                Rp {{ number_format($totalIncome, 0, ',', '.') }}
                            </h3>
                            <p class="mt-2 text-xs text-[#A0A9C0]">Seluruh uang yang masuk</p>
                        </div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#DFF5ED] text-lg text-[#21966B]">
                            <i class="fa-solid fa-arrow-down"></i>
                        </div>
                    </div>
                </div>

                <div class="rounded-[26px] bg-white p-5 shadow-[7px_7px_18px_#dce2f2,-7px_-7px_18px_#ffffff] sm:p-6">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-[#8791AD]">Total Pengeluaran</p>
                            <h3 class="mt-3 break-words text-2xl font-extrabold text-[#D65B7A]">
                                Rp {{ number_format($totalExpense, 0, ',', '.') }}
                            </h3>
                            <p class="mt-2 text-xs text-[#A0A9C0]">Seluruh uang yang keluar</p>
                        </div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#FCE5EC] text-lg text-[#D65B7A]">
                            <i class="fa-solid fa-arrow-up"></i>
                        </div>
                    </div>
                </div>

                <div class="rounded-[26px] bg-white p-5 shadow-[7px_7px_18px_#dce2f2,-7px_-7px_18px_#ffffff] sm:col-span-2 sm:p-6 xl:col-span-1">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-[#8791AD]">Arus Kas Bersih</p>
                            <h3 class="mt-3 break-words text-2xl font-extrabold {{ $netCashFlow >= 0 ? 'text-[#21966B]' : 'text-[#D65B7A]' }}">
                                {{ $netCashFlow < 0 ? '- ' : '+ ' }}Rp {{ number_format(abs($netCashFlow), 0, ',', '.') }}
                            </h3>
                            <p class="mt-2 text-xs text-[#A0A9C0]">
                                {{ $netCashFlow > 0 ? 'Pemasukan lebih besar dari pengeluaran' : ($netCashFlow < 0 ? 'Pengeluaran lebih besar dari pemasukan' : 'Pemasukan dan pengeluaran seimbang') }}
                            </p>
                        </div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-[#F0EFFF] text-lg text-[#526FE5]">
                            <i class="fa-solid fa-wallet"></i>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Filters --}}
            <section class="rounded-[26px] bg-white p-5 shadow-[7px_7px_18px_#dce2f2,-7px_-7px_18px_#ffffff] sm:p-6">
                <div class="mb-4 flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-[#F0EFFF] text-[#8565DB]">
                        <i class="fa-solid fa-sliders"></i>
                    </div>
                    <div>
                        <h3 class="font-extrabold text-[#26345C]">Sesuaikan Laporan</h3>
                        <p class="text-xs text-[#9AA4BD]">Pilih periode dan akun</p>
                    </div>
                </div>

                <form method="GET" action="{{ route('reports.cash-flow') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#7D89A8]">Dari tanggal</label>
                        <input type="date" name="start_date" value="{{ $startDate }}"
                               class="w-full rounded-2xl border-0 bg-[#F5F6FF] px-3 py-3 text-sm text-[#26345C] ring-1 ring-[#E9ECFA] focus:ring-2 focus:ring-[#526FE5]">
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#7D89A8]">Sampai tanggal</label>
                        <input type="date" name="end_date" value="{{ $endDate }}"
                               class="w-full rounded-2xl border-0 bg-[#F5F6FF] px-3 py-3 text-sm text-[#26345C] ring-1 ring-[#E9ECFA] focus:ring-2 focus:ring-[#526FE5]">
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-bold text-[#7D89A8]">Akun</label>
                        <x-custom-select
                            name="account_id"
                            :selected="$accountId"
                            placeholder="Semua akun"
                            :options="collect([['value' => '', 'label' => 'Semua akun']])->merge($accounts->map(fn ($account) => [
                                'value' => $account->id,
                                'label' => $account->name,
                            ]))->values()->all()"
                        />
                    </div>

                    <div class="flex items-end gap-2">
                        <button type="submit" class="inline-flex flex-1 items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-[#526FE5] to-[#8565DB] px-4 py-3 text-sm font-bold text-white shadow-[0_7px_14px_rgba(82,111,229,0.22)]">
                            <i class="fa-solid fa-filter"></i>
                            Terapkan
                        </button>
                        <a href="{{ route('reports.cash-flow') }}" title="Reset filter"
                           class="inline-flex h-[46px] w-[46px] shrink-0 items-center justify-center rounded-2xl bg-[#F0F2FC] text-[#7886AE]">
                            <i class="fa-solid fa-rotate-left"></i>
                        </a>
                    </div>
                </form>
            </section>

            {{-- Comparison chart --}}
            <section class="rounded-[26px] bg-white p-5 shadow-[7px_7px_18px_#dce2f2,-7px_-7px_18px_#ffffff] sm:p-6">
                <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="font-extrabold text-[#26345C]">Perbandingan Arus Kas</h3>
                        <p class="mt-1 text-xs text-[#9AA4BD]">Perbandingan pemasukan dan pengeluaran berdasarkan periode</p>
                    </div>
                    <div class="flex gap-3 text-xs font-semibold">
                        <span class="flex items-center gap-1.5 text-[#21966B]">
                            <span class="h-2.5 w-2.5 rounded-full bg-[#21966B]"></span>
                            Pemasukan
                        </span>
                        <span class="flex items-center gap-1.5 text-[#D65B7A]">
                            <span class="h-2.5 w-2.5 rounded-full bg-[#D65B7A]"></span>
                            Pengeluaran
                        </span>
                    </div>
                </div>

                <div class="relative h-[280px] sm:h-[340px]">
                    <canvas id="cashFlowChart"></canvas>
                </div>
            </section>

            {{-- Transaction details --}}
            <section class="overflow-hidden rounded-[26px] bg-white shadow-[7px_7px_18px_#dce2f2,-7px_-7px_18px_#ffffff]">
                <div class="flex flex-col gap-4 px-5 pb-4 pt-5 sm:flex-row sm:items-center sm:justify-between sm:px-6 sm:pt-6">
                    <div>
                        <h3 class="font-extrabold text-[#26345C]">Rincian Arus Kas</h3>
                        <p class="mt-1 text-xs text-[#9AA4BD]">Seluruh transaksi pemasukan dan pengeluaran</p>
                        <span class="mt-2 inline-flex rounded-xl bg-[#F0EFFF] px-3 py-1.5 text-xs font-bold text-[#526FE5]">
                            {{ $transactions->total() }} transaksi
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-2 sm:flex">
                        <a href="{{ route('reports.cash-flow.excel', request()->except('page')) }}"
                           class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#E1F5EC] px-3 py-3 text-xs font-bold text-[#21966B] sm:px-4">
                            <i class="fa-solid fa-file-excel"></i>
                            Excel
                        </a>
                        <a href="{{ route('reports.cash-flow.pdf', request()->except('page')) }}"
                           class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#F0EFFF] px-3 py-3 text-xs font-bold text-[#526FE5] sm:px-4">
                            <i class="fa-solid fa-file-pdf"></i>
                            PDF
                        </a>
                    </div>
                </div>

                @if ($transactions->count() > 0)
                    <div class="hidden overflow-x-auto sm:block">
                        <table class="w-full text-sm">
                            <thead class="bg-[#F8F9FF] text-left text-[11px] font-bold uppercase tracking-wider text-[#929DB8]">
                                <tr>
                                    <th class="px-6 py-3">Tanggal</th>
                                    <th class="px-6 py-3">Jenis</th>
                                    <th class="px-6 py-3">Keterangan</th>
                                    <th class="px-6 py-3">Kategori</th>
                                    <th class="px-6 py-3">Akun</th>
                                    <th class="px-6 py-3 text-right">Nominal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#F0F2FA]">
                                @foreach ($transactions as $transaction)
                                    <tr class="transition hover:bg-[#FBFBFF]">
                                        <td class="whitespace-nowrap px-6 py-4 text-[#7E8AA8]">
                                            {{ \Carbon\Carbon::parse($transaction->transaction_date)->translatedFormat('d M Y') }}
                                        </td>
                                        <td class="px-6 py-4">
                                            @if ($transaction->type === 'income')
                                                <span class="rounded-lg bg-[#DFF5ED] px-3 py-1.5 text-xs font-semibold text-[#21966B]">Pemasukan</span>
                                            @else
                                                <span class="rounded-lg bg-[#FCE5EC] px-3 py-1.5 text-xs font-semibold text-[#D65B7A]">Pengeluaran</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 font-semibold text-[#344266]">
                                            {{ $transaction->description ?: ucfirst($transaction->type) }}
                                        </td>
                                        <td class="px-6 py-4 text-[#7E8AA8]">
                                            {{ $transaction->category->name ?? 'Tanpa Kategori' }}
                                        </td>
                                        <td class="px-6 py-4 text-[#7E8AA8]">
                                            {{ $transaction->account->name ?? '-' }}
                                        </td>
                                        <td class="whitespace-nowrap px-6 py-4 text-right font-extrabold {{ $transaction->type === 'income' ? 'text-[#21966B]' : 'text-[#D65B7A]' }}">
                                            {{ $transaction->type === 'income' ? '+' : '-' }}
                                            Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="space-y-3 px-4 pb-4 sm:hidden">
                        @foreach ($transactions as $transaction)
                            <div class="flex items-center gap-3 rounded-2xl bg-[#F8F9FF] p-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $transaction->type === 'income' ? 'bg-[#DFF5ED] text-[#21966B]' : 'bg-[#FCE5EC] text-[#D65B7A]' }}">
                                    <i class="fa-solid {{ $transaction->type === 'income' ? 'fa-arrow-down' : 'fa-arrow-up' }}"></i>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-bold text-[#344266]">
                                        {{ $transaction->description ?: ucfirst($transaction->type) }}
                                    </p>
                                    <p class="mt-1 truncate text-xs text-[#8994AE]">
                                        {{ $transaction->type === 'income' ? 'Pemasukan' : 'Pengeluaran' }} ·
                                        {{ $transaction->account->name ?? '-' }}
                                    </p>
                                    <p class="mt-1 text-[11px] text-[#A5AEC2]">
                                        {{ \Carbon\Carbon::parse($transaction->transaction_date)->translatedFormat('d M Y') }}
                                    </p>
                                </div>
                                <p class="shrink-0 text-xs font-extrabold {{ $transaction->type === 'income' ? 'text-[#21966B]' : 'text-[#D65B7A]' }}">
                                    {{ $transaction->type === 'income' ? '+' : '-' }}Rp{{ number_format($transaction->amount, 0, ',', '.') }}
                                </p>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t border-[#F0F2FA] px-5 py-4 sm:px-6">
                        {{ $transactions->links() }}
                    </div>
                @else
                    <div class="flex flex-col items-center px-5 py-12 text-center">
                        <div class="flex h-16 w-16 items-center justify-center rounded-[22px] bg-[#F0F2FC] text-2xl text-[#9AA4BD]">
                            <i class="fa-solid fa-receipt"></i>
                        </div>
                        <h4 class="mt-4 font-extrabold text-[#344266]">Belum ada transaksi</h4>
                        <p class="mt-1 max-w-sm text-sm text-[#9AA4BD]">
                            Belum ada pemasukan atau pengeluaran pada periode dan akun yang dipilih.
                        </p>
                    </div>
                @endif
            </section>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const labels = @json($chartLabels);
            const incomeData = @json($incomeChartData);
            const expenseData = @json($expenseChartData);

            const canvas = document.getElementById('cashFlowChart');

            if (canvas) {
                new Chart(canvas, {
                    type: 'bar',
                    data: {
                        labels,
                        datasets: [
                            {
                                label: 'Pemasukan',
                                data: incomeData,
                                backgroundColor: '#75C9AD',
                                borderColor: '#21966B',
                                borderWidth: 1,
                                borderRadius: 7,
                            },
                            {
                                label: 'Pengeluaran',
                                data: expenseData,
                                backgroundColor: '#F0A6B8',
                                borderColor: '#D65B7A',
                                borderWidth: 1,
                                borderRadius: 7,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { intersect: false, mode: 'index' },
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#26345C',
                                padding: 12,
                                cornerRadius: 10,
                                callbacks: {
                                    label: (context) => context.dataset.label + ': Rp ' +
                                        new Intl.NumberFormat('id-ID').format(context.raw)
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                border: { display: false },
                                ticks: { color: '#9AA4BD', maxTicksLimit: 12, maxRotation: 0 }
                            },
                            y: {
                                beginAtZero: true,
                                grid: { color: '#F0F2FA' },
                                border: { display: false },
                                ticks: {
                                    color: '#9AA4BD',
                                    callback: (value) => 'Rp ' +
                                        new Intl.NumberFormat('id-ID', { notation: 'compact' }).format(value)
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>

    <style>
        @media (max-width: 639px) {
            .py-5 > .max-w-7xl > section:first-child {
                padding: 1rem;
                border-radius: 1.25rem;
            }

            .py-5 > .max-w-7xl > section:nth-child(2) {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 0.75rem;
            }

            .py-5 > .max-w-7xl > section:nth-child(2) > div {
                padding: 0.9rem;
                border-radius: 1.15rem;
            }

            .py-5 > .max-w-7xl > section:nth-child(2) > div:last-child {
                grid-column: span 2;
            }

            .py-5 > .max-w-7xl > section:nth-child(2) h3 {
                font-size: 1.15rem;
            }

            .py-5 > .max-w-7xl > section:nth-child(3) {
                padding: 1rem;
                border-radius: 1.15rem;
            }

            .py-5 > .max-w-7xl > section:nth-child(4) {
                padding: 1rem;
                border-radius: 1.15rem;
            }

            .py-5 > .max-w-7xl > section:nth-child(4) .h-\[280px\] {
                height: 220px;
            }

            .py-5 > .max-w-7xl > section:nth-child(5) {
                border-radius: 1.15rem;
            }

            .py-5 > .max-w-7xl > section:nth-child(5) > div:first-child {
                padding: 1rem 1rem 0.75rem;
            }

            .py-5 > .max-w-7xl > section:nth-child(5) .grid.grid-cols-2 a {
                padding: 0.65rem 0.5rem;
            }

            .py-5 > .max-w-7xl > section:nth-child(5) .space-y-3 > div {
                padding: 0.65rem;
                border-radius: 0.85rem;
            }
        }
    </style>
</x-app-layout>
