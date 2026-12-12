<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', config('app.name', 'Laravel'))</title>
    </head>
    <body>
        <nav data-bs-theme="dark">
            <div>
                <a href="{{ url('/') }}">{{ config('app.name', 'Laravel') }}</a>
            </div>
        </nav>

        <main>
            @yield('content')
        </main>
    </body>
</html>
