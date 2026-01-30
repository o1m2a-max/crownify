 

<?php $__env->startSection('content'); ?>

<!-- Hero Section -->
<section class="hero" style="
  background-image: url('<?php echo e(asset('img/hero bg.jpg')); ?>');
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  height: 80vh;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  color: white;
  text-align: center;
">
  <h2>Find Your Perfect Crown 👑</h2>
  <p>Shop the latest wigs & hairs with ease.</p>

  <a href="<?php echo e(url('/products')); ?>" class="shop-btn">
    Shop Now
  </a>
</section>

<!-- Featured Products -->
<section class="products">
  <h2>Featured Wigs</h2>

  <div class="product-list">
    <div class="product-card">
      <img src="<?php echo e(asset('img/curly wig.jpg')); ?>" alt="Curly Wig" width="200">
      <h3>Curly Wig</h3>
      <p>$50</p>
       <button onclick="addToCart('curly Wig', 50)">Add to Cart</button>
    </div>

    <div class="product-card">
      <img src="<?php echo e(asset('img/long straight hair.jpg')); ?>" alt="Straight Wig" width="200">
      <h3>Straight Wig</h3>
      <p>$70</p>
       <button onclick="addToCart('straight Wig', 70)">Add to Cart</button>
    </div>
  </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\CROWNIFY WIG STORE\crownify\resources\views/index.blade.php ENDPATH**/ ?>