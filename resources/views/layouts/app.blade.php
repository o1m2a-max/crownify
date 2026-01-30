 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crownify</title>

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <h2>Crownify 👑</h2>

        <a href="{{ url('/') }}">Home</a>
        <a href="{{ url('/products') }}">Products</a>
        <a href="{{ url('/cart') }}">
            Cart (<span id="cart-count">0</span>)
        </a>
        
    </nav>

    <!-- PAGE CONTENT -->
    <main>
        @yield('content')
    </main>

<script src="{{ asset('js/cart.js') }}"></script>


</body>
</html>

