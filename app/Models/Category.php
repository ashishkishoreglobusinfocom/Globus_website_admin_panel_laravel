<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes;

	protected $fillable = ['name', 'slug','parent_id', 'created_by', 'updated_by'];


	 // Parent category
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Sub categories
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function pages()
    {
        return $this->hasMany(Page::class);
    }
	
	public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
	
	 // Sirf main categories
    public function scopeParent($query)
    {
        return $query->whereNull('parent_id');
    }

    // Sirf subcategories
    public function scopeChildren($query)
    {
        return $query->whereNotNull('parent_id');
    }
}
