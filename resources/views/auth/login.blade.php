<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sentria</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        body { margin: 0; }
        .clay-panel {
            box-shadow: 10px 10px 25px #d4daeb, -10px -10px 25px #ffffff;
        }
        .clay-input {
            background: #f1f3fc;
            border: 1px solid #e6e9f5;
            box-shadow: inset 3px 3px 7px #dfe3f0, inset -3px -3px 7px #ffffff;
            outline: none;
        }
        .clay-input:focus {
            border-color: #8294ed;
            box-shadow: inset 2px 2px 5px #dfe3f0, 0 0 0 3px #526fe522;
        }
        .clay-button {
            background: linear-gradient(135deg, #637ff0, #8064d9);
            box-shadow: 5px 5px 12px #c9cfee, -3px -3px 9px #ffffff;
        }
        .clay-button:hover { transform: translateY(-1px); }
    </style>
</head>

<body class="min-h-screen bg-[#EEF2FF] text-[#26345C] antialiased lg:overflow-hidden">

<main class="flex min-h-screen items-center justify-center px-3 py-4 sm:px-6 lg:h-dvh lg:min-h-0 lg:p-4">

    <div class="clay-panel w-full max-w-5xl rounded-[28px] bg-[#EEF2FF] p-2 sm:p-3 lg:h-[min(680px,calc(100dvh-32px))]">

        <div class="grid overflow-hidden rounded-[22px] bg-white lg:h-full lg:grid-cols-[0.9fr_1.1fr]">

            <!-- BRAND PANEL -->
            <section class="relative hidden flex-col justify-between overflow-hidden bg-gradient-to-br from-[#526FE5] via-[#665FDF] to-[#8565DB] p-8 text-white lg:flex">

                <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-white/10"></div>
                <div class="absolute -bottom-24 -left-20 h-72 w-72 rounded-full bg-white/10"></div>

                <div class="relative z-10">
                    <div class="inline-flex items-center rounded-2xl bg-white/15 px-4 py-3 shadow-lg backdrop-blur-sm">
                        <img src="{{ asset('img/logo_sentria_light.png') }}"
                             alt="Sentria"
                             class="h-7 w-auto object-contain">
                    </div>
                </div>

                <div class="relative z-10 max-w-sm">
                    <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-white/15 shadow-lg">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M3 10.5 12 4l9 6.5M5.5 9v10h13V9M9 19v-5h6v5"/>
                        </svg>
                    </div>
                    <h1 class="text-3xl font-extrabold leading-tight">
                        Kelola keuangan,<br>lebih tenang.
                    </h1>
                    <p class="mt-4 text-sm leading-7 text-white/80">
                        Catat pemasukan, pengeluaran, dan pantau asetmu dalam satu tempat.
                    </p>
                </div>

                <p class="relative z-10 text-xs text-white/65">
                    © {{ date('Y') }} Sentria. Personal Finance Tracker.
                </p>
            </section>

            <!-- LOGIN FORM -->
            <section class="flex items-center justify-center px-5 py-7 sm:px-10 lg:px-12 lg:py-5">

                <div class="w-full max-w-sm">

                    <!-- MOBILE LOGO -->
                    <div class="mb-5 flex justify-center lg:hidden">
                        <div class="rounded-2xl bg-gradient-to-br from-[#526FE5] to-[#8565DB] px-4 py-3 shadow-[5px_5px_12px_#c9cfee,-3px_-3px_9px_#ffffff]">
                            <img src="{{ asset('img/logo_sentria_light.png') }}"
                                 alt="Sentria"
                                 class="h-6 w-auto object-contain">
                        </div>
                    </div>

                    <div class="mb-7">
                        <p class="mb-2 text-xs font-bold uppercase tracking-[0.18em] text-[#8565DB]">
                            Welcome Back
                        </p>
                        <h2 class="text-2xl font-extrabold text-[#26345C] sm:text-3xl">
                            Log In to Sentria!
                        </h2>
                        <p class="mt-2 text-sm text-[#8791AD]">
                            Masuk ke akun Sentria untuk melanjutkan.
                        </p>
                    </div>

                    @if (session('status'))
                        <div class="mb-4 rounded-xl bg-green-50 px-4 py-3 text-sm text-green-700">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-4">
                        @csrf

                        <div>
                            <label for="email" class="mb-2 block text-sm font-semibold text-[#26345C]">
                                Email
                            </label>
                            <input id="email"
                                   type="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   required
                                   autofocus
                                   autocomplete="username"
                                   placeholder="Masukkan email kamu"
                                   class="clay-input w-full rounded-xl px-4 py-3 text-sm text-[#26345C] placeholder:text-[#AAB1C7]">
                            @error('email')
                                <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <div class="mb-2 flex items-center justify-between">
                                <label for="password" class="text-sm font-semibold text-[#26345C]">
                                    Password
                                </label>
                                @if (Route::has('password.request'))
                                    <a href="{{ route('password.request') }}"
                                       class="text-xs font-semibold text-[#6C70D9] hover:text-[#526FE5]">
                                        Lupa password?
                                    </a>
                                @endif
                            </div>

                            <div class="relative">
                                <input id="password"
                                       type="password"
                                       name="password"
                                       required
                                       autocomplete="current-password"
                                       placeholder="Masukkan password"
                                       class="clay-input w-full rounded-xl px-4 py-3 pr-12 text-sm text-[#26345C] placeholder:text-[#AAB1C7]">

                                <button type="button"
                                        onclick="togglePassword('password', 'eye-login')"
                                        class="absolute inset-y-0 right-3 flex items-center text-[#8791AD]">
                                    <svg id="eye-login" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                              d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7Z"/>
                                        <circle cx="12" cy="12" r="3" stroke-width="1.8"/>
                                    </svg>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <label class="flex cursor-pointer items-center gap-2 pt-1 text-sm text-[#8791AD]">
                            <input type="checkbox"
                                   name="remember"
                                   class="rounded border-[#D5DAEB] text-[#526FE5] focus:ring-[#526FE5]">
                            Ingat saya
                        </label>

                        <button type="submit"
                                class="clay-button mt-2 w-full rounded-xl py-3.5 text-sm font-bold text-white transition duration-200">
                            Masuk ke Sentria
                        </button>
                    </form>

                    <p class="mt-6 text-center text-sm text-[#8791AD]">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="font-bold text-[#6C70D9] hover:text-[#526FE5]">
                            Daftar sekarang
                        </a>
                    </p>

                    <p class="mt-5 text-center text-[11px] text-[#AAB1C7] lg:hidden">
                        © {{ date('Y') }} Sentria
                    </p>

                </div>
            </section>

        </div>
    </div>
</main>

<script>
    function togglePassword(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);
        input.type = input.type === 'password' ? 'text' : 'password';
        icon.style.opacity = input.type === 'text' ? '0.5' : '1';
    }
</script>

</body>
</html>
