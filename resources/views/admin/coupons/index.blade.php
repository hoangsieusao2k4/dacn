@extends('admin.layout.master')
@section('content')
    <div class="container-fluid">

        <h1 class="h3 mb-2 text-gray-800">Mã giảm giá</h1>

        <div class="card shadow mb-4">
            <div class="card-body">
                <div class="table-responsive">
                    <a href="{{ route('admin.coupons.create') }}" class="btn btn-primary mb-3">+ Thêm mã mới</a>

                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead class="table-light">
                            <tr>
                                <th>STT</th>
                                <th>Mã</th>
                                <th>Loại</th>
                                <th>Giá trị</th>
                                <th>Giá trị đơn tối thiểu</th>
                                <th>Ngày áp dụng</th>
                                <th>Sử dụng / Giới hạn</th>
                                <th>Trạng thái</th>
                                <th>Hành động</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($coupons as $item)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><strong>{{ $item->code }}</strong></td>
                                    <td>{{ $item->type === 'fixed' ? 'Giảm tiền' : 'Phần trăm' }}</td>
                                    <td>
                                        {{ $item->type === 'fixed' ? number_format($item->value) . 'đ' : $item->value . '%' }}
                                    </td>
                                    <td>{{ number_format($item->min_order_amount) }}đ</td>
                                    <td>{{ $item->start_date->format('d/m/Y') }} - {{ $item->end_date->format('d/m/Y') }}</td>
                                    <td>{{ $item->used }} / {{ $item->usage_limit ?? '∞' }}</td>
                                    <td>
                                        @if ($item->status)
                                            <span class="badge bg-success">Hoạt động</span>
                                        @else
                                            <span class="badge bg-secondary">Tắt</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center" style="gap: 5px;">
                                            <a href="{{ route('admin.coupons.edit', $item) }}"
                                                class="btn btn-warning btn-circle"><i class="fas fa-edit"></i></a>

                                            <form action="{{ route('admin.coupons.destroy', $item) }}" method="POST"
                                                onsubmit="return confirm('Bạn có chắc muốn xoá mã này?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-circle">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    {{ $coupons->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
