<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'price',
        'discount_price',
        'stock',
        'is_active',
    ];
    use HasFactory;

    public static function boot()
    {
        parent::boot();

        static::saving(function ($product) {
            $product->slug = Str::slug($product->name);
        });
    }
    public function getRouteKeyName()
    {
        return 'slug'; // Sử dụng slug làm khóa định tuyến
    }
    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    // 🔗 Quan hệ với ảnh (nếu có)
    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    // 🔗 Quan hệ với biến thể
    public function variants()
    {
        return $this->hasMany(ProductVariant::class);
    }

    // 🧮 Lấy tồn kho hiển thị (dùng khi show sản phẩm)
    public function getTotalStockAttribute()
    {
        if ($this->variants()->count() > 0) {
            return $this->variants->sum('stock');
        }

        return $this->stock ?? 0;
    }
    public function mainImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_main', true);
    }
    protected $casts = [
        'price' => 'float',
    ];
}
