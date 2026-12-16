<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Toko Mitra Motor - Suku Cadang & Bengkel Ende')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 flex flex-col min-h-screen font-sans">

    <x-navbar />

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 py-6">
        @yield('content')
    </main>

    <x-footer />

</body>
</html>
