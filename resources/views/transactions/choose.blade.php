<x-app-layout>
    <div class="mx-auto max-w-5xl space-y-7">

        {{-- Heading --}}
        <section class="text-center">
            <div class="mx-auto flex h-16 w-16 items-center justify-center
                rounded-[22px] bg-gradient-to-br from-[#526FE5] to-[#8565DB]
                text-white shadow-lg shadow-[#526FE5]/20">

                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="1.7">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M7 7h10M7 12h10M7 17h6"/>
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M4 4h16v16H4z"/>
                </svg>
            </div>

            <h1 class="mt-5 text-2xl font-extrabold tracking-tight text-[#26345C] sm:text-3xl">
                Add Transaction
            </h1>

            <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-[#8791AD]">
                Choose the type of transaction you want to record.
            </p>
        </section>

        {{-- Transaction Cards --}}
        <section class="grid grid-cols-1 gap-4 md:grid-cols-3">

            {{-- Income --}}
            <a href="{{ route('transactions.create.income') }}"
               class="group block rounded-[26px] border border-white bg-white p-5
               shadow-[5px_5px_16px_rgba(82,111,229,0.07),-4px_-4px_12px_rgba(255,255,255,0.9)]
               transition duration-300 hover:-translate-y-1 hover:shadow-xl
               hover:shadow-[#21966B]/10 sm:p-6">

                <div class="flex items-center gap-4 md:block">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center
                        rounded-2xl bg-[#DFF5ED] text-[#21966B]
                        transition group-hover:scale-105 group-hover:bg-[#CFF0E3] md:mb-6">

                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M12 6v12m6-6H6"/>
                            <circle cx="12" cy="12" r="9"/>
                        </svg>
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between md:block">
                            <h2 class="text-lg font-extrabold text-[#35416B] sm:text-xl">
                                Income
                            </h2>

                            <svg class="h-5 w-5 text-[#21966B] transition
                                group-hover:translate-x-1 md:hidden"
                                fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M5 12h14m-7-7l7 7-7 7"/>
                            </svg>
                        </div>

                        <p class="mt-1 text-xs leading-relaxed text-[#929BB7] sm:text-sm md:mt-3">
                            Record money coming in, such as allowance, salary, or other income.
                        </p>

                        <div class="mt-5 hidden items-center gap-2 text-sm
                            font-bold text-[#21966B] md:flex">
                            Add Income
                            <svg class="h-4 w-4 transition group-hover:translate-x-1"
                                 fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M5 12h14m-7-7l7 7-7 7"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </a>

            {{-- Expense --}}
            <a href="{{ route('transactions.create.expense') }}"
               class="group block rounded-[26px] border border-white bg-white p-5
               shadow-[5px_5px_16px_rgba(82,111,229,0.07),-4px_-4px_12px_rgba(255,255,255,0.9)]
               transition duration-300 hover:-translate-y-1 hover:shadow-xl
               hover:shadow-[#D65B7A]/10 sm:p-6">

                <div class="flex items-center gap-4 md:block">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center
                        rounded-2xl bg-[#FCE5EC] text-[#D65B7A]
                        transition group-hover:scale-105 group-hover:bg-[#F9D8E2] md:mb-6">

                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M6 12h12"/>
                            <circle cx="12" cy="12" r="9"/>
                        </svg>
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between md:block">
                            <h2 class="text-lg font-extrabold text-[#35416B] sm:text-xl">
                                Expense
                            </h2>

                            <svg class="h-5 w-5 text-[#D65B7A] transition
                                group-hover:translate-x-1 md:hidden"
                                fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M5 12h14m-7-7l7 7-7 7"/>
                            </svg>
                        </div>

                        <p class="mt-1 text-xs leading-relaxed text-[#929BB7] sm:text-sm md:mt-3">
                            Record your daily spending, such as food, transport, or shopping.
                        </p>

                        <div class="mt-5 hidden items-center gap-2 text-sm
                            font-bold text-[#D65B7A] md:flex">
                            Add Expense
                            <svg class="h-4 w-4 transition group-hover:translate-x-1"
                                 fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M5 12h14m-7-7l7 7-7 7"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </a>

            {{-- Transfer --}}
            <a href="{{ route('transactions.create.transfer') }}"
               class="group block rounded-[26px] border border-white bg-white p-5
               shadow-[5px_5px_16px_rgba(82,111,229,0.07),-4px_-4px_12px_rgba(255,255,255,0.9)]
               transition duration-300 hover:-translate-y-1 hover:shadow-xl
               hover:shadow-[#8565DB]/10 sm:p-6">

                <div class="flex items-center gap-4 md:block">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center
                        rounded-2xl bg-[#EEE7FF] text-[#8565DB]
                        transition group-hover:scale-105 group-hover:bg-[#E4D9FF] md:mb-6">

                        <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M7 7h11l-3-3m3 3l-3 3"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  d="M17 17H6l3 3m-3-3l3-3"/>
                        </svg>
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="flex items-center justify-between md:block">
                            <h2 class="text-lg font-extrabold text-[#35416B] sm:text-xl">
                                Transfer
                            </h2>

                            <svg class="h-5 w-5 text-[#8565DB] transition
                                group-hover:translate-x-1 md:hidden"
                                fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M5 12h14m-7-7l7 7-7 7"/>
                            </svg>
                        </div>

                        <p class="mt-1 text-xs leading-relaxed text-[#929BB7] sm:text-sm md:mt-3">
                            Move money between your accounts easily and securely.
                        </p>

                        <div class="mt-5 hidden items-center gap-2 text-sm
                            font-bold text-[#8565DB] md:flex">
                            Make Transfer
                            <svg class="h-4 w-4 transition group-hover:translate-x-1"
                                 fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M5 12h14m-7-7l7 7-7 7"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </a>

        </section>
    </div>
</x-app-layout>