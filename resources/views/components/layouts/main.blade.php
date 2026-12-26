{{--
  Layout unico del sito pubblico: `guest` e `base` lo richiamano (prima erano tre copie quasi identiche).
  Il nome del sito viene dal metatag del tenant (lo stesso che usa il pannello), non da APP_NAME: con il default
  di Laravel l'intestazione, il titolo della scheda e il footer dicevano "Laravel".
--}}
@props([
    'title' => null,
    'description' => null,
    'keywords' => null,
    'og_image' => null,
    'canonical' => null,
])
@php
    $brand = (string) rescue(static fn (): string => \Modules\Xot\Datas\MetatagData::make()->getBrandName(), '', false);
    $brand = $brand !== '' ? $brand : (string) config('app.name');
    // "Pagina | Sito", senza ripetere il nome se il titolo lo contiene gia'.
    $pageTitle = filled($title) ? (string) $title : $brand;
    $pageTitle = str_contains($pageTitle, $brand) ? $pageTitle : $pageTitle.' | '.$brand;
    $siteDescription = (string) config('xra.description');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $pageTitle }}</title>
    @if (filled($description))
        <meta name="description" content="{{ $description }}">
        <meta property="og:description" content="{{ $description }}">
    @endif
    @if (filled($keywords))
        <meta name="keywords" content="{{ $keywords }}">
    @endif
    @if (filled($og_image))
        <meta property="og:image" content="{{ $og_image }}">
    @endif
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:site_name" content="{{ $brand }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ request()->url() }}">
    <link rel="canonical" href="{{ filled($canonical) ? $canonical : request()->url() }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

    <x-pub_theme::theme-init />
    @livewireStyles
    @filamentStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'], 'themes/Four')
    @stack('styles')
</head>
<body class="flex min-h-full flex-col bg-gray-50 font-sans text-gray-900 antialiased dark:bg-gray-950 dark:text-gray-100">
    {{-- Sempre fisso e fuori schermo finche' non riceve il fuoco: nessun cambio di misura, nessun salto. --}}
    <a href="#main-content" class="fixed top-3 left-3 z-50 -translate-y-24 rounded-md bg-primary-700 px-4 py-2 font-medium text-white transition-transform focus:translate-y-0 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-700 motion-reduce:transition-none">
        {{ __('Skip to main content') }}
    </a>

    <header>
        <x-pub_theme::navigation :brand="$brand" />
    </header>

    <main id="main-content" class="flex-1">
        {{ $slot }}
    </main>

    <footer class="mt-auto bg-gray-900 py-10 text-gray-300 dark:border-t dark:border-white/10 dark:bg-gray-950">
        @isset($footer)
            {{ $footer }}
        @else
            {{-- Niente contatti finti: descrizione e contatti arrivano dalla config del tenant (xra.description,
                 xra.contact_email); se mancano la colonna non compare. --}}
            <div class="mx-auto max-w-7xl px-5 sm:px-8">
                <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                    <div>
                        <p class="text-lg font-semibold text-white">{{ $brand }}</p>
                        @if ($siteDescription !== '')
                            {{-- La frase della config fa da chiave JSON: lang/<lingua>.json dell'app la traduce. --}}
                            <p class="mt-3 max-w-sm text-sm leading-6 text-pretty">{{ __($siteDescription) }}</p>
                        @endif
                    </div>

                    <nav aria-label="{{ __('Footer') }}">
                        <ul class="space-y-1 text-sm">
                            <li><a href="{{ route('home') }}" class="inline-flex min-h-8 items-center hover:text-white">{{ __('Home') }}</a></li>
                            @if (filled(config('xra.login_url')))
                                <li><a href="{{ config('xra.login_url') }}" class="inline-flex min-h-8 items-center hover:text-white">{{ __('Log in') }}</a></li>
                            @endif
                            <li><a href="{{ url('/'.app()->getLocale().'/cookie-policy') }}" class="inline-flex min-h-8 items-center hover:text-white">{{ __('Cookie policy') }}</a></li>
                        </ul>
                    </nav>

                    @if (filled(config('xra.contact_email')))
                        <p class="text-sm"><a href="mailto:{{ config('xra.contact_email') }}" class="hover:text-white">{{ config('xra.contact_email') }}</a></p>
                    @endif
                </div>

                <p class="mt-8 border-t border-white/10 pt-8 text-center text-sm">&copy; {{ date('Y') }} {{ $brand }}. {{ __('All rights reserved.') }}</p>
            </div>
        @endisset
    </footer>

    @filamentScripts(withCore: true)
    @stack('scripts')
    {{-- Alpine arriva da Livewire (auto-iniettato nelle pagine con un componente Livewire/Volt): non caricarne un
         secondo da CDN, toglie $persist. --}}
    @stack('custom-scripts')
</body>
</html>
