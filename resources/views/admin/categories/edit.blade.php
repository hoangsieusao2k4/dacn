@extends('admin.layout.master');
@section('content')
    <div class="container-fluid">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Page Heading -->
        <h1 class="h3 mb-2 text-gray-800">Chỉnh sửa danh mục</h1>

        <div class="card shadow mb-4">
            <div class="card-body">
                <form action="{{ route('admin.categories.update', $category->slug) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="name">Tên danh mục</label>
                        <input type="text" class="form-control" id="name" name="name"
                            value="{{ $category->name }}" >
                    </div>

                    <div class="form-group">
                        <label for="parent_id">Danh mục cha</label>
                        <select class="form-control" id="parent_id" name="parent_id">
                            @php
                                renderCategoryOptions($categories, $category->parent_id ?? null);
                            @endphp
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Cập nhật danh mục</button>
                </form>
            </div>
        </div>

    </div>
@endsection
