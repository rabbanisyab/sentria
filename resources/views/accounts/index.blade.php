<x-app-layout>

    <div class="min-h-screen bg-[#EEF2FF] pb-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">

            {{-- SUCCESS MESSAGE --}}
            @if(session('success'))
                <div class="mb-5 flex items-center gap-2 rounded-2xl
                            bg-[#DFF5ED] border border-[#BCE9D8]
                            px-4 py-3 text-sm text-[#21966B]">
                    <svg class="w-5 h-5 shrink-0" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor"
                         stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="m5 12 4 4L19 6" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            {{-- PAGE HEADER --}}
            <div class="flex items-center justify-between gap-3 mb-7">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-12 h-12 shrink-0 rounded-2xl
                                bg-gradient-to-br from-[#526FE5] to-[#8565DB]
                                flex items-center justify-center
                                shadow-[5px_5px_12px_#cbd2ed,-5px_-5px_12px_#ffffff]">
                        <svg class="w-6 h-6 text-white" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor"
                             stroke-width="1.8">
                            <rect x="3" y="5" width="18" height="14" rx="2.5" />
                            <path stroke-linecap="round" d="M3 10h18M16 14h2" />
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <h1 class="text-2xl sm:text-3xl font-bold text-[#26345C]">
                            My Accounts
                        </h1>
                        <p class="text-xs sm:text-sm text-[#8791AD] mt-1">
                            Manage your money accounts
                        </p>
                    </div>
                </div>

                <a href="{{ route('accounts.create') }}"
                   class="shrink-0 inline-flex items-center gap-1.5
                          px-3 sm:px-4 py-2.5 rounded-xl
                          bg-[#526FE5] hover:bg-[#435FD0]
                          text-white text-sm font-semibold
                          shadow-[3px_3px_8px_#cbd2ed,-3px_-3px_8px_#ffffff]
                          transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                    </svg>
                    <span>Add Account</span>
                </a>
            </div>

            {{-- EMPTY STATE --}}
            @if ($accounts->isEmpty())

                <div class="clay-card rounded-3xl p-8 sm:p-14 text-center">
                    <div class="w-16 h-16 mx-auto mb-5 rounded-2xl
                                bg-[#E8EDFF] text-[#526FE5]
                                flex items-center justify-center">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor" stroke-width="1.7">
                            <rect x="2.5" y="5" width="19" height="14" rx="2" />
                            <path stroke-linecap="round" d="M2.5 10h19" />
                        </svg>
                    </div>

                    <h3 class="text-lg font-bold text-[#26345C]">
                        No accounts yet
                    </h3>
                    <p class="text-sm text-[#8791AD] mt-2 mb-5">
                        Add your first account to start managing your money.
                    </p>

                    <a href="{{ route('accounts.create') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5
                              rounded-xl bg-[#526FE5] text-white
                              text-sm font-semibold hover:bg-[#435FD0] transition">
                        <span>+</span>
                        Add Account
                    </a>
                </div>

            @else

                @php
                    $groupedAccounts = [
                        'Bank' => collect(),
                        'E-Wallet' => collect(),
                        'Electronic Card' => collect(),
                        'Cash' => collect(),
                    ];

                    foreach ($accounts as $account) {
                        $type = strtolower(trim($account->type));

                        if (str_contains($type, 'bank')) {
                            $groupedAccounts['Bank']->push($account);
                        } elseif (
                            str_contains($type, 'wallet') ||
                            str_contains($type, 'ewallet') ||
                            str_contains($type, 'e-wallet')
                        ) {
                            $groupedAccounts['E-Wallet']->push($account);
                        } elseif (
                            str_contains($type, 'card') ||
                            str_contains($type, 'e-money') ||
                            str_contains($type, 'emoney')
                        ) {
                            $groupedAccounts['Electronic Card']->push($account);
                        } elseif (str_contains($type, 'cash')) {
                            $groupedAccounts['Cash']->push($account);
                        }
                    }
                @endphp

                <div class="space-y-5">

                    @foreach($groupedAccounts as $category => $categoryAccounts)

                        @if($categoryAccounts->isEmpty())
                            @continue
                        @endif

                        @php
                            if ($category === 'Bank') {
                                $iconBg = 'bg-[#E8EDFF]';
                                $iconColor = 'text-[#526FE5]';
                            } elseif ($category === 'E-Wallet') {
                                $iconBg = 'bg-[#F0E9FF]';
                                $iconColor = 'text-[#8565DB]';
                            } elseif ($category === 'Electronic Card') {
                                $iconBg = 'bg-[#DCEBFF]';
                                $iconColor = 'text-[#457B9D]';
                            } else {
                                $iconBg = 'bg-[#DFF5ED]';
                                $iconColor = 'text-[#21966B]';
                            }
                        @endphp

                        {{-- CATEGORY CARD --}}
                        <div class="clay-card rounded-3xl overflow-hidden">

                            {{-- CATEGORY HEADER --}}
                            <div class="px-4 sm:px-6 py-4 flex items-center gap-3
                                        border-b border-[#EDF0FA]">

                                <div class="w-11 h-11 shrink-0 rounded-2xl
                                            {{ $iconBg }} {{ $iconColor }}
                                            flex items-center justify-center">
                                    @if($category === 'Bank')
                                        <svg class="w-5 h-5" fill="none"
                                             viewBox="0 0 24 24" stroke="currentColor"
                                             stroke-width="1.7">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                  d="M3 10.5 12 4l9 6.5M5 10.5v7.5m4-7.5v7.5m6-7.5v7.5m4-7.5v7.5M3 18h18M2.5 20h19" />
                                        </svg>
                                    @elseif($category === 'E-Wallet')
                                        <svg class="w-5 h-5" fill="none"
                                             viewBox="0 0 24 24" stroke="currentColor"
                                             stroke-width="1.7">
                                            <rect x="3" y="5" width="18" height="14" rx="2" />
                                            <path stroke-linecap="round" d="M3 9h18m-5 5h2" />
                                        </svg>
                                    @elseif($category === 'Electronic Card')
                                        <svg class="w-5 h-5" fill="none"
                                             viewBox="0 0 24 24" stroke="currentColor"
                                             stroke-width="1.7">
                                            <rect x="2.5" y="5" width="19" height="14" rx="2" />
                                            <path stroke-linecap="round" d="M2.5 9h19M6 14h4" />
                                        </svg>
                                    @else
                                        <svg class="w-5 h-5" fill="none"
                                             viewBox="0 0 24 24" stroke="currentColor"
                                             stroke-width="1.7">
                                            <rect x="3" y="6" width="18" height="12" rx="2" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                    @endif
                                </div>

                                <div class="min-w-0">
                                    <h2 class="font-bold text-[#26345C]">
                                        {{ $category }}
                                    </h2>
                                    <p class="text-xs text-[#8791AD] mt-0.5">
                                        {{ $categoryAccounts->count() }}
                                        {{ $categoryAccounts->count() == 1 ? 'account' : 'accounts' }}
                                    </p>
                                </div>
                            </div>

                            {{-- ACCOUNT ITEMS --}}
                            <div class="divide-y divide-[#EDF0FA]">

                                @foreach($categoryAccounts as $account)

                                    <div class="px-4 sm:px-6 py-4
                                                hover:bg-[#F8F9FF] transition">

                                        <div class="flex items-center gap-3">

                                            {{-- ACCOUNT ICON --}}
                                            <div class="w-10 h-10 shrink-0 rounded-xl
                                                        {{ $iconBg }} {{ $iconColor }}
                                                        flex items-center justify-center">
                                                @if($category === 'Bank')
                                                    <svg class="w-5 h-5" fill="none"
                                                         viewBox="0 0 24 24" stroke="currentColor"
                                                         stroke-width="1.7">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                              d="M3 10.5 12 4l9 6.5M5 10.5v7.5m4-7.5v7.5m6-7.5v7.5m4-7.5v7.5M3 18h18" />
                                                    </svg>
                                                @elseif($category === 'E-Wallet')
                                                    <svg class="w-5 h-5" fill="none"
                                                         viewBox="0 0 24 24" stroke="currentColor"
                                                         stroke-width="1.7">
                                                        <rect x="3" y="5" width="18" height="14" rx="2" />
                                                        <path stroke-linecap="round" d="M3 9h18" />
                                                    </svg>
                                                @elseif($category === 'Electronic Card')
                                                    <svg class="w-5 h-5" fill="none"
                                                         viewBox="0 0 24 24" stroke="currentColor"
                                                         stroke-width="1.7">
                                                        <rect x="2.5" y="5" width="19" height="14" rx="2" />
                                                        <path stroke-linecap="round" d="M2.5 9h19" />
                                                    </svg>
                                                @else
                                                    <svg class="w-5 h-5" fill="none"
                                                         viewBox="0 0 24 24" stroke="currentColor"
                                                         stroke-width="1.7">
                                                        <rect x="3" y="6" width="18" height="12" rx="2" />
                                                        <circle cx="12" cy="12" r="3" />
                                                    </svg>
                                                @endif
                                            </div>

                                            {{-- ACCOUNT NAME --}}
                                            <div class="flex-1 min-w-0">
                                                <h3 class="text-sm sm:text-base font-semibold
                                                           text-[#26345C] truncate">
                                                    {{ $account->name }}
                                                </h3>
                                                <p class="text-[11px] text-[#8791AD] mt-0.5">
                                                    {{ $category }}
                                                </p>
                                            </div>

                                            {{-- BALANCE --}}
                                            <div class="text-right shrink-0">
                                                <p class="text-[10px] sm:text-xs text-[#8791AD] mb-0.5">
                                                    Balance
                                                </p>
                                                <p class="text-sm sm:text-base font-bold
                                                          text-[#26345C] whitespace-nowrap">
                                                    Rp {{ number_format($account->balance, 0, ',', '.') }}
                                                </p>
                                            </div>
                                        </div>

                                        {{-- ACTIONS --}}
                                        <div class="flex justify-end gap-2 mt-3
                                                    sm:mt-2 sm:ml-[52px]">

                                            <a href="{{ route('accounts.edit', $account->id) }}"
                                               class="inline-flex items-center gap-1.5
                                                      px-3 py-1.5 rounded-lg
                                                      text-xs font-medium text-[#526FE5]
                                                      bg-[#E8EDFF] hover:bg-[#DCE4FF]
                                                      transition">
                                                <svg class="w-3.5 h-3.5" fill="none"
                                                     viewBox="0 0 24 24" stroke="currentColor"
                                                     stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.862 4.487Z" />
                                                </svg>
                                                Edit
                                            </a>

                                            <form action="{{ route('accounts.destroy', $account->id) }}"
                                                  method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        onclick="return confirm('Nonaktifkan akun ini?')"
                                                        class="inline-flex items-center gap-1.5
                                                               px-3 py-1.5 rounded-lg
                                                               text-xs font-medium text-[#D65B7A]
                                                               bg-[#FCE5EC] hover:bg-[#F8D5E0]
                                                               transition">
                                                    <svg class="w-3.5 h-3.5" fill="none"
                                                         viewBox="0 0 24 24" stroke="currentColor"
                                                         stroke-width="1.8">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                              d="M6 7.5h12M9.75 7.5V5.25A1.25 1.25 0 0 1 11 4h2a1.25 1.25 0 0 1 1.25 1.25V7.5M8 7.5v10.25A1.75 1.75 0 0 0 9.75 19.5h4.5A1.75 1.75 0 0 0 16 17.75V7.5M10 11v5M14 11v5" />
                                                    </svg>
                                                    Nonaktifkan
                                                </button>
                                            </form>
                                        </div>

                                    </div>

                                @endforeach

                            </div>
                        </div>

                    @endforeach

                </div>

            @endif

        </div>
    </div>

</x-app-layout>