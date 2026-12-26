<?php

declare(strict_types=1);

?>
{{--
  Cookie policy nel layout del tema. La pagina del modulo Gdpr (stesso indirizzo) restava coperta dalla catch-all
  [container0] del tema, che la rendeva vuota: il link "Maggiori informazioni" del banner portava a una pagina
  bianca. E' una cartella con index (come auth/) e non un file cookie-policy.blade.php: Folio prova la cartella
  jolly [container0] prima dei file con nome, e il file non verrebbe mai raggiunto. Il contenuto e' quello del modulo (inventario reale dei cookie), qui si sceglie solo il guscio.
--}}
<x-pub_theme::layouts.main :title="__('cookie-consent::texts.policy_title')" :description="__('cookie-consent::texts.policy_intro')">
    @include('gdpr::partials.cookie-policy')
</x-pub_theme::layouts.main>
