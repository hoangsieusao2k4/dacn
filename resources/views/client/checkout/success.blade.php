@extends('client.layout.master')

@section('content')
    <style>
        .order-success-container {
            max-width: 650px;
            margin: 80px auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            padding: 40px 30px;
            text-align: center;
            font-family: 'Segoe UI', sans-serif;
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(15px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .order-success-icon {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            background: #28a745;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            box-shadow: 0 4px 10px rgba(40, 167, 69, 0.3);
        }

        .order-success-icon svg {
            font-size: 48px;
            color: white;
        }

        .order-success-title {
            font-size: 26px;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }

        .order-success-text {
            color: #555;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .order-info {
            background: #f8f9fa;
            padding: 15px 20px;
            border-radius: 12px;
            text-align: left;
            margin-bottom: 30px;
            font-size: 15px;
        }

        .order-info p {
            margin: 8px 0;
        }

        .btn-action {
            display: inline-block;
            background: #28a745;
            color: #fff;
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            margin: 5px;
            transition: 0.3s;
        }

        .btn-action:hover {
            background: #218838;
        }

        .btn-outline {
            background: transparent;
            border: 2px solid #28a745;
            color: #28a745;
        }

        .btn-outline:hover {
            background: #28a745;
            color: #fff;
        }
    </style>

    <div class="order-success-container">
        <div class="order-success-icon">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <h2 class="order-success-title">Đặt hàng thành công!</h2>
        <p class="order-success-text">
            Cảm ơn bạn đã mua hàng. Chúng tôi đã nhận được đơn hàng của bạn và sẽ xử lý trong thời gian sớm nhất.
        </p>

        <div class="order-info">
            <p><strong>Mã đơn hàng:</strong> {{ $order->order_code }}</p>
            <p><strong>Tổng tiền:</strong> {{ number_format($order->total_price, 0, ',', '.') }}đ</p>
            <p><strong>Phương thức thanh toán:</strong>
                @if ($order->payment_method === 'cod')
                    Thanh toán khi nhận hàng
                @elseif($order->payment_method === 'vnpay')
                    VNPay
                @elseif($order->payment_method === 'casso')
                    Chuyển khoản VietQR
                @endif
            </p>
            <p><strong>Người nhận:</strong> {{ $order->receiver_name ?? auth()->user()->name }}</p>
            <p><strong>Địa chỉ:</strong> {{ $order->shipping_address }}</p>
            <p><strong>SĐT:</strong> {{ $order->phone }}</p>
        </div>

        <a href="" class="btn-action">Về trang chủ</a>
        <a href="" class="btn-action btn-outline">Xem đơn hàng</a>
    </div>

    <!-- FontAwesome -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
@endsection
