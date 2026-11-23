---
title: "Four — header pubblico con lingua e autenticazione"
type: decision
status: accepted
created: 2026-11-23
updated: 2026-11-23
---

# ADR: header pubblico con lingua e autenticazione

## Contesto

La pagina `/it` usava un header minimale e, durante il tentativo di montare il selettore lingua, passava una vista Livewire come Blade standalone. Il risultato era `Using $this when not in object context`; inoltre le route nominate `login` e `register` non sono registrate in questo runtime.

## Decisione

`Themes/Four/resources/views/components/navigation.blade.php` è l’owner dell’header pubblico. Deve mostrare:

- lingua corrente e lingue supportate tramite `x-lang::language-switcher`;
- agli ospiti, link localizzati a `/auth/login` e `/auth/register`;
- agli utenti autenticati, avatar iniziale con menu nativo `details`, profilo localizzato e logout POST con CSRF.

Gli URL pubblici sono costruiti da `LaravelLocalization`; non si usano route nominate non presenti.

## Alternative scartate

- Usare `route('login')`/`route('register')`: non esistono nel route registry verificato.
- Usare `$this` o `wire:click` nella vista del componente lingua: la vista è renderizzata anche fuori da Livewire.
- Aggiungere contenuti CMS fittizi per riempire il corpo della home: non è richiesto dal problema e violerebbe la regola source-first.

## Conseguenze

L’header è utilizzabile da guest e utenti autenticati, con fallback senza JavaScript per i dropdown. Il corpo della home resta dipendente dai contenuti CMS realmente presenti.

## Conferma

`curl http://192.168.1.40:8001/it` deve restituire `200` e contenere `/it/auth/login` e `/it/auth/register`, senza `Using $this` né `Route [login] not defined`.
