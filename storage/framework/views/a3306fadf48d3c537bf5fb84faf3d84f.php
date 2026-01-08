<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Promotions | Chan's Pizzaria</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fffaf2;
            margin: 0;
            padding: 40px;
        }
        h1 {
            text-align: center;
            color: #b22222;
            margin-bottom: 30px;
        }
        .promotions-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }
        .promotion-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            width: 300px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.2s;
        }
        .promotion-card:hover {
            transform: scale(1.03);
        }
        .promotion-card h2 {
            margin-top: 0;
            color: #ff4d4d;
        }
        .promotion-card p {
            margin: 10px 0;
        }
        .promotion-card .promo-validity {
            font-size: 0.9rem;
            color: gray;
        }
    </style>
</head>
<body>

<?php echo $__env->make('includes.login-navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<h1>Current Promotions</h1>

<div class="promotions-container">
    <?php $__currentLoopData = $promotions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $promo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="promotion-card">
            <h2><?php echo e($promo->title); ?></h2>
            <p><?php echo e($promo->description); ?></p>
            <p class="promo-validity">Valid until: <?php echo e($promo->valid_until->format('d M Y')); ?></p>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>


</body>
</html>
<?php /**PATH C:\xampp\htdocs\cems\labtest2\resources\views/promotions.blade.php ENDPATH**/ ?>