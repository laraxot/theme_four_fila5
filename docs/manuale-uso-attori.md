---
title: "Tema Four — manuale d'uso per attori"
type: actor-manual
status: active-local
theme: Four
---

# Manuale d'uso per attori

Four è un tema pubblico composto da viste e asset. È il tema pubblico della configurazione `localhost`; la configurazione root usa `BsItalia`. Four non definisce autenticazione, gruppi/team, ruoli admin o capacità super-admin.

| Attore | Capacità del tema Four | Fonte |
|---|---|---|
| Ospite | Vede il front office e, nell'header verificato, selettore lingua, accesso e registrazione. | [Manuale utente](manuals/manuale-utente.md) |
| Utente autenticato | Vede l'avatar iniziale e il menu profilo/logout dell'header; autenticazione e autorizzazioni restano nei moduli applicativi. | [Contratto header](contracts/four-public-header.md) |
| Utente in gruppo/team | Nessuna capacità definita dal tema. | [README del tema](README.md) |
| Admin | Nessuna capacità definita dal tema. | [README del tema](README.md) |
| Super-admin | Nessuna capacità definita dal tema. | [README del tema](README.md) |

La build e gli asset pubblici di Four devono essere esposti da `public_html/themes/Four` tramite symlink verso `Themes/Four/public`.
