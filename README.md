# Four

> **Tema pubblico** per applicazioni Laravel/Filament dell'ecosistema Laraxot: viste Blade e asset frontend, nessuna logica di dominio.

[![Filament](https://img.shields.io/badge/Filament-5-ffab00?logo=laravel&logoColor=white)](https://filamentphp.com/)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind%20CSS-4-06B6D4?logo=tailwindcss&logoColor=white)](https://tailwindcss.com/)
[![Vite](https://img.shields.io/badge/Vite-8-646CFF?logo=vite&logoColor=white)](https://vite.dev/)
[![Vue](https://img.shields.io/badge/Vue-3-4FC08D?logo=vuedotjs&logoColor=white)](https://vuejs.org/)

<p align="center">
  <img src="screenshot.jpg" width="640" alt="Anteprima del tema Four">
</p>

Pacchetto Composer `laraxot/theme_four_fila5`. È un tema pubblico (`"type": "pub"` in `theme.json`): l'applicazione ospite lo attiva da configurazione e fornisce brand, contenuti e traduzioni.

## Cosa fa

- **Viste Blade** — layout (`base`, `main`, `auth`, `guest`), componenti e pagine in `resources/views`.
- **Asset con Vite** — `resources/css/app.css` e `resources/js/app.js` compilati in `public_html/themes/Four/` dell'applicazione ospite.
- **Filament 5** — il tema dichiara come dipendenza i pacchetti Filament 5 che usa.

## Documentazione

- [Indice](docs/index.md) · [README della documentazione](docs/README.md)
- [ADR — decisioni architetturali](docs/adr) · [Contratti](docs/contracts)
- [Pagina del repository su GitHub](.github/README.md)

## Sviluppo

- Branch di lavoro: `dev`. Commit con [Conventional Commits](https://www.conventionalcommits.org/) citando l'issue (`#N`).
- Build degli asset: `npm run build` (Vite); `npm run dev` per lo sviluppo.
- La documentazione del tema vive in `docs/` e non supera le 100 pagine Markdown per cartella.

## Contribuire

Issue e pull request su [GitHub](https://github.com/laraxot/theme_four_fila5). Leggi prima `docs/README.md`; ogni modifica deve citare l'issue di riferimento.

---

**Tema** `Four` · **Laraxot ecosystem** · package standalone per applicazioni Laravel

## Confini
Modulo/tema Laraxot: documenti e firme in Media, notifiche (email/WhatsApp) in Notify, preventivi e fatturazione in Billing, stock in Warehouse, personale in Employee, clienti in Customer. Nessun duplicato di dominio.

## Documentazione
Manuali per tipo di utente in [`docs/manuals/`](docs/manuals/).
