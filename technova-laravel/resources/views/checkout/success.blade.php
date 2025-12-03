@extends('layout')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-lg p-8 text-center">
        <!-- Icono de éxito -->
        <div class="mb-6">
            <svg class="w-24 h-24 text-green-500 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
        
        <h1 class="text-3xl font-bold text-gray-800 mb-4">¡Pedido Confirmado!</h1>
        
        <p class="text-lg text-gray-600 mb-2">
            Gracias por tu compra, <strong>{{ $order->customer_name }}</strong>
        </p>
        
        <p class="text-gray-500 mb-6">
            Tu pedido ha sido procesado exitosamente y pronto recibirás un correo de confirmación.
        </p>
        
        <!-- Información del pedido -->
        <div class="bg-gray-50 rounded-lg p-6 mb-6 text-left max-w-2xl mx-auto">
            <h2 class="text-xl font-bold mb-4">Detalles del Pedido</h2>
            
            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <p class="text-sm text-gray-500">Número de Orden</p>
                    <p class="font-bold text-blue-600">{{ $order->order_number }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Fecha</p>
                    <p class="font-semibold">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total</p>
                    <p class="font-bold text-green-600">${{ number_format($order->total, 2) }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Método de Pago</p>
                    <p class="font-semibold">
                        @switch($order->payment_method)
                            @case('cash')
                                Efectivo contra entrega
                                @break
                            @case('transfer')
                                Transferencia Bancaria
                                @break
                            @case('card')
                                Tarjeta de Crédito/Débito
                                @break
                        @endswitch
                    </p>
                </div>
            </div>
            
            <div class="border-t pt-4">
                <p class="text-sm text-gray-500 mb-1">Dirección de Envío</p>
                <p class="font-semibold">{{ $order->shipping_address }}</p>
                <p class="text-gray-600">{{ $order->city }}{{ $order->postal_code ? ', ' . $order->postal_code : '' }}</p>
            </div>
        </div>
        
        <!-- Productos del pedido -->
        <div class="bg-white border rounded-lg p-6 mb-6 text-left max-w-2xl mx-auto">
            <h3 class="text-lg font-bold mb-4">Productos Ordenados</h3>
            
            <div class="space-y-3">
                @foreach($order->items as $item)
                    <div class="flex justify-between items-center py-2 border-b last:border-0">
                        <div>
                            <p class="font-medium">{{ $item->product_name }}</p>
                            <p class="text-sm text-gray-500">Cantidad: {{ $item->quantity }}</p>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold">${{ number_format($item->subtotal, 2) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        
        <!-- Próximos pasos -->
        <div class="bg-blue-50 rounded-lg p-6 mb-6 max-w-2xl mx-auto">
            <h3 class="text-lg font-bold mb-3 text-blue-800">¿Qué sigue?</h3>
            <ul class="text-left space-y-2 text-blue-700">
                <li class="flex items-start">
                    <svg class="w-5 h-5 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <span>Recibirás un correo de confirmación en {{ $order->customer_email }}</span>
                </li>
                <li class="flex items-start">
                    <svg class="w-5 h-5 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <span>Tu pedido será procesado en las próximas 24 horas</span>
                </li>
                <li class="flex items-start">
                    <svg class="w-5 h-5 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                    <span>El envío se realizará en 2-3 días hábiles</span>
                </li>
                @if($order->payment_method == 'transfer')
                <li class="flex items-start">
                    <svg class="w-5 h-5 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="font-semibold">Realiza la transferencia a los datos bancarios enviados por correo</span>
                </li>
                @endif
            </ul>
        </div>
        
        <!-- Botones de acción -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('products.index') }}" 
               class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-semibold">
                Seguir Comprando
            </a>
            @auth
            <a href="{{ route('home') }}" 
               class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-semibold">
                Ver Mis Pedidos
            </a>
            @endauth
            <button onclick="window.print()" 
                    class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-semibold">
                Imprimir Recibo
            </button>
        </div>
        
        <!-- Información de contacto -->
        <div class="mt-8 pt-8 border-t text-center">
            <p class="text-gray-600">
                ¿Tienes alguna pregunta? Contáctanos:
            </p>
            <p class="text-blue-600 font-semibold">
                soporte@technova.com | +57 123 456 7890
            </p>
        </div>
    </div>
</div>
@endsection
