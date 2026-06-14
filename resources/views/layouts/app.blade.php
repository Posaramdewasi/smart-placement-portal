<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Smart Placement Portal') }}@isset($title) — {{ $title }}@endisset</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    @include('layouts.navigation')

    <div class="portal-wrapper d-flex flex-column flex-lg-row">
        @include('layouts.sidebar')

        <main class="portal-content">
            @isset($header)
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        {{ $header }}
                    </div>
                </div>
            @endisset

            {{ $slot }}
        </main>
    </div>

    @stack('scripts')
</body>
</html>
