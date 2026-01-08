<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chan's Pizzaria | Home</title>
    <!-- <link rel="stylesheet" href="style.css"> -->
    
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

</head>
<body>

<?php #include "Includes/login-navbar.php"; ?>
<?php echo $__env->make('includes.login-navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="home-container">
    <h1>Welcome to Chan's Pizzaria!</h1>

    <p>
        For over 25 years, Chan's Pizzaria has been serving the finest hand-tossed pizzas in town. 
        Our secret is simple: fresh ingredients, traditional recipes, and a whole lot of love baked into every pie. 
        From classic Margherita to our signature Fire Roasted Pepperoni, there’s a slice for everyone.
    </p>
    <img class = "pizza-pics" src="<?php echo e(asset(path: 'images/pizza.png')); ?>">
    <p>
        Our journey began in a tiny corner of the neighborhood where two brothers started experimenting with dough 
        and sauces every weekend. Word quickly spread, and soon Bella Fiore became a local favorite. Today, we 
        bring that same passion and dedication to every pizza we make.
    </p>
   <img class = "pizza-pics" src="<?php echo e(asset(path: 'images/pizza2.png')); ?>">
    <p>
        Whether you’re dining in, taking out, or ordering online, we promise an experience filled with flavor, warmth, 
        and a little slice of Italy in every bite. Don’t forget to try our special weekly creations and seasonal toppings — 
        each designed to surprise your taste buds!
    </p>
   <img class = "pizza-pics" src="<?php echo e(asset(path: 'images/pizza3.png')); ?>">
    <p>
        Join us in celebrating the art of pizza. Because at Chan's Pizzaria, it’s not just food, it’s a tradition, a community, 
        and most importantly, a reason to share smiles with every slice.
    </p>
</div>
<!-- <?php #include "Includes/footer.php" ?> -->
<?php echo $__env->make('includes.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\cems\labtest2\resources\views/home.blade.php ENDPATH**/ ?>