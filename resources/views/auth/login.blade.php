<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }} - Login Anggota</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-900 antialiased">
    <div class="min-h-screen flex">
        <div class="hidden lg:flex w-1/2 bg-teal-600 items-center justify-center p-12 text-white text-center">
            <div>
                <h1 class="text-4xl font-bold mb-4">Selamat Datang Kembali</h1>
                <p class="text-lg text-teal-100">Sistem Informasi Perpustakaan Digital<br>SMK</p>
            </div>
        </div>

        <div class="w-full lg:w-1/2 flex items-center justify-center p-6 bg-gray-100">
            <div class="w-full sm:max-w-md">
                <div class="flex justify-center mb-6">
                    <a href="/">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo Perpustakaan" class="w-32 h-32">
                    </a>
                </div>

                <div class="bg-white shadow-lg rounded-xl px-8 pt-6 pb-8 mb-4">
                    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">Login Anggota</h2>

                    @if ($errors->any())
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                            <strong class="font-bold">Oops!</strong>
                            <span class="block sm:inline">Terjadi kesalahan.</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="email" class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                            <input id="email" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" type="email" name="email" value="{{ old('email') }}" required autofocus>
                        </div>

                        <div class="mb-6">
                            <label for="password" class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                            <input id="password" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 mb-3 leading-tight focus:outline-none focus:shadow-outline" type="password" name="password" required>
                        </div>

                        <div class="block mb-4">
                            <label for="remember_me" class="inline-flex items-center">
                                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-teal-600 shadow-sm focus:ring-teal-500" name="remember">
                                <span class="ml-2 text-sm text-gray-600">Remember me</span>
                            </label>
                        </div>

                        <div class="flex items-center justify-between">
                            <button type="submit" class="w-full bg-teal-600 hover:bg-teal-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline transition duration-200">
                                Log In
                            </button>
                        </div>
                         <div class="text-center mt-4">
                             @if (Route::has('password.request'))
                                <a class="inline-block align-baseline font-bold text-sm text-teal-600 hover:text-teal-800" href="{{ route('password.request') }}">
                                    Lupa Password?
                                </a>
                            @endif
                         </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>