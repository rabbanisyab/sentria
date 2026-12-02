<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">

    {{-- Font Awesome --}}
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen bg-[#EEF2FF]">

        @include('layouts.navigation')

        <div class="min-h-screen pt-20 pb-32 px-4
            sm:px-6 lg:ml-72 lg:px-8 lg:pt-8 lg:pb-8">

            @if (isset($header))
                <header class="mb-6">
                    {{ $header }}
                </header>
            @endif

            <main class="w-full max-w-[1600px] mx-auto">
                {{ $slot }}
            </main>

        </div>
    </div>
</body>
</html>