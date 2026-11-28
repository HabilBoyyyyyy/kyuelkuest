# Design System & UI Guidelines — KyuelKuest

![Grid](https://img.shields.io/badge/Grid-4px_%2F_8px_Base-A33F06?style=flat-square)
![Theme](https://img.shields.io/badge/Theme-Light_%26_Dark-0E0E10?style=flat-square)
![Layout](https://img.shields.io/badge/Layout-Full_Viewport_Fluid-0A666E?style=flat-square)
![Accessibility](https://img.shields.io/badge/A11y-WCAG_2.1_AA-1B6835?style=flat-square)

> [!TIP]
> **Rule of Thumb:** Never hardcode arbitrary hex colors, pixel gaps, or font stacks inside Blade or Livewire views. Always reference the semantic CSS tokens and Tailwind v4 `@theme` utilities defined here so Light Mode (`:root`), Dark Mode (`:root[data-theme="dark"]`), and accessibility contrast stay consistent across the entire platform.
>
> - For product goals, curriculum structure, and 7-part lesson content requirements, see [`PRD.md`](./PRD.md).
> - For Livewire/Alpine/CodeMirror integration and folder placement, see [`Architecture.md`](./Architecture.md).
> - For coding conventions and contributor guardrails, see [`Agents.md`](./Agents.md).

## Table of Contents

- [1. Brand Identity, Design References & Color Palette](#1-brand-identity-design-references--color-palette)
- [2. Typography](#2-typography)
- [3. Spacing & Full-Width Layout Architecture](#3-spacing--full-width-layout-architecture)
- [4. Border Radius, Tactile Depth & Elevation](#4-border-radius-tactile-depth--elevation)
- [5. UI Components](#5-ui-components)
- [6. Icons](#6-icons)
- [7. Responsive Breakpoints](#7-responsive-breakpoints)
- [8. Visual & Media Assets Inventory](#8-visual--media-assets-inventory)

---

## 1. Brand Identity, Design References & Color Palette

- **Brand Name:** **KyuelKuest** _(pronounced "Cue-El Quest" — uniting serious SQL & analytics study with an engaging adventure)._
- **Brand Personality:** Warm, structured, tactile, and beginner-friendly—**editorial clarity for reading and coding, playful momentum for progression**.
- **Theme Switching Mechanism:** Controlled via the `data-theme="dark"` attribute on the root `<html>` element (`:root[data-theme="dark"]`), persisted in `localStorage` and initialized from `prefers-color-scheme`.
- **Accessibility Standard:** **WCAG 2.1 AA** minimum (`4.5:1` normal text, `3:1` large headings, borders, and icons). Every semantic accent below exceeds `6:1` contrast against its canvas. Never use color alone to convey pass/fail or locked/unlocked states—always pair with a Lucide icon and text label.

### § 1.1 Reference Synthesis (`ngulikdata.com` + `coddy.tech/journeys`)

KyuelKuest intentionally combines the two reference architectures into one cohesive visual language—re-skinned cleanly with KyuelKuest's Burnt Orange, Teal, and Cobalt palette:

| Reference Source                         | Visual & Layout Patterns Adopted for KyuelKuest                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     | Where Applied                                               |
| :--------------------------------------- | :---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | :---------------------------------------------------------- |
| **`ngulikdata.com`** _(incl. NgulikSQL)_ | - **Numbered Editorial Section Overlines** (`01`, `02`, `03`) with punchy headings and zero-jargon subcopy.<br>- **Hero Live SQL Preview Window** (`query.sql` tab + line-numbered query + instant result table + `+50 XP` match pill).<br>- **Three-Step Experience Showcase** (Run immediately -> Learn from hints/errors -> Feel XP & streak progress).<br>- **Scenario-Framed Challenge Cards** with concise difficulty tags (_Beginner / Intermediate / Advanced_) and a **Progressive Hint Stepper** (`Hint 1 -> Hint 2 -> Hint 3`).<br>- **Dialect & Tool Strip** highlighting PostgreSQL alongside cross-dialect awareness.                                                 | Landing Page, Lesson Viewer, Exercise Cards & SQL Workspace |
| **`coddy.tech/journeys`**                | - **App-Shell Icon Sidebar** (Journey, Playground, Games, Leaderboard, Profile) converting to a **Bottom Nav Bar** on mobile.<br>- **Top Gamification HUD** (Streak flame counter, XP counter, Language switcher, Theme toggle).<br>- **Winding Gamified Node Map** using layered, tactile **Hexagonal Lesson Nodes** connected by alternating left/right SVG paths (`Done`, `Active`, `Locked`).<br>- **28-Day Streak Calendar Grid & Daily Goal Widget** housed in a dedicated right-hand companion rail (eliminating wasted desktop side whitespace).<br>- **Structured Numbered Lesson Strips** (`01`, `02`, `03`) with compact activity badges (`Lesson`, `Practice`, `Quiz`). | Learner Journey Roadmap, Dashboard & Mobile App Shell       |

### § 1.2 Semantic Color Tokens

| Token                                      | Role                                        | Light Mode (`:root`) | Dark Mode (`[data-theme="dark"]`) | Usage                                                                                                            |
| :----------------------------------------- | :------------------------------------------ | :------------------: | :-------------------------------: | :--------------------------------------------------------------------------------------------------------------- |
| `--color-primary`                          | Brand Primary (Burnt Orange / Amber-Orange) |      `#A33F06`       |             `#FF8A3D`             | Primary CTAs (_Run Query_, _Start Quest_), active journey node, active nav, focus rings                          |
| `--color-primary-hover`                    | Brand Primary Hover                         |      `#843204`       |             `#FFAD75`             | Hover state & tactile 3D button/node lip shadow (light mode)                                                     |
| `--color-on-primary` _(contrast helper)_   | Foreground on Primary Fill                  |      `#FFFFFF`       |             `#0E0E10`             | Guarantees `> 7.5:1` WCAG AAA legibility on solid primary buttons and active hex nodes                           |
| `--color-secondary`                        | Interactive Accent (Deep / Bright Teal)     |      `#0A666E`       |             `#3FD5DE`             | SQL Playground accents, schema explorer pills, analogy cards, secondary actions                                  |
| `--color-on-secondary` _(contrast helper)_ | Foreground on Secondary Fill                |      `#FFFFFF`       |             `#0E0E10`             | High-contrast label color when `--color-secondary` is used as a solid fill                                       |
| `--color-xp`                               | Gamification Accent (Ochre / Gold)          |      `#755700`       |             `#FFD23F`             | XP counters, completed-star highlights, streak milestones _(always paired with `zap`/`flame` icons)_             |
| `--color-game`                             | Narrative / Game Accent (Cobalt / Sky Blue) |      `#1D58A6`       |             `#6FB3FF`             | SQL Detective headers, Boss Level hex nodes, clue notebook accents                                               |
| `--color-bg`                               | Page Canvas                                 |      `#FFFFFF`       |             `#0E0E10`             | Main application background                                                                                      |
| `--color-surface`                          | Panel / Card Surface                        |      `#F7F7F8`       |             `#17171A`             | Sidebars, journey rail, lesson cards, companion habit widgets                                                    |
| `--color-surface-elevated`                 | Elevated / Code Surface                     |      `#EEEEF0`       |             `#232327`             | SQL editor chrome, table headers, locked journey nodes, input fills, popovers                                    |
| `--color-border`                           | Structural Divider                          |      `#DEDEE3`       |             `#34343A`             | Panel borders, card outlines, table gridlines, inactive journey path connectors                                  |
| `--color-text`                             | Primary Text                                |      `#18181B`       |             `#F4F4F5`             | Headings, lesson prose, SQL output values                                                                        |
| `--color-text-muted`                       | Secondary Text                              |      `#55555F`       |             `#A1A1AA`             | Section numbers (`01`), metadata, column types, helper text, locked labels                                       |
| `--color-success`                          | Semantic Success                            |      `#1B6835`       |             `#58D68D`             | Completed journey hex nodes, passed auto-grader checks, active streak days                                       |
| `--color-warning`                          | Semantic Warning                            |      `#6B6100`       |             `#F0E45C`             | Progressive hints, English-fallback notices, caution banners _(always paired with `lightbulb`/`alert-triangle`)_ |
| `--color-danger`                           | Semantic Error                              |      `#B3151B`       |             `#FF6666`             | SQL syntax errors, failed grader diffs, destructive admin actions                                                |

> [!NOTE]
> **Palette Contrast Guardrails:**
>
> 1. In Dark Mode, `--color-primary` (`#FF8A3D`) and `--color-secondary` (`#3FD5DE`) are luminous; always pair solid fills with `--color-on-primary` / `--color-on-secondary` (`#0E0E10`) instead of white text.
> 2. Because `--color-xp` and `--color-warning` share a warm gold hue, enforce strict shape separation: **XP** uses rounded pills (`--radius-full`) + `zap`/`flame` icons; **Hints/Warnings** use left-bordered callouts (`--radius-lg`) + `lightbulb`/`alert-triangle` icons.

### § 1.3 SQL Editor Syntax Tokens (CodeMirror 6)

| Syntax Element                 |     Light Mode     |     Dark Mode      | Mapped Token / Example                                           |
| :----------------------------- | :----------------: | :----------------: | :--------------------------------------------------------------- |
| **SQL Keywords**               |  `#A33F06` (Bold)  |  `#FF8A3D` (Bold)  | `--color-primary` — `SELECT`, `FROM`, `JOIN`, `GROUP BY`, `OVER` |
| **Table / Column Identifiers** |     `#18181B`      |     `#F4F4F5`      | `--color-text` — `customers`, `revenue`                          |
| **String Literals**            |     `#1B6835`      |     `#58D68D`      | `--color-success` — `'Jakarta'`, `'completed'`                   |
| **Numeric Literals**           |     `#0A666E`      |     `#3FD5DE`      | `--color-secondary` — `2026`, `42.50`                            |
| **Functions & Aggregates**     |     `#1D58A6`      |     `#6FB3FF`      | `--color-game` — `SUM()`, `COUNT()`, `DATE_TRUNC()`              |
| **Comments**                   | `#55555F` (Italic) | `#A1A1AA` (Italic) | `--color-text-muted` — `-- Filter active users`                  |
| **NULL / Boolean Constants**   |  `#755700` (Bold)  |  `#FFD23F` (Bold)  | `--color-xp` — `NULL`, `TRUE`, `FALSE`                           |

---

## 2. Typography

- **Display / Headings:** `'Plus Jakarta Sans', 'Inter', system-ui, sans-serif` — clean editorial presence matching NgulikData's bold headings and Coddy's approachable card titles.
- **UI & Lesson Prose:** `'Inter', system-ui, -apple-system, sans-serif` — balanced legibility across both **English (`EN`)** and **Indonesian (`ID`)**.
- **Code, Numbers & Section Indices:** `'JetBrains Mono', ui-monospace, SFMono-Regular, monospace` — used for SQL queries, query output tables, editorial overlines (`01`, `02`, `03`), XP counters (`tabular-nums`), and lesson sequence indices.

### § 2.1 Type Scale

| Style Token    |           Element           |      Font Size       |   Line Height   |      Weight       | Tracking / Notes                        |
| :------------- | :-------------------------: | :------------------: | :-------------: | :---------------: | :-------------------------------------- |
| `display-xl`   |      Landing Hero `h1`      |  `44px` (`2.75rem`)  | `52px` (`1.18`) | `800` (Extrabold) | `-0.03em` (scales to `32px` on mobile)  |
| `display-lg`   |    Section / Track `h1`     |   `32px` (`2rem`)    | `40px` (`1.25`) |   `700` (Bold)    | `-0.02em`                               |
| `heading-md`   |     Lesson Section `h2`     | `22px` (`1.375rem`)  | `30px` (`1.36`) | `600` (Semibold)  | `-0.01em`                               |
| `heading-sm`   |     Card / Module `h3`      | `18px` (`1.125rem`)  | `26px` (`1.44`) | `600` (Semibold)  | `0`                                     |
| `overline-num` | Editorial Index (`01 / 05`) |  `12px` (`0.75rem`)  | `16px` (`1.33`) | `600` (Semibold)  | `JetBrains Mono`, `+0.08em`, uppercase  |
| `body-lg`      |     Lesson Prose (`p`)      |   `16px` (`1rem`)    | `28px` (`1.75`) |  `400` (Regular)  | Comfortable reading measure (`<= 68ch`) |
| `body-md`      |      Standard UI Copy       | `15px` (`0.9375rem`) | `24px` (`1.60`) |  `400` (Regular)  | `0`                                     |
| `body-sm`      |      Metadata & Tables      | `13px` (`0.8125rem`) | `20px` (`1.54`) |  `400` (Regular)  | Use `tabular-nums` for numbers/XP       |
| `code-md`      |    SQL Editor & Snippets    | `14px` (`0.875rem`)  | `22px` (`1.57`) |  `400` (Regular)  | `JetBrains Mono`                        |
| `caption`      |   Pills, Difficulty Tags    |  `12px` (`0.75rem`)  | `16px` (`1.33`) |  `500` (Medium)   | `+0.02em`                               |

### § 2.2 Bilingual (`EN` / `ID`) Typography Rules

- **Indonesian Expansion Buffer:** Indonesian copy runs `15%–25%` longer than English (_"Run Query"_ vs. _"Jalankan Kueri"_; _"Reset"_ vs. _"Atur Ulang"_). Never lock buttons, sidebar items, or difficulty pills to fixed pixel widths—use `px-3.5` / `px-4` padding and flexible wrapping.
- **Untranslated SQL Keywords:** Keep SQL keywords uppercase inside inline code chips (`SELECT`, `WHERE`, `JOIN`) in both `EN` and `ID` lessons so learners internalize standard syntax.

---

## 3. Spacing & Full-Width Layout Architecture

Based on a **4px micro-unit** and **8px primary rhythm**:

| Token        | Value  | Common Application                                           |
| :----------- | :----: | :----------------------------------------------------------- |
| `--space-1`  | `4px`  | Icon-to-label gap, compact calendar day gap                  |
| `--space-2`  | `8px`  | Pill padding, toolbar button spacing                         |
| `--space-3`  | `12px` | Input padding, sidebar item spacing                          |
| `--space-4`  | `16px` | Mobile page edge padding, card padding (mobile), grid gutter |
| `--space-6`  | `24px` | Desktop page edge padding, card padding (desktop), rail gap  |
| `--space-8`  | `32px` | Lesson section separation, journey module band padding       |
| `--space-12` | `48px` | Landing page editorial section vertical separation           |

### § 3.1 Full-Viewport Mandate (Zero Empty Side Margins)

> [!IMPORTANT]
> **Full-Width Fluid Architecture:** Every page in **KyuelKuest** uses `w-full` (`100%` viewport width) with balanced internal zones—never stranded inside a narrow centered box with huge blank borders on desktop/ultrawide screens. Only **long reading paragraphs (`65ch–72ch`)** and **auth/profile forms (`max-w-md`)** restrict their internal line width for reading comfort.

KyuelKuest uses **three purpose-built full-width page templates**:

#### Layout A — Editorial Landing Page _(Inspired by `ngulikdata.com`)_

Full-width alternating surface bands (`--color-bg` and `--color-surface`, `px-4 sm:px-6 lg:px-10`), eliminating narrow centered voids while keeping text crisp:

1. **Sticky Full-Width Top Bar:** Brand logo left, clean links (_Roadmap_, _Playground_, _Games_) center-left, `[EN | ID]`, Theme Toggle, _Log In_, and primary _Start Learning Free_ CTA right.
2. **Asymmetric 2-Column Split Hero (`50% / 50%` on desktop):** Left side features bold headline, concise subcopy (`<= 58ch`), dual CTAs, and PostgreSQL/dialect pills; right side renders the **Live Interactive SQL Preview Window** (`query.sql` tab + runnable example + real output table + `+50 XP` match badge).
3. **Numbered Editorial Sections (`01` -> `04`):**
   - `01 / Learning Experience` — 3-column horizontal cards showing live UI micro-mockups (Browser Editor, Progressive Hints & Auto-Grader, XP/Streak Progress).
   - `02 / Why Practice Beats Passive Watching` — Full-width 2-column comparison table (_Learning Alone_ vs. _On KyuelKuest_).
   - `03 / 5-Level Learning Path` — Fluid multi-column track cards (`01 / 05` to `05 / 05`) showing Levels 1–2 live and Levels 3–5 roadmap previews.
   - `04 / Start With Case #1` — Preview cards for Lesson 1 and SQL Detective Case #1 with direct entry buttons.

#### Layout B — 3-Zone Gamified Journey & Dashboard Shell _(Inspired by `coddy.tech/journeys`)_

Used for `/dashboard`, `/roadmap` (Journey), and `/games`—filling `100%` of desktop/ultrawide screens productively:

```text
+------------------------------------------------------------------------------------------------------+
| LEFT APP RAIL (220px) | CENTER JOURNEY / ROADMAP CANVAS (Fluid 1fr)    | RIGHT COMPANION RAIL (320px)|
| (Collapsible to 72px) |                                                |                             |
|                       | [Top HUD: Active Level Selector | 120 XP | 4d] | +-------------------------+ |
| [Logo] KyuelKuest     |                                                | | STREAK CALENDAR         | |
|                       | +--------------------------------------------+ | | 4-day streak!           | |
| > [Map] Journey       | | LEVEL 1: Database Fundamentals  [60% Done] | | | [M][T][W][T][F][S][S]   | |
|   [Term] Playground   | | Module 1.1: Tables, Keys & Relationships   | | |  1  2  3  4  5  6  7    | |
|   [Search] Games      | +--------------------------------------------+ | |  8  9 10 11 12 13 14    | |
|   [Trophy] Ranks (P3) |                                                | +-------------------------+ |
|   [User] Profile      |                 /-----\                        |                             |
|                       |                | [OK]  |  01. What is Data?    | +-------------------------+ |
|                       |                 \-----/                        | | TODAY'S QUEST           | |
|                       |                    \                           | | Solve 2 SQL exercises   | |
|                       |                     \___                       | | [========----] 1 / 2    | |
|                       |                         \                      | | [Continue Lesson ->]    | |
|                       |                       /-----\                  | +-------------------------+ |
|                       |                      | [>>>] | 02. Primary Keys|                             |
|                       |                       \-----/  [START +50 XP]  | +-------------------------+ |
|                       |                         /                      | | RECENT BADGES (3/8)     | |
|                       |                     ___/                       | | [Hex] [Hex] [Hex]       | |
|                       |                    /                           | +-------------------------+ |
|                       |                 /-----\                        |                             |
|                       |                | [Lock]| 03. Foreign Keys      |                             |
|                       |                 \-----/                        |                             |
|                       |                                                |                             |
| [EN | ID] [Theme]     | [Toggle View: Winding Path | Structured List]  |                             |
+------------------------------------------------------------------------------------------------------+
```

- **Why a Toggle (`Winding Path` | `Structured List`):** Beginners love the playful Coddy-style **Winding Hexagonal Path**; university students & analysts revising a specific topic can switch with one click to a compact **Numbered Module List** (`01`, `02`, `03` with `Lesson · Practice · Quiz` pills).

#### Layout C — Full-Width Split-Pane SQL Workspace _(Inspired by `ngulikdata.com/nguliksql`)_

Used for `/lessons/{slug}` and `/games/detective/{slug}`, occupying `100%` viewport width and `calc(100vh - 56px)` height on desktop (`>= 1024px`):

```text
+------------------------------------------------------------------------------------------------------+
| [<- Journey]  L2.1: Filtering with WHERE    [EN | ID] [Theme] [120 XP] [4d Streak] [Collapse Rail]   |
+------------------------------------------------------------------------------------------------------+
| LESSON & STORY PANE (44% width, scrollable)  | SQL WORKSPACE PANE (56% width, full remaining width)  |
| (Prose internally capped at max-w-[68ch])    | +---------------------------------------------------+ |
|                                              | | [query.sql]  [Schema (3)]  [Hints 0/3]  [Reset]   | |
| 01  LEARNING OBJECTIVES                      | +---------------------------------------------------+ |
| 02  PLAIN-LANGUAGE ANALOGY  [Teal Accent]    | | CodeMirror 6 PostgreSQL Editor                    | |
| 03  TECHNICAL SYNTAX + DIALECT NOTE          | | 1 | SELECT name, city                             | |
| 04  RUNNABLE EXAMPLES [Load in Editor ->]    | | 2 | FROM customers                                | |
| 05  COMMON MISTAKES   [Wrong vs Right]       | | 3 | WHERE city = 'Jakarta';                       | |
| 06  PRACTICE EXERCISE [Active Prompt]        | |                                                   | |
| 07  SHORT QUIZ        [3-5 Questions]        | | [Hint 1] [Hint 2] [Hint 3]    [Run] [Check Ans]   | |
|                                              | +---------------------------------------------------+ |
|                                              | | [Query Output (4 rows)] [Auto-Grader] [Expected]  | |
|                                              | | [OK] Output matches! +50 XP  [Next Lesson ->]     | |
|                                              | | | name            | city     |                    | |
|                                              | | | Maya Pratama    | Jakarta  |                    | |
+----------------------------------------------+-------------------------------------------------------+
```

- **Admin Panel (Filament v5):** Explicitly configured with `maxContentWidth(Width::Full)` for full-width curriculum tables and side-by-side `EN` / `ID` lesson translation forms.

---

## 4. Border Radius, Tactile Depth & Elevation

Combines **NgulikData's crisp flat editorial borders** with **Coddy's tactile 3D pressable depth** reserved specifically for gamified journey nodes and primary CTA buttons:

| Token           |  Value   | Usage                                                                    |
| :-------------- | :------: | :----------------------------------------------------------------------- |
| `--radius-sm`   |  `6px`   | Inline SQL chips, streak calendar day cells, checkboxes, difficulty tags |
| `--radius-md`   |  `8px`   | Buttons, inputs, editor tabs, toolbar controls                           |
| `--radius-lg`   |  `12px`  | Lesson section cards, challenge cards, hint callouts, right-rail widgets |
| `--radius-xl`   |  `16px`  | Level banner headers, modals, detective verdict dialogs                  |
| `--radius-full` | `9999px` | XP/streak pills, language toggle, user avatars                           |

| Elevation / Depth                   | Light Mode CSS                                                          | Dark Mode CSS                              | Usage                                            |
| :---------------------------------- | :---------------------------------------------------------------------- | :----------------------------------------- | :----------------------------------------------- |
| `shadow-none`                       | `none`                                                                  | `1px solid var(--color-border)`            | Workspace split panes, flat tables               |
| `shadow-tactile` _(Coddy-inspired)_ | `0 4px 0 var(--color-primary-hover)` _(press shifts `translateY(2px)`)_ | `0 4px 0 #B85212`                          | Primary CTAs & active Hexagonal Journey Nodes    |
| `shadow-xs`                         | `0 1px 2px rgba(24, 24, 27, 0.06)`                                      | `1px solid var(--color-border)`            | Secondary buttons, inputs, editorial cards       |
| `shadow-md`                         | `0 4px 14px rgba(24, 24, 27, 0.08)`                                     | `0 6px 16px rgba(0, 0, 0, 0.45)` + border  | Interactive cards on hover, lesson node popovers |
| `shadow-xl`                         | `0 20px 32px rgba(24, 24, 27, 0.14)`                                    | `0 20px 36px rgba(0, 0, 0, 0.65)` + border | Modals, Badge Unlock overlays                    |

---

## 5. UI Components

### § 5.1 Core Component State Matrix

| Component           | Variants                                    | Default                                                                        | Hover                                                              | Focus (`:focus-visible`)            | Disabled / Locked                           | Error / Failed                                             |
| :------------------ | :------------------------------------------ | :----------------------------------------------------------------------------- | :----------------------------------------------------------------- | :---------------------------------- | :------------------------------------------ | :--------------------------------------------------------- |
| **Button**          | Primary (Tactile), Secondary, Ghost, Danger | `--color-primary` bg + `--color-on-primary` text (+ optional `shadow-tactile`) | `--color-primary-hover` (or `--color-surface-elevated` for ghost)  | `2px` offset `--color-primary` ring | `50%` opacity, `cursor-not-allowed`, flat   | N/A                                                        |
| **Input / Select**  | Text, Password, Select, Search              | `1px` `--color-border`, `--color-bg`                                           | Border darkens to `--color-text-muted`                             | `2px` `--color-primary` ring        | `--color-surface-elevated`, read-only       | `--color-danger` border + icon + inline message            |
| **Editorial Card**  | Track, Challenge, Widget                    | `--color-surface` + `1px` `--color-border` + `01` overline                     | `shadow-md` + `--color-secondary` or `--color-primary` border tint | `2px` focus ring                    | `65%` opacity + `lock` icon (_Coming Soon_) | `--color-danger` `4px` left accent                         |
| **Alert / Callout** | Info, Success, Hint/Warning, SQL Error      | `10%` semantic tint (`color-mix()`) + `4px` left border + icon                 | N/A                                                                | Focusable if dismissible            | N/A                                         | Danger tint + raw PostgreSQL error + friendly beginner tip |
| **Modal / Popover** | Lesson Node Popover, Confirmation, Badge    | `--color-surface` + `shadow-xl` + backdrop blur (modals)                       | N/A                                                                | Focus trapped; `Esc` closes         | Backdrop locked while submitting            | Inline danger banner at top                                |

### § 5.2 Signature KyuelKuest Components

| Component                                                  | Visual Structure (Blended Reference Pattern)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Interaction & Accessibility Notes                                                                                                              |
| :--------------------------------------------------------- | :-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | :--------------------------------------------------------------------------------------------------------------------------------------------- | --------------------- | ------------------------------------------------------------------------------------------------------------ |
| **Winding Hexagonal Journey Node** _(Coddy-inspired)_      | Layered SVG hexagon (`72px x 80px`) with base shadow layer + crisp top face + centered Lucide icon, connected by alternating left/right curved SVG tracks:<br>- **Completed:** `--color-success` fill + white/dark `check` glyph + solid `--color-success` connector.<br>- **Current Active:** `--color-primary` fill + tactile bottom lip + subtle outer ring + floating `"START"` pill.<br>- **Game / Boss Node:** `--color-game` Cobalt fill + `shield`/`search` glyph.<br>- **Locked / Upcoming:** `--color-surface-elevated` fill + `--color-border` outline + `lock` glyph. | Keyboard-navigable `<button>` per node; opens an anchored popover showing lesson title, XP reward, and `Lesson / Practice / Quiz` status dots. |
| **28-Day Streak Calendar Widget** _(Coddy-inspired)_       | Compact 7-column CSS Grid inside the right companion rail displaying the past 28 days (`1..28`). Completed days use solid `--color-success` tint, today highlights with a `--color-primary` ring, and missed days stay `--color-surface-elevated`.                                                                                                                                                                                                                                                                                                                                | Respects screen readers with `aria-label` per day (e.g., _"Day 14: Practiced"_).                                                               |
| **Live Hero SQL Preview Window** _(NgulikData-inspired)_   | Mac/IDE-style minimal chrome with filename tab (`query.sql`), numbered SQL lines using Section 1.3 tokens, a live **Run** button (optional interactive preview on Landing), output table with row count badge (`3 rows`), and green `+50 XP` match badge.                                                                                                                                                                                                                                                                                                                         | Built in semantic HTML + CSS + Alpine (zero heavy hero screenshot PNGs).                                                                       |
| **Editorial 7-Part Lesson Viewer** _(NgulikData-inspired)_ | Sequential numbered sections (`01` to `07`) with `JetBrains Mono` index tags, Teal-accented **Analogy Box**, side-by-side **Wrong (`--color-danger`) vs. Right (`--color-success`) Mistake Cards**, and one-click **"Load in Editor"** buttons on every example.                                                                                                                                                                                                                                                                                                                  | Long prose capped at `max-w-[68ch]` inside the left split pane.                                                                                |
| **SQL Playground & Result Verification Strip** _(Blended)_ | Top editor bar (`query.sql` · `Schema` · `Reset`), CodeMirror 6 editor, **Progressive Hint Stepper** (`Hint 1` -> `Hint 2` -> `Hint 3`), primary **Run (`Ctrl+Enter`)** and **Check Answer** actions, and tabbed bottom drawer (**Query Output**                                                                                                                                                                                                                                                                                                                                  | **Auto-Grader Check**                                                                                                                          | **Expected Format**). | Announces execution results via `aria-live="polite"`; renders `NULL` as italicized `--color-xp` micro-chips. |
| **SQL Detective Case Panel** _(Domain Original)_           | Cobalt (`--color-game`) case-file header band with case number (`CASE #01`), collapsible **Clue Notebook** listing verified query discoveries, and step-by-step query unlock flow sharing the exact same SQL Playground below/beside it.                                                                                                                                                                                                                                                                                                                                          | Zero re-learning curve—reuses all Playground keyboard shortcuts and controls.                                                                  |

<details>
<summary><strong>Starter CSS Tokens & Tailwind CSS v4 Theme Block (<code>resources/css/app.css</code>)</strong></summary>

```css
@import "tailwindcss";

/* Bind Tailwind dark: utilities to the data-theme="dark" attribute */
@custom-variant dark (&:where([data-theme="dark"], [data-theme="dark"] *));

:root {
  --color-primary: #a33f06;
  --color-primary-hover: #843204;
  --color-on-primary: #ffffff;
  --color-secondary: #0a666e;
  --color-on-secondary: #ffffff;
  --color-xp: #755700;
  --color-game: #1d58a6;
  --color-bg: #ffffff;
  --color-surface: #f7f7f8;
  --color-surface-elevated: #eeeef0;
  --color-border: #dedee3;
  --color-text: #18181b;
  --color-text-muted: #55555f;
  --color-success: #1b6835;
  --color-warning: #6b6100;
  --color-danger: #b3151b;

  --radius-sm: 6px;
  --radius-md: 8px;
  --radius-lg: 12px;
  --radius-xl: 16px;
  --radius-full: 9999px;
}

:root[data-theme="dark"] {
  --color-primary: #ff8a3d;
  --color-primary-hover: #ffad75;
  --color-on-primary: #0e0e10;
  --color-secondary: #3fd5de;
  --color-on-secondary: #0e0e10;
  --color-xp: #ffd23f;
  --color-game: #6fb3ff;
  --color-bg: #0e0e10;
  --color-surface: #17171a;
  --color-surface-elevated: #232327;
  --color-border: #34343a;
  --color-text: #f4f4f5;
  --color-text-muted: #a1a1aa;
  --color-success: #58d68d;
  --color-warning: #f0e45c;
  --color-danger: #ff6666;
}

@theme inline {
  --color-primary: var(--color-primary);
  --color-primary-hover: var(--color-primary-hover);
  --color-on-primary: var(--color-on-primary);
  --color-secondary: var(--color-secondary);
  --color-on-secondary: var(--color-on-secondary);
  --color-xp: var(--color-xp);
  --color-game: var(--color-game);
  --color-bg: var(--color-bg);
  --color-surface: var(--color-surface);
  --color-surface-elevated: var(--color-surface-elevated);
  --color-border: var(--color-border);
  --color-text: var(--color-text);
  --color-text-muted: var(--color-text-muted);
  --color-success: var(--color-success);
  --color-warning: var(--color-warning);
  --color-danger: var(--color-danger);

  --font-display: "Plus Jakarta Sans", "Inter", system-ui, sans-serif;
  --font-sans: "Inter", system-ui, -apple-system, sans-serif;
  --font-mono: "JetBrains Mono", ui-monospace, SFMono-Regular, monospace;
}
```

</details>

---

## 6. Icons

- **Icon Pack:** **Lucide Icons** (`lucide.dev`, ISC License — free for personal and commercial use). Never mix icon sets or place unicode emojis inside UI chrome.
- **Blade Integration:** Inline SVG Blade components inheriting `currentColor` automatically under Light and `[data-theme="dark"]` themes.
- **Style:** `Outline` (`stroke-width="1.75"`) for standard navigation, toolbars, and controls; solid fills reserved only for active streak flames, earned stars, and completed node check badges.

| Size Token | Dimensions  | Usage                                                                          |
| :--------- | :---------: | :----------------------------------------------------------------------------- |
| `icon-xs`  |   `14px`    | Copy SQL button, table sort arrows, inline difficulty dots                     |
| `icon-sm`  |   `16px`    | Inline button icons (`play`, `rotate-ccw`, `check`), XP/streak pills           |
| `icon-md`  |   `20px`    | Left app rail nav (`map`, `terminal`, `search`, `trophy`, `user`), alert icons |
| `icon-lg`  |   `24px`    | Hexagonal journey node center glyphs, section headers, modal titles            |
| `icon-xl`  | `40px–48px` | Empty-state accents, badge unlock celebration emblems                          |

> [!NOTE]
> **Icon Accessibility:** Decorative icons next to visible labels require `aria-hidden="true"`. Standalone icon buttons (Collapse Sidebar, Theme Toggle, Copy SQL) must provide localized `aria-label` attributes in both `EN` and `ID`.

---

## 7. Responsive Breakpoints

Design **mobile-first** with Tailwind CSS v4 `min-width` breakpoints, transitioning smoothly from a Coddy-style mobile app bar to full-viewport multi-zone desktop shells:

| Breakpoint       |   Prefix    | Min Width | Grid Columns | KyuelKuest Layout Behavior                                                                                                                                                                                                                                                                                                  |
| :--------------- | :---------: | :-------: | :----------: | :-------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Mobile**       | _(default)_ |   `0px`   |     `4`      | **Journey/Dashboard:** Persistent **bottom icon tab bar** (_Journey_, _Playground_, _Games_, _Profile_) + stacked compact streak pill above the winding hex path.<br>**Lesson Workspace:** Sticky top segmented tabs (**Lesson** \| **Playground** \| **Schema**) so mobile users switch cleanly without endless scrolling. |
| **Small Tablet** |    `sm`     |  `640px`  |     `6`      | 2-column track/challenge cards on Landing & Games; expanded button text labels visible alongside icons.                                                                                                                                                                                                                     |
| **Tablet**       |    `md`     |  `768px`  |     `8`      | Left App Rail appears collapsed (`72px` icon-only rail); Streak & Today's Quest stack neatly as a 2-column summary strip above the Journey path.                                                                                                                                                                            |
| **Desktop**      |    `lg`     | `1024px`  |     `12`     | **Full-width 3-Zone Journey Shell** (`220px` Left Rail + Fluid Center Journey Path + `300px` Right Streak/Quest Rail) and **Full-Width Split-Pane SQL Workspace** (`44%` Lesson / `56%` Playground).                                                                                                                        |
| **Wide Desktop** |    `xl`     | `1280px`  |     `12`     | Generous spacing inside full-width shells; 4-column challenge/badge grids; `320px` Right Companion Rail.                                                                                                                                                                                                                    |
| **Ultrawide**    |    `2xl`    | `1536px`  |     `12`     | **Maintains `100%` fluid viewport width** (zero giant blank side margins). SQL Workspace can display Schema Explorer alongside the Editor & Output Table without tab-switching; lesson paragraphs remain capped at `max-w-[68ch]`.                                                                                          |

---

## 8. Visual & Media Assets Inventory

A lean, `$0`-budget asset plan tailored for a solo developer on a 1-week MVP deadline—favoring **theme-aware inline SVGs and live HTML/CSS previews** over heavy raster graphics.

### § 8.1 Brand & Core Identity Assets (MVP — Week 1)

| Asset                         | File Path                                           | Format & Spec                                            | Purpose & Design Notes                                                                                                                                                                                             | Recommended Free Source / Tool             |
| :---------------------------- | :-------------------------------------------------- | :------------------------------------------------------- | :----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | :----------------------------------------- |
| **Primary Wordmark Logo**     | `resources/views/components/brand-logo.blade.php`   | Inline SVG (`height: 28px–32px`)                         | Geometric database-cylinder + hexagonal quest-spark emblem in Burnt Orange (`--color-primary`) & Teal (`--color-secondary`) paired with **KyuelKuest** wordmark. Adapts automatically under `[data-theme="dark"]`. | Design in **Figma (Free)** or **Inkscape** |
| **Favicon & App Touch Icons** | `public/favicon.svg`, `public/apple-touch-icon.png` | SVG + PNG (`180x180`, `32x32`)                           | Browser tab & mobile shortcut icon using the Burnt Orange (`#A33F06`) brand mark.                                                                                                                                  | Export from Figma / RealFaviconGenerator   |
| **Open Graph Social Preview** | `public/images/og-kyuelkuest.png`                   | PNG / WebP (`1200x630`, `< 150 KB`)                      | Share card for GitHub, LinkedIn, and WhatsApp featuring brand mark + mini SQL card preview.                                                                                                                        | Figma / Canva Free                         |
| **Self-Hosted Fonts**         | Bundled via `@fontsource` (or Google Fonts)         | `WOFF2` (`Plus Jakarta Sans`, `Inter`, `JetBrains Mono`) | Self-hosting via Vite ensures crisp rendering and offline Windows/Herd reliability.                                                                                                                                | Fontsource / Google Fonts (`SIL OFL 1.1`)  |

### § 8.2 Gamified Journey, Icons & Badge Assets (MVP — Week 1)

| Asset                                            | File Path                                                | Format & Spec                           | Purpose & Design Notes                                                                                                                                                                                                                     | Recommended Source & License                   |
| :----------------------------------------------- | :------------------------------------------------------- | :-------------------------------------- | :----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | :--------------------------------------------- |
| **UI Icons (~45 glyphs)**                        | Inline Blade SVG / Lucide package                        | SVG (`24x24`, `1.75px` stroke)          | Left rail (`map`, `terminal`, `search`, `trophy`, `user`), playground (`play`, `check-circle`, `rotate-ccw`, `table-2`, `lightbulb`), HUD (`flame`, `zap`, `globe`, `sun`, `moon`).                                                        | **Lucide Icons** (`ISC License`)               |
| **Hexagonal Journey Node Primitives (4 States)** | `resources/views/components/journey-node.blade.php`      | Inline SVG (`72x80` viewBox, `< 2 KB`)  | Layered 3D-tactile hexagon (base lip + top face + icon slot) styled dynamically via CSS tokens for `Completed` (`--color-success`), `Active` (`--color-primary`), `Game/Boss` (`--color-game`), and `Locked` (`--color-surface-elevated`). | Custom inline SVG (`100% original`)            |
| **Winding Path Connector SVGs (Left / Right)**   | `resources/views/components/journey-connector.blade.php` | Inline SVG (`120x48` viewBox, `< 1 KB`) | Smooth curved left-to-right and right-to-left path connectors switching between solid `--color-success` (completed segment) and dashed `--color-border` (upcoming segment).                                                                | Custom inline SVG (`100% original`)            |
| **Starter Achievement Badges (6–8 SVGs)**        | `public/images/badges/*.svg`                             | Vector SVG (`96x96`, `< 5 KB` each)     | MVP badges: _First Query_, _Table Explorer_, _Filter Master_, _Bug Squasher_, _3-Day Streak_, _Junior Detective_, _Level 1 Graduate_, _Level 2 Graduate_ — unified hexagonal shield template + Lucide glyph.                               | Custom SVG template + Lucide (`100% original`) |
| **Level Track Emblems (5 SVGs)**                 | `public/images/levels/level-{1..5}.svg`                  | Vector SVG (`64x64`)                    | Distinct emblem per curriculum level (Foundation Blocks, Compass, Interlocking Join Rings, Window Prism, Analytics Trend).                                                                                                                 | Custom SVG in Figma                            |

### § 8.3 Interactive Previews, Illustrations & Concept Visuals

| Asset                                                                  |   Target Phase    | Format & Spec                                        | Purpose & Design Notes                                                                                                                         | Recommended Source & License                                                                                                                 |
| :--------------------------------------------------------------------- | :---------------: | :--------------------------------------------------- | :--------------------------------------------------------------------------------------------------------------------------------------------- | :------------------------------------------------------------------------------------------------------------------------------------------- |
| **Landing Hero Live SQL Preview Card** _(NgulikData-inspired)_         |   MVP (Week 1)    | Pure Blade + Tailwind + Alpine (`0 KB` image weight) | Crisp interactive `query.sql` card showing a real query, instant output table, and `+50 XP` match badge styled with KyuelKuest's exact tokens. | Built directly in Blade/CSS (`100% original`)                                                                                                |
| **SQL Detective Case #1 Banner**                                       |   MVP (Week 1)    | SVG or WebP (`800x400`, `< 80 KB`)                   | Mystery case header for _The Missing Campus Coffee Fund_ tinted to Cobalt (`--color-game`) and Burnt Orange (`--color-primary`).               | **unDraw** (`Open Source, no attribution required`) or **Storyset** `[VERIFY: Check attribution terms if using Storyset instead of unDraw.]` |
| **Empty-State & 404 SVGs (3 graphics)**                                |   MVP (Week 1)    | SVG (`240x180`, `< 15 KB` each)                      | Empty query result (`0 rows returned`), no badges yet, and friendly `404` page.                                                                | **unDraw** or minimal custom SVG                                                                                                             |
| **SQL Concept Diagrams** _(Keys, Joins, Normalization, Window Frames)_ | MVP (L1–L2) -> P4 | Inline SVG / HTML tables using `var(--color-*)`      | Automatically adapt to `[data-theme="dark"]` and stay sharp at any zoom level.                                                                 | Authored inline (`100% original`)                                                                                                            |
| **Timed Challenge & Boss Level Banners**                               |     Phase 2–3     | SVG or WebP (`800x400`, `< 80 KB`)                   | Distinct headers for Timed Query Challenges and Level Capstone Bosses.                                                                         | Custom SVG / unDraw                                                                                                                          |

### § 8.4 Motion, Audio & Performance Checklist

- **Silent by Default (MVP):** Keep v1.0 free of unexpected audio for classroom/library studying. Optional muted-by-default micro-sounds (`CC0`, `< 15 KB`) may be added in Phase 2+.
- **Reduced Motion:** Tactile button presses, hex node hover lifts, and progress bar transitions (`150ms–200ms ease-out`) must wrap cleanly in `@media (prefers-reduced-motion: reduce)`.
- **Asset Gate Checklist:**
  - [ ] Every external SVG, font, or illustration has a verified free/open license (`ISC`, `OFL`, `CC0`, or unDraw license).
  - [ ] All raster assets are under `150 KB` with explicit `width`, `height`, and localized `alt` text (`EN` and `ID`).
  - [ ] All custom SVGs are optimized via SVGOMG and reference `var(--color-*)` or `currentColor` for seamless Dark Mode support.
