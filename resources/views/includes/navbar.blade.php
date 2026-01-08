<?php
// navbar.php
?>
@vite(entrypoints: ['resources/css/app.css', 'resources/js/app.js'])

<nav class="navbar">
    <div class="navbar-container">
        <a href="index.php" class="logo">Chan's Pizzaria</a>

        <ul class="nav-links">
            <li><a href="{{ route('index') }}">Home</a></li>
            <li><a href="{{ route('info') }}">Contact Us</a></li>
            <li><a href="{{ route('login') }}">Login</a></li>
            <li><a href="{{ route('register') }}">Register</a></li>
        </ul>
    </div>
</nav>
