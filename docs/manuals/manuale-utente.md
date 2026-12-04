---
title: "Manuale utente — Tema Four"
type: user-manual
status: active-local
screenshots:
  - assets/home-live-2026-11-23-header-fixed.png
  - assets/front-office-home.png
---

# Manuale d'uso per attori

Four è il tema pubblico delle configurazioni `config/localhost/xra.php` e
`config/local/trade/xra.php` (`pub_theme => 'Four'`); il `config/xra.php` di root indica
invece `BsItalia`. Il tema non implementa autenticazione o autorizzazioni: l'header
espone soltanto collegamenti alle superfici dei moduli User, Lang e UI.

![Header Four verificato su /it](assets/home-live-2026-11-23-header-fixed.png)

## Cosa c'è nell'header

| Elemento | Ospite | Utente autenticato | Modulo owner |
|---|---|---|---|
| Logo e link `Home` | sì | sì | tema |
| Selettore lingua (`<x-lang::language-switcher />`) | sì | sì | Lang |
| Interruttore chiaro/scuro (`<x-ui.light-dark-switch />`) | sì | sì | UI |
| `Accedi` → `/{lingua}/auth/login` | sì | no | User |
| `Registrati` → `/{lingua}/auth/register` | sì | no | User |
| Avatar con l'iniziale del nome (o dell'email) e menu | no | sì | tema |
| Menu: `Profilo` → `/{lingua}/profile/edit` | no | sì | User |
| Menu: `Logout` (form `POST` sulla rotta `logout`) | no | sì | User |

Gli URL sono costruiti con `LaravelLocalization::localizeURL()`, quindi mantengono la
lingua corrente: per esempio `/it/auth/login` e `/it/auth/register`.

## Attori

- **Ospite**: vede selettore lingua, tema chiaro/scuro, `Accedi` e `Registrati`.
- **Utente autenticato**: vede l'avatar e il menu con profilo e logout. Questo stato è
  definito dal codice ma non è stato fotografato senza una sessione di test.
- **Gruppo/team, admin, super-admin**: il tema non mostra elementi diversi in base a ruoli
  o team; l'accesso ai pannelli è deciso dal modulo User.

## Limiti

- Il login del pannello Trade è `/trade/admin/login` (`login_url` in
  `config/localhost/xra.php`); il link `Accedi` dell'header porta invece al login
  pubblico localizzato del modulo User.
- `assets/front-office-home.png` è un asset storico conservato come riferimento, non uno
  screenshot di una UI attiva.

![Asset storico del tema Four](assets/front-office-home.png)

Fonte: [`resources/views/components/navigation.blade.php`](../../resources/views/components/navigation.blade.php).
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
