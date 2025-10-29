@extends('client.layout.master')

@section('content')
    <style>
        .qr-wrapper {
            max-width: 650px;
            margin: 60px auto;
            font-family: 'Segoe UI', sans-serif;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .qr-header {
            background: linear-gradient(135deg, #0d6efd, #6610f2);
            color: white;
            text-align: center;
            padding: 30px 20px;
        }

        .qr-header h2 {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .qr-header p {
            font-size: 15px;
            opacity: 0.9;
        }

        .qr-content {
            padding: 30px 40px;
            text-align: center;
        }

        .qr-info {
            text-align: left;
            margin: 25px 0;
        }

        .qr-info p {
            margin: 6px 0;
            font-size: 16px;
            display: flex;
            justify-content: space-between;
            border-bottom: 1px dashed #eee;
            padding-bottom: 6px;
        }

        .qr-info span:first-child {
            color: #555;
        }

        .qr-info span:last-child {
            font-weight: 600;
            color: #222;
        }

        .qr-image {
            margin: 30px auto;
            background: #f9fafc;
            border-radius: 12px;
            padding: 20px;
            width: fit-content;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .qr-image img {
            width: 230px;
            height: 230px;
        }

        .note {
            font-size: 14px;
            color: #777;
            margin-top: 15px;
        }

        .btn-back {
            display: inline-block;
            margin-top: 30px;
            padding: 12px 25px;
            background: #0d6efd;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.3s;
            font-weight: 500;
        }

        .btn-back:hover {
            background: #0849c6;
        }

        /* ✅ Responsive */
        @media (max-width: 600px) {
            .qr-wrapper {
                margin: 20px;
            }

            .qr-content {
                padding: 20px;
            }

            .qr-info p {
                flex-direction: column;
                align-items: flex-start;
            }

            .qr-info span:last-child {
                margin-top: 3px;
            }
        }
    </style>

    <div class="qr-wrapper">
        <div class="qr-header">
            <h2>Thanh toán qua VietQR</h2>
            <p>Quét mã để hoàn tất thanh toán đơn hàng của bạn</p>
        </div>

        <div class="qr-content">
            <div class="qr-info">
                <p><span>🏦 Ngân hàng:</span> <span>MB Bank</span></p>
                <p><span>💳 Số tài khoản:</span> <span>0865312858</span></p>
                <p><span>👤 Chủ tài khoản:</span> <span>Công ty ABC</span></p>
                <p><span>💰 Số tiền:</span> <span>{{ number_format($order->total_price, 0, ',', '.') }}đ</span></p>
                <p><span>🧾 Nội dung:</span> <span>{{ $order->order_code }}</span></p>
            </div>

            <div class="qr-image">
                <img src="{{ $vietQrImg }}" alt="VietQR">
            </div>

            <p class="note">
                ⚠️ Vui lòng chuyển khoản <b>đúng số tiền</b> và <b>đúng nội dung</b> để hệ thống tự động xác nhận đơn hàng.
            </p>

            <a href="" class="btn-back">← Quay về trang chủ</a>
        </div>
    </div>
    <script>
        setInterval(async () => {
            const res = await fetch(`/api/check-payment-status/{{ $order->id }}`);
            const data = await res.json();
            if (data.paid) {
                window.location.href = "{{ $returnUrl }}";
            }
        }, 3000); // check mỗi 5 giây
    </script>
@endsection
