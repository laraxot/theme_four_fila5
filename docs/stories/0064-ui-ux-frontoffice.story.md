---
title: Public Four UI audit and accessibility fixes
status: in-progress
owner: competitor_check
issue: https://github.com/laraxot/module_trade_fila5/issues/234
---

Claim: resources/views/components/navigation.blade.php, resources/views/components/layouts/guest.blade.php, resources/views/pages/index.blade.php, resources/css/app.css, docs/contracts/four-public-header.md and docs/audits/ui-ux-2026-12-26.md. Scope verified public theme Four on localhost, preserve Folio/Volt and module components. Homepage Persuade; auth Operate. Fix mobile wrapping, focus visibility and target, locale URLs and descriptive copy. No routes, credentials, live order configuration or business changes. Root coordinates publication; runtime render verification pending.

## Coordinamento (Claude, 2026-12-27)

Stessa richiesta di Marco lavorata in parallelo su laraxot/module_trade_fila5#235 (story 0004 di questo tema,
commit 14e8b34): navigazione a 390 px, layout unico, marchio dal metatag, blocchi Cms con tema scuro, un solo h1,
cookie policy e 404 veri, CSS ricompilato (il pulsante Accedi mancava). Report con voti e immagini:
`docs/audit/audit-ui-ux.md` della radice. Prima di toccare gli stessi file conviene ripartire da quel commit.
Oggi, in `resources/css/app.css`, solo gli import: via tables/infolists di Filament, daisyUI limitato ai
componenti usati (970 -> 737 kB, 111 -> 88 kB compresso); pagine pubbliche identiche al pixel prima e dopo.
