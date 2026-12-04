<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sign in') &middot; {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full items-center justify-center bg-[#0f2742] px-4 py-10 antialiased">
    <main class="w-full max-w-sm">
        <div class="mb-6 text-center">
            <p class="text-xs font-semibold uppercase tracking-widest text-orange-300">Vasavi Pipes</p>
            <h1 class="mt-1 text-xl font-semibold text-white">Stores Management System</h1>
        </div>

        <div class="rounded-lg bg-white p-6 shadow-lg">
            @yield('content')
        </div>
    </main>
</body>
</html>
