<x-app-layout>
    <div class="mx-auto max-w-2xl">

        {{-- Back --}}
        <a href="{{ route('transactions.index') }}"
           class="mb-6 inline-flex items-center gap-2 text-sm font-semibold text-[#8791AD] transition hover:text-[#526FE5]">

            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                 stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M15 19l-7-7 7-7"/>
            </svg>

            Back to Transactions
        </a>

        {{-- Heading --}}
        <section class="mb-7">
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center
                    rounded-2xl bg-[#DCEBFF] text-[#526FE5]
                    shadow-[4px_4px_10px_rgba(82,111,229,0.08)]">

                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M7 7h11l-3-3m3 3l-3 3"/>
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M17 17H6l3 3m-3-3l3-3"/>
                    </svg>
                </div>

                <div>
                    <p class="text-sm font-semibold text-[#526FE5]">Transaction</p>

                    <h1 class="mt-0.5 text-2xl font-extrabold tracking-tight text-[#26345C] sm:text-3xl">
                        Add Transfer
                    </h1>

                    <p class="mt-1 text-sm text-[#8791AD]">
                        Move money between your accounts.
                    </p>
                </div>
            </div>
        </section>

        {{-- Form Card --}}
        <div class="overflow-hidden rounded-[26px] border border-white bg-white
            shadow-[6px_6px_20px_rgba(82,111,229,0.07),-4px_-4px_14px_rgba(255,255,255,0.9)]">

            <div class="h-1.5 bg-gradient-to-r from-[#526FE5] to-[#9B8BEE]"></div>

            <div class="p-5 sm:p-7">
                <form method="POST"
                      action="{{ route('transactions.store.transfer') }}"
                      class="space-y-5">

                    @csrf

                    {{-- From Account --}}
                    <div>
                        <label for="from_account_id"
                               class="mb-2 block text-sm font-bold text-[#35416B]">
                            From Account
                        </label>

                        <x-custom-select
                                id="from_account_id"
                                name="from_account_id"
                                :selected="old('from_account_id')"
                                placeholder="Select account"
                                :options="$accounts->map(fn ($account) => [
                                    'value' => $account->id,
                                    'label' => $account->name . ' — Rp ' . number_format($account->balance, 0, ',', '.'),
                                ])->values()->all()"
                                required
                            />

                        @error('from_account_id')
                            <p class="mt-2 text-xs font-medium text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Transfer Indicator --}}
                    <div class="flex items-center gap-3 px-1">
                        <div class="h-px flex-1 bg-[#EEF0F8]"></div>

                        <div class="flex h-9 w-9 items-center justify-center rounded-xl
                            bg-[#EEF0FF] text-[#526FE5]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M12 5v14m-7-7l7 7 7-7"/>
                            </svg>
                        </div>

                        <div class="h-px flex-1 bg-[#EEF0F8]"></div>
                    </div>

                    {{-- To Account --}}
                    <div>
                        <label for="to_account_id"
                               class="mb-2 block text-sm font-bold text-[#35416B]">
                            To Account
                        </label>

                        <x-custom-select
                                id="to_account_id"
                                name="to_account_id"
                                :selected="old('to_account_id')"
                                placeholder="Select account"
                                :options="$accounts->map(fn ($account) => [
                                    'value' => $account->id,
                                    'label' => $account->name . ' — Rp ' . number_format($account->balance, 0, ',', '.'),
                                ])->values()->all()"
                                required
                            />

                        @error('to_account_id')
                            <p class="mt-2 text-xs font-medium text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Amount --}}
                    <div>
                        <label for="amount"
                               class="mb-2 block text-sm font-bold text-[#35416B]">
                            Amount
                        </label>

                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2
                                text-sm font-bold text-[#8791AD]">
                                Rp
                            </span>

                            <input id="amount" type="number" name="amount"
                                   value="{{ old('amount') }}" min="1"
                                   required placeholder="0"
                                   class="w-full rounded-xl border border-[#E4E8F5]
                                   bg-[#F8F9FF] py-3 pl-12 pr-4 text-sm
                                   font-semibold text-[#35416B] shadow-sm transition
                                   placeholder:text-[#B5BDD2] focus:border-[#526FE5]
                                   focus:bg-white focus:ring-2 focus:ring-[#526FE5]/10">
                        </div>

                        @error('amount')
                            <p class="mt-2 text-xs font-medium text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Admin Fee --}}
                    <div>
                        <label for="admin_fee"
                               class="mb-2 block text-sm font-bold text-[#35416B]">
                            Admin Fee
                            <span class="font-normal text-[#A3ABC2]">(Optional)</span>
                        </label>

                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2
                                text-sm font-bold text-[#8791AD]">
                                Rp
                            </span>

                            <input id="admin_fee" type="number" name="admin_fee"
                                   value="{{ old('admin_fee', 0) }}" min="0"
                                   placeholder="0"
                                   class="w-full rounded-xl border border-[#E4E8F5]
                                   bg-[#F8F9FF] py-3 pl-12 pr-4 text-sm
                                   font-semibold text-[#35416B] shadow-sm transition
                                   placeholder:text-[#B5BDD2] focus:border-[#526FE5]
                                   focus:bg-white focus:ring-2 focus:ring-[#526FE5]/10">
                        </div>

                        @error('admin_fee')
                            <p class="mt-2 text-xs font-medium text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Date --}}
                    <div>
                        <label for="transaction_date"
                               class="mb-2 block text-sm font-bold text-[#35416B]">
                            Date
                        </label>

                        <input id="transaction_date" type="date"
                               name="transaction_date"
                               value="{{ old('transaction_date', now()->format('Y-m-d')) }}"
                               required
                               class="w-full rounded-xl border border-[#E4E8F5]
                               bg-[#F8F9FF] px-4 py-3 text-sm text-[#35416B]
                               shadow-sm transition focus:border-[#526FE5]
                               focus:bg-white focus:ring-2 focus:ring-[#526FE5]/10">

                        @error('transaction_date')
                            <p class="mt-2 text-xs font-medium text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Submit --}}
                    <div class="border-t border-[#EEF0F8] pt-5">
                        <button type="submit"
                                class="flex w-full items-center justify-center gap-2
                                rounded-xl bg-gradient-to-r from-[#526FE5] to-[#8565DB]
                                px-5 py-3.5 text-sm font-bold text-white
                                shadow-lg shadow-[#526FE5]/15 transition
                                hover:-translate-y-0.5 hover:shadow-xl active:translate-y-0">

                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                 stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M7 7h11l-3-3m3 3l-3 3"/>
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M17 17H6l3 3m-3-3l3-3"/>
                            </svg>

                            Add Transfer
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>