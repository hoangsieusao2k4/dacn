<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    //

    public function index()
    {

        $products = Product::with('mainImage')->where('is_active', true)
            ->latest()
            ->take(12)
            ->get();


        // Truyền dữ liệu sang view

        return view('client.index', compact('products',));
    }
}
