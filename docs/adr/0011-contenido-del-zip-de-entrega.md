# ADR-0011 — El ZIP lleva solo lo que el corrector necesita

**Fecha:** 2026-12-21 · **Estado:** Aceptado

## Contexto

La entrega pide el ZIP con todos los archivos del proyecto, el SQL, el README y `USO_IA.txt`. El repositorio
tiene además documentación interna de trabajo.

## Decisión

`scripts/empaquetar.sh` arma `dist/tp-incidencias.zip` a partir de `git archive` (solo archivos versionados) y
excluye:

- `docs/`, `ESTADO.md`, `AGENTS.md`, `CLAUDE.md`, `scripts/`, `.editorconfig`, `.gitignore`;
- `includes/config.local.php` (no está versionado, pero se excluye igual por las dudas);
- el contenido de `subidas/` salvo su `.htaccess`.

Incluye la aplicación, `sql/phpintermedio.sql`, `README.md` y `USO_IA.txt`.

## Alternativas descartadas

- **Comprimir la carpeta a mano:** arrastra `.git`, `dist/`, imágenes de prueba y, en el peor caso, el
  `config.local.php`.

## Consecuencias

- El ZIP es reproducible: el mismo commit genera el mismo contenido.
- Antes de entregar se prueba el ZIP descomprimido en una carpeta y una base vacías (prueba P-51).
