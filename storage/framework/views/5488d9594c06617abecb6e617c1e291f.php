<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Pizza | Chan's Pizzaria</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fffaf2;
            margin: 0;
            padding: 40px;
            text-align: center;
        }
        .order-card {
            max-width: 400px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 16px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
            text-align: center;
        }
        select, input[type="number"], button {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 10px;
            border: 1px solid #ddd;
            font-size: 15px;
        }
        button {
            background: #ff4d4d;
            color: white;
            border: none;
            font-size: 17px;
            cursor: pointer;
            transition: 0.2s;
        }
        button:hover {
            background: #e60000;
        }
        .total {
            font-weight: bold;
            margin-top: 15px;
        }
    </style>
</head>
<body>

<?php echo $__env->make('includes.login-navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<div class="order-card">
    <h2>🍕 Order Your Pizza</h2>

    <form action="<?php echo e(route('order.store')); ?>" method="POST">
    <?php echo csrf_field(); ?>
        <!-- size and toppings dropdowns here -->
        <label for="size">Select Pizza Size</label>
        <select id="size" name="size" required>
            <option value="small" data-price="15">Small (RM 15)</option>
            <option value="medium" data-price="25">Medium (RM 25)</option>
            <option value="large" data-price="35">Large (RM 35)</option>
        </select>

        <!-- Toppings -->
        <label for="topping1">Topping 1</label>
        <select id="topping1" name="toppings[]">
            <option value="">None</option>
            <option value="pepperoni">Pepperoni</option>
            <option value="mushrooms">Mushrooms</option>
            <option value="onions">Onions</option>
            <option value="extra_cheese">Extra Cheese</option>
            <option value="pineapple">Pineapple</option>
            <option value="ham">Ham</option>
        </select>

        <label for="topping2">Topping 2</label>
        <select id="topping2" name="toppings[]">
            <option value="">None</option>
            <option value="pepperoni">Pepperoni</option>
            <option value="mushrooms">Mushrooms</option>
            <option value="onions">Onions</option>
            <option value="extra_cheese">Extra Cheese</option>
            <option value="pineapple">Pineapple</option>
            <option value="ham">Ham</option>
        </select>

        <label for="topping3">Topping 3</label>
        <select id="topping3" name="toppings[]">
            <option value="">None</option>
            <option value="pepperoni">Pepperoni</option>
            <option value="mushrooms">Mushrooms</option>
            <option value="onions">Onions</option>
            <option value="extra_cheese">Extra Cheese</option>
            <option value="pineapple">Pineapple</option>
            <option value="ham">Ham</option>
        </select>

        <label for="topping4">Topping 4 (Extra RM 5 if more than 3)</label>
        <select id="topping4" name="toppings[]">
            <option value="">None</option>
            <option value="pepperoni">Pepperoni</option>
            <option value="mushrooms">Mushrooms</option>
            <option value="onions">Onions</option>
            <option value="extra_cheese">Extra Cheese</option>
            <option value="pineapple">Pineapple</option>
            <option value="ham">Ham</option>
        </select>

        <div class="total" id="totalPrice">Total: RM 0</div>

    
        <label for="name">Your Name</label>
        <input type="text" name="customer_name" required>
        

        <label for="email">Email Address</label>
        <input type="email" name="customer_email" required>

        <button type="submit">Place Order</button>
    </form>

    <?php if(session('success')): ?>
        <p style="color: green; font-weight: bold;"><?php echo e(session('success')); ?></p>
    <?php endif; ?>


    </form>
</div>

<script>
const form = document.getElementById('pizzaForm');
const sizeSelect = document.getElementById('size');
const toppingSelects = [
    document.getElementById('topping1'),
    document.getElementById('topping2'),
    document.getElementById('topping3'),
    document.getElementById('topping4')
];
const totalDiv = document.getElementById('totalPrice');

function calculateTotal() {
    let sizePrice = parseFloat(sizeSelect.selectedOptions[0].dataset.price);
    let toppingsSelected = toppingSelects.filter(t => t.value !== "").length;
    let extra = toppingsSelected > 3 ? 5 : 0;
    let total = sizePrice + extra;
    totalDiv.textContent = "Total: RM " + total;
}

// Update total when size or toppings change
sizeSelect.addEventListener('change', calculateTotal);
toppingSelects.forEach(t => t.addEventListener('change', calculateTotal));

// Initial total
calculateTotal();

// Prevent actual form submit (for demo)
form.addEventListener('submit', function(e){
    e.preventDefault();
    alert(totalDiv.textContent + " — Order placed!");
});
</script>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\cems\labtest2\resources\views/order.blade.php ENDPATH**/ ?>