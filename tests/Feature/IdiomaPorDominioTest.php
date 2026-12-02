<?php

namespace Tests\Feature;

use App\Support\Site;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class IdiomaPorDominioTest extends TestCase
{
    private const BRASIL = 'https://falarcompsicologo.com.br';

    private const PORTUGAL = 'https://falarcompsicologo.pt';

    /**
     * @return array<string, array{0: string}>
     */
    public static function slugs(): array
    {
        $paginas = require __DIR__.'/../../config/paginas.php';

        return collect(array_keys($paginas))->mapWithKeys(fn (string $slug) => [$slug => [$slug]])->all();
    }

    public function test_dominio_com_br_mostra_o_site_em_portugues_do_brasil(): void
    {
        $this->get(self::BRASIL.'/')
            ->assertOk()
            ->assertSee('<html lang="pt-BR">', false)
            ->assertSee('<meta property="og:locale" content="pt_BR">', false)
            ->assertSee('Você não precisa passar por isso')
            ->assertSee('Autismo e TDAH')
            ->assertDontSee('Não precisa de passar por isto');
    }

    public function test_dominio_pt_mostra_o_site_em_portugues_de_portugal(): void
    {
        $this->get(self::PORTUGAL.'/')
            ->assertOk()
            ->assertSee('<html lang="pt-PT">', false)
            ->assertSee('<meta property="og:locale" content="pt_PT">', false)
            ->assertSee('<meta property="og:locale:alternate" content="pt_BR">', false)
            ->assertSee('Não precisa de passar por isto')
            ->assertSee('Autismo e PHDA')
            ->assertSee('Como faço para marcar uma sessão?')
            ->assertSee('"inLanguage":"pt-PT"', false)
            ->assertSee('Contacto apenas pelo WhatsApp')
            ->assertDontSee('Você não precisa passar por isso');
    }

    public function test_www_do_dominio_pt_tambem_fica_em_portugues_de_portugal(): void
    {
        $this->get('https://www.falarcompsicologo.pt/')
            ->assertOk()
            ->assertSee('<html lang="pt-PT">', false);
    }

    public function test_pagina_de_tdah_usa_o_termo_de_cada_pais(): void
    {
        $this->get(self::BRASIL.'/tdah-phda')
            ->assertOk()
            ->assertSee('TDAH: Transtorno do Déficit de Atenção com Hiperatividade')
            ->assertSee('Escrito e revisado por');

        $this->get(self::PORTUGAL.'/tdah-phda')
            ->assertOk()
            ->assertSee('PHDA: Perturbação de Hiperatividade e Défice de Atenção')
            ->assertSee('Escrito e revisto por')
            ->assertSee('Continue a ler');
    }

    #[DataProvider('slugs')]
    public function test_cada_pagina_tem_versao_de_portugal_com_seo_no_idioma(string $slug): void
    {
        app()->setLocale('pt_PT');
        $pagina = Site::pagina($slug);
        app()->setLocale('pt_BR');

        $this->get(self::PORTUGAL.'/'.$slug)
            ->assertOk()
            ->assertSee('<html lang="pt-PT">', false)
            ->assertSee('<meta name="description" content="'.e($pagina['descricao']).'">', false)
            ->assertSee(e($pagina['h1']), false)
            ->assertSee('<link rel="canonical" href="'.self::PORTUGAL.'/'.$slug.'">', false);
    }

    public function test_politica_de_privacidade_tem_versao_de_cada_pais(): void
    {
        $this->get(self::BRASIL.'/politica-de-privacidade')
            ->assertOk()
            ->assertSee('Seus direitos');

        $this->get(self::PORTUGAL.'/politica-de-privacidade')
            ->assertOk()
            ->assertSee('Os seus direitos')
            ->assertSee('servidor de alojamento');
    }

    public function test_pagina_de_erro_no_dominio_pt_fica_em_portugues_de_portugal(): void
    {
        $this->get(self::PORTUGAL.'/pagina-que-nao-existe')
            ->assertNotFound()
            ->assertSee('O endereço que procurou não existe')
            ->assertSee('Voltar ao início');
    }

    public function test_whatsapp_e_llms_txt_acompanham_o_idioma(): void
    {
        $this->get(self::PORTUGAL.'/llms.txt')
            ->assertOk()
            ->assertSee('## Factos')
            ->assertSee('Contacto e marcação: apenas pelo WhatsApp')
            ->assertSee('Perturbações do neurodesenvolvimento');

        $this->get(self::PORTUGAL.'/')
            ->assertSee(rawurlencode('Olá, Erik! Encontrei o seu site'), false);
    }
}
