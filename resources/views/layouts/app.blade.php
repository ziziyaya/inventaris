<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 dark:bg-gray-900 flex">

            <aside class="w-64 bg-gray-800 text-white min-h-screen p-6 hidden md:block">
                <h2 class="text-xl font-bold mb-8">Inventaris TEFA</h2>
                <nav class="space-y-4">
                    <a href="{{ route('dashboard') }}" class="block p-2 hover:bg-gray-700 rounded">Dashboard</a>
                    <a href="{{ route('barangs.index') }}" class="block p-2 hover:bg-gray-700 rounded">Data Barang</a>
                    <a href="{{ route('peminjams.index') }}" class="block p-2 hover:bg-gray-700 rounded">Data Peminjam</a>
                    <a href="{{ route('peminjamans.index') }}" class="block p-2 hover:bg-gray-700 rounded">Data Peminjaman</a>
                </nav>
            </aside>

            <div class="flex-1">
                @include('layouts.navigation') @if (isset($header))
                    <header class="bg-white dark:bg-gray-800 shadow">
                        <div class="max-w-7xl mx-auto py-6 px-4">{{ $header }}</div>
                    </header>
                @endif

                <main class="p-6">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
