@props(['titel' => null, 'beschrijving' => 'Schrijf je school in voor het schoolvoetbaltoernooi bij MOK in Bergen op Zoom en bekijk het schema, de uitslagen en de ranglijst.'])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $beschrijving }}">
    <meta name="theme-color" content="#35704A">
    <title>{{ $titel ? $titel.' · ' : '' }}{{ config('toernooi.naam') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=fredoka:500,600|nunito:400,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="site flex min-h-full flex-col bg-room font-body text-inkt antialiased">
    <a href="#inhoud" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-white focus:px-4 focus:py-2 focus:font-bold">Naar de inhoud</a>

    @include('partials.header')

    <main id="inhoud" class="flex-1">
        @if (session('status'))
            <div class="container-site pt-6">
                <x-melding type="succes">{{ session('status') }}</x-melding>
            </div>
        @endif

        {{ $slot }}
    </main>

    @include('partials.footer')
</body>
</html>
