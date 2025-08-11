<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class DetailController extends Controller
{
    //
    public function detail($slug)
    {
        // Tìm sản phẩm theo slug
        $product = Product::where('slug', $slug)->with(['images', 'variants'])->firstOrFail();
        return view('client.details', compact('product'));

        // Trả về view chi tiết sản phẩm
        // Truyền dữ liệu sản phẩm sang view
    }



}
