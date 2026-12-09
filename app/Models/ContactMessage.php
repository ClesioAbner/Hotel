<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    protected $fillable = ['first_name', 'last_name', 'email', 'phone', 'reason', 'message', 'locale'];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }
}
