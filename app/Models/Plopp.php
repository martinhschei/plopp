<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plopp extends Model
{
    protected $guarded = [];
    protected $casts = [
        'file_paths' => 'array',
        'expires_at' => 'datetime',
    ];

    public function shortDescription(): string
    {
        return strlen($this->text) > 25
            ? substr($this->text, 0, 25) . '...'
            : $this->text ?? "";
    }

    public function scopeActive($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('expires_at')
              ->orWhere('expires_at', '>', now());
        });
    }
}
