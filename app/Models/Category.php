<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [

        'name',
        'slug',
        'parent_id'
    ];
    public function products()
    {
        return $this->belongsToMany(Product::class);
    }
    public static function boot()
    {
        parent::boot();

        static::saving(function ($category) {
            $category->slug = Str::slug($category->name);
        });
    }
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Quan hệ con
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }
    public function getRouteKeyName()
    {
        return 'slug'; // Sử dụng slug làm khóa định tuyến
    }
}
