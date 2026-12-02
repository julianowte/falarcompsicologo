@php
    $url = route('privacidade');
    $grafo = [
        [
            '@type' => 'WebPage',
            '@id' => $url.'#pagina',
            'url' => $url,
            'name' => 'Política de privacidade',
            'inLanguage' => 'pt-PT',
            'isPartOf' => ['@id' => url('/').'#website'],
            'dateModified' => config('site.atualizado_em'),
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Início', 'item' => route('inicio')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Política de privacidade', 'item' => $url],
            ],
        ],
    ];
@endphp

<x-layouts.site
    titulo="Política de privacidade | Falar com Psicólogo"
    descricao="Como o site Falar com Psicólogo trata os seus dados: não há formulários nem registo, e o contacto com o psicólogo Erik acontece apenas pelo WhatsApp."
    :canonica="$url"
    :grafo="$grafo"
>
    <article class="secao">
        <div class="conteudo max-w-3xl">
            <nav aria-label="Trilha" class="text-sm text-texto-suave">
                <a href="{{ route('inicio') }}" class="hover:text-salvia-escuro">Início</a>
                <span aria-hidden="true"> / </span>
                <span aria-current="page">Política de privacidade</span>
            </nav>

            <h1 class="mt-6 font-display text-[34px] leading-10 font-medium sm:text-[40px] sm:leading-[48px]">Política de privacidade</h1>
            <p class="mt-4 text-sm text-texto-suave">Atualizada em {{ \Illuminate\Support\Carbon::parse(config('site.atualizado_em'))->format('d/m/Y') }}</p>

            <div class="texto-legal">
                <p>O sigilo é a base do trabalho do psicólogo, e isso vale também para este site. Aqui explicamos, de forma simples, que dados são tratados e como, de acordo com o Regulamento Geral sobre a Proteção de Dados (RGPD), em Portugal, e com a Lei Geral de Proteção de Dados (LGPD, Lei n.º 13.709/2018), no Brasil.</p>

                <h2>Quem é o responsável</h2>
                <p>Psicólogo {{ config('site.psicologo.nome_completo') }}, {{ config('site.psicologo.registro') }}, responsável pelo site {{ config('site.nome') }}.</p>

                <h2>Que dados o site recolhe</h2>
                <p>Este site não tem formulários, registo nem área de acesso reservado. Não pede nome, e-mail, telefone nem qualquer informação sobre a sua saúde.</p>
                <p>Como qualquer site, o servidor de alojamento regista dados técnicos de acesso (como o endereço IP, a data e hora e o navegador utilizado), por motivos de segurança e para manter o site a funcionar.</p>

                <h2>Contacto pelo WhatsApp</h2>
                <p>Ao clicar em "Conversar no WhatsApp", sai do site e abre uma conversa na aplicação WhatsApp, da Meta. A partir daí, aplicam-se também os termos e a política de privacidade do WhatsApp.</p>
                <p>As mensagens trocadas são usadas apenas para marcar e conduzir o acompanhamento, e são tratadas com o mesmo sigilo exigido pelo Código Deontológico da Ordem dos Psicólogos Portugueses.</p>

                <h2>Cookies</h2>
                <p>O site usa apenas os cookies técnicos necessários ao seu funcionamento. Não usamos cookies de publicidade.</p>

                <h2>Os seus direitos</h2>
                <p>Pode pedir, a qualquer momento, o acesso, a retificação ou o apagamento dos seus dados pessoais. Basta enviar o pedido pelo WhatsApp.</p>
                <ul>
                    <li><a href="{{ \App\Support\Site::whatsappUrl() }}" target="_blank" rel="noopener">Falar pelo WhatsApp</a></li>
                </ul>
            </div>
        </div>
    </article>
</x-layouts.site>
