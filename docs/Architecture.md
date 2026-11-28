# System Architecture & Database Schema — KyuelKuest

![Architecture](https://img.shields.io/badge/Pattern-Modular_Monolith-2563EB?style=flat-square)
![Backend](https://img.shields.io/badge/Backend-Laravel_13_%7C_PHP_8.3+-DC2626?style=flat-square)
![Frontend](https://img.shields.io/badge/Frontend-Livewire_4_%7C_Blade_%7C_Alpine.js-4F46E5?style=flat-square)
![Database](<https://img.shields.io/badge/App_DB-PostgreSQL_16_(SQLite_Local)-336791?style=flat-square>)
![Sandbox](<https://img.shields.io/badge/SQL_Sandbox-PGlite_(WASM_Web_Worker)-0F766E?style=flat-square>)
![Security](https://img.shields.io/badge/Security-TLS_1.3_%7C_Zero_Server_SQL-15803D?style=flat-square)

> [!IMPORTANT]
> **Document Scope:** This document is the single source of truth for **KyuelKuest's System Architecture, Tech Stack, SQL Sandbox Design, SQL Dialect Comparison, Database Schema, and Infrastructure Security**.
>
> - For product vision, 5-level curriculum roadmap, 7-part lesson blueprint, and MVP scope, see [`PRD.md`](./PRD.md).
> - For color tokens, typography, and full-width responsive UI guidelines, see [`Design_System.md`](./Design_System.md).
> - For AI agent rules, coding conventions, and developer security practices, see [`Agents.md`](./Agents.md).

## Table of Contents

- [1. System Overview](#1-system-overview)
- [2. Tech Stack](#2-tech-stack)
- [3. Folder Structure](#3-folder-structure)
- [4. Data Flow & Inter-service Data](#4-data-flow--inter-service-data)
- [5. Database Schema](#5-database-schema)
- [6. System Security Architecture](#6-system-security-architecture)
- [7. Technical Decisions (ADR)](#7-technical-decisions-adr)
- [8. Scalability & Future Considerations](#8-scalability--future-considerations)

---

## 1. System Overview

**KyuelKuest** uses a **Modular Monolith** architecture built on **Laravel 13**, paired with a **Client-Side WebAssembly SQL Sandbox** running directly inside the learner's browser.

In plain terms:

- **Laravel 13 (Server)** handles accounts, bilingual curriculum pages (`EN`/`ID`), quizzes, XP/streaks/badges, game metadata, and the Admin Panel.
- **PGlite in a Web Worker (Browser)** runs an actual, isolated **PostgreSQL** engine inside the learner's own browser memory. Learner SQL queries **never travel to the server** and **never touch the application database**.

```mermaid
flowchart LR
    subgraph Browser["Learner Browser (Client Device)"]
        UI["Blade + Livewire 4 + Alpine.js UI"]
        Editor["CodeMirror 6 SQL Editor"]
        Worker["Web Worker: PGlite (PostgreSQL WASM)"]
        Grader["Result-Comparison Auto-Grader"]
        UI <--> Editor
        Editor -->|SQL String| Worker
        Worker -->|Result Table / Error| Grader
        Grader -->|Pass/Fail + Diff| UI
    end

    subgraph Cloud["Application Server & Managed Data"]
        Edge["HTTPS / TLS 1.3 Reverse Proxy"]
        App["Laravel 13 App (Livewire + Fortify + Filament v5)"]
        AppDB[("Application DB: PostgreSQL (Prod) / SQLite (Local)")]
        Cache[("Cache & Sessions: DB / File -> Valkey/Redis")]
    end

    UI <-->|"HTTPS (HTML / Livewire JSON — NO Learner SQL Executed)"| Edge
    Edge <--> App
    App <--> AppDB
    App <--> Cache
```

### § 1.1 Hard Isolation Guarantee

| Concern                          | Application Database (Server)                            | Learner SQL Sandbox (Browser)                                                  |
| :------------------------------- | :------------------------------------------------------- | :----------------------------------------------------------------------------- |
| **Engine**                       | PostgreSQL 16 (Prod) / SQLite (Local Dev)                | **PGlite** (PostgreSQL compiled to WebAssembly)                                |
| **Where It Runs**                | Managed cloud database (Neon)                            | Inside the learner's browser tab (Web Worker)                                  |
| **What It Stores**               | Users, lessons, exercises, quizzes, progress, XP, badges | Temporary practice tables loaded from `setup_sql`                              |
| **Learner Access**               | **NONE** (only parameterized Eloquent queries)           | Full SQL freedom (`SELECT`, `INSERT`, `UPDATE`, `DELETE`, `CREATE`, `EXPLAIN`) |
| **Reset / Failure Blast Radius** | Protected by backups & constraints                       | Clicking "Reset" destroys and recreates an in-memory instance in milliseconds  |

### § 1.2 Taught SQL Dialect & Cross-Dialect Comparison

KyuelKuest teaches **PostgreSQL** as its single primary dialect across Levels 1–5. Where real-world jobs use other engines, lessons include concise **"Dialect Notes"** summarizing differences using the reference matrix below:

| SQL Feature                     | **PostgreSQL (Taught)**                             | **MySQL 8**                                          | **SQLite 3**                                   | **SQL Server (T-SQL)**                                     |
| :------------------------------ | :-------------------------------------------------- | :--------------------------------------------------- | :--------------------------------------------- | :--------------------------------------------------------- |
| **Auto-Increment Key**          | `GENERATED ALWAYS AS IDENTITY` / `SERIAL`           | `AUTO_INCREMENT`                                     | `INTEGER PRIMARY KEY`                          | `IDENTITY(1,1)`                                            |
| **Limit Rows**                  | `LIMIT 10 OFFSET 5`                                 | `LIMIT 10 OFFSET 5`                                  | `LIMIT 10 OFFSET 5`                            | `SELECT TOP 10` or `OFFSET 5 ROWS FETCH NEXT 10 ROWS ONLY` |
| **String Concatenation**        | `'a' \|\| 'b'` or `CONCAT()`                        | `CONCAT('a', 'b')` (`\|\|` is logical OR by default) | `'a' \|\| 'b'`                                 | `'a' + 'b'` or `CONCAT()`                                  |
| **Case-Insensitive Match**      | `ILIKE`                                             | `LIKE` (case-insensitive under default collation)    | `LIKE` (ASCII case-insensitive)                | `LIKE` (depends on collation)                              |
| **Date Truncation (Analytics)** | `DATE_TRUNC('month', created_at)`                   | `DATE_FORMAT(created_at, '%Y-%m-01')`                | `strftime('%Y-%m-01', created_at)`             | `DATETRUNC(month, created_at)`                             |
| **Boolean Type**                | Native `BOOLEAN` (`TRUE` / `FALSE`)                 | Alias for `TINYINT(1)` (`1` / `0`)                   | Stored as integer `1` / `0`                    | `BIT` (`1` / `0`)                                          |
| **Type Enforcement**            | Strict static typing                                | Strict (when strict mode enabled)                    | Dynamic / flexible typing                      | Strict static typing                                       |
| **CTEs & Window Functions**     | Full modern support (incl. `FILTER`, `DISTINCT ON`) | Supported (since MySQL 8.0)                          | Supported (since 3.25; fewer analytic helpers) | Full support                                               |

---

## 2. Tech Stack

Every tool below is chosen for **zero-Docker Windows + VS Code ergonomics**, **one unified Laravel templating flow**, **free/low-cost launch**, and **clean future scaling**.

| Layer                     | Recommended Choice                                                                                     |       Target Version        | Why This Choice Fits KyuelKuest                                                                                                                                                                                                                                                |
| :------------------------ | :----------------------------------------------------------------------------------------------------- | :-------------------------: | :----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Runtime**               | **PHP**                                                                                                | `8.4` (`8.3–8.5` supported) | Required by Laravel 13; fast modern typing and performance.                                                                                                                                                                                                                    |
| **Backend Framework**     | **Laravel**                                                                                            |           `13.x`            | Mature conventions, Eloquent ORM, built-in localization, validation, rate limiting, and `PreventRequestForgery` middleware.                                                                                                                                                    |
| **Frontend & Templating** | **Blade + Livewire 4 + Alpine.js + Flux UI (Free)**                                                    |       `Livewire 4.x`        | Ships inside Laravel 13's official Livewire Starter Kit. Keeps 100% of UI inside one Laravel templating flow (no separate React/API codebase) while Alpine.js bridges smoothly to the in-browser PGlite worker.                                                                |
| **Styling**               | **Tailwind CSS**                                                                                       |            `4.x`            | Utility-first CSS configured directly in CSS (`@theme`), matching Laravel 13 and Filament v5.                                                                                                                                                                                  |
| **SQL Code Editor**       | **CodeMirror 6** (`@codemirror/lang-sql`)                                                              |            `6.x`            | Lightweight, mobile-friendly, accessible SQL editor with PostgreSQL syntax highlighting and `Ctrl/Cmd+Enter` shortcuts (much lighter than Monaco).                                                                                                                             |
| **Browser SQL Engine**    | **PGlite** (`@electric-sql/pglite`)                                                                    | `latest` (`< 3 MB` gzipped) | Real PostgreSQL compiled to WebAssembly; runs inside a Web Worker with zero server load and 100% isolation.                                                                                                                                                                    |
| **Authentication**        | **Laravel Fortify** (via Starter Kit)                                                                  |          Built-in           | Production-tested session-cookie auth (register, login, password reset, email verification, optional 2FA) with zero extra paid auth vendors.                                                                                                                                   |
| **Admin Panel**           | **Filament**                                                                                           |     `5.x` (`>= 5.4.0`)      | Official Livewire 4 + Laravel 13 + Tailwind v4 compatibility. Generates full Admin CRUD for levels, bilingual lessons, exercises, quizzes, games, datasets, and users in hours instead of days. `[VERIFY: Confirm exact Filament v5 composer constraint during installation.]` |
| **Application Database**  | **PostgreSQL** (Prod) / **SQLite** (Local Dev)                                                         |    `PG 16+` / `SQLite 3`    | SQLite requires zero setup on Windows; Neon Free PostgreSQL provides managed production Postgres (`$0/mo`, 1 GB storage, built-in pooling). Migrations stay portable across both.                                                                                              |
| **Local Dev (Windows)**   | **Laravel Herd (Free Edition)** + **VS Code**                                                          |           Latest            | Native Windows app bundling PHP, Nginx, Composer, Node.js, and `.test` domains—**no Docker or WSL required**.                                                                                                                                                                  |
| **Hosting (MVP → Scale)** | **Render Free Web Service + Neon Free PG** _(MVP `$0`)_ → **Laravel Cloud Starter** _(Scale `$5+/mo`)_ |              —              | Render builds from a repo `Dockerfile` in the cloud (no local Docker needed). Upgrading later to Laravel Cloud removes idle spin-down and adds autoscaling. `[VERIFY: Check current free-tier limits on Render and Neon before deployment.]`                                   |

---

## 3. Folder Structure

Follows standard Laravel 13 conventions with clear domain grouping so a solo beginner (and AI coding agents) can locate files predictably:

```text
kyuelkuest/
├── docs/                                # Core project docs (PRD, Architecture, Design_System, Agents)
├── app/
│   ├── Enums/                           # Typed PHP enums (UserRole, GameType, ExerciseCheckType, ContentStatus)
│   ├── Filament/
│   │   └── Resources/                   # Admin Panel CRUD resources (Level, Module, Lesson, Dataset, GameCase, User)
│   ├── Http/
│   │   ├── Controllers/                 # Thin route controllers (LocaleSwitchController, etc.)
│   │   └── Middleware/                  # SetLocaleMiddleware, EnsureUserIsActive
│   ├── Livewire/
│   │   ├── Curriculum/                  # RoadmapPage, LessonViewer, QuizPanel
│   │   ├── Playground/                  # SqlPlayground (bridges Livewire progress <-> Alpine/PGlite)
│   │   ├── Games/                       # DetectiveGamePlayer, (Phase 2: TimedChallengePlayer)
│   │   └── Dashboard/                   # LearnerDashboard, ProfileSettings
│   ├── Models/                          # Eloquent models (User, Level, Module, Lesson, Dataset, Exercise, etc.)
│   ├── Policies/                        # Authorization policies (AdminPolicy, ProgressPolicy)
│   └── Services/
│       ├── GamificationService.php      # Idempotent XP awards, streak calculation, badge unlocking
│       ├── CurriculumService.php        # Locale fallback (id -> en) & progress aggregation
│       └── LocalizationService.php      # Helper for resolving JSON bilingual fields cleanly
├── database/
│   ├── factories/                       # Test data factories
│   ├── migrations/                      # Portable Laravel migrations (SQLite + PostgreSQL compatible)
│   └── seeders/                         # Level 1-2 lessons, synthetic datasets, Detective Case #1, starter badges
├── lang/
│   ├── en/                              # English UI translation strings (nav.php, playground.php, auth.php)
│   └── id/                              # Indonesian UI translation strings (100% parity with en/)
├── resources/
│   ├── css/
│   │   └── app.css                      # Tailwind CSS v4 + Design_System.md semantic tokens
│   ├── js/
│   │   ├── app.js                       # Entry point
│   │   ├── playground/
│   │   │   ├── sql-editor.js            # CodeMirror 6 PostgreSQL editor setup
│   │   │   ├── pglite-worker.js         # Isolated Web Worker running PGlite + 5s timeout guard
│   │   │   ├── auto-grader.js           # Result-set normalization & comparison engine
│   │   │   └── error-translator.js      # Beginner-friendly hints for common PostgreSQL errors (EN/ID)
│   └── views/
│       ├── components/                  # Reusable Blade UI components (follows Design_System.md)
│       ├── layouts/                     # Full-width app shell & auth layouts
│       └── livewire/                    # Livewire component templates
├── routes/
│   └── web.php                          # All web routes (grouped by guest, auth, locale)
├── tests/
│   ├── Feature/                         # Auth, RBAC, XP idempotency, streak logic, locale fallback tests
│   └── Unit/                            # Gamification & service unit tests
├── .env.example                         # Safe template of environment variables
└── Agents.md                            # Mandatory coding rules & AI agent instructions
```

---

## 4. Data Flow & Inter-service Data

### § 4.1 Interactive Exercise Execution & Auto-Grading Lifecycle

Notice how learner SQL execution stays **entirely inside the browser**, and only lightweight completion metadata is sent to Laravel when the learner passes:

```mermaid
sequenceDiagram
    autonumber
    actor Learner
    participant UI as Livewire + Alpine UI
    participant Worker as PGlite Web Worker (Browser)
    participant Grader as Result Auto-Grader (Browser)
    participant App as Laravel 13 Server
    participant DB as Application Database

    Learner->>UI: Opens Lesson & Exercise
    UI->>App: GET /lessons/{slug} (Active Locale)
    App->>DB: Fetch Lesson Translation (fallback ID->EN) + Exercise + Dataset setup_sql
    DB-->>App: Normalized Models
    App-->>UI: Render Lesson + Playground Payload

    UI->>Worker: Initialize in-memory PGlite & run setup_sql
    Worker-->>UI: Sandbox Ready + Table Schema Preview

    Learner->>UI: Writes SQL & clicks "Run / Check" (Ctrl+Enter)
    UI->>Worker: Execute Learner SQL (5s timeout guard)
    alt SQL Syntax Error or Timeout
        Worker-->>UI: Raw PostgreSQL Error
        UI-->>Learner: Show Raw Error + Friendly Beginner Hint (EN/ID)
    else Query Succeeds
        Worker-->>Grader: Learner Result Table (or post-DML table state)
        Worker-->>Grader: Expected Result Table (from reference_solution_sql on fresh snapshot)
        Grader->>Grader: Normalize types, column values & row order (per order_sensitive flag)
        alt Result Mismatch
            Grader-->>UI: Diff Summary (e.g., row count / value mismatch)
            UI-->>Learner: Display Output Table + Actionable Feedback
        else Result Matches
            Grader-->>UI: Passed!
            UI->>App: Livewire Action: recordExercisePass(exerciseId, submittedSql, hintsUsed)
            App->>App: Verify Auth, CSRF & Rate Limit
            App->>DB: Transaction: Upsert completion, award one-time XP, update streak & badges
            DB-->>App: Updated XP, Streak & Newly Unlocked Badges
            App-->>UI: Livewire Re-render (XP Toast + Next Step)
        end
    end
```

### § 4.2 Result-Comparison Auto-Grader Rules

To fulfill `PRD.md` **F-03** (accepting different valid SQL approaches):

1. **Fresh Snapshot Comparison:** Whenever **Check Answer** is clicked, the Web Worker resets the in-memory dataset from `setup_sql`, executes the learner's query, captures output, resets again, and executes `reference_solution_sql` so both run against identical initial rows.
2. **Two Check Modes (`check_type`):**
   - `select_result`: Compares the returned rows and columns directly.
   - `dml_state` _(for `INSERT`, `UPDATE`, `DELETE`)_: Runs the learner's statement, then runs the exercise's `verify_query_sql` (e.g., `SELECT * FROM students ORDER BY id`) and compares that final table state against the reference solution's final state.
3. **Normalization Rules:**
   - Values are normalized before comparison (e.g., numeric `10.00` vs `10`, trimmed whitespace where appropriate, consistent `NULL` representation).
   - If `order_sensitive = false` (default when `ORDER BY` is not required), rows from both result sets are canonically sorted before comparison so valid queries with different row ordering still pass.
   - If `order_sensitive = true` (e.g., `ORDER BY` or `TOP N` exercises), exact row sequence is strictly verified.
   - Column aliases are ignored unless `strict_column_names = true` (used specifically in Alias lessons).

### § 4.3 Bilingual Resolution Flow (`EN` / `ID`)

1. Active locale is resolved by `SetLocaleMiddleware` in priority order: **Authenticated user's `preferred_locale`** → **Session cookie `locale`** → **Default (`en`)**.
2. Static UI strings load from Laravel's `lang/en/*.php` and `lang/id/*.php`.
3. Compact bilingual database fields (`levels.title`, `exercises.prompt`, `badges.name`) store JSON `{"en": "...", "id": "..."}` and resolve via `LocalizationService::pick($json, $locale)` with automatic fallback to `en`.
4. Full 7-part lesson content loads from `lesson_translations` for the active locale; if `id` is missing or incomplete, `CurriculumService` returns the `en` translation alongside a boolean flag (`is_fallback = true`) so the UI shows a non-intrusive notice.

### § 4.4 External & Third-Party Service Contracts

| Integration                                              |                  Protocol                  |    Direction    | Purpose                                       | Failure Handling                                                                       |
| :------------------------------------------------------- | :----------------------------------------: | :-------------: | :-------------------------------------------- | :------------------------------------------------------------------------------------- |
| **Transactional Email** (e.g., Resend / Brevo Free Tier) |             HTTPS REST / SMTP              |    Outbound     | Password resets & optional email verification | Logged to Laravel log; user prompted to retry; local dev uses `log` mail driver        |
| **Neon Serverless PostgreSQL**                           |           TLS TCP (`pgbouncer`)            | Bi-directional  | Production application database               | Connection retry with sensible timeout; graceful `503` maintenance page if unreachable |
| **PGlite WASM Assets**                                   | HTTPS Static (Self-hosted via Vite or CDN) | Client Download | Browser PostgreSQL runtime (`< 3 MB` gzipped) | Cached aggressively in browser; clear offline/retry banner if WASM fails to load       |

---

## 5. Database Schema

The schema uses **15 core domain tables** (staying cleanly under the 15–20 table split threshold in `Requirements.md`), plus Laravel's standard framework tables (`sessions`, `password_reset_tokens`, `cache`, `jobs`).

### § 5.1 Entity-Relationship Diagram

```mermaid
erDiagram
    USERS ||--o{ USER_LESSON_PROGRESS : tracks
    USERS ||--o{ USER_EXERCISE_COMPLETIONS : submits
    USERS ||--o{ USER_GAME_PROGRESS : plays
    USERS ||--o{ USER_BADGES : earns

    LEVELS ||--|{ MODULES : contains
    MODULES ||--|{ LESSONS : contains
    LESSONS ||--|{ LESSON_TRANSLATIONS : localized_in
    LESSONS ||--o{ EXERCISES : includes
    LESSONS ||--o{ QUIZ_QUESTIONS : includes
    LESSONS ||--o{ USER_LESSON_PROGRESS : tracked_by

    DATASETS ||--o{ EXERCISES : seeds
    DATASETS ||--o{ GAME_CASES : seeds

    EXERCISES ||--o{ USER_EXERCISE_COMPLETIONS : solved_in

    LEVELS ||--o{ GAME_CASES : unlocks_or_tags
    GAME_CASES ||--|{ GAME_STEPS : consists_of
    GAME_CASES ||--o{ USER_GAME_PROGRESS : tracked_by

    BADGES ||--o{ USER_BADGES : granted_via

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role "learner | admin"
        string preferred_locale "en | id"
        int xp_total "DEFAULT 0"
        int current_streak "DEFAULT 0"
        int longest_streak "DEFAULT 0"
        date last_activity_date
        boolean leaderboard_opt_in "DEFAULT false"
        boolean is_active "DEFAULT true"
    }

    LEVELS {
        bigint id PK
        string slug UK
        int order_index
        json title "en, id"
        json description "en, id"
        boolean is_published
    }

    MODULES {
        bigint id PK
        bigint level_id FK
        string slug UK
        int order_index
        json title "en, id"
        json description "en, id"
        boolean is_published
    }

    LESSONS {
        bigint id PK
        bigint module_id FK
        string slug UK
        int order_index
        string status "draft | published"
        int xp_reward
        json sources_json "official doc URLs"
    }

    LESSON_TRANSLATIONS {
        bigint id PK
        bigint lesson_id FK
        string locale "en | id"
        string title
        json objectives_json
        text analogy_md
        text technical_md
        json examples_json
        json mistakes_json
        boolean is_complete
    }

    DATASETS {
        bigint id PK
        string slug UK
        string name
        text setup_sql
        json schema_preview_json
        string source_url "nullable"
        string license_type "original_synthetic | cc0 | mit | cc_by_4"
        text attribution_text "nullable"
    }

    EXERCISES {
        bigint id PK
        bigint lesson_id FK
        bigint dataset_id FK
        int order_index
        json prompt "en, id"
        text starter_sql
        text reference_solution_sql
        string check_type "select_result | dml_state"
        text verify_query_sql "nullable"
        boolean order_sensitive "DEFAULT false"
        boolean strict_column_names "DEFAULT false"
        json hints_json "en[], id[]"
        int xp_reward
    }

    QUIZ_QUESTIONS {
        bigint id PK
        bigint lesson_id FK
        int order_index
        json question "en, id"
        json options_json "en[], id[]"
        int correct_option_index
        json explanation "en, id"
    }

    GAME_CASES {
        bigint id PK
        bigint level_id FK "nullable"
        bigint dataset_id FK
        string slug UK
        string game_type "detective | timed | boss"
        json title "en, id"
        json story_intro "en, id"
        int time_limit_seconds "nullable"
        int xp_reward
        boolean is_published
    }

    GAME_STEPS {
        bigint id PK
        bigint game_case_id FK
        int step_order
        json narrative "en, id"
        json prompt "en, id"
        text reference_solution_sql "nullable"
        text verify_query_sql "nullable"
        boolean order_sensitive
        string expected_answer_text "nullable"
        json hints_json "en[], id[]"
    }

    USER_LESSON_PROGRESS {
        bigint id PK
        bigint user_id FK
        bigint lesson_id FK
        string status "in_progress | completed"
        int quiz_score "nullable"
        timestamp quiz_passed_at
        timestamp completed_at
    }

    USER_EXERCISE_COMPLETIONS {
        bigint id PK
        bigint user_id FK
        bigint exercise_id FK
        text submitted_sql
        int attempts_count
        int hints_used
        int xp_awarded
        timestamp completed_at
    }

    USER_GAME_PROGRESS {
        bigint id PK
        bigint user_id FK
        bigint game_case_id FK
        int current_step_order
        string status "in_progress | completed"
        int best_time_seconds "nullable"
        int xp_awarded
        timestamp completed_at
    }

    BADGES {
        bigint id PK
        string slug UK
        json name "en, id"
        json description "en, id"
        string icon_key
        string criteria_type
        int criteria_value
    }

    USER_BADGES {
        bigint id PK
        bigint user_id FK
        bigint badge_id FK
        timestamp awarded_at
    }
```

### § 5.2 Key Tables, Data Types, Constraints & Indexes

| Table                       | Column(s)                                                  | Data Type                                                        | Constraints                                                                                                        | Index                                                                       |
| :-------------------------- | :--------------------------------------------------------- | :--------------------------------------------------------------- | :----------------------------------------------------------------------------------------------------------------- | :-------------------------------------------------------------------------- |
| `users`                     | `id`, `email`, `role`, `xp_total`, `leaderboard_opt_in`    | `BIGSERIAL`, `VARCHAR(255)`, `VARCHAR(20)`, `INTEGER`, `BOOLEAN` | `email UNIQUE NOT NULL`; `role IN ('learner','admin')`; `xp_total >= 0`                                            | PK(`id`), Unique(`email`), Composite(`leaderboard_opt_in`, `xp_total DESC`) |
| `levels`                    | `id`, `slug`, `order_index`, `is_published`                | `BIGSERIAL`, `VARCHAR(100)`, `SMALLINT`, `BOOLEAN`               | `slug UNIQUE NOT NULL`; `order_index >= 1`                                                                         | PK(`id`), Unique(`slug`), Index(`is_published`, `order_index`)              |
| `modules`                   | `id`, `level_id`, `slug`, `order_index`                    | `BIGSERIAL`, `BIGINT`, `VARCHAR(100)`, `SMALLINT`                | `FK -> levels(id) ON DELETE CASCADE`; `slug UNIQUE`                                                                | PK(`id`), Composite(`level_id`, `order_index`)                              |
| `lessons`                   | `id`, `module_id`, `slug`, `status`, `sources_json`        | `BIGSERIAL`, `BIGINT`, `VARCHAR(120)`, `VARCHAR(20)`, `JSON`     | `FK -> modules(id) ON DELETE CASCADE`; `status IN ('draft','published')`                                           | PK(`id`), Unique(`slug`), Composite(`module_id`, `order_index`)             |
| `lesson_translations`       | `id`, `lesson_id`, `locale`, `is_complete`                 | `BIGSERIAL`, `BIGINT`, `VARCHAR(5)`, `BOOLEAN`                   | `FK -> lessons(id) ON DELETE CASCADE`; `UNIQUE(lesson_id, locale)`                                                 | PK(`id`), Unique(`lesson_id`, `locale`)                                     |
| `datasets`                  | `id`, `slug`, `setup_sql`, `license_type`                  | `BIGSERIAL`, `VARCHAR(100)`, `TEXT`, `VARCHAR(30)`               | `slug UNIQUE`; `license_type NOT NULL` (enforces licensing gate)                                                   | PK(`id`), Unique(`slug`)                                                    |
| `exercises`                 | `id`, `lesson_id`, `dataset_id`, `check_type`, `xp_reward` | `BIGSERIAL`, `BIGINT`, `BIGINT`, `VARCHAR(20)`, `INTEGER`        | `FK -> lessons(id) CASCADE`; `FK -> datasets(id) RESTRICT`; `xp_reward >= 0`                                       | PK(`id`), Composite(`lesson_id`, `order_index`)                             |
| `quiz_questions`            | `id`, `lesson_id`, `correct_option_index`                  | `BIGSERIAL`, `BIGINT`, `SMALLINT`                                | `FK -> lessons(id) ON DELETE CASCADE`; `correct_option_index >= 0`                                                 | PK(`id`), Composite(`lesson_id`, `order_index`)                             |
| `user_lesson_progress`      | `id`, `user_id`, `lesson_id`, `status`                     | `BIGSERIAL`, `BIGINT`, `BIGINT`, `VARCHAR(20)`                   | `FK -> users(id) CASCADE`; `FK -> lessons(id) CASCADE`; `UNIQUE(user_id, lesson_id)`                               | PK(`id`), Unique(`user_id`, `lesson_id`)                                    |
| `user_exercise_completions` | `id`, `user_id`, `exercise_id`, `xp_awarded`               | `BIGSERIAL`, `BIGINT`, `BIGINT`, `INTEGER`                       | `FK -> users(id) CASCADE`; `FK -> exercises(id) CASCADE`; `UNIQUE(user_id, exercise_id)` _(prevents duplicate XP)_ | PK(`id`), Unique(`user_id`, `exercise_id`)                                  |
| `game_cases`                | `id`, `level_id`, `dataset_id`, `slug`, `game_type`        | `BIGSERIAL`, `BIGINT`, `BIGINT`, `VARCHAR(120)`, `VARCHAR(20)`   | `FK -> levels(id) SET NULL`; `FK -> datasets(id) RESTRICT`; `game_type IN ('detective','timed','boss')`            | PK(`id`), Unique(`slug`), Index(`game_type`, `is_published`)                |
| `game_steps`                | `id`, `game_case_id`, `step_order`                         | `BIGSERIAL`, `BIGINT`, `SMALLINT`                                | `FK -> game_cases(id) ON DELETE CASCADE`; `UNIQUE(game_case_id, step_order)`                                       | PK(`id`), Unique(`game_case_id`, `step_order`)                              |
| `user_game_progress`        | `id`, `user_id`, `game_case_id`, `status`                  | `BIGSERIAL`, `BIGINT`, `BIGINT`, `VARCHAR(20)`                   | `FK -> users(id) CASCADE`; `FK -> game_cases(id) CASCADE`; `UNIQUE(user_id, game_case_id)`                         | PK(`id`), Unique(`user_id`, `game_case_id`)                                 |
| `badges`                    | `id`, `slug`, `criteria_type`, `criteria_value`            | `BIGSERIAL`, `VARCHAR(80)`, `VARCHAR(40)`, `INTEGER`             | `slug UNIQUE NOT NULL`                                                                                             | PK(`id`), Unique(`slug`)                                                    |
| `user_badges`               | `id`, `user_id`, `badge_id`, `awarded_at`                  | `BIGSERIAL`, `BIGINT`, `BIGINT`, `TIMESTAMP`                     | `FK -> users(id) CASCADE`; `FK -> badges(id) CASCADE`; `UNIQUE(user_id, badge_id)`                                 | PK(`id`), Unique(`user_id`, `badge_id`)                                     |

<details>
<summary><strong>Reference SQL Constraints (PostgreSQL Target Dialect)</strong></summary>

```sql
-- Example enforcing one-time XP idempotency and referential integrity
CREATE TABLE user_exercise_completions (
    id BIGSERIAL PRIMARY KEY,
    user_id BIGINT NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    exercise_id BIGINT NOT NULL REFERENCES exercises(id) ON DELETE CASCADE,
    submitted_sql TEXT NOT NULL,
    attempts_count INTEGER NOT NULL DEFAULT 1 CHECK (attempts_count >= 1),
    hints_used SMALLINT NOT NULL DEFAULT 0 CHECK (hints_used >= 0),
    xp_awarded INTEGER NOT NULL DEFAULT 0 CHECK (xp_awarded >= 0),
    completed_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    CONSTRAINT uq_user_exercise UNIQUE (user_id, exercise_id)
);

-- Example enforcing dataset licensing compliance before publishing
CREATE TABLE datasets (
    id BIGSERIAL PRIMARY KEY,
    slug VARCHAR(100) NOT NULL UNIQUE,
    name VARCHAR(150) NOT NULL,
    setup_sql TEXT NOT NULL,
    schema_preview_json JSONB NOT NULL DEFAULT '[]'::jsonb,
    source_url VARCHAR(500),
    license_type VARCHAR(30) NOT NULL
        CHECK (license_type IN ('original_synthetic', 'cc0', 'mit', 'cc_by_4')),
    attribution_text TEXT,
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);
```

</details>

---

## 6. System Security Architecture

> [!NOTE]
> **Security Architecture Purpose:** Enforce structural isolation between learner-executed SQL and the application backend, protect learner accounts, and lock down administrative authoring routes at the infrastructure and middleware layers. For daily coding security rules and secret hygiene, see [`Agents.md`](./Agents.md).

### § 6.1 Authentication & Authorization (RBAC)

- **Authentication Mechanism:** **Laravel Fortify** using signed, encrypted server-side **Session Cookies** (`HttpOnly`, `Secure` in production, `SameSite=Lax`) paired with Laravel 13's `PreventRequestForgery` (CSRF + origin verification) middleware.
- **Password Hashing:** `Argon2id` (preferred) or `bcrypt` with cost factor `>= 12` (configured via Laravel `config/hashing.php`).
- **Role-Based Access Control (RBAC):** Minimal two-role model (`learner` and `admin`) enforced via Laravel Policies and Filament's `FilamentUser::canAccessPanel()` method. Deactivated accounts (`is_active = false`) are blocked by middleware on every request.

| Capability                                                 |         `GUEST`         |        `LEARNER`         |       `ADMIN`        |
| :--------------------------------------------------------- | :---------------------: | :----------------------: | :------------------: |
| Browse Roadmap & Public Lesson 1 Preview                   |         `[YES]`         |         `[YES]`          |       `[YES]`        |
| Run Queries in Browser SQL Playground                      |  `[YES]` _(Lesson 1)_   |         `[YES]`          |       `[YES]`        |
| Save Progress, Earn XP, Streaks & Badges                   |         `[NO]`          |   `[YES]` _(Own only)_   | `[YES]` _(Own only)_ |
| Play SQL Games & Save Checkpoints                          |         `[NO]`          |   `[YES]` _(Own only)_   | `[YES]` _(Own only)_ |
| Toggle Opt-In Leaderboard Visibility                       |         `[NO]`          |   `[YES]` _(Own only)_   | `[YES]` _(Own only)_ |
| Access `/admin` Panel (Manage Curriculum, Datasets, Users) | `[NO]` _(403/Redirect)_ | `[NO]` _(403 Forbidden)_ |       `[YES]`        |

### § 6.2 Sandbox Threat Model & Mitigations

| Potential Abuse                                                          | Impact Without Safeguard                    | Architectural Mitigation                                                                                                                                 |
| :----------------------------------------------------------------------- | :------------------------------------------ | :------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **SQL Injection into App DB** (`DROP TABLE users;`)                      | Total loss of user/curriculum data          | **Eliminated structurally:** learner SQL executes only in browser-side PGlite WebAssembly; Laravel never executes user SQL strings.                      |
| **Infinite Recursive CTE / Cartesian Cross Join** (`WITH RECURSIVE ...`) | Freezes the learner's browser tab           | PGlite runs inside a **dedicated Web Worker**; a **5-second watchdog timer** calls `worker.terminate()` and spawns a fresh worker automatically.         |
| **Stored XSS via Lesson Markdown or Error Messages**                     | Session theft or malicious script execution | Lesson Markdown rendered via CommonMark with `html_input => 'strip'` and `allow_unsafe_links => false`; Blade auto-escapes (`{{ }}`) all dynamic output. |
| **XP Farming / Replay Abuse**                                            | Inflated XP or fake streak counts           | Server-side `UNIQUE(user_id, exercise_id)` enforces one-time XP per completion; rate limiting caps progress endpoints; leaderboard is opt-in only.       |

### § 6.3 Data Protection & Infrastructure Controls

- **In-Transit Encryption:** Enforce `HTTPS / TLS 1.3` across all web routes (`URL::forceScheme('https')` in production) with HSTS headers.
- **At-Rest Encryption:** Managed cloud database storage encryption (`AES-256` on Neon); Laravel encrypts sensitive session payloads via `APP_KEY`.
- **Minimal PII & Retention:** Store only `name`, `email`, hashed `password`, and learning progress—no unnecessary personal identifiers. Users can request account deletion, which cascades (`ON DELETE CASCADE`) across all progress records.
- **Dependency & Backup Hygiene:**
  - Commit both `composer.lock` and `package-lock.json` for reproducible production builds.
  - Enable GitHub Dependabot alerts for Composer and npm vulnerabilities.
  - Rely on Neon's automated point-in-time snapshots plus weekly manual SQL dumps exported before major curriculum releases.

---

## 7. Technical Decisions (ADR)

Architecture Decision Records document **why** each core choice was made over alternatives.

<details open>
<summary><strong>ADR-001: Learner SQL Sandbox — PGlite (Browser WASM) vs. SQLite WASM vs. Server Sandbox</strong></summary>

- **Status:** `Accepted` (`2026-11-27`)
- **Context:** Learner SQL must **never** run against the application database, must support all 5 curriculum levels (including CTEs, window functions, transactions, `EXPLAIN`, and analytics date/text functions), and must fit a `$0–$5/month` budget while scaling to hundreds or thousands of concurrent learners.
- **Options Compared:**

| Criterion                                     |                                **PGlite (PostgreSQL WASM in Browser)**                                |                                         **SQLite WASM (`sql.js`) in Browser**                                          | **Isolated Server Sandbox (Ephemeral Containers / Restricted PG Server)** |
| :-------------------------------------------- | :---------------------------------------------------------------------------------------------------: | :--------------------------------------------------------------------------------------------------------------------: | :-----------------------------------------------------------------------: |
| **App DB Isolation**                          |                            **100% physical isolation** (never hits server)                            |                                                100% physical isolation                                                 |          Medium-High (requires strict OS/network/role hardening)          |
| **Curriculum Dialect Fit (Levels 1–5)**       | **Excellent** (real PostgreSQL: `DATE_TRUNC`, `ILIKE`, `EXPLAIN`, window frames, strict types, regex) | Limited (lacks `DATE_TRUNC`, `ILIKE`, `GENERATE_SERIES`, strict typing, full `RIGHT/FULL JOIN` parity in older habits) |                    Excellent (real PostgreSQL server)                     |
| **Server Cost & Scale to 1,000+ Learners**    |                              **`$0` compute** (runs on learner's device)                              |                                                      `$0` compute                                                      |   **High** (CPU/RAM spikes, container orchestration, abuse protection)    |
| **Local Dev Complexity (Windows, No Docker)** |                             **Low** (`npm install @electric-sql/pglite`)                              |                                                          Low                                                           |       **Very High** (hard to test without Docker/Linux containers)        |
| **Initial Browser Download**                  |                             ~2.5–3 MB gzipped (cached after first visit)                              |                                                  ~500 KB–1 MB gzipped                                                  |                 0 MB (but adds network latency per query)                 |

- **Decision:** Use **PGlite (`@electric-sql/pglite`)** inside a browser **Web Worker**.
- **Consequences:** Gives authentic PostgreSQL across the entire zero-to-data-science track at `$0` compute cost with zero Docker requirement. Trade-off is a one-time ~3 MB WebAssembly download (mitigated by lazy-loading only on playground/game routes and strong browser caching) and client-side grading (addressed in ADR-005).

</details>

<details>
<summary><strong>ADR-002: Unified Laravel 13 Stack — Livewire 4 + Blade + Alpine.js + Filament v5</strong></summary>

- **Status:** `Accepted` (`2026-11-27`)
- **Context:** The developer is a solo beginner targeting a 1-week (40-hour) MVP who explicitly wants to stay inside one Laravel templating flow without managing a separate React/TypeScript SPA codebase.
- **Decision:** Use the official **Laravel 13 Livewire Starter Kit** (`Blade` + `Livewire 4` + `Alpine.js` + `Tailwind CSS v4` + `Flux UI` + `Laravel Fortify`), paired with **Filament v5** for the `/admin` panel and lightweight vanilla JS modules only for CodeMirror 6 + PGlite.
- **Rationale:** Eliminates API boilerplate, dual-routing bugs, and manual Admin CRUD coding. Livewire 4 handles reactive quizzes, dashboards, and progress saving in PHP, while Alpine.js communicates directly with the browser PGlite worker.
- **Consequences:** Cleanest path to finishing v1.0 in 40 hours. Keep Playground JS cleanly isolated inside `resources/js/playground/` so Livewire DOM updates do not accidentally destroy the CodeMirror instance (use `wire:ignore`).

</details>

<details>
<summary><strong>ADR-003: Application Database — SQLite Locally (Herd) + PostgreSQL in Production (Neon)</strong></summary>

- **Status:** `Accepted` (`2026-11-27`)
- **Context:** Developer runs Windows + VS Code with no Docker or WSL and wants free/low-cost hosting that can later scale to thousands of learners.
- **Decision:** Use **SQLite** for instant, zero-configuration local development inside **Laravel Herd (Free)**, and **PostgreSQL 16** on **Neon (Free Tier)** for production.
- **Rationale:** Laravel Herd Free runs PHP + Nginx natively on Windows without paid database services or Docker. Neon's Free Tier provides permanent serverless PostgreSQL (1 GB storage, built-in PgBouncer pooling, scales to zero). Keeping migrations portable (standard Laravel Blueprint methods without raw vendor-specific DDL) lets both environments run cleanly.
- **Consequences:** Avoid raw SQLite-only or PostgreSQL-only query syntax inside Eloquent models, and run a quick staging smoke test against a Neon dev branch before deploying production releases.

</details>

<details>
<summary><strong>ADR-004: Hybrid Bilingual Schema (`lesson_translations` + JSON Columns)</strong></summary>

- **Status:** `Accepted` (`2026-11-27`)
- **Context:** KyuelKuest supports both English (`en`) and Indonesian (`id`), with Week 1 launching `en` Levels 1–2 and `id` Level 1 + full UI.
- **Decision:** Store heavy 7-part lesson content in a dedicated `lesson_translations` table (`UNIQUE(lesson_id, locale)`), while storing short metadata fields (`levels.title`, `modules.title`, `exercises.prompt`, `badges.name`) as JSON `{"en": "...", "id": "..."}`.
- **Rationale:** Prevents fetching double-sized Markdown blobs on every lesson load, tracks `is_complete` cleanly for fallback banners, and avoids creating 6+ tiny extra translation tables.
- **Consequences:** Full-text search in Phase 2 can query `lesson_translations` directly by `locale` with simple SQL `ILIKE` (or PostgreSQL `tsvector` later).

</details>

<details>
<summary><strong>ADR-005: Client-Side Result Grading & Anti-Cheat Trade-Off</strong></summary>

- **Status:** `Accepted` (`2026-11-27`)
- **Context:** Running PGlite in the browser means query execution and result-set comparison happen on the learner's device.
- **Decision:** Accept client-verified exercise completion reports via authenticated Livewire actions, protected by one-time XP idempotency (`UNIQUE(user_id, exercise_id)`), request rate limiting, and opt-in-only leaderboards.
- **Rationale:** Server-side verification would require running a separate hardened PostgreSQL execution fleet—defeating the `$0` hosting budget and solo-developer maintainability. For a self-paced educational platform, learner self-cheating hurts only the learner and does not affect platform security.
- **Consequences:** Never expose sensitive server secrets inside exercise payloads. `reference_solution_sql` is delivered to the browser only for local grading (or obfuscated/fetched on Check click) and is already a non-secret teaching resource. If high-stakes proctored exams are ever introduced later, a server-side verification worker can be added specifically for exam routes.

</details>

---

## 8. Scalability & Future Considerations

Because heavy SQL execution runs on each learner's own device (PGlite WASM), **Laravel only serves lightweight HTML, JSON lesson payloads, and progress writes**—meaning a small server comfortably supports far more concurrent learners than a server-sandboxed SQL platform.

| Scaling Horizon                                        | Trigger Metric                                                               | Planned Mitigation                                                                                                                                                                                                                         |
| :----------------------------------------------------- | :--------------------------------------------------------------------------- | :----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Stage 1: MVP Launch (0–200 learners)**               | Free-tier cold start / portfolio traffic                                     | Render Free Web Service + Neon Free PostgreSQL (`$0/mo`); browser caches PGlite WASM statically; database-backed sessions & cache.                                                                                                         |
| **Stage 2: Growth (200–2,000 learners)**               | Idle spin-down becomes noticeable or page latency `> 400ms`                  | Migrate app compute to **Laravel Cloud Starter** (`$5/mo` + usage) or a `$5–$7/mo` always-on VPS; cache published curriculum trees (`Level -> Module -> Lesson`) in memory/Valkey for 1 hour (invalidated automatically on Filament save). |
| **Stage 3: Scale (2,000–10,000+ concurrent learners)** | High DB connection count or slow leaderboard/search queries                  | Enable Neon built-in PgBouncer pooling; move sessions/cache/rate-limits to Valkey/Redis; add PostgreSQL `GIN` full-text indexes on `lesson_translations`; place static WASM & Vite assets behind Cloudflare CDN.                           |
| **Future Feature Readiness**                           | Adding Phase 2–4 features (Timed Games, Boss Levels, Placement Test, Search) | Schema already includes `game_type`, `time_limit_seconds`, `best_time_seconds`, and `leaderboard_opt_in`. Phase 2 Placement Test requires only one small `placement_attempts` table without altering core curriculum tables.               |
