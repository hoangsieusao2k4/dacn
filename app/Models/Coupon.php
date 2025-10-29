<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Coupon extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'type',
        'value',
        'start_date',
        'end_date',
        'min_order_amount',
        'usage_limit',
        'used',
        'per_user_limit',
        'target',
        'target_id',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',

        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    // Kiểm tra coupon còn hiệu lực
    public function isActive()
    {
        $now = Carbon::now();
        return $this->status &&
            $this->start_date <= $now &&
            $this->end_date >= $now &&
            ($this->usage_limit === null || $this->used < $this->usage_limit);
    }

    // Tính số tiền giảm
    public function calculateDiscount($orderTotal)
    {
        if ($orderTotal < $this->min_order_amount) {
            return 0;
        }

        return $this->type === 'percent'
            ? ($orderTotal * ($this->value / 100))
            : $this->value;
    }
    public function getFormattedValueAttribute()
    {
        return $this->type === 'percent'
            ? $this->value . '%'
            : number_format($this->value, 0, ',', '.') . '₫';
    }

    public function getFormattedMinOrderAttribute()
    {
        return number_format($this->min_order_amount, 0, ',', '.') . '₫';
    }

    public function getStatusLabelAttribute()
    {
        return $this->status ? 'Hoạt động' : 'Vô hiệu hóa';
    }
}
