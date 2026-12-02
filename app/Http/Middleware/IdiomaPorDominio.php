<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IdiomaPorDominio
{
    /**
     * Define o idioma pelo domínio acessado (ex.: falarcompsicologo.pt em pt_PT).
     * Domínios fora de config('site.dominios') ficam no idioma padrão do APP_LOCALE (pt_BR).
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $dominio = preg_replace('/^www\./', '', $request->getHost());
        $idioma = config('site.dominios')[$dominio] ?? null;

        if ($idioma !== null) {
            app()->setLocale(str_replace('-', '_', $idioma));
        }

        return $next($request);
    }
}
