<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable(['name', 'email', 'locale'])]
class NewsletterSubscriber extends Model
{
    // Cada email fica inscrito uma só vez. Se já existir, atualiza o nome e o idioma.
    /** @param array{name: string, email: string, locale: string} $data */
    public static function subscribe(array $data): self
    {
        return self::updateOrCreate(
            ['email' => Str::lower($data['email'])],
            ['name' => $data['name'], 'locale' => $data['locale']],
        );
    }
}
