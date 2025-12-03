<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        $items = [];
        $total = 0;
        
        foreach($cart as $id => $qty){
            $product = Product::find($id);
            if($product){
                $items[] = [
                    'product' => $product,
                    'qty' => $qty,
                    'subtotal' => $product->price * $qty
                ];
                $total += $product->price * $qty;
            }
        }
        
        return view('cart.index', compact('items', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'integer|min:1|max:10'
        ]);
        
        $quantity = $request->input('quantity', 1);
        $cart = $request->session()->get('cart', []);
        
        // Verificar si ya existe en el carrito
        if(isset($cart[$product->id])) {
            $cart[$product->id] += $quantity;
            // Limitar cantidad máxima
            if($cart[$product->id] > 10) {
                $cart[$product->id] = 10;
                return redirect()->back()
                    ->with('warning', 'Cantidad máxima permitida: 10 unidades.');
            }
        } else {
            $cart[$product->id] = $quantity;
        }
        
        $request->session()->put('cart', $cart);
        
        return redirect()->back()
            ->with('success', "'{$product->name}' agregado al carrito.");
    }
    
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:10'
        ]);
        
        $cart = $request->session()->get('cart', []);
        
        if(isset($cart[$product->id])) {
            $cart[$product->id] = $request->quantity;
            $request->session()->put('cart', $cart);
            
            return redirect()->route('cart.index')
                ->with('success', 'Cantidad actualizada.');
        }
        
        return redirect()->route('cart.index')
            ->with('error', 'Producto no encontrado en el carrito.');
    }

    public function remove(Request $request, Product $product)
    {
        $cart = $request->session()->get('cart', []);
        
        if(isset($cart[$product->id])){
            unset($cart[$product->id]);
            $request->session()->put('cart', $cart);
            
            return redirect()->route('cart.index')
                ->with('success', "'{$product->name}' eliminado del carrito.");
        }
        
        return redirect()->route('cart.index')
            ->with('error', 'Producto no encontrado en el carrito.');
    }
    
    public function clear(Request $request)
    {
        $request->session()->forget('cart');
        
        return redirect()->route('cart.index')
            ->with('success', 'Carrito vaciado.');
    }
}
