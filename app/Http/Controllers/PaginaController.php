<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PaginaController extends Controller
{
    /**
     * Página de texto longo, com uma versão por idioma em resources/views/{pt_BR|pt_PT}/.
     * A rota informa a view (ex.: "paginas.ansiedade") e, nas páginas de conteúdo, o slug.
     */
    public function __invoke(string $view, ?string $slug = null): View
    {
        return view(app()->getLocale().'.'.$view, ['slug' => $slug]);
    }
}
