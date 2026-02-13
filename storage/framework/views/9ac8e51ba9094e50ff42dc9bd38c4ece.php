 <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crownify</title>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">


    <!-- CSS -->
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
</head>
<body>

    <!-- NAVBAR -->
   <nav class="navbar">
    <h2>Crownify 👑</h2>

    <a href="<?php echo e(url('/')); ?>">Home</a>
    <a href="<?php echo e(url('/products')); ?>">Products</a>

    <?php
        $cartCount = count(session('cart', []));
    ?>

    <a href="<?php echo e(url('/cart')); ?>">
        Cart (<?php echo e($cartCount); ?>)
    </a>
</nav>


    <!-- PAGE CONTENT -->
    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

<script src="<?php echo e(asset('js/cart.js')); ?>"></script>


</body>
</html>

<?php /**PATH C:\xampp\htdocs\CROWNIFY WIG STORE\crownify\resources\views/layouts/app.blade.php ENDPATH**/ ?>