<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pizza Login</title>

    @vite('resources/css/app.css')
</head>
<body>

@include('includes.navbar')
<div class="login-card">
    <h2>🍕 Pizza Login</h2>
    <p class="subtitle">Welcome back! Order your favorite pizza.</p>

    @if(session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif

    <form method="POST" action="{{ route('login.post') }}">
        @csrf

        <input type="text" name="username" placeholder="pizzauser" required><br>
        <input type="password" name="password" placeholder="pizza123" required><br>

        <button type="submit">Login</button>
    </form>

    <p class="note">
        Don’t have an account?
        <a href="{{ route('register') }}">Sign up</a>
    </p>
</div>

</body>
</html>
