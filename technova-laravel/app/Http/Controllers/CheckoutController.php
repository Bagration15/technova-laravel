<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    /**
     * Mostrar formulario de checkout
     */
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('warning', 'Tu carrito está vacío.');
        }
        
        $items = [];
        $subtotal = 0;
        $outOfStock = [];
        
        foreach ($cart as $id => $qty) {
            $product = Product::find($id);
            
            if (!$product) {
                unset($cart[$id]);
                continue;
            }
            
            // Verificar stock
            if ($product->stock < $qty) {
                $outOfStock[] = $product->name;
                continue;
            }
            
            $items[] = [
                'product' => $product,
                'qty' => $qty,
                'subtotal' => $product->current_price * $qty
            ];
            
            $subtotal += $product->current_price * $qty;
        }
        
        // Si hay productos sin stock
        if (!empty($outOfStock)) {
            return redirect()->route('cart.index')
                ->with('error', 'Los siguientes productos no tienen stock suficiente: ' . implode(', ', $outOfStock));
        }
        
        // Calcular totales
        $tax = $subtotal * 0.19; // 19% IVA
        $shipping = $subtotal > 100 ? 0 : 10; // Envío gratis sobre $100
        $total = $subtotal + $tax + $shipping;
        
        $request->session()->put('cart', $cart);
        
        return view('checkout.index', compact('items', 'subtotal', 'tax', 'shipping', 'total'));
    }
    
    /**
     * Procesar la orden
     */
    public function process(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'customer_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string',
            'city' => 'required|string|max:100',
            'postal_code' => 'nullable|string|max:10',
            'payment_method' => 'required|in:cash,transfer,card',
            'terms' => 'accepted'
        ], [
            'customer_name.required' => 'El nombre es obligatorio',
            'customer_email.required' => 'El correo es obligatorio',
            'customer_phone.required' => 'El teléfono es obligatorio',
            'shipping_address.required' => 'La dirección es obligatoria',
            'city.required' => 'La ciudad es obligatoria',
            'payment_method.required' => 'Seleccione un método de pago',
            'terms.accepted' => 'Debe aceptar los términos y condiciones'
        ]);
        
        $cart = $request->session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Tu carrito está vacío.');
        }
        
        DB::beginTransaction();
        
        try {
            // Calcular totales
            $subtotal = 0;
            $items = [];
            
            foreach ($cart as $id => $qty) {
                $product = Product::find($id);
                
                if (!$product || $product->stock < $qty) {
                    throw new \Exception("Producto no disponible: {$product->name}");
                }
                
                $price = $product->current_price;
                $itemSubtotal = $price * $qty;
                
                $items[] = [
                    'product' => $product,
                    'qty' => $qty,
                    'price' => $price,
                    'subtotal' => $itemSubtotal
                ];
                
                $subtotal += $itemSubtotal;
            }
            
            $tax = $subtotal * 0.19;
            $shipping = $subtotal > 100 ? 0 : 10;
            $total = $subtotal + $tax + $shipping;
            
            // Crear la orden
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => Auth::id(),
                'customer_name' => $request->customer_name,
                'customer_email' => $request->customer_email,
                'customer_phone' => $request->customer_phone,
                'shipping_address' => $request->shipping_address,
                'city' => $request->city,
                'postal_code' => $request->postal_code,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'shipping' => $shipping,
                'total' => $total,
                'status' => 'pending',
                'payment_status' => 'pending',
                'payment_method' => $request->payment_method,
                'notes' => $request->notes
            ]);
            
            // Crear los items de la orden y actualizar stock
            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product']->id,
                    'product_name' => $item['product']->name,
                    'price' => $item['price'],
                    'quantity' => $item['qty'],
                    'subtotal' => $item['subtotal']
                ]);
                
                // Reducir stock
                $item['product']->decreaseStock($item['qty']);
            }
            
            DB::commit();
            
            // Limpiar carrito
            $request->session()->forget('cart');
            
            // TODO: Enviar email de confirmación
            
            return redirect()->route('checkout.success', $order->order_number)
                ->with('success', 'Tu orden ha sido procesada exitosamente.');
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->with('error', 'Error al procesar la orden: ' . $e->getMessage())
                ->withInput();
        }
    }
    
    /**
     * Página de éxito
     */
    public function success($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->firstOrFail();
        
        // Solo el dueño de la orden o invitados pueden verla
        if (Auth::check() && $order->user_id && $order->user_id !== Auth::id()) {
            abort(403);
        }
        
        return view('checkout.success', compact('order'));
    }
}
