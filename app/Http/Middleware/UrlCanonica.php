<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UrlCanonica
{
    /**
     * Em produção, redireciona com 301 para o esquema do APP_URL e para um dos domínios
     * do site sem www. (ex.: http://www.dominio.pt para https://dominio.pt). Um domínio
     * desconhecido vai para o domínio do APP_URL.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! app()->isProduction()) {
            return $next($request);
        }

        $canonica = parse_url(config('app.url'));
        $esquema = $canonica['scheme'] ?? 'https';
        $host = $this->hostCanonico($request->getHost(), $canonica['host'] ?? $request->getHost());

        if ($request->getScheme() !== $esquema || $request->getHost() !== $host) {
            return redirect()->to($esquema.'://'.$host.$request->getRequestUri(), 301);
        }

        $resposta = $next($request);

        if ($esquema === 'https') {
            $resposta->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        $resposta->headers->set('X-Content-Type-Options', 'nosniff');
        $resposta->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        return $resposta;
    }

    /**
     * O próprio domínio pedido (sem www.) quando ele é um dos domínios do site; senão, o domínio padrão.
     */
    private function hostCanonico(string $hostPedido, string $hostPadrao): string
    {
        $semWww = preg_replace('/^www\./', '', $hostPedido);
        $dominios = [$hostPadrao, ...array_keys(config('site.dominios'))];

        return in_array($semWww, $dominios, true) ? $semWww : $hostPadrao;
    }
}
