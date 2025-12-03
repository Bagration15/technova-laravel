@extends('layout')

@section('content')
<div class="max-w-6xl mx-auto">
    <h1 class="text-3xl font-bold mb-8">Finalizar Compra</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Formulario de checkout -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-xl font-bold mb-4">Información de Envío</h2>
                
                <form action="{{ route('checkout.process') }}" method="POST">
                    @csrf
                    
                    @if($errors->any())
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4">
                            <ul class="list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="customer_name" class="block text-sm font-medium text-gray-700 mb-2">
                                Nombre Completo *
                            </label>
                            <input type="text" name="customer_name" id="customer_name" 
                                   value="{{ old('customer_name', auth()->user()->name ?? '') }}"
                                   class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   required>
                        </div>
                        
                        <div>
                            <label for="customer_email" class="block text-sm font-medium text-gray-700 mb-2">
                                Correo Electrónico *
                            </label>
                            <input type="email" name="customer_email" id="customer_email" 
                                   value="{{ old('customer_email', auth()->user()->email ?? '') }}"
                                   class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="customer_phone" class="block text-sm font-medium text-gray-700 mb-2">
                            Teléfono *
                        </label>
                        <input type="tel" name="customer_phone" id="customer_phone" 
                               value="{{ old('customer_phone') }}"
                               class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                               required>
                    </div>

                    <div class="mb-4">
                        <label for="shipping_address" class="block text-sm font-medium text-gray-700 mb-2">
                            Dirección de Envío *
                        </label>
                        <textarea name="shipping_address" id="shipping_address" rows="3"
                                  class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                  required>{{ old('shipping_address') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="city" class="block text-sm font-medium text-gray-700 mb-2">
                                Ciudad *
                            </label>
                            <input type="text" name="city" id="city" 
                                   value="{{ old('city') }}"
                                   class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                   required>
                        </div>
                        
                        <div>
                            <label for="postal_code" class="block text-sm font-medium text-gray-700 mb-2">
                                Código Postal
                            </label>
                            <input type="text" name="postal_code" id="postal_code" 
                                   value="{{ old('postal_code') }}"
                                   class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>

                    <h3 class="text-lg font-bold mb-3 mt-6">Método de Pago</h3>
                    
                    <div class="space-y-2 mb-4">
                        <label class="flex items-center">
                            <input type="radio" name="payment_method" value="cash" 
                                   {{ old('payment_method') == 'cash' ? 'checked' : '' }}
                                   class="mr-2" required>
                            <span>Pago contra entrega (Efectivo)</span>
                        </label>
                        
                        <label class="flex items-center">
                            <input type="radio" name="payment_method" value="transfer" 
                                   {{ old('payment_method') == 'transfer' ? 'checked' : '' }}
                                   class="mr-2" required>
                            <span>Transferencia Bancaria</span>
                        </label>
                        
                        <label class="flex items-center">
                            <input type="radio" name="payment_method" value="card" 
                                   {{ old('payment_method') == 'card' ? 'checked' : '' }}
                                   class="mr-2" required>
                            <span>Tarjeta de Crédito/Débito</span>
                        </label>
                    </div>

                    <div class="mb-4">
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                            Notas o Instrucciones Especiales
                        </label>
                        <textarea name="notes" id="notes" rows="2"
                                  class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('notes') }}</textarea>
                    </div>

                    <div class="mb-6">
                        <label class="flex items-center">
                            <input type="checkbox" name="terms" value="1" 
                                   {{ old('terms') ? 'checked' : '' }}
                                   class="mr-2" required>
                            <span class="text-sm">
                                Acepto los <a href="#" class="text-blue-600 hover:underline">términos y condiciones</a> 
                                y la <a href="#" class="text-blue-600 hover:underline">política de privacidad</a> *
                            </span>
                        </label>
                    </div>

                    <button type="submit" class="w-full bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 transition font-semibold">
                        Confirmar Pedido
                    </button>
                </form>
            </div>
        </div>

        <!-- Resumen del pedido -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-lg p-6 sticky top-4">
                <h2 class="text-xl font-bold mb-4">Resumen del Pedido</h2>
                
                <div class="space-y-3 mb-4">
                    @foreach($items as $item)
                        <div class="flex justify-between text-sm">
                            <div class="flex-1">
                                <p class="font-medium">{{ $item['product']->name }}</p>
                                <p class="text-gray-500">Cantidad: {{ $item['qty'] }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-medium">${{ number_format($item['subtotal'], 2) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <div class="border-t pt-4 space-y-2">
                    <div class="flex justify-between text-sm">
                        <span>Subtotal:</span>
                        <span>${{ number_format($subtotal, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span>IVA (19%):</span>
                        <span>${{ number_format($tax, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span>Envío:</span>
                        <span>{{ $shipping == 0 ? 'GRATIS' : '$' . number_format($shipping, 2) }}</span>
                    </div>
                    <div class="border-t pt-2">
                        <div class="flex justify-between text-lg font-bold">
                            <span>Total:</span>
                            <span class="text-green-600">${{ number_format($total, 2) }}</span>
                        </div>
                    </div>
                </div>
                
                <div class="mt-6 p-4 bg-blue-50 rounded-lg">
                    <p class="text-sm text-blue-800">
                        <strong>Envío Seguro</strong><br>
                        Tu pedido será enviado en 2-3 días hábiles.
                    </p>
                </div>
                
                <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                    <p class="text-sm text-gray-600">
                        <strong>Garantía de Satisfacción</strong><br>
                        30 días de devolución sin preguntas.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
