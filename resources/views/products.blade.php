@extends('layout')

@section('content')

<h1>All Products</h1>

<div class="products-grid">

@foreach($products as $product)

<div class="card">

    <img src="{{ asset('images/' . $product->image) }}" width="200">

    <h2>{{ $product->title }}</h2>

    <p>{{ $product->price }} zł</p>

    <form method="POST" action="/basket/add/{{ $product->id }}">
    @csrf
    <button class="game-btn">Add to basket</button>
</form>

</div>

@endforeach

</div>

@endsection