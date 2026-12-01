---
title: Home /it — cosa si dovrebbe vedere e cosa si vede
type: theme-wiki
status: active
story: bmad/stories/0001-home-it-gap-closure.story.md
---

# Home `/it` — atteso vs reale

Pagina: `http://192.168.1.40:8000/it`. Vista: `Themes/Four/resources/views/pages/index.blade.php` (Folio, nome `home`),
dentro `<x-pub_theme::layouts.guest>`, con blocchi CMS da `<x-page side="content" slug="home" />`.
Misure del 2026-11-30 (curl dell'HTML, screenshot Playwright, console del browser, `php artisan tinker`), ripetute alle 11:05.

## Come viene servita

- Docroot: `public_html`. `public_html/themes/Four` è un symlink a `laravel/Themes/Four/public`.
- Host `192.168.1.40`: non esiste `config/192.168.1.40`, quindi il tenant ricade su `app.url` (`trade.local`)
  e usa `config/local/trade`. Verificato con `SERVER_NAME=192.168.1.40`: `pub_theme=Four`, `main_module=Trade`,
  `xra.description=null`. `config/localhost/xra.php` (che ha la descrizione) **non** è quello attivo.
- Header, footer e selettore lingua vengono da `Modules/UI` e `Modules/Cms`; il tema fornisce layout e home.

## Atteso e reale

Stato al 2026-12-01 13:55: **D01–D06 e D12 chiusi** (resoconto nella story), D09 e D10 chiusi, **D07 e D08 aperti** (mancano i testi legali: `/it/cookie-policy` e' vuota), D11 da rimisurare.

| ID | Atteso (dalla vista) | Reale (misura) | Causa radice verificata | Correzione | Owner |
|---|---|---|---|---|---|
| D01 | Hero scuro (`bg-slate-950`), testo bianco leggibile, 2 colonne, card monitor | Testo bianco su fondo chiaro: illeggibile; layout a una colonna; card senza stile | Il CSS servito (`app-BYBDzKDV.css`, 971387 B, 21/11 07:37) non contiene `bg-slate-950`, `text-emerald-300`, `bg-emerald-400`, `min-h-12`. La vista è del 23/11 15:11 (commit `afef61802`) | Dopo D03 e D05: **un solo** `npm run build` in `Themes/Four` | Four |
| D02 | Sotto l'h1: «Conti crypto in sola lettura, strategie provate con soldi finti su prezzi veri. Non è consulenza finanziaria.» | `<p></p>` vuoto | `xra.description` è definita solo in `config/localhost/xra.php`; il tenant attivo è `config/local/trade/xra.php`, senza la chiave | Aggiungere `description` in `config/local/trade/xra.php` | Tenant, Trade |
| D03 | CTA «Inizia con una demo» e «Accedi» | Assenti (restano due blocchi vuoti) | `Route::has('register')` e `Route::has('login')` sono falsi: nessuna delle 436 route si chiama così. Le pagine vere sono `/it/auth/login` e `/it/auth/register` (l'header le linka); lo scaffold con i nomi è commentato in `Modules/User/routes/auth.php` | Usare gli stessi URL/route dell'header | Four, User |
| D04 | Testi in italiano su `/it` | Hero, card e 3 passi in inglese | `lang/it.json` ha 3 chiavi (`Home`, `Log in`, `All rights reserved.`): 18 stringhe su 19 della home non hanno traduzione | Aggiungere le chiavi (bozza sotto) | Lang, Four |
| D05 | Logo/brand nell'header | Testo «logo zero» | `Themes/Four/resources/views/components/ui/logo.blade.php` contiene `<div>logo zero</div>` | Sostituire con nome o logo reale | Four |
| D06 | `<title>` «Home — Brand», `og:title`, meta description | `<title>Laravel`, `og:title` Laravel, nessuna description, nessun hreflang | Nessuna pagina CMS `home` (tabella pagine vuota, DB `trade_data`): `ComposeDocumentTitleAction` restituisce solo il brand, che è `app.name` = `Laravel` (`.env` `APP_NAME`; `config/local/trade/app.php` ha solo `locale`) | Brand per tenant + pagina CMS `home` con titolo e descrizione | Cms, Tenant |
| D07 | Contenuto del blocco CMS `home` sotto i 3 passi | Niente | Stessa causa di D06: 0 pagine | Creare la pagina `home` da admin Cms o con seeder idempotente (mai `migrate:fresh`) | Cms |
| D08 | Footer con brand, link legali, anno | Brand «Laravel», un solo link «Home», © 2026 Laravel | Brand come D06; footer minimale. La route `/it/cookie-policy` esiste ed è linkata solo dal banner | Aggiungere link a cookie policy e privacy | UI, Four |
| D09 | 3 CSS Xot caricati | **Chiuso**: 200 alle 11:05 (prima 404) | Mancava il symlink `public_html/assets/xot` (i file stanno in `Modules/Xot/public/css`); `php artisan xot:module-link` | — (fatto da altro agente; non ripetere) | Xot |
| D10 | `/css/gdpr/gdpr-styles.css` caricato | **Chiuso**: 200 alle 11:05 (prima 404) | Asset Filament registrato in `Modules/Gdpr/app/Providers/Filament/AdminPanelProvider.php:24`; `php artisan filament:assets` lo pubblica | — (come D09) | Gdpr |
| D11 | Asset Livewire aggiornati | Warning «published Livewire assets are out of date» (10:49) | `public_html/vendor/livewire` è una pubblicazione vecchia. Non rimisurato dopo il `composer update` | `php artisan livewire:publish --assets`, poi rimisurare nella console | Xot |

Da decidere (non sono difetti accertati):

- **D12** — card «Strategy monitor»: l'etichetta «Live data» e la barra al 75% sono statiche; la card non legge dati.
  Per un prodotto che parla di prove verificabili, o si collega a dati reali o si toglie «Live data».
- **D13** — il logger `_boost/browser-logs` è attivo nella pagina pubblica: va bene solo in sviluppo.
- **D14** — selettore lingua: «English» non ha sottoetichetta mentre «español» e «italiano» sì
  (`español Spanish`, `italiano Italian`). Da vedere dal vivo prima di chiamarlo difetto.

## Bozza traduzioni per D04 (da approvare)

| EN | IT |
|---|---|
| Paper trading, without the noise | Paper trading, senza rumore |
| Test the strategy before you risk the capital. | Prova la strategia prima di rischiare il capitale. |
| Start with a demo | Inizia con una demo |
| Platform highlights | In evidenza sulla piattaforma |
| Strategy monitor | Monitor della strategia |
| Live data | Dati in tempo reale (vedi D12) |
| Mode / Paper | Modalità / Simulata |
| Risk / Controlled | Rischio / Controllato |
| Proof over prediction | Prove, non previsioni |
| Verified loop | Ciclo verificato |
| Connect read-only data | Collega i dati in sola lettura |
| Keep the account boundary clear and the credentials safe. | Tieni chiaro il confine dell'account e le credenziali al sicuro. |
| Run the paper loop | Esegui il ciclo di paper trading |
| Observe signals on real prices without sending live orders. | Osserva i segnali su prezzi reali senza inviare ordini veri. |
| Review the evidence | Rivedi le prove |
| Make decisions from a traceable record, not a lucky screenshot. | Decidi da uno storico tracciabile, non da uno screenshot fortunato. |

Dove mettere il file: `XotBaseThemeServiceProvider` carica le traduzioni JSON da `resources/lang` del tema
(`loadJsonTranslationsFrom`). Da confermare che il percorso risolto sia `Themes/Four/resources/lang/it.json` e che
`register_pub_theme` sia `true` nel tenant attivo (lo è in `config/local/trade/xra.php`).

## Piano di correzione, in ordine

0. **Sblocco** — fatto. Alle 10:59 il sito rispondeva 500 perché `laravel/vendor` era in ricostruzione
   (`composer update -W` di un altro agente); alle 11:05 `/it` risponde 200. I merge pendenti dei moduli sono chiusi:
   `Modules/Xot/docs/bmad/stories/0176-merge-markers-xot-cms-recovery.story.md`.
1. **Asset** — D09 e D10 fatti. Resta D11 `livewire:publish --assets` (poi rimisurare).
2. **Viste del tema**: D03 (CTA) e D05 (logo), poi **un** build per D01.
3. **Config e contenuti**: D02 (`description`), D04 (traduzioni), D06 e D07 (pagina CMS `home`, brand), D08 (footer).
4. **Verifica** con il controllo qui sotto. Se qualcosa fallisce si riparte dal passo che lo riguarda.

## Verifica ripetibile

```bash
B=http://192.168.1.40:8000
curl -s -o /dev/null -w '%{http_code}\n' $B/it                      # 200
for u in css/gdpr/gdpr-styles.css assets/xot/css/header-actions-wrap.css \
         assets/xot/css/mobile-touch-targets.css assets/xot/css/record-anchor-highlight.css; do
  printf '%-52s %s\n' $u "$(curl -s -o /dev/null -w '%{http_code}' $B/$u)"; done   # tutti 200
CSS=$(curl -s $B/it | grep -o '/themes/Four/assets/app-[A-Za-z0-9_-]*\.css' | head -1)
for c in bg-slate-950 text-emerald-300 bg-emerald-400 min-h-12; do
  printf '%-16s %s\n' $c "$(curl -s $B$CSS | grep -o -- "$c" | wc -l)"; done         # tutti > 0
curl -s $B/it | grep -c 'Start with a demo\|Paper trading, without\|logo zero'        # 0
```

Controlli a occhio: titolo del tab non «Laravel»; descrizione sotto l'h1; due CTA; footer con link legali.

## Registro misure

| Quando (GMT) | Esito |
|---|---|
| 10:48 | `/it` 200; D01–D11 presenti come sopra |
| 10:57 | compare `public_html/css/gdpr` (qualcuno ha pubblicato gli asset) |
| 10:59 | `/it` e asset rispondono 500: `vendor/autoload.php` mancante durante `composer update -W` |
| 11:05 | `/it` 200; 4 asset 200 (D09, D10 chiusi); D01–D08 invariati (CSS ancora `app-BYBDzKDV.css`, titolo «Laravel») |

Lavoro parallelo: l'agente `codex` ha preso il task `home-it-runtime-audit` (story Cms non ancora scritta, screenshot in
`docs/audit/home-it-2026-11-30.png`). Collegare qui la sua story quando esiste, senza duplicarla.
