<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Spatie\LaravelIgnition\Http\Requests\UpdateConfigRequest;

class CategoryController extends Controller
{
    //
    public function index()
    {
        // Logic to display the list of categories
        $categories = Category::query()->paginate(5);
        return view('admin.categories.index', compact('categories'));
    }
    public function create()
    {
        $categories = Category::with('parent')->orderBy('name')->get();
        return view('admin.categories.create', compact('categories'));
    }

    public function store(StoreCategoryRequest $request)
    {
        $parent = Category::find($request->parent_id);

        if ($parent && getCategoryDepth($parent) >= 2) {
            return redirect()->back()->withErrors(['parent_id' => 'Không thể tạo danh mục con vượt quá 3 cấp.']);
        }


        Category::create($request->validated());

        return redirect()->route('admin.categories.index')->with('success', 'Tạo danh mục thành công.');
    }

    public function edit(Category $category)
    {
        // Lấy tất cả category khác chính nó (tránh cho nó làm cha của chính nó)
        $categories = Category::where('slug', '!=', $category->slug)->with('parent')->orderBy('name')->get();

        return view('admin.categories.edit', compact('category', 'categories'));
    }



    public function update(UpdateCategoryRequest $request,  Category $category)
    {



        if ($request->parent_id == $category->id) {
            return back()->withErrors(['parent_id' => 'Danh mục cha không được là chính nó.']);
        }

        if ($request->parent_id) {
            $newParent = Category::find($request->parent_id);
            if (isChildOf($category, $newParent)) {
                return back()->withErrors(['parent_id' => 'Không thể chọn danh mục con làm cha.']);
            }
        }
        $category->update($request->validated());

        return redirect()->route('admin.categories.index')->with('success', 'Cập nhật danh mục thành công');
    }


    public function destroy(Category $category)
    {
        // Kiểm tra xem danh mục có con không
        if ($category->children()->count() > 0) {
            return redirect()->route('admin.categories.index')->withErrors(['parent_id' => 'Không thể xóa danh mục có danh mục con.']);
        }

        // Xóa danh mục
        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Xóa danh mục thành công.');
    }
}
