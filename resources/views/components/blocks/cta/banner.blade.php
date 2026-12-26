{{--
  Blocco invito all'azione del Cms. Prima: blu fisso (#1e40af) con stili inline, fuori dalla palette del sito e
  del pannello. Ora fondo primary scuro, lo stesso verde del marchio, uguale in chiaro e in scuro.
--}}
<section class="bg-primary-900 px-5 py-20 text-center text-white sm:px-8 dark:bg-primary-950" @isset($anchor) id="{{ $anchor }}" @endisset>
    <div class="mx-auto max-w-3xl">
        @isset($title)
            <h2 class="text-balance text-3xl font-bold tracking-tight">{{ $title }}</h2>
        @endisset

        @isset($description)
            <p class="mx-auto mt-4 max-w-2xl text-pretty text-lg leading-8 text-primary-100">{{ $description }}</p>
        @endisset

        @if (isset($cta_primary) || isset($cta_secondary))
            <div class="mt-10 flex flex-wrap items-center justify-center gap-3">
                @isset($cta_primary)
                    <a href="{{ $cta_primary['url'] ?? '#' }}" class="inline-flex min-h-12 items-center rounded-full bg-white px-6 text-sm font-semibold text-primary-900 transition-colors hover:bg-primary-50 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                        {{ $cta_primary['label'] ?? __('Get started') }}
                    </a>
                @endisset
                @isset($cta_secondary)
                    <a href="{{ $cta_secondary['url'] ?? '#' }}" class="inline-flex min-h-12 items-center rounded-full px-6 text-sm font-semibold text-white ring-1 ring-white/40 ring-inset transition-colors hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                        {{ $cta_secondary['label'] ?? __('Learn more') }}
                    </a>
                @endisset
            </div>
        @endif
    </div>
</section>
