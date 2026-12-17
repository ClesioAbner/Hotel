<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

// Cabeçalhos que dizem ao navegador o que o site pode e não pode fazer.
class AddSecurityHeaders
{
    private const array HEADERS = [
        // O navegador respeita o tipo de cada ficheiro e não tenta adivinhar.
        'X-Content-Type-Options' => 'nosniff',
        // Nenhum outro site pode mostrar este dentro de uma moldura, para enganar o visitante.
        'X-Frame-Options' => 'DENY',
        'Cross-Origin-Opener-Policy' => 'same-origin',
        // Os outros sites só ficam a saber o domínio de onde veio o visitante, não a página.
        'Referrer-Policy' => 'strict-origin-when-cross-origin',
        // O site não usa nada disto, por isso ninguém o pode pedir.
        'Permissions-Policy' => 'camera=(), microphone=(), geolocation=(), payment=(), usb=()',
    ];

    public function handle(Request $request, Closure $next): Response
    {
        // Código diferente em cada pedido, que só os nossos <script> e <style> têm.
        $nonce = Vite::useCspNonce();

        $response = $next($request);
        $response->headers->add(self::HEADERS);

        // Não revela a versão do PHP.
        if (!headers_sent()) {
            header_remove('X-Powered-By');
        }

        if ($this->canRestrictContent($response)) {
            $response->headers->set('Content-Security-Policy', $this->contentSecurityPolicy($nonce));
        }

        // Depois da primeira visita segura, o navegador usa sempre HTTPS durante um ano.
        if ($request->isSecure() && app()->isProduction()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000');
        }

        return $response;
    }

    // Defesa contra XSS: mesmo que alguém consiga injetar um script na página, o navegador não o executa.
    private function contentSecurityPolicy(string $nonce): string
    {
        return implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'nonce-{$nonce}'",
            "style-src 'self' 'nonce-{$nonce}'",
            "img-src 'self' data:",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'none'",
        ]);
    }

    // Em desenvolvimento, o "npm run dev" e a página de erros do Laravel precisam de scripts de fora.
    private function canRestrictContent(Response $response): bool
    {
        return !Vite::isRunningHot() && !(config('app.debug') && $response->isServerError());
    }
}
