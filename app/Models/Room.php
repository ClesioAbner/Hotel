<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasTranslations;

    protected $guarded = [];

    protected array $translatable = ['name', 'tagline', 'description', 'guests', 'view', 'bed'];

    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'amenities' => 'array', // keys, labels in lang/*/site.php → amenities.items
            'price_from' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopeOrdered(Builder $query): void
    {
        $query->orderBy('sort_order');
    }
}
