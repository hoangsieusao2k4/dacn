<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'category_ids' => 'array|exists:categories,id',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',

            'is_active' => 'boolean',
            'stock' => 'nullable|integer|min:0',
            // Ảnh mới (nếu có)
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',

            // Variant (nếu có)
            'variants' => 'nullable|array',
            'variants.*.size' => 'nullable|string|max:10',
            'variants.*.color' => 'nullable|string|max:20',
            'variants.*.price' => 'nullable|numeric|min:0',
            'variants.*.stock' => 'nullable|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Tên sản phẩm không được để trống.',
            'name.string' => 'Tên sản phẩm phải là chuỗi.',
            'name.max' => 'Tên sản phẩm không được vượt quá 255 ký tự.',

            'category_ids.array' => 'Danh mục phải là một mảng.',
            'category_id.exists' => 'Danh mục không hợp lệ.',
            'description.string' => 'Mô tả sản phẩm phải là chuỗi.',

            'price.required' => 'Giá sản phẩm là bắt buộc.',
            'price.numeric' => 'Giá sản phẩm phải là số.',
            'price.min' => 'Giá sản phẩm phải lớn hơn hoặc bằng 0.',

            'discount_price.numeric' => 'Giá giảm phải là số.',
            'discount_price.min' => 'Giá giảm phải lớn hơn hoặc bằng 0.',
            'discount_price.lt' => 'Giá giảm phải nhỏ hơn giá gốc.',

            'is_active.boolean' => 'Trạng thái phải là kiểu đúng/sai.',

            'images.array' => 'Danh sách ảnh không hợp lệ.',
            'images.*.image' => 'Từng tệp tải lên phải là hình ảnh.',
            'images.*.mimes' => 'Ảnh phải có định dạng jpg, jpeg, png, gif hoặc svg.',
            'images.*.max' => 'Kích thước mỗi ảnh không vượt quá 2MB.',

            'variants.array' => 'Danh sách biến thể không hợp lệ.',
            'variants.*.size.string' => 'Kích thước phải là chuỗi.',
            'variants.*.size.max' => 'Kích thước không được vượt quá 10 ký tự.',

            'variants.*.color.string' => 'Màu sắc phải là chuỗi.',
            'variants.*.color.max' => 'Màu sắc không được vượt quá 20 ký tự.',

            'variants.*.price.numeric' => 'Giá biến thể phải là số.',
            'variants.*.price.min' => 'Giá biến thể phải lớn hơn hoặc bằng 0.',

            'variants.*.stock.integer' => 'Tồn kho phải là số nguyên.',
            'variants.*.stock.min' => 'Tồn kho phải lớn hơn hoặc bằng 0.',
        ];
    }
}
