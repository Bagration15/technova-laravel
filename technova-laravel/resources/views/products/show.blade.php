@extends('layout')
@section('content')
<div class="bg-white p-6 shadow rounded">
  <h1 class="text-xl font-bold">{{ $product->name }}</h1>
  <p class="mt-2">{{ $product->description }}</p>
  <p class="mt-4 font-bold">${{ number_format($product->price,2) }}</p>
  <form method="POST" action="{{ route('cart.add',$product) }}">@csrf<button type="submit">Agregar al carrito</button></form>
</div>
@endsection
