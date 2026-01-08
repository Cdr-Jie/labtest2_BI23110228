<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Locations | Chan's Pizzaria</title>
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
            font-size: 50px;
            font-weight: bold;
        }
        .locations-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
        }
        .location-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            width: 300px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.2s;
        }
        .location-card:hover {
            transform: scale(1.03);
        }
        .location-card h2 {
            margin-top: 0;
            color: #ff4d4d;
        }
        .location-card p {
            margin: 5px 0;
        }
        .map {
            width: 100%;
            height: 200px;
            border-radius: 8px;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<?php echo $__env->make('includes.login-navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<h1>Our Locations</h1>
<p>Disclaimer: this is not a real restaurant, the maps shown here are just examples</p>

<div class="locations-container">
    <!-- Example Location 1 -->
    <div class="location-card">
        <h2>Downtown Branch</h2>
        <p>123 Main Street</p>
        <p>City Center, 50000</p>
        <iframe class="map" 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3162.123456789!2d101.678!3d3.12345!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31cc12345abcd123%3A0xabcdef123456!2s123+Main+Street!5e0!3m2!1sen!2smy!4v1600000000000!5m2!1sen!2smy" 
            allowfullscreen="" loading="lazy"></iframe>
    </div>

    <!-- Example Location 2 -->
    <div class="location-card">
        <h2>Suburb Branch</h2>
        <p>456 Market Street</p>
        <p>Suburbia, 60000</p>
        <iframe class="map" 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3162.123456789!2d101.678!3d3.12345!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31cc12345abcd124%3A0xabcdef123457!2s456+Market+Street!5e0!3m2!1sen!2smy!4v1600000000001!5m2!1sen!2smy" 
            allowfullscreen="" loading="lazy"></iframe>
    </div>
</div>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\cems\labtest2\resources\views/view-locations.blade.php ENDPATH**/ ?>