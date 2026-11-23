# Theme Four public asset path contract

```yaml
type: deployment-contract
owner: Themes/Four
input: built Vite assets in Themes/Four/public
output: assets and manifest reachable below public_html/themes/Four
```

## Invariants

- `FOUR-ASSETS-001`: `public_html/themes/Four` is a symlink to `laravel/Themes/Four/public`.
- `FOUR-ASSETS-002`: `public_html/themes/Four/manifest.json` exists after a successful frontend build.
- `FOUR-ASSETS-003`: Blade uses the shared UI header; guest links target the localized auth pages and authenticated users get the user dropdown.

## Failure behavior

If the symlink or manifest is absent, Vite raises `ViteManifestNotFoundException`; repair the deployment boundary and rebuild before changing Blade asset paths.
