<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('coupons')->insert([
            [
                'code' => 'SAVE10',
                'type' => 'percent',
                'value' => 10,
                'start_date' => Carbon::now()->subDays(1),
                'end_date' => Carbon::now()->addDays(15),
                'min_order_amount' => 100000,
                'usage_limit' => 100,
                'used' => 0,
                'status' => 1,
                'per_user_limit' => 3,
                'target' => 'all',
                'target_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'FREESHIP50K',
                'type' => 'fixed',
                'value' => 50000,
                'start_date' => Carbon::now()->subDays(1),
                'end_date' => Carbon::now()->addDays(30),
                'min_order_amount' => 200000,
                'usage_limit' => 200,
                'used' => 0,
                'status' => 1,
                'per_user_limit' => 2,
                'target' => 'all',
                'target_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'NEWUSER50',
                'type' => 'percent',
                'value' => 50,
                'start_date' => Carbon::now(),
                'end_date' => Carbon::now()->addDays(60),
                'min_order_amount' => 0,
                'usage_limit' => 500,
                'used' => 0,
                'status' => 1,
                'per_user_limit' => 1,
                'target' => 'user',
                'target_id' => 1, // ví dụ: chỉ áp dụng cho user mới có ID=1
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'TECHSALE100K',
                'type' => 'fixed',
                'value' => 100000,
                'start_date' => Carbon::now()->subDays(2),
                'end_date' => Carbon::now()->addDays(5),
                'min_order_amount' => 1000000,
                'usage_limit' => 50,
                'used' => 0,
                'status' => 1,
                'per_user_limit' => 1,
                'target' => 'category',
                'target_id' => 3, // ví dụ: áp dụng cho danh mục ID = 3
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
