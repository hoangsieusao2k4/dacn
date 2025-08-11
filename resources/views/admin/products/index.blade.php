@extends('admin.layout.master')
@section('content')
    <div class="container-fluid">

        <!-- Page Heading -->
        <h1 class="h3 mb-2 text-gray-800">Danh mục</h1>


        <!-- DataTales Example -->
        <div class="card shadow mb-4">

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <a href="{{ route('admin.products.create') }}" class="btn btn-primary mb-3">Thêm mới</a>
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Tên sản phẩm</th>
                                <th>Danh mục</th>
                                <th>Giá</th>
                                <th>Gía đã giảm</th>
                                <th>Tồn kho</th>
                                <th>Trang thái</th>
                                <th>Hành động</th>

                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($products as $item)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>
                                        @foreach ($item->categories as $category)
                                            {{ $category->name }}@if (!$loop->last)
                                                ,
                                            @endif
                                        @endforeach
                                    </td>
                                    <td>{{ $item->price }}</td>
                                    <td>
                                        @if ($item->discount_price)
                                            {{ number_format($item->discount_price) }}đ
                                        @else
                                            -
                                        @endif
                                    </td>
                                    </td>
                                    <td>
                                        @if ($item->variants->count() > 0)
                                            {{ $item->variants->sum('stock') }}
                                        @else
                                            {{ $item->stock }}
                                        @endif
                                    </td>

                                    <td>
                                        @if ($item->is_active)
                                            <span class="badge" style="background-color: #28a745; color: white;">Đang
                                                bán</span> {{-- Xanh lá --}}
                                        @else
                                            <span class="badge" style="background-color: #dc3545; color: white;">Ngừng
                                                bán</span> {{-- Đỏ --}}
                                        @endif
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center" style="gap: 5px;">
                                            <a href="{{ route('admin.products.edit', $item->slug) }}"
                                                class="btn btn-warning btn-circle">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <form action="{{ route('admin.products.destroy', $item->slug) }}"
                                                method="POST" onsubmit="return confirm('Bạn có chắc muốn xoá?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-circle">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>

                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                    {{ $products->links() }}
                </div>
            </div>
        </div>

    </div>

@endsection
