<?php

namespace App\Models;

use App\Enums\EnquiryReason;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['first_name', 'last_name', 'email', 'phone', 'reason', 'message', 'locale'])]
class ContactMessage extends Model
{
    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'reason' => EnquiryReason::class,
            'read_at' => 'datetime',
        ];
    }
}
