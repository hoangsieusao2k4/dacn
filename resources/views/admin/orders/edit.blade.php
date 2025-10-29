@extends('admin.layout.master')
@section('content')
    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Chỉnh sửa đơn hàng</h1>

        <div class="card shadow mb-4">
            <div class="card-body">
                <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- THÔNG TIN ĐƠN HÀNG --}}
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Mã đơn hàng</label>
                            <input type="text" class="form-control" value="{{ $order->order_code }}" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Người đặt</label>
                            <input type="text" class="form-control" value="{{ $order->user->name }}" disabled>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tổng tiền</label>
                            <input type="text" class="form-control"
                                value="{{ number_format($order->total_price, 0, ',', '.') }}đ" disabled>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Ngày tạo</label>
                            <input type="text" class="form-control" value="{{ $order->created_at->format('d/m/Y H:i') }}"
                                disabled>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Địa chỉ giao hàng</label>
                            <input type="text" class="form-control" value="{{ $order->shipping_address }}" disabled>
                        </div>

                        @php
                            $paymentLabels = [
                                'cod' => 'Thanh toán khi nhận hàng (COD)',
                                'vnpay' => 'Thanh toán qua VNPay',
                                'casso' => 'Chuyển khoản tự động (Casso)',
                            ];
                        @endphp
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Phương thức thanh toán</label>
                            <input type="text" class="form-control"
                                value="{{ $paymentLabels[$order->payment_method] ?? 'Không xác định' }}" disabled>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Số điện thoại</label>
                            <input type="text" class="form-control" value="{{ $order->phone }}" disabled>
                        </div>
                    </div>

                    {{-- TRẠNG THÁI ĐƠN HÀNG --}}
                    @php
                        $isEditable = !in_array($order->status, ['delivered', 'cancelled']); // chỉ được sửa khi chưa giao hoặc chưa hủy
                    @endphp

                    <div class="row mb-4">
                        {{-- Trạng thái đơn hàng --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Trạng thái đơn hàng</label>
                            <select name="status" class="form-select" {{ $isEditable ? '' : 'disabled' }}>
                                @php
                                    $statusLabels = [
                                        'pending' => 'Chờ xử lý',
                                        'processing' => 'Đang xử lý',
                                        'shipped' => 'Đang giao hàng',
                                        'delivered' => 'Đã giao',
                                        'cancelled' => 'Đã hủy',
                                    ];
                                @endphp
                                @foreach ($statusLabels as $key => $label)
                                    <option value="{{ $key }}" @selected($order->status == $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Trạng thái thanh toán --}}
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Trạng thái thanh toán</label>
                            <select name="payment_status" class="form-select" {{ $isEditable ? '' : 'disabled' }}>
                                @php
                                    $paymentStatusLabels = [
                                        'unpaid' => 'Chưa thanh toán',
                                        'pending' => 'Đang xử lý',
                                        'paid' => 'Đã thanh toán',
                                    ];
                                @endphp
                                @foreach ($paymentStatusLabels as $key => $label)
                                    <option value="{{ $key }}" @selected($order->payment_status == $key)>{{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- DANH SÁCH SẢN PHẨM --}}
                    <h5 class="fw-bold mt-4 mb-3">Danh sách sản phẩm</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle text-center">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Sản phẩm</th>
                                    <th>Hình ảnh</th>
                                    <th>Biến thể</th>
                                    <th>Số lượng</th>
                                    <th>Giá</th>
                                    <th>Tổng</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($order->items as $idx => $item)
                                    <tr>
                                        <td>{{ $idx + 1 }}</td>
                                        <td>{{ optional($item->product)->name }}</td>
                                        <td>
                                            @if ($item->product->mainImage)
                                                <img src="{{ Storage::url($item->product->mainImage->image_path) }}"
                                                    alt="{{ $item->product->name }}" width="60">
                                            @else
                                                <img src="{{ asset('images/no-image.png') }}" alt="Không có ảnh" width="60">
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->product_variant)
                                                {{ $item->product_variant->size ?? '-' }} /
                                                {{ $item->product_variant->color ?? '-' }}
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>{{ number_format($item->price, 0, ',', '.') }}đ</td>
                                        <td>{{ number_format($item->price * $item->quantity, 0, ',', '.') }}đ</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- NÚT CẬP NHẬT --}}
                    <div class="mt-4 text-end">
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Quay lại</a>
                        @if ($isEditable)
                            <button type="submit" class="btn btn-primary">Cập nhật đơn hàng</button>
                        @else
                            <button type="button" class="btn btn-secondary" disabled>Không thể chỉnh sửa</button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
