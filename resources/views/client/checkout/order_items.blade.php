<table class="table table-sm table-bordered">
    <thead>
        <tr>
            <th>#</th>
            <th>Sản phẩm</th>
            <th>Size</th>
            <th>Màu sắc</th>
            <th class="text-center">Số lượng</th>
            <th class="text-right">Đơn giá</th>
            <th class="text-right">Thành tiền</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($items as $idx => $item)
            {{-- @dd($items) --}}
            <tr>
                <td>{{ $idx + 1 }}</td>
                <td>
                    <div class="d-flex align-items-center">
                        @if (optional($item->product)->image)
                            <img src="{{ asset($item->product->image) }}" alt=""
                                style="width:60px; height:60px; object-fit:cover; margin-right:10px;">
                        @endif
                        <div>
                            <div class="font-weight-bold">{{ optional($item->product)->name }}</div>
                            <small class="text-muted">SKU: {{ optional($item->product)->sku }}</small>
                        </div>
                    </div>
                </td>
                <td class="text-center">
                    {{ optional($item->product_variant)->size ?? '-' }}
                </td>

                <td class="text-center">
                    {{ optional($item->product_variant)->color ?? '-' }}
                </td>

                <td class="text-center">{{ $item->quantity }}</td>
                <td class="text-right">{{ number_format($item->price, 0, ',', '.') }} ₫</td>
                <td class="text-right">{{ number_format($item->price * $item->quantity, 0, ',', '.') }} ₫</td>
            </tr>
        @endforeach
    </tbody>
</table>
