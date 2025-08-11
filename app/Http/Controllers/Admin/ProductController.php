<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Contracts\Cache\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    //
    public function index()
    {
        $products = Product::with('categories')->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request)
    {

        $validated = $request->validated();

        $product = Product::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'discount_price' => $validated['discount_price'] ?? null,
            'stock' => isset($validated['variants']) ? null : ($validated['stock'] ?? null),

            'is_active' => $validated['is_active'] ?? true,
        ]);

        $product->categories()->attach($validated['category_ids']   ?? []);

        // Lưu ảnh
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_main' => $index === 0, // ảnh đầu tiên là ảnh chính
                ]);
            }
        }

        // Lưu biến thể
        if (!empty($validated['variants'])) {
            foreach ($validated['variants'] as $variant) {
                $product->variants()->create([
                    'size' => $variant['size'] ?? null,
                    'color' => $variant['color'] ?? null,
                    'price' => $variant['price'] ?? null,
                    'stock' => $variant['stock'] ?? 0,
                ]);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Thêm sản phẩm thành công.');
    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        $selectedCategories = $product->categories->pluck('id')->toArray();

        $product->load('variants', 'images');


        return view('admin.products.edit', compact('product', 'categories', 'selectedCategories',));
    }


    public function update(UpdateProductRequest $request, Product $product)
    {
        $validated = $request->validated();



        // Cập nhật thông tin cơ bản của sản phẩm
        $product->update([
            'name' => $validated['name'],

            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'discount_price' => $validated['discount_price'] ?? null,
            'stock' => isset($validated['variants']) ? null : ($validated['stock'] ?? null),
            // Nếu có biến thể thì không cần cập nhật stock ở đây
            // nếu không có biến thể thì cập nhật stock
            'is_active' => $request->has('is_active'),
        ]);
        $product->categories()->sync($validated['category_ids']   ?? []);
        // =======================
        // Xử lý xóa ảnh được chọn
        // =======================
        if ($request->has('delete_images')) {
            foreach ($request->delete_images as $imageId) {
                $image = ProductImage::where('product_id', $product->id)->find($imageId);
                if ($image) {
                    Storage::disk('public')->delete($image->image_path);
                    $image->delete();
                }
            }
        }

        // ===================
        // Upload ảnh mới (nếu có)
        // ===================
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('products', 'public');
                $product->images()->create([
                    'image_path' => $path,
                    'is_main' => false, // bạn có thể điều chỉnh logic ảnh chính ở đây
                ]);
            }
        }

        // =========================
        // Cập nhật lại biến thể (nếu có)
        // =========================


        // Xoá hết các biến thể cũ để tạo lại (hoặc có thể xử lý cập nhật từng cái)
        $product->variants()->delete();
        if (!empty($validated['variants'])) {
            foreach ($validated['variants'] as $variant) {
                $product->variants()->create([
                    'size' => $variant['size'] ?? null,
                    'color' => $variant['color'] ?? null,
                    'price' => $variant['price'] ?? null,
                    'stock' => $variant['stock'] ?? 0,
                ]);
            }
        }


        // ===================
        // Trả về
        // ===================
        return redirect()->route('admin.products.index')->with('success', 'Cập nhật sản phẩm thành công.');
    }
    public function destroy(Product $product)
    {
        // Xoá tất cả ảnh liên quan
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image_path);
            $image->delete();
        }

        // Xoá tất cả biến thể liên quan
        $product->variants()->delete();

        // Cuối cùng xoá sản phẩm
        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Xoá sản phẩm thành công.');
    }
}
