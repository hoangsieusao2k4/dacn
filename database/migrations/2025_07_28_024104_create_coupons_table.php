<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique(); // Mã giảm giá, ví dụ: SAVE10
            $table->enum('type', ['fixed', 'percent']); // Loại: fixed (tiền) hoặc percent (%)
            $table->decimal('value', 10, 2); // Giá trị giảm
            $table->date('start_date'); // Ngày bắt đầu
            $table->date('end_date'); // Ngày kết thúc
            $table->decimal('min_order_amount', 10, 2)->default(0); // Giá trị đơn tối thiểu
            $table->integer('usage_limit')->nullable(); // Giới hạn số lần sử dụng
            $table->integer('used')->default(0); // Số lần đã dùng
            $table->boolean('status')->default(1); // Trạng thái: 1 = hoạt động, 0 = vô hiệu
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
