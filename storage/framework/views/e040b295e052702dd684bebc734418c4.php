<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Bella Fiore Pizza</title>
    <?php echo app('Illuminate\Foundation\Vite')('resources/css/app.css'); ?> <!-- Use Vite for CSS -->
</head>
<body>

<?php echo $__env->make('includes.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="login-card">
    <h2>Register</h2>
    <p class="subtitle">Create your account to order pizza!</p>

    
    <?php if(session('success')): ?>
        <p class="success"><?php echo e(session('success')); ?></p>
    <?php endif; ?>

    
    <?php if($errors->any()): ?>
        <div class="error">
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('register.post')); ?>">
        <?php echo csrf_field(); ?>
        <input type="text" name="username" placeholder="Username" value="<?php echo e(old('username')); ?>" required><br>
        <input type="text" name="name" placeholder="Full Name" value="<?php echo e(old('name')); ?>" required><br>
        <input type="email" name="email" placeholder="Email Address" value="<?php echo e(old('email')); ?>" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <input type="password" name="password_confirmation" placeholder="Confirm Password" required><br>
        <input type="text" name="referral" placeholder="Employee Referral Code (optional)" value="<?php echo e(old('referral')); ?>"><br>

        <button type="submit">Register</button>
    </form>

    <p class="note">
        Already have an account? 
        <a href="<?php echo e(route('login')); ?>">Login</a>
    </p>
</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\cems\labtest2\resources\views/register.blade.php ENDPATH**/ ?>