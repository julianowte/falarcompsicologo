<?php

namespace App\Support;

use Illuminate\Support\Collection;

class Site
{
    /**
     * Campos de config/paginas.php que têm versão por idioma em lang/pt_PT.json.
     */
    private const CAMPOS_TRADUZIDOS_DA_PAGINA = ['menu', 'titulo', 'h1', 'descricao', 'resumo'];

    /**
     * Páginas de conteúdo (config/paginas.php) com os textos no idioma atual.
     *
     * @return Collection<string, array<string, mixed>>
     */
    public static function paginas(): Collection
    {
        return collect(config('paginas'))->map(fn (array $pagina) => self::traduzirPagina($pagina));
    }

    /**
     * Uma página de conteúdo com os textos no idioma atual.
     *
     * @return array<string, mixed>
     */
    public static function pagina(string $slug): array
    {
        return self::traduzirPagina(config('paginas.'.$slug));
    }

    /**
     * Idioma atual no formato de HTML e schema.org (ex.: "pt-BR").
     */
    public static function idiomaHtml(): string
    {
        return str_replace('_', '-', app()->getLocale());
    }

    /**
     * Link do WhatsApp com a mensagem inicial já preenchida.
     */
    public static function whatsappUrl(): string
    {
        return 'https://wa.me/'.config('site.whatsapp.numero').'?text='.rawurlencode(__(config('site.whatsapp.mensagem')));
    }

    /**
     * Cidade e estado para exibição, por exemplo "Uberlândia-MG".
     */
    public static function localidade(): string
    {
        return collect([config('site.cidade'), config('site.estado')])->filter()->implode('-');
    }

    /**
     * Dados estruturados (schema.org) compartilhados por todas as páginas.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function grafoBase(): array
    {
        $url = url('/');
        $psicologo = config('site.psicologo');

        $servico = [
            '@type' => 'ProfessionalService',
            '@id' => $url.'#consultorio',
            'name' => config('site.nome').' · Psicólogo '.$psicologo['nome'],
            'description' => __(config('site.descricao')),
            'url' => $url,
            'logo' => asset('android-icon-512x512.png'),
            'image' => asset('android-icon-512x512.png'),
            'priceRange' => 'Consulte pelo WhatsApp',
            'areaServed' => collect(config('site.paises'))->map(fn (array $pais) => ['@type' => 'Country', 'name' => $pais['nome']])->all(),
            'availableLanguage' => ['pt-PT', 'pt-BR'],
            'founder' => ['@id' => $url.'#psicologo'],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'contactType' => 'agendamento',
                'url' => self::whatsappUrl(),
                'telephone' => '+'.config('site.whatsapp.numero'),
                'availableLanguage' => ['pt-PT', 'pt-BR'],
                'areaServed' => collect(config('site.paises'))->pluck('codigo')->all(),
            ],
            'knowsAbout' => self::areas(),
            'serviceType' => ['Psicoterapia', 'Terapia Cognitivo-Comportamental', 'Avaliação neuropsicológica', 'Intervenção no neurodesenvolvimento', 'Terapia online em português'],
        ];

        if (self::localidade() !== '') {
            $servico['address'] = [
                '@type' => 'PostalAddress',
                'addressLocality' => config('site.cidade'),
                'addressRegion' => config('site.estado'),
                'addressCountry' => 'BR',
            ];
        }

        return [
            [
                '@type' => 'WebSite',
                '@id' => $url.'#website',
                'url' => $url,
                'name' => config('site.nome'),
                'inLanguage' => self::idiomaHtml(),
                'publisher' => ['@id' => $url.'#consultorio'],
            ],
            $servico,
            [
                '@type' => 'Person',
                '@id' => $url.'#psicologo',
                'name' => $psicologo['nome_completo'],
                'alternateName' => $psicologo['nome_publico'],
                'jobTitle' => $psicologo['titulo'],
                'image' => asset('assets/fotos/erik-dos-santos-felizardo-800.jpg'),
                'url' => route('paginas.quem-e-erik-felizardo-psicologo-em-portugal-e-brasil'),
                'worksFor' => ['@id' => $url.'#consultorio'],
                'knowsAbout' => self::areas(),
                'knowsLanguage' => ['pt-PT', 'pt-BR'],
                'memberOf' => [
                    '@type' => 'Organization',
                    'name' => $psicologo['registro_entidade'],
                    'url' => $psicologo['registro_url'],
                ],
                'alumniOf' => collect($psicologo['formacao'])->map(fn (array $formacao) => [
                    '@type' => 'CollegeOrUniversity',
                    'name' => $formacao['instituicao'],
                    'address' => ['@type' => 'PostalAddress', 'addressCountry' => $formacao['pais']],
                ])->all(),
                'hasCredential' => [
                    [
                        '@type' => 'EducationalOccupationalCredential',
                        'credentialCategory' => 'Cédula profissional',
                        'name' => $psicologo['registro'],
                        'recognizedBy' => [
                            '@type' => 'Organization',
                            'name' => $psicologo['registro_entidade'],
                            'url' => $psicologo['registro_url'],
                        ],
                    ],
                    ...collect($psicologo['formacao'])->map(fn (array $formacao) => [
                        '@type' => 'EducationalOccupationalCredential',
                        'credentialCategory' => 'degree',
                        'name' => __($formacao['curso']),
                        'recognizedBy' => ['@type' => 'CollegeOrUniversity', 'name' => $formacao['instituicao']],
                    ])->all(),
                ],
            ],
        ];
    }

    /**
     * Áreas de atuação do psicólogo no idioma atual.
     *
     * @return array<int, string>
     */
    public static function areas(): array
    {
        return array_map(fn (string $area) => __($area), config('site.psicologo.areas'));
    }

    /**
     * @param  array<string, mixed>  $pagina
     * @return array<string, mixed>
     */
    private static function traduzirPagina(array $pagina): array
    {
        foreach (self::CAMPOS_TRADUZIDOS_DA_PAGINA as $campo) {
            $pagina[$campo] = __($pagina[$campo]);
        }

        return $pagina;
    }
}
