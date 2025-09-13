<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan SMK</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100">
    {{-- NAVIGASI BARU DENGAN WARNA TEAL --}}
    <nav class="bg-teal-600 shadow-md">
        <div class="container mx-auto px-6 py-3">
            <div class="flex justify-between items-center">
                <a class="text-xl font-bold text-white" href="#">Perpustakaan Digital</a>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('member.dashboard') }}" class="text-teal-100 hover:text-white">Dashboard</a>
                    <a href="{{ route('member.books.index') }}" class="text-teal-100 hover:text-white">Katalog Buku</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-teal-100 hover:text-white">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-6 py-8">
        @yield('content')
    </main>
</body>
</html>