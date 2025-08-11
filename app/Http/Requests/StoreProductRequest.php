<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Cho phép tất cả (hoặc bạn có thể kiểm tra quyền ở đây)
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'category_ids' => 'array|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'discount_price' => 'nullable|numeric',

            'is_active' => 'boolean',
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'stock' => 'nullable|integer|min:0',
            'variants' => 'nullable|array',
            'variants.*.size' => 'nullable|string|max:10',
            'variants.*.color' => 'nullable|string|max:20',
            'variants.*.price' => 'nullable|numeric',
            'variants.*.stock' => 'nullable|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Tên sản phẩm không được để trống.',
            'price.required' => 'Giá sản phẩm là bắt buộc.',
            'category_ids.array' => 'Danh mục là 1 mảng',
            'category_ids.exists' => 'Danh mục không hợp lệ.',
            'images.required' => 'Bạn phải tải lên ít nhất một ảnh.',
            'images.array' => 'Ảnh phải là một mảng.',
            'images.*.image' => 'Tệp tải lên phải là ảnh.',
            'images.*.mimes' => 'Ảnh phải có định dạng jpg, jpeg hoặc png.',
            'images.*.max' => 'Ảnh không được vượt quá 2MB.',
        ];
    }
}
