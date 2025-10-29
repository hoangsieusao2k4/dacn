@extends('client.layout.master')

@section('title', 'Đơn hàng của tôi')

@section('content')
    <div class="container py-4">
        <h3>Đơn hàng của tôi</h3>

        @if ($orders->count())
            <div class="card">
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Mã đơn</th>
                                <th>Ngày</th>
                                <th>Tổng tiền</th>
                                <th>Trạng thái</th>
                                <th>Số sản phẩm</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $order)
                                <tr>
                                    <td>{{ $order->order_code }}</td>
                                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                    <td>{{ number_format($order->total_price, 0, ',', '.') }} ₫</td>
                                    <td>
                                        <span
                                            class="badge badge-{{ $order->status === 'pending' ? 'warning' : ($order->status === 'cancelled' ? 'danger' : 'success') }}">
                                            {{ $order->status === 'pending' ? 'Đang xử lý' : ($order->status === 'cancelled' ? 'Đã hủy' : 'Hoàn tất') }}
                                        </span>
                                    </td>

                                    <td>{{ $order->items_count }}</td>
                                    <td>
                                        <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-primary">Xem chi
                                            tiết</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="card-footer">
                    {{ $orders->links() }}
                </div>
            </div>
        @else
            <div class="alert alert-info">Bạn chưa có đơn hàng nào.</div>
        @endif
    </div>
@endsection
