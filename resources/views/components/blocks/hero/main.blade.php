{{--
  Blocco hero del Cms. Prima: stili inline con colori fissi, niente tema scuro e sempre un <h1>, che su una pagina
  con un'intestazione propria (la home) diventava il secondo h1. Ora colori dai token del tema (primary = colore del
  pannello) e livello del titolo scelto dai dati del blocco: `heading_level` (h1 di default, h2 sotto un'altra
  intestazione).
--}}
@php
    $tag = in_array($heading_level ?? 'h1', ['h1', 'h2'], true) ? ($heading_level ?? 'h1') : 'h1';
@endphp
<section class="bg-white px-5 py-20 text-center sm:px-8 sm:py-24 dark:bg-gray-900" @isset($anchor) id="{{ $anchor }}" @endisset>
    <div class="mx-auto max-w-3xl">
        @isset($title)
            <{{ $tag }} class="text-balance text-3xl font-bold tracking-tight text-gray-950 sm:text-5xl dark:text-white">{{ $title }}</{{ $tag }}>
        @endisset

        @isset($subtitle)
            <p class="mt-4 text-balance text-lg font-medium text-primary-800 sm:text-xl dark:text-primary-300">{{ $subtitle }}</p>
        @endisset

        @isset($description)
            <p class="mx-auto mt-6 max-w-2xl text-pretty text-base leading-7 text-gray-600 sm:text-lg sm:leading-8 dark:text-gray-300">{{ $description }}</p>
        @endisset

        @if (isset($cta_primary) || isset($cta_secondary))
            <div class="mt-10 flex flex-wrap items-center justify-center gap-3">
                @isset($cta_primary)
                    <a href="{{ $cta_primary['url'] ?? '#' }}" class="inline-flex min-h-12 items-center rounded-full bg-primary-700 px-6 text-sm font-semibold text-white transition-colors hover:bg-primary-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-700 dark:bg-primary-500 dark:text-gray-950 dark:hover:bg-primary-400">
                        {{ $cta_primary['label'] ?? __('Get started') }}
                    </a>
                @endisset
                @isset($cta_secondary)
                    <a href="{{ $cta_secondary['url'] ?? '#' }}" class="inline-flex min-h-12 items-center rounded-full px-6 text-sm font-semibold text-gray-900 ring-1 ring-gray-300 ring-inset transition-colors hover:bg-gray-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-700 dark:text-white dark:ring-white/20 dark:hover:bg-white/5">
                        {{ $cta_secondary['label'] ?? __('Learn more') }}
                    </a>
                @endisset
            </div>
        @endif
    </div>
</section>
