<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Title e dynamic name use --}}
    <title>
        @yield('title')
        | {{ isset($profile) ? $profile->name : 'My Portfolio' }}
    </title>

    
</head>
<body>
<header class="navbar">
    <div class="container nav-container">
        <div class="logo">
            {{-- Logo teo dynamic name --}}
            <a href="{{ route('home') }}">
                {{ isset($profile) ? $profile->name : 'My Portfolio' }}
            </a>
        </div>
        <nav>
            <ul class="nav-links">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('about') }}">About</a></li>
                <li><a href="{{ route('projects') }}">Projects</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
            </ul>
        </nav>
    </div>
</header>

<main class="container main-content">
    @yield('content')
</main>

<footer class="footer">
    <div class="container">
        <p>
            &copy; {{ date('Y') }}
            {{ isset($profile) ? $profile->name : 'My Portfolio' }}.
            All rights reserved.
        </p>
    </div>
</footer>
</body>
</html>
