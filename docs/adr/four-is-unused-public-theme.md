---
title: "Four resta un tema pubblico non attivo"
type: adr
status: accepted
theme: Four
---

# Four resta un tema pubblico non attivo

## Contesto

Four contiene viste e asset frontend. La configurazione root usa `BsItalia`, mentre `config/localhost/xra.php` usa Four per lo sviluppo locale.

## Driver della decisione

- Il tema va documentato separando la configurazione root da quella locale.
- Il dominio e i permessi restano responsabilità dell'applicazione o dei moduli che montano il tema.

## Alternative scartate

- Attivare Four solo per produrre schermate.
- Aggiungere logica di dominio, autenticazione o permessi al tema.

## Decisione

Four mantiene solo viste e asset. In locale è una superficie pubblica attiva e deve avere la build Vite e il symlink pubblico; non definisce comunque capacità di dominio o permessi.

## Conseguenze

Non si dichiarano flussi admin, super-admin, gruppo/team o autenticazione appartenenti a Four. La configurazione del tenant determina se il tema viene montato.

## Conferma

Confermato da `config/xra.php`, `config/localhost/xra.php`, `docs/README.md` e `docs/index.md`.
