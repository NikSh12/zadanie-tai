@extends('layout')

@section('content')

<h1>Basket</h1>

@php $total = 0; @endphp

@if(empty($cart))
    <p>Basket is empty</p>
@endif

@foreach($cart as $id => $item)

@php
$total += $item['price'] * $item['quantity'];
@endphp

<div class="card">

    <h3>{{ $item['title'] }}</h3>

    <p>{{ $item['price'] }} zł</p>

    <div style="display:flex; gap:10px; align-items:center;">

        <form method="POST" action="/basket/decrease/{{ $id }}">
            @csrf
            <button class="game-btn">-</button>
        </form>

        <span>{{ $item['quantity'] }}</span>

        <form method="POST" action="/basket/increase/{{ $id }}">
            @csrf
            <button class="game-btn">+</button>
        </form>

    </div>

    <p>
        Subtotal: {{ $item['price'] * $item['quantity'] }} zł
    </p>

    <form method="POST" action="/basket/remove/{{ $id }}">
        @csrf
        <button class="game-btn">Remove</button>
    </form>

</div>

@endforeach

<hr>

<h2>Total: {{ $total }} zł</h2>

@if(!empty($cart))

<div class="card" style="margin-top:20px;">

    <h2>Checkout</h2>

    <form method="POST" action="/order">

        @csrf

        <input type="text" name="name" placeholder="Name" required style="display:block; margin-bottom:10px; padding:8px; width:100%;">

        <input type="email" name="email" placeholder="Email" required style="display:block; margin-bottom:10px; padding:8px; width:100%;">

        <input type="text" name="discount_code" placeholder="Discount code" style="display:block; margin-bottom:10px; padding:8px; width:100%;">

        <button class="game-btn">Place order</button>

    </form>

</div>

@endif

@endsection