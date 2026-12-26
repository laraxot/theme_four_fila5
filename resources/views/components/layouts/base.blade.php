{{-- Alias storico del layout unico `main`: stessa pagina, stessi parametri (prima era una sua copia). --}}
@props([
    'title' => null,
    'description' => null,
    'keywords' => null,
    'og_image' => null,
    'canonical' => null,
])
<x-pub_theme::layouts.main :title="$title" :description="$description" :keywords="$keywords" :og_image="$og_image" :canonical="$canonical">
    @isset($footer)
        <x-slot:footer>{{ $footer }}</x-slot:footer>
    @endisset

    {{ $slot }}
</x-pub_theme::layouts.main>
