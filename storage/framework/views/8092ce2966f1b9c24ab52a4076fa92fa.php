<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Crownify | Products</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0; padding: 0;
      background: #fdfdfd;
      color: #333;
    }
    header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: #222;
      color: #fff;
      padding: 15px 30px;
      position: sticky;
      top: 0;
      z-index: 1000;
    }
    header h1 { margin: 0; font-size: 1.7rem; letter-spacing: 1px; }
    nav a {
      color: #fff;
      margin: 0 12px;
      text-decoration: none;
      font-weight: bold;
      transition: color 0.2s;
    }
    nav a:hover { color: #ff4081; }

    .cart-icon { position: relative; }
    .cart-icon span {
      position: absolute;
      top: -8px; right: -8px;
      background: #ff4081;
      color: #fff;
      font-size: 12px;
      padding: 3px 6px;
      border-radius: 50%;
    }
    .cart-dropdown {
      display: none;
      position: absolute;
      right: 0; top: 40px;
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 5px;
      width: 250px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      padding: 10px;
    }
    .checkout-btn {
      display: block;
      text-align: center;
      background: #ff4081;
      color: #fff;
      padding: 8px;
      margin-top: 10px;
      border-radius: 4px;
      text-decoration: none;
      font-weight: bold;
    }

    .hero {
      background: linear-gradient(to right, #ff8a80, #ff4081);
      color: #fff;
      text-align: center;
      padding: 70px 20px;
    }
    .hero h2 { margin: 0; font-size: 2.3rem; }
    .hero p { margin: 10px 0 0; font-size: 1.1rem; }

    .products {
      padding: 50px 20px;
    }
    .products h2 {
      text-align: center;
      margin-bottom: 40px;
      font-size: 2.2rem;
      color: #222;
    }
    .product-list {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
      gap: 25px;
      max-width: 1200px;
      margin: 0 auto;
    }
    .product-card {
      background: #fff;
      border-radius: 12px;
      padding: 18px;
      text-align: center;
      box-shadow: 0 6px 12px rgba(0,0,0,0.08);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .product-card:hover {
      transform: translateY(-10px) scale(1.05);
      box-shadow: 0 10px 20px rgba(0,0,0,0.15);
    }
    .product-card img {
      max-width: 100%;
      border-radius: 10px;
      margin-bottom: 12px;
      transition: transform 0.3s ease;
    }
    .product-card:hover img {
      transform: scale(1.08);
    }
    .product-card h3 { margin: 10px 0 5px; font-size: 1.2rem; }
    .product-card p { color: #555; font-weight: bold; font-size: 1.1rem; }
    .product-card button {
      background: #ff4081;
      color: #fff;
      border: none;
      padding: 10px 18px;
      border-radius: 6px;
      cursor: pointer;
      margin-top: 12px;
      font-size: 0.95rem;
      transition: background 0.3s ease;
    }
    .product-card button:hover {
      background: #e73370;
    }

    footer {
      background: #222;
      color: #fff;
      text-align: center;
      padding: 18px;
      margin-top: 50px;
      font-size: 0.9rem;
    }
  </style>
</head>
<body>

  <header>
    <h1>Crownify</h1>
    <nav>
      <a href="/">Home</a>
     <a href="/products">Products</a>

      <a href="cart.html">Cart</a>
    </nav>
    <div class="cart-icon">
      <span id="cart-count">0</span>
      <button id="cart-btn">🛒</button>
      <div id="cart-dropdown" class="cart-dropdown">
        <h3>My Cart</h3>
        <div id="cart-preview"></div>
        <a href="cart.html" class="checkout-btn">Go to Cart</a>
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
        <img src="../img/curly wig 2.jpg" alt="Curly Wig" width="200">
        <h3>Curly Wig</h3>
        <p>$65</p>
        <button class="add-to-cart-btn"
        data-name="Curly Wig"
        data-price="65">
  Add to Cart
</button>

      </div>
      <div class="product-card">
        <img src="../img/short straight hair.jpg" alt="Straight Wig" width="200">
        <h3>Straight Wig</h3>
        <p>$70</p>
        <button class="add-to-cart-btn"
        data-name="straight Wig"
        data-price="70">
  Add to Cart
</button>

      </div>
      <div class="product-card">
        <img src="../img/wavy wig.jpg" alt="Wavy Wig" width="200">
        <h3>Wavy Wig</h3>
        <p>$75</p>
       <button class="add-to-cart-btn"
        data-name="wavy Wig"
        data-price="75">
  Add to Cart
</button>

      </div>
      <div class="product-card">
        <img src="../img/bob wig.jpg" alt="Bob Wig" width="200">
        <h3>Bob Wig</h3>
        <p>$60</p>
      <button class="add-to-cart-btn"
        data-name="bob Wig"
        data-price="60">
  Add to Cart
</button>

      </div>
      <div class="product-card">
        <img src="../img/afro wig.jpg" alt="Afro Wig" width="200">
        <h3>Afro Wig</h3>
        <p>$50</p>
       <button class="add-to-cart-btn"
        data-name="afro Wig"
        data-price="50">
  Add to Cart
</button>

      </div>
      <div class="product-card">
        <img src="../img/long straight hair.jpg" alt="Long Straight Wig" width="200">
        <h3>Long Straight Wig</h3>
        <p>$100</p>
      <button class="add-to-cart-btn"
        data-name="long straight Wig"
        data-price="100">
  Add to Cart
</button>

      </div>
    </div>
  </section>

  <footer>
    <p>&copy; 2025 Crownify. All Rights Reserved.</p>
  </footer>

  <script src="<?php echo e(asset('js/cart.js')); ?>"></script>

  </script>
</body>
</html><?php /**PATH C:\xampp\htdocs\CROWNIFY WIG STORE\crownify\resources\views/products.blade.php ENDPATH**/ ?>