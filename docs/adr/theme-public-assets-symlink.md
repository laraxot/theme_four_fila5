# Public assets are exposed through the deployment symlink

- Status: accepted
- Scope: Theme Four public frontend

The built assets remain owned by `laravel/Themes/Four/public`. The web root exposes them through `public_html/themes/Four`, which must point to `../../laravel/Themes/Four/public`.

This keeps source and deployment output separate while making Laravel Vite resolve `public_html/themes/Four/manifest.json`. Copying the build output is deliberately not part of the deployment contract.
