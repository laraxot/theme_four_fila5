<?php

use Illuminate\View\View;
use Livewire\Volt\Component;
use Modules\Cms\Http\Middleware\PageSlugMiddleware;
use Modules\Cms\Models\Page;

use function Laravel\Folio\{middleware, name, render};

name('container0');
middleware(PageSlugMiddleware::class);

// Indirizzo senza pagina Cms: 404 vero. Prima rispondeva 200 con una pagina vuota (header e footer soli), che i
// motori di ricerca indicizzano come contenuto duplicato e che a chi la apre non dice niente.
render(function (View $view, string $container0): View {
    abort_unless(Page::query()->where('slug', $container0)->exists(), 404);

    return $view;
});

new class extends Component {
    // ✅ Volt automaticamente lega i parametri della route!
    public string $container0;
    public string $slug0 = '';
    public array $data = [];
};
?>

<x-pub_theme::layouts.main>
    @volt('container0')
    <div>
        <x-page side="content" :slug="$container0" />
    </div>
    @endvolt
</x-pub_theme::layouts.main>
