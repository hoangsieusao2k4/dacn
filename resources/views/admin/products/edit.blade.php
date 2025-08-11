@extends('admin.layout.master')
@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Sửa sản phẩm</h1>

        <div class="card shadow mb-4">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.products.update', $product->slug) }}"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Tên sản phẩm --}}
                    <div class="form-group">
                        <label>Tên sản phẩm</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $product->name) }}">
                        @error('name')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Danh mục --}}
                    <div class="form-group">
                        <label>Danh mục</label>
                        <select name="category_ids[]" id="category-select" class="form-control" multiple>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}"
                                    {{ in_array($cat->id, old('categories', $selectedCategories)) ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Ảnh --}}
                    <div class="form-group">
                        <label>Abum ảnh sản phẩm</label>
                        <input type="file" name="images[]" class="form-control" multiple>
                        @error('images.*')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="form-group">
                        <label>Ảnh hiện tại</label>
                        <div class="row">
                            @foreach ($product->images as $image)
                                <div class="col-md-3 text-center mb-3">
                                    <img src="{{ asset('storage/' . $image->image_path) }}" class="img-thumbnail mb-2"
                                        width="150" height="150">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="delete_images[]"
                                            value="{{ $image->id }}" id="delete_image_{{ $image->id }}">
                                        <label class="form-check-label" for="delete_image_{{ $image->id }}">Xóa
                                            ảnh</label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Giá --}}
                    <div class="form-group">
                        <label>Giá gốc</label>
                        <input type="number" name="price" class="form-control"
                            value="{{ old('price', $product->price) }}">
                        @error('price')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Giảm giá --}}
                    <div class="form-group">
                        <label>Giảm giá (nếu có)</label>
                        <input type="number" name="discount_price" class="form-control"
                            value="{{ old('discount_price', $product->discount_price) }}">
                        @error('discount_price')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Mô tả --}}
                    <div class="form-group">
                        <label>Mô tả</label>
                        <textarea name="description" class="form-control">{{ old('description', $product->description) }}</textarea>
                        @error('description')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Tồn kho tổng --}}
                    <div class="form-group" id="stock-wrapper">
                        <label for="stock">Tồn kho tổng</label>
                        <input type="number" name="stock" id="stock" class="form-control"
                            value="{{ old('stock', $product->stock) }}">
                        @error('stock')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Trạng thái --}}
                    <div class="form-group">
                        <input type="checkbox" name="is_active" value="1"
                            {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                        Kích hoạt
                    </div>

                    <hr>
                    <h4>Biến thể sản phẩm</h4>
                    <table class="table table-bordered" id="variant-table">
                        <thead>
                            <tr>
                                <th>Size</th>
                                <th>Màu</th>
                                <th>Giá riêng</th>
                                <th>Tồn kho</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody id="variant-body">
                            @php $variantIndex = 0; @endphp
                            @foreach (old('variants', $product->variants->toArray()) as $variant)
                                <tr>
                                    <td>
                                        <input name="variants[{{ $variantIndex }}][size]" class="form-control"
                                            value="{{ old("variants.$variantIndex.size", $variant['size']) }}">
                                    </td>
                                    <td>
                                        <input name="variants[{{ $variantIndex }}][color]" class="form-control"
                                            value="{{ old("variants.$variantIndex.color", $variant['color']) }}">
                                    </td>
                                    <td>
                                        <input name="variants[{{ $variantIndex }}][price]" type="number"
                                            class="form-control"
                                            value="{{ old("variants.$variantIndex.price", $variant['price']) }}">
                                    </td>
                                    <td>
                                        <input name="variants[{{ $variantIndex }}][stock]" type="number"
                                            class="form-control"
                                            value="{{ old("variants.$variantIndex.stock", $variant['stock']) }}">
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-danger remove-variant"><i
                                                class="fas fa-trash"></i></button>
                                    </td>
                                </tr>
                                @php $variantIndex++; @endphp
                            @endforeach
                        </tbody>
                    </table>

                    {{-- Hiển thị lỗi --}}
                    @foreach (old('variants', []) as $index => $v)
                        @error("variants.$index.size")
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                        @error("variants.$index.color")
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    @endforeach

                    {{-- Nút thêm biến thể --}}
                    <button type="button" class="btn btn-secondary" id="add-variant">+ Thêm biến thể</button>

                    <hr>
                    <button type="submit" class="btn btn-primary">Lưu sản phẩm</button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>

        $(document).ready(function() {
            $('#category-select').select2({
                placeholder: "Chọn danh mục",
                allowClear: true
            });
        });

        let variantIndex = {{ count(old('variants', $product->variants)) }};

        document.getElementById('add-variant').addEventListener('click', () => {
            const tbody = document.getElementById('variant-body');
            const row = document.createElement('tr');
            row.innerHTML = `
            <td><input name="variants[${variantIndex}][size]" class="form-control" /></td>
            <td><input name="variants[${variantIndex}][color]" class="form-control" /></td>
            <td><input name="variants[${variantIndex}][price]" type="number" class="form-control" /></td>
            <td><input name="variants[${variantIndex}][stock]" type="number" class="form-control" /></td>
            <td><button type="button" class="btn btn-danger remove-variant"><i class="fas fa-trash"></i></button></td>
        `;
            tbody.appendChild(row);
            variantIndex++;
            toggleStockField();
        });

        // Xoá dòng biến thể
        document.addEventListener('click', function(e) {
            const removeBtn = e.target.closest('.remove-variant');
            if (removeBtn) {
                removeBtn.closest('tr').remove();
                toggleStockField();
            }
        });

        function toggleStockField() {
            const hasVariants = document.querySelectorAll('#variant-body tr').length > 0;
            document.getElementById('stock-wrapper').style.display = hasVariants ? 'none' : 'block';
        }

        window.addEventListener('DOMContentLoaded', toggleStockField);
    </script>
@endpush
