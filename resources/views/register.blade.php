<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Bella Fiore Pizza</title>
    @vite('resources/css/app.css') <!-- Use Vite for CSS -->
</head>
<body>

@include('includes.navbar')

<div class="login-card">
    <h2>Register</h2>
    <p class="subtitle">Create your account to order pizza!</p>

    {{-- Success message --}}
    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    {{-- Validation errors --}}
    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register.post') }}">
        @csrf
        <input type="text" name="username" placeholder="Username" value="{{ old('username') }}" required><br>
        <input type="text" name="name" placeholder="Full Name" value="{{ old('name') }}" required><br>
        <input type="email" name="email" placeholder="Email Address" value="{{ old('email') }}" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <input type="password" name="password_confirmation" placeholder="Confirm Password" required><br>
        <input type="text" name="referral" placeholder="Employee Referral Code (optional)" value="{{ old('referral') }}"><br>

        <button type="submit">Register</button>
    </form>

    <p class="note">
        Already have an account? 
        <a href="{{ route('login') }}">Login</a>
    </p>
</div>

</body>
</html>
