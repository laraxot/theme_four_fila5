{{--
  Marchio del sito pubblico: logo e nome dal metatag del tenant, gli stessi del pannello (prima solo
  config('app.name'), che con il default di Laravel scriveva "Laravel").
--}}
@props(['brand' => null])
@php
    $metatag = rescue(static fn (): ?\Modules\Xot\Datas\MetatagData => \Modules\Xot\Datas\MetatagData::make(), null, false);
    $name = filled($brand) ? (string) $brand : ($metatag?->getBrandName() ?: (string) config('app.name'));
    $logo = (string) rescue(static fn (): string => $metatag?->getBrandLogo() ?? '', '', false);
    $logoDark = (string) rescue(static fn (): string => $metatag?->getDarkModeBrandLogo() ?? '', '', false);
@endphp
{{-- Il logo del metatag e' un marchio completo (icona e nome, come nel pannello): se c'e' si mostra solo quello, con
     il nome come testo alternativo; senza logo resta il nome scritto. --}}
<span {{ $attributes->class(['inline-flex items-center text-lg font-bold tracking-tight text-gray-900 dark:text-white']) }}>
    @if ($logo !== '')
        <img src="{{ $logo }}" alt="{{ $name }}" @class(['h-8 w-auto', 'dark:hidden' => $logoDark !== ''])>
        @if ($logoDark !== '')
            <img src="{{ $logoDark }}" alt="{{ $name }}" class="hidden h-8 w-auto dark:block">
        @endif
    @else
        {{ $name }}
    @endif
</span>
