@extends('admin.layout.master')
@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-2 text-gray-800">Chỉnh sửa mã giảm giá</h1>

        <div class="card shadow mb-4">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.coupons.update', $coupon) }}">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Mã giảm giá</label>
                        <input type="text" name="code" class="form-control" value="{{ old('code', $coupon->code) }}">
                        @error('code')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Loại giảm</label>
                        <select name="type" class="form-control">
                            <option value="fixed" {{ old('type', $coupon->type) === 'fixed' ? 'selected' : '' }}>Giảm theo tiền</option>
                            <option value="percent" {{ old('type', $coupon->type) === 'percent' ? 'selected' : '' }}>Giảm theo phần trăm</option>
                        </select>
                        @error('type')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Giá trị giảm</label>
                        <input type="number" name="value" step="0.01" class="form-control"
                            value="{{ old('value', $coupon->value) }}">
                        @error('value')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label>Giá trị đơn tối thiểu</label>
                        <input type="number" name="min_order_amount" step="0.01" class="form-control"
                            value="{{ old('min_order_amount', $coupon->min_order_amount) }}">
                        @error('min_order_amount')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <label>Ngày bắt đầu</label>
                            <input type="date" name="start_date" class="form-control"
                                value="{{ old('start_date', $coupon->start_date->format('Y-m-d')) }}">
                            @error('start_date')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label>Ngày kết thúc</label>
                            <input type="date" name="end_date" class="form-control"
                                value="{{ old('end_date', $coupon->end_date->format('Y-m-d')) }}">
                            @error('end_date')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group mt-3">
                        <label>Giới hạn số lần sử dụng</label>
                        <input type="number" name="usage_limit" class="form-control"
                            value="{{ old('usage_limit', $coupon->usage_limit) }}">
                        @error('usage_limit')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-check mb-3">
                        <input type="checkbox" name="status" value="1" class="form-check-input" id="statusCheck"
                            {{ old('status', $coupon->status) ? 'checked' : '' }}>
                        <label class="form-check-label" for="statusCheck">Kích hoạt mã</label>
                    </div>

                    <button type="submit" class="btn btn-primary">Cập nhật</button>
                    <a href="{{ route('admin.coupons.index') }}" class="btn btn-secondary">Hủy</a>
                </form>
            </div>
        </div>
    </div>
@endsection
