---
title: "BMAD Status — Theme Four"
type: bmad-status
status: active
---

# BMAD Status — Theme Four

## Scopo
Tema pubblico (`pub_theme`) — viste Blade, asset Mix, nessun dominio (no modelli, no migrazioni).

## Stato build
- `npm install --include=dev` completato: Vite 8.3.3, Vue plugin 6.0.9, Laravel Vite plugin 3.2
- `npm run build` OK: asset generati in `public_html/themes/Four` con manifest Laravel
- `npm audit --audit-level=high` OK: nessuna vulnerabilità rilevata
- Gli asset CSS usano `resources/css/app.css`; il vecchio bootstrap Mix non è più l'entrypoint

## Miglioramenti UX
- Header pubblico: lingua in alto a destra, CTA localizzate per guest e avatar iniziale con menu profilo/logout per autenticati.
- La vista lingua è standalone: riceve URL precomputati e non usa `$this` fuori da Livewire.
- Design: disciplina anti-slop (token, stati, elevazione, prefer-reduced-motion)

## Note
- Tema attivo nel tenant locale (`config/localhost/xra.php`: `pub_theme = Four`); il tema globale resta `BsItalia`.
- `docs/` migliorato con scopo chiaro (BMAD + second brain)
