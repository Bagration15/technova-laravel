<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::active();
        
        // Búsqueda por texto
        if ($search = $request->input('search')) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%")
                  ->orWhere('sku', 'LIKE', "%{$search}%");
            });
        }
        
        // Filtro por categoría
        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }
        
        // Filtro por rango de precio
        if ($minPrice = $request->input('min_price')) {
            $query->where('price', '>=', $minPrice);
        }
        
        if ($maxPrice = $request->input('max_price')) {
            $query->where('price', '<=', $maxPrice);
        }
        
        // Filtro por disponibilidad
        if ($request->input('in_stock')) {
            $query->inStock();
        }
        
        // Filtro por productos en oferta
        if ($request->input('on_sale')) {
            $query->whereNotNull('discount_price')
                  ->whereColumn('discount_price', '<', 'price');
        }
        
        // Ordenamiento
        $sortBy = $request->input('sort_by', 'created_at');
        $sortOrder = $request->input('sort_order', 'desc');
        
        switch($sortBy) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }
        
        // Obtener categorías únicas para el filtro
        $categories = Product::active()
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category')
            ->sort();
        
        // Estadísticas para los filtros
        $priceRange = Product::active()->selectRaw('MIN(price) as min, MAX(price) as max')->first();
        
        $products = $query->paginate(12)->withQueryString();
        
        return view('products.index', compact('products', 'categories', 'priceRange'));
    }

    public function show(Product $product)
    {
        // Productos relacionados (misma categoría)
        $relatedProducts = Product::active()
            ->where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->inRandomOrder()
            ->limit(4)
            ->get();
            
        return view('products.show', compact('product', 'relatedProducts'));
    }
    
    public function search(Request $request)
    {
        $request->validate([
            'q' => 'required|string|min:2'
        ]);
        
        $query = $request->input('q');
        
        $products = Product::active()
            ->where('name', 'LIKE', "%{$query}%")
            ->orWhere('description', 'LIKE', "%{$query}%")
            ->paginate(12);
            
        return view('products.search', compact('products', 'query'));
    }
}
