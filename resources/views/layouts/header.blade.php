<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- HEADER -->
    <header>
        <div class="navbar">

            <!-- LOGO -->
            <div class="logo">LSP Widyatama</div>

            <!-- MENU -->
            <nav class="menu">
                <ul>
                    <li><a href="{{ url('/') }}">Home</a></li>
                    <li><a href="{{ url('/visi_misi') }}">Visi & Misi</a></li>
                    <li><a href="{{ url('/struktur_organisasi') }}">Struktur Organisasi</a></li>
                </ul>
            </nav>

             <div class="menu-kanan">
                 @auth
                    <span class="user-name">
                        {{ Auth::user()->name }}
                    </span>

                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-logout">Logout</button>
                    </form>
                @endauth

                @guest
                <a href="{{ route('login') }}" class="btn-login">Login</a>
                @endguest
            </div>

        </div>
    </header>
@yield('content')
</body>
</html>