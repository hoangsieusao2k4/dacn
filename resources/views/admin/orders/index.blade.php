@extends('admin.layout.master')
@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <h1 class="h3 mb-2 text-gray-800">Danh sách đơn hàng</h1>

    <!-- DataTable -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <table class="table table-bordered align-middle text-center" id="dataTable" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th>STT</th>
                            <th>Mã đơn hàng</th>
                            <th>Người đặt</th>
                            <th>Trạng thái</th>
                            <th>Phương thức thanh toán</th>
                            <th>Tổng tiền</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->order_code }}</td>
                                <td>{{ $item->user->name }}</td>

                                {{-- Trạng thái đơn hàng --}}
                                @php
                                    $statusLabels = [
                                        'pending' => ['label' => 'Chờ xử lý', 'class' => 'bg-warning text-dark'],
                                        'processing' => ['label' => 'Đang xử lý', 'class' => 'bg-info text-white'],
                                        'shipped' => ['label' => 'Đang giao hàng', 'class' => 'bg-primary text-white'],
                                        'delivered' => ['label' => 'Đã giao', 'class' => 'bg-success text-white'],
                                        'cancelled' => ['label' => 'Đã hủy', 'class' => 'bg-danger text-white'],
                                    ];
                                    $status = $statusLabels[$item->status] ?? ['label' => 'Không xác định', 'class' => 'bg-secondary text-white'];
                                @endphp

                                <td>
                                    <span class="badge {{ $status['class'] }} px-3 py-2 fw-semibold">
                                        {{ $status['label'] }}
                                    </span>
                                </td>

                                {{-- Phương thức thanh toán --}}
                                @php
                                    $paymentLabels = [
                                        'cod' => ['label' => 'Thanh toán khi nhận hàng (COD)', 'class' => 'bg-light text-dark border'],
                                        'vnpay' => ['label' => 'Thanh toán qua VNPay', 'class' => 'bg-info text-white'],
                                        'casso' => ['label' => 'Chuyển khoản tự động', 'class' => 'bg-success text-white'],
                                    ];
                                    $payment = $paymentLabels[$item->payment_method] ?? ['label' => 'Không xác định', 'class' => 'bg-secondary text-white'];
                                @endphp

                                <td>
                                    <span class="badge {{ $payment['class'] }} px-3 py-2 fw-semibold">
                                        {{ $payment['label'] }}
                                    </span>
                                </td>

                                {{-- Tổng tiền --}}
                                <td>{{ number_format($item->total_price, 0, ',', '.') }}đ</td>

                                {{-- Hành động --}}
                                <td>
                                    <a href="{{ route('admin.orders.edit', $item->id) }}" class="btn btn-warning btn-circle">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                {{ $orders->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
