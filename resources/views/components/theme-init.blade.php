{{-- Applica il tema prima del primo disegno (niente lampo bianco). Usa la stessa chiave di Filament
     (`filament:theme:mode`: light | dark | system) cosi' sito pubblico e pannelli /admin condividono la scelta e lo
     store `theme` di Filament (dark-mode.js, caricato da @filamentScripts) non toglie la classe `dark` che mettiamo qui.
     Senza scelta salvata (o con localStorage bloccato) segue il sistema; `--default-theme-mode` dice la stessa cosa a Filament. Imposta `dark` (varianti
     Tailwind) e `data-theme` (componenti daisyUI). Il pulsante e' Modules/UI `light-dark-switch`. --}}
<script>
    (function () {
        var root = document.documentElement;
        var mode = null;
        try { mode = localStorage.getItem('filament:theme:mode'); } catch (e) {}
        root.style.setProperty('--default-theme-mode', 'system');
        var dark = mode === 'dark' || (mode !== 'light' && matchMedia('(prefers-color-scheme: dark)').matches);
        root.classList.toggle('dark', dark);
        root.dataset.theme = dark ? 'dark' : 'light';
    })();
</script>
