---
title: "Audit UI/UX del sito pubblico (tema Four) con impeccable, taste-skill e ui-ux-pro-max"
status: done
date: 2026-12-26
theme: Four
issue: laraxot/module_trade_fila5#235
related:
  - 0001-home-it-gap-closure.story.md
  - 0002-theme-switch-dark-mode.story.md
  - theme-four-header-ux.story.md
qmd: "bmad story tema four audit ui ux home login registrazione cookie policy soft 404 container0 folio marchio metatag laravel primary tema scuro blocchi cms hero features cta layout unico overflow telefono"
---

# Audit UI/UX del sito pubblico (tema Four)

## Claim

Claude, 2026-12-26 pomeriggio. File del tema: layout, navigazione, marchio, blocchi Cms hero/features/cta, home,
login, registrazione, `[container0]`, nuova pagina `cookie-policy/`, `resources/css/app.css`, build in `public/`.
Fuori dal tema: modulo Gdpr (`partials/cookie-policy`, colori del widget di registrazione), radice (pagina Cms 1,
traduzioni JSON).

## Fatti misurati (prima), su installazione locale con Playwright e `impeccable detect`

- Login pubblico senza pulsante Accedi (CSS del repo fermo al 7 dicembre).
- `/it/cookie-policy` (link del banner) pagina vuota: Folio prova la cartella jolly `[container0]` prima dei file
  con nome e prima delle pagine dei moduli; ogni indirizzo inesistente rispondeva 200 vuoto.
- 390 px: intestazione 11 px fuori schermo in italiano.
- Tema scuro: blocchi Cms bianchi o blu (stili inline), registrazione illeggibile a sinistra.
- Nome del sito "Laravel" ovunque (APP_NAME); quattro accenti diversi; due h1 e due "come funziona" in home.
- Rilevatore impeccable: 25 segnalazioni su 4 pagine.

## Fatto

- [x] Layout unico `main` (guest e base lo richiamano), marchio dal metatag (logo e nome come il pannello), titoli
  "Pagina | Trade", footer con link alla cookie policy, body a colonna (footer in fondo anche su pagine corte).
- [x] Blocchi Cms hero/features/cta in Tailwind con token `primary` e varianti scure; hero con `heading_level`.
- [x] Home: un solo h1, tolte striscia 01/02/03, etichetta sopra il titolo, alone, barra finta.
- [x] `cookie-policy/index.blade.php` (cartella, non file: vedi sopra) con il contenuto del modulo Gdpr; 404 vero da
  `[container0]` quando il Cms non ha la pagina.
- [x] Colore unico `primary` anche per banner cookie (`--bs-primary`, regole fuori da `@layer`) e registrazione.
- [x] Build ricompilata. Rilevatore: 10 segnalazioni, tutte spiegate nel report. Nessuno scorrimento laterale.

## Da decidere (Marco)

- Informativa privacy e condizioni d'uso: linkate dalla registrazione, non esistono (ora 404, prima pagine vuote).
- CSS pubblico 970 kB: daisyUI non usato nelle viste del tema, import di Filament da ridurre.

## Seconda passata (2026-12-27): CSS piu' leggero

- Misurato il peso di ogni import: tables 140 kB, infolists 38 kB (nessuna pagina pubblica li usa), daisyUI 80 kB
  oltre ai componenti usati. Tolti i primi due, daisyUI con `include:` dei soli componenti presenti nelle viste in
  `@source`. 972 -> 737 kB (gzip 111 -> 88).
- Verifica: 16 schermate (4 pagine x telefono/desktop x chiaro/scuro) identiche al pixel a quelle di prima; menu
  lingua (daisyUI dropdown) aperto e visibile.
- Coordinamento con la story 0064 (claim parallelo sugli stessi file, #234): nota scritta li'.
