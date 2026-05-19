@extends('layout')

@section('content')

<h1>Featured Games</h1>

<div class="products-grid">

@foreach($products as $product)

<div class="card">

    <img src="{{ asset('images/' . $product->image) }}" width="200">

    <h2>{{ $product->title }}</h2>

    <p>{{ $product->price }} zł</p>

</div>

@endforeach

</div>

@endsection