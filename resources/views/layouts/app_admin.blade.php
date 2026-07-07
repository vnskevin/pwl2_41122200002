<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="stylesheet" href="{{ asset('css/style.css') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    </head>
    
    <body>
        <header>
            <div class="navbar">

                <!-- KIRI -->
                <div class="logo">
                    LSP Widyatama
                </div>

                <!-- TENGAH -->
                <ul class="menu">
                    <li><a href="/home_admin">Home</a></li>
                    <li><a href="/user">User</a></li>
                    <li><a href="/kelola_pendaftaran">Pendaftaran</a></li>
                    <li><a href="{{ route('admin.jadwal.index') }}">Jadwal Uji</a></li>
                </ul>

                <!-- KANAN -->
                <div class="menu-kanan">
                    @auth
                        <span>{{ Auth::user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-logout">Logout</button>
                        </form>
                    @else
                            <a href="{{ route('login') }}" class="btn-logout">Login</a>
                    @endauth

                </div>

            </div>
        </header>

        @yield('content')

        @include('layouts.footer')
    </body>
</html>
