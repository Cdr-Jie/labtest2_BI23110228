<!-- Navbar CSS -->
<link rel="stylesheet" href="{{ asset('css/navbar.css') }}">

<nav class="navbar">
    <div class="navbar-container">
        <!-- Logo -->
        <a href="{{ route('home') }}" class="logo">Chan's Pizzaria</a>

        <!-- Navigation Links -->
        <ul class="nav-links">
            <li><a href="{{ route('order.create') }}">Order now</a></li>
            <li><a href="{{ route('viewlocations') }}">View Locations</a></li>
            <li><a href="{{ route('promotions.store') }}"  >View Promotions</a></li>

            @if(session('user_id'))
                <!-- User is logged in -->
                <li><a href="{{ route('logout') }}">Sign Out</a></li>
            @else
                <!-- User is not logged in -->
                <li><a href="{{ route('login') }}">Login</a></li>
                <li><a href="{{ route('register') }}">Register</a></li>
            @endif
        </ul>
    </div>
</nav>
