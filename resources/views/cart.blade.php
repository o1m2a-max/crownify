@extends('layouts.app')

@section('content')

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

    @php
        $cart = session('cart', []);
        $total = 0;
    @endphp

    @if(count($cart) > 0)

     @foreach($cart as $item)

    @php
        $name = $item['name'] ?? 'Item';
        $price = $item['price'] ?? 0;
        $quantity = $item['quantity'] ?? 1;
        $subtotal = $price * $quantity;
        $total += $subtotal;
    @endphp

    <div class="cart-item">
        <span>{{ $name }} (x{{ $quantity }})</span>
        <span>${{ $subtotal }}</span>
    </div>

@endforeach



        <div class="cart-total">
            Total: ${{ $total }}
        </div>
<form action="{{ url('/cart/clear') }}" method="POST" style="text-align:right; margin-top:15px;">
    @csrf
    <button type="submit" style="padding:8px 15px; background:red; color:white; border:none; border-radius:5px;">
        Clear Cart
    </button>
</form>

    @else
        <div class="empty-cart">
            <p>Your cart is empty.</p>
        </div>
    @endif

</div>

@endsection