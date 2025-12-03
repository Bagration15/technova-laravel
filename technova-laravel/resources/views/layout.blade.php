<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>TECHNOVA</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="/css/app.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
  <nav class="p-4 bg-white shadow">
    <div class="container mx-auto flex justify-between">
      <a href="{{ route('home') }}" class="font-bold">TECHNOVA</a>
      <div class="flex items-center gap-4">
        <a href="{{ route('products.index') }}">Productos</a>
        <a href="{{ route('cart.index') }}">Carrito</a>
        @auth
          @if(auth()->user()->is_admin)
            <a href="{{ route('admin.dashboard') }}" class="text-blue-600 font-semibold">Panel Admin</a>
          @endif
          <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Salir</button></form>
        @else
          <a href="{{ route('login') }}">Login</a>
          <a href="{{ route('register') }}">Registro</a>
        @endauth
      </div>
    </div>
  </nav>
  <main class="container mx-auto p-4">
    @if(session('success'))
      <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4">
        {{ session('success') }}
      </div>
    @endif
    @if(session('error'))
      <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">
        {{ session('error') }}
      </div>
    @endif
    @yield('content')
  </main>
</body>
</html>
