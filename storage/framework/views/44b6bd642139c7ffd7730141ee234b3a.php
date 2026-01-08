<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pizza Login</title>

    <?php echo app('Illuminate\Foundation\Vite')('resources/css/app.css'); ?>
</head>
<body>

<?php echo $__env->make('includes.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<div class="login-card">
    <h2>🍕 Pizza Login</h2>
    <p class="subtitle">Welcome back! Order your favorite pizza.</p>

    <?php if(session('error')): ?>
        <p class="error"><?php echo e(session('error')); ?></p>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('login.post')); ?>">
        <?php echo csrf_field(); ?>

        <input type="text" name="username" placeholder="pizzauser" required><br>
        <input type="password" name="password" placeholder="pizza123" required><br>

        <button type="submit">Login</button>
    </form>

    <p class="note">
        Don’t have an account?
        <a href="<?php echo e(route('register')); ?>">Sign up</a>
    </p>
</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\cems\labtest2\resources\views/login.blade.php ENDPATH**/ ?>