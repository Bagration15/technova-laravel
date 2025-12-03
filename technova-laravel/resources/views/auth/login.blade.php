@extends('layout')
@section('content')
<h1 class="text-2xl">Login</h1>
<form method="POST" action="{{ route('login') }}">@csrf
  <div><label>Email</label><input name="email" type="email" required></div>
  <div><label>Contraseña</label><input name="password" type="password" required></div>
  <button type="submit">Entrar</button>
</form>
@endsection
