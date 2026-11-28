# Agents & Engineering Guidelines — KyuelKuest

![AI Ready](https://img.shields.io/badge/AI_Agents-Enabled-1B6835?style=flat-square)
![Stack](https://img.shields.io/badge/Stack-Laravel_13_%7C_Livewire_4_%7C_PGlite-A33F06?style=flat-square)
![Code Style](https://img.shields.io/badge/Style-Strict_PHP_8.4_%7C_Pint-0A666E?style=flat-square)
![Security](https://img.shields.io/badge/Security-Mandatory-B3151B?style=flat-square)

> [!IMPORTANT]
> **Purpose:** This file is the single mandatory handbook for **AI coding agents** and **human contributors** working on **KyuelKuest**. It merges agent rules, coding conventions, Windows/Herd CLI workflows, and developer security practices into one place. **Read this entire file before creating or editing any code.**
>
> - For product scope, MVP boundaries, 5-level curriculum, and content policies, see [`PRD.md`](./PRD.md).
> - For system topology, tech stack, PGlite sandbox design, 15-table DB schema, and infra security, see [`Architecture.md`](./Architecture.md).
> - For color tokens (`data-theme="dark"`), typography, full-width layouts, and visual assets, see [`Design_System.md`](./Design_System.md).

## Table of Contents

- [1. Before You Start](#1-before-you-start)
- [2. General Rules & Limitations](#2-general-rules--limitations)
- [3. Coding Conventions & Style Guide](#3-coding-conventions--style-guide)
- [4. Security & Best Practices](#4-security--best-practices)
- [5. Useful Commands](#5-useful-commands)
- [6. Need Help? / Troubleshooting](#6-need-help--troubleshooting)

---

## 1. Before You Start

Complete this mandatory pre-flight checklist before writing code, editing Blade views, or creating migrations:

- [ ] Read [`PRD.md`](./PRD.md) to verify the requested feature is **in scope** for the active phase (protect the Week 1 / 40-hour MVP boundary).
- [ ] Check [`Architecture.md`](./Architecture.md) for exact folder placement, service boundaries, and the 15-table database schema.
- [ ] Check [`Design_System.md`](./Design_System.md) before building or styling any Blade, Livewire, or CodeMirror component.
- [ ] Confirm you are working on a clean Git feature branch (never commit directly to `main`).
- [ ] Run `php artisan test` once to confirm a green baseline before making changes.

---

## 2. General Rules & Limitations

### § 2.1 Always Do vs. Never Do (AI Agents & Contributors)

| [DO] Always Do                                                                       | [DON'T] Never Do                                                                       |
| :----------------------------------------------------------------------------------- | :------------------------------------------------------------------------------------- |
| Make small, focused changes tied directly to the requested task                      | Refactor unrelated files or reformat untouched code unsolicited                        |
| Keep all UI inside the unified **Blade + Livewire 4 + Alpine.js** flow               | Introduce React/Vue/Inertia or build a separate SPA API unless approved                |
| Execute **all** learner SQL strictly inside the browser **PGlite Web Worker**        | Send or execute learner SQL strings against Laravel's application database             |
| Write portable migrations that work on **both SQLite (local) and PostgreSQL (prod)** | Write PostgreSQL-only raw SQL in migrations without a driver check                     |
| Use semantic CSS tokens (`--color-*`) and Lucide icons from `Design_System.md`       | Hardcode hex colors, fixed narrow page wrappers (`max-w-7xl`), or unicode emojis in UI |
| Externalize every UI label into `lang/en/` and `lang/id/` translation files          | Hardcode untranslated English strings directly inside Blade templates                  |
| Write or update Pest feature/unit tests for every bug fix and new feature            | Delete, skip (`->skip()`), or weaken existing tests to force a green build             |
| Keep `[VERIFY]` tags intact until a human confirms the fact or license               | Copy copyrighted tutorial text, paid textbook passages, or unlicensed datasets         |
| Ask before adding new Composer or npm packages                                       | Install redundant libraries when Laravel, Livewire, Flux, or Alpine already solves it  |
| Keep local development compatible with **Windows + VS Code + Laravel Herd**          | Introduce scripts or workflows that require Docker or WSL to run locally               |

> [!CAUTION]
> **Restricted Files — Require Explicit Human Approval Before Editing:**
>
> - `database/migrations/*` _(never edit an already-applied migration; always create a new migration)_
> - `app/Policies/*`, `app/Http/Middleware/*`, and `config/fortify.php` _(authentication & RBAC boundaries)_
> - `app/Models/User.php` `canAccessPanel()` _(Filament Admin Panel access gate)_
> - `resources/js/playground/pglite-worker.js` _(browser sandbox isolation & 5-second timeout guard)_
> - `.github/workflows/*` and production deployment configs (`Dockerfile`, `render.yaml`)

---

## 3. Coding Conventions & Style Guide

### § 3.1 Naming Conventions

| Target                                      | Convention                                 | KyuelKuest Example                                      |
| :------------------------------------------ | :----------------------------------------- | :------------------------------------------------------ |
| **PHP Classes, Models, Services, Enums**    | `PascalCase` (singular for Models)         | `Lesson.php`, `GamificationService.php`, `GameType.php` |
| **Livewire Components (Class / View)**      | `PascalCase` class / `kebab-case` Blade    | `SqlPlayground.php` / `sql-playground.blade.php`        |
| **Blade Reusable Components**               | `kebab-case`                               | `resources/views/components/xp-pill.blade.php`          |
| **PHP Methods & Variables**                 | `camelCase`                                | `awardExerciseXp()`, `$activeLocale`                    |
| **JavaScript Modules & Functions**          | `kebab-case` files / `camelCase` functions | `auto-grader.js`, `normalizeResultRows()`               |
| **Database Tables & Columns**               | `snake_case` (plural tables)               | `user_exercise_completions`, `order_sensitive`          |
| **Environment Variables & Constants**       | `UPPER_SNAKE_CASE`                         | `APP_KEY`, `DB_CONNECTION`, `MAX_QUERY_MS`              |
| **Web Routes & Slugs**                      | `kebab-case` (clean nouns)                 | `/lessons/{slug}`, `/games/detective/{slug}`            |
| **Translation Keys (`lang/en`, `lang/id`)** | `snake_case` nested by domain              | `__('playground.run_query')`, `__('nav.roadmap')`       |

### § 3.2 Code Quality Guidelines

- **Strict PHP Typing:** Start every new PHP file in `app/` with `declare(strict_types=1);`. Always declare parameter types, return types, and PHP backed Enums (`app/Enums/`) instead of magic strings like `'published'` or `'detective'`.
- **Thin Components, Focused Services:** Keep Controllers and Livewire components short and readable. Put business logic—such as XP calculation, streak updates, badge checks, and `ID -> EN` locale fallback—inside dedicated classes under `app/Services/`.
- **Small, Clear Functions:** Aim for methods under `40` lines with early returns instead of deeply nested `if/else` blocks. Add brief comments explaining _why_ a non-obvious rule exists (especially in the auto-grader normalization logic).
- **Structured Error Handling:** Never use empty `catch (\Throwable $e) {}` blocks. Log structured context (`Log::warning('...', ['exercise_id' => $id])`) without logging passwords, tokens, or sensitive user PII, and return a clear localized message to the UI.
- **Database Performance (N+1 Prevention):** Always eager-load relationships (`Level::with('modules.lessons.translations')`) and keep `Model::preventLazyLoading(! app()->isProduction())` enabled during local development so accidental N+1 queries are caught immediately.
- **UI & Bilingual Discipline:**
  - Use full viewport width (`w-full`) on outer shells and cap only long reading paragraphs at `max-w-[68ch]` per [`Design_System.md`](./Design_System.md).
  - Never hardcode fixed button widths; leave room for Indonesian labels (`15%–25%` longer than English).
  - Use Blade's `{{ __('...') }}` helper for every UI string and add matching keys to both `lang/en/` and `lang/id/` in the same commit.
- **Formatting:** Run **Laravel Pint** (`vendor/bin/pint`) for PHP and **Prettier / ESLint** for `resources/js/playground/*` before finishing any task.

### § 3.3 Commit Message Standard (Conventional Commits)

```text
<type>(<scope>): <short imperative summary>

Allowed types: feat, fix, docs, style, refactor, test, content, chore

Examples:
feat(playground): add 5-second timeout watchdog to pglite web worker
fix(gamification): prevent duplicate xp when re-submitting solved exercise
content(level-1): add indonesian translation for primary and foreign keys lesson
test(auth): verify non-admin learners receive 403 on filament admin routes
docs(agents): clarify portable sqlite and postgresql migration rules
```

---

## 4. Security & Best Practices

> [!NOTE]
> **Security Policy Purpose:** Ensure every line of PHP, Blade, and JavaScript upholds defense-in-depth, preserves strict isolation between learner SQL and the application database, prevents secret leakage, and protects learner accounts. Infrastructure-level security (TLS, RBAC matrix, threat model) lives in [`Architecture.md`](./Architecture.md).

### § 4.1 Core Principles

1. **Zero Server-Side Learner SQL:** Learner queries run **only** inside browser-side PGlite WebAssembly. Never create a Laravel route, Livewire action, or Artisan command that runs learner-submitted SQL against the app database.
2. **Never Trust Client Input:** Validate every request, form input, and Livewire action argument on the server using Laravel validation rules. Never trust client-supplied `user_id`, `role`, or `xp_reward`.
3. **Least Privilege:** Only expose data the current user needs (e.g., never pass other users' emails or hidden admin fields to Livewire public properties).
4. **Fail Closed:** If authentication, role checks, or validation fail unexpectedly, deny the action immediately (`403` / `401`).

### § 4.2 Enrollment & Secrets Management

- **Local & CI Credentials:** Store all local secrets strictly in `.env` (already in `.gitignore`). Keep `.env.example` updated with **empty or dummy placeholder values only** so new setups know which keys are required.
- **Hosting & CI Runners:** Provision separate, revocable credentials for Render, Neon PostgreSQL, and your email provider (Resend/Brevo). Never reuse your personal login password or production database URL for local development.

> [!WARNING]
> **Zero-Tolerance Secret Rule:** Never hardcode `APP_KEY`, database passwords, SMTP/Resend API keys, or personal tokens in source code, seeders, tests, screenshots, or Git commits. If a secret is ever accidentally committed:
>
> 1. **Rotate/revoke** the leaked key immediately at the provider dashboard (Neon / Render / Resend).
> 2. Generate a fresh key (`php artisan key:generate` if `APP_KEY` leaked) and update production environment variables.
> 3. Scrub the secret from Git history if the repository is public.

### § 4.3 Backend, Livewire & Frontend Security Checklist

Complete this checklist on every feature or PR (technical terms explained in plain language for solo-beginner clarity):

- [ ] **SQL Injection Prevention (Anti-SQLi):** Use Eloquent ORM or parameterized bindings (`DB::select('... WHERE id = ?', [$id])`) for all application queries. Never concatenate variables into `DB::raw()` or `whereRaw()`.
- [ ] **Cross-Site Scripting Prevention (Anti-XSS):** Always use escaped Blade output `{{ $value }}` instead of raw `{!! $value !!}`. When rendering Lesson Markdown (`analogy_md`, `technical_md`), always pass it through CommonMark with `html_input => 'strip'` and `allow_unsafe_links => false` so malicious `<script>` tags cannot execute.
- [ ] **Cross-Site Request Forgery (Anti-CSRF):** Keep Laravel 13's `PreventRequestForgery` middleware active on all `web` routes and include `@csrf` in every non-Livewire HTML `<form>`. Never add broad exceptions to CSRF protection.
- [ ] **Authorization & Ownership Checks (Anti-IDOR):** _IDOR (Insecure Direct Object Reference)_ happens when User A changes an ID in a request to read or modify User B's data. Always derive the owner from `auth()->id()`, scope progress queries to the logged-in user, and protect Admin routes with `FilamentUser::canAccessPanel()` (`$this->role === UserRole::Admin && $this->is_active`).
- [ ] **Livewire Property & Gamification Integrity:** Mark immutable IDs on Livewire components with `#[Locked]` (e.g., `#[Locked] public int $exerciseId;`). When recording an exercise pass, look up `xp_reward` from the database (`Exercise::findOrFail($this->exerciseId)`) and rely on the `UNIQUE(user_id, exercise_id)` database constraint inside a transaction so replayed requests cannot grant infinite XP.
- [ ] **Mass Assignment Protection:** Explicitly define `protected $fillable = [...]` on every Eloquent model. Never include `role`, `is_active`, or `xp_total` in user-editable profile forms.
- [ ] **Rate Limiting:** Apply `throttle` middleware to login, registration, password reset, locale switching, and exercise/quiz submission endpoints to stop spam or brute-force attempts.
- [ ] **Safe Production Errors:** Ensure `APP_DEBUG=false` and `APP_ENV=production` on live hosting so stack traces, SQL table names, and environment variables are never shown to visitors.

### § 4.4 Incident Reporting

If a security vulnerability, exposed secret, or broken authorization check is discovered:

1. **Do NOT** post live credentials, exploit payloads, or production database URLs in public GitHub issues, Discord servers, or screenshots.
2. Document reproduction steps privately and report to the repository owner via **`[security@yourdomain.com or GitHub Private Security Advisories]`**.

|    Severity    | Examples                                                                                             |                        Target Response Window                         |
| :------------: | :--------------------------------------------------------------------------------------------------- | :-------------------------------------------------------------------: |
| **[CRITICAL]** | Exposed production DB password/`APP_KEY`, Admin Panel auth bypass, learner SQL reaching app DB       | `< 2 hours` _(take affected route offline & rotate keys immediately)_ |
|   **[HIGH]**   | IDOR allowing user progress tampering, stored XSS in lessons, privilege escalation to `admin`        |                             `< 24 hours`                              |
|  **[MEDIUM]**  | Missing rate limit on progress endpoint, minor XP replay edge case, verbose non-secret error message |                          `< 5 business days`                          |

---

## 5. Useful Commands

All commands below run natively in **Windows PowerShell / VS Code Integrated Terminal** with **Laravel Herd** (no Docker or WSL needed).

| Action                          | Command                            | Notes                                                                                                                                                                        |
| :------------------------------ | :--------------------------------- | :--------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Install PHP & JS packages**   | `composer install && npm install`  | Uses committed lockfiles cleanly                                                                                                                                             |
| **Start full local dev stack**  | `composer run dev`                 | Starts Vite + local dev watchers _(Herd serves `http://kyuelkuest.test` automatically)_ `[VERIFY: Confirm composer.json "dev" script after Laravel 13 starter kit install.]` |
| **Start Vite frontend only**    | `npm run dev`                      | Hot-reloads Tailwind v4 CSS, Blade, and PGlite/CodeMirror JS                                                                                                                 |
| **Format PHP code (Pint)**      | `vendor/bin/pint`                  | Auto-formats PHP to Laravel standard (`vendor/bin/pint --test` for dry run)                                                                                                  |
| **Run automated tests (Pest)**  | `php artisan test`                 | Runs Unit & Feature test suites against an isolated in-memory SQLite test DB                                                                                                 |
| **Run migrations & seeders**    | `php artisan migrate --seed`       | Builds local tables and seeds Levels 1–2, Detective Case #1, and starter badges                                                                                              |
| **Fresh DB reset (Local only)** | `php artisan migrate:fresh --seed` | Wipes & rebuilds local SQLite DB — **never run on production**                                                                                                               |
| **Clear framework caches**      | `php artisan optimize:clear`       | Fixes stale views, routes, config, or translation caches                                                                                                                     |
| **Production asset build**      | `npm run build`                    | Compiles minified CSS/JS + PGlite worker assets for deployment                                                                                                               |

```powershell
# Mandatory verification check before committing a major feature or ending an AI session:
vendor/bin/pint --test; php artisan test; npm run build
```

---

## 6. Need Help? / Troubleshooting

<details>
<summary><strong>[ISSUE] Migration works locally on SQLite, but fails on Neon PostgreSQL</strong></summary>

1. Check if the migration uses `change()` or column modifiers that behave differently between SQLite and PostgreSQL, or uses raw SQL syntax specific to one engine.
2. Avoid raw `ENUM` DDL statements; store enums as `string('role', 20)` validated by PHP Backed Enums + application validation (as specified in `Architecture.md`).
3. Keep JSON columns defined with Laravel's `$table->json(...)` helper rather than raw `jsonb` SQL unless guarded by `if (DB::getDriverName() === 'pgsql')`.

</details>

<details>
<summary><strong>[ISSUE] PGlite WebAssembly fails to load or throws a Vite bundling error</strong></summary>

1. Verify `vite.config.js` excludes `@electric-sql/pglite` from Vite dependency pre-bundling (`optimizeDeps: { exclude: ['@electric-sql/pglite'] }`) and sets `worker: { format: 'es' }`.
2. Restart `npm run dev` and hard-refresh the browser (`Ctrl + Shift + R`) to clear stale worker caches.
3. Check the browser DevTools Console -> **Network** tab to ensure the `.wasm` and `.data` assets return `200 OK` with proper MIME types (`application/wasm`).

</details>

<details>
<summary><strong>[ISSUE] Filament v5 or Tailwind v4 styles look broken after installing a package</strong></summary>

1. Run `php artisan filament:upgrade` and `php artisan optimize:clear`.
2. Confirm `resources/css/app.css` includes `@custom-variant dark (&:where([data-theme="dark"], [data-theme="dark"] *));` so Dark Mode classes respond to `data-theme="dark"`.
3. Re-run `npm run dev` (or `npm run build`) to regenerate compiled CSS utilities.

</details>

<details>
<summary><strong>[ISSUE] Switching between EN and ID does not update some labels or lesson content</strong></summary>

1. Confirm `SetLocaleMiddleware` is registered in the `web` middleware group.
2. Check that the missing UI key exists in **both** `lang/en/*.php` and `lang/id/*.php`.
3. For lessons, verify `lesson_translations` has a row with `locale = 'id'` and `is_complete = true`; otherwise `CurriculumService` intentionally falls back to `en` with a fallback notice.

</details>

<details>
<summary><strong>[ISSUE] Livewire returns "419 Page Expired" locally on Laravel Herd</strong></summary>

1. Ensure `APP_URL` in `.env` matches the exact Herd URL you opened in the browser (e.g., `http://kyuelkuest.test` vs `https://kyuelkuest.test`).
2. Confirm `SESSION_DRIVER=database` has the `sessions` table migrated (`php artisan migrate`), or temporarily test with `SESSION_DRIVER=file`.
3. Clear browser cookies for `kyuelkuest.test` and run `php artisan config:clear`.

</details>

### Project Documentation Map

- **What & Why (Product & Curriculum):** [`PRD.md`](./PRD.md)
- **System, PGlite Sandbox, Schema & Infra Security:** [`Architecture.md`](./Architecture.md)
- **Visual Tokens, Full-Width Layouts & Assets:** [`Design_System.md`](./Design_System.md)
- **Engineering Rules & Security (This File):** [`Agents.md`](./Agents.md)
- **Maintainer Contact:** `[Solo Developer Name / GitHub Handle]`
