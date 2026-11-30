<?php

declare(strict_types=1);

return [
    'meta_title' => 'Learn PostgreSQL in Your Browser',

    // Navigation
    'nav_features' => 'Workbench',
    'nav_compare' => 'Comparison',
    'nav_try' => 'Try Lesson 1',

    // Hero
    'hero_title' => 'Learn SQL in your browser.',
    'hero_subtitle' => 'Run PostgreSQL queries, get graded on the result, and solve detective cases. Nothing to install.',
    'cta_primary' => 'Start learning',
    'cta_guest_try' => 'Try Lesson 1, no signup',
    'cta_dashboard' => 'Go to dashboard',
    'scroll_cue' => 'Scroll to explore',

    // Section 01: Interactive Workbench
    'features_title' => 'Write a query, inspect the table, check the verdict.',
    'feat_1_title' => 'PostgreSQL in your browser',
    'feat_1_body' => 'Runs inside an isolated PGlite WebAssembly engine on your device. Reset any dataset in one click.',
    'feat_1_tag' => 'PGlite 17',
    'feat_2_title' => 'Graded on output tables',
    'feat_2_body' => 'Any valid SQL solution passes because the auto-grader compares result tables, not raw text.',
    'feat_2_tag' => 'Result diff',
    'feat_3_title' => 'Cases and daily streaks',
    'feat_3_body' => 'Build a 28-day practice grid, earn badges, and solve multi-chapter SQL Detective cases.',
    'feat_3_tag' => 'Case #01',

    'demo_run' => 'Run',
    'demo_replay' => 'Replay',
    'demo_tab_sandbox' => 'Sandbox',
    'demo_tab_grader' => 'Grader',
    'demo_tab_case' => 'Detective',
    'demo_meta_sandbox' => '2 rows',
    'demo_meta_grader' => '2 rows',
    'demo_meta_case' => '1 match',
    'demo_match_sandbox' => 'Output matches · +50 XP',
    'demo_match_grader' => 'Alternative query accepted · +50 XP',
    'demo_match_case' => 'Clue #02 verified · +150 XP',

    // Section 02: Comparison
    'compare_title' => 'Practice beats watching videos.',
    'cmp_col_aspect' => 'Workflow',
    'cmp_col_alone' => 'Videos and textbooks',
    'cmp_col_kk' => 'KyuelKuest',
    'cmp_1_a' => 'First query',
    'cmp_1_b' => '30–60 minutes installing a server and setting passwords',
    'cmp_1_c' => 'Under 2 seconds in your browser with zero setup',
    'cmp_1_artifact' => 'psql_wasm ready in 1.8 s',
    'cmp_2_a' => 'Error messages',
    'cmp_2_b' => 'Raw database errors with no guidance',
    'cmp_2_c' => 'Real PostgreSQL error paired with a plain-language hint',
    'cmp_2_artifact' => 'column "ciyt" -> try "city"',
    'cmp_3_a' => 'Grading',
    'cmp_3_b' => 'Manual checks or brittle exact-text matching',
    'cmp_3_c' => 'Compares output tables and accepts valid alternatives',
    'cmp_3_artifact' => '2 queries -> 1 identical result',
    'cmp_4_a' => 'Momentum',
    'cmp_4_b' => 'Dry drills that are easy to abandon',
    'cmp_4_c' => '7-part lessons, detective cases, XP, and streaks',
    'cmp_4_artifact' => '7d streak · +150 XP',

    // Section 03: Learning Path
    'path_title' => 'Five levels, from tables to data science.',
    'path_subtitle' => 'Move step by step from keys and filters into multi-table joins, aggregations, and window analytics.',
    'level_live' => 'Live now',
    'level_soon' => 'Coming soon',
    'path_cta' => 'View full journey',
    'path_sample_label' => 'Sample query',
    'path_topics_label' => 'Core topics',

    // Section 04: Launchpad
    'start_title' => 'Run your first query in 60 seconds.',
    'card_lesson1_tag' => 'Free preview · Lesson 1',
    'card_lesson1_title' => 'What is data and why databases exist',
    'card_lesson1_body' => 'Read the 7-part lesson, edit live PostgreSQL queries, run the auto-grader, and finish the quiz without an account.',
    'card_lesson1_cta' => 'Open Lesson 1',
    'card_case1_tag' => 'SQL Detective · Case #01',
    'card_case1_title' => 'The missing campus coffee fund',
    'card_case1_body' => 'Cross-reference keycard holders, room access logs, and the club ledger across 4 investigative chapters.',
    'card_case1_cta' => 'Play Case #1',
    'case_clue_1' => 'keycards',
    'case_clue_2' => 'room_logs',
    'case_clue_3' => 'club_ledger',

    // Footer
    'footer_headline' => 'Ready to query real tables?',
    'footer_cta' => 'Start learning',
    'footer_summary' => 'Interactive PostgreSQL lessons, browser sandboxes, and SQL Detective mysteries.',
    'footer_col_learn' => 'Learn',
    'footer_col_workspace' => 'Workspace',
    'footer_col_runtime' => 'Runtime',
    'footer_engine_pg' => 'PostgreSQL 17 (PGlite WASM)',
    'footer_engine_dialects' => 'Dialect notes: MySQL · SQLite · SQL Server',
    'footer_engine_isolation' => 'Execution: Isolated per browser tab',
    'footer_back_top' => 'Back to top',
    'footer_note' => 'Built with Laravel, Livewire, and PGlite (PostgreSQL in WebAssembly).',
];
