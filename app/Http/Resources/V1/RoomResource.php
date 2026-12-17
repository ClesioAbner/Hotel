<?php

namespace App\Http\Resources\V1;

use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

// Formato de um quarto na versão 1 da API.
// Acrescentar campos é seguro. Retirar ou mudar um campo exige uma versão nova (V2).
/** @mixin Room */
class RoomResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'slug' => $this->slug,
            'category' => $this->category,
            'name' => $this->name,
            'tagline' => $this->tagline,
            'description' => $this->description,
            'price' => [
                'from' => $this->price_from,
                'currency' => config('hotel.currency'),
                'label' => $this->priceLabel(),
            ],
            // Características que o hotel ainda não confirmou vêm a null.
            'guests' => $this->guests,
            'size' => $this->size,
            'view' => $this->view,
            'bed' => $this->bed,
            'image' => asset($this->image),
            'gallery' => array_map(asset(...), $this->gallery ?? []),
            'links' => [
                'self' => route('api.v1.rooms.show', $this->resource),
                'page' => route('rooms.show', $this->resource),
            ],
        ];
    }
}
