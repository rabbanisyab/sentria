<x-app-layout>
    <div class="min-h-screen bg-[#EEF2FF] py-6 sm:py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- HEADER --}}
            <div class="flex items-center gap-3 mb-7">
                <div class="w-12 h-12 shrink-0 rounded-2xl bg-gradient-to-br from-[#526FE5] to-[#8565DB] flex items-center justify-center shadow-[4px_4px_10px_#cbd2ed,-4px_-4px_10px_#ffffff]">
                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                        <rect x="3" y="5" width="18" height="14" rx="2.5"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="m15 13 2-2 2 2-2 2-2 .5.5-2.5Z"/>
                    </svg>
                </div>

                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-[#26345C]">
                        Edit Account
                    </h1>
                    <p class="text-xs sm:text-sm text-[#8791AD] mt-1">
                        Update your account information and balance.
                    </p>
                </div>
            </div>

            {{-- FORM CARD --}}
            <div class="clay-card rounded-3xl overflow-hidden">
                <div class="h-1.5 bg-gradient-to-r from-[#526FE5] to-[#8565DB]"></div>

                <div class="p-5 sm:p-7">
                    <form action="{{ route('accounts.update', $account->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- ACCOUNT NAME --}}
                        <div class="mb-5">
                            <label for="name" class="block text-sm font-semibold text-[#26345C] mb-2">
                                Account Name
                            </label>

                            <input
                                id="name"
                                type="text"
                                name="name"
                                value="{{ old('name', $account->name) }}"
                                placeholder="e.g. BCA, GoPay, Cash"
                                class="clay-input w-full rounded-xl px-4 py-3 text-sm text-[#26345C] placeholder:text-[#A5ADC3] focus:outline-none focus:ring-2 focus:ring-[#526FE5]/20"
                            >

                            @error('name')
                                <p class="text-xs text-[#D65B7A] mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- ACCOUNT TYPE --}}
                        <div class="mb-5">
                            <label for="type" class="block text-sm font-semibold text-[#26345C] mb-2">
                                Account Type
                            </label>

                            <div class="relative">
                                <select
                                    id="type"
                                    name="type"
                                    required
                                    class="clay-input w-full rounded-xl px-4 py-3 text-sm text-[#26345C] focus:outline-none focus:ring-2 focus:ring-[#526FE5]/20"
                                >
                                    <option value="">Pilih jenis akun</option>
                                    <option value="bank" @selected(old('type', $account->type) === 'bank')>Bank</option>
                                    <option value="ewallet" @selected(old('type', $account->type) === 'ewallet')>E-Wallet</option>
                                    <option value="cash" @selected(old('type', $account->type) === 'cash')>Cash</option>
                                    <option value="electronic_card" @selected(old('type', $account->type) === 'electronic_card')>Electronic Card</option>
                                </select>

                                <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-[#8791AD]">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m19 9-7 7-7-7"/>
                                    </svg>
                                </div>
                            </div>

                            @error('type')
                                <p class="text-xs text-[#D65B7A] mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- CURRENT BALANCE --}}
                        <div class="mb-7">
                            <label for="balance" class="block text-sm font-semibold text-[#26345C] mb-2">
                                Current Balance
                            </label>

                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-semibold text-[#8791AD]">
                                    Rp
                                </span>

                                <input
                                    id="balance"
                                    type="number"
                                    name="balance"
                                    value="{{ old('balance', $account->balance) }}"
                                    min="0"
                                    placeholder="0"
                                    class="clay-input w-full rounded-xl pl-11 pr-4 py-3 text-sm text-[#26345C] placeholder:text-[#A5ADC3] focus:outline-none focus:ring-2 focus:ring-[#526FE5]/20"
                                >
                            </div>

                            @error('balance')
                                <p class="text-xs text-[#D65B7A] mt-1.5">{{ $message }}</p>
                            @enderror

                            <p class="text-xs text-[#8791AD] mt-2">
                                Update the current balance of this account.
                            </p>
                        </div>

                        {{-- BUTTONS --}}
                        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
                            <a
                                href="{{ route('accounts.index') }}"
                                class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-3 rounded-xl border border-[#E3E7F5] bg-white text-sm font-semibold text-[#687493] hover:bg-[#F6F7FF] transition"
                            >
                                Cancel
                            </a>

                            <button
                                type="submit"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-gradient-to-r from-[#526FE5] to-[#8565DB] text-white text-sm font-semibold shadow-[3px_3px_8px_#cbd2ed,-3px_-3px_8px_#ffffff] hover:opacity-90 transition"
                            >
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 12.75 4.25 4.25L19 7.25"/>
                                </svg>
                                Update Account
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>