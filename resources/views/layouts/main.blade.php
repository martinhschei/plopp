<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title>@yield('title', config('app.name', 'Laravel'))</title>
        <!-- Tailwind via CDN for quick prototyping -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Geist:wght@100..900&display=swap" rel="stylesheet">
        <script src="https://cdn.tailwindcss.com"></script>
        <link rel="stylesheet" href="{{ asset('custom.css') }}">
        <style>
            /* Small utility tweak so the centered card never touches the edges on very small screens */
            .center-card { max-width: 48rem; } /* 768px */
        </style>
        @stack('styles')
    </head>
    <body class="min-h-screen bg-gray-50 text-gray-900 antialiased">
        <div class="flex justify-center min-h-screen px-4">
            <div class="center-card w-full">
                <header class="mb-6 flex justify-between"> </header>
                <main class="bg-white shadow rounded-lg p-6 sm:p-10">
                    @yield('content')
                </main>
            </div>
        </div>
        @stack('scripts')
    </body>
</html>