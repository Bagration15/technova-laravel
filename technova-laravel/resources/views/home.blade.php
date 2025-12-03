@extends('layout')
@section('content')
<h1 class="text-2xl font-bold mb-4">Bienvenido a TECHNOVA</h1>
<div class="grid grid-cols-3 gap-4">
  @foreach($featured as $p)
    <div class="bg-white p-4 shadow rounded">
      <h3 class="font-semibold">{{ $p->name }}</h3>
      <p>{{ $p->description }}</p>
      <p class="mt-2 font-bold">${{ number_format($p->price,2) }}</p>
      <a href="{{ route('products.show',$p) }}" class="inline-block mt-2">Ver</a>
    </div>
  @endforeach
</div>
@endsection
