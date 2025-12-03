@extends('layout')
@section('content')
<h1 class="text-2xl">Registro</h1>
<form method="POST" action="{{ route('register') }}">@csrf
  <div><label>Nombre</label><input name="name" required></div>
  <div><label>Email</label><input name="email" type="email" required></div>
  <div><label>Contraseña</label><input name="password" type="password" required></div>
  <div><label>Confirmar</label><input name="password_confirmation" type="password" required></div>
  <button type="submit">Registrarme</button>
</form>
@endsection
