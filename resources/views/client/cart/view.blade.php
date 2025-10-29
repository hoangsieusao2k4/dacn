@extends('client.layout.master')
@section('content')
    <style>
        /* Overlay tối nền */
        .voucher-popup-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 999;
            animation: fadeIn 0.2s ease;
        }

        /* Khung popup */
        .voucher-popup-content {
            background: #fff;
            border-radius: 12px;
            width: 90%;
            max-width: 500px;
            padding: 20px 25px;
            position: relative;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.2);
            animation: slideUp 0.3s ease;
        }

        .voucher-popup-title {
            text-align: center;
            margin-bottom: 15px;
            font-size: 18px;
            color: #333;
            font-weight: 600;
        }

        /* Nút đóng */
        .voucher-popup-close {
            position: absolute;
            top: 12px;
            right: 18px;
            font-size: 22px;
            color: #888;
            cursor: pointer;
            transition: 0.2s;
        }

        .voucher-popup-close:hover {
            color: #000;
        }

        .voucher-item {
            display: flex;
            align-items: stretch;
            background: #fff;
            border: 1px dashed #ccc;
            border-radius: 10px;
            margin-bottom: 12px;
            overflow: hidden;
            transition: 0.2s ease;
            cursor: pointer;
        }

        .voucher-item:hover {
            border-color: #ee4d2d;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        }

        /* Logo trái */
        .voucher-left {
            background: #fef4f2;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px;
            width: 90px;
            flex-shrink: 0;
            border-right: 1px dashed #ccc;
        }

        .voucher-left img {
            width: 50px;
            height: 50px;
            object-fit: contain;
        }

        /* Nội dung giữa */
        .voucher-center {
            flex: 1;
            padding: 10px 15px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .voucher-center h4 {
            font-size: 15px;
            color: #222;
            margin: 0 0 6px;
            font-weight: 600;
        }

        .voucher-center p {
            font-size: 13px;
            color: #666;
            margin: 0;
        }

        /* Nhãn "Lựa chọn tốt nhất" */
        .voucher-label {
            display: inline-block;
            background: #4CAF50;
            color: #fff;
            font-size: 11px;
            padding: 2px 6px;
            border-radius: 4px;
            margin-bottom: 4px;
        }

        /* Nút bên phải */
        .voucher-right {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 15px;
            border-left: 1px dashed #ccc;
        }

        .btn-choose-voucher {
            background: #ee4d2d;
            color: #fff;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .btn-choose-voucher:hover {
            background: #d84315;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .voucher-item {
                flex-direction: column;
                text-align: center;
            }

            .voucher-right {
                border-left: none;
                border-top: 1px dashed #ccc;
                padding: 10px;
            }
        }


        /* Hiệu ứng */
        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                transform: translateY(30px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
    </style>
    <!-- breadcrumb -->
    <div class="container">
        <div class="bread-crumb flex-w p-l-25 p-r-15 p-t-30 p-lr-0-lg">
            <a href="{{ route('index') }}" class="stext-109 cl8 hov-cl1 trans-04">
                Home
                <i class="fa fa-angle-right m-l-9 m-r-10" aria-hidden="true"></i>
            </a>
            <span class="stext-109 cl4">
                Shopping Cart
            </span>
        </div>
    </div>

    <!-- Shopping Cart -->
    <form class="bg0 p-t-75 p-b-85">

        <div class="row">
            <div class="col-lg-10 col-xl-10 m-lr-auto m-b-50">
                <div class="m-l-25 m-r--38 m-lr-0-xl">
                    <div class="wrap-table-shopping-cart">
                        <table class="table-shopping-cart larger-table">
                            <tr class="table_head">
                                <th>Product</th>
                                <th>Size</th>
                                <th>Color</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                            @forelse ($cart->items as $item)
                                <tr class="table_row cart-item" data-item-id="{{ $item->id }}">
                                    <td>
                                        <div class="how-itemcart1">
                                            <img src="{{ $item->image ? Storage::url($item->image) : asset('images/default-product.jpg') }}"
                                                alt="IMG">
                                        </div>
                                    </td>
                                    <td>{{ $item->variant->size }}
                                    </td>
                                    <td>{{ $item->variant->color }}
                                    </td>
                                    <td>{{ number_format($item->price, 0, ',', '.') }} ₫</td>

                                    <td>
                                        <div class="wrap-num-product flex-w  ">
                                            <div class="btn-num-product-down cl8 hov-btn3 trans-04 flex-c-m">
                                                <i class="fs-16 zmdi zmdi-minus"></i>
                                            </div>
                                            <input class="mtext-104 cl3 txt-center num-product" type="number"
                                                name="num-product[{{ $item->id }}]" value="{{ $item->quantity }}"
                                                data-price="{{ $item->price }}">
                                            <div class="btn-num-product-up cl8 hov-btn3 trans-04 flex-c-m">
                                                <i class="fs-16 zmdi zmdi-plus"></i>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="cart-item-subtotal"> {{ number_format($item->price * $item->quantity) }}đ
                                    </td>
                                    <td>
                                        <button class="btn-remove-item cl8 hov-btn3 trans-04 flex-c-m"
                                            data-item-id="{{ $item->id }}">
                                            <i class="zmdi zmdi-delete"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">Giỏ hàng trống</td>
                                </tr>
                            @endforelse
                        </table>
                    </div>
                    <div class="flex-w flex-sb-m bor15 p-t-18 p-b-15 p-lr-40 p-lr-15-sm" style="justify-content: flex-end;">
                        <div>
                            <h5>Total: <span class="cart-total-price">{{ number_format($total) }}đ</span></h5>
                            @if (session('applied_coupon'))
                                <div class="applied-coupon-row" style="margin-top:10px; color:#4CAF50;">
                                    Đã áp dụng mã "{{ session('applied_coupon') }}" -
                                    Giảm {{ number_format(session('discount_amount')) }}đ
                                </div>
                            @endif
                        </div>


                    </div>


                    <div class="flex-w flex-sb-m bor15 p-t-18 p-b-15 p-lr-40 p-lr-15-sm">

                        <!-- Nhập mã và Apply -->
                        <div class="flex-w flex-m m-r-20 m-tb-5">

                            <div
                                class="flex-c-m stext-101 cl2 size-118 bg8 bor13 hov-btn3 p-lr-15 trans-04 pointer m-tb-5 js-toggle-voucher-list ">
                                Apply coupon

                            </div>
                        </div>

                        <!-- Nút Checkout -->
                        <div
                            class="flex-c-m stext-101 cl2 size-119 bg8 bor13 hov-btn3 p-lr-15 trans-04 pointer m-tb-10 js-update-cart">
                            <a href="{{ route('checkout.index') }}">Checkout</a>
                        </div>
                    </div>

                    <!-- Nút mở danh sách voucher -->
                    {{-- <div class="p-lr-10 p-t-10">
                        <a href="#" class="js-toggle-voucher-list"
                            style="color:#495057">Xem thêm voucher</a>
                    </div> --}}

                    <!-- Danh sách voucher (ẩn mặc định) -->
                    <!-- Danh sách voucher dạng popup -->
                    <div id="voucher-popup" class="voucher-popup-overlay" style="display: none;">
                        <div class="voucher-popup-content">
                            <span class="voucher-popup-close">&times;</span>
                            <h3 class="voucher-popup-title">Chọn Voucher của bạn</h3>

                            <div class="voucher-list">
                                @forelse ($coupons as $coupon)
                                    <div class="voucher-item" data-code="{{ $coupon->code }}">
                                        <div class="voucher-left">
                                            <img src="{{ asset('images/voucher.png') }}" alt="Voucher">
                                        </div>

                                        <div class="voucher-center">
                                            <h4>
                                                @if ($coupon->type === 'percent')
                                                    Giảm {{ rtrim(rtrim($coupon->value, '0'), '.') }}%
                                                @else
                                                    Giảm {{ number_format($coupon->value, 0, ',', '.') }}đ
                                                @endif
                                            </h4>

                                            <p>
                                                @if ($coupon->min_order_amount > 0)
                                                    Đơn tối thiểu
                                                    {{ number_format($coupon->min_order_amount, 0, ',', '.') }}đ ·
                                                @endif
                                                HSD: {{ \Carbon\Carbon::parse($coupon->end_date)->format('d/m/Y') }}
                                            </p>
                                        </div>

                                        <div class="voucher-right">
                                            <button type="button" class="btn-choose-voucher js-apply-coupon">Chọn</button>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-center text-gray-500">Hiện chưa có mã giảm giá nào khả dụng.</p>
                                @endforelse
                            </div>

                        </div>
                    </div>


                </div>
            </div>
        </div>
    @endsection
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tokenMeta = document.querySelector('meta[name="csrf-token"]');

            const csrfToken = tokenMeta ? tokenMeta.getAttribute('content') : '';

            function showToast(message, isError = false) {
                if (isError) {
                    alert('Lỗi: ' + message);
                } else {
                    alert(message);
                }
            }

            // Cập nhật số lượng
            document.querySelectorAll('.btn-num-product-down').forEach(button => {

                button.addEventListener('click', function() {

                    const input = this.parentElement.querySelector('input');
                    let value = parseInt(input.value) || 1;
                    updateCartItem(input);

                });
            });

            document.querySelectorAll('.btn-num-product-up').forEach(button => {
                button.addEventListener('click', function() {

                    const input = this.parentElement.querySelector('input');
                    let value = parseInt(input.value) || 1;
                    // input.value = value + 1;
                    updateCartItem(input);
                });
            });

            document.querySelectorAll('input.num-product').forEach(input => {
                input.addEventListener('change', function() {
                    if (parseInt(this.value) < 1) this.value = 1;
                    updateCartItem(this);
                });
            });

            async function updateCartItem(input) {
                const itemId = input.name.match(/\d+/)[0];
                const quantity = parseInt(input.value);
                const price = parseFloat(input.dataset.price);


                try {
                    const resp = await fetch("{{ route('cart.item.update', ['itemId' => '__itemId__']) }}"
                        .replace('__itemId__', itemId), {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                quantity
                            })
                        });

                    const data = await resp.json();
                    console.log(data)
                    if (!resp.ok) {
                        showToast(data.message || 'Cập nhật thất bại', true);
                        return;
                    }
                    const subtotalEl = document.querySelector(
                        `.cart-item[data-item-id="${itemId}"] .cart-item-subtotal`);
                    console.log(subtotalEl);
                    if (subtotalEl) {
                        const newSubtotal = price * quantity;
                        console.log(newSubtotal);
                        subtotalEl.textContent = newSubtotal.toLocaleString('vi-VN') + 'đ';


                    }

                    // ✅ Cập nhật tổng cộng
                    updateCartTotal();

                    // showToast('Cập nhật giỏ hàng thành công');
                    // window.location.reload();
                } catch (err) {
                    console.error(err);
                    showToast('Lỗi mạng, thử lại sau', true);
                }
            }

            // Xóa sản phẩm
            document.querySelectorAll('.btn-remove-item').forEach(button => {
                button.addEventListener('click', async function() {
                    const itemId = this.getAttribute('data-item-id');

                    try {
                        // Xóa sản phẩm
                        const resp = await fetch(
                            "{{ route('cart.item.remove', ['itemId' => '__itemId__']) }}"
                            .replace('__itemId__', itemId), {
                                method: 'DELETE',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken,
                                    'Accept': 'application/json'
                                }
                            });

                        const data = await resp.json();
                        if (!resp.ok) {
                            showToast(data.message || 'Xóa thất bại', true);
                            return;
                        }


                    } catch (err) {
                        console.error(err);
                        showToast('Lỗi mạng, thử lại sau', true);
                    }
                });
            });

            // Cập nhật toàn bộ giỏ hàng
            // document.querySelector('.js-update-cart').addEventListener('click', async function() {
            //     const inputs = document.querySelectorAll('input.num-product');
            //     const updates = Array.from(inputs).map(input => ({
            //         itemId: input.name.match(/\d+/)[0],
            //         quantity: parseInt(input.value)
            //     }));

            //     for (const update of updates) {
            //         try {
            //             const resp = await fetch(
            //                 "{{ route('cart.item.update', ['itemId' => '__itemId__']) }}".replace(
            //                     '__itemId__', update.itemId), {
            //                     method: 'PUT',
            //                     headers: {
            //                         'Content-Type': 'application/json',
            //                         'X-CSRF-TOKEN': csrfToken,
            //                         'Accept': 'application/json'
            //                     },
            //                     body: JSON.stringify({
            //                         quantity: update.quantity
            //                     })
            //                 });

            //             const data = await resp.json();
            //             if (!resp.ok) {
            //                 showToast(data.message || 'Cập nhật thất bại', true);
            //                 return;
            //             }
            //         } catch (err) {
            //             console.error(err);
            //             showToast('Lỗi mạng, thử lại sau', true);
            //             return;
            //         }
            //     }

            //     showToast('Cập nhật giỏ hàng thành công');
            //     window.location.reload();
            // });
            async function updateCartTotal() {
                try {
                    const resp = await fetch("{{ route('cart.summary') }}", {
                        headers: {
                            'Accept': 'application/json'
                        }
                    });
                    const data = await resp.json();

                    const totalEl = document.querySelector('.cart-total-price');
                    if (totalEl) {
                        totalEl.textContent = data.total_after_discount.toLocaleString('vi-VN') + 'đ';
                    }

                    // Cập nhật dòng voucher
                    let appliedRow = document.querySelector('.applied-coupon-row');
                    if (data.coupon && data.discount > 0) {
                        if (!appliedRow) {
                            appliedRow = document.createElement('div');
                            appliedRow.classList.add('applied-coupon-row');
                            appliedRow.style.marginTop = '10px';
                            appliedRow.style.color = '#4CAF50';
                            document.querySelector('.cart-total-price').parentElement
                                .appendChild(appliedRow);
                        }
                        appliedRow.textContent =
                            `Đã áp dụng mã "${data.coupon}" - Giảm ${data.discount.toLocaleString('vi-VN')}đ`;
                    } else if (appliedRow) {
                        appliedRow.remove(); // xoá nếu voucher hết hiệu lực
                    }

                } catch (err) {
                    console.error('Không thể cập nhật tổng:', err);
                }
            }

            // Popup voucher
            const popup = document.getElementById('voucher-popup');
            const openBtn = document.querySelector('.js-toggle-voucher-list');
            const closeBtn = document.querySelector('.voucher-popup-close');

            // Mở popup
            openBtn.addEventListener('click', e => {
                e.preventDefault();
                popup.style.display = 'flex';
            });

            // Đóng popup khi click nút X
            closeBtn.addEventListener('click', () => {
                popup.style.display = 'none';
            });

            // Đóng popup khi click ra ngoài khung
            popup.addEventListener('click', e => {
                if (e.target === popup) popup.style.display = 'none';
            });

            // Chọn voucher
            document.querySelectorAll('.btn-choose-voucher').forEach(btn => {
                btn.addEventListener('click', async function() {

                    const code = this.closest('.voucher-item').dataset.code;

                    try {
                        const resp = await fetch("{{ route('cart.applyCoupon') }}", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                coupon: code
                            })
                        });

                        const data = await resp.json();
                        console.log(data);
                        if (!resp.ok) {
                            alert(data.message || 'Áp dụng mã thất bại');
                            return;
                        }

                        // // Cập nhật tổng
                        const totalEl = document.querySelector('.cart-total-price');
                        totalEl.textContent = data.total.toLocaleString('vi-VN') + 'đ';

                        // Ẩn popup
                        document.getElementById('voucher-popup').style.display = 'none';

                        // ✅ Thêm dòng hiển thị "Đang áp dụng mã..."
                        let appliedRow = document.querySelector('.applied-coupon-row');
                        if (!appliedRow) {
                            appliedRow = document.createElement('div');
                            appliedRow.classList.add('applied-coupon-row');
                            appliedRow.style.marginTop = '10px';
                            appliedRow.style.color = '#4CAF50';
                            document.querySelector('.cart-total-price').parentElement
                                .appendChild(appliedRow);
                        }
                        appliedRow.textContent =
                            `Đã áp dụng mã "${code}" - Giảm ${data.discount.toLocaleString('vi-VN')}đ`;


                        // alert(
                        //     `Áp dụng mã thành công! Giảm ${data.discount.toLocaleString('vi-VN')}đ`)

                    } catch (err) {
                        console.error(err);
                        alert('Lỗi mạng, thử lại sau');
                    }
                });
            });







        });
    </script>
