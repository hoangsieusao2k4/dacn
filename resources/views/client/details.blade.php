@extends('client.layout.master')
@section('content')
    <section class="sec-product-detail bg0 p-t-65 p-b-60">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-lg-7 p-b-30">
                    <div class="p-l-25 p-r-30 p-lr-0-lg">
                        <div class="wrap-slick3 flex-sb flex-w">
                            <div class="wrap-slick3-dots"></div>
                            <div class="wrap-slick3-arrows flex-sb-m flex-w"></div>
                            <div class="slick3 gallery-lb">
                                @foreach ($product->images as $image)
                                    <div class="item-slick3" data-thumb="{{ Storage::url($image->image_path) }}">
                                        <div class="wrap-pic-w pos-relative">
                                            <img src="{{ Storage::url($image->image_path) }}" alt="IMG-PRODUCT">
                                            <a class="flex-c-m size-108 how-pos1 bor0 fs-16 cl10 bg0 hov-btn3 trans-04"
                                                href="{{ Storage::url($image->image_path) }}">
                                                <i class="fa fa-expand"></i>
                                            </a>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-5 p-b-30">
                    <div class="p-r-50 p-t-5 p-lr-0-lg">
                        <h4 class="mtext-105 cl2 js-name-detail p-b-14">
                            {{ $product->name }}
                        </h4>
                        <span class="mtext-106 cl2" id="variant-price">
                            {{ number_format($product->price ?? 0, 0, ',', '.') }}
                        </span>

                        <p class="stext-102 cl3 p-t-23">
                            {{ $product->description }}
                        </p>

                        <div class="p-t-33">
                            <div class="flex-w flex-r-m p-b-10">
                                <div class="size-203 flex-c-m respon6">
                                    Size
                                </div>
                                <div class="size-204 respon6-next">
                                    <select class="form-control" name="size" id="select-size">
                                        <option value="">Chọn size</option>
                                        @foreach ($product->variants->pluck('size')->unique() as $size)
                                            <option value="{{ $size }}">{{ $size }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="flex-w flex-r-m p-b-10">
                                <div class="size-203 flex-c-m respon6">
                                    Color
                                </div>
                                <div class="size-204 respon6-next">
                                    <select class="form-control" name="color" id="select-color">
                                        <option value="">Chọn màu</option>
                                        @foreach ($product->variants->pluck('color')->unique() as $color)
                                            <option value="{{ $color }}">{{ $color }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="flex-w flex-r-m p-b-10">
                                <div class="size-204 flex-w flex-m respon6-next">
                                    <div class="wrap-num-product flex-w m-r-20 m-tb-10">
                                        <div class="btn-num-product-down cl8 hov-btn3 trans-04 flex-c-m">
                                            <i class="fs-16 zmdi zmdi-minus"></i>
                                        </div>
                                        <input class="mtext-104 cl3 txt-center num-product" type="number"
                                            name="num-product" value="1">
                                        <div class="btn-num-product-up cl8 hov-btn3 trans-04 flex-c-m">
                                            <i class="fs-16 zmdi zmdi-plus"></i>
                                        </div>
                                    </div>
                                    <button id="add-to-cart"
                                        class="flex-c-m stext-101 cl0 size-101 bg1 bor1 hov-btn1 p-lr-15 trans-04 js-addcart-detail"
                                        disabled>
                                        Add to cart
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="flex-w flex-m p-l-100 p-t-40 respon7">
                            <div class="flex-m bor9 p-r-10 m-r-11">
                                <a href="#"
                                    class="fs-14 cl3 hov-cl1 trans-04 lh-10 p-lr-5 p-tb-2 js-addwish-detail tooltip100"
                                    data-tooltip="Add to Wishlist">
                                    <i class="zmdi zmdi-favorite"></i>
                                </a>
                            </div>
                            <a href="#" class="fs-14 cl3 hov-cl1 trans-04 lh-10 p-lr-5 p-tb-2 m-r-8 tooltip100"
                                data-tooltip="Facebook">
                                <i class="fa fa-facebook"></i>
                            </a>
                            <a href="#" class="fs-14 cl3 hov-cl1 trans-04 lh-10 p-lr-5 p-tb-2 m-r-8 tooltip100"
                                data-tooltip="Twitter">
                                <i class="fa fa-twitter"></i>
                            </a>
                            <a href="#" class="fs-14 cl3 hov-cl1 trans-04 lh-10 p-lr-5 p-tb-2 m-r-8 tooltip100"
                                data-tooltip="Google Plus">
                                <i class="fa fa-google-plus"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // === DATA TỪ BLADE ===
            const variants = @json($product->variants ?? []); // 👈 dữ liệu variants từ server
            console.log('Variants:', variants);

            // === GET ELEMENTS ===
            const sizeSelect = document.getElementById('select-size'); // 👈 phải có trong DOM
            const colorSelect = document.getElementById('select-color'); // 👈 phải có trong DOM
            const priceElement = document.getElementById('variant-price'); // 👈 hiển thị giá
            const addToCartButton = document.getElementById('add-to-cart'); // 👈 nút thêm giỏ
            const quantityInput = document.querySelector('input[name="num-product"]'); // 👈 input số lượng
            const tokenMeta = document.querySelector('meta[name="csrf-token"]'); // 👈 meta csrf trong layout
            const csrfToken = tokenMeta ? tokenMeta.getAttribute('content') : '';
            let selectedVariant = null;

            // ---- SAFETY CHECK: nếu 1 element bắt buộc null thì log và không chạy tiếp ----
            if (!priceElement) {
                console.error('Element #variant-price không tồn tại');
                return;
            }
            if (!sizeSelect || !colorSelect) {
                console.error('Element select-size hoặc select-color không tồn tại');
                return;
            }
            if (!addToCartButton) {
                console.error('Element #add-to-cart không tồn tại');
                return;
            }
            if (!quantityInput) {
                console.error('Input [name="num-product"] không tồn tại');
                return;
            }

            // === HÀM FORMAT SỐ TIỀN (VND) ===
            function formatVND(amount) {
                // đảm bảo amount là number
                const num = Number(amount) || 0;
                // Intl.NumberFormat tự lo phần phân cách và ký hiệu ₫
                return new Intl.NumberFormat('vi-VN', {
                    style: 'currency',
                    currency: 'VND'
                }).format(num);
            }

            // === HÀM CẬP NHẬT GIÁ ===
            function updatePrice() {
                const selectedSize = sizeSelect.value;
                const selectedColor = colorSelect.value;
                const quantity = parseInt(quantityInput.value) || 1;
                console.log(quantity)

                console.log('Size đã chọn:', selectedSize, 'Color đã chọn:', selectedColor, 'Qty:', quantity);

                // Nếu chưa chọn đủ, hiển thị giá gốc product (nếu có)
                if (!selectedSize || !selectedColor) {
                    // Lấy giá mặc định từ blade (product->price) — nếu muốn format dùng formatVND
                    priceElement.innerText = formatVND({{ $product->price ?? 0 }});
                    addToCartButton.disabled = true;
                    selectedVariant = null;
                    return;
                }

                // Tìm variant khớp (chuẩn hoá kiểu so sánh nếu cần)
                selectedVariant = variants.find(v => {
                    // đảm bảo so sánh string/string, phòng trường hợp null/undefined
                    return String(v.size) === String(selectedSize) && String(v.color) === String(
                        selectedColor);
                });

                if (selectedVariant) {

                    // Chuyển price về number để tính toán
                    const unitPrice = Number(selectedVariant.price) || 0;
                    const total = unitPrice * quantity;

                    // HIỂN THỊ: mình hiển thị tổng theo yêu cầu; nếu muốn hiển thị cả đơn vị và tổng có thể tách thêm
                    priceElement.innerText = formatVND(total);

                    addToCartButton.disabled = false;
                    console.log('Variant đã chọn:', selectedVariant);
                } else {
                    priceElement.innerText = 'Không có biến thể phù hợp';
                    addToCartButton.disabled = true;
                    selectedVariant = null;
                }
            }

            // === LẮNG NGHE SỰ KIỆN ===
            // === LẮNG NGHE SỰ KIỆN ===
            sizeSelect.addEventListener('change', updatePrice);
            colorSelect.addEventListener('change', updatePrice);
            quantityInput.addEventListener('input', updatePrice);
            quantityInput.addEventListener('change', updatePrice);

            // === GẮN SỰ KIỆN CHO NÚT + / - ===
            const btnDown = document.querySelector('.btn-num-product-down');
            const btnUp = document.querySelector('.btn-num-product-up');

            if (btnDown && btnUp) {
                btnDown.addEventListener('click', function() {
                    let val = parseInt(quantityInput.value) || 1;
                    // if (val > 1) quantityInput.value = val - 1;
                    updatePrice();
                });

                btnUp.addEventListener('click', function() {
                    let val = parseInt(quantityInput.value) || 1;
                    // quantityInput.value = val + 1;
                    updatePrice();
                });
            }

            // Gọi 1 lần khi load trang
            updatePrice();


            // === XỬ LÝ THÊM VÀO GIỎ HÀNG ===
            addToCartButton.addEventListener('click', async function(e) {
                e.preventDefault();

                if (!selectedVariant) {
                    alert('Vui lòng chọn size và màu');
                    return;
                }

                const quantity = parseInt(quantityInput.value) || 1;

                try {
                    const resp = await fetch("{{ route('cart.add') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            variant_id: selectedVariant.id,
                            quantity: quantity
                        })
                    });

                    const data = await resp.json();

                    if (!resp.ok) {
                        alert(data.message || 'Thêm giỏ hàng thất bại');
                        return;
                    }

                    // chuyển tới trang giỏ hàng
                    window.location.href = "{{ route('cart.view') }}";
                } catch (err) {
                    console.error(err);
                    alert('Lỗi mạng, thử lại sau');
                }
            });
        });
    </script>
