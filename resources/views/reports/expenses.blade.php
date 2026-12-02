<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-[0.18em] text-[#7C8BC5]">
                    <span class="h-2 w-2 rounded-full bg-[#8565DB]"></span>
                    Sentria · Reports
                </div>
                <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-[#26345C]">
                    Expense Report
                </h2>
                <p class="mt-1 text-sm text-[#8791AD]">
                    Pahami ke mana uangmu pergi.
                </p>
            </div>

            <a href="{{ route('dashboard') }}"
               class="hidden sm:inline-flex items-center gap-2 rounded-2xl bg-white px-4 py-3 text-sm font-bold text-[#526FE5] shadow-[5px_5px_12px_#dce2f2,-5px_-5px_12px_#ffffff] transition hover:-translate-y-0.5">
                <i class="fa-solid fa-arrow-left"></i>
                Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-5 sm:py-7">
        <div class="mx-auto max-w-7xl space-y-5 px-4 sm:px-6 lg:px-8">

            {{-- Intro banner --}}
            <section class="relative isolate overflow-hidden rounded-[28px] bg-gradient-to-br from-[#526FE5] via-[#6674E8] to-[#8565DB] px-5 py-5 text-white shadow-[0_14px_30px_rgba(82,111,229,0.20)] sm:px-7 sm:py-6">
                <div class="pointer-events-none absolute -right-8 -top-16 h-48 w-48 rounded-full border-[24px] border-white/10"></div>
                <div class="pointer-events-none absolute -bottom-20 right-28 h-44 w-44 rounded-full bg-white/10 blur-2xl"></div>
                <div class="relative flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
                    <div class="max-w-xl">
                        <p class="text-sm font-semibold text-white/75">Periode laporan</p>
                        <h3 class="mt-1 text-xl font-extrabold sm:text-2xl">
                            {{ \Carbon\Carbon::parse($startDate)->translatedFormat('d M Y') }}
                            <span class="font-medium text-white/60">—</span>
                            {{ \Carbon\Carbon::parse($endDate)->translatedFormat('d M Y') }}
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-white/80">
                            Pantau pola pengeluaranmu dan temukan kategori yang paling banyak menggunakan uang.
                        </p>
                    </div>
                    <div class="flex h-16 w-16 shrink-0 items-center justify-center self-start rounded-[22px] border border-white/20 bg-white/15 text-3xl shadow-inner sm:h-20 sm:w-20 sm:self-center">
                        <i class="fa-solid fa-chart-pie"></i>
                    </div>
                </div>
            </section>

            {{-- Summary cards --}}
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                <div class="relative overflow-hidden rounded-[26px] bg-white p-5 shadow-[7px_7px_18px_#dce2f2,-7px_-7px_18px_#ffffff] sm:p-6">
                    <div class="absolute -right-7 -top-7 h-24 w-24 rounded-full bg-[#FCE5EC] opacity-70"></div>
                    <div class="relative flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-[#8791AD]">Total Pengeluaran</p>
                            <h3 class="mt-3 break-words text-2xl font-extrabold tracking-tight text-[#D65B7A] sm:text-[28px]">
                                Rp {{ number_format($totalExpense, 0, ',', '.') }}
                            </h3>
                            <p class="mt-2 text-xs text-[#A0A9C0]">Akumulasi pada periode terpilih</p>
                        </div>
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#FCE5EC] text-lg text-[#D65B7A] shadow-inner">
                            <i class="fa-solid fa-wallet"></i>
                        </div>
                    </div>
                </div>

                <div class="relative overflow-hidden rounded-[26px] bg-white p-5 shadow-[7px_7px_18px_#dce2f2,-7px_-7px_18px_#ffffff] sm:p-6">
                    <div class="absolute -right-7 -top-7 h-24 w-24 rounded-full bg-[#DCEBFF] opacity-80"></div>
                    <div class="relative flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-[#8791AD]">Jumlah Transaksi</p>
                            <h3 class="mt-3 text-3xl font-extrabold tracking-tight text-[#26345C]">
                                {{ number_format($totalTransactions) }}
                            </h3>
                            <p class="mt-2 text-xs text-[#A0A9C0]">Transaksi pengeluaran tercatat</p>
                        </div>
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#DCEBFF] text-lg text-[#526FE5] shadow-inner">
                            <i class="fa-solid fa-receipt"></i>
                        </div>
                    </div>
                </div>

                <div class="relative overflow-hidden rounded-[26px] bg-white p-5 shadow-[7px_7px_18px_#dce2f2,-7px_-7px_18px_#ffffff] sm:col-span-2 sm:p-6 xl:col-span-1">
                    <div class="absolute -right-7 -top-7 h-24 w-24 rounded-full bg-[#F0EFFF] opacity-80"></div>
                    <div class="relative flex items-start justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-[#8791AD]">Rata-rata Transaksi</p>
                            <h3 class="mt-3 break-words text-2xl font-extrabold tracking-tight text-[#526FE5] sm:text-[28px]">
                                Rp {{ number_format($averageExpense, 0, ',', '.') }}
                            </h3>
                            <p class="mt-2 text-xs text-[#A0A9C0]">Rata-rata nominal per transaksi</p>
                        </div>
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#F0EFFF] text-lg text-[#8565DB] shadow-inner">
                            <i class="fa-solid fa-scale-balanced"></i>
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
                        <p class="text-xs text-[#9AA4BD]">Pilih periode, kategori, atau akun</p>
                    </div>
                </div>

                <form method="GET" action="{{ route('reports.expenses') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-5">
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
                        <label class="mb-1.5 block text-xs font-bold text-[#7D89A8]">Kategori</label>
                        <x-custom-select
                            name="category_id"
                            :selected="$categoryId"
                            placeholder="Semua kategori"
                            :options="collect([['value' => '', 'label' => 'Semua kategori']])->merge($categories->map(fn ($category) => [
                                'value' => $category->id,
                                'label' => $category->name,
                            ]))->values()->all()"
                        />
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
                        <button type="submit" class="inline-flex flex-1 items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-[#526FE5] to-[#8565DB] px-4 py-3 text-sm font-bold text-white shadow-[0_7px_14px_rgba(82,111,229,0.22)] transition hover:-translate-y-0.5">
                            <i class="fa-solid fa-filter"></i>
                            Terapkan
                        </button>
                        <a href="{{ route('reports.expenses') }}" title="Reset filter" class="inline-flex h-[46px] w-[46px] shrink-0 items-center justify-center rounded-2xl bg-[#F0F2FC] text-[#7886AE] transition hover:bg-[#E7EAFE]">
                            <i class="fa-solid fa-rotate-left"></i>
                        </a>
                    </div>
                </form>
            </section>

            {{-- Analytics --}}
            <section class="grid grid-cols-1 gap-5 xl:grid-cols-5">
                <div class="rounded-[26px] bg-white p-5 shadow-[7px_7px_18px_#dce2f2,-7px_-7px_18px_#ffffff] sm:p-6 xl:col-span-3">
                    <div class="mb-5 flex items-start justify-between gap-3">
                        <div>
                            <h3 class="font-extrabold text-[#26345C]">Tren Pengeluaran</h3>
                            <p class="mt-1 text-xs text-[#9AA4BD]">Pergerakan nominal pengeluaran dari hari ke hari</p>
                        </div>
                        <span class="rounded-xl bg-[#F0EFFF] px-3 py-2 text-[11px] font-bold text-[#8565DB]">Harian</span>
                    </div>
                    <div class="relative h-[240px] sm:h-[290px]">
                        <canvas id="expenseTrendChart"></canvas>
                    </div>
                </div>

                <div class="rounded-[26px] bg-white p-5 shadow-[7px_7px_18px_#dce2f2,-7px_-7px_18px_#ffffff] sm:p-6 xl:col-span-2">
                    <div class="mb-4">
                        <h3 class="font-extrabold text-[#26345C]">Komposisi Kategori</h3>
                        <p class="mt-1 text-xs text-[#9AA4BD]">Kategori yang menyerap pengeluaranmu</p>
                    </div>

                    @if ($expenseByCategory->isNotEmpty())
                        <div class="mx-auto h-[190px] max-w-[230px]">
                            <canvas id="expenseCategoryChart"></canvas>
                        </div>
                        <div class="mt-5 space-y-4">
                            @foreach ($expenseByCategory as $item)
                                @php
                                    $percentage = $totalExpense > 0 ? ($item['total'] / $totalExpense) * 100 : 0;
                                @endphp
                                <div>
                                    <div class="mb-1.5 flex items-center justify-between gap-3 text-xs">
                                        <span class="min-w-0 truncate font-semibold text-[#596687]">{{ $item['name'] }}</span>
                                        <span class="shrink-0 font-bold text-[#26345C]">{{ number_format($percentage, 1) }}%</span>
                                    </div>
                                    <div class="h-2 overflow-hidden rounded-full bg-[#EEF1FC]">
                                        <div class="h-full rounded-full bg-gradient-to-r from-[#526FE5] to-[#A18AE8]" style="width: {{ min($percentage, 100) }}%"></div>
                                    </div>
                                    <p class="mt-1 text-right text-[11px] text-[#9AA4BD]">Rp {{ number_format($item['total'], 0, ',', '.') }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="flex min-h-[260px] flex-col items-center justify-center text-center">
                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#F0F2FC] text-xl text-[#9AA4BD]">
                                <i class="fa-solid fa-chart-pie"></i>
                            </div>
                            <p class="mt-3 text-sm font-bold text-[#596687]">Belum ada data kategori</p>
                            <p class="mt-1 max-w-[230px] text-xs leading-relaxed text-[#A5AEC2]">Data kategori akan muncul saat ada transaksi pengeluaran pada periode ini.</p>
                        </div>
                    @endif
                </div>
            </section>

            {{-- Transaction details --}}
            <section class="overflow-hidden rounded-[26px] bg-white shadow-[7px_7px_18px_#dce2f2,-7px_-7px_18px_#ffffff]">
                <div class="flex flex-col gap-4 px-5 pb-4 pt-5 sm:flex-row sm:items-center sm:justify-between sm:px-6 sm:pt-6">
                    <div>
                        <h3 class="font-extrabold text-[#26345C]">Rincian Pengeluaran</h3>
                        <p class="mt-1 text-xs text-[#9AA4BD]">Transaksi yang masuk dalam laporan ini</p>
                        <span class="mt-2 inline-flex rounded-xl bg-[#FCE5EC] px-3 py-1.5 text-xs font-bold text-[#D65B7A]">
                            {{ $transactions->total() }} transaksi
                        </span>
                    </div>

                    <div class="grid grid-cols-2 gap-2 sm:flex">
                        <a href="{{ route('reports.expenses.excel', request()->except('page')) }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#E1F5EC] px-3 py-3 text-xs font-bold text-[#21966B] transition hover:bg-[#D2EFDF] sm:px-4">
                            <i class="fa-solid fa-file-excel"></i>
                            Excel
                        </a>

                        <a href="{{ route('reports.expenses.pdf', request()->except('page')) }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#FCE5EC] px-3 py-3 text-xs font-bold text-[#D65B7A] transition hover:bg-[#F9D9E3] sm:px-4">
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
                                    <th class="px-6 py-3">Keterangan</th>
                                    <th class="px-6 py-3">Kategori</th>
                                    <th class="px-6 py-3">Akun</th>
                                    <th class="px-6 py-3 text-right">Nominal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#F0F2FA]">
                                @foreach ($transactions as $transaction)
                                    <tr class="transition hover:bg-[#FBFBFF]">
                                        <td class="whitespace-nowrap px-6 py-4 text-[#7E8AA8]">{{ \Carbon\Carbon::parse($transaction->transaction_date)->translatedFormat('d M Y') }}</td>
                                        <td class="px-6 py-4 font-semibold text-[#344266]">{{ $transaction->description ?: 'Pengeluaran' }}</td>
<td class="px-6 py-4">
    @if ($transaction->is_admin_fee ?? false)
        <span class="inline-flex whitespace-nowrap rounded-lg bg-[#F0EFFF] px-3 py-1.5 text-xs font-semibold text-[#8565DB]">
            Biaya Admin
        </span>
    @else
        <span class="inline-flex whitespace-nowrap rounded-lg bg-[#F0EFFF] px-3 py-1.5 text-xs font-semibold text-[#8565DB]">
            {{ $transaction->category->name ?? 'Tanpa Kategori' }}
        </span>
    @endif
</td>
                                        <td class="px-6 py-4 text-[#7E8AA8]">{{ $transaction->account->name ?? '-' }}</td>
                                        <td class="whitespace-nowrap px-6 py-4 text-right font-extrabold text-[#D65B7A]">- Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="space-y-3 px-4 pb-4 sm:hidden">
                        @foreach ($transactions as $transaction)
                            <div class="flex items-center gap-3 rounded-2xl bg-[#F8F9FF] p-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#FCE5EC] text-[#D65B7A]">
                                    <i class="fa-solid fa-arrow-up"></i>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-bold text-[#344266]">{{ $transaction->description ?: 'Pengeluaran' }}</p>
                                    <p class="mt-1 truncate text-xs text-[#8994AE]">{{ $transaction->category->name ?? 'Tanpa Kategori' }} · {{ $transaction->account->name ?? '-' }}</p>
                                    <p class="mt-1 text-[11px] text-[#A5AEC2]">{{ \Carbon\Carbon::parse($transaction->transaction_date)->translatedFormat('d M Y') }}</p>
                                </div>
                                <p class="shrink-0 text-xs font-extrabold text-[#D65B7A]">-Rp{{ number_format($transaction->amount, 0, ',', '.') }}</p>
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
                        <h4 class="mt-4 font-extrabold text-[#344266]">Belum ada pengeluaran</h4>
                        <p class="mt-1 max-w-sm text-sm text-[#9AA4BD]">Belum ada transaksi pada periode atau filter yang kamu pilih.</p>
                        <a href="{{ route('transactions.create.expense') }}" class="mt-5 inline-flex items-center gap-2 rounded-2xl bg-gradient-to-r from-[#526FE5] to-[#8565DB] px-5 py-3 text-sm font-bold text-white shadow-md">
                            <i class="fa-solid fa-plus"></i>
                            Tambah Pengeluaran
                        </a>
                    </div>
                @endif
            </section>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const labels = @json($chartLabels);
            const dailyData = @json($chartData);
            const categoryLabels = @json($expenseByCategory->pluck('name')->values());
            const categoryData = @json($expenseByCategory->pluck('total')->values());

            const moneyFormat = (value) =>
                'Rp ' + new Intl.NumberFormat('id-ID').format(value);

            const trendCanvas = document.getElementById('expenseTrendChart');

            if (trendCanvas) {
                new Chart(trendCanvas, {
                    type: 'line',
                    data: {
                        labels,
                        datasets: [{
                            label: 'Pengeluaran',
                            data: dailyData,
                            borderColor: '#6478E8',
                            backgroundColor: (context) => {
                                const chart = context.chart;
                                const {ctx, chartArea} = chart;
                                if (!chartArea) return 'rgba(100,120,232,0.12)';
                                const gradient = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
                                gradient.addColorStop(0, 'rgba(100,120,232,0.25)');
                                gradient.addColorStop(1, 'rgba(100,120,232,0.01)');
                                return gradient;
                            },
                            borderWidth: 3,
                            fill: true,
                            tension: 0.38,
                            pointRadius: 3,
                            pointHoverRadius: 6,
                            pointBackgroundColor: '#8565DB',
                            pointBorderColor: '#FFFFFF',
                            pointBorderWidth: 2
                        }]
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
                                displayColors: false,
                                callbacks: {
                                    label: (context) => moneyFormat(context.raw)
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                border: { display: false },
                                ticks: { color: '#9AA4BD', maxTicksLimit: 7, maxRotation: 0 }
                            },
                            y: {
                                beginAtZero: true,
                                grid: { color: '#F0F2FA' },
                                border: { display: false },
                                ticks: {
                                    color: '#9AA4BD',
                                    callback: (value) => 'Rp ' + new Intl.NumberFormat('id-ID', { notation: 'compact' }).format(value)
                                }
                            }
                        }
                    }
                });
            }

            const categoryCanvas = document.getElementById('expenseCategoryChart');

            if (categoryCanvas && categoryData.length > 0) {
                new Chart(categoryCanvas, {
                    type: 'doughnut',
                    data: {
                        labels: categoryLabels,
                        datasets: [{
                            data: categoryData,
                            backgroundColor: ['#526FE5', '#8565DB', '#A8A0F0', '#67B8D8', '#75C9AD', '#F0A6B8', '#F2C879', '#9AA9C9'],
                            borderWidth: 4,
                            borderColor: '#FFFFFF',
                            hoverOffset: 7
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '72%',
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#26345C',
                                padding: 11,
                                cornerRadius: 10,
                                callbacks: {
                                    label: (context) => context.label + ': ' + moneyFormat(context.raw)
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>

    <style>
        /* Sentria Expense Report - Mobile Compact */
        @media (max-width: 639px) {

            /* Jarak keseluruhan halaman */
            .py-5 > .max-w-7xl {
                gap: 0.875rem;
            }

            /* Banner periode */
            .py-5 > .max-w-7xl > section:first-child {
                padding: 1rem;
                border-radius: 1.25rem;
            }

            .py-5 > .max-w-7xl > section:first-child h3 {
                font-size: 1.05rem;
            }

            .py-5 > .max-w-7xl > section:first-child .h-16 {
                width: 2.75rem;
                height: 2.75rem;
                border-radius: 0.9rem;
                font-size: 1.1rem;
            }

            /* Kartu ringkasan */
            .py-5 > .max-w-7xl > section:nth-child(2) {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 0.75rem;
            }

            .py-5 > .max-w-7xl > section:nth-child(2) > div {
                padding: 0.9rem;
                border-radius: 1.15rem;
            }

            .py-5 > .max-w-7xl > section:nth-child(2) > div:first-child {
                grid-column: span 2;
            }

            .py-5 > .max-w-7xl > section:nth-child(2) h3 {
                margin-top: 0.5rem;
                font-size: 1.15rem;
            }

            .py-5 > .max-w-7xl > section:nth-child(2) .h-11 {
                width: 2rem;
                height: 2rem;
                border-radius: 0.7rem;
                font-size: 0.9rem;
            }

            /* Filter laporan */
            .py-5 > .max-w-7xl > section:nth-child(3) {
                padding: 1rem;
                border-radius: 1.15rem;
            }

            .py-5 > .max-w-7xl > section:nth-child(3) form {
                gap: 0.65rem;
            }

            .py-5 > .max-w-7xl > section:nth-child(3) input,
            .py-5 > .max-w-7xl > section:nth-child(3) select {
                padding: 0.65rem 0.7rem;
                font-size: 0.8rem;
                border-radius: 0.8rem;
            }

            /* Grafik */
            .py-5 > .max-w-7xl > section:nth-child(4) {
                gap: 0.75rem;
            }

            .py-5 > .max-w-7xl > section:nth-child(4) > div {
                padding: 1rem;
                border-radius: 1.15rem;
            }

            .py-5 > .max-w-7xl > section:nth-child(4) .h-\[240px\] {
                height: 180px;
            }

            .py-5 > .max-w-7xl > section:nth-child(4) .h-\[190px\] {
                height: 150px;
            }

            .py-5 > .max-w-7xl > section:nth-child(4) .mt-5.space-y-4 {
                margin-top: 0.85rem;
            }

            /* Rincian transaksi */
            .py-5 > .max-w-7xl > section:nth-child(5) {
                border-radius: 1.15rem;
            }

            .py-5 > .max-w-7xl > section:nth-child(5) > div:first-child {
                padding: 1rem 1rem 0.75rem;
            }

            .py-5 > .max-w-7xl > section:nth-child(5) .grid.grid-cols-2 a {
                padding: 0.65rem 0.5rem;
            }

            .py-5 > .max-w-7xl > section:nth-child(5) .space-y-3 {
                gap: 0.5rem;
            }

            .py-5 > .max-w-7xl > section:nth-child(5) .space-y-3 > div {
                padding: 0.65rem;
                border-radius: 0.85rem;
            }
        }
    </style>

</x-app-layout>
