<?php

namespace App\Enums;

// Motivos de contacto que o visitante pode escolher no formulário.
enum EnquiryReason: string
{
    case General = 'general';
    case Room = 'room';
    case Lagoon = 'lagoon';
    case Events = 'events';

    // Texto do motivo no idioma da página.
    public function label(): string
    {
        return __("contact.reasons.{$this->value}");
    }

    // Endereço do formulário de contacto, já com este motivo escolhido.
    public function contactUrl(): string
    {
        return route('contact', ['reason' => $this->value]) . '#contactform';
    }
}
