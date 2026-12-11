<?php

namespace App\Http\Controllers;
use App\Models\Category;
use App\Models\Product;
use App\Models\CafeHighlight;

use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index() {
    $categories = Category::orderBy('sort_order')->get();
    $products = Product::with('category')->get();
    $highlights = CafeHighlight::orderBy('order', 'asc')->get();
    return view('frontend.home', compact('categories', 'products', 'highlights'));
    }
}
