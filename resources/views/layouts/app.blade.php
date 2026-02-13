 <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crownify</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">


    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- NAVBAR -->
   <nav class="navbar">
    <h2>Crownify 👑</h2>

    <a href="{{ url('/') }}">Home</a>
    <a href="{{ url('/products') }}">Products</a>

    @php
        $cartCount = count(session('cart', []));
    @endphp

    <a href="{{ url('/cart') }}">
        Cart ({{ $cartCount }})
    </a>
</nav>


    <!-- PAGE CONTENT -->
    <main>
        @yield('content')
    </main>

<script src="{{ asset('js/cart.js') }}"></script>


</body>
</html>

