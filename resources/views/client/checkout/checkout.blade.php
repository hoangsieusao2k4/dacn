@extends('client.layout.master')

@section('content')
    <style>
        /* --- Giữ nguyên toàn bộ CSS cũ --- */
        .checkout-container {
            max-width: 1100px;
            margin: 50px auto;
            display: grid;
            grid-template-columns: 65% 35%;
            gap: 30px;
            font-family: "Segoe UI", sans-serif;
        }

        .checkout-box {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
            padding: 25px 30px;
        }

        .checkout-box h2 {
            font-size: 22px;
            font-weight: 600;
            margin-bottom: 20px;
            border-bottom: 2px solid #f3f3f3;
            padding-bottom: 10px;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }

        .cart-item img {
            width: 80px;
            height: auto;
            object-fit: cover;
            border-radius: 8px;
        }

        .cart-item-info {
            flex: 1;
            margin-left: 15px;
        }

        .cart-item-info .name {
            font-weight: 500;
            font-size: 15px;
        }

        .cart-item-info .variant {
            color: #777;
            font-size: 13px;
        }

        .cart-item-price {
            text-align: right;
            font-weight: 600;
            font-size: 15px;
        }

        .summary-box {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
            padding: 25px 30px;
            height: fit-content;
        }

        .summary-box h3 {
            font-size: 20px;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            color: #555;
        }

        .summary-row.total {
            font-weight: 700;
            font-size: 18px;
            border-top: 1px solid #ddd;
            padding-top: 15px;
            margin-top: 15px;
        }

        .summary-row.discount {
            color: #0b9d3d;
        }

        .checkout-form input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 15px;
        }

        .checkout-form button {
            width: 100%;
            background: #000;
            color: white;
            border: none;
            padding: 14px;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }

        .checkout-form button:hover {
            background: #333;
        }

        /* --- Thêm CSS cho chọn phương thức thanh toán --- */
        .payment-methods {
            margin-top: 20px;
        }

        .payment-option {
            display: flex;
            align-items: center;
            gap: 10px;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .payment-option:hover {
            border-color: #000;
            background: #fafafa;
        }

        .payment-option {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 15px;
        }

        .payment-option .payment-input {
            accent-color: #000;
            width: auto;
            padding: 0px;
            margin: 0px;
        }

        .payment-option img {
            width: 32px;
            height: 32px;
            object-fit: contain;
        }

        .payment-option label {
            flex: 1;
            cursor: pointer;
            margin: 0 !important;
        }

        @media (max-width: 900px) {
            .checkout-container {
                grid-template-columns: 1fr;
                padding: 0 15px;
            }
        }
    </style>

    <div class="checkout-container">
        {{-- Cột trái - sản phẩm --}}
        <div class="checkout-box">
            <h2>Đơn hàng của bạn</h2>
            @foreach ($cart->items as $item)
                <div class="cart-item">
                    <img src="{{ Storage::url($item->image) }}" alt="{{ $item->name }}">
                    <div class="cart-item-info">
                        <p class="name">{{ $item->name }}</p>
                        <p class="variant">{{ $item->color ?? '' }} {{ $item->size ?? '' }}</p>
                    </div>
                    <div class="cart-item-price">
                        {{ number_format($item->price * $item->quantity, 0, ',', '.') }}đ<br>
                        <small class="text-gray">x{{ $item->quantity }}</small>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Cột phải - tóm tắt & thông tin giao hàng --}}
        <div class="summary-box">
            <h3>Tóm tắt đơn hàng</h3>
            <div class="summary-row">
                <span>Tạm tính</span>
                <span>{{ number_format($subtotal, 0, ',', '.') }}đ</span>
            </div>

            @if ($couponCode)
                <div class="summary-row discount">
                    <span>Mã giảm: <b>{{ $couponCode }}</b></span>
                    <span>-{{ number_format($discount, 0, ',', '.') }}đ</span>
                </div>
            @endif

            <div class="summary-row total">
                <span>Tổng cộng</span>
                <span>{{ number_format($total, 0, ',', '.') }}đ</span>
            </div>

            <form action="{{route('checkout.store')}}" method="POST" class="checkout-form">
                @csrf
                <h3 style="margin-bottom: 15px; margin-top: 30px;">Thông tin giao hàng</h3>
                <input type="text" name="name" placeholder="Họ tên người nhận" required>
                <input type="text" name="phone" placeholder="Số điện thoại" required>
                <input type="text" name="address" placeholder="Địa chỉ giao hàng" required>

                <h3 style="margin-top: 25px;">Phương thức thanh toán</h3>
                <div class="payment-methods">
                    <label class="payment-option">
                        <input type="radio" class="payment-input" name="payment_method" value="cod" checked>
                        <label>Thanh toán khi nhận hàng (COD)</label>
                    </label>

                    <label class="payment-option">
                        <input type="radio" class="payment-input" name="payment_method" value="vnpay">
                        <label>Thanh toán qua VNPay</label>
                    </label>

                    <label class="payment-option">
                        <input type="radio" class="payment-input" name="payment_method" value="casso">
                        <label>Chuyển khoản qua mã QR VietQR (Casso)</label>
                    </label>
                </div>

                <button type="submit">Xác nhận thanh toán</button>
            </form>
        </div>
    </div>
@endsection
