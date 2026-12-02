@php
    $psicologo = config('site.psicologo');
    $titulo = mb_strtolower($psicologo['titulo']);
@endphp
# {{ config('site.nome') }} · {{ $psicologo['nome_publico'] }}, {{ $psicologo['titulo'] }}

> {{ __(config('site.descricao')) }}

{{ config('site.nome') }} é o site de {{ $psicologo['nome_completo'] }} ({{ $psicologo['nome_publico'] }}), {{ $titulo }}, membro efetivo da {{ $psicologo['registro_entidade'] }} ({{ $psicologo['registro'] }}). {{ __('Acompanha pessoas de diferentes idades que vivem em Portugal e no Brasil, e também brasileiros e portugueses no exterior, em português.') }} {{ __('O contato e o agendamento acontecem somente pelo WhatsApp.') }}

## {{ __('Fatos') }}

- Profissional: {{ $psicologo['nome_completo'] }} ({{ $psicologo['nome_publico'] }}), {{ $titulo }}
- {{ __('Registro') }}: {{ $psicologo['registro'] }} ({{ $psicologo['registro_entidade'] }}), membro efetivo
@foreach ($psicologo['formacao'] as $formacao)
- Formação: {{ __($formacao['curso']) }}, {{ $formacao['instituicao'] }} ({{ $formacao['pais'] }})
@endforeach
- Abordagem principal: Terapia Cognitivo-Comportamental (TCC)
- Áreas: {{ implode(', ', \App\Support\Site::areas()) }}
- Público: pessoas de diferentes idades, incluindo crianças, adolescentes e adultos
- {{ __('Países atendidos: Portugal e Brasil (e brasileiros e portugueses no exterior)') }}
- {{ __('Modalidades: online (videochamada), consultório, domiciliar e escola') }}
- Fuso horário: sessões combinadas no horário de Lisboa ou de Brasília
- Valores: em euros ou em reais, informados pelo WhatsApp
- Duração da sessão: cerca de 50 minutos
- {{ __('Contato e agendamento: somente pelo WhatsApp') }} ({{ $whatsappUrl }})
- Site: {{ route('inicio') }}
- {{ __('Idioma desta versão') }}: {{ \App\Support\Site::idiomaHtml() }}

## Páginas

- [Início]({{ route('inicio') }}): apresentação, temas, como funciona e dúvidas frequentes
@foreach (\App\Support\Site::paginas() as $slug => $pagina)
- [{{ $pagina['menu'] }}]({{ route('paginas.'.$slug) }}): {{ $pagina['descricao'] }}
@endforeach
- [Política de privacidade]({{ route('privacidade') }})

## {{ __('Como começar') }}

@foreach (config('site.etapas') as $etapa)
{{ $loop->iteration }}. {{ __($etapa['titulo']) }}: {{ __($etapa['texto']) }}
@endforeach

## Dúvidas frequentes

@foreach (config('site.duvidas') as $duvida)
### {{ __($duvida['pergunta']) }}

{{ __($duvida['resposta']) }}

@endforeach
