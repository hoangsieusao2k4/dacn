@extends('admin.layout.master')

@section('content')
<div class="container-fluid">

    <!-- Tiêu đề -->
    <h1 class="h3 mb-2 text-gray-800">Chỉnh sửa người dùng</h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="POST" action="{{ route('admin.users.update', $user->id) }}">
                @csrf
                @method('PUT')

                {{-- Họ và tên --}}
                <div class="form-group">
                    <label>Họ và tên</label>
                    <input type="text" name="name" class="form-control"
                        value="{{ old('name', $user->name) }}">
                    @error('name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control"
                        value="{{ old('email', $user->email) }}">
                    @error('email')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Mật khẩu (nếu muốn đổi) --}}
                <div class="form-group">
                    <label>Mật khẩu mới (nếu muốn đổi)</label>
                    <input type="password" name="password" class="form-control">
                    <small class="text-muted">Để trống nếu không muốn thay đổi mật khẩu</small>
                    @error('password')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Số điện thoại --}}
                <div class="form-group">
                    <label>Số điện thoại</label>
                    <input type="text" name="phone" class="form-control"
                        value="{{ old('phone', $user->phone) }}">
                    @error('phone')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Địa chỉ --}}
                <div class="form-group">
                    <label>Địa chỉ</label>
                    <textarea name="address" class="form-control" rows="2">{{ old('address', $user->address) }}</textarea>
                    @error('address')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Vai trò --}}
                <div class="form-group">
                    <label>Vai trò</label>
                    <select name="role" class="form-control">
                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Quản trị viên</option>
                        <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>Người dùng</option>
                    </select>
                    @error('role')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                {{-- Google ID (nếu có) --}}
                @if ($user->google_id)
                    <div class="form-group">
                        <label>Google ID</label>
                        <input type="text" class="form-control" value="{{ $user->google_id }}" disabled>
                        <small class="text-muted">Người dùng này đăng nhập bằng Google</small>
                    </div>
                @endif

                <hr>
                <button type="submit" class="btn btn-primary">Cập nhật người dùng</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Quay lại</a>
            </form>
        </div>
    </div>

</div>
@endsection
