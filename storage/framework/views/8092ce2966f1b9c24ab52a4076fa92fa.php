

<?php $__env->startSection('content'); ?>

<header>
    <h1>Crownify</h1>
    <nav>
        <a href="<?php echo e(url('/')); ?>">Home</a>
        <a href="<?php echo e(url('/products')); ?>">Products</a>
        <a href="<?php echo e(url('/cart')); ?>">Cart</a>
    </nav>

    <div class="cart-icon">
        <span id="cart-count">0</span>
        <button id="cart-btn">🛒</button>

        <div id="cart-dropdown" class="cart-dropdown">
            <h3>My Cart</h3>
            <div id="cart-preview"></div>
            <a href="<?php echo e(url('/cart')); ?>" class="checkout-btn">Go to Cart</a>
        </div>
    </div>
</header>

<section class="hero">
    <h2>Shop Our Collection 👑</h2>
    <p>Choose from a wide range of premium wigs & hairstyles</p>
</section>

<section class="products">
    <h2>All Products</h2>

    <div class="product-list">

        <div class="product-card">
            <img src="<?php echo e(asset('img/curly wig 2.jpg')); ?>" alt="Curly Wig">
            <h3>Curly Wig</h3>
            <p>$65</p>
            <button class="add-to-cart-btn"
        data-id="1"
        data-name="Curly Wig"
        data-price="65">
    Add to Cart
</button>

        </div>

        <div class="product-card">
            <img src="<?php echo e(asset('img/short straight hair.jpg')); ?>" alt="Straight Wig">
            <h3>Straight Wig</h3>
            <p>$70</p>
            <button class="add-to-cart-btn"
            data-id="2"
                data-name="Straight Wig"
                data-price="70">
                Add to Cart
            </button>
        </div>

        <div class="product-card">
            <img src="<?php echo e(asset('img/wavy wig.jpg')); ?>" alt="Wavy Wig">
            <h3>Wavy Wig</h3>
            <p>$75</p>
            <button class="add-to-cart-btn"
            data-id="3"
                data-name="Wavy Wig"
                data-price="75">
                Add to Cart
            </button>
        </div>

        <div class="product-card">
            <img src="<?php echo e(asset('img/bob wig.jpg')); ?>" alt="Bob Wig">
            <h3>Bob Wig</h3>
            <p>$60</p>
            <button class="add-to-cart-btn"
            data-id="4"
                data-name="Bob Wig"
                data-price="60">
                Add to Cart
            </button>
        </div>

        <div class="product-card">
            <img src="<?php echo e(asset('img/afro wig.jpg')); ?>" alt="Afro Wig">
            <h3>Afro Wig</h3>
            <p>$50</p>
            <button class="add-to-cart-btn"
            data-id="5"
                data-name="Afro Wig"
                data-price="50">
                Add to Cart
            </button>
        </div>

        <div class="product-card">
            <img src="<?php echo e(asset('img/long straight hair.jpg')); ?>" alt="Long Straight Wig">
            <h3>Long Straight Wig</h3>
            <p>$100</p>
            <button class="add-to-cart-btn"
            data-id="6"
                data-name="Long Straight Wig"
                data-price="100">
                Add to Cart
            </button>
        </div>

    </div>
</section>

<script src="<?php echo e(asset('js/cart.js')); ?>"></script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\CROWNIFY WIG STORE\crownify\resources\views/products.blade.php ENDPATH**/ ?>