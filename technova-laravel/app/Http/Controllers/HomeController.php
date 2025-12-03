<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Product::active()->featured()->take(6)->get();
        if ($featured->isEmpty()) {
            $featured = Product::active()->take(6)->get();
        }
        return view('home', compact('featured'));
    }
}
