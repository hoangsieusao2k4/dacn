@extends('admin.layout.master')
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
        <h1 class="h3 mb-2 text-gray-800">Tạo danh mục</h1>

        <div class="card shadow mb-4">
            <div class="card-body">
                <form action="{{ route('admin.categories.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="name">Tên danh mục</label>
                        <input type="text" class="form-control" id="name" name="name"
                            value="{{ old('name') }}">
                    </div>

                    <div class="form-group">
                        <label for="parent_id">Danh mục cha</label>
                        <select class="form-control" id="parent_id" name="parent_id">
                            <option value="">-- Không có danh mục cha --</option>
                            @php
                                category_recursive_options($categories, null, '', old('parent_id'));
                            @endphp
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Tạo danh mục</button>
                </form>
            </div>
        </div>

    </div>
@endsection
