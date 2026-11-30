---
title: Tema Four — indice documentazione
type: theme-wiki
status: active
---

# Tema Four — documentazione

- [README del tema](README.md)
- [Home `/it`: cosa si dovrebbe vedere e cosa si vede](home-it-atteso-vs-reale.md) — difetti, cause, piano e verifica
- Il tema è attivo nella configurazione `localhost`; il tema pubblico root resta BsItalia.
- Non aggiungere logica di dominio qui; mantenerlo limitato a viste e asset.
- I modelli e le migrazioni appartengono ai moduli Laravel, non al tema. Se una
  vista Four usa dati Trade, il modello deve seguire la convenzione del modulo:
  `Modules\Trade\Models\BaseModel`, mai `Illuminate\Database\Eloquent\Model`.
