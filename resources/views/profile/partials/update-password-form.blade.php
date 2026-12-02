<section>
    <div class="mb-5 flex items-center gap-3">
        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#E8EDFF] text-[#526FE5]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 10.5h13.5v9H5.25v-9z"/>
            </svg>
        </div>
        <div>
            <h2 class="text-lg font-bold text-[#26345C]">
                {{ __('Update Password') }}
            </h2>
            <p class="mt-0.5 text-sm text-[#8791AD]">
                {{ __('Keep your account secure with a strong password.') }}
            </p>
        </div>
    </div>

    <form method="post" action="{{ route('password.update') }}" class="space-y-5">
        @csrf
        @method('put')

        @foreach ([
            ['id' => 'update_password_current_password', 'name' => 'current_password', 'label' => 'Current Password', 'autocomplete' => 'current-password', 'error' => 'current_password'],
            ['id' => 'update_password_password', 'name' => 'password', 'label' => 'New Password', 'autocomplete' => 'new-password', 'error' => 'password'],
            ['id' => 'update_password_password_confirmation', 'name' => 'password_confirmation', 'label' => 'Confirm New Password', 'autocomplete' => 'new-password', 'error' => 'password_confirmation'],
        ] as $field)
            <div x-data="{ showPassword: false }">
                <label for="{{ $field['id'] }}" class="mb-2 block text-sm font-semibold text-[#26345C]">
                    {{ __($field['label']) }}
                </label>

                <div class="relative">
                    <input
                        id="{{ $field['id'] }}"
                        name="{{ $field['name'] }}"
                        :type="showPassword ? 'text' : 'password'"
                        autocomplete="{{ $field['autocomplete'] }}"
                        class="clay-input w-full pr-12"
                        placeholder="Enter {{ strtolower($field['label']) }}">

                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        :aria-label="showPassword ? 'Hide password' : 'Show password'"
                        class="absolute inset-y-0 right-0 flex items-center px-4 text-[#8791AD] transition hover:text-[#526FE5]">

                        <svg x-show="!showPassword" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.062 12.348a1 1 0 010-.696 10.75 10.75 0 0119.876 0 1 1 0 010 .696 10.75 10.75 0 01-19.876 0"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>

                        <svg x-show="showPassword" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.58 10.58a2 2 0 002.83 2.83"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.88 5.09A10.75 10.75 0 012.25 12s3.5 7.25 9.75 7.25c1.2 0 2.3-.2 3.3-.6"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.12 14.12A10.8 10.8 0 0021.75 12s-3.5-7.25-9.75-7.25c-.75 0-1.46.08-2.12.22"/>
                        </svg>
                    </button>
                </div>

                @error($field['error'], 'updatePassword')
                    <p class="mt-2 text-sm text-[#D65B7A]">{{ $message }}</p>
                @enderror
            </div>
        @endforeach

        <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center">
            <button
                type="submit"
                class="clay-button w-full rounded-xl bg-gradient-to-r from-[#526FE5] to-[#8565DB] px-6 py-3 text-sm font-semibold text-white transition hover:-translate-y-0.5 sm:w-auto">
                {{ __('Update Password') }}
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="text-sm font-medium text-[#21966B]">
                    {{ __('Password updated successfully.') }}
                </p>
            @endif
        </div>
    </form>
</section>