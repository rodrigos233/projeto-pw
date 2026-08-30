<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="/css/styles.css">
</head>
<body>
<header>
    <div class="navbar">
        <div class="logo">
            <h1>Portal de Empregos</h1>
        </div>
        <ul>
            <li><a href="/">Home</a></li>

            <!-- Show "Empregos" link only when the user is authenticated -->
            @auth
                <li><a href="/empregos">Empregos</a></li>
            @endauth

            <!-- Show the "Adicionar Emprego" link only for recruiters -->
            @auth
                @if (auth()->user()->role === 'recruiter')
                    <a href="{{ route('empregos.create') }}" class="btn btn-primary">Adicionar Empregos</a>
                @endif
            @endauth


            <!-- Show login and register links when the user is not authenticated -->
            @guest
                <li><a href="{{ route('login') }}">Login</a></li>
                <li><a href="{{ route('register') }}">Register</a></li>
            @endguest

            <!-- Show logout link when the user is authenticated -->
            @auth
                <li>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" style="background: none; border: none; color: inherit; cursor: pointer; text-decoration: underline;">
                            Logout
                        </button>
                    </form>
                </li>
            @endauth
        </ul>
    </div>
</header>

<main>
    <div class="container">
        @yield('content')
    </div>
</main>

<div class="container my-5">
    <section class="">
        <!-- Footer -->
        <footer class="text-center text-white" style="background-color: #0a4275;">
            <div class="container p-4 pb-0">
                <section class="">
                    <p class="d-flex justify-content-center align-items-center">
                        <span class="me-3">Register for free</span>
                        <button type="button" class="btn btn-outline-light btn-rounded">
                            Sign up!
                        </button>
                    </p>
                </section>
            </div>
            <div class="text-center p-3" style="background-color: rgba(0, 0, 0, 0.2);">
                © 2020 Copyright:
                <a class="text-white" href="https://mdbootstrap.com/">MDBootstrap.com</a>
            </div>
        </footer>
    </section>
</div>
</body>
</html>
