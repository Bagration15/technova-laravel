@extends('layout')
@section('content')
<h1 class="text-2xl font-bold mb-4">Productos</h1>
<div class="grid grid-cols-3 gap-4">
  @foreach($products as $p)
    <div class="bg-white p-4 shadow rounded">
      <h3 class="font-semibold">{{ $p->name }}</h3>
      <p>{{ $p->description }}</p>
      <p class="mt-2 font-bold">${{ number_format($p->price,2) }}</p>
      <form method="POST" action="{{ route('cart.add',$p) }}">@csrf<button type="submit">Agregar al carrito</button></form>
      <a href="{{ route('products.show',$p) }}">Detalle</a>
    </div>
  @endforeach
</div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection
