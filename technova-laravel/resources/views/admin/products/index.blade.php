@extends('admin.layout')

@section('title', 'Gestión de Productos')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold">Productos</h2>
        <a href="{{ route('admin.products.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
            + Nuevo Producto
        </a>
    </div>
    
    <!-- Búsqueda -->
    <div class="bg-white rounded-lg shadow p-4">
        <form action="{{ route('admin.products.index') }}" method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" 
                   placeholder="Buscar por nombre o SKU..." 
                   class="flex-1 px-4 py-2 border rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
            <button type="submit" class="bg-gray-600 text-white px-6 py-2 rounded hover:bg-gray-700">
                Buscar
            </button>
            @if(request('search'))
                <a href="{{ route('admin.products.index') }}" class="bg-gray-200 text-gray-700 px-6 py-2 rounded hover:bg-gray-300">
                    Limpiar
                </a>
            @endif
        </form>
    </div>
    
    <!-- Tabla de productos -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Producto</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SKU</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Categoría</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Precio</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stock</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Estado</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($products as $product)
                    <tr>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                @if($product->image)
                                    <img src="{{ $product->image }}" alt="{{ $product->name }}" 
                                         class="w-10 h-10 rounded object-cover mr-3">
                                @endif
                                <div>
                                    <p class="font-medium">{{ $product->name }}</p>
                                    @if($product->featured)
                                        <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded">Destacado</span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm">{{ $product->sku }}</td>
                        <td class="px-6 py-4 text-sm">{{ $product->category }}</td>
                        <td class="px-6 py-4 text-sm">
                            @if($product->has_discount)
                                <span class="line-through text-gray-500">${{ number_format($product->price, 2) }}</span>
                                <span class="text-green-600 font-bold">${{ number_format($product->discount_price, 2) }}</span>
                            @else
                                ${{ number_format($product->price, 2) }}
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <form action="{{ route('admin.products.update-stock', $product) }}" method="POST" class="flex items-center gap-1">
                                @csrf
                                @method('PATCH')
                                <input type="number" name="stock" value="{{ $product->stock }}" 
                                       class="w-16 px-2 py-1 border rounded text-center" min="0">
                                <button type="submit" class="text-blue-600 hover:text-blue-800">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </button>
                            </form>
                        </td>
                        <td class="px-6 py-4">
                            <form action="{{ route('admin.products.toggle-active', $product) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="text-sm">
                                    @if($product->active)
                                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded">Activo</span>
                                    @else
                                        <span class="px-2 py-1 bg-gray-100 text-gray-800 rounded">Inactivo</span>
                                    @endif
                                </button>
                            </form>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.products.edit', $product) }}" 
                                   class="text-blue-600 hover:text-blue-800">
                                    Editar
                                </a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" 
                                      onsubmit="return confirm('¿Estás seguro de eliminar este producto?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        
        @if($products->isEmpty())
            <div class="text-center py-12">
                <p class="text-gray-500">No se encontraron productos.</p>
            </div>
        @endif
    </div>
    
    <!-- Paginación -->
    <div class="mt-4">
        {{ $products->links() }}
    </div>
</div>
@endsection
