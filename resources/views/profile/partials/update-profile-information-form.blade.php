<section>
    <div class="mb-5 flex items-center gap-3">
        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#E8EDFF] text-[#526FE5]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 20.25a8.25 8.25 0 0115 0"/>
            </svg>
        </div>
        <div>
            <h2 class="text-lg font-bold text-[#26345C]">
                {{ __('Profile Information') }}
            </h2>
            <p class="mt-0.5 text-sm text-[#8791AD]">
                {{ __("Update your account's profile information and email address.") }}
            </p>
        </div>
    </div>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-5">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="mb-2 block text-sm font-semibold text-[#26345C]">
                {{ __('Name') }}
            </label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $user->name) }}"
                required
                autofocus
                autocomplete="name"
                class="clay-input w-full"
                placeholder="Enter your name">

            @error('name')
                <p class="mt-2 text-sm text-[#D65B7A]">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="mb-2 block text-sm font-semibold text-[#26345C]">
                {{ __('Email Address') }}
            </label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email', $user->email) }}"
                required
                autocomplete="username"
                class="clay-input w-full"
                placeholder="Enter your email">

            @error('email')
                <p class="mt-2 text-sm text-[#D65B7A]">{{ $message }}</p>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 rounded-xl border border-amber-100 bg-amber-50 p-4">
                    <p class="text-sm text-amber-700">
                        {{ __('Your email address is unverified.') }}
                    </p>

                    <button
                        form="send-verification"
                        class="mt-2 text-sm font-semibold text-[#526FE5] underline hover:text-[#8565DB]">
                        {{ __('Click here to re-send the verification email.') }}
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-sm font-medium text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:items-center">
            <button
                type="submit"
                class="clay-button w-full rounded-xl bg-gradient-to-r from-[#526FE5] to-[#8565DB] px-6 py-3 text-sm font-semibold text-white transition hover:-translate-y-0.5 sm:w-auto">
                {{ __('Save Changes') }}
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="text-sm font-medium text-[#21966B]">
                    {{ __('Profile updated successfully.') }}
                </p>
            @endif
        </div>
    </form>
</section>