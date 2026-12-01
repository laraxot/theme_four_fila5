---
title: "Home /it: chiudere il divario tra ciò che la vista promette e ciò che il sito mostra"
status: in-progress
date: 2026-11-30
module: Four
epic: public-site
decision-makers:
  - Marco
related:
  - ../../home-it-atteso-vs-reale.md
  - ./theme-four-header-ux.story.md
  - ./theme-four-vite-build.story.md
  - ../../../../Modules/Xot/docs/bmad/stories/0176-merge-markers-xot-cms-recovery.story.md
qmd: "Four home it hero CSS build tenant config description routes login register translations logo CMS home page assets 404"
---

# Home `/it`: atteso contro reale

## Context and Problem Statement

La home `/it` risponde 200 ma mostra un hero illeggibile, testi in inglese, nessun CTA, un logo segnaposto e titolo
«Laravel». Tre asset davano 404 (poi chiusi da un altro agente). Il dettaglio con le prove sta in
[home-it-atteso-vs-reale.md](../../home-it-atteso-vs-reale.md).

## Decision Drivers

- Ogni difetto ha una causa diversa (build, config del tenant, route, traduzioni, contenuti, symlink): una sola
  correzione "grande" non esiste.
- Dati sacri: niente `migrate:fresh`; la pagina CMS `home` si crea da admin o con seeder idempotente.
- Un solo build Vite alla fine delle modifiche alle viste, per non servire CSS vecchio una seconda volta.

## Considered Options

- Correggere solo la vista del tema: lascerebbe vuote descrizione, titolo e blocco CMS (sono config e dati).
- Riscrivere la home: non serve, la vista è corretta; manca ciò che la alimenta.
- **Un piano a passi ordinati, ognuno con la sua verifica** (scelta).

## Decision Outcome

Scelta: il piano in 5 passi del documento (sblocco, asset, viste, config e contenuti, verifica), eseguito in ordine.

Criteri di accettazione:

- [x] Passo 0: `laravel/vendor/autoload.php` ripristinato e `/it` risponde 200 (verificato 11:05).
- [x] D09, D10: i 4 asset rispondono 200 (verificato 11:05, fatti da un altro agente).
- [ ] D11: il warning Livewire sparisce dalla console.
- [x] D03 e D05: i CTA puntano agli stessi URL dell'header; il logo non è «logo zero» (2026-12-01).
- [x] D01: nel CSS servito compaiono `bg-slate-950`, `text-emerald-300`, `bg-emerald-400`, `min-h-12` (build `app-B2M-warC.css`, 2026-12-01).
- [x] D02, D04: descrizione visibile e nessuna delle 18 stringhe inglesi della home su `/it` (2026-12-01).
- [ ] D06, D07, D08: titolo e descrizione meta **fatti** (2026-12-01); restano il blocco CMS `home` e i link legali, che dipendono da testi che non esistono (vedi sotto).
- [ ] Il controllo ripetibile del documento passa per intero.

### Consequences

- Buono: ogni passo è verificabile da solo e si può ripartire da quello che fallisce.
- Cattivo: i passi 3 e 4 toccano file di moduli diversi (Tenant, Cms, Lang, UI) e vanno coordinati con i lock.
- Cattivo: un altro agente (`codex`, task `home-it-runtime-audit`) lavora sulla stessa pagina: collegare, non duplicare.

### Confirmation

Stato al 2026-11-30 11:05: diagnosi completa e due difetti su undici già chiusi da altri. **Nessuna correzione al tema,
alla config o ai contenuti è stata fatta da questa story**: D01–D08 e D11 restano aperti.

## Resoconto 2026-12-01 (home `http://192.168.1.40:8080/it`)

Segnalazione di Marco: «si vede male». Misurato con Playwright (screenshot desktop 1366 e mobile 390, prima e dopo),
Lighthouse 12 headless (accessibilità, best practice, SEO; mobile e desktop) e un controllo di contrasto di ogni testo.

**Causa del "si vede male" (D01):** il CSS servito era del 21/11 e non conteneva le classi della vista del 23/11
(`bg-slate-950`, ...): hero bianco su bianco. Il build si bloccava perché `@fontsource-variable/inter` era in
`package.json` ma **non** in `package-lock.json` né in `node_modules`: `npm install` (solo quel pacchetto) e un `npm run build`.

| Fatto | Dove |
|---|---|
| CTA sugli stessi URL dell'header, logo testuale `config('app.name')`, 18 stringhe in `lang/it.json` + «Salta al contenuto principale» | `pages/index.blade.php`, `components/ui/logo.blade.php`, `laravel/lang/it.json` |
| `description` e nome prodotto `Trade` per il tenant attivo; titolo «Paper trading, senza rumore | Trade» e meta description | `config/local/trade/{xra,app}.php`, `pages/index.blade.php` |
| D12 deciso: l'etichetta «Live data» diventa «Dati di esempio» (la scheda è statica e non legge dati) | `pages/index.blade.php` |
| WCAG 4.1.2: pulsante tema chiaro/scuro con nome, `type`, `aria-pressed`, icona nascosta | `Modules/UI` e `Modules/User` `light-dark-switch.blade.php` (due copie identiche, quella servita è UI) |
| WCAG 1.3.1: `<li>` del selettore lingua dentro un `<ul>`; `<nav>` dentro `<header>` | `navigation.blade.php`, `layouts/guest.blade.php` |
| WCAG 2.5.3: nome accessibile del logo-link e del selettore lingua contengono l'etichetta visibile | `navigation.blade.php`, `Modules/Lang` `language-switcher.blade.php` |
| WCAG 1.4.3: testo piccolo su verde (`text-emerald-950/70` ~4,2:1 -> pieno) e «Italian» (4,25:1 -> `text-gray-600`) | vista home, `language-switcher.blade.php` |
| WCAG 1.4.11 / 2.4.7: anello di focus del selettore lingua scuro (`emerald-700`); `Lang` aggiunto alle sorgenti Tailwind | `language-switcher.blade.php`, `resources/css/app.css` |
| WCAG 1.1.1: pallino e barra decorativi `aria-hidden`; `aria-label` su `div` con `role="group"` | vista home |

**Misure.** Lighthouse accessibilità 90 -> **100** (mobile e desktop), SEO 83 -> 92. Restano rossi solo l'ambiente dev:
HTTP (`is-on-https`, `redirects-http`), `phpdebugbar` (link senza href e controllo senza nome, spariscono con
`APP_DEBUG=false`) e le source map di Livewire.

**Aperti e perché**

- **D07/D08, nuovo N1:** `/it/cookie-policy`, a cui punta «Maggiori informazioni» del banner cookie, ha `<main>` **vuoto**
  (0 caratteri) e **qualsiasi** URL inesistente risponde 200 con la stessa pagina vuota (soft 404). Serve il testo della
  cookie policy (e della privacy): è un testo legale, non lo scrive un agente. Finché non esiste non si linka dal footer.
- **N2:** `light-dark-switch.blade.php` esiste in due copie identiche (`UI` e `User`): tenerne una sola.
- **N3:** `package-lock.json` del tema non conteneva `@fontsource-variable/inter`: `npm ci` fallirebbe su una macchina pulita.
- **N4:** il suono `dark.mp3`/`light.mp3` parte a ogni clic sul tema senza un controllo per spegnerlo (WCAG 1.4.2 vale oltre 3 s: qui no, ma e' una scelta da rivedere).
- **D11** (warning Livewire) non rimisurato. **D13** (`_boost/browser-logs`) e debugbar: solo sviluppo.
- La sezione «Interruttore Avvia/Ferma» e il resto di Trade non c'entrano: sono in `autotrading-start-stop-dashboard.story.md`.
