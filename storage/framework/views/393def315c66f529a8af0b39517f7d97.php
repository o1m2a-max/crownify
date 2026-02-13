

<?php $__env->startSection('content'); ?>

<style>
.cart-container {
    max-width: 900px;
    margin: 60px auto;
    background: #fff;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.08);
}

.cart-title {
    text-align: center;
    margin-bottom: 30px;
}

.cart-item {
    display: flex;
    justify-content: space-between;
    padding: 15px 0;
    border-bottom: 1px solid #eee;
}

.cart-total {
    text-align: right;
    font-size: 1.3rem;
    margin-top: 20px;
    font-weight: bold;
}

.empty-cart {
    text-align: center;
    padding: 40px;
}
</style>

<div class="cart-container">

    <h2 class="cart-title">My Cart 🛒</h2>

    <?php
        $cart = session('cart', []);
        $total = 0;
    ?>

    <?php if(count($cart) > 0): ?>

     <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

    <?php
        $name = $item['name'] ?? 'Item';
        $price = $item['price'] ?? 0;
        $quantity = $item['quantity'] ?? 1;
        $subtotal = $price * $quantity;
        $total += $subtotal;
    ?>

    <div class="cart-item">
        <span><?php echo e($name); ?> (x<?php echo e($quantity); ?>)</span>
        <span>$<?php echo e($subtotal); ?></span>
    </div>

<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>



        <div class="cart-total">
            Total: $<?php echo e($total); ?>

        </div>
<form action="<?php echo e(url('/cart/clear')); ?>" method="POST" style="text-align:right; margin-top:15px;">
    <?php echo csrf_field(); ?>
    <button type="submit" style="padding:8px 15px; background:red; color:white; border:none; border-radius:5px;">
        Clear Cart
    </button>
</form>

    <?php else: ?>
        <div class="empty-cart">
            <p>Your cart is empty.</p>
        </div>
    <?php endif; ?>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\CROWNIFY WIG STORE\crownify\resources\views/cart.blade.php ENDPATH**/ ?>