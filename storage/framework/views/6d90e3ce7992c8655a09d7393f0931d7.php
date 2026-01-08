<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link rel="stylesheet" href="style.css"> -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <title>Contact Us | Chan's Pizzaria</title>
    <?php echo $__env->make('includes.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
</head>
<body class = "info">
    <?php #include "Includes/navbar.php"; ?>

    <div class="container">
        <h1>Contact Us</h1>

        <div class="history">
            <h2>Our Story</h2>
            <p>
                Chan's Pizzaria began as a tiny family-owned stall in 1998, founded by 
                two brothers who believed that great pizza starts with fresh ingredients 
                and a wood-fired oven. What started as a weekend hobby quickly grew into 
                a neighbourhood favourite as customers fell in love with our signature 
                hand-tossed dough and homemade tomato sauce.
            </p>
            <p>
                Today, Chan's Pizzaria has expanded into a full restaurant, staying true 
                to our roots while continuously crafting new flavours. We’re proud to 
                serve pizzas made with passion, tradition, and a little bit of family magic.
            </p>
        </div>

        <h2>Send Us a Message</h2>
        <form action="contact_submit.php" method="POST">
            <label for="name">Your Name</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" required>

            <label for="message">Your Message</label>
            <textarea id="message" name="message" required></textarea>

            <button type="submit">Send Message</button>
        </form>
    </div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\cems\labtest2\resources\views/info.blade.php ENDPATH**/ ?>