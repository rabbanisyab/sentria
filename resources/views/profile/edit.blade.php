<x-app-layout>
    <div class="min-h-screen bg-[#EEF2FF] py-6 sm:py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- PAGE HEADER --}}
            <div class="flex items-center gap-3 mb-7">
                <div class="w-12 h-12 shrink-0 rounded-2xl
                            bg-gradient-to-br from-[#526FE5] to-[#8565DB]
                            flex items-center justify-center
                            shadow-[4px_4px_10px_#cbd2ed,-4px_-4px_10px_#ffffff]">
                    <svg class="w-6 h-6 text-white" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor"
                         stroke-width="1.7">
                        <circle cx="12" cy="8" r="3.5"/>
                        <path stroke-linecap="round"
                              d="M5 20v-1.5a7 7 0 0 1 14 0V20H5Z"/>
                    </svg>
                </div>

                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-[#26345C]">
                        My Profile
                    </h1>
                    <p class="text-xs sm:text-sm text-[#8791AD] mt-1">
                        Manage your personal information and account settings.
                    </p>
                </div>
            </div>

            <div class="space-y-5">

                {{-- PROFILE INFORMATION --}}
                <section class="clay-card rounded-3xl overflow-hidden">
                    <div class="h-1.5 bg-gradient-to-r from-[#526FE5] to-[#8565DB]"></div>

                    <div class="p-5 sm:p-7">
                        <div class="max-w-2xl">
                            @include('profile.partials.update-profile-information-form')
                        </div>
                    </div>
                </section>

                {{-- UPDATE PASSWORD --}}
                <section class="clay-card rounded-3xl overflow-hidden">
                    <div class="h-1.5 bg-gradient-to-r from-[#526FE5] to-[#8565DB]"></div>

                    <div class="p-5 sm:p-7">
                        <div class="max-w-2xl">
                            @include('profile.partials.update-password-form')
                        </div>
                    </div>
                </section>

                {{-- DELETE ACCOUNT --}}
                <section class="rounded-3xl overflow-hidden bg-white
                                border border-[#F5DCE4]
                                shadow-[5px_5px_12px_#cbd2ed,-5px_-5px_12px_#ffffff]">

                    <div class="h-1.5 bg-[#D65B7A]"></div>

                    <div class="p-5 sm:p-7">
                        <div class="max-w-2xl">
                            @include('profile.partials.delete-user-form')
                        </div>
                    </div>
                </section>

            </div>
        </div>
    </div>
</x-app-layout>
