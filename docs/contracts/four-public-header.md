---
title: "Four — contratto header pubblico"
type: contract
status: active
updated: 2026-11-23
---

# Contratto: header pubblico Four

## Superficie

`Themes/Four/resources/views/components/navigation.blade.php`.

## Input

- locale corrente e locali supportati forniti dal modulo Lang;
- stato autenticato della richiesta;
- utente autenticato, quando presente.

## Output

- guest: link localizzati a `/auth/login` e `/auth/register`;
- autenticato: iniziale dell’utente, link localizzato al profilo e form POST di logout;
- in entrambi gli stati: selettore lingua e link Home.

## Invarianti

- nessuna chiamata a `$this` nella vista Blade del selettore lingua;
- nessun link a route nominate non registrate;
- logout solo via POST con token CSRF;
- etichette e URL seguono la lingua richiesta.

## Effetti collaterali

La navigazione cambia pagina; il logout invia la richiesta POST prevista dal modulo User.

## Errori

Una lingua non supportata non viene inventata dal tema: il modulo Lang determina l’elenco e gli URL validi.

## Non fa

Non crea contenuti CMS, non implementa autenticazione e non decide i permessi del profilo.
