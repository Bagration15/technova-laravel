@extends('admin.layout')

@section('title', 'Detalle de Orden')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold">Orden: {{ $order->order_number }}</h2>
            <p class="text-gray-500">Fecha: {{ $order->created_at->format('d/m/Y H:i') }}</p>
        </div>
        <a href="{{ route('admin.orders.index') }}" 
           class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
            Volver
        </a>
    </div>
    
    <!-- Información del Cliente -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-bold mb-4">Información del Cliente</h3>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-sm text-gray-500">Nombre</p>
                <p class="font-medium">{{ $order->customer_name }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Email</p>
                <p class="font-medium">{{ $order->customer_email }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Teléfono</p>
                <p class="font-medium">{{ $order->customer_phone ?? 'N/A' }}</p>
            </div>
            <div>
                <p class="text-sm text-gray-500">Método de Pago</p>
                <p class="font-medium">{{ ucfirst($order->payment_method) }}</p>
            </div>
        </div>
        <div class="mt-4">
            <p class="text-sm text-gray-500">Dirección de Envío</p>
            <p class="font-medium">{{ $order->shipping_address }}, {{ $order->city }} {{ $order->postal_code }}</p>
        </div>
    </div>
    
    <!-- Productos -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-bold mb-4">Productos</h3>
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left">Producto</th>
                    <th class="px-4 py-2 text-left">Precio</th>
                    <th class="px-4 py-2 text-left">Cantidad</th>
                    <th class="px-4 py-2 text-left">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr class="border-b">
                        <td class="px-4 py-2">{{ $item->product_name }}</td>
                        <td class="px-4 py-2">${{ number_format($item->price, 2) }}</td>
                        <td class="px-4 py-2">{{ $item->quantity }}</td>
                        <td class="px-4 py-2">${{ number_format($item->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <!-- Totales y Estados -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Totales -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-bold mb-4">Totales</h3>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span>Subtotal:</span>
                    <span>${{ number_format($order->subtotal, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Impuestos:</span>
                    <span>${{ number_format($order->tax, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Envío:</span>
                    <span>${{ number_format($order->shipping, 2) }}</span>
                </div>
                <div class="flex justify-between font-bold text-lg border-t pt-2">
                    <span>Total:</span>
                    <span>${{ number_format($order->total, 2) }}</span>
                </div>
            </div>
        </div>
        
        <!-- Cambiar Estados -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-bold mb-4">Gestionar Orden</h3>
            
            <!-- Estado de la Orden -->
            <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="mb-4">
                @csrf
                @method('PATCH')
                <label class="block text-sm font-medium mb-2">Estado de la Orden</label>
                <div class="flex gap-2">
                    <select name="status" class="flex-1 px-4 py-2 border rounded">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pendiente</option>
                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Procesando</option>
                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Enviado</option>
                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Entregado</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelado</option>
                    </select>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Actualizar
                    </button>
                </div>
            </form>
            
            <!-- Estado de Pago -->
            <form action="{{ route('admin.orders.update-payment-status', $order) }}" method="POST">
                @csrf
                @method('PATCH')
                <label class="block text-sm font-medium mb-2">Estado de Pago</label>
                <div class="flex gap-2">
                    <select name="payment_status" class="flex-1 px-4 py-2 border rounded">
                        <option value="pending" {{ $order->payment_status == 'pending' ? 'selected' : '' }}>Pendiente</option>
                        <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Pagado</option>
                        <option value="failed" {{ $order->payment_status == 'failed' ? 'selected' : '' }}>Fallido</option>
                        <option value="refunded" {{ $order->payment_status == 'refunded' ? 'selected' : '' }}>Reembolsado</option>
                    </select>
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                        Actualizar
                    </button>
                </div>
            </form>
            
            @if($order->status == 'cancelled')
                <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" 
                      onsubmit="return confirm('¿Estás seguro de eliminar esta orden?');" class="mt-4">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                        Eliminar Orden
                    </button>
                </form>
            @endif
        </div>
    </div>
    
    @if($order->notes)
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-bold mb-2">Notas</h3>
            <p class="text-gray-700">{{ $order->notes }}</p>
        </div>
    @endif
</div>
@endsection


