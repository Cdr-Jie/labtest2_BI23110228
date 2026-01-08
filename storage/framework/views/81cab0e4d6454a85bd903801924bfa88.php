<!-- Navbar CSS -->
<link rel="stylesheet" href="<?php echo e(asset('css/navbar.css')); ?>">

<nav class="navbar">
    <div class="navbar-container">
        <!-- Logo -->
        <a href="<?php echo e(route('home')); ?>" class="logo">Chan's Pizzaria</a>

        <!-- Navigation Links -->
        <ul class="nav-links">
            <li><a href="<?php echo e(route('order.create')); ?>">Order now</a></li>
            <li><a href="<?php echo e(route('viewlocations')); ?>">View Locations</a></li>
            <li><a href="<?php echo e(route('promotions.store')); ?>"  >View Promotions</a></li>

            <?php if(session('user_id')): ?>
                <!-- User is logged in -->
                <li><a href="<?php echo e(route('logout')); ?>">Sign Out</a></li>
            <?php else: ?>
                <!-- User is not logged in -->
                <li><a href="<?php echo e(route('login')); ?>">Login</a></li>
                <li><a href="<?php echo e(route('register')); ?>">Register</a></li>
            <?php endif; ?>
        </ul>
    </div>
</nav>
<?php /**PATH C:\xampp\htdocs\cems\labtest2\resources\views/includes/login-navbar.blade.php ENDPATH**/ ?>