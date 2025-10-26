<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plopp extends Model
{
    protected $guarded = [];
    protected $casts = [
        'meta' => 'array',
        'expires_at' => 'datetime',
    ];
    
    public function shortDescription(): string
    {
        return strlen($this->description) > 25
            ? substr($this->description, 0, 25) . '...'
            : $this->description ?? "";
    }

    public function scopeActive($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('expires_at')
              ->orWhere('expires_at', '>', now());
        });
    }
}
