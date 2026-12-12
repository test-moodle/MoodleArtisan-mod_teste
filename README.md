# Teste (`mod_teste`)

A Moodle 5.3+ `mod` plugin scaffolded with [`kartinov/moodleartisan`](https://github.com/Kartinov/moodleartisan).

- **Component:** `mod_teste`
- **Path:** `public/mod/teste`
- **Profile:** `layered`
- **Architecture Mode:** `hybrid`
- **API Transport:** `rest`
- **Generator Tier:** `tier1`
- **Requirements:** Moodle 5.3+ (`2026100500`), PHP 8.3+
- **License:** GNU GPL v3 or later

## Installation

1. Ensure the plugin directory is located at `public/mod/teste`.
2. Run Moodle's CLI upgrade and purge caches:
   ```bash
   php admin/cli/upgrade.php --non-interactive
   php admin/cli/purge_caches.php
   ```

## Architecture & Developer Guide

See [`AGENTS.md`](./AGENTS.md) for Moodle security conventions, architectural boundaries, and verification commands.
