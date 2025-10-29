<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // 🧍‍♂️ Thêm tên người nhận
            $table->string('receiver_name')->after('shipping_address')->comment('Tên người nhận hàng');

            // 💳 Thông tin thanh toán
            $table->enum('payment_method', ['cod', 'vnpay', 'casso'])
                ->default('cod')
                ->after('receiver_name')
                ->comment('Phương thức thanh toán: COD, VNPay hoặc Casso');

            $table->enum('payment_status', ['unpaid', 'pending', 'paid'])
                ->default('unpaid')
                ->after('payment_method')
                ->comment('Trạng thái thanh toán');

            // Mã giao dịch (cho VNPay hoặc Casso)
            $table->string('transaction_code')->nullable()->after('payment_status')->comment('Mã giao dịch từ cổng thanh toán');
            $table->string('payment_code')->nullable()->after('transaction_code')->comment('Mã định danh chuyển khoản (Casso)');
            $table->timestamp('paid_at')->nullable()->after('payment_code')->comment('Thời gian thanh toán thành công');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['receiver_name', 'payment_method', 'payment_status', 'transaction_code', 'payment_code', 'paid_at']);
        });
    }
};
