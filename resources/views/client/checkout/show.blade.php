@extends('client.layout.master')
@section('title', 'Chi tiết đơn ' . $order->order_code)

@section('content')
    <div class="container py-4">
        <h3 style="margin:10px 0">Chi tiết đơn hàng</h3>
        <div class="row">
            <div class="col-md-8">
                <div class="card mb-3">
                    <div class="card-body">
                        <h5>Đơn hàng <strong>{{ $order->order_code }}</strong></h5>
                        <p class="mb-2"><strong>Ngày đặt:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                        <p class="mb-2"><strong>Người nhận:</strong> {{ $order->receiver_name }}</p>
                        <p class="mb-2"><strong>Địa chỉ:</strong> {{ $order->shipping_address }}</p>
                        <p class="mb-2"><strong>Điện thoại:</strong> {{ $order->phone }}</p>
                        <p class="mb-2"><strong>Phương thức thanh toán:</strong>
                            @if ($order->payment_method == 'cod')
                                <span class="badge badge-primary">{{ ucfirst('Thanh toán khi nhận hàng') }}</span>
                            @elseif ($order->payment_method == 'vnpay')
                                <span class="badge badge-primary">{{ ucfirst('Thanh toán Vnpay') }}</span>
                            @else
                                <span class="badge badge-primary">{{ ucfirst('Thanh toán chuyển khoản vietQr') }}</span>
                            @endif
                        </p>
                        <p class="mb-2"><strong>Trạng thái thanh toán:</strong>
                            @if ($order->payment_status === 'paid')
                                <span class="badge badge-success">Đã thanh toán</span>
                            @else
                                <span class="badge badge-warning">Chưa thanh toán</span>
                            @endif
                        </p>
                        <p class="mb-2"><strong>Trạng thái đơn:</strong>
                            @switch($order->status)
                                @case('pending')
                                    <span class="badge badge-warning">Đang chờ xử lý</span>
                                @break

                                @case('processing')
                                    <span class="badge badge-info">Đang xử lý</span>
                                @break

                                @case('shipped')
                                    <span class="badge badge-primary">Đã gửi hàng</span>
                                @break

                                @case('delivered')
                                    <span class="badge badge-success">Đã giao hàng</span>
                                @break

                                @case('cancelled')
                                    <span class="badge badge-danger">Đã hủy</span>
                                @break

                                @case('returned')
                                    <span class="badge badge-secondary">Đã trả hàng</span>
                                @break
                            @endswitch

                        </p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h5>Sản phẩm</h5>
                        @include('client.checkout.order_items', ['items' => $order->items])
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5>Tóm tắt thanh toán</h5>
                        <p class="mb-1"><strong>Tổng tiền hàng:</strong>
                            {{ number_format($order->total_price, 0, ',', '.') }} ₫</p>
                        {{-- Nếu có phí ship --}}
                        @if (isset($order->shipping_fee) && $order->shipping_fee > 0)
                            <p class="mb-1"><strong>Phí vận chuyển:</strong>
                                {{ number_format($order->shipping_fee, 0, ',', '.') }} ₫</p>
                        @endif
                        <hr>
                        <h4 class="text-right">{{ number_format($order->total_price, 0, ',', '.') }} ₫</h4>
                        <div class="mt-3">
                            @if ($order->payment_status !== 'paid')
                                <a href="#" class="btn btn-success btn-block">Thanh toán</a>
                            @else
                                <div class="alert alert-success text-center">Đã thanh toán
                                    {{ $order->paid_at ? \Carbon\Carbon::parse($order->paid_at)->format('d/m/Y H:i') : '' }}
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Thông tin người bán / liên hệ --}}
                <div class="card mt-3">
                    <div class="card-body">
                        <h6>Liên hệ xưởng</h6>
                        <p class="mb-0">Xưởng: <strong>{{ config('app.name') }}</strong></p>
                        <p class="mb-0">Hotline: <a href="tel:0123456789">0123 456 789</a></p>
                        <p class="mb-0">Zalo: <a href="#">Zalo OA</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
