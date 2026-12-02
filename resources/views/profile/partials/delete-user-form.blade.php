<section>
    <div class="mb-5 flex items-center gap-3">
        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#FCE5EC] text-[#D65B7A]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 7.5h12M9 7.5V5.25A1.25 1.25 0 0110.25 4h3.5A1.25 1.25 0 0115 5.25V7.5"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 7.5l.75 12h7.5l.75-12M10.5 11v5.5M13.5 11v5.5"/>
            </svg>
        </div>
        <div>
            <h2 class="text-lg font-bold text-[#26345C]">
                {{ __('Delete Account') }}
            </h2>
            <p class="mt-0.5 text-sm text-[#8791AD]">
                {{ __('Permanently remove your account and associated data.') }}
            </p>
        </div>
    </div>

    <div class="rounded-2xl border border-[#F5DCE4] bg-[#FFF8FA] p-5 sm:p-6">
        <div class="mb-5 flex gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-5 w-5 shrink-0 text-[#D65B7A]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3h.008v.008H12v-.008z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.29 3.86L1.82 18.5a1.5 1.5 0 001.3 2.25h17.76a1.5 1.5 0 001.3-2.25L13.71 3.86a2 2 0 00-3.42 0z"/>
            </svg>
            <p class="text-sm leading-6 text-[#9B6476]">
                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Make sure you have saved any information you want to keep.') }}
            </p>
        </div>

        <button
            type="button"
            x-data=""
            x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
            class="w-full rounded-xl border border-[#F1C8D5] bg-white px-5 py-3 text-sm font-semibold text-[#D65B7A] shadow-sm transition hover:bg-[#FCE5EC]">
            {{ __('Delete Account') }}
        </button>
    </div>

    <x-modal
        name="confirm-user-deletion"
        :show="$errors->userDeletion->isNotEmpty()"
        focusable>

        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-lg font-bold text-[#26345C]">
                {{ __('Are you sure you want to delete your account?') }}
            </h2>

            <p class="mt-2 text-sm leading-6 text-[#8791AD]">
                {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm.') }}
            </p>

            <div class="mt-5" x-data="{ showPassword: false }">
                <label for="delete_account_password" class="mb-2 block text-sm font-semibold text-[#26345C]">
                    {{ __('Password') }}
                </label>

                <div class="relative">
                    <input
                        id="delete_account_password"
                        name="password"
                        :type="showPassword ? 'text' : 'password'"
                        placeholder="{{ __('Enter your password') }}"
                        class="clay-input w-full pr-12">

                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        class="absolute inset-y-0 right-0 flex items-center px-4 text-[#8791AD] hover:text-[#526FE5]">
                        <svg x-show="!showPassword" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.062 12.348a1 1 0 010-.696 10.75 10.75 0 0119.876 0 1 1 0 010 .696 10.75 10.75 0 01-19.876 0"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg x-show="showPassword" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.58 10.58a2 2 0 002.83 2.83"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.88 5.09A10.75 10.75 0 012.25 12s3.5 7.25 9.75 7.25c1.2 0 2.3-.2 3.3-.6"/>
                        </svg>
                    </button>
                </div>

                @error('password', 'userDeletion')
                    <p class="mt-2 text-sm text-[#D65B7A]">{{ $message }}</p>
                @enderror
            </div>

            <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <button
                    type="button"
                    x-on:click="$dispatch('close')"
                    class="rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                    {{ __('Cancel') }}
                </button>

                <button
                    type="submit"
                    class="rounded-xl bg-[#D65B7A] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#C34D6B]">
                    {{ __('Yes, Delete Account') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>