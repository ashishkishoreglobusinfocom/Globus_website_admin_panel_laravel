<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;

class Product extends Model
{
     use SoftDeletes;

    protected $fillable = [
        'category_id',
        'sub_category_id',
        'name',
        'alt_name',
        'image',
        'short_description',
        'long_description',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'rating',
        'status',
        'created_by',
        'updated_by',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function subCategory()
    {
        return $this->belongsTo(Category::class, 'sub_category_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
	
	protected static function booted()
    {
        static::saved(function () {
            Cache::forget('products');
        });

        static::deleted(function () {
            Cache::forget('products');
        });
    }
}
