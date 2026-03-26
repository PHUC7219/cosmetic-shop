<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::where('is_active', true)->get(); // hoặc Product::all();

        return view('home', compact('products')); // ✅ truyền biến $products vào view
    }
}

