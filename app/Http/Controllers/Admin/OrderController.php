<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    //
    public function index()
    {
        $orders = Order::with('user')->latest()->paginate(10);


        return view('admin.orders.index', compact('orders'));
    }
    public function edit($id)
    {
        $order = Order::with(['user', 'items.product', 'items.product_variant'])->findOrFail($id);


        return view('admin.orders.edit', compact('order'));
    }
    public function update(Request $request, Order $order)
    {
        // ✅ Kiểm tra điều kiện: nếu đơn đã giao hoặc đã hủy → không cho phép cập nhật
        if (in_array($order->status, ['delivered', 'cancelled'])) {
            return redirect()
                ->back()
                ->with('error', 'Đơn hàng đã hoàn tất hoặc bị hủy, không thể chỉnh sửa.');
        }

        // ✅ Validate dữ liệu đầu vào
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
            'payment_status' => 'required|in:unpaid,pending,paid',
        ]);

        // ✅ Cập nhật 2 trường được phép
        $order->update([
            'status' => $validated['status'],
            'payment_status' => $validated['payment_status'],
        ]);

        // ✅ Nếu đơn giao xong và chưa thanh toán → tự động cập nhật thanh toán
        if ($order->status === 'delivered' && $order->payment_status === 'unpaid') {
            $order->payment_status = 'paid';
            $order->save();
        }

        // ✅ Nếu đơn bị hủy nhưng trạng thái thanh toán là "paid" → rollback lại
        if ($order->status === 'cancelled' && $order->payment_status === 'paid') {
            $order->payment_status = 'unpaid';
            $order->save();
        }

        return redirect()
            ->route('admin.orders.edit', $order->id)
            ->with('success', 'Cập nhật đơn hàng thành công.');
    }
}
