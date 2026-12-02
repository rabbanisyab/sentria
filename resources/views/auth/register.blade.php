
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Sentria</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            margin: 0;
        }

        .clay-panel {
            box-shadow:
                10px 10px 25px #d4daeb,
                -10px -10px 25px #ffffff;
        }

        .clay-input {
            background: #f1f3fc;
            border: 1px solid #e6e9f5;
            box-shadow:
                inset 3px 3px 7px #dfe3f0,
                inset -3px -3px 7px #ffffff;
            outline: none;
            transition: all .2s ease;
        }

        .clay-input:focus {
            border-color: #8294ed;
            box-shadow:
                inset 2px 2px 5px #dfe3f0,
                0 0 0 3px #526fe522;
        }

        .clay-button {
            background: linear-gradient(135deg, #637ff0, #8064d9);
            box-shadow:
                5px 5px 12px #c9cfee,
                -3px -3px 9px #ffffff;
        }

        .clay-button:hover {
            transform: translateY(-1px);
        }

        .brand-circle-one {
            position: absolute;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            background: rgba(255,255,255,.08);
            top: -35px;
            right: -35px;
        }

        .brand-circle-two {
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: rgba(255,255,255,.08);
            bottom: -170px;
            left: -100px;
        }
    </style>
</head>

<body class="min-h-screen bg-[#EEF2FF] text-[#26345C] antialiased lg:overflow-hidden">

<main class="flex min-h-screen items-center justify-center px-3 py-4 sm:px-6 lg:h-dvh lg:min-h-0 lg:p-4">

    <div class="clay-panel w-full max-w-5xl rounded-[28px] bg-[#EEF2FF] p-2 sm:p-3 lg:h-[min(680px,calc(100dvh-32px))]">

        <div class="grid overflow-hidden rounded-[22px] bg-white lg:h-full lg:grid-cols-[0.9fr_1.1fr]">

            <!-- PANEL KIRI -->
            <section class="relative hidden flex-col justify-between overflow-hidden bg-gradient-to-br from-[#526FE5] via-[#665FDF] to-[#8565DB] p-8 text-white lg:flex">

                <div class="brand-circle-one"></div>
                <div class="brand-circle-two"></div>

                <!-- LOGO -->
                <div class="relative z-10">
                    <div class="inline-flex items-center rounded-2xl bg-white/15 px-4 py-3 shadow-lg backdrop-blur-sm">
                        <img
                            src="{{ asset('img/logo_sentria_light.png') }}"
                            alt="Sentria"
                            class="h-7 w-auto object-contain"
                        >
                    </div>
                </div>

                <!-- BRAND DESCRIPTION -->
                <div class="relative z-10 max-w-sm">
                    <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-white/15 shadow-lg">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.8"
                                d="M12 3v18m9-9H3m15.36-6.36-12.72 12.72m0-12.72 12.72 12.72"
                            />
                        </svg>
                    </div>

                    <h1 class="text-3xl font-extrabold leading-tight">
                        Mulai perjalanan<br>
                        keuanganmu.
                    </h1>

                    <p class="mt-4 text-sm leading-7 text-white/80">
                        Bangun kebiasaan finansial yang lebih teratur bersama Sentria.
                    </p>
                </div>

                <p class="relative z-10 text-xs text-white/65">
                    © {{ date('Y') }} Sentria. Personal Finance Tracker.
                </p>

            </section>

            <!-- PANEL KANAN -->
            <section class="flex items-center justify-center px-5 py-7 sm:px-10 lg:px-12 lg:py-4">

                <div class="w-full max-w-[495px]">

                    <!-- MOBILE LOGO -->
                    <div class="mb-4 flex justify-center lg:hidden">
                        <div class="rounded-2xl bg-gradient-to-br from-[#526FE5] to-[#8565DB] px-4 py-3 shadow-lg">
                            <img
                                src="{{ asset('img/logo_sentria_light.png') }}"
                                alt="Sentria"
                                class="h-6 w-auto object-contain"
                            >
                        </div>
                    </div>

                    <!-- HEADING -->
                    <div class="mb-5">
                        <p class="mb-1 text-xs font-bold uppercase tracking-[0.18em] text-[#8565DB]">
                            Get Started
                        </p>

                        <h2 class="text-2xl font-extrabold text-[#26345C] sm:text-3xl">
                            Buat akun baru
                        </h2>

                        <p class="mt-1.5 text-sm text-[#8791AD]">
                            Daftar dan mulai kelola keuanganmu.
                        </p>
                    </div>

                    <!-- FORM -->
                    <form method="POST" action="{{ route('register') }}" class="space-y-3">
                        @csrf

                        <!-- NAMA -->
                        <div>
                            <label for="name" class="mb-1.5 block text-sm font-semibold text-[#26345C]">
                                Nama lengkap
                            </label>

                            <input
                                id="name"
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                autofocus
                                autocomplete="name"
                                placeholder="Masukkan nama lengkap"
                                class="clay-input w-full rounded-xl px-4 py-2.5 text-sm text-[#26345C] placeholder:text-[#AAB1C7]"
                            >

                            @error('name')
                                <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- EMAIL -->
                        <div>
                            <label for="email" class="mb-1.5 block text-sm font-semibold text-[#26345C]">
                                Email
                            </label>

                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autocomplete="username"
                                placeholder="Masukkan email aktif"
                                class="clay-input w-full rounded-xl px-4 py-2.5 text-sm text-[#26345C] placeholder:text-[#AAB1C7]"
                            >

                            @error('email')
                                <p class="mt-1 text-xs text-rose-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- PASSWORD -->
                        <div>
                            <label for="password" class="mb-1.5 block text-sm font-semibold text-[#26345C]">
                                Password
                            </label>

                            <div class="relative">
                                <input
                                    id="password"
                                    type="password"
                                    name="password"
                                    required
                                    autocomplete="new-password"
                                    placeholder="Buat password"
                                    class="clay-input w-full rounded-xl px-4 py-2.5 pr-12 text-sm text-[#26345C] placeholder:text-[#AAB1C7]"
                                >

                                <button
                                    type="button"
                                    onclick="togglePassword('password', 'eye-register')"
                                    class="absolute inset-y-0 right-3 flex items-center text-[#8791AD]"
                                >
                                    <svg id="eye-register" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

                        <!-- KONFIRMASI PASSWORD -->
                        <div>
                            <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold text-[#26345C]">
                                Konfirmasi password
                            </label>

                            <div class="relative">
                                <input
                                    id="password_confirmation"
                                    type="password"
                                    name="password_confirmation"
                                    required
                                    autocomplete="new-password"
                                    placeholder="Ulangi password"
                                    class="clay-input w-full rounded-xl px-4 py-2.5 pr-12 text-sm text-[#26345C] placeholder:text-[#AAB1C7]"
                                >

                                <button
                                    type="button"
                                    onclick="togglePassword('password_confirmation', 'eye-confirm')"
                                    class="absolute inset-y-0 right-3 flex items-center text-[#8791AD]"
                                >
                                    <svg id="eye-confirm" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7Z"/>
                                        <circle cx="12" cy="12" r="3" stroke-width="1.8"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- BUTTON -->
                        <button
                            type="submit"
                            class="clay-button w-full rounded-xl py-3 text-sm font-bold text-white transition duration-200"
                        >
                            Buat Akun
                        </button>

                    </form>

                    <!-- LOGIN LINK -->
                    <p class="mt-4 text-center text-sm text-[#8791AD]">
                        Sudah punya akun?
                        <a
                            href="{{ route('login') }}"
                            class="font-bold text-[#6C70D9] hover:text-[#526FE5]"
                        >
                            Masuk di sini
                        </a>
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
