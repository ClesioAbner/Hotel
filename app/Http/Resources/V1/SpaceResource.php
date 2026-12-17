<?php

namespace App\Http\Resources\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

// Formato de um espaço do hotel (lagoa, jardim…) na versão 1 da API.
class SpaceResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        $key = $this->resource['key'];

        return [
            'key' => $key,
            'title' => __("spaces.items.{$key}.title"),
            'subtitle' => __("spaces.items.{$key}.subtitle"),
            'text' => __("spaces.items.{$key}.text"),
            'uses' => __("spaces.items.{$key}.uses"),
            'image' => asset($this->resource['image']),
            'links' => [
                'page' => route('spaces') . "#{$key}",
            ],
        ];
    }
}
