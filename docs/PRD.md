# 📋 Product Requirements Document (PRD) — KyuelKuest

![Brand](https://img.shields.io/badge/Product-KyuelKuest-6366F1?style=flat-square)
![Status](https://img.shields.io/badge/Status-Approved_for_v1.0-10B981?style=flat-square)
![Version](https://img.shields.io/badge/Version-1.0.0-blue?style=flat-square)
![Languages](https://img.shields.io/badge/Languages-EN_%2B_ID-F59E0B?style=flat-square)
![MVP Window](<https://img.shields.io/badge/MVP_Target-1_Week_(40_hrs)-purple?style=flat-square>)
![Last Updated](https://img.shields.io/badge/Updated-2026--11--27-lightgrey?style=flat-square)

> [!NOTE]
> **Document Purpose:** This file is the single source of truth for **what** we are building, **why** it matters, the **curriculum & content standards**, and **how** we measure success for **KyuelKuest**.
>
> - **System, Tech Stack, SQL Sandbox, Dialect Comparison, Schema & Infra Security:** see [`Architecture.md`](./Architecture.md)
> - **Visual Identity, Color Tokens, Typography & Full-Width Responsive Rules:** see [`Design_System.md`](./Design_System.md)
> - **AI Coding Guidelines, Style Conventions & Developer Security Practices:** see [`Agents.md`](./Agents.md)

## 📑 Table of Contents

- [1. Product Overview](#1-product-overview)
- [2. Problems](#2-problems)
- [3. Target Users](#3-target-users)
- [4. Goals & Success Metrics](#4-goals--success-metrics)
- [5. Project Scope & MVP](#5-project-scope--mvp)
- [6. Core Features & Curriculum Blueprint](#6-core-features--curriculum-blueprint)
- [7. Technical Requirements](#7-technical-requirements)

---

## 1. Product Overview

**KyuelKuest** is a bilingual (**English & Indonesian**) interactive web platform built with Laravel 13 that takes learners from zero technical background to advanced SQL and real-world data analytics and data science skills. It blends structured, textbook-grade lessons with instant in-browser query execution and game-based learning—requiring **zero local database installation**.

- **Vision:** Make SQL approachable and enjoyable for complete beginners while building genuinely job-ready analytical depth for aspiring data analysts and data scientists.
- **Value Proposition:** Passive video tutorials offer no hands-on practice, while pure puzzle sites skip foundational explanations. **KyuelKuest** unites plain-language real-life analogies, safe instant query execution, result-based auto-grading (accepting multiple valid queries), and story-driven SQL games in one unified platform.
- **Primary SQL Dialect Taught:** **PostgreSQL** is the core dialect taught across KyuelKuest because it is open-source, standards-compliant, and widely adopted across both software engineering and modern data analytics/data science (supporting CTEs, window functions, rich date/text functions, and analytical workflows). Concrete syntax differences compared to MySQL, SQLite, and SQL Server are documented in [`Architecture.md`](./Architecture.md) and surfaced as concise **"Dialect Notes"** inside relevant lessons.

### 🧭 End-to-End Learner Journey

```mermaid
flowchart LR
    A["👋 Arrive at KyuelKuest"] --> B["🌐 Pick Language (EN / ID)"]
    B --> C["📖 7-Part Structured Lesson"]
    C --> D["💻 Run Queries in Browser Playground"]
    D --> E{"✅ Result-Based Auto-Grader"}
    E -->|Mismatch + Friendly Hints| D
    E -->|Pass + Quiz| F["⚡ Earn XP, Streaks & Badges"]
    F --> G["🕵️ Play SQL Detective & Challenges"]
    G --> H["🎓 Advance from Level 1 to Level 5"]
```

---

## 2. Problems

|   #    | Pain Point                                                                                                 | Affected User                            | Business / User Impact                                                                               | Current Workaround                                                 |
| :----: | :--------------------------------------------------------------------------------------------------------- | :--------------------------------------- | :--------------------------------------------------------------------------------------------------- | :----------------------------------------------------------------- |
| **P1** | **Intimidating local setup** (installing DB servers, configuring ports/passwords before running one query) | Complete beginners & students            | High drop-off before Lesson 1 finishes                                                               | Watching YouTube passively without writing SQL                     |
| **P2** | **Dry syntax drills detached from real problems**                                                          | University students                      | Memorizes `SELECT` syntax for exams but cannot answer practical questions                            | Cramming slides or copying forum snippets                          |
| **P3** | **Rigid exact-text auto-graders**                                                                          | All learners                             | Frustration when a valid alternative query (different alias or join order) is marked wrong           | Abandoning exercises or memorizing one fixed answer                |
| **P4** | **Sharp gap between basic SQL and data analytics**                                                         | Aspiring data analysts & data scientists | Struggles in interviews on window functions, cohorts, funnels, and messy data                        | Paying for multiple expensive subscriptions                        |
| **P5** | **Scarce high-quality bilingual (`EN`/`ID`) SQL material**                                                 | Indonesian & global beginners            | Non-native English beginners struggle with dense official docs; local blogs often stop at basic CRUD | Manually translating docs or piecing together fragmented tutorials |

---

## 3. Target Users

| Persona                                            | Role / Profile                                                | Primary Goals                                                                                        | Key Frustrations                                                              |  Tech Proficiency  |
| :------------------------------------------------- | :------------------------------------------------------------ | :--------------------------------------------------------------------------------------------------- | :---------------------------------------------------------------------------- | :----------------: |
| **Primary: Maya** _(Zero-to-SQL Beginner)_         | Non-CS career switcher or first-year student                  | Understand what databases are, write basic queries confidently, stay motivated                       | Jargon-heavy explanations, intimidating raw DB errors, complex software setup |       🟢 Low       |
| **Primary: Budi** _(University Student)_           | IT / Information Systems undergrad taking Database Systems    | Pass coursework and master joins, normalization, and transactions through real practice              | Theory-heavy lectures with few interactive exercises                          |     🟡 Medium      |
| **Secondary: Rina** _(Aspiring Data Analyst / DS)_ | Final-year student or junior analyst preparing for data roles | Master CTEs, window functions, data cleaning, cohort/funnel analysis, and case studies               | Courses that stop at `GROUP BY` and ignore messy real-world datasets          |   🔵 Medium–High   |
| **Internal: Solo Admin** _(Platform Owner)_        | Solo developer & curriculum author                            | Author, translate, preview, and publish lessons, quizzes, datasets, and games without code redeploys | Hardcoding lesson updates in seeders or source files                          | 🟡 Beginner–Medium |

---

## 4. Goals & Success Metrics

### 🎯 Product Goals

1. **Zero-Friction First Query:** Allow a brand-new visitor to run their first SQL query in the browser within **2 minutes** of landing on KyuelKuest.
2. **Serious Mastery + Playful Motivation:** Keep learners returning consistently by combining rigorous 7-part lessons with story-driven SQL games and visible progress.
3. **Realistic Solo Launch with Future Scale:** Ship a polished, portfolio-grade v1.0 within **1 week (40 hours)** on free/low-cost hosting while keeping the architecture ready for hundreds or thousands of concurrent learners later.
4. **Original, Trustworthy Content:** Deliver 100% original bilingual learning content backed by official database documentation and verified open-licensed datasets.

### 📊 Success Metrics (KPIs)

| Metric                       | Category               | Baseline |           Target (90 Days Post-Launch)            | Measurement Source            |
| :--------------------------- | :--------------------- | :------: | :-----------------------------------------------: | :---------------------------- |
| **Activation Rate**          | Adoption               |   `0%`   |  `>= 50%` of signups complete Lesson 1 exercise   | App progress telemetry        |
| **Exercise Completion Rate** | Learning               |   `0%`   |       `>= 65%` of started exercises solved        | Playground submission logs    |
| **Game Engagement Rate**     | Retention              |   `0%`   |   `>= 40%` of active learners start a SQL game    | Game progress logs            |
| **7-Day Return Rate**        | Retention              |   `0%`   |           `>= 25%` return within 7 days           | Streak & activity history     |
| **Sandbox Isolation**        | Security / Reliability |  `N/A`   | `0` learner queries ever touch the application DB | Client-side sandbox guarantee |

---

## 5. Project Scope & MVP

> [!IMPORTANT]
> **Vertical Slice MVP Strategy (1 Week / 40 Hours):**
> Building all 5 curriculum levels, 3 full game modes, placement testing, search, and complete translations in 40 hours is unrealistic for one solo developer. Instead, **v1.0 ships the complete working platform engine** (Laravel 13 app, bilingual `EN`/`ID` switcher, browser SQL playground, result-comparison auto-grader, XP/streaks/badges, Admin Panel, **Levels 1–2**, and **SQL Detective Case #1**). Levels 3–5, extra translations, and additional game modes roll out cleanly in Phases 2–4 via the Admin Panel with **zero architectural rewrites**.

### ✅ In Scope (MVP — v1.0, Week 1 / 40 Hours)

- [ ] **User Accounts & Learner Dashboard:** Registration, login, logout, password reset, overall progress bar, XP total, daily streak, unlocked badges, and **"Continue Learning"** CTA.
- [ ] **Bilingual Localization (`EN` + `ID`) — Phased Week 1 Rollout:**
  - Language switcher (`EN` ↔ `ID`) available across the entire app.
  - **100% of UI labels & navigation** available in both **English (`EN`)** and **Indonesian (`ID`)**.
  - **Complete English (`EN`) content** for Levels 1–2 (8–10 lessons) and Detective Case #1.
  - **Complete Indonesian (`ID`) content** for **Level 1** in Week 1, with a friendly fallback banner showing the English version for Level 2 lessons until their Indonesian translations publish in Phase 2.
- [ ] **5-Level Visible Roadmap + Playable Levels 1–2:** Full roadmap displayed (Levels 3–5 clearly labeled _"Coming Soon"_), with **8–10 complete playable lessons** covering Level 1 (Database Fundamentals) and Level 2 (Basic SQL), each following the mandatory 7-part blueprint.
- [ ] **Interactive Browser SQL Playground & Result-Comparison Auto-Grader:** Write and run PostgreSQL queries safely in the browser, inspect table schemas, view beginner-friendly error hints, reset datasets with one click, and pass exercises whenever query output matches the expected result set.
- [ ] **Game Mode #1 — SQL Detective Mystery (Case #1):** A 3–4 chapter interactive mystery (e.g., _The Missing Campus Coffee Fund_) solved step-by-step with SQL clues, awarding XP and a detective badge.
- [ ] **Core Gamification:** One-time XP rewards per completed exercise/quiz/lesson/chapter, daily streak tracking, and starter badges (_First Query_, _Bug Squasher_, _Junior Detective_).
- [ ] **Admin Panel:** Role-protected dashboard to create, edit, translate (`EN`/`ID`), preview, publish/unpublish, and manage Levels, Modules, Lessons, Exercises, Quizzes, Game Cases, Datasets, and Users.
- [ ] **Full-Width Responsive & Accessible UI:** Fluid viewport usage with readable paragraph widths and light/dark themes (detailed in [`Design_System.md`](./Design_System.md)).

> [!WARNING]
> **Explicitly Out of Scope (v1.0 MVP):** To protect the 1-week (40-hour) deadline, do **not** build these during Week 1:
>
> - **Levels 3, 4, and 5 full lesson copy** (supported in the database & Admin Panel immediately; authored in Phases 2–4)
> - **Indonesian (`ID`) translations for Level 2 and Detective Case #1** (ships first in Phase 2)
> - **Timed Query Challenges & Boss Levels** (Phases 2–3)
> - **Placement Test & Global Curriculum Search** (Phase 2)
> - **Optional Opt-In Leaderboard** (Phase 3)
> - **Paid plans, downloadable PDF certificates, social OAuth logins, or AI/LLM tutor chat** (post-roadmap backlog; deterministic authored hints keep hosting at `$0`)

### 🗺️ Release Roadmap

|    Phase    | Milestone                                | Focus & Deliverables                                                                                                                                                     |    Target Window    |
| :---------: | :--------------------------------------- | :----------------------------------------------------------------------------------------------------------------------------------------------------------------------- | :-----------------: |
| **Phase 1** | **🚀 Public MVP (`v1.0`)**               | Full KyuelKuest engine, `EN`+`ID` UI, `EN` Levels 1–2 + Detective Case #1, `ID` Level 1, Browser SQL Playground + Result Auto-Grader, XP/Streaks/Badges, Admin Panel     | **Week 1 (40 hrs)** |
| **Phase 2** | **📈 Intermediate & Discovery (`v1.1`)** | Complete `ID` translations for Level 2 & Case #1; **Level 3** (Aggregation, Joins, Subqueries, Normalization); Placement Test; Curriculum Search; Timed Query Challenges |      Weeks 2–3      |
| **Phase 3** | **🏆 Advanced & Competition (`v1.2`)**   | **Level 4** (CTEs, Window Functions, Indexes, Transactions, Optimization, Views); Boss Levels; Optional Opt-In Leaderboard                                               |      Weeks 4–5      |
| **Phase 4** | **📊 Data Analyst & DS Track (`v1.3`)**  | **Level 5** (Data Cleaning, Date/Text Functions, Cohort & Funnel Analysis, Open-Dataset Case Studies); Full `EN`/`ID` parity across all 5 levels                         |      Weeks 6–8      |

---

## 6. Core Features & Curriculum Blueprint

### 📋 Prioritized Feature Catalog

|    ID    | Feature Name                                    |   Priority    | Summary                                                                                                                              |  Phase  |
| :------: | :---------------------------------------------- | :-----------: | :----------------------------------------------------------------------------------------------------------------------------------- | :-----: |
| **F-01** | **Bilingual Curriculum & 7-Part Lesson Viewer** |  🔴 P0 (MVP)  | 5-level hierarchy (`Level → Module → Lesson`) with `EN`/`ID` switcher, mandatory 7-part layout, and official source links            | P1 → P4 |
| **F-02** | **In-Browser SQL Playground**                   |  🔴 P0 (MVP)  | Safe client-side SQL editor with schema explorer, instant result table, friendly error hints, one-click reset, and progressive hints |   P1    |
| **F-03** | **Result-Comparison Auto-Grader**               |  🔴 P0 (MVP)  | Grades learner queries by comparing output tables/states rather than exact SQL text, accepting valid alternative solutions           |   P1    |
| **F-04** | **Game-Based Learning Modes**                   | 🔴 P0 / 🟡 P1 | SQL Detective Mystery (P0); Timed Query Challenges (P1); Multi-stage Boss Levels (P2)                                                |  P1–P3  |
| **F-05** | **Gamification & Progress Tracking**            | 🔴 P0 / 🟡 P1 | XP, daily streaks, badges, lesson/module progress bars (P0); Optional opt-in leaderboard with privacy toggle (P1)                    | P1 & P3 |
| **F-06** | **User Accounts & Learner Dashboard**           |  🔴 P0 (MVP)  | Auth flows, guest preview for Lesson 1, and dashboard showing level progress, streak, XP, badges, and next lesson                    |   P1    |
| **F-07** | **Admin Content & User Panel**                  |  🔴 P0 (MVP)  | Protected CRUD panel for Levels, Modules, Bilingual Lessons, Exercises, Quizzes, Games, Datasets, and Users                          |   P1    |
| **F-08** | **Placement Test & Curriculum Search**          |     🟡 P1     | Diagnostic quiz recommending a starting level (L1–L4) + instant bilingual search across lessons, keywords, and games                 |   P2    |

---

### 📚 5-Level Curriculum Roadmap

Every level follows a clean **`Level → Module → Lesson`** progression:

| Level | Track Name                            | Core Modules & Topics                                                                                                                                                                                                                                                                            |                Phase                |
| :---: | :------------------------------------ | :----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | :---------------------------------: |
| **1** | **Database Fundamentals**             | What is data & why databases exist; Tables, rows, columns & data types; Primary & foreign keys; Relationships (`1:1`, `1:N`, `N:M`)                                                                                                                                                              |   🟢 Phase 1 (MVP — `EN` & `ID`)    |
| **2** | **Basic SQL**                         | `SELECT` & aliases; Filtering (`WHERE`, `AND`/`OR`, `IN`, `BETWEEN`, `LIKE`, `IS NULL`); Sorting (`ORDER BY`) & `LIMIT`; Modifying data (`INSERT`, `UPDATE`, `DELETE`) safely                                                                                                                    | 🟢 Phase 1 (MVP — `EN`; `ID` in P2) |
| **3** | **Intermediate SQL**                  | Aggregations (`COUNT`, `SUM`, `AVG`, `MIN`, `MAX`); `GROUP BY` & `HAVING`; Joins (`INNER`, `LEFT`, `RIGHT`, `FULL`, Self-Join); Subqueries (`IN`, `EXISTS`, scalar, derived tables); Database design & normalization (`1NF`, `2NF`, `3NF`)                                                       |             🟡 Phase 2              |
| **4** | **Advanced SQL**                      | Common Table Expressions (CTEs & recursive CTEs); Window functions (`OVER`, `PARTITION BY`, `ROW_NUMBER`, `RANK`, `DENSE_RANK`, `LAG`/`LEAD`, running totals); Indexes & B-Trees; Transactions (`BEGIN`, `COMMIT`, `ROLLBACK`, ACID); Query optimization (`EXPLAIN`); Views & materialized views |             🟠 Phase 3              |
| **5** | **Data Analyst & Data Science Track** | Data cleaning (`COALESCE`, `NULLIF`, deduplication, `CAST`, outlier detection); Date/time & text functions (`DATE_TRUNC`, `EXTRACT`, intervals, string/regex parsing); Retention & cohort analysis; Conversion funnel analysis; End-to-end business case studies on realistic datasets           |             🔵 Phase 4              |

---

### 🧩 Mandatory 7-Part Lesson Blueprint

> [!TIP]
> Every published lesson in KyuelKuest—across all 5 levels—must include all **7 standardized sections** so learners always experience a predictable, low-stress study flow.

|   #   | Section                                            | Purpose & Content Standard                                                                                                                                        |
| :---: | :------------------------------------------------- | :---------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **1** | **Learning Objectives**                            | 2–4 concise, measurable bullet points (_"By the end of this lesson, you will be able to..."_).                                                                    |
| **2** | **Plain-Language Explanation & Real-Life Analogy** | Zero-jargon explanation anchored in everyday life (e.g., comparing a Primary Key to a national ID card or a `JOIN` to matching a café receipt with a price list). |
| **3** | **Technical Explanation**                          | Accurate PostgreSQL syntax, clause execution order, and brief **"Dialect Notes"** where MySQL, SQLite, or SQL Server behave differently.                          |
| **4** | **Runnable Query Examples**                        | 2–3 clean examples learners can load into the playground with one click and tweak freely.                                                                         |
| **5** | **Common Mistakes**                                | 2–3 classic beginner pitfalls (e.g., `= NULL` instead of `IS NULL`, missing `WHERE` in `UPDATE`/`DELETE`) shown as clear **Wrong vs. Right** comparisons.         |
| **6** | **Practice Exercises**                             | 1–3 interactive exercises checked by the Result-Comparison Auto-Grader, backed by 3-tier progressive hints (_Concept Nudge → Clause Structure → Partial Query_).  |
| **7** | **Short Quiz**                                     | 3–5 quick multiple-choice or concept-check questions confirming _understanding_, not rote memorization.                                                           |

---

### 📜 Content Sourcing, Licensing & Verification Policy

- **100% Original Material:** Every explanation, analogy, exercise prompt, quiz question, and detective storyline must be written originally for KyuelKuest. Never copy copyrighted paragraphs from textbooks, blogs, or paid courses.
- **Mandatory Official Documentation Links:** Every lesson must store and display a **"Sources & Official Docs"** list referencing authoritative primary documentation:
  - PostgreSQL Official Documentation (`https://www.postgresql.org/docs/current/`)
  - SQLite Official Documentation (`https://www.sqlite.org/docs.html`) _(for dialect notes)_
  - MySQL Official Reference Manual (`https://dev.mysql.com/doc/`) _(for dialect notes)_
- **Dataset Licensing Gate:**
  - **Levels 1–4 & All Games:** Use **100% original synthetic datasets** crafted specifically for KyuelKuest (zero copyright risk, cleanly scoped for fast browser loading).
  - **Level 5 Case Studies:** Use either original realistic synthetic datasets or verified public datasets licensed under **CC0 (Public Domain)**, **MIT**, or **CC-BY 4.0** (with mandatory attribution). The Admin Panel requires recording both `source_url` and `license_type` before publishing any external dataset. `[VERIFY: Manually inspect the official license terms of every external Level 5 dataset before importing.]`
- **Verification Flag (`[VERIFY]`):** Any uncertain technical edge case, dialect note, or citation drafted during authoring must be marked `[VERIFY]` and kept in `Draft` status until verified against official docs.

---

<details>
<summary><strong>📖 Click to expand User Stories & Acceptance Criteria (F-01 through F-08)</strong></summary>

#### F-01: Bilingual Curriculum & 7-Part Lesson Viewer

- **User Story:** As a beginner learner, I want to follow a clear step-by-step path in English or Indonesian with simple analogies and real examples so I never feel overwhelmed.
- **Acceptance Criteria:**
  - [ ] Lessons are organized strictly by `Level → Module → Lesson` in sequential order.
  - [ ] Switching language (`EN` ↔ `ID`) updates navigation, UI labels, and lesson text while keeping the learner on the same page.
  - [ ] When an `ID` translation is not yet published for a lesson, KyuelKuest displays a polite info notice and falls back cleanly to the `EN` version.
  - [ ] Every published lesson renders all 7 required sections plus its official documentation reference links.

#### F-02: In-Browser SQL Playground

- **User Story:** As a learner without a local database installed, I want to write and run SQL queries alongside the lesson and immediately see results or clear error guidance.
- **Acceptance Criteria:**
  - [ ] Learners can inspect the active exercise's table schema (tables, columns, data types, sample rows) directly inside the playground.
  - [ ] Clicking **Run Query** (or pressing `Ctrl+Enter` / `Cmd+Enter`) executes the query locally in the browser and displays tabular results or errors within `500ms` for standard datasets.
  - [ ] Common SQL syntax/runtime errors display a beginner-friendly plain-language hint alongside the raw PostgreSQL error message.
  - [ ] Clicking **Reset Dataset** restores the sandbox database to its initial state instantly.

#### F-03: Result-Comparison Auto-Grader

- **User Story:** As a learner who solved an exercise using a different valid SQL query than the sample answer, I want my solution accepted if it produces the exact right result.
- **Acceptance Criteria:**
  - [ ] The grader compares the learner's query output against the reference solution's output (column count, normalized cell values, and row multiset).
  - [ ] Exercises **not** requiring sorting accept matching rows in any order; exercises explicitly requiring `ORDER BY` enforce exact row order.
  - [ ] For `INSERT` / `UPDATE` / `DELETE` exercises, the grader verifies the resulting table state after execution against the expected table state.
  - [ ] On mismatch, the UI gives actionable feedback (e.g., _"Expected 5 rows, got 8 rows"_ or _"Row values do not match expected output"_).

#### F-04: Game-Based Learning Modes

- **User Story:** As a student who loses focus on dry drills, I want to solve fun SQL mysteries and challenges so practicing feels engaging.
- **Acceptance Criteria:**
  - [ ] **Detective Mode (MVP):** Displays a case briefing, clue database schema, and sequential chapters unlocked by solving SQL queries, culminating in submitting the final culprit/answer.
  - [ ] **Timed Challenges (Phase 2):** Countdown timer with rapid-fire SQL tasks awarding bonus XP for accuracy and speed.
  - [ ] **Boss Levels (Phase 3):** End-of-level capstone combining multiple concepts from that level into a multi-step challenge.

#### F-05: Gamification & Progress Tracking

- **User Story:** As a self-paced learner, I want to see my XP, streak, and badges grow so I stay motivated to practice regularly.
- **Acceptance Criteria:**
  - [ ] Completing an exercise, quiz, lesson, or game step awards XP **once per unique completion** (re-running cannot farm infinite XP).
  - [ ] Daily streak increments when a learner completes at least one graded exercise or quiz on a new calendar day.
  - [ ] Unlocked badges display their icon, unlock rule, and earned date on the learner dashboard.
  - [ ] **Leaderboard (Phase 3):** Strictly **opt-in** (off by default in profile settings) so beginners never feel pressured.

#### F-06: User Accounts & Learner Dashboard

- **User Story:** As a returning learner, I want my progress saved to my account and a dashboard that takes me straight back to my next lesson.
- **Acceptance Criteria:**
  - [ ] Users can register, log in, log out, and reset forgotten passwords.
  - [ ] Dashboard displays overall completion percentage, current level progress, total XP, active streak, earned badges, and a primary **"Continue Learning"** button.
  - [ ] Guests can try Lesson 1's interactive playground before signing up, accompanied by a gentle prompt to create a free account to save progress.

#### F-07: Admin Content & User Panel

- **User Story:** As the solo admin, I want a clean management panel to write, translate, and publish lessons, quizzes, and games without editing code.
- **Acceptance Criteria:**
  - [ ] Only authenticated users with the `admin` role can access admin routes; non-admins receive `403 Forbidden`.
  - [ ] Admin can create, edit, preview, publish/unpublish (`Draft` vs. `Published`), and reorder Levels, Modules, Bilingual Lessons (`EN`/`ID`), Exercises (setup SQL + reference SQL + progressive hints), Quizzes, Datasets, and Game Cases.
  - [ ] Admin can view registered users, review progress stats, and deactivate abusive accounts.

#### F-08: Placement Test & Curriculum Search (Phase 2)

- **User Story:** As a learner with prior SQL experience, I want to take a quick placement test or search for a topic like "Window Functions" so I can jump straight to the right material.
- **Acceptance Criteria:**
  - [ ] Placement test presents 8–12 mixed conceptual and short SQL questions across Levels 1–4 and recommends a starting level (without locking earlier levels).
  - [ ] Search filters lessons, SQL keywords, and games in the active language (`EN`/`ID`) and navigates directly to results.

</details>

---

## 7. Technical Requirements

High-level product and non-functional constraints only—system architecture, tech stack justifications, sandbox comparison, dialect matrix, database schema, and ADRs are defined in [`Architecture.md`](./Architecture.md).

| Category                        | Requirement                            | Target / Constraint                                                                                                                                                                                                                                                                               |
| :------------------------------ | :------------------------------------- | :------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| **Application Stack**           | Unified Laravel templating flow        | **Laravel 13** using a single Laravel templating flow (no separate SPA frontend repo); must run smoothly on **Windows + VS Code with no Docker or WSL**.                                                                                                                                          |
| **Sandbox Security (Critical)** | Complete learner SQL isolation         | **Zero learner queries** may ever run on the application database. All learner queries execute inside an isolated browser-based SQL sandbox (detailed in [`Architecture.md`](./Architecture.md)).                                                                                                 |
| **Browser Support**             | Modern desktop & mobile browsers       | Latest 2 versions of Chrome, Edge, Firefox, and Safari with WebAssembly enabled.                                                                                                                                                                                                                  |
| **Performance**                 | Fast page loads & instant SQL feedback | `< 2.5s` Largest Contentful Paint (LCP — time until main content appears); `< 500ms` local SQL query execution after sandbox initialization.                                                                                                                                                      |
| **Hosting & Scalability**       | Free/low-cost start, ready to grow     | Runs on **free or low-cost hosting (`$0–$5/month`)** for MVP while scaling easily to hundreds/thousands of concurrent learners because SQL execution is offloaded to learners' browsers. `[VERIFY: Re-check current free-tier limits of selected hosting/database providers at deployment time.]` |
| **Layout & Accessibility**      | Full-width inclusive design            | Responsive mobile-to-ultrawide layout utilizing the **full viewport width** (no large empty side margins; readable line width applied to long paragraphs/forms only) and **WCAG 2.1 AA** accessibility (detailed in [`Design_System.md`](./Design_System.md)).                                    |
| **Localization**                | Bilingual support                      | Full `en` and `id` locale support for UI strings and database-stored curriculum content, with automatic fallback to `en`.                                                                                                                                                                         |
| **Privacy & Legal**             | Minimal PII & open content             | Collect only essential learner data (name, email, hashed password, learning progress); publish original text with official docs links and verified open-licensed datasets.                                                                                                                        |
