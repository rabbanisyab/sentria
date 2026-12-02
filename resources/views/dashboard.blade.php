<x-app-layout>
    <div class="space-y-4 sm:space-y-7">

        {{-- ================= WELCOME ================= --}}
        <section class="flex items-center justify-between gap-3 sm:flex-row sm:gap-4">
            <div>
                <p class="text-xs font-semibold text-[#8565DB] sm:text-sm">
                    Welcome back!
                </p>

                <h1 class="mt-1 truncate text-xl font-extrabold tracking-tight text-[#26345C] sm:text-3xl">
                    Halo, {{ auth()->user()->name }}
                </h1>

                <p class="mt-1 text-xs text-[#8791AD] sm:mt-2 sm:text-sm">
                    Here's your financial overview.
                </p>
            </div>

            <a href="{{ route('transactions.index') }}"
               class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl
               bg-gradient-to-r from-[#526FE5] to-[#8565DB] text-white shadow-lg
               shadow-[#526FE5]/20 transition hover:-translate-y-0.5 hover:shadow-xl
               sm:h-auto sm:w-auto sm:gap-2 sm:px-5 sm:py-3 sm:text-sm sm:font-bold">

                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>

                <span class="hidden sm:inline">Add Transaction</span>
            </a>
        </section>

        {{-- ================= PERIOD ================= --}}
        <section class="flex items-center justify-between rounded-2xl bg-white/70 px-3 py-2.5 shadow-sm shadow-[#526FE5]/5 sm:bg-transparent sm:px-0 sm:py-0 sm:shadow-none">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#A0A8C0] sm:text-xs sm:tracking-[0.15em]">
                    Current Period
                </p>

                <p class="mt-1 text-base font-extrabold text-[#35416B] sm:text-lg">
                    {{ $now->translatedFormat('F Y') }}
                </p>
            </div>

            <div class="flex items-center gap-2 rounded-xl bg-white px-3 py-2
                text-xs font-semibold text-[#7D87A8] shadow-sm shadow-[#526FE5]/5">
                <svg class="h-4 w-4 text-[#8565DB]" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M8 7V3m8 4V3m-9 8h10M5 5h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z"/>
                </svg>
                This Month
            </div>
        </section>

        {{-- ================= SUMMARY CARDS ================= --}}
        <section class="grid grid-cols-2 gap-3 sm:gap-4 xl:grid-cols-3">

            {{-- Total Assets --}}
            <div class="relative overflow-hidden rounded-[26px] bg-gradient-to-br
                from-[#526FE5] via-[#6576E8] to-[#8565DB] col-span-2 p-4 text-white sm:p-6 xl:col-span-1
                shadow-[8px_8px_22px_rgba(82,111,229,0.20),-4px_-4px_14px_rgba(255,255,255,0.7)]">

                <div class="absolute -right-8 -top-10 h-40 w-40 rounded-full
                    border-[24px] border-white/10"></div>
                <div class="absolute -bottom-16 right-20 h-40 w-40 rounded-full
                    bg-white/5"></div>

                <div class="relative">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-semibold text-white/80">
                            Total Assets
                        </p>

                        <div class="flex h-11 w-11 items-center justify-center
                            rounded-2xl bg-white/15">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor" stroke-width="1.7">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M3.75 7.5h16.5m-16.5 0A2.25 2.25 0 015.999 5.25h12.002A2.25 2.25 0 0120.25 7.5v9A2.25 2.25 0 0118.001 18.75H5.999A2.25 2.25 0 013.75 16.5v-9z"/>
                            </svg>
                        </div>
                    </div>

                    <p class="mt-3 text-2xl font-extrabold tracking-tight sm:mt-6 sm:text-3xl">
                        Rp {{ number_format($totalAssets, 0, ',', '.') }}
                    </p>

                    <p class="mt-1 text-[11px] text-white/70 sm:mt-2 sm:text-xs">
                        Total balance across your accounts
                    </p>
                </div>
            </div>

            {{-- Income --}}
            <div class="rounded-[22px] border border-white bg-white p-3.5 shadow-[5px_5px_16px_rgba(82,111,229,0.07),-4px_-4px_12px_rgba(255,255,255,0.9)] sm:rounded-[26px] sm:p-6">

                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold text-[#8791AD]">
                            Total Income
                        </p>
                        <p class="mt-1 text-xs text-[#A0A8C0]">
                            This month
                        </p>
                    </div>

                    <div class="flex h-11 w-11 items-center justify-center
                        rounded-2xl bg-[#DFF5ED] text-[#21966B]">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 19.5V4.5m0 0l-6 6m6-6l6 6"/>
                        </svg>
                    </div>
                </div>

                <p class="mt-3 break-words text-lg font-extrabold tracking-tight text-[#21966B] sm:mt-6 sm:text-3xl">
                    Rp {{ number_format($income, 0, ',', '.') }}
                </p>

                <div class="mt-3 hidden h-1.5 overflow-hidden rounded-full sm:mt-4 sm:block bg-[#EAF7F1]">
                    <div class="h-full w-2/3 rounded-full bg-[#65C9A2]"></div>
                </div>
            </div>

            {{-- Expense --}}
            <div class="rounded-[22px] border border-white bg-white p-3.5 shadow-[5px_5px_16px_rgba(82,111,229,0.07),-4px_-4px_12px_rgba(255,255,255,0.9)] sm:rounded-[26px] sm:p-6">

                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-semibold text-[#8791AD]">
                            Total Expense
                        </p>
                        <p class="mt-1 text-xs text-[#A0A8C0]">
                            This month
                        </p>
                    </div>

                    <div class="flex h-11 w-11 items-center justify-center
                        rounded-2xl bg-[#FCE5EC] text-[#D65B7A]">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 4.5v15m0 0l6-6m-6 6l-6-6"/>
                        </svg>
                    </div>
                </div>

                <p class="mt-3 break-words text-lg font-extrabold tracking-tight text-[#D65B7A] sm:mt-6 sm:text-3xl">
                    Rp {{ number_format($expense, 0, ',', '.') }}
                </p>

                <div class="mt-3 hidden h-1.5 overflow-hidden rounded-full sm:mt-4 sm:block bg-[#FCEEF1]">
                    <div class="h-full w-2/3 rounded-full bg-[#E99AAF]"></div>
                </div>
            </div>
        </section>

        {{-- ================= ACCOUNTS & TRANSACTIONS ================= --}}
        <section class="grid grid-cols-1 gap-4 sm:gap-6 xl:grid-cols-5">

            {{-- Accounts --}}
            <div class="min-w-0 rounded-[22px] border border-white bg-white p-4 shadow-[5px_5px_16px_rgba(82,111,229,0.06),-4px_-4px_12px_rgba(255,255,255,0.9)] sm:rounded-[26px] sm:p-6 xl:col-span-3">

                <div class="mb-4 flex items-center justify-between gap-3 sm:mb-6">
                    <div>
                        <h2 class="text-lg font-extrabold text-[#35416B]">
                            My Accounts
                        </h2>
                        <p class="mt-1 text-[10px] text-[#A0A8C0] sm:text-sm">
                            Your current account balances
                        </p>
                    </div>

                    <a href="{{ route('accounts.index') }}"
                       class="shrink-0 text-xs font-bold text-[#526FE5]
                       transition hover:text-[#8565DB] sm:text-sm">
                        View All
                    </a>
                </div>

                @if($accounts->count() > 0)
                    <div class="flex gap-3 overflow-x-auto pb-2 sm:grid sm:grid-cols-2 sm:overflow-visible sm:pb-0 [&::-webkit-scrollbar]:hidden">

                        @foreach($accounts as $account)
                            <div class="min-w-[190px] rounded-2xl bg-[#F6F7FF] p-3 transition duration-200 hover:-translate-y-0.5 sm:min-w-0 sm:p-4
                                hover:shadow-md hover:shadow-[#526FE5]/10">

                                <div class="flex items-center gap-3">
                                    <div class="flex h-11 w-11 shrink-0 items-center
                                        justify-center rounded-2xl
                                        @if($account->type == 'bank') bg-[#E3EBFF] text-[#526FE5]
                                        @elseif($account->type == 'ewallet') bg-[#EEE7FF] text-[#8565DB]
                                        @elseif($account->type == 'cash') bg-[#FFF0D9] text-[#D99A36]
                                        @else bg-[#DFF3F5] text-[#398D9B]
                                        @endif">

                                        @if($account->type == 'bank')
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                 stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M3.75 9L12 4.5 20.25 9M4.5 10.5h15M6 10.5v7.5M10.5 10.5v7.5M15 10.5v7.5M19.5 10.5v7.5M3.75 18h16.5"/>
                                            </svg>
                                        @elseif($account->type == 'ewallet')
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                 stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M2.25 6.75A2.25 2.25 0 014.5 4.5h15a2.25 2.25 0 012.25 2.25v10.5A2.25 2.25 0 0119.5 19.5h-15a2.25 2.25 0 01-2.25-2.25V6.75z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12h3"/>
                                            </svg>
                                        @elseif($account->type == 'cash')
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                 stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M3 7.5h18v9H3v-9z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M6 10.5h.01M18 13.5h.01"/>
                                            </svg>
                                        @else
                                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                                 stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M3.75 6.75h16.5v10.5H3.75V6.75z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M5.25 10.5h13.5"/>
                                            </svg>
                                        @endif
                                    </div>

                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-bold text-[#35416B]">
                                            {{ $account->name }}
                                        </p>
                                        <p class="mt-0.5 text-xs capitalize text-[#9AA3BD]">
                                            {{ str_replace('_', ' ', $account->type) }}
                                        </p>
                                    </div>
                                </div>

                                <p class="mt-3 break-words text-base font-extrabold text-[#35416B] sm:mt-5 sm:text-lg">
                                    Rp {{ number_format($account->balance, 0, ',', '.') }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-2xl border-2 border-dashed border-[#E4E8F7]
                        px-4 py-10 text-center">

                        <div class="mx-auto flex h-14 w-14 items-center justify-center
                            rounded-2xl bg-[#EEF0FF] text-[#526FE5]">
                            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor" stroke-width="1.7">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M3.75 7.5h16.5m-16.5 0A2.25 2.25 0 015.999 5.25h12.002A2.25 2.25 0 0120.25 7.5v9A2.25 2.25 0 0118.001 18.75H5.999A2.25 2.25 0 013.75 16.5v-9z"/>
                            </svg>
                        </div>

                        <p class="mt-4 font-bold text-[#35416B]">
                            No accounts yet
                        </p>
                        <p class="mt-1 text-sm text-[#9AA3BD]">
                            Add your first account to start tracking your assets.
                        </p>

                        <a href="{{ route('accounts.create') }}"
                           class="mt-5 inline-flex items-center gap-2 rounded-xl
                           bg-[#526FE5] px-4 py-2.5 text-sm font-bold text-white
                           transition hover:bg-[#435FD0]">
                            Add Account
                        </a>
                    </div>
                @endif
            </div>

            {{-- Recent Transactions --}}
            <div class="min-w-0 rounded-[22px] border border-white bg-white p-4 shadow-[5px_5px_16px_rgba(82,111,229,0.06),-4px_-4px_12px_rgba(255,255,255,0.9)] sm:rounded-[26px] sm:p-6 xl:col-span-2">

                <div class="mb-4 flex items-center justify-between gap-3 sm:mb-6">
                    <div>
                        <h2 class="text-lg font-extrabold text-[#35416B]">
                            Recent Transactions
                        </h2>
                        <p class="mt-1 text-[10px] text-[#A0A8C0] sm:text-sm">
                            Your latest activity
                        </p>
                    </div>

                    <a href="{{ route('history.index') }}"
                       class="shrink-0 text-xs font-bold text-[#526FE5]
                       transition hover:text-[#8565DB] sm:text-sm">
                        View All
                    </a>
                </div>

                <div class="space-y-3">
                    @forelse($recentTransactions as $transaction)
                        <div class="flex items-center gap-2.5 rounded-xl bg-[#F8F9FF] p-2.5 sm:gap-3 sm:rounded-2xl sm:p-3">

                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl sm:h-10 sm:w-10
                                @if($transaction->type == 'income') bg-[#DFF5ED] text-[#21966B]
                                @elseif($transaction->type == 'expense') bg-[#FCE5EC] text-[#D65B7A]
                                @else bg-[#DCEBFF] text-[#526FE5]
                                @endif">

                                @if($transaction->type == 'income')
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                         stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M12 19.5V4.5m0 0l-6 6m6-6l6 6"/>
                                    </svg>
                                @elseif($transaction->type == 'expense')
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                         stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M12 4.5v15m0 0l6-6m-6 6l-6-6"/>
                                    </svg>
                                @else
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                         stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              d="M7.5 7.5h9m0 0v9m0-9L7.5 16.5"/>
                                    </svg>
                                @endif
                            </div>

                            <div class="min-w-0 flex-1">
                                @if($transaction->type == 'transfer')
                                    <p class="truncate text-sm font-bold text-[#35416B]">
                                        {{ $transaction->fromAccount?->name }} → {{ $transaction->toAccount?->name }}
                                    </p>
                                    <p class="mt-0.5 text-[10px] text-[#9AA3BD] sm:mt-1 sm:text-xs">
                                        Transfer
                                    </p>
                                @else
                                    <p class="truncate text-sm font-bold text-[#35416B]">
                                        {{ $transaction->category?->name ?? ucfirst($transaction->type) }}
                                    </p>
                                    <p class="mt-1 truncate text-xs text-[#9AA3BD]">
                                        {{ $transaction->account?->name }}
                                    </p>
                                @endif
                            </div>

                            <div class="shrink-0 text-right">
                                @if($transaction->type == 'income')
                                    <p class="text-xs font-extrabold text-[#21966B] sm:text-sm">
                                        +Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                    </p>
                                @elseif($transaction->type == 'expense')
                                    <p class="text-xs font-extrabold text-[#D65B7A] sm:text-sm">
                                        -Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                    </p>
                                @else
                                    <p class="text-xs font-extrabold text-[#526FE5] sm:text-sm">
                                        Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="py-10 text-center">
                            <div class="mx-auto flex h-14 w-14 items-center justify-center
                                rounded-2xl bg-[#F2F3FA] text-[#9AA3BD]">
                                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                                     stroke="currentColor" stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M9 12h6m-6 4h6m2.25 4.5H6.75A2.25 2.25 0 014.5 18.25V5.75A2.25 2.25 0 016.75 3.5h7.5l5.25 5.25v9.5a2.25 2.25 0 01-2.25 2.25z"/>
                                </svg>
                            </div>

                            <p class="mt-3 text-sm font-bold text-[#657092]">
                                No transactions yet
                            </p>
                            <p class="mt-1 text-xs text-[#A0A8C0]">
                                Your latest activity will appear here.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- ================= FINANCIAL ANALYTICS ================= --}}
        <section class="space-y-4 sm:space-y-6">

            {{-- Section Header --}}
            <div>
                <h2 class="text-lg font-extrabold text-[#35416B] sm:text-xl">
                    Financial Analytics
                </h2>
                <p class="mt-1 text-[10px] text-[#A0A8C0] sm:text-sm">
                    Your financial activity at a glance.
                </p>
            </div>

            {{-- Cash Flow --}}
            <div class="rounded-[22px] border border-white bg-white p-4 shadow-[5px_5px_16px_rgba(82,111,229,0.06),-4px_-4px_12px_rgba(255,255,255,0.9)] sm:rounded-[26px] sm:p-6">

                <div class="mb-3 sm:mb-5">
                    <h3 class="text-base font-extrabold text-[#35416B] sm:text-lg">
                        Cash Flow
                    </h3>
                    <p class="mt-1 text-[10px] text-[#A0A8C0] sm:text-sm">
                        Income vs expense during {{ $now->translatedFormat('F Y') }}
                    </p>
                </div>

                <div class="relative h-[175px] w-full sm:h-[300px]">
                    <canvas id="cashFlowChart"></canvas>
                </div>

                <div class="mt-3 flex flex-wrap gap-5 text-[11px] sm:mt-5 sm:text-xs font-semibold text-[#8791AD]">
                    <div class="flex items-center gap-2">
                        <span class="h-3 w-3 rounded-full bg-[#65C9A2]"></span>
                        Income
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="h-3 w-3 rounded-full bg-[#E99AAF]"></span>
                        Expense
                    </div>
                </div>
            </div>

            {{-- Expense & Asset Charts --}}
            <div class="grid grid-cols-2 gap-3 sm:gap-6 lg:grid-cols-2">

                {{-- Expense Breakdown --}}
                <div class="min-w-0 rounded-[20px] border border-white bg-white p-3 shadow-[5px_5px_16px_rgba(82,111,229,0.06),-4px_-4px_12px_rgba(255,255,255,0.9)] sm:rounded-[26px] sm:p-6">

                    <div class="mb-3 sm:mb-5">
                        <h3 class="text-sm font-extrabold text-[#35416B] sm:text-lg">
                            Expense Breakdown
                        </h3>
                        <p class="mt-1 text-[10px] text-[#A0A8C0] sm:text-sm">
                            Spending by category this month
                        </p>
                    </div>

                    @if($expenseChartData->count() > 0)
                        <div class="mx-auto h-[125px] max-w-[145px] sm:h-[240px] sm:max-w-[300px]">
                            <canvas id="expenseChart"></canvas>
                        </div>

                        <div class="mt-5 hidden space-y-3 sm:block">
                            @foreach($expenseChartLabels as $index => $label)
                                <div class="flex items-center justify-between gap-3 text-sm">
                                    <div class="flex min-w-0 items-center gap-2">
                                        <span class="h-3 w-3 shrink-0 rounded-full"
                                            style="background-color: {{ ['#526FE5', '#8565DB', '#65C9A2', '#E99AAF', '#F0B66D', '#70B8C4', '#A5A9D6'][$index % 7] }}">
                                        </span>
                                        <span class="truncate font-semibold text-[#657092]">
                                            {{ $label }}
                                        </span>
                                    </div>

                                    <span class="shrink-0 font-bold text-[#35416B]">
                                        Rp {{ number_format($expenseChartData[$index], 0, ',', '.') }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="flex min-h-[150px] flex-col items-center justify-center px-1 text-center sm:min-h-[240px]">
                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#F0EDFF] text-[#8565DB]">
                                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3.75 3v17.25h17.25M7.5 15l4.5-4.5 3 3L21 7.5"/>
                                </svg>
                            </div>
                            <p class="mt-4 text-sm font-bold text-[#52608A]">
                                No expense data yet
                            </p>
                            <p class="mt-1 text-xs text-[#A0A8C0]">
                                Your spending categories will appear here.
                            </p>
                        </div>
                    @endif
                </div>

                {{-- Asset Distribution --}}
                <div class="min-w-0 rounded-[20px] border border-white bg-white p-3 shadow-[5px_5px_16px_rgba(82,111,229,0.06),-4px_-4px_12px_rgba(255,255,255,0.9)] sm:rounded-[26px] sm:p-6">

                    <div class="mb-3 sm:mb-5">
                        <h3 class="text-sm font-extrabold text-[#35416B] sm:text-lg">
                            Asset Distribution
                        </h3>
                        <p class="mt-1 text-[10px] text-[#A0A8C0] sm:text-sm">
                            Your balance across account types
                        </p>
                    </div>

                    @if($assetChartData->count() > 0)
                        <div class="mx-auto h-[125px] max-w-[145px] sm:h-[240px] sm:max-w-[300px]">
                            <canvas id="assetChart"></canvas>
                        </div>

                        <div class="mt-5 hidden space-y-3 sm:block">
                            @foreach($assetChartLabels as $index => $label)
                                <div class="flex items-center justify-between gap-3 text-sm">
                                    <div class="flex items-center gap-2">
                                        <span class="h-3 w-3 shrink-0 rounded-full"
                                            style="background-color: {{ ['#526FE5', '#8565DB', '#65C9A2', '#E9A6BD'][$index % 4] }}">
                                        </span>
                                        <span class="font-semibold text-[#657092]">
                                            {{ $label }}
                                        </span>
                                    </div>

                                    <span class="font-bold text-[#35416B]">
                                        Rp {{ number_format($assetChartData[$index], 0, ',', '.') }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="flex min-h-[150px] flex-col items-center justify-center px-1 text-center sm:min-h-[240px]">
                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-[#EEF0FF] text-[#526FE5]">
                                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor" stroke-width="1.7">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3.75 7.5h16.5m-16.5 0A2.25 2.25 0 015.999 5.25h12.002A2.25 2.25 0 0120.25 7.5v9A2.25 2.25 0 0118.001 18.75H5.999A2.25 2.25 0 013.75 16.5v-9z"/>
                                </svg>
                            </div>
                            <p class="mt-4 text-sm font-bold text-[#52608A]">
                                No assets to display
                            </p>
                            <p class="mt-1 text-xs text-[#A0A8C0]">
                                Add an account to see your asset distribution.
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </section>

        {{-- Chart.js --}}
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <script>
        document.addEventListener('DOMContentLoaded', function () {
            const chartColors = [
                '#526FE5',
                '#8565DB',
                '#65C9A2',
                '#E99AAF',
                '#F0B66D',
                '#70B8C4',
                '#A5A9D6'
            ];

            const formatRupiah = (value) => {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
            };

            // Cash Flow Chart
            const cashFlowCanvas = document.getElementById('cashFlowChart');

            if (cashFlowCanvas) {
                new Chart(cashFlowCanvas, {
                    type: 'bar',
                    data: {
                        labels: @json($cashFlowLabels),
                        datasets: [
                            {
                                label: 'Income',
                                data: @json($cashFlowIncome),
                                backgroundColor: '#65C9A2',
                                borderRadius: 7,
                                maxBarThickness: 25
                            },
                            {
                                label: 'Expense',
                                data: @json($cashFlowExpense),
                                backgroundColor: '#E99AAF',
                                borderRadius: 7,
                                maxBarThickness: 25
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            intersect: false,
                            mode: 'index'
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.dataset.label + ': ' +
                                            formatRupiah(context.raw);
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    color: '#9AA3BD',
                                    font: {
                                        family: 'Plus Jakarta Sans',
                                        size: 11
                                    }
                                },
                                border: {
                                    display: false
                                }
                            },
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: '#F0F2FA'
                                },
                                ticks: {
                                    color: '#9AA3BD',
                                    font: {
                                        family: 'Plus Jakarta Sans',
                                        size: 10
                                    },
                                    callback: function(value) {
                                        return new Intl.NumberFormat('id-ID', {
                                            notation: 'compact'
                                        }).format(value);
                                    }
                                },
                                border: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            }

            // Expense Breakdown Chart
            const expenseCanvas = document.getElementById('expenseChart');

            if (expenseCanvas) {
                new Chart(expenseCanvas, {
                    type: 'doughnut',
                    data: {
                        labels: @json($expenseChartLabels),
                        datasets: [{
                            data: @json($expenseChartData),
                            backgroundColor: chartColors,
                            borderColor: '#FFFFFF',
                            borderWidth: 4,
                            hoverOffset: 7
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '68%',
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.label + ': ' +
                                            formatRupiah(context.raw);
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // Asset Distribution Chart
            const assetCanvas = document.getElementById('assetChart');

            if (assetCanvas) {
                new Chart(assetCanvas, {
                    type: 'doughnut',
                    data: {
                        labels: @json($assetChartLabels),
                        datasets: [{
                            data: @json($assetChartData),
                            backgroundColor: ['#526FE5', '#8565DB', '#65C9A2', '#E9A6BD'],
                            borderColor: '#FFFFFF',
                            borderWidth: 4,
                            hoverOffset: 7
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '68%',
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.label + ': ' +
                                            formatRupiah(context.raw);
                                    }
                                }
                            }
                        }
                    }
                });
            }
        });
        </script>

    </div>
</x-app-layout>