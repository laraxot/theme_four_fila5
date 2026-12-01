---
title: "Menu dell'avatar: link ai pannelli /admin e dei moduli"
status: done
date: 2026-12-01
module: Four
epic: public-site
decision-makers:
  - Marco
related:
  - ./0002-theme-switch-dark-mode.story.md
---

# Menu dell'avatar con i link ai pannelli

Richiesta di Marco: da loggato, sotto l'avatar, il dropdown deve avere anche un link a `/admin` e agli altri pannelli.

## Cosa c'era

Il dropdown di `navigation.blade.php` aveva solo "Profilo" e "Logout". I pannelli Filament sono 15: `admin` (`/admin`) piu' uno per modulo (`/trade/admin`, `/job/admin`, ...).

## Decisioni

- **Chi puo' entrare lo decide il modello**, non il menu: `ListUserPanelLinksAction` (modulo UI) chiede a `FilamentUser::canAccessPanel` (`BaseUser`: super-admin ovunque, gli altri per ruolo del modulo). Mai un link che finisce in 403. Se l'utente non e' un `FilamentUser` vale la regola di Filament: solo in ambiente `local`.
- **URL relativi all'host della richiesta** (`url($panel->getPath())`), non `Panel::getUrl()`: da CLI quest'ultimo usa `APP_URL` (`trade.local`).
- "Amministrazione" (`/admin`) per prima, poi i moduli in ordine alfabetico, con il nome del modulo (AI, UI, Cms...) via nwidart.
- Dati in `PanelLinkData` (Spatie Data), vista `x-ui.user-panel-links` che si limita a stamparli. Lo scorrimento riguarda solo l'elenco dei pannelli: Profilo e Logout restano sempre visibili.
- Chiavi `ui::auth.user_dropdown.panels` e `admin_panel` in it e en (le altre lingue ricadono su en).

## Verifica

`UserPanelLinksTest` (7 test: ospite, filtro per accesso, ordine, percorso degli URL, utente non Filament, componente con e senza utente). Render reale della navigazione con un utente di prova super-admin: 15 voci, `/admin` per prima, tema scuro e chiaro, Logout visibile. Non verificato con l'account reale di Marco: richiede il suo login.

## Aperti

- Il menu utente dell'header del modulo UI (`header.blade.php`, usato da altri temi) non include ancora il componente: una riga, quando serve.
- Il nome del pannello e' quello del modulo: se si vuole "Dashboard Trade" o un ordine diverso serve una proprieta' sul pannello.

## Revisione (2026-12-01)

La decisione di accesso e' la stessa del middleware di Filament (`canAccessPanel`, ripiego "solo in locale" per chi non e' `FilamentUser`): il menu non offre link che darebbero 403 e non ne nasconde che l'utente puo' aprire. Esiti chiusi: link con anello di focus visibile dentro l'area scorrevole, titolo legato al gruppo con `aria-labelledby`. PHPStan sul modulo UI e Pint puliti.

Limiti noti: l'URL e' `url($panel->getPath())`, giusto per i pannelli di oggi (stesso host, niente tenancy); un pannello con dominio o tenant andrebbe costruito con `$panel->getUrl()`. Due pannelli dello stesso modulo avrebbero la stessa etichetta. Il ramo "ambiente locale" del ripiego non ha un test (serve `detectEnvironment`, non `config(['app.env'])`).
