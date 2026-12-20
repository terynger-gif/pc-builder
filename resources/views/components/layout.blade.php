{{-- layout, obsah stranky jde do $slot --}}
@props(['title' => 'PC Builder'])

<!DOCTYPE html>
<html lang="cs" data-theme="{{ session('theme', 'light') }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title }}</title>

        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet">
        <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    </head>
    <body>
        @include('bloky.hlavicka')

        <main class="container">
            {{ $slot }}
        </main>
    </body>
</html>
