<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupportRequest extends Model
{
	protected $fillable = [
        'name',
        'phone',
        'email',
        'product_details',
        'address',
        'message',
        'status',
        'ip_address',
        'source',
        'created_by',
    ];

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'new'         => 'danger',
            'in-progress' => 'warning',
            'resolved'    => 'success',
            default       => 'secondary',
        };
    }
}
