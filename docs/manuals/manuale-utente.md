---
title: "Manuale utente — Tema Four"
type: user-manual
status: active-local
screenshots:
  - assets/home-live-2026-11-23-header-fixed.png
  - assets/front-office-home.png
---

# Manuale d'uso per attori

Four è il tema pubblico della configurazione locale; il root usa BsItalia. Il tema non implementa autenticazione o autorizzazioni, ma l’header espone le superfici applicative già verificate.

![Header Four verificato su /it](assets/home-live-2026-11-23-header-fixed.png)

## Uso verificato

- Ospite: in alto a destra sono disponibili il selettore lingua, `Accedi` e `Registrati`.
- Utente autenticato: l’header mostra un avatar iniziale e un menu con profilo e logout; questo stato è definito dal codice ma non è stato fotografato senza una sessione di test.
- La lingua selezionata mantiene il percorso localizzato, per esempio `/it/auth/login` e `/it/auth/register`.

![Asset storico del tema Four](assets/front-office-home.png)

Per il perimetro verificato consulta [README](../README.md) e [il manuale per attori](../manuale-uso-attori.md).

## Riferimenti semantici per gli agenti AI (@see)

@see laravel/Themes/Four/docs/manuals/manuale-utente.html
@see laravel/Themes/Four/docs/manuals/manuale-utente.pdf
@see laravel/Themes/Four/docs/manuale-uso-attori.md
@see laravel/Themes/Four/resources/views
@see laravel/Themes/Four/resources/css
@see laravel/Themes/Four/resources/js
@see laravel/Themes/Four/vite.config.js
@see laravel/Modules/UI/resources/views/components/ui/app/header.blade.php
