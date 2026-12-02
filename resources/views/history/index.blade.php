<x-app-layout>

    @php
        $monthNames = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $sortedTransactions = $transactions->sortByDesc('transaction_date');

        $groupedTransactions = $sortedTransactions->groupBy(function ($transaction) {
            return \Carbon\Carbon::parse($transaction->transaction_date)->format('Y-m-d');
        });

        $availableYears = $transactions
            ->map(function ($transaction) {
                return \Carbon\Carbon::parse($transaction->transaction_date)->format('Y');
            })
            ->unique()
            ->sortDesc()
            ->values();
    @endphp

    <div class="min-h-screen pb-32 md:pb-10">
        <div class="mx-auto max-w-5xl px-4 py-6 sm:px-6 sm:py-8 lg:px-8">

            {{-- PAGE HEADER --}}
            <section class="mb-7">
                <div class="flex items-center gap-4">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center
                        rounded-2xl bg-gradient-to-br from-[#526FE5] to-[#8565DB]
                        text-white shadow-lg shadow-[#526FE5]/20">

                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v6l4 2"/>
                            <circle cx="12" cy="12" r="8.25"/>
                        </svg>
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-[#526FE5]">
                            Your Financial Activity
                        </p>

                        <h1 class="text-2xl font-extrabold tracking-tight text-[#26345C] sm:text-3xl">
                            Transaction History
                        </h1>

                        <p class="mt-1 text-sm text-[#8791AD]">
                            View your income, expenses, and transfers.
                        </p>
                    </div>
                </div>
            </section>

            {{-- FILTER CARD --}}
            <div class="relative z-30 mb-6 sm:mb-7">

                {{-- Desktop Filter Card --}}
                <div class="hidden sm:block relative overflow-visible bg-white rounded-2xl border border-white/80 shadow-sm">

                    <div class="h-1.5 bg-gradient-to-r from-[#526FE5] to-[#8565DB] rounded-t-2xl"></div>

                    <div class="p-5">
                        <div class="flex items-center gap-2 mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                fill="none" viewBox="0 0 24 24"
                                stroke-width="1.7" stroke="currentColor"
                                class="w-5 h-5 text-[#526FE5]">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 4.5h18M6 9h12M10 13.5h4M11 18h2" />
                            </svg>
                            <h2 class="font-semibold text-[#26345C]">
                                Filter Transactions
                            </h2>
                        </div>

                        <div class="grid grid-cols-2 gap-4">

                            {{-- MONTH --}}
                            <div class="relative">
                                <label class="block text-sm font-medium text-[#8791AD] mb-2">
                                    Month
                                </label>

                                <button type="button"
                                        id="monthDropdownButton"
                                        class="w-full flex items-center justify-between rounded-xl border border-[#E8EBF7] bg-[#F8F9FF] px-4 py-3 text-sm font-medium text-[#26345C] hover:border-[#526FE5] transition">
                                    <span id="monthDropdownText">All Months</span>
                                    <svg id="monthDropdownArrow"
                                        xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 24 24"
                                        stroke-width="2" stroke="currentColor"
                                        class="w-4 h-4 text-[#8791AD] transition-transform duration-200">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m6 9 6 6 6-6" />
                                    </svg>
                                </button>

                                <div id="monthDropdown"
                                    class="hidden absolute left-0 right-0 top-full mt-2 bg-white border border-[#E8EBF7] rounded-xl shadow-lg overflow-y-auto max-h-64 z-50">

                                    <div data-value="all" data-label="All Months"
                                        class="month-option px-4 py-3 text-sm text-[#26345C] cursor-pointer hover:bg-[#F0F2FF]">
                                        All Months
                                    </div>

                                    @foreach($monthNames as $number => $name)
                                        <div data-value="{{ $number }}" data-label="{{ $name }}"
                                            class="month-option px-4 py-3 text-sm text-[#26345C] cursor-pointer hover:bg-[#F0F2FF]">
                                            {{ $name }}
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            {{-- YEAR --}}
                            <div class="relative">
                                <label class="block text-sm font-medium text-[#8791AD] mb-2">
                                    Year
                                </label>

                                <button type="button"
                                        id="yearDropdownButton"
                                        class="w-full flex items-center justify-between rounded-xl border border-[#E8EBF7] bg-[#F8F9FF] px-4 py-3 text-sm font-medium text-[#26345C] hover:border-[#526FE5] transition">
                                    <span id="yearDropdownText">All Years</span>
                                    <svg id="yearDropdownArrow"
                                        xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 24 24"
                                        stroke-width="2" stroke="currentColor"
                                        class="w-4 h-4 text-[#8791AD] transition-transform duration-200">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m6 9 6 6 6-6" />
                                    </svg>
                                </button>

                                <div id="yearDropdown"
                                    class="hidden absolute left-0 right-0 top-full mt-2 bg-white border border-[#E8EBF7] rounded-xl shadow-lg overflow-hidden z-50">

                                    <div data-value="all" data-label="All Years"
                                        class="year-option px-4 py-3 text-sm text-[#26345C] cursor-pointer hover:bg-[#F0F2FF]">
                                        All Years
                                    </div>

                                    @foreach($availableYears as $year)
                                        <div data-value="{{ $year }}" data-label="{{ $year }}"
                                            class="year-option px-4 py-3 text-sm text-[#26345C] cursor-pointer hover:bg-[#F0F2FF]">
                                            {{ $year }}
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                {{-- Mobile Compact Filter --}}
                <div class="sm:hidden flex items-center justify-between gap-3">

                    <div class="flex items-center gap-1.5 text-[#8791AD]">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 24 24"
                            stroke-width="1.8" stroke="currentColor"
                            class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 4.5h18M6 9h12M10 13.5h4M11 18h2" />
                        </svg>
                        <span class="text-xs font-medium">Filter</span>
                    </div>

                    <div class="flex items-center gap-2">

                {{-- MOBILE MONTH --}}
                <div class="relative">
                    <button type="button"
                            id="monthDropdownButtonMobile"
                            class="flex items-center gap-2 rounded-xl bg-white border border-[#E8EBF7] px-3 py-2.5 text-xs font-semibold text-[#526FE5] shadow-sm">
                        <span id="monthDropdownTextMobile">All Months</span>
                        <svg id="monthDropdownArrowMobile"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 24 24"
                            stroke-width="2" stroke="currentColor"
                            class="w-3.5 h-3.5 transition-transform duration-200">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m6 9 6 6 6-6" />
                        </svg>
                    </button>

                    <div id="monthDropdownMobile"
                        class="hidden absolute right-0 top-full mt-2 w-44 bg-white border border-[#E8EBF7] rounded-xl shadow-lg overflow-y-auto max-h-64 z-50">

                        <div data-value="all" data-label="All Months"
                            class="month-option px-4 py-3 text-sm text-[#26345C] cursor-pointer hover:bg-[#F0F2FF]">
                            All Months
                        </div>

                        @foreach($monthNames as $number => $name)
                            <div data-value="{{ $number }}" data-label="{{ $name }}"
                                class="month-option px-4 py-3 text-sm text-[#26345C] cursor-pointer hover:bg-[#F0F2FF]">
                                {{ $name }}
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- MOBILE YEAR --}}
                <div class="relative">
                    <button type="button"
                            id="yearDropdownButtonMobile"
                            class="flex items-center gap-2 rounded-xl bg-white border border-[#E8EBF7] px-3 py-2.5 text-xs font-semibold text-[#526FE5] shadow-sm">
                        <span id="yearDropdownTextMobile">All Years</span>
                        <svg id="yearDropdownArrowMobile"
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none" viewBox="0 0 24 24"
                            stroke-width="2" stroke="currentColor"
                            class="w-3.5 h-3.5 transition-transform duration-200">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="m6 9 6 6 6-6" />
                        </svg>
                    </button>

                    <div id="yearDropdownMobile"
                        class="hidden absolute right-0 top-full mt-2 w-36 bg-white border border-[#E8EBF7] rounded-xl shadow-lg overflow-hidden z-50">

                        <div data-value="all" data-label="All Years"
                            class="year-option px-4 py-3 text-sm text-[#26345C] cursor-pointer hover:bg-[#F0F2FF]">
                            All Years
                        </div>

                        @foreach($availableYears as $year)
                            <div data-value="{{ $year }}" data-label="{{ $year }}"
                                class="year-option px-4 py-3 text-sm text-[#26345C] cursor-pointer hover:bg-[#F0F2FF]">
                                {{ $year }}
                            </div>
                        @endforeach
                    </div>
                </div>

                    </div>
                </div>

            </div>

            {{-- TRANSACTION LIST --}}
            @if($transactions->count() > 0)

                <div id="transactionList" class="space-y-8">

                    @foreach($groupedTransactions as $date => $dateTransactions)

                        @php
                            $dateObject = \Carbon\Carbon::parse($date);
                            $day = $dateObject->format('d');
                            $month = (int) $dateObject->format('m');
                            $year = $dateObject->format('Y');

                            $displayDate = $day . ' ' . $monthNames[$month] . ' ' . $year;
                        @endphp

                        {{-- DATE GROUP --}}
                        <div class="transaction-date-group"
                             data-month="{{ $month }}"
                             data-year="{{ $year }}">

                            {{-- DATE HEADER --}}
                            <div class="mb-3 flex items-center gap-3">
                                <div class="flex shrink-0 items-center gap-2">
                                    <div class="h-2.5 w-2.5 rounded-full bg-[#8565DB]"></div>

                                    <h3 class="text-sm font-extrabold text-[#35416B]">
                                        {{ $displayDate }}
                                    </h3>
                                </div>

                                <div class="h-px flex-1 bg-[#E8EAF4]"></div>
                            </div>

                            {{-- TRANSACTION CARD --}}
                            <div class="overflow-hidden rounded-[22px] border border-white
                                bg-white shadow-[4px_4px_16px_rgba(82,111,229,0.06)]">

                                @foreach($dateTransactions as $transaction)

                                    <div class="transaction-item border-b border-[#F0F1F8]
                                        px-4 py-4 transition last:border-b-0
                                        hover:bg-[#F8F9FF]/70 sm:px-5">

                                        <div class="flex items-start gap-3 sm:gap-4">

                                            {{-- TIMELINE --}}
                                            <div class="flex shrink-0 flex-col items-center pt-1">
                                                @if($transaction->type == 'income')
                                                    <div class="h-3.5 w-3.5 rounded-full
                                                        border-[3px] border-[#21966B] bg-white">
                                                    </div>
                                                @elseif($transaction->type == 'expense')
                                                    <div class="h-3.5 w-3.5 rounded-full
                                                        border-[3px] border-[#D65B7A] bg-white">
                                                    </div>
                                                @else
                                                    <div class="h-3.5 w-3.5 rounded-full
                                                        border-[3px] border-[#526FE5] bg-white">
                                                    </div>
                                                @endif

                                                @if(!$loop->last)
                                                    <div class="mt-1 min-h-8 w-px flex-1 bg-[#E8EAF4]"></div>
                                                @endif
                                            </div>

                                            {{-- TRANSACTION CONTENT --}}
                                            <div class="min-w-0 flex-1">
                                                <div class="flex items-start justify-between gap-3">

                                                    {{-- LEFT INFORMATION --}}
                                                    <div class="min-w-0 flex-1">

                                                        @if($transaction->type == 'transfer')

                                                            <span class="inline-flex items-center gap-1.5
                                                                rounded-full bg-[#DCEBFF] px-2.5 py-1
                                                                text-[11px] font-bold text-[#526FE5]">

                                                                <svg class="h-3 w-3" fill="none"
                                                                     viewBox="0 0 24 24"
                                                                     stroke="currentColor" stroke-width="2">
                                                                    <path stroke-linecap="round"
                                                                          stroke-linejoin="round"
                                                                          d="M7 7h11l-3-3m3 3l-3 3"/>
                                                                    <path stroke-linecap="round"
                                                                          stroke-linejoin="round"
                                                                          d="M17 17H6l3 3m-3-3l3-3"/>
                                                                </svg>

                                                                Transfer
                                                            </span>

                                                            <h4 class="mt-2 break-words text-sm
                                                                font-bold text-[#35416B] sm:text-base">

                                                                {{ $transaction->fromAccount?->name ?? '-' }}

                                                                <svg class="mx-1 inline-block h-4 w-4 text-[#8565DB]" fill="none" viewBox="0 0 24 24"
                                                                    stroke="currentColor" stroke-width="1.8">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                                                                </svg>
                                                                {{ $transaction->toAccount?->name ?? '-' }}
                                                            </h4>

                                                        @else

                                                            @if($transaction->type == 'income')
                                                                <span class="inline-flex items-center gap-1.5
                                                                    rounded-full bg-[#DFF5ED] px-2.5 py-1
                                                                    text-[11px] font-bold text-[#21966B]">

                                                                    <svg class="h-3 w-3" fill="none"
                                                                         viewBox="0 0 24 24"
                                                                         stroke="currentColor" stroke-width="2">
                                                                        <path stroke-linecap="round"
                                                                              stroke-linejoin="round"
                                                                              d="M12 6v12m6-6H6"/>
                                                                    </svg>

                                                                    Income
                                                                </span>
                                                            @else
                                                                <span class="inline-flex items-center gap-1.5
                                                                    rounded-full bg-[#FCE5EC] px-2.5 py-1
                                                                    text-[11px] font-bold text-[#D65B7A]">

                                                                    <svg class="h-3 w-3" fill="none"
                                                                         viewBox="0 0 24 24"
                                                                         stroke="currentColor" stroke-width="2">
                                                                        <path stroke-linecap="round"
                                                                              stroke-linejoin="round"
                                                                              d="M6 12h12"/>
                                                                    </svg>

                                                                    Expense
                                                                </span>
                                                            @endif

                                                            <h4 class="mt-2 break-words text-sm
                                                                font-bold text-[#35416B] sm:text-base">
                                                                {{ $transaction->category?->name ?? ucfirst($transaction->type) }}
                                                            </h4>

                                                            @if($transaction->description)
                                                                <p class="mt-1 break-words text-xs
                                                                    leading-relaxed text-[#8791AD] sm:text-sm">
                                                                    {{ $transaction->description }}
                                                                </p>
                                                            @endif

                                                            <p class="mt-1.5 flex items-center gap-1.5
                                                                text-xs text-[#A3ABC2]">

                                                                <svg class="h-3.5 w-3.5 shrink-0"
                                                                     fill="none" viewBox="0 0 24 24"
                                                                     stroke="currentColor" stroke-width="1.7">
                                                                    <path stroke-linecap="round"
                                                                          stroke-linejoin="round"
                                                                          d="M3 10h18M5 6h14a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2Z"/>
                                                                </svg>

                                                                {{ $transaction->account?->name ?? '-' }}
                                                            </p>

                                                        @endif
                                                    </div>

                                                    {{-- AMOUNT --}}
                                                    <div class="shrink-0 text-right">

                                                        @if($transaction->type == 'income')

                                                            <p class="whitespace-nowrap text-sm
                                                                font-extrabold text-[#21966B] sm:text-base">
                                                                + Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                                            </p>

                                                        @elseif($transaction->type == 'expense')

                                                            <p class="whitespace-nowrap text-sm
                                                                font-extrabold text-[#D65B7A] sm:text-base">
                                                                - Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                                            </p>

                                                        @else

                                                            <p class="whitespace-nowrap text-sm
                                                                font-extrabold text-[#526FE5] sm:text-base">
                                                                Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                                            </p>

                                                            @if($transaction->admin_fee > 0)
                                                                <p class="mt-1 whitespace-nowrap text-[10px]
                                                                    font-semibold text-[#D65B7A] sm:text-xs">
                                                                    Admin Fee -Rp {{ number_format($transaction->admin_fee, 0, ',', '.') }}
                                                                </p>
                                                            @endif

                                                        @endif
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                @endforeach
                            </div>
                        </div>

                    @endforeach
                </div>

                {{-- NO FILTER RESULT --}}
                <div id="noFilterResult"
                     class="mt-5 hidden rounded-[22px] border border-white
                     bg-white px-5 py-14 text-center
                     shadow-[4px_4px_16px_rgba(82,111,229,0.06)]">

                    <div class="mx-auto mb-4 flex h-14 w-14 items-center
                        justify-center rounded-2xl bg-[#EEF0FF] text-[#8565DB]">

                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="1.7">
                            <circle cx="11" cy="11" r="7"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="m16 16 4 4"/>
                        </svg>
                    </div>

                    <h4 class="font-bold text-[#35416B]">
                        No transactions found
                    </h4>

                    <p class="mt-1 text-sm text-[#8791AD]">
                        There are no transactions for the selected period.
                    </p>
                </div>

            @else

                {{-- EMPTY STATE --}}
                <div class="overflow-hidden rounded-[24px] border border-white
                    bg-white shadow-[6px_6px_20px_rgba(82,111,229,0.07)]">

                    <div class="h-1.5 bg-gradient-to-r from-[#526FE5] to-[#8565DB]"></div>

                    <div class="px-5 py-16 text-center">
                        <div class="mx-auto mb-5 flex h-16 w-16 items-center
                            justify-center rounded-2xl bg-[#EEF0FF] text-[#8565DB]">

                            <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor" stroke-width="1.7">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M12 6v12m6-6H6"/>
                                <circle cx="12" cy="12" r="9"/>
                            </svg>
                        </div>

                        <h4 class="text-lg font-extrabold text-[#26345C]">
                            No transactions yet
                        </h4>

                        <p class="mx-auto mt-2 max-w-sm text-sm leading-relaxed text-[#8791AD]">
                            Start recording your income, expenses, and transfers.
                        </p>
                    </div>
                </div>

            @endif

            {{-- SUCCESS MESSAGE --}}
            @if(session('success'))
                <div class="mt-5 flex items-center gap-3 rounded-xl
                    border border-[#C9EBDD] bg-[#DFF5ED] px-4 py-3
                    text-sm font-medium text-[#21966B]">

                    <svg class="h-5 w-5 shrink-0" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="m5 12 4 4L19 6"/>
                    </svg>

                    {{ session('success') }}
                </div>
            @endif

        </div>
    </div>

    {{-- FILTER SCRIPT --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const monthButton = document.getElementById('monthDropdownButton');
            const monthDropdown = document.getElementById('monthDropdown');
            const monthText = document.getElementById('monthDropdownText');
            const monthArrow = document.getElementById('monthDropdownArrow');

            const yearButton = document.getElementById('yearDropdownButton');
            const yearDropdown = document.getElementById('yearDropdown');
            const yearText = document.getElementById('yearDropdownText');
            const yearArrow = document.getElementById('yearDropdownArrow');

            const monthButtonMobile = document.getElementById('monthDropdownButtonMobile');
            const monthTextMobile = document.getElementById('monthDropdownTextMobile');
            const monthArrowMobile = document.getElementById('monthDropdownArrowMobile');

            const yearButtonMobile = document.getElementById('yearDropdownButtonMobile');
            const yearTextMobile = document.getElementById('yearDropdownTextMobile');
            const yearArrowMobile = document.getElementById('yearDropdownArrowMobile');

            const monthDropdownMobile = document.getElementById('monthDropdownMobile');
            const yearDropdownMobile = document.getElementById('yearDropdownMobile');

            const dateGroups = document.querySelectorAll('.transaction-date-group');
            const noFilterResult = document.getElementById('noFilterResult');

            let selectedMonth = 'all';
            let selectedYear = 'all';

            const activeClasses = [
                'bg-[#EEF0FF]',
                'text-[#526FE5]',
                'font-bold'
            ];

            function openDropdown(dropdown, arrow) {
                dropdown.classList.remove('hidden');
                arrow.classList.add('rotate-180');
            }

            function closeDropdown(dropdown, arrow) {
                dropdown.classList.add('hidden');
                arrow.classList.remove('rotate-180');
            }

            function toggleDropdown(dropdown, arrow) {
                if (dropdown.classList.contains('hidden')) {
                    openDropdown(dropdown, arrow);
                } else {
                    closeDropdown(dropdown, arrow);
                }
            }

            function selectOption(options, selectedOption) {
                options.forEach(function (option) {
                    option.classList.remove(...activeClasses);
                });

                selectedOption.classList.add(...activeClasses);
            }

            function filterTransactions() {
                let visibleGroups = 0;

                dateGroups.forEach(function (group) {
                    const groupMonth = group.dataset.month;
                    const groupYear = group.dataset.year;

                    const monthMatches =
                        selectedMonth === 'all' ||
                        selectedMonth === groupMonth;

                    const yearMatches =
                        selectedYear === 'all' ||
                        selectedYear === groupYear;

                    if (monthMatches && yearMatches) {
                        group.classList.remove('hidden');
                        visibleGroups++;
                    } else {
                        group.classList.add('hidden');
                    }
                });

                if (noFilterResult) {
                    noFilterResult.classList.toggle('hidden', visibleGroups > 0);
                }
            }

            // Month dropdown
            monthButton?.addEventListener('click', function (event) {
                event.stopPropagation();

                closeDropdown(yearDropdown, yearArrow);
                toggleDropdown(monthDropdown, monthArrow);
            });

            // Year dropdown
            yearButton?.addEventListener('click', function (event) {
                event.stopPropagation();

                closeDropdown(monthDropdown, monthArrow);
                toggleDropdown(yearDropdown, yearArrow);
            });

            /* MOBILE MONTH BUTTON */
            monthButtonMobile.addEventListener('click', function (event) {
                event.stopPropagation();

                closeDropdown(yearDropdownMobile, yearArrowMobile);

                toggleDropdown(monthDropdownMobile, monthArrowMobile);
            });

            /* MOBILE YEAR BUTTON */
            yearButtonMobile.addEventListener('click', function (event) {
                event.stopPropagation();

                closeDropdown(monthDropdownMobile, monthArrowMobile);

                toggleDropdown(yearDropdownMobile, yearArrowMobile);
            });

            // Month options
            const monthOptions = document.querySelectorAll('.month-option');

            monthOptions.forEach(function (option) {
                option.addEventListener('click', function () {
                    selectedMonth = this.dataset.value;
                    monthText.textContent = this.dataset.label;
                    monthTextMobile.textContent = this.dataset.label;

                    selectOption(monthOptions, this);
                    closeDropdown(monthDropdown, monthArrow);

                    filterTransactions();
                    closeDropdown(monthDropdownMobile, monthArrowMobile);
                });
            });

            // Year options
            const yearOptions = document.querySelectorAll('.year-option');

            yearOptions.forEach(function (option) {
                option.addEventListener('click', function () {
                    selectedYear = this.dataset.value;
                    yearText.textContent = this.dataset.label;
                    yearTextMobile.textContent = this.dataset.label;

                    selectOption(yearOptions, this);
                    closeDropdown(yearDropdown, yearArrow);

                    filterTransactions();
                    closeDropdown(yearDropdownMobile, yearArrowMobile);
                });
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', function () {
                closeDropdown(monthDropdown, monthArrow);
                closeDropdown(yearDropdown, yearArrow);
                closeDropdown(monthDropdownMobile, monthArrowMobile);
                closeDropdown(yearDropdownMobile, yearArrowMobile);
            });

            // Prevent dropdown from closing when clicked inside
            monthDropdown?.addEventListener('click', function (event) {
                event.stopPropagation();
            });

            yearDropdown?.addEventListener('click', function (event) {
                event.stopPropagation();
            });

            monthDropdownMobile.addEventListener('click', function (event) {
                event.stopPropagation();
            });

            yearDropdownMobile.addEventListener('click', function (event) {
                event.stopPropagation();
            });

        });
    </script>

</x-app-layout>