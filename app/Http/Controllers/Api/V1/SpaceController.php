<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\SpaceResource;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class SpaceController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        // Os espaços estão em config/hotel.php, com a chave (lagoon, garden…) fora de cada um.
        $spaces = collect(config('hotel.spaces'))->map(fn(array $space, string $key) => ['key' => $key, ...$space]);

        return SpaceResource::collection($spaces->values());
    }
}
