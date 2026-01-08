<!-- Most of these are done using ChatGPT
     The MVC framewrok used is Laravel   -->
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<!-- <link rel="stylesheet" href="style.css"> -->
@vite(entrypoints: ['resources/css/app.css', 'resources/js/app.js'])

<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Links</title>
</head>
<body>

<div class="card">
  <!-- <img class = "login-logo" src="Images/logo.png" alt="Logo"> -->
   <img src="{{ asset(path: 'images/logo.png') }}">

  <h2>Welcome to Chan's Pizzaria</h2>
  <!-- <a href="login.php">Login</a>
  <a href="register.php">Register</a>
  <a href="info.php">Contact us</a> -->
  <a href="{{ route('login') }}">Login</a>
  <a href="{{ route('register') }}">Register</a>
  <a href="{{ route('info') }}">Contact us</a>

</div>
</body>
</html>
