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
- [ ] D03 e D05: i CTA puntano agli stessi URL dell'header; il logo non è «logo zero».
- [ ] D01: nel CSS servito compaiono `bg-slate-950`, `text-emerald-300`, `bg-emerald-400`, `min-h-12`.
- [ ] D02, D04: descrizione visibile e nessuna delle 18 stringhe inglesi della home su `/it`.
- [ ] D06, D07, D08: titolo diverso da «Laravel», descrizione meta, blocco CMS `home`, link legali nel footer.
- [ ] Il controllo ripetibile del documento passa per intero.

### Consequences

- Buono: ogni passo è verificabile da solo e si può ripartire da quello che fallisce.
- Cattivo: i passi 3 e 4 toccano file di moduli diversi (Tenant, Cms, Lang, UI) e vanno coordinati con i lock.
- Cattivo: un altro agente (`codex`, task `home-it-runtime-audit`) lavora sulla stessa pagina: collegare, non duplicare.

### Confirmation

Stato al 2026-11-30 11:05: diagnosi completa e due difetti su undici già chiusi da altri. **Nessuna correzione al tema,
alla config o ai contenuti è stata fatta da questa story**: D01–D08 e D11 restano aperti.
