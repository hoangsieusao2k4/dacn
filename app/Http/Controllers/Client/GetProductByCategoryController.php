<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class GetProductByCategoryController extends Controller
{
    //
    public function show($slug)
    {
        // Tìm danh mục theo slug
        $category = Category::where('slug', $slug)->firstOrFail();

        // Lấy ID của danh mục + các con cháu (nếu có)
        $categoryIds = $this->getAllCategoryIds($category);

        // Lấy sản phẩm thuộc tất cả các danh mục đó
        $products = Product::with('mainImage')->whereHas('categories', function($query) use ($categoryIds) {
            $query->whereIn('categories.id', $categoryIds);
        })->paginate(12);

        return view('client.category.show', compact('category', 'products'));
    }

    private function getAllCategoryIds($category)
    {
        $ids = [$category->id];

        foreach ($category->children as $child) {
            $ids[] = $child->id;

            foreach ($child->children as $grandchild) {
                $ids[] = $grandchild->id;
            }
        }

        return $ids;
    }
}
