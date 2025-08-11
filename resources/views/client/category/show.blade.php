@extends('client.layout.master')

@section('content')
<div class="container">
    <h2 class="w-100 mb-5 mt-5">Danh mục: {{ $category->name }}</h2>
    <div class="row isotope-grid">

        @forelse ($products as $item)
            <div class="col-sm-6 col-md-4 col-lg-3 p-b-35 isotope-item women">
                <!-- Block2 -->
                <div class="block2">
                    <div class="block2-pic hov-img0">
                        @if ($item->mainImage)
                            <img src="{{ Storage::url($item->mainImage->image_path) }}" alt="IMG-PRODUCT">
                        @else
                            <img src="{{ asset('images/no-image.png') }}" alt="No Image"> {{-- fallback nếu không có ảnh --}}
                        @endif
                        <a href="#" class="block2-btn flex-c-m stext-103 cl2 size-102 bg0 bor2 hov-btn1 p-lr-15 trans-04 js-show-modal1">
                            Quick View
                        </a>
                    </div>

                    <div class="block2-txt flex-w flex-t p-t-14">
                        <div class="block2-txt-child1 flex-col-l">
                            <a href="product-detail.html" class="stext-104 cl4 hov-cl1 trans-04 js-name-b2 p-b-6">
                                {{ $item->name }}
                            </a>

                            <span class="stext-105 cl3">
                                {{ number_format($item->price) }} VNĐ
                            </span>
                        </div>

                        <div class="block2-txt-child2 flex-r p-t-3">
                            <a href="#" class="btn-addwish-b2 dis-block pos-relative js-addwish-b2">
                                <img class="icon-heart1 dis-block trans-04" src="images/icons/icon-heart-01.png" alt="ICON">
                                <img class="icon-heart2 dis-block trans-04 ab-t-l" src="images/icons/icon-heart-02.png" alt="ICON">
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center ">
                <p style="color: red">Không có sản phẩm nào trong danh mục này.</p>
            </div>
        @endforelse

    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $products->links() }}
    </div>
</div>
@endsection
