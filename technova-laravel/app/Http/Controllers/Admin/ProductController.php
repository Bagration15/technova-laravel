<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();
        
        if ($search = $request->input('search')) {
            $query->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('sku', 'LIKE', "%{$search}%");
        }
        
        $products = $query->latest()->paginate(20);
        
        return view('admin.products.index', compact('products'));
    }
    
    public function create()
    {
        $categories = Product::distinct()->pluck('category')->filter()->sort();
        return view('admin.products.create', compact('categories'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'stock' => 'required|integer|min:0',
            'sku' => 'nullable|string|unique:products',
            'category' => 'required|string|max:100',
            'featured' => 'boolean',
            'active' => 'boolean',
            'image' => 'nullable|image|max:2048'
        ]);
        
        // Generar SKU si no se proporciona
        if (empty($validated['sku'])) {
            $validated['sku'] = strtoupper(Str::random(8));
        }
        
        // Manejar imagen si se sube
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $validated['image'] = '/storage/' . $imagePath;
        }
        
        $validated['featured'] = $request->has('featured');
        $validated['active'] = $request->has('active');
        
        Product::create($validated);
        
        return redirect()->route('admin.products.index')
            ->with('success', 'Producto creado exitosamente.');
    }
    
    public function edit(Product $product)
    {
        $categories = Product::distinct()->pluck('category')->filter()->sort();
        return view('admin.products.edit', compact('product', 'categories'));
    }
    
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'stock' => 'required|integer|min:0',
            'sku' => 'nullable|string|unique:products,sku,' . $product->id,
            'category' => 'required|string|max:100',
            'featured' => 'boolean',
            'active' => 'boolean',
            'image' => 'nullable|image|max:2048'
        ]);
        
        // Manejar imagen si se sube
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $validated['image'] = '/storage/' . $imagePath;
        }
        
        $validated['featured'] = $request->has('featured');
        $validated['active'] = $request->has('active');
        
        $product->update($validated);
        
        return redirect()->route('admin.products.index')
            ->with('success', 'Producto actualizado exitosamente.');
    }
    
    public function destroy(Product $product)
    {
        // Verificar si el producto tiene órdenes
        if ($product->orderItems()->exists()) {
            return redirect()->back()
                ->with('error', 'No se puede eliminar un producto que tiene órdenes asociadas.');
        }
        
        $product->delete();
        
        return redirect()->route('admin.products.index')
            ->with('success', 'Producto eliminado exitosamente.');
    }
    
    public function toggleActive(Product $product)
    {
        $product->active = !$product->active;
        $product->save();
        
        $status = $product->active ? 'activado' : 'desactivado';
        
        return redirect()->back()
            ->with('success', "Producto {$status} exitosamente.");
    }
    
    public function updateStock(Request $request, Product $product)
    {
        $request->validate([
            'stock' => 'required|integer|min:0'
        ]);
        
        $product->stock = $request->stock;
        $product->save();
        
        return redirect()->back()
            ->with('success', 'Stock actualizado exitosamente.');
    }
}
