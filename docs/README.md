---
title: "Tema Four"
type: theme-readme
status: active-local
---

# Tema Four

## Scopo

Tema pubblico (`"type": "pub"` in `theme.json`) con viste Blade e asset frontend.
Gli asset sono compilati con Vite da `resources/css/app.css` e `resources/js/app.js`
in `public_html/themes/Four/`.

## Chi lo usa

La configurazione root imposta `pub_theme = BsItalia`; `config/localhost/xra.php` imposta `pub_theme = Four` per lo sviluppo locale.

## Stato

- Repository: `laraxot/theme_four_fila5` (branch `dev`).
- Nessuna classe PHP, nessun test: PHPStan e Pest non applicabili.
- Testi delle viste in inglese e non tradotti (nessun `lang/` nel tema).
- `screenshot.jpg` è un asset storico del tema; non viene usato come prova di una UI runtime.
- Dipendenze npm datate (Bootstrap 4, Vue 2, Laravel Mix 6): non aggiornare senza un consumatore.

## Confine modello/dominio

Four contiene solo viste e asset. Non definisce modelli né migrazioni. Le viste
che consumano Trade rispettano la base del modulo (`Modules\Trade\Models\BaseModel`)
e non introducono dipendenze dirette da `Illuminate\Database\Eloquent\Model`.
