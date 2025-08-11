@extends('client.layout.master')
@section('content')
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
                                    <th >Product</th>
                                    <th >Size</th>
                                    <th >Color</th>
                                    <th >Price</th>
                                    <th >Quantity</th>
                                    <th >Total</th>
                                    <th >Action</th>
                                </tr>
                                @forelse ($cart->items as $item)
                                    <tr class="table_row" data-item-id="{{ $item->id }}">
                                        <td >
                                            <div class="how-itemcart1">
                                                <img src="{{ $item->image ? Storage::url($item->image) : asset('images/default-product.jpg') }}"
                                                    alt="IMG">
                                            </div>
                                        </td>
                                        <td >{{$item->variant->size}}
                                        </td>
                                             <td >{{$item->variant->color}}
                                        </td>
                                        <td >$ {{ number_format($item->price, 2) }}</td>
                                        <td >
                                            <div class="wrap-num-product flex-w  ">
                                                <div class="btn-num-product-down cl8 hov-btn3 trans-04 flex-c-m">
                                                    <i class="fs-16 zmdi zmdi-minus"></i>
                                                </div>
                                                <input class="mtext-104 cl3 txt-center num-product" type="number"
                                                    name="num-product[{{ $item->id }}]" value="{{ $item->quantity }}">
                                                <div class="btn-num-product-up cl8 hov-btn3 trans-04 flex-c-m">
                                                    <i class="fs-16 zmdi zmdi-plus"></i>
                                                </div>
                                            </div>
                                        </td>
                                        <td >$ {{ number_format($item->price * $item->quantity, 2) }}</td>
                                        <td >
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

                        <div class="flex-w flex-sb-m bor15 p-t-18 p-b-15 p-lr-40 p-lr-15-sm">
                            <div class="flex-w flex-m m-r-20 m-tb-5">
                                <input class="stext-104 cl2 plh4 size-117 bor13 p-lr-20 m-r-10 m-tb-5" type="text"
                                    name="coupon" placeholder="Coupon Code">
                                <div
                                    class="flex-c-m stext-101 cl2 size-118 bg8 bor13 hov-btn3 p-lr-15 trans-04 pointer m-tb-5 js-apply-coupon">
                                    Apply coupon
                                </div>
                            </div>
                            <div
                                class="flex-c-m stext-101 cl2 size-119 bg8 bor13 hov-btn3 p-lr-15 trans-04 pointer m-tb-10 js-update-cart">
                                Update Cart
                            </div>
                        </div>
                    </div>
                </div>
            </div>

@endsection

@section('scripts')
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
                console.log(button);
                button.addEventListener('click', function() {
                       console.log('kakakak');
                    const input = this.parentElement.querySelector('input');
                    let value = parseInt(input.value) || 1;
                    if (value > 1) {
                        input.value = value - 1;
                        updateCartItem(input);
                    }
                });
            });

            document.querySelectorAll('.btn-num-product-up').forEach(button => {
                button.addEventListener('click', function() {
                       console.log('kakakak');
                    const input = this.parentElement.querySelector('input');
                    console.log('kakakak');
                    let value = parseInt(input.value) || 1;
                    input.value = value + 1;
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

                try {
                    const resp = await fetch("{{ url('cart/update') }}/" + itemId, {
                        method: 'POST',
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
                    if (!resp.ok) {
                        showToast(data.message || 'Cập nhật thất bại', true);
                        return;
                    }

                    showToast('Cập nhật giỏ hàng thành công');
                    window.location.reload();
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
                        const resp = await fetch("{{ url('cart/remove') }}/" + itemId, {
                            method: 'POST',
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

                        showToast('Đã xóa sản phẩm khỏi giỏ hàng');
                        window.location.reload();
                    } catch (err) {
                        console.error(err);
                        showToast('Lỗi mạng, thử lại sau', true);
                    }
                });
            });

            // Cập nhật toàn bộ giỏ hàng
            document.querySelector('.js-update-cart').addEventListener('click', async function() {
                const inputs = document.querySelectorAll('input.num-product');
                const updates = Array.from(inputs).map(input => ({
                    itemId: input.name.match(/\d+/)[0],
                    quantity: parseInt(input.value)
                }));

                for (const update of updates) {
                    try {
                        const resp = await fetch("{{ url('cart/update') }}/" + update.itemId, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                quantity: update.quantity
                            })
                        });

                        const data = await resp.json();
                        if (!resp.ok) {
                            showToast(data.message || 'Cập nhật thất bại', true);
                            return;
                        }
                    } catch (err) {
                        console.error(err);
                        showToast('Lỗi mạng, thử lại sau', true);
                        return;
                    }
                }

                showToast('Cập nhật giỏ hàng thành công');
                window.location.reload();
            });

            // Áp dụng mã giảm giá
            // document.querySelector('.js-apply-coupon').addEventListener('click', async function() {
            //     const couponInput = document.querySelector('input[name="coupon"]');
            //     const couponCode = couponInput.value;

            //     try {
            //         const resp = await fetch("", {
            //             method: 'POST',
            //             headers: {
            //                 'Content-Type': 'application/json',
            //                 'X-CSRF-TOKEN': csrfToken,
            //                 'Accept': 'application/json'
            //             },
            //             body: JSON.stringify({ coupon: couponCode })
            //         });

            //         const data = await resp.json();
            //         if (!resp.ok) {
            //             showToast(data.message || 'Áp dụng mã giảm giá thất bại', true);
            //             return;
            //         }

            //         showToast('Áp dụng mã giảm giá thành công');
            //         window.location.reload();
            //     } catch (err) {
            //         console.error(err);
            //         showToast('Lỗi mạng, thử lại sau', true);
            //     }
            // });
        });
    </script>
@endsection
