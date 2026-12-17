<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Support\Price;
use Illuminate\Database\Eloquent\Attributes\RouteKey;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Attributes\Unguarded;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

// Os quartos só são escritos pelo HotelSeeder, nunca por visitantes; daí o Unguarded.
#[RouteKey('slug')]
#[Unguarded]
class Room extends Model
{
    use HasTranslations;

    /** @var list<string> */
    protected array $translatable = ['name', 'tagline', 'description', 'guests', 'view', 'bed'];

    // Preço pronto a mostrar, por exemplo "desde 4 000 MT".
    public function priceLabel(): string
    {
        return Price::from($this->price_from);
    }

    // Características do quarto, com o nome do ícone de cada uma.
    // As que o hotel ainda não confirmou ficam de fora.
    /** @return array<string, string> */
    public function facts(): array
    {
        return array_filter([
            'user' => $this->guests,
            'area' => $this->size,
            'view' => $this->view,
            'bed' => $this->bed,
        ]);
    }

    // Permite escrever Room::ordered(): a ordem definida em database/data/rooms.php.
    #[Scope]
    protected function ordered(Builder $query): void
    {
        $query->orderBy('sort_order');
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'amenities' => 'array',
            'price_from' => 'integer',
        ];
    }
}
