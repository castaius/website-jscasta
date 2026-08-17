# JSCASTA Website

WordPress website and reference sources for JSCASTA.

## Current WordPress architecture

- `jscasta-blocks/` is the active development theme used on staging. It is the future production theme.
- `jscasta-theme/` is the classic fallback theme. Keep it until the block theme is live and the Experiences / More Work page has been fully migrated.
- Pages -> Inicio in WordPress is the source of truth for the current homepage content. Manual text, image, and block changes made in WordPress are stored in the database, not in the theme pattern files.
- `dist/` contains generated installation ZIPs and is intentionally ignored by Git. ZIPs can be rebuilt from the theme source.
- WordPress and Updraft backups are private operational files and must remain outside Git.

## Reference sources

- `index.html`, `styles.css`, and `script.js` preserve the approved static homepage source.
- `experiences.html` preserves the broader showcase used as reference for the future Experiences migration.
- `index-es.html` and related files preserve the earlier Spanish static site.
- `assets/` contains shared static assets and reference media.

## Working rules

1. Make new theme work in `jscasta-blocks/`.
2. Do not overwrite Pages -> Inicio automatically; WordPress content is authoritative.
3. Do not remove `jscasta-theme/` until production rollback and Experiences no longer depend on it.
4. Do not commit generated theme ZIPs, database backups, uploads, credentials, or local environment files.
