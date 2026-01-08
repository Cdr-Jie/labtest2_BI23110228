<?php
// navbar.php
?>
<?php echo app('Illuminate\Foundation\Vite')(entrypoints: ['resources/css/app.css', 'resources/js/app.js']); ?>

<nav class="navbar">
    <div class="navbar-container">
        <a href="index.php" class="logo">Chan's Pizzaria</a>

        <ul class="nav-links">
            <li><a href="<?php echo e(route('index')); ?>">Home</a></li>
            <li><a href="<?php echo e(route('info')); ?>">Contact Us</a></li>
            <li><a href="<?php echo e(route('login')); ?>">Login</a></li>
            <li><a href="<?php echo e(route('register')); ?>">Register</a></li>
        </ul>
    </div>
</nav>
<?php /**PATH C:\xampp\htdocs\cems\labtest2\resources\views/includes/navbar.blade.php ENDPATH**/ ?>