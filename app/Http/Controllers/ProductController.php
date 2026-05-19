<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function home()
    {
        $products = Product::take(4)->get();
        return view('home', compact('products'));
    }

    public function index()
    {
        $products = Product::all();
        return view('products', compact('products'));
    }
}