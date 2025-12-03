@extends('layout')
@section('content')
<h1 class="text-2xl font-bold mb-4">Carrito</h1>
@if(empty($items))
  <p>Tu carrito está vacío.</p>
@else
  <table class="w-full bg-white p-4">
    <thead><tr><th>Producto</th><th>Cantidad</th><th>Precio</th><th></th></tr></thead>
    <tbody>
      @foreach($items as $it)
      <tr>
        <td>{{ $it['product']->name }}</td>
        <td>{{ $it['qty'] }}</td>
        <td>${{ number_format($it['product']->price * $it['qty'],2) }}</td>
        <td>
          <form method="POST" action="{{ route('cart.remove',$it['product']) }}">@csrf<button type="submit">Quitar</button></form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
  <p class="mt-4 font-bold">Total: ${{ number_format($total,2) }}</p>
@endif
@endsection
