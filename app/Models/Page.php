<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;




class Page extends Model
{
    use SoftDeletes;
	protected $fillable = [
        'category_id',
        'page_heading',
        'page_content',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'banner',
        'slug',
        'status',
		'created_by',
		'updated_by',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
	
	 public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
