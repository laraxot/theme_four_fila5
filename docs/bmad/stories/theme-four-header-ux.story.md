---
title: "Story: Theme Four public header UX"
type: bmad-story
status: done
updated: 2026-11-23
---

# Story: Theme Four public header UX

## Obiettivo

Rendere verificabile il primo viewport di `/it`: lingua e azioni account devono essere visibili senza autenticazione; l’utente autenticato deve avere un avatar con menu.

## Evidenza iniziale

Il browser ha mostrato un header con solo logo/Home. Il rendering falliva quando `lang::components.language-switcher` usava `$this` e, dopo quella correzione, quando il tema chiamava route nominate `login` e `register` non presenti.

## Implementazione

- URL auth/profile costruiti con `LaravelLocalization`.
- Lingue precomputate dal widget Lang e renderizzate come link HTML.
- Header Four con `details` per lingua e avatar, più logout POST con CSRF.

## Verifica

`curl http://192.168.1.40:8001/it` restituisce `200` e contiene `/it/auth/login` e `/it/auth/register`.

La verifica autenticata del menu avatar richiede una sessione utente reale; non si dichiara eseguita senza credenziali di test.
