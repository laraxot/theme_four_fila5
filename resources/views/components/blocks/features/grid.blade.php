{{--
  Blocco "caratteristiche" del Cms. Prima: tre riquadri uguali con stili inline, colori fissi, niente tema scuro e
  "Scopri di più →" scritto in italiano nel codice. Ora un elenco su una griglia con un filetto sopra ogni voce: i
  passi si leggono in fila, senza scatole dentro la pagina. `anchor` resta l'ancora dei link "Come funziona".
--}}
<section @isset($anchor) id="{{ $anchor }}" @endisset class="scroll-mt-20 bg-gray-50 px-5 py-20 sm:px-8 dark:bg-gray-950">
    <div class="mx-auto max-w-6xl">
        @isset($title)
            <h2 class="text-balance text-center text-3xl font-bold tracking-tight text-gray-950 dark:text-white">{{ $title }}</h2>
        @endisset

        @isset($description)
            <p class="mx-auto mt-4 max-w-2xl text-pretty text-center text-lg text-gray-600 dark:text-gray-300">{{ $description }}</p>
        @endisset

        @if (isset($features) && is_array($features))
            <ul @class([
                'mt-14 grid gap-x-10 gap-y-12',
                'md:grid-cols-2' => count($features) === 2,
                'md:grid-cols-3' => count($features) >= 3,
            ])>
                @foreach ($features as $feature)
                    <li class="border-t-2 border-primary-600 pt-6 dark:border-primary-400">
                        @isset($feature['title'])
                            <h3 class="text-lg font-semibold text-gray-950 dark:text-white">{{ $feature['title'] }}</h3>
                        @endisset
                        @isset($feature['description'])
                            <p class="mt-3 text-pretty leading-7 text-gray-600 dark:text-gray-300">{{ $feature['description'] }}</p>
                        @endisset
                        @isset($feature['url'])
                            <a href="{{ $feature['url'] }}" class="mt-4 inline-flex min-h-10 items-center font-semibold text-primary-800 underline-offset-4 hover:underline dark:text-primary-300">{{ __('Learn more') }}<span class="sr-only">: {{ $feature['title'] ?? '' }}</span></a>
                        @endisset
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</section>
