<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            // ⚡ Thêm cột nếu chưa có
            if (!Schema::hasColumn('coupons', 'per_user_limit')) {
                $table->integer('per_user_limit')->nullable()->after('usage_limit'); // mỗi user được dùng bao nhiêu lần
            }

            if (!Schema::hasColumn('coupons', 'target')) {
                $table->enum('target', ['all', 'category', 'product', 'user'])
                      ->default('all')
                      ->after('per_user_limit'); // phạm vi áp dụng
            }

            if (!Schema::hasColumn('coupons', 'target_id')) {
                $table->unsignedBigInteger('target_id')->nullable()->after('target');
            }

            // ⚙️ Chuyển cột ngày thành datetime (nếu muốn chính xác giờ)
            if (Schema::hasColumn('coupons', 'start_date')) {
                $table->dateTime('start_date')->change();
            }

            if (Schema::hasColumn('coupons', 'end_date')) {
                $table->dateTime('end_date')->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            $table->dropColumn(['per_user_limit', 'target', 'target_id']);
            // không cần revert datetime về date nếu không muốn
        });
    }
};

