# Teste (`mod_teste`) — Developer & AI Agent Guidelines

- **Component:** `mod_teste` (`public/mod/teste`)
- **Plugin Type:** `mod` (Tier: `tier1`)
- **Profile:** `layered` | **Mode:** `hybrid` | **API Transport:** `rest`
- **Target:** Moodle 5.3+ (`2026100500`) | PHP 8.3+
- **License:** GNU GPL v3 or later

---

## Tier 1 — Mandatory Moodle Core Rules (Non-Negotiable)

These rules apply to every file in this plugin regardless of complexity or profile:

1. **Database Portability & DML API (Never Raw Driver SQL)**
   - Never assume a specific database engine (PostgreSQL, MariaDB, MySQL, Oracle, or MS SQL Server).
   - Always use Moodle's `$DB` DML API (`get_record`, `get_records`, `get_records_sql`, `insert_record`, `update_record`, `delete_records`) with `{table}` curly-brace placeholders and named parameters (`:param`).
   - Use `$DB->sql_concat()`, `$DB->sql_like()`, `$DB->sql_cast_to_char()`, and `$DB->get_in_or_equal()` instead of vendor-specific SQL functions.
   - Define and evolve schema exclusively via `db/install.xml` and `db/upgrade.php` using `xmldb_table` / `xmldb_field` / `xmldb_key` / `xmldb_index` and `$dbman` (`$DB->get_manager()`).

2. **Contextual Permissions & Access Control**
   - Always call `require_login(...)` before accessing user or course data.
   - Always enforce `require_capability()` in the **narrowest applicable context**:
     - Activity modules (`mod`): `\context_module::instance($cm->id)` with `require_login($course, true, $cm)`.
     - Course reports (`report`): `\context_course::instance($course->id)` with `require_login($course)`.
     - Blocks (`block`): `\context_block::instance($this->instance->id)` or the page context.
     - Site-wide tools/local pages (`tool`, `local`): `\context_system::instance()`.
   - Never validate a module-level or course-level capability against `\context_system::instance()`.
   - Always call `require_sesskey()` on mutating web actions and validate all inputs with `required_param()` / `optional_param()` and strict `PARAM_*` types.

3. **Core Moodle APIs Over Direct Table Queries**
   - Query user course enrolments with `enrol_get_all_users_courses()` / `enrol_get_my_courses()` rather than counting raw `{course}` rows.
   - Respect Moodle's Privacy API (`classes/privacy/provider.php`), Event API (`\core\event\base`), Task API (`\core\task\scheduled_task` / `\core\task\adhoc_task`), and Hook API (`db/hooks.php`).

4. **Strings, Templates, & Frontend Assets**
   - Zero hardcoded UI text: put every string in `lang/en/teste.php`, sorted alphabetically by key (AMOS-safe), and render via `get_string()` or `{{#str}}key, teste{{/str}}`.
   - Every Mustache template must include `@template mod_teste/<name>` and `Example context (json)`.
   - Place custom JavaScript in `amd/src/*.js` (compiled to `amd/build/*.min.js`) and invoke it from Mustache `{{#js}}` blocks via `require(['mod_teste/main'], ...)` with `{{uniqid}}` root IDs. Never embed raw `<script>` tags.
   - Put all CSS in `styles.css` (or `scss/pre.scss` + `scss/post.scss` for themes), scoped under `.mod-teste-*`.

5. **Coding Standards & Headers**
   - Every PHP file must include the Moodle GPLv3 header, a file-level PHPDoc block (`@package mod_teste`, `@copyright`, `@license`), and `defined('MOODLE_INTERNAL') || die();` (except web entrypoints that require `config.php`).
   - Bump `$plugin->version` in `version.php` whenever modifying `db/*` or `lang/*`.

---

## Tier 2 — Plugin Architecture (layered Profile)

This plugin uses the **layered** profile to separate Moodle glue from testable business logic:

1. **Thin Entrypoints (`index.php`, `view.php`, `lib.php`, `block_*.php`)**
   - Validate params, enforce `require_login()` + `require_capability()`, resolve services via `\core\di::get(...)`, and render output via `$OUTPUT->render(...)` or `$OUTPUT->render_from_template(...)`. No raw SQL or HTML strings.
2. **Domain Services (`classes/service/*_service.php`)**
   - Single source of truth for business logic and Moodle API/DML calls. Constructor-inject dependencies (e.g. `\moodle_database $db`) for autowiring with `\core\di::get()`.
3. **Immutable DTOs (`classes/dto/*_dto.php`)**
   - Typed data transfer objects with `to_array(): array` for Mustache or JSON serialization.
4. **Output Presenters & Mustache (`classes/output/*.php` + `templates/*.mustache`)**
   - Map DTOs to formatted template context (`format_string()`, `userdate()`, URLs). Zero SQL in presenters or templates.
5. **Moodle REST v2 Routes (`classes/route/api/*.php`)**
   - Thin PSR-7 handlers returning `payload_response`. Always use Moodle router path parameter types (`path_coursemodule`, `path_course`) and generate URLs via `\core\router\util::get_path_for_callable([...])->out(false)`.
   - Keep `#[unscoped_resource]` only for internal authenticated browser calls; switch to `#[scopeset(...)]` when exposing to OAuth2 clients.

---

## Tier 3 — Project Workflows & Mandatory Verification

### Scaffolding Helpers (if `moodleartisan` is installed)

```bash
vendor/bin/moodleartisan make:service|make:dto|make:presenter|make:route|make:external|make:task|make:event|make:observer|make:form|make:settings|make:capability|make:upgrade|make:generator|make:privacy|make:backup|make:report|make:test mod_teste <name>
vendor/bin/moodleartisan validate public/mod/teste
```

### Mandatory Verification After Every Edit

1. **Syntax check every touched PHP file:**
   ```bash
   php -l <path/to/file.php>
   ```
2. **If `version.php` or `db/*` changed, run CLI upgrade:**
   ```bash
   php admin/cli/upgrade.php --non-interactive
   ```
3. **Purge Moodle caches (required for hooks, routes, services, templates, and strings):**
   ```bash
   php admin/cli/purge_caches.php
   ```
4. **Run plugin PHPUnit tests (when PHPUnit is initialized):**
   ```bash
   vendor/bin/phpunit public/mod/teste/tests
   ```

## Activity Module (`mod`) Specific Notes

- **Language file:** Activity modules omit the `mod_` prefix (`lang/en/teste.php`).
- **Contextual security:** Every web entrypoint, REST v2 route (`path_coursemodule`), and External API method validates `require_login($course, true, $cm)` and `require_capability('mod/teste:view', \context_module::instance($cm->id))`.
- **Backup/Restore:** `FEATURE_BACKUP_MOODLE2` is enabled with working `backup/moodle2/` task and structure steps.
- **Database schema:** Main XMLDB table is `teste` in `db/install.xml`. Bump `$plugin->version` and add upgrade steps in `db/upgrade.php` using `upgrade_mod_savepoint()`.
