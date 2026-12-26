---
title: Tema Four — indice documentazione
type: theme-wiki
status: active
---

# Tema Four — documentazione

- [README del tema](README.md)
- [Home `/it`: cosa si dovrebbe vedere e cosa si vede](home-it-atteso-vs-reale.md) — difetti, cause, piano e verifica
- [Audit UI/UX del sito pubblico](bmad/stories/0004-audit-ui-ux-sito-pubblico.story.md) — marchio, colore unico, tema scuro, blocchi Cms, cookie policy, 404
- **Pagine e Folio**: Folio prova la cartella jolly `pages/[container0]/` prima dei file con nome (`foo.blade.php`) e
  prima delle pagine dei moduli. Una pagina con nome nel tema va fatta come cartella con `index.blade.php`
  (`auth/`, `cookie-policy/`); una pagina di modulo coperta dalla jolly va riproposta cosi' nel tema.
- **Colori**: solo i token `primary-*` (sono quelli del pannello, dal metatag) e i grigi; niente blu/indaco/rosso
  fissi. Il banner cookie del modulo Gdpr legge `--bs-primary`, che `app.css` imposta.
- **Dopo ogni modifica a viste o CSS**: `npm run build` nel tema e commit di `public/` (il server non compila):
  un CSS vecchio aveva fatto sparire il pulsante Accedi del login.
- Il tema è attivo nella configurazione `localhost`; il tema pubblico root resta BsItalia.
- Non aggiungere logica di dominio qui; mantenerlo limitato a viste e asset.
- I modelli e le migrazioni appartengono ai moduli Laravel, non al tema. Se una
  vista Four usa dati Trade, il modello deve seguire la convenzione del modulo:
  `Modules\Trade\Models\BaseModel`, mai `Illuminate\Database\Eloquent\Model`.
