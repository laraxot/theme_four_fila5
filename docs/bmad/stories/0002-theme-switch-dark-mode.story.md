---
title: "Interruttore tema chiaro/scuro del sito pubblico: farlo funzionare davvero"
status: done
date: 2026-12-01
module: Four
epic: public-site
decision-makers:
  - Marco
related:
  - ./0001-home-it-gap-closure.story.md
  - ./0003-avatar-menu-panel-links.story.md
---

# Interruttore tema chiaro/scuro

Segnalazione di Marco: su `http://192.168.1.40:8080/it` l'interruttore del tema non funziona.

## Cause (tutte misurate nel browser prima di toccare il codice)

| # | Causa | Effetto |
|---|---|---|
| 1 | Tailwind v4 genera `dark:` con `@media (prefers-color-scheme: dark)`; il pulsante metteva la classe `dark` su `<html>` | La classe cambiava e non cambiava nulla |
| 2 | Nessuno applicava il tema salvato al caricamento | Dopo un ricarico si tornava sempre chiari |
| 3 | `dark-mode.js` di Filament (caricato da `@filamentScripts`) legge `filament:theme:mode`, non trova niente e **toglie** la classe `dark` | Anche con 1 e 2 risolti, la classe spariva dopo il ricarico |
| 4 | Il pulsante riproduceva `/assets/audio/dark.mp3` e `light.mp3`, che rispondono 404 | Errori in console a ogni clic |
| 5 | La home non aveva nessuna variante `dark:` (testi scuri su fondo scuro) e `<body>` aveva `h-full`, con `<html>` di un altro colore | Sezioni illeggibili e una fascia di colore sbagliato oltre i primi 800px |

## Decisioni

- `@custom-variant dark (&:where(.dark, .dark *));` in `resources/css/app.css`: il tema segue la classe.
- **Una sola chiave di stato: `filament:theme:mode`** (`light` | `dark` | `system`), la stessa di Filament. Sito pubblico e pannelli `/admin` condividono la scelta, e lo store `theme` di Filament resta coerente (il pulsante gli manda anche l'evento `theme-changed`).
- `components/theme-init.blade.php` (script inline in `<head>` dei quattro layout): applica `dark` e `data-theme` prima del primo disegno; senza scelta segue il sistema e dice lo stesso a Filament con `--default-theme-mode`. Il CSP del sito ammette gli script inline.
- Pulsante `light-dark-switch` (UI e User): `type="button"`, nome accessibile, `aria-pressed`, nessuna dipendenza da `$persist`, **niente suoni** (i file non esistono e un suono a ogni clic e' una sorpresa sgradita).
- Body `min-h-full` invece di `h-full`; `dark:` su home, body e layout; nel menu di accesso il pulsante Registrati resta `blue-600` anche nel tema scuro (bianco su `blue-500` dava 3,76:1).

## Verifica

Playwright su `:8080/it`, 1366px: stato iniziale, clic, secondo clic, ricarico con scelta salvata, store di Filament, colori calcolati di body, barra, titoli, testi, `color-scheme`; controllo di contrasto di ogni testo (37 nodi) senza violazioni; screenshot scuro senza fasce. Pest `ThemeSwitchTest` (UI) tiene fermi variante, script nei layout, pulsante e identita' delle due copie.

## Aperti

- Il layout `auth` (login/registrazione) applica il tema ma ha poche varianti `dark:`: da rivedere con la sua schermata.
- Esistono due copie identiche del pulsante (`Modules/UI` e `Modules/User`): ne serve una sola. Il test di guardia le tiene uguali nel frattempo.
- Nel layout `header.blade.php` del modulo UI il menu utente non mostra ancora i pannelli (vedi story 0003).

## Revisione (2026-12-01)

Revisione indipendente del codice (nessun difetto CRITICAL o HIGH, tre MEDIUM, tutti chiusi):

- **Storage bloccato** (Safari privato, cookie bloccati): lo script in `<head>` racchiudeva anche il ripiego sul sistema nello stesso `try`, quindi Tailwind restava chiaro e daisyUI andava scuro. Ora solo la lettura e' protetta; verificato con `localStorage` che lancia errore e sistema scuro: pagina scura coerente, il pulsante la inverte. Anche `setItem` e' protetto.
- **Anello di focus tagliato** dal wrapper `overflow-hidden` del pulsante (WCAG 2.4.7): `focus-visible:outline-2 -outline-offset-2 outline-blue-600`, misurato 2px blu dentro il pulsante.
- **Alpine**: Lighthouse ha trovato `window.Alpine.$persist is not a function` perche' tre layout caricavano un secondo Alpine da CDN (modifica non committata, non mia). Ripristinato il commento, che ora spiega da dove arriva Alpine, e `ThemeSwitchTest` fallisce se un layout ne carica un altro (provato con la riga reinserita).

Limiti noti, non chiusi: il pulsante dipende da Alpine che arriva da Livewire, quindi una futura pagina statica senza componenti Livewire avrebbe il pulsante inerte (soluzione: `@livewireScripts` nei layout, non fatto per non cambiare l'ordine di caricamento di una pagina che funziona); con modo `system` un cambio del tema del sistema aggiorna la classe `dark` (Filament) ma non `data-theme` ne' `aria-pressed`; con storage totalmente bloccato gli script di Filament lanciano errori propri; script inline senza nonce (oggi la CSP ammette `unsafe-inline`).
