<?php

declare(strict_types=1);

namespace Database\Seeders\Levels;

use App\Enums\ExerciseCheckType;

class Level7DataAnalystDsCurriculum
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function modules(): array
    {
        return [
            [
                'slug' => 'data-cleaning-and-time-series',
                'order_index' => 1,
                'title' => [
                    'en' => 'Data Cleaning, JSONB Telemetry & Time-Series Foundations',
                    'id' => 'Pembersihan Data, Telemetri JSONB & Deret Waktu',
                ],
                'description' => [
                    'en' => 'Normalize messy strings, deduplicate retry logs and handle NULL imputation honestly, unpack JSONB event payloads, and fill missing calendar gaps with GENERATE_SERIES.',
                    'id' => 'Normalisasi teks kotor, deduplikasi log ganda serta imputasi NULL secara akurat, ekstrak payload JSONB, dan tambal celah kalender deret waktu memakai GENERATE_SERIES.',
                ],
                'lessons' => [
                    self::lesson71CleaningMessyStringsAndTypes(),
                    self::lesson72DeduplicationAndImputation(),
                    self::lesson73JsonbEventTelemetry(),
                    self::lesson74TimeSeriesDateTruncAndGapFilling(),
                ],
            ],
            [
                'slug' => 'product-analytics-and-ds-features',
                'order_index' => 2,
                'title' => [
                    'en' => 'Product Analytics, Cohorts, RFM & Data Science Features',
                    'id' => 'Analitik Produk, Kohort, RFM & Fitur Data Science',
                ],
                'description' => [
                    'en' => 'Measure user conversion funnels, retention cohorts, FinPay RFM segments, A/B test medians vs outliers, and z-score ML feature tables directly inside PostgreSQL.',
                    'id' => 'Ukur funnel konversi, retensi kohort, segmentasi RFM FinPay, median vs outlier A/B test, serta tabel fitur ML berstandar z-score langsung di PostgreSQL.',
                ],
                'lessons' => [
                    self::lesson75FunnelAndConversionAnalysis(),
                    self::lesson76CohortRetentionAnalysis(),
                    self::lesson77RfmSegmentationAndLtv(),
                    self::lesson78OutliersAbTestingAndMlFeatures(),
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson71CleaningMessyStringsAndTypes(): array
    {
        return [
            'slug' => 'cleaning-messy-strings-and-types',
            'order_index' => 1,
            'xp_reward' => 115,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: String Functions & Operators', 'url' => 'https://www.postgresql.org/docs/current/functions-string.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Data Cleaning: BTRIM, INITCAP, SPLIT_PART & Safe Casting',
                    'objectives_json' => [
                        'Standardize inconsistent casing and stray whitespace (`  jakarta `, `SURABAYA `) using `INITCAP(BTRIM(...))`.',
                        'Parse structured substrings like email domains with `SPLIT_PART(text, delimiter, field)`.',
                        'Guard division and numeric type conversions with `NULLIF(..., 0)` and explicit casts.',
                    ],
                    'analogy_md' => "Real-world sign-up forms produce messy dimensions: `'  jakarta '`, `'Jakarta'`, `'bandung'`, `'  Bandung'`, `'SURABAYA '`. If you run `GROUP BY city` directly on `users`, your executive dashboard splits one city into three tiny bars!\n\nBefore visualizing anything, Data Analysts run a cleaning layer: `BTRIM(city)` strips leading/trailing spaces, `INITCAP(...)` normalizes title case, `SPLIT_PART(email, '@', 2)` isolates corporate vs consumer email domains, and `NULLIF(divisor, 0)` protects ratios from division-by-zero crashes.",
                    'technical_md' => "```sql\n-- 1. Clean city names and extract email domains\nSELECT\n    id,\n    full_name,\n    INITCAP(BTRIM(city)) AS clean_city,\n    SPLIT_PART(email, '@', 2) AS email_domain\nFROM users\nORDER BY id ASC;\n\n-- 2. Group accurately AFTER cleaning messy strings\nSELECT\n    INITCAP(BTRIM(city)) AS clean_city,\n    COUNT(*) AS user_count\nFROM users\nGROUP BY INITCAP(BTRIM(city))\nORDER BY user_count DESC, clean_city ASC;\n```",
                    'examples_json' => [
                        ['title' => 'Standardize messy cities and inspect email domains', 'sql' => "SELECT id, full_name, city AS raw_city, INITCAP(BTRIM(city)) AS clean_city, SPLIT_PART(email, '@', 2) AS email_domain FROM users ORDER BY id ASC;"],
                        ['title' => 'Safe margin percentage with NULLIF guard', 'sql' => 'SELECT id, name, unit_price_idr, cost_idr, ROUND((unit_price_idr - cost_idr) * 100.0 / NULLIF(unit_price_idr, 0), 1) AS gross_margin_pct FROM products ORDER BY gross_margin_pct DESC;'],
                        ['title' => 'Clean city user distribution', 'sql' => 'SELECT INITCAP(BTRIM(city)) AS clean_city, COUNT(*) AS user_count FROM users GROUP BY INITCAP(BTRIM(city)) ORDER BY user_count DESC, clean_city ASC;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Grouping on raw uncleaned dimension columns',
                            'wrong' => 'SELECT city, COUNT(*) FROM users GROUP BY city;',
                            'right' => 'SELECT INITCAP(BTRIM(city)) AS clean_city, COUNT(*) FROM users GROUP BY INITCAP(BTRIM(city));',
                            'note' => 'Without `INITCAP(BTRIM(city))`, `'."'bandung'".'` and `'."'  Bandung'".'` split into separate groups!',
                        ],
                        [
                            'title' => 'Integer division truncation in ratio calculations',
                            'wrong' => 'SELECT (unit_price_idr - cost_idr) / unit_price_idr AS margin_ratio FROM products;',
                            'right' => 'SELECT ROUND((unit_price_idr - cost_idr) * 100.0 / NULLIF(unit_price_idr, 0), 2) AS margin_pct FROM products;',
                            'note' => 'Integer `/` integer returns `0` for margins under 100%. Multiply by `100.0` or cast `::NUMERIC`!',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Pembersihan Data: BTRIM, INITCAP, SPLIT_PART & Casting Aman',
                    'objectives_json' => [
                        'Menyeragamkan huruf kapital dan spasi liar (`  jakarta `, `SURABAYA `) memakai `INITCAP(BTRIM(...))`.',
                        'Mengekstrak bagian string terstruktur seperti domain email memakai `SPLIT_PART(teks, pemisah, posisi)`.',
                        'Melindungi perhitungan rasio dari pembagian nol memakai `NULLIF(..., 0)` dan cast eksplisit.',
                    ],
                    'analogy_md' => "Formulir pendaftaran di dunia nyata selalu menghasilkan dimensi kotor: `'  jakarta '`, `'Jakarta'`, `'bandung'`, `'  Bandung'`, `'SURABAYA '`. Jika kamu langsung memakai `GROUP BY city`, satu kota akan terpecah menjadi tiga batang terpisah di dasbor!\n\nAnalis Data selalu membersihkan data terlebih dahulu: `BTRIM(city)` memangkas spasi depan/belakang, `INITCAP(...)` menyeragamkan kapitalisasi, `SPLIT_PART(email, '@', 2)` mengambil domain email, dan `NULLIF(penyebut, 0)` mencegah error pembagian nol.",
                    'technical_md' => "```sql\n-- 1. Bersihkan nama kota dan ekstrak domain email\nSELECT\n    id,\n    full_name,\n    INITCAP(BTRIM(city)) AS clean_city,\n    SPLIT_PART(email, '@', 2) AS email_domain\nFROM users\nORDER BY id ASC;\n\n-- 2. Kelompokkan SETELAH membersihkan dimensi teks\nSELECT\n    INITCAP(BTRIM(city)) AS clean_city,\n    COUNT(*) AS user_count\nFROM users\nGROUP BY INITCAP(BTRIM(city))\nORDER BY user_count DESC, clean_city ASC;\n```",
                    'examples_json' => [
                        ['title' => 'Normalisasi kota kotor dan ekstrak domain email', 'sql' => "SELECT id, full_name, city AS raw_city, INITCAP(BTRIM(city)) AS clean_city, SPLIT_PART(email, '@', 2) AS email_domain FROM users ORDER BY id ASC;"],
                        ['title' => 'Persentase margin aman dengan penjaga NULLIF', 'sql' => 'SELECT id, name, unit_price_idr, cost_idr, ROUND((unit_price_idr - cost_idr) * 100.0 / NULLIF(unit_price_idr, 0), 1) AS gross_margin_pct FROM products ORDER BY gross_margin_pct DESC;'],
                        ['title' => 'Distribusi pengguna per kota bersih', 'sql' => 'SELECT INITCAP(BTRIM(city)) AS clean_city, COUNT(*) AS user_count FROM users GROUP BY INITCAP(BTRIM(city)) ORDER BY user_count DESC, clean_city ASC;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Melakukan GROUP BY pada kolom teks mentah yang belum dibersihkan',
                            'wrong' => 'SELECT city, COUNT(*) FROM users GROUP BY city;',
                            'right' => 'SELECT INITCAP(BTRIM(city)) AS clean_city, COUNT(*) FROM users GROUP BY INITCAP(BTRIM(city));',
                            'note' => 'Tanpa `INITCAP(BTRIM(city))`, `'."'bandung'".'` dan `'."'  Bandung'".'` terhitung sebagai kota berbeda!',
                        ],
                        [
                            'title' => 'Pemotongan angka bulat saat pembagian rasio',
                            'wrong' => 'SELECT (unit_price_idr - cost_idr) / unit_price_idr AS margin_ratio FROM products;',
                            'right' => 'SELECT ROUND((unit_price_idr - cost_idr) * 100.0 / NULLIF(unit_price_idr, 0), 2) AS margin_pct FROM products;',
                            'note' => 'Pembagian integer menghasilkan `0` untuk margin di bawah 100%. Kalikan `100.0` atau cast ke `NUMERIC`.',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => "Task 1 (Guided): Select `id`, `full_name`, `INITCAP(BTRIM(city)) AS clean_city`, and `SPLIT_PART(email, '@', 2) AS email_domain` from `users`, ordered by `id ASC`.",
                        'id' => "Tugas 1 (Terbimbing): Pilih `id`, `full_name`, `INITCAP(BTRIM(city)) AS clean_city`, dan `SPLIT_PART(email, '@', 2) AS email_domain` dari `users`, urutkan `id ASC`.",
                    ],
                    'starter_sql' => "SELECT\n    id,\n    full_name,\n    ___ AS clean_city,\n    ___ AS email_domain\nFROM users\nORDER BY id ASC;",
                    'reference_solution_sql' => "SELECT id, full_name, INITCAP(BTRIM(city)) AS clean_city, SPLIT_PART(email, '@', 2) AS email_domain FROM users ORDER BY id ASC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Wrap `city` with `INITCAP(BTRIM(city)) AS clean_city`.',
                            "Extract the domain after `@` using `SPLIT_PART(email, '@', 2) AS email_domain`.",
                            "Run `SELECT id, full_name, INITCAP(BTRIM(city)) AS clean_city, SPLIT_PART(email, '@', 2) AS email_domain FROM users ORDER BY id ASC;`",
                        ],
                        'id' => [
                            'Bungkus `city` dengan `INITCAP(BTRIM(city)) AS clean_city`.',
                            "Ambil domain setelah `@` memakai `SPLIT_PART(email, '@', 2) AS email_domain`.",
                            "Jalankan `SELECT id, full_name, INITCAP(BTRIM(city)) AS clean_city, SPLIT_PART(email, '@', 2) AS email_domain FROM users ORDER BY id ASC;`",
                        ],
                    ],
                    'xp_reward' => 50,
                ],
                [
                    'prompt' => [
                        'en' => 'Task 2 (Applied): Count NusaTech `users` grouped by their normalized city (`INITCAP(BTRIM(city)) AS clean_city`), returning `clean_city` and `COUNT(*) AS user_count`, ordered by `user_count DESC, clean_city ASC`.',
                        'id' => 'Tugas 2 (Terapan): Hitung jumlah `users` NusaTech menurut kota yang sudah dinormalisasi (`INITCAP(BTRIM(city)) AS clean_city`), kembalikan `clean_city` dan `COUNT(*) AS user_count`, urutkan `user_count DESC, clean_city ASC`.',
                    ],
                    'starter_sql' => "SELECT\n    ___ AS clean_city,\n    COUNT(*) AS user_count\nFROM users\nGROUP BY ___\nORDER BY user_count DESC, clean_city ASC;",
                    'reference_solution_sql' => 'SELECT INITCAP(BTRIM(city)) AS clean_city, COUNT(*) AS user_count FROM users GROUP BY INITCAP(BTRIM(city)) ORDER BY user_count DESC, clean_city ASC;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Repeat `INITCAP(BTRIM(city))` inside `GROUP BY`.',
                            'Order by `user_count DESC, clean_city ASC`.',
                            'Run `SELECT INITCAP(BTRIM(city)) AS clean_city, COUNT(*) AS user_count FROM users GROUP BY INITCAP(BTRIM(city)) ORDER BY user_count DESC, clean_city ASC;`',
                        ],
                        'id' => [
                            'Ulangi `INITCAP(BTRIM(city))` pada `GROUP BY`.',
                            'Urutkan `user_count DESC, clean_city ASC`.',
                            'Jalankan `SELECT INITCAP(BTRIM(city)) AS clean_city, COUNT(*) AS user_count FROM users GROUP BY INITCAP(BTRIM(city)) ORDER BY user_count DESC, clean_city ASC;`',
                        ],
                    ],
                    'xp_reward' => 65,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => "What does `INITCAP(BTRIM('  SURABAYA '))` return?",
                        'id' => "Apa hasil dari `INITCAP(BTRIM('  SURABAYA '))`?",
                    ],
                    'options_json' => [
                        'en' => ["`'Surabaya'`", "`'  Surabaya '`", "`'SURABAYA'`", "`'surabaya'`"],
                        'id' => ["`'Surabaya'`", "`'  Surabaya '`", "`'SURABAYA'`", "`'surabaya'`"],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`BTRIM` strips spaces on both ends first, then `INITCAP` formats `'."'SURABAYA'".'` as `'."'Surabaya'".'`.',
                        'id' => '`BTRIM` menghapus spasi di kedua sisi lebih dulu, lalu `INITCAP` mengubah `'."'SURABAYA'".'` menjadi `'."'Surabaya'".'`.',
                    ],
                ],
                [
                    'question' => [
                        'en' => "What does `SPLIT_PART('alya@nusatech.id', '@', 2)` return?",
                        'id' => "Apa hasil dari `SPLIT_PART('alya@nusatech.id', '@', 2)`?",
                    ],
                    'options_json' => [
                        'en' => ["`'nusatech.id'`", "`'alya'`", "`'@nusatech.id'`", "`'id'`"],
                        'id' => ["`'nusatech.id'`", "`'alya'`", "`'@nusatech.id'`", "`'id'`"],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'The 2nd token split by `@` is `'."'nusatech.id'".'`.',
                        'id' => 'Bagian ke-2 hasil pemecahan tanda `@` adalah `'."'nusatech.id'".'`.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why do analysts write `x / NULLIF(y, 0)` instead of `x / y`?',
                        'id' => 'Mengapa analis menulis `x / NULLIF(y, 0)` daripada `x / y`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'So zero denominators become `NULL` (yielding a `NULL` ratio) instead of crashing the query with division-by-zero',
                            'To turn `NULL` into zero',
                            'To speed up string sorting',
                            'To double the precision of floats',
                        ],
                        'id' => [
                            'Agar penyebut nol berubah menjadi `NULL` sehingga kueri tidak crash terkena division-by-zero',
                            'Untuk mengubah `NULL` menjadi nol',
                            'Untuk mempercepat pengurutan teks',
                            'Untuk menggandakan presisi float',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`NULLIF(y, 0)` returns `NULL` when `y = 0`, preventing division-by-zero aborts.',
                        'id' => '`NULLIF(y, 0)` mengembalikan `NULL` saat `y = 0` sehingga pembagian nol tidak menggagalkan kueri.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson72DeduplicationAndImputation(): array
    {
        return [
            'slug' => 'deduplication-and-imputation',
            'order_index' => 2,
            'xp_reward' => 115,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: DISTINCT ON & Window Functions', 'url' => 'https://www.postgresql.org/docs/current/sql-select.html#SQL-DISTINCT'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Deduplicating Event Logs & Honest NULL Imputation',
                    'objectives_json' => [
                        'Eliminate double-click or retry duplicates from telemetry tables (`web_events`) using `ROW_NUMBER() OVER (PARTITION BY ...)`.',
                        'Contrast `DISTINCT ON (...)` (PostgreSQL shorthand) with portable ANSI `ROW_NUMBER() = 1` CTEs.',
                        'Understand when keeping `NULL` (`AVG(spend)` = AOV) differs statistically from imputing `0` (`AVG(COALESCE(spend, 0))` = ARPU).',
                    ],
                    'analogy_md' => "In `nusatech_commerce`, users sometimes tap twice on flaky mobile Wi-Fi, firing two `add_to_cart` or `checkout_paid` pings 3 seconds apart! If you count raw rows, conversion rates look artificially inflated.\n\nData engineers strip duplicate pings cleanly with `ROW_NUMBER() OVER (PARTITION BY user_id, session_id, event_name ORDER BY occurred_at ASC, id ASC) = 1`.\n\nMeanwhile, in `ab_experiments`, non-converters have `spend_7d_idr IS NULL`. Leaving `NULL` computes **average spend per paying converter**, whereas `COALESCE(spend_7d_idr, 0)` computes **ARPU (Average Revenue Per Assigned User)**—both numbers matter, and confusing them misleads product decisions!",
                    'technical_md' => "```sql\n-- 1. Portable deduplication keeping the earliest event per (user_id, session_id, event_name)\nWITH clean_events AS (\n    SELECT\n        id, user_id, session_id, event_name, occurred_at,\n        ROW_NUMBER() OVER (PARTITION BY user_id, session_id, event_name ORDER BY occurred_at ASC, id ASC) AS rn\n    FROM web_events\n)\nSELECT id, user_id, session_id, event_name, occurred_at\nFROM clean_events\nWHERE rn = 1\nORDER BY id ASC;\n\n-- 2. Compare raw AVG (converters only) vs zero-imputed AVG (all assigned users = ARPU)\nSELECT\n    variant,\n    COUNT(*) AS assigned_users,\n    ROUND(AVG(spend_7d_idr), 0) AS avg_converter_spend,\n    ROUND(AVG(COALESCE(spend_7d_idr, 0)), 0) AS arpu_imputed_zero\nFROM ab_experiments\nGROUP BY variant\nORDER BY variant ASC;\n```",
                    'examples_json' => [
                        ['title' => 'Deduplicate web_events retries with ROW_NUMBER()', 'sql' => 'WITH clean_events AS (SELECT id, user_id, session_id, event_name, occurred_at, ROW_NUMBER() OVER (PARTITION BY user_id, session_id, event_name ORDER BY occurred_at ASC, id ASC) AS rn FROM web_events) SELECT id, user_id, session_id, event_name, occurred_at FROM clean_events WHERE rn = 1 ORDER BY id ASC;'],
                        ['title' => 'PostgreSQL DISTINCT ON equivalent', 'sql' => 'SELECT DISTINCT ON (user_id, session_id, event_name) id, user_id, session_id, event_name, occurred_at FROM web_events ORDER BY user_id, session_id, event_name, occurred_at ASC, id ASC;'],
                        ['title' => 'Converter AOV vs zero-imputed ARPU in ab_experiments', 'sql' => 'SELECT variant, COUNT(*) AS assigned_users, ROUND(AVG(spend_7d_idr), 0) AS avg_converter_spend, ROUND(AVG(COALESCE(spend_7d_idr, 0)), 0) AS arpu_imputed_zero FROM ab_experiments GROUP BY variant ORDER BY variant ASC;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Imputing NULL as 0 when reporting converter-only averages',
                            'wrong' => 'SELECT variant, ROUND(AVG(COALESCE(spend_7d_idr, 0)), 0) AS avg_paying_customer_spend FROM ab_experiments GROUP BY variant;',
                            'right' => 'SELECT variant, ROUND(AVG(spend_7d_idr), 0) AS avg_paying_customer_spend, ROUND(AVG(COALESCE(spend_7d_idr, 0)), 0) AS arpu FROM ab_experiments GROUP BY variant;',
                            'note' => 'Labeling zero-imputed averages as "average buyer spend" drags the metric down by mixing non-buyers (`0`) into buyer totals!',
                        ],
                        [
                            'title' => 'Deduplicating with SELECT DISTINCT when timestamps differ by 3 seconds',
                            'wrong' => 'SELECT DISTINCT user_id, session_id, event_name, occurred_at FROM web_events;',
                            'right' => 'WITH c AS (SELECT *, ROW_NUMBER() OVER (PARTITION BY user_id, session_id, event_name ORDER BY occurred_at, id) AS rn FROM web_events) SELECT id, user_id, session_id, event_name, occurred_at FROM c WHERE rn = 1;',
                            'note' => 'Because retry rows differ in `occurred_at` (`10:10:00` vs `10:10:04`), `SELECT DISTINCT` keeps both rows unless you deduplicate by key!',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Deduplikasi Log Event & Imputasi NULL Secara Jujur',
                    'objectives_json' => [
                        'Menghapus duplikat klik-ganda atau retry dari log telemetri (`web_events`) memakai `ROW_NUMBER() OVER (PARTITION BY ...)`.',
                        'Membandingkan sintaks PostgreSQL `DISTINCT ON (...)` dengan pola CTE ANSI portabel `ROW_NUMBER() = 1`.',
                        'Membedakan dampak statistik mempertahankan `NULL` (`AVG(spend)` = rata-rata pembeli) vs mengimputasi `0` (`AVG(COALESCE(spend, 0))` = ARPU).',
                    ],
                    'analogy_md' => "Pada `nusatech_commerce`, pengguna di Wi-Fi lambat terkadang mengetuk dua kali sehingga `web_events` mencatat dua ping `add_to_cart` atau `checkout_paid` berselisih 3 detik! Menghitung baris mentah akan menggelembungkan metrik konversi.\n\nData engineer membersihkan duplikat lewat `ROW_NUMBER() OVER (PARTITION BY user_id, session_id, event_name ORDER BY occurred_at ASC, id ASC) = 1`.\n\nSementara pada `ab_experiments`, pengguna yang gagal konversi memiliki `spend_7d_idr IS NULL`. Membiarkan `NULL` menghitung **rata-rata belanja pembeli**, sedangkan `COALESCE(spend_7d_idr, 0)` menghitung **ARPU (rata-rata pendapatan per seluruh pengguna eksperimen)**!",
                    'technical_md' => "```sql\n-- 1. Deduplikasi portabel: ambil event paling awal per (user_id, session_id, event_name)\nWITH clean_events AS (\n    SELECT\n        id, user_id, session_id, event_name, occurred_at,\n        ROW_NUMBER() OVER (PARTITION BY user_id, session_id, event_name ORDER BY occurred_at ASC, id ASC) AS rn\n    FROM web_events\n)\nSELECT id, user_id, session_id, event_name, occurred_at\nFROM clean_events\nWHERE rn = 1\nORDER BY id ASC;\n\n-- 2. Bandingkan AVG pembeli vs ARPU hasil imputasi nol\nSELECT\n    variant,\n    COUNT(*) AS assigned_users,\n    ROUND(AVG(spend_7d_idr), 0) AS avg_converter_spend,\n    ROUND(AVG(COALESCE(spend_7d_idr, 0)), 0) AS arpu_imputed_zero\nFROM ab_experiments\nGROUP BY variant\nORDER BY variant ASC;\n```",
                    'examples_json' => [
                        ['title' => 'Deduplikasi retry di web_events dengan ROW_NUMBER()', 'sql' => 'WITH clean_events AS (SELECT id, user_id, session_id, event_name, occurred_at, ROW_NUMBER() OVER (PARTITION BY user_id, session_id, event_name ORDER BY occurred_at ASC, id ASC) AS rn FROM web_events) SELECT id, user_id, session_id, event_name, occurred_at FROM clean_events WHERE rn = 1 ORDER BY id ASC;'],
                        ['title' => 'Alternatif ringkas PostgreSQL DISTINCT ON', 'sql' => 'SELECT DISTINCT ON (user_id, session_id, event_name) id, user_id, session_id, event_name, occurred_at FROM web_events ORDER BY user_id, session_id, event_name, occurred_at ASC, id ASC;'],
                        ['title' => 'Perbandingan rata-rata pembeli vs ARPU pada ab_experiments', 'sql' => 'SELECT variant, COUNT(*) AS assigned_users, ROUND(AVG(spend_7d_idr), 0) AS avg_converter_spend, ROUND(AVG(COALESCE(spend_7d_idr, 0)), 0) AS arpu_imputed_zero FROM ab_experiments GROUP BY variant ORDER BY variant ASC;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Mengimputasi NULL ke 0 saat melaporkan rata-rata khusus pembeli',
                            'wrong' => 'SELECT variant, ROUND(AVG(COALESCE(spend_7d_idr, 0)), 0) AS avg_paying_customer_spend FROM ab_experiments GROUP BY variant;',
                            'right' => 'SELECT variant, ROUND(AVG(spend_7d_idr), 0) AS avg_paying_customer_spend, ROUND(AVG(COALESCE(spend_7d_idr, 0)), 0) AS arpu FROM ab_experiments GROUP BY variant;',
                            'note' => 'Menyebut hasil imputasi nol sebagai "rata-rata belanja pembeli" mencampur pengguna non-pembeli (`0`) ke dalam rata-rata pembeli.',
                        ],
                        [
                            'title' => 'Mengandalkan SELECT DISTINCT saat timestamp berbeda beberapa detik',
                            'wrong' => 'SELECT DISTINCT user_id, session_id, event_name, occurred_at FROM web_events;',
                            'right' => 'WITH c AS (SELECT *, ROW_NUMBER() OVER (PARTITION BY user_id, session_id, event_name ORDER BY occurred_at, id) AS rn FROM web_events) SELECT id, user_id, session_id, event_name, occurred_at FROM c WHERE rn = 1;',
                            'note' => 'Karena waktu event duplikat berbeda 3-4 detik, `SELECT DISTINCT` gagal membuangnya kecuali memakai kunci partisi.',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => 'Task 1 (Guided): Deduplicate `web_events` using a CTE `clean_events` with `ROW_NUMBER() OVER (PARTITION BY user_id, session_id, event_name ORDER BY occurred_at ASC, id ASC) AS rn`. Return `id`, `user_id`, `session_id`, `event_name`, `occurred_at` where `rn = 1`, ordered by `id ASC`.',
                        'id' => 'Tugas 1 (Terbimbing): Deduplikasi `web_events` memakai CTE `clean_events` dengan `ROW_NUMBER() OVER (PARTITION BY user_id, session_id, event_name ORDER BY occurred_at ASC, id ASC) AS rn`. Kembalikan `id`, `user_id`, `session_id`, `event_name`, `occurred_at` untuk `rn = 1`, urutkan `id ASC`.',
                    ],
                    'starter_sql' => "WITH clean_events AS (\n    SELECT\n        id, user_id, session_id, event_name, occurred_at,\n        ___ AS rn\n    FROM web_events\n)\nSELECT id, user_id, session_id, event_name, occurred_at\nFROM clean_events\nWHERE rn = 1\nORDER BY id ASC;",
                    'reference_solution_sql' => 'WITH clean_events AS (SELECT id, user_id, session_id, event_name, occurred_at, ROW_NUMBER() OVER (PARTITION BY user_id, session_id, event_name ORDER BY occurred_at ASC, id ASC) AS rn FROM web_events) SELECT id, user_id, session_id, event_name, occurred_at FROM clean_events WHERE rn = 1 ORDER BY id ASC;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Partition by `(user_id, session_id, event_name)`.',
                            'Order within each partition by `occurred_at ASC, id ASC` inside `ROW_NUMBER()`.',
                            'Run `WITH clean_events AS (SELECT id, user_id, session_id, event_name, occurred_at, ROW_NUMBER() OVER (PARTITION BY user_id, session_id, event_name ORDER BY occurred_at ASC, id ASC) AS rn FROM web_events) SELECT id, user_id, session_id, event_name, occurred_at FROM clean_events WHERE rn = 1 ORDER BY id ASC;`',
                        ],
                        'id' => [
                            'Partisikan menurut `(user_id, session_id, event_name)`.',
                            'Urutkan di dalam partisi memakai `occurred_at ASC, id ASC`.',
                            'Jalankan `WITH clean_events AS (SELECT id, user_id, session_id, event_name, occurred_at, ROW_NUMBER() OVER (PARTITION BY user_id, session_id, event_name ORDER BY occurred_at ASC, id ASC) AS rn FROM web_events) SELECT id, user_id, session_id, event_name, occurred_at FROM clean_events WHERE rn = 1 ORDER BY id ASC;`',
                        ],
                    ],
                    'xp_reward' => 50,
                ],
                [
                    'prompt' => [
                        'en' => 'Task 2 (Applied): Group `ab_experiments` by `variant` and output `variant`, `COUNT(*) AS assigned_users`, `ROUND(AVG(spend_7d_idr), 0) AS avg_converter_spend`, and `ROUND(AVG(COALESCE(spend_7d_idr, 0)), 0) AS arpu_imputed_zero`, ordered by `variant ASC`.',
                        'id' => 'Tugas 2 (Terapan): Kelompokkan `ab_experiments` menurut `variant` lalu tampilkan `variant`, `COUNT(*) AS assigned_users`, `ROUND(AVG(spend_7d_idr), 0) AS avg_converter_spend`, serta `ROUND(AVG(COALESCE(spend_7d_idr, 0)), 0) AS arpu_imputed_zero`, urutkan `variant ASC`.',
                    ],
                    'starter_sql' => "SELECT\n    variant,\n    COUNT(*) AS assigned_users,\n    \nFROM ab_experiments\nGROUP BY variant\nORDER BY variant ASC;",
                    'reference_solution_sql' => 'SELECT variant, COUNT(*) AS assigned_users, ROUND(AVG(spend_7d_idr), 0) AS avg_converter_spend, ROUND(AVG(COALESCE(spend_7d_idr, 0)), 0) AS arpu_imputed_zero FROM ab_experiments GROUP BY variant ORDER BY variant ASC;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Compute `ROUND(AVG(spend_7d_idr), 0) AS avg_converter_spend`.',
                            'Compute `ROUND(AVG(COALESCE(spend_7d_idr, 0)), 0) AS arpu_imputed_zero`.',
                            'Run `SELECT variant, COUNT(*) AS assigned_users, ROUND(AVG(spend_7d_idr), 0) AS avg_converter_spend, ROUND(AVG(COALESCE(spend_7d_idr, 0)), 0) AS arpu_imputed_zero FROM ab_experiments GROUP BY variant ORDER BY variant ASC;`',
                        ],
                        'id' => [
                            'Hitung `ROUND(AVG(spend_7d_idr), 0) AS avg_converter_spend`.',
                            'Hitung `ROUND(AVG(COALESCE(spend_7d_idr, 0)), 0) AS arpu_imputed_zero`.',
                            'Jalankan `SELECT variant, COUNT(*) AS assigned_users, ROUND(AVG(spend_7d_idr), 0) AS avg_converter_spend, ROUND(AVG(COALESCE(spend_7d_idr, 0)), 0) AS arpu_imputed_zero FROM ab_experiments GROUP BY variant ORDER BY variant ASC;`',
                        ],
                    ],
                    'xp_reward' => 65,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'Why does `AVG(COALESCE(spend_7d_idr, 0))` return a smaller number than `AVG(spend_7d_idr)` when non-converters are `NULL`?',
                        'id' => 'Mengapa `AVG(COALESCE(spend_7d_idr, 0))` menghasilkan angka lebih kecil daripada `AVG(spend_7d_idr)` saat non-pembeli bernilai `NULL`?',
                    ],
                    'options_json' => [
                        'en' => [
                            '`AVG(col)` ignores `NULL`s in both numerator and denominator, whereas `COALESCE(col, 0)` turns `NULL` into zero and counts non-converters in the denominator',
                            '`COALESCE` divides by 100',
                            '`AVG(col)` counts `NULL` as negative',
                            'PostgreSQL sorts zeros last',
                        ],
                        'id' => [
                            '`AVG(col)` mengabaikan `NULL` di pembilang dan penyebut, sedangkan `COALESCE(col, 0)` menghitung `0` ke dalam penyebut',
                            '`COALESCE` membagi dengan 100',
                            '`AVG(col)` menganggap `NULL` negatif',
                            'PostgreSQL membuang angka nol',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`AVG(spend)` averages converters only; `AVG(COALESCE(spend, 0))` averages across all assigned users (ARPU).',
                        'id' => '`AVG(spend)` merata-ratakan pembeli saja; `AVG(COALESCE(spend, 0))` merata-ratakan seluruh pengguna (ARPU).',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Which window expression keeps the single **earliest** event when duplicates share `(user_id, session_id, event_name)`?',
                        'id' => 'Ekspresi window mana yang mempertahankan **satu** event paling awal saat ada duplikat pada `(user_id, session_id, event_name)`?',
                    ],
                    'options_json' => [
                        'en' => [
                            '`ROW_NUMBER() OVER (PARTITION BY user_id, session_id, event_name ORDER BY occurred_at ASC, id ASC) = 1`',
                            '`RANK() OVER (ORDER BY occurred_at DESC) = 1`',
                            '`COUNT(*) OVER () = 1`',
                            '`LAG(id) OVER (ORDER BY id) IS NULL`',
                        ],
                        'id' => [
                            '`ROW_NUMBER() OVER (PARTITION BY user_id, session_id, event_name ORDER BY occurred_at ASC, id ASC) = 1`',
                            '`RANK() OVER (ORDER BY occurred_at DESC) = 1`',
                            '`COUNT(*) OVER () = 1`',
                            '`LAG(id) OVER (ORDER BY id) IS NULL`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`PARTITION BY` groups potential duplicates together, and `ORDER BY occurred_at ASC, id ASC` gives the earliest ping `rn = 1`.',
                        'id' => '`PARTITION BY` mengelompokkan kunci duplikat, dan `ORDER BY occurred_at ASC, id ASC` memberi nomor `1` pada ping terawal.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'What is true about PostgreSQL `DISTINCT ON (col1, col2)`?',
                        'id' => 'Apa hal penting saat memakai `DISTINCT ON (col1, col2)` di PostgreSQL?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Its leading `ORDER BY` expressions must match the columns inside `DISTINCT ON (...)`',
                            'It is standard across SQLite and MySQL too',
                            'It only keeps numeric columns',
                            'It deletes duplicate rows permanently from disk',
                        ],
                        'id' => [
                            'Kolom awal `ORDER BY` wajib cocok dengan kolom di dalam `DISTINCT ON (...)`',
                            'Sintaks ini standar dan didukung pula oleh SQLite serta MySQL',
                            'Hanya bekerja untuk kolom angka',
                            'Menghapus baris duplikat secara permanen dari tabel',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`DISTINCT ON` is PostgreSQL-specific and requires `ORDER BY` to start with the `DISTINCT ON` expressions.',
                        'id' => '`DISTINCT ON` khusus PostgreSQL dan mensyaratkan `ORDER BY` dimulai dengan ekspresi `DISTINCT ON`.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson73JsonbEventTelemetry(): array
    {
        return [
            'slug' => 'jsonb-event-telemetry',
            'order_index' => 3,
            'xp_reward' => 115,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: JSON Functions and Operators', 'url' => 'https://www.postgresql.org/docs/current/functions-json.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Semi-Structured JSONB Telemetry: ->, ->> & @> Filtering',
                    'objectives_json' => [
                        'Distinguish `->` (returns JSON/JSONB object) from `->>` (extracts plain `TEXT` for `GROUP BY`, `WHERE`, and casting).',
                        'Cast extracted JSONB fields like `(metadata_json ->> \'retry\')::BOOLEAN` safely using `COALESCE(..., FALSE)`.',
                        'Filter semi-structured event attributes quickly with PostgreSQL JSONB containment `@>`.',
                    ],
                    'analogy_md' => "Modern telemetry logs dump flexible event payloads into a single `JSONB` column (`web_events.metadata_json`) because every event carries different metadata: `view_item` has `sku`, `checkout_paid` has `payment`, and flaky retries include `\"retry\": true`.\n\nThink of `->` as keeping the gift **still wrapped in JSON**, whereas `->>` unwraps it directly into **plain SQL `TEXT`** so you can group by `device` or cast booleans cleanly! Better yet, `@> '{\"retry\": true}'::jsonb` lets PostgreSQL test JSON structure using fast GIN indexes.",
                    'technical_md' => "```sql\n-- 1. Extract plain TEXT fields from JSONB using ->>\nSELECT\n    id,\n    user_id,\n    metadata_json ->> 'device' AS device,\n    metadata_json ->> 'payment' AS payment_method\nFROM web_events\nWHERE event_name = 'checkout_paid'\nORDER BY id ASC;\n\n-- 2. Group clean checkout counts by JSONB device (excluding retry: true)\nSELECT\n    metadata_json ->> 'device' AS device,\n    COUNT(*) AS unique_checkouts\nFROM web_events\nWHERE event_name = 'checkout_paid'\n  AND COALESCE((metadata_json ->> 'retry')::BOOLEAN, FALSE) = FALSE\nGROUP BY metadata_json ->> 'device'\nORDER BY unique_checkouts DESC, device ASC;\n```",
                    'examples_json' => [
                        ['title' => 'Extract device and payment method from checkout_paid logs', 'sql' => "SELECT id, user_id, metadata_json ->> 'device' AS device, metadata_json ->> 'payment' AS payment_method FROM web_events WHERE event_name = 'checkout_paid' ORDER BY id ASC;"],
                        ['title' => 'Filter retry events using JSONB containment @>', 'sql' => 'SELECT id, user_id, session_id, event_name, metadata_json FROM web_events WHERE metadata_json @> \'{"retry": true}\'::jsonb ORDER BY id ASC;'],
                        ['title' => 'Clean checkout count by device', 'sql' => "SELECT metadata_json ->> 'device' AS device, COUNT(*) AS unique_checkouts FROM web_events WHERE event_name = 'checkout_paid' AND COALESCE((metadata_json ->> 'retry')::BOOLEAN, FALSE) = FALSE GROUP BY metadata_json ->> 'device' ORDER BY unique_checkouts DESC, device ASC;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Comparing -> output against a plain SQL text literal',
                            'wrong' => "SELECT * FROM web_events WHERE metadata_json -> 'device' = 'mobile';",
                            'right' => "SELECT * FROM web_events WHERE metadata_json ->> 'device' = 'mobile';",
                            'note' => '`->` returns a `JSONB` string (`"mobile"`), whereas `->>` returns SQL `TEXT` (`mobile`) that matches `= \'mobile\'`.',
                        ],
                        [
                            'title' => 'Writing != true on optional JSON keys (missing key returns NULL)',
                            'wrong' => "SELECT id FROM web_events WHERE (metadata_json ->> 'retry')::BOOLEAN != TRUE;",
                            'right' => "SELECT id FROM web_events WHERE COALESCE((metadata_json ->> 'retry')::BOOLEAN, FALSE) = FALSE;",
                            'note' => 'Most rows do not have a `"retry"` key at all, so `metadata_json ->> \'retry\'` is `NULL`, and `NULL != TRUE` evaluates to `UNKNOWN`!',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Telemetri JSONB Semi-Terstruktur: Operator ->, ->> & @>',
                    'objectives_json' => [
                        'Membedakan `->` (hasil bertipe JSON/JSONB) dari `->>` (ekstrak teks polos SQL untuk `GROUP BY`, `WHERE`, dan casting).',
                        'Mengubah atribut JSONB opsional seperti `(metadata_json ->> \'retry\')::BOOLEAN` secara aman memakai `COALESCE(..., FALSE)`.',
                        'Menyaring payload JSONB menggunakan operator containment `@>`.',
                    ],
                    'analogy_md' => "Log produk modern menyimpan atribut event fleksibel di satu kolom `JSONB` (`web_events.metadata_json`) karena tiap jenis event membawa kunci berbeda: `view_item` membawa `sku`, `checkout_paid` membawa `payment`, dan log ulang membawa `\"retry\": true`.\n\nAnggap `->` menjaga isi tetap **terbungkus JSONB**, sedangkan `->>` langsung membukanya menjadi **`TEXT` SQL biasa** sehingga siap dipakai di `GROUP BY` atau di-cast menjadi boolean! Operator `@> '{\"retry\": true}'::jsonb` menguji kecocokan sebagian objek JSON dengan cepat.",
                    'technical_md' => "```sql\n-- 1. Ekstrak field TEXT dari JSONB memakai ->>\nSELECT\n    id,\n    user_id,\n    metadata_json ->> 'device' AS device,\n    metadata_json ->> 'payment' AS payment_method\nFROM web_events\nWHERE event_name = 'checkout_paid'\nORDER BY id ASC;\n\n-- 2. Hitung checkout bersih per device (keluarkan retry: true)\nSELECT\n    metadata_json ->> 'device' AS device,\n    COUNT(*) AS unique_checkouts\nFROM web_events\nWHERE event_name = 'checkout_paid'\n  AND COALESCE((metadata_json ->> 'retry')::BOOLEAN, FALSE) = FALSE\nGROUP BY metadata_json ->> 'device'\nORDER BY unique_checkouts DESC, device ASC;\n```",
                    'examples_json' => [
                        ['title' => 'Ekstrak device dan metode bayar dari event checkout_paid', 'sql' => "SELECT id, user_id, metadata_json ->> 'device' AS device, metadata_json ->> 'payment' AS payment_method FROM web_events WHERE event_name = 'checkout_paid' ORDER BY id ASC;"],
                        ['title' => 'Cari log retry memakai operator containment @>', 'sql' => 'SELECT id, user_id, session_id, event_name, metadata_json FROM web_events WHERE metadata_json @> \'{"retry": true}\'::jsonb ORDER BY id ASC;'],
                        ['title' => 'Jumlah checkout unik menurut device', 'sql' => "SELECT metadata_json ->> 'device' AS device, COUNT(*) AS unique_checkouts FROM web_events WHERE event_name = 'checkout_paid' AND COALESCE((metadata_json ->> 'retry')::BOOLEAN, FALSE) = FALSE GROUP BY metadata_json ->> 'device' ORDER BY unique_checkouts DESC, device ASC;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Membandingkan hasil -> dengan literal teks SQL biasa',
                            'wrong' => "SELECT * FROM web_events WHERE metadata_json -> 'device' = 'mobile';",
                            'right' => "SELECT * FROM web_events WHERE metadata_json ->> 'device' = 'mobile';",
                            'note' => '`->` mengembalikan `JSONB`, sedangkan `->>` mengembalikan `TEXT` yang cocok dibandingkan dengan `'."'mobile'".'`.',
                        ],
                        [
                            'title' => 'Menulis != TRUE pada kunci JSON opsional yang sering NULL',
                            'wrong' => "SELECT id FROM web_events WHERE (metadata_json ->> 'retry')::BOOLEAN != TRUE;",
                            'right' => "SELECT id FROM web_events WHERE COALESCE((metadata_json ->> 'retry')::BOOLEAN, FALSE) = FALSE;",
                            'note' => 'Baris normal tidak memiliki kunci `"retry"` sehingga bernilai `NULL`. Bungkus dengan `COALESCE(..., FALSE)`!',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => "Task 1 (Guided): From `web_events` where `event_name = 'checkout_paid'`, extract `id`, `user_id`, `metadata_json ->> 'device' AS device`, and `metadata_json ->> 'payment' AS payment_method`, ordered by `id ASC`.",
                        'id' => "Tugas 1 (Terbimbing): Dari `web_events` khusus `event_name = 'checkout_paid'`, ekstrak `id`, `user_id`, `metadata_json ->> 'device' AS device`, dan `metadata_json ->> 'payment' AS payment_method`, urutkan `id ASC`.",
                    ],
                    'starter_sql' => "SELECT\n    id,\n    user_id,\n    metadata_json ->> 'device' AS device,\n    ___ AS payment_method\nFROM web_events\nWHERE event_name = 'checkout_paid'\nORDER BY id ASC;",
                    'reference_solution_sql' => "SELECT id, user_id, metadata_json ->> 'device' AS device, metadata_json ->> 'payment' AS payment_method FROM web_events WHERE event_name = 'checkout_paid' ORDER BY id ASC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            "Use `->>` so PostgreSQL extracts plain text from `'payment'`.",
                            "Write `metadata_json ->> 'payment' AS payment_method`.",
                            "Run `SELECT id, user_id, metadata_json ->> 'device' AS device, metadata_json ->> 'payment' AS payment_method FROM web_events WHERE event_name = 'checkout_paid' ORDER BY id ASC;`",
                        ],
                        'id' => [
                            "Gunakan `->>` agar PostgreSQL mengekstrak teks polos dari `'payment'`.",
                            "Tulis `metadata_json ->> 'payment' AS payment_method`.",
                            "Jalankan `SELECT id, user_id, metadata_json ->> 'device' AS device, metadata_json ->> 'payment' AS payment_method FROM web_events WHERE event_name = 'checkout_paid' ORDER BY id ASC;`",
                        ],
                    ],
                    'xp_reward' => 50,
                ],
                [
                    'prompt' => [
                        'en' => "Task 2 (Applied): Count clean `'checkout_paid'` events (excluding rows where `retry` is `true`, using `COALESCE((metadata_json ->> 'retry')::BOOLEAN, FALSE) = FALSE`) grouped by `metadata_json ->> 'device' AS device`. Return `device` and `COUNT(*) AS unique_checkouts`, ordered by `unique_checkouts DESC, device ASC`.",
                        'id' => "Tugas 2 (Terapan): Hitung event `'checkout_paid'` bersih (keluarkan baris saat `retry` bernilai `true` memakai `COALESCE((metadata_json ->> 'retry')::BOOLEAN, FALSE) = FALSE`) dikelompokkan menurut `metadata_json ->> 'device' AS device`. Kembalikan `device` dan `COUNT(*) AS unique_checkouts`, urutkan `unique_checkouts DESC, device ASC`.",
                    ],
                    'starter_sql' => "SELECT\n    metadata_json ->> 'device' AS device,\n    COUNT(*) AS unique_checkouts\nFROM web_events\nWHERE ___\nGROUP BY ___\nORDER BY unique_checkouts DESC, device ASC;",
                    'reference_solution_sql' => "SELECT metadata_json ->> 'device' AS device, COUNT(*) AS unique_checkouts FROM web_events WHERE event_name = 'checkout_paid' AND COALESCE((metadata_json ->> 'retry')::BOOLEAN, FALSE) = FALSE GROUP BY metadata_json ->> 'device' ORDER BY unique_checkouts DESC, device ASC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            "Filter `WHERE event_name = 'checkout_paid' AND COALESCE((metadata_json ->> 'retry')::BOOLEAN, FALSE) = FALSE`.",
                            "Group by `metadata_json ->> 'device'`.",
                            "Run `SELECT metadata_json ->> 'device' AS device, COUNT(*) AS unique_checkouts FROM web_events WHERE event_name = 'checkout_paid' AND COALESCE((metadata_json ->> 'retry')::BOOLEAN, FALSE) = FALSE GROUP BY metadata_json ->> 'device' ORDER BY unique_checkouts DESC, device ASC;`",
                        ],
                        'id' => [
                            "Saring `WHERE event_name = 'checkout_paid' AND COALESCE((metadata_json ->> 'retry')::BOOLEAN, FALSE) = FALSE`.",
                            "Kelompokkan berdasarkan `metadata_json ->> 'device'`.",
                            "Jalankan `SELECT metadata_json ->> 'device' AS device, COUNT(*) AS unique_checkouts FROM web_events WHERE event_name = 'checkout_paid' AND COALESCE((metadata_json ->> 'retry')::BOOLEAN, FALSE) = FALSE GROUP BY metadata_json ->> 'device' ORDER BY unique_checkouts DESC, device ASC;`",
                        ],
                    ],
                    'xp_reward' => 65,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'What is the difference between `metadata_json -> \'device\'` and `metadata_json ->> \'device\'`?',
                        'id' => 'Apa perbedaan `metadata_json -> \'device\'` dan `metadata_json ->> \'device\'`?',
                    ],
                    'options_json' => [
                        'en' => [
                            '`->` returns a JSON/JSONB value, whereas `->>` returns plain SQL `TEXT`',
                            '`->` deletes the key after reading it',
                            '`->>` only works on integers',
                            'They behave identically in every context',
                        ],
                        'id' => [
                            '`->` mengembalikan nilai JSON/JSONB, sedangkan `->>` mengembalikan tipe `TEXT` SQL biasa',
                            '`->` menghapus kunci setelah dibaca',
                            '`->>` hanya berlaku pada integer',
                            'Keduanya selalu identik',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Use `->>` when extracting scalar text values for SQL comparisons, casting, or grouping.',
                        'id' => 'Gunakan `->>` saat mengekstrak nilai skalar untuk perbandingan SQL, casting, atau pengelompokan.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why should filtering out optional `"retry": true` keys wrap the extraction in `COALESCE(..., FALSE)`?',
                        'id' => 'Mengapa penyaringan kunci opsional `"retry": true` perlu membungkus ekstraksi di dalam `COALESCE(..., FALSE)`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Rows lacking the `"retry"` key return `NULL`, which fails `= FALSE` or `!= TRUE` comparisons without `COALESCE`',
                            '`JSONB` converts missing keys to zero automatically',
                            'PostgreSQL crashes if `COALESCE` is omitted',
                            'It converts timestamps to UTC',
                        ],
                        'id' => [
                            'Baris yang tidak memiliki kunci `"retry"` bernilai `NULL`, sehingga gagal pada `= FALSE` atau `!= TRUE` tanpa `COALESCE`',
                            '`JSONB` otomatis mengubah kunci hilang menjadi nol',
                            'PostgreSQL crash jika tanpa `COALESCE`',
                            'Mengubah zona waktu ke UTC',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Missing keys yield `NULL`; `COALESCE((metadata_json ->> \'retry\')::BOOLEAN, FALSE)` treats absent flags safely as `FALSE`.',
                        'id' => 'Kunci yang absen menghasilkan `NULL`; `COALESCE(..., FALSE)` memperlakukannya aman sebagai `FALSE`.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Which operator checks whether `metadata_json` contains the key/value pair `{"device": "mobile"}`?',
                        'id' => 'Operator mana yang memeriksa apakah `metadata_json` mengandung pasangan kunci/nilai `{"device": "mobile"}`?',
                    ],
                    'options_json' => [
                        'en' => ['`@>`', '`LIKE`', '`BETWEEN`', '`UNION`'],
                        'id' => ['`@>`', '`LIKE`', '`BETWEEN`', '`UNION`'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'The `@>` containment operator checks if the left JSONB value contains the right JSONB structure.',
                        'id' => 'Operator containment `@>` menguji apakah JSONB kiri mengandung struktur JSONB di kanan.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson74TimeSeriesDateTruncAndGapFilling(): array
    {
        return [
            'slug' => 'time-series-date-trunc-and-gap-filling',
            'order_index' => 4,
            'xp_reward' => 115,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: DATE_TRUNC & Set-Returning GENERATE_SERIES', 'url' => 'https://www.postgresql.org/docs/current/functions-srf.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Time-Series Analysis: DATE_TRUNC & Gap Filling with GENERATE_SERIES',
                    'objectives_json' => [
                        'Roll raw event timestamps into clean monthly or weekly buckets using `DATE_TRUNC(\'month\', ordered_at)::DATE`.',
                        'Avoid silent empty-day gaps in BI line charts by building a calendar spine with `GENERATE_SERIES(...)`.',
                        'Remember why `AND o.status = \'paid\'` must stay inside `LEFT JOIN ... ON`, not `WHERE`.',
                    ],
                    'analogy_md' => "Suppose NusaTech had paid orders on Nov 1, Nov 3, Nov 5, and Nov 7—and zero orders on Nov 2, Nov 4, and Nov 6. If you just write `GROUP BY ordered_at::DATE`, those zero days vanish from the query result, misleading charts into drawing a straight slope across missing dates!\n\nTime-series analysts solve this in two moves: bucket timestamps cleanly with `DATE_TRUNC('month', ordered_at)::DATE`, and generate a continuous calendar grid using `GENERATE_SERIES('2026-11-01'::DATE, '2026-11-07'::DATE, INTERVAL '1 day')::DATE` then `LEFT JOIN orders`!",
                    'technical_md' => "```sql\n-- 1. Monthly paid revenue summary using DATE_TRUNC\nSELECT\n    DATE_TRUNC('month', o.ordered_at)::DATE AS order_month,\n    COUNT(DISTINCT o.id) AS paid_orders,\n    SUM(oi.line_total_idr) AS gross_revenue_idr\nFROM orders o\nINNER JOIN order_items oi ON oi.order_id = o.id\nWHERE o.status = 'paid'\nGROUP BY DATE_TRUNC('month', o.ordered_at)::DATE\nORDER BY order_month ASC;\n\n-- 2. Complete 7-day calendar spine preserving 0-order gap days (Nov 2, 4, 6)\nWITH calendar AS (\n    SELECT GENERATE_SERIES('2026-11-01'::DATE, '2026-11-07'::DATE, INTERVAL '1 day')::DATE AS calendar_day\n)\nSELECT\n    cal.calendar_day,\n    COUNT(o.id) AS paid_orders\nFROM calendar cal\nLEFT JOIN orders o ON o.ordered_at::DATE = cal.calendar_day AND o.status = 'paid'\nGROUP BY cal.calendar_day\nORDER BY cal.calendar_day ASC;\n```",
                    'examples_json' => [
                        ['title' => 'Monthly paid revenue rollup via DATE_TRUNC', 'sql' => "SELECT DATE_TRUNC('month', o.ordered_at)::DATE AS order_month, COUNT(DISTINCT o.id) AS paid_orders, SUM(oi.line_total_idr) AS gross_revenue_idr FROM orders o INNER JOIN order_items oi ON oi.order_id = o.id WHERE o.status = 'paid' GROUP BY DATE_TRUNC('month', o.ordered_at)::DATE ORDER BY order_month ASC;"],
                        ['title' => 'Generate a 7-day calendar spine without orders', 'sql' => "SELECT GENERATE_SERIES('2026-11-01'::DATE, '2026-11-07'::DATE, INTERVAL '1 day')::DATE AS calendar_day;"],
                        ['title' => 'Gap-filled November daily order volume', 'sql' => "WITH calendar AS (SELECT GENERATE_SERIES('2026-11-01'::DATE, '2026-11-07'::DATE, INTERVAL '1 day')::DATE AS calendar_day) SELECT cal.calendar_day, COUNT(o.id) AS paid_orders FROM calendar cal LEFT JOIN orders o ON o.ordered_at::DATE = cal.calendar_day AND o.status = 'paid' GROUP BY cal.calendar_day ORDER BY cal.calendar_day ASC;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Filtering the right-hand table in WHERE after LEFT JOIN',
                            'wrong' => "WITH cal AS (SELECT GENERATE_SERIES('2026-11-01'::DATE, '2026-11-07'::DATE, INTERVAL '1 day')::DATE AS d) SELECT cal.d, COUNT(o.id) FROM cal LEFT JOIN orders o ON o.ordered_at::DATE = cal.d WHERE o.status = 'paid' GROUP BY cal.d;",
                            'right' => "WITH cal AS (SELECT GENERATE_SERIES('2026-11-01'::DATE, '2026-11-07'::DATE, INTERVAL '1 day')::DATE AS d) SELECT cal.d, COUNT(o.id) FROM cal LEFT JOIN orders o ON o.ordered_at::DATE = cal.d AND o.status = 'paid' GROUP BY cal.d;",
                            'note' => 'Putting `o.status = \'paid\'` in `WHERE` deletes the `NULL` gap rows (Nov 2, 4, 6), ruining the gap fill!',
                        ],
                        [
                            'title' => 'Grouping on raw TIMESTAMP without DATE_TRUNC or ::DATE',
                            'wrong' => "SELECT ordered_at, COUNT(*) FROM orders WHERE status = 'paid' GROUP BY ordered_at;",
                            'right' => "SELECT DATE_TRUNC('month', ordered_at)::DATE AS order_month, COUNT(*) FROM orders WHERE status = 'paid' GROUP BY DATE_TRUNC('month', ordered_at)::DATE;",
                            'note' => 'Grouping by exact second timestamps leaves every order in its own 1-row bucket.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Analisis Deret Waktu: DATE_TRUNC & Tambal Celah GENERATE_SERIES',
                    'objectives_json' => [
                        'Merangkum timestamp mentah ke bucket bulanan atau mingguan memakai `DATE_TRUNC(\'month\', ordered_at)::DATE`.',
                        'Mencegah tanggal kosong hilang di grafik deret waktu dengan membangun tulang kalender lewat `GENERATE_SERIES(...)`.',
                        'Mengingat alasan `AND o.status = \'paid\'` wajib ditaruh di dalam `LEFT JOIN ... ON`, bukan `WHERE`.',
                    ],
                    'analogy_md' => "Misalkan NusaTech memiliki pesanan lunas pada 1, 3, 5, dan 7 November—dan nol pesanan di tanggal 2, 4, 6 November. Jika kamu langsung menulis `GROUP BY ordered_at::DATE`, hari kosong tersebut raib dari tabel hasil dan membuat grafik garis terlihat menanjak palsu!\n\nAnalis mengatasi celah waktu dengan dua langkah: kelompokkan timestamp memakai `DATE_TRUNC('month', ordered_at)::DATE`, dan bangkitkan deret kalender penuh memakai `GENERATE_SERIES('2026-11-01'::DATE, '2026-11-07'::DATE, INTERVAL '1 day')::DATE` lalu `LEFT JOIN orders`!",
                    'technical_md' => "```sql\n-- 1. Ringkasan pendapatan bulanan memakai DATE_TRUNC\nSELECT\n    DATE_TRUNC('month', o.ordered_at)::DATE AS order_month,\n    COUNT(DISTINCT o.id) AS paid_orders,\n    SUM(oi.line_total_idr) AS gross_revenue_idr\nFROM orders o\nINNER JOIN order_items oi ON oi.order_id = o.id\nWHERE o.status = 'paid'\nGROUP BY DATE_TRUNC('month', o.ordered_at)::DATE\nORDER BY order_month ASC;\n\n-- 2. Tulang kalender 7-hari yang menjaga tanggal 0 pesanan tetap muncul (Nov 2, 4, 6)\nWITH calendar AS (\n    SELECT GENERATE_SERIES('2026-11-01'::DATE, '2026-11-07'::DATE, INTERVAL '1 day')::DATE AS calendar_day\n)\nSELECT\n    cal.calendar_day,\n    COUNT(o.id) AS paid_orders\nFROM calendar cal\nLEFT JOIN orders o ON o.ordered_at::DATE = cal.calendar_day AND o.status = 'paid'\nGROUP BY cal.calendar_day\nORDER BY cal.calendar_day ASC;\n```",
                    'examples_json' => [
                        ['title' => 'Pendapatan bulanan lunas memakai DATE_TRUNC', 'sql' => "SELECT DATE_TRUNC('month', o.ordered_at)::DATE AS order_month, COUNT(DISTINCT o.id) AS paid_orders, SUM(oi.line_total_idr) AS gross_revenue_idr FROM orders o INNER JOIN order_items oi ON oi.order_id = o.id WHERE o.status = 'paid' GROUP BY DATE_TRUNC('month', o.ordered_at)::DATE ORDER BY order_month ASC;"],
                        ['title' => 'Membuat deret kalender 7 hari dengan GENERATE_SERIES', 'sql' => "SELECT GENERATE_SERIES('2026-11-01'::DATE, '2026-11-07'::DATE, INTERVAL '1 day')::DATE AS calendar_day;"],
                        ['title' => 'Volume pesanan harian November bebas tanggal bolong', 'sql' => "WITH calendar AS (SELECT GENERATE_SERIES('2026-11-01'::DATE, '2026-11-07'::DATE, INTERVAL '1 day')::DATE AS calendar_day) SELECT cal.calendar_day, COUNT(o.id) AS paid_orders FROM calendar cal LEFT JOIN orders o ON o.ordered_at::DATE = cal.calendar_day AND o.status = 'paid' GROUP BY cal.calendar_day ORDER BY cal.calendar_day ASC;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Memfilter tabel kanan di klausa WHERE sesudah LEFT JOIN',
                            'wrong' => "WITH cal AS (SELECT GENERATE_SERIES('2026-11-01'::DATE, '2026-11-07'::DATE, INTERVAL '1 day')::DATE AS d) SELECT cal.d, COUNT(o.id) FROM cal LEFT JOIN orders o ON o.ordered_at::DATE = cal.d WHERE o.status = 'paid' GROUP BY cal.d;",
                            'right' => "WITH cal AS (SELECT GENERATE_SERIES('2026-11-01'::DATE, '2026-11-07'::DATE, INTERVAL '1 day')::DATE AS d) SELECT cal.d, COUNT(o.id) FROM cal LEFT JOIN orders o ON o.ordered_at::DATE = cal.d AND o.status = 'paid' GROUP BY cal.d;",
                            'note' => 'Menaruh `o.status = \'paid\'` di `WHERE` menghapus baris `NULL` pada tanggal kosong, membuat tambal celah sia-sia!',
                        ],
                        [
                            'title' => 'Mengelompokkan TIMESTAMP mentah tanpa DATE_TRUNC atau ::DATE',
                            'wrong' => "SELECT ordered_at, COUNT(*) FROM orders WHERE status = 'paid' GROUP BY ordered_at;",
                            'right' => "SELECT DATE_TRUNC('month', ordered_at)::DATE AS order_month, COUNT(*) FROM orders WHERE status = 'paid' GROUP BY DATE_TRUNC('month', ordered_at)::DATE;",
                            'note' => 'Timestamp presisi detik memecah setiap pesanan ke kelompoknya sendiri.',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => "Task 1 (Guided): Aggregate `'paid'` `orders o` joined with `order_items oi ON oi.order_id = o.id` by `DATE_TRUNC('month', o.ordered_at)::DATE AS order_month`, returning `order_month`, `COUNT(DISTINCT o.id) AS paid_orders`, and `SUM(oi.line_total_idr) AS gross_revenue_idr`, ordered by `order_month ASC`.",
                        'id' => "Tugas 1 (Terbimbing): Rangkum pesanan `'paid'` (`orders o` digabung `order_items oi ON oi.order_id = o.id`) per `DATE_TRUNC('month', o.ordered_at)::DATE AS order_month`, kembalikan `order_month`, `COUNT(DISTINCT o.id) AS paid_orders`, dan `SUM(oi.line_total_idr) AS gross_revenue_idr`, urutkan `order_month ASC`.",
                    ],
                    'starter_sql' => "SELECT\n    DATE_TRUNC('month', o.ordered_at)::DATE AS order_month,\n    COUNT(DISTINCT o.id) AS paid_orders,\n    SUM(oi.line_total_idr) AS gross_revenue_idr\nFROM orders o\nINNER JOIN order_items oi ON oi.order_id = o.id\nWHERE ___\nGROUP BY ___\nORDER BY order_month ASC;",
                    'reference_solution_sql' => "SELECT DATE_TRUNC('month', o.ordered_at)::DATE AS order_month, COUNT(DISTINCT o.id) AS paid_orders, SUM(oi.line_total_idr) AS gross_revenue_idr FROM orders o INNER JOIN order_items oi ON oi.order_id = o.id WHERE o.status = 'paid' GROUP BY DATE_TRUNC('month', o.ordered_at)::DATE ORDER BY order_month ASC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            "Filter `WHERE o.status = 'paid'`.",
                            "Repeat `DATE_TRUNC('month', o.ordered_at)::DATE` inside `GROUP BY`.",
                            "Run `SELECT DATE_TRUNC('month', o.ordered_at)::DATE AS order_month, COUNT(DISTINCT o.id) AS paid_orders, SUM(oi.line_total_idr) AS gross_revenue_idr FROM orders o INNER JOIN order_items oi ON oi.order_id = o.id WHERE o.status = 'paid' GROUP BY DATE_TRUNC('month', o.ordered_at)::DATE ORDER BY order_month ASC;`",
                        ],
                        'id' => [
                            "Saring `WHERE o.status = 'paid'`.",
                            "Ulangi `DATE_TRUNC('month', o.ordered_at)::DATE` di dalam `GROUP BY`.",
                            "Jalankan `SELECT DATE_TRUNC('month', o.ordered_at)::DATE AS order_month, COUNT(DISTINCT o.id) AS paid_orders, SUM(oi.line_total_idr) AS gross_revenue_idr FROM orders o INNER JOIN order_items oi ON oi.order_id = o.id WHERE o.status = 'paid' GROUP BY DATE_TRUNC('month', o.ordered_at)::DATE ORDER BY order_month ASC;`",
                        ],
                    ],
                    'xp_reward' => 50,
                ],
                [
                    'prompt' => [
                        'en' => "Task 2 (Applied): Build a `calendar` CTE using `GENERATE_SERIES('2026-11-01'::DATE, '2026-11-07'::DATE, INTERVAL '1 day')::DATE AS calendar_day`, `LEFT JOIN orders o` matching `o.ordered_at::DATE = cal.calendar_day AND o.status = 'paid'`, and return `cal.calendar_day` and `COUNT(o.id) AS paid_orders`, ordered by `cal.calendar_day ASC`.",
                        'id' => "Tugas 2 (Terapan): Bangun CTE `calendar` memakai `GENERATE_SERIES('2026-11-01'::DATE, '2026-11-07'::DATE, INTERVAL '1 day')::DATE AS calendar_day`, lakukan `LEFT JOIN orders o` pada `o.ordered_at::DATE = cal.calendar_day AND o.status = 'paid'`, lalu kembalikan `cal.calendar_day` dan `COUNT(o.id) AS paid_orders`, urutkan `cal.calendar_day ASC`.",
                    ],
                    'starter_sql' => "WITH calendar AS (\n    SELECT GENERATE_SERIES('2026-11-01'::DATE, '2026-11-07'::DATE, INTERVAL '1 day')::DATE AS calendar_day\n)\nSELECT\n    cal.calendar_day,\n    ___ AS paid_orders\nFROM calendar cal\nLEFT JOIN ___\nGROUP BY cal.calendar_day\nORDER BY cal.calendar_day ASC;",
                    'reference_solution_sql' => "WITH calendar AS (SELECT GENERATE_SERIES('2026-11-01'::DATE, '2026-11-07'::DATE, INTERVAL '1 day')::DATE AS calendar_day) SELECT cal.calendar_day, COUNT(o.id) AS paid_orders FROM calendar cal LEFT JOIN orders o ON o.ordered_at::DATE = cal.calendar_day AND o.status = 'paid' GROUP BY cal.calendar_day ORDER BY cal.calendar_day ASC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Count `COUNT(o.id)` rather than `COUNT(*)` so `NULL` calendar gap days yield `0`.',
                            "Put `AND o.status = 'paid'` inside the `LEFT JOIN ... ON` clause.",
                            "Run `WITH calendar AS (SELECT GENERATE_SERIES('2026-11-01'::DATE, '2026-11-07'::DATE, INTERVAL '1 day')::DATE AS calendar_day) SELECT cal.calendar_day, COUNT(o.id) AS paid_orders FROM calendar cal LEFT JOIN orders o ON o.ordered_at::DATE = cal.calendar_day AND o.status = 'paid' GROUP BY cal.calendar_day ORDER BY cal.calendar_day ASC;`",
                        ],
                        'id' => [
                            'Hitung `COUNT(o.id)` (bukan `COUNT(*)`) agar hari tanpa pesanan menghasilkan `0`.',
                            "Taruh `AND o.status = 'paid'` di dalam klausa `LEFT JOIN ... ON`.",
                            "Jalankan `WITH calendar AS (SELECT GENERATE_SERIES('2026-11-01'::DATE, '2026-11-07'::DATE, INTERVAL '1 day')::DATE AS calendar_day) SELECT cal.calendar_day, COUNT(o.id) AS paid_orders FROM calendar cal LEFT JOIN orders o ON o.ordered_at::DATE = cal.calendar_day AND o.status = 'paid' GROUP BY cal.calendar_day ORDER BY cal.calendar_day ASC;`",
                        ],
                    ],
                    'xp_reward' => 65,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => "What does `DATE_TRUNC('month', TIMESTAMP '2026-10-18 20:15:00')::DATE` return?",
                        'id' => "Apa hasil dari `DATE_TRUNC('month', TIMESTAMP '2026-10-18 20:15:00')::DATE`?",
                    ],
                    'options_json' => [
                        'en' => ["`'2026-10-01'`", "`'2026-10-31'`", "`'2026-10-18'`", "`'10'`"],
                        'id' => ["`'2026-10-01'`", "`'2026-10-31'`", "`'2026-10-18'`", "`'10'`"],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`DATE_TRUNC(\'month\', ...)` resets day and time back to the first instant of that month (`2026-10-01`).',
                        'id' => '`DATE_TRUNC(\'month\', ...)` memotong tanggal dan jam ke awal bulan bersangkutan (`2026-10-01`).',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'When building a daily time-series with `calendar LEFT JOIN orders`, why use `COUNT(o.id)` instead of `COUNT(*)`?',
                        'id' => 'Saat menyusun deret waktu harian memakai `calendar LEFT JOIN orders`, mengapa memakai `COUNT(o.id)` alih-alih `COUNT(*)`?',
                    ],
                    'options_json' => [
                        'en' => [
                            '`COUNT(o.id)` returns `0` for calendar days with no matching orders, whereas `COUNT(*)` would return `1`',
                            '`COUNT(*)` rejects `LEFT JOIN`',
                            '`COUNT(o.id)` sorts dates ascending',
                            'They produce identical counts on gap days',
                        ],
                        'id' => [
                            '`COUNT(o.id)` mengembalikan `0` di tanggal kosong, sedangkan `COUNT(*)` justru mengembalikan `1`',
                            '`COUNT(*)` menolak `LEFT JOIN`',
                            '`COUNT(o.id)` otomatis mengurutkan tanggal',
                            'Keduanya selalu identik di hari kosong',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Because the calendar row exists even when `o.id` is `NULL`, `COUNT(*)` would count 1 instead of 0.',
                        'id' => 'Karena baris kalender tetap ada walau `o.id` bernilai `NULL`, `COUNT(*)` akan menghitung 1 bukan 0.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Which PostgreSQL function generates a continuous sequence of calendar dates?',
                        'id' => 'Fungsi PostgreSQL mana yang menghasilkan barisan tanggal kalender secara kontinu?',
                    ],
                    'options_json' => [
                        'en' => ['`GENERATE_SERIES()`', '`NTILE()`', '`BTRIM()`', '`SPLIT_PART()`'],
                        'id' => ['`GENERATE_SERIES()`', '`NTILE()`', '`BTRIM()`', '`SPLIT_PART()`'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`GENERATE_SERIES(start, stop, interval)` produces a clean continuous series of dates or numbers.',
                        'id' => '`GENERATE_SERIES(start, stop, interval)` membangkitkan deret tanggal maupun angka secara berkesinambungan.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson75FunnelAndConversionAnalysis(): array
    {
        return [
            'slug' => 'funnel-and-conversion-analysis',
            'order_index' => 1,
            'xp_reward' => 120,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Aggregate FILTER Clause', 'url' => 'https://www.postgresql.org/docs/current/sql-expressions.html#SYNTAX-AGGREGATES'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Product Funnel & Step-by-Step Conversion Analysis',
                    'objectives_json' => [
                        'Build user-level step progression flags (`signup -> view_item -> add_to_cart -> checkout_paid`) inside a CTE.',
                        'Calculate clean distinct-user funnel stage counts using `COUNT(DISTINCT user_id) FILTER (WHERE ...)`.',
                        'Segment conversion rates by `acquisition_channel` to pinpoint where traffic leaks.',
                    ],
                    'analogy_md' => "E-commerce and SaaS product teams live by the **conversion funnel**: how many unique users signed up, viewed a product, added to cart, and actually completed checkout?\n\nCounting raw rows lies because one buyer who views 5 keyboards inflates `view_item`. Counting **distinct `user_id`s per milestone** reveals true drop-off—and breaking that conversion rate out by `acquisition_channel` (`organic` vs `referral` vs `ads`) quickly shows whether paid ads are bringing casual window-shoppers!",
                    'technical_md' => "```sql\n-- 1. Platform-wide unique-user funnel stages\nSELECT\n    COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'signup') AS signed_up_users,\n    COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'view_item') AS viewed_item_users,\n    COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'add_to_cart') AS cart_users,\n    COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'checkout_paid') AS paid_users\nFROM web_events;\n\n-- 2. View-to-Paid conversion rate segmented by acquisition_channel\nWITH user_flags AS (\n    SELECT\n        we.user_id,\n        MAX(CASE WHEN we.event_name = 'view_item' THEN 1 ELSE 0 END) AS has_view,\n        MAX(CASE WHEN we.event_name = 'checkout_paid' THEN 1 ELSE 0 END) AS has_paid\n    FROM web_events we\n    GROUP BY we.user_id\n)\nSELECT\n    u.acquisition_channel,\n    SUM(uf.has_view) AS viewers,\n    SUM(uf.has_paid) AS converted_users,\n    ROUND(SUM(uf.has_paid) * 100.0 / NULLIF(SUM(uf.has_view), 0), 1) AS view_to_paid_pct\nFROM user_flags uf\nINNER JOIN users u ON u.id = uf.user_id\nGROUP BY u.acquisition_channel\nORDER BY view_to_paid_pct DESC, u.acquisition_channel ASC;\n```",
                    'examples_json' => [
                        ['title' => 'Overall unique-user product funnel', 'sql' => "SELECT COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'signup') AS signed_up_users, COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'view_item') AS viewed_item_users, COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'add_to_cart') AS cart_users, COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'checkout_paid') AS paid_users FROM web_events;"],
                        ['title' => 'Per-user binary milestone matrix', 'sql' => "SELECT user_id, MAX(CASE WHEN event_name = 'signup' THEN 1 ELSE 0 END) AS did_signup, MAX(CASE WHEN event_name = 'view_item' THEN 1 ELSE 0 END) AS did_view, MAX(CASE WHEN event_name = 'add_to_cart' THEN 1 ELSE 0 END) AS did_cart, MAX(CASE WHEN event_name = 'checkout_paid' THEN 1 ELSE 0 END) AS did_pay FROM web_events GROUP BY user_id ORDER BY user_id ASC;"],
                        ['title' => 'View-to-Paid conversion rate by acquisition channel', 'sql' => "WITH user_flags AS (SELECT we.user_id, MAX(CASE WHEN we.event_name = 'view_item' THEN 1 ELSE 0 END) AS has_view, MAX(CASE WHEN we.event_name = 'checkout_paid' THEN 1 ELSE 0 END) AS has_paid FROM web_events we GROUP BY we.user_id) SELECT u.acquisition_channel, SUM(uf.has_view) AS viewers, SUM(uf.has_paid) AS converted_users, ROUND(SUM(uf.has_paid) * 100.0 / NULLIF(SUM(uf.has_view), 0), 1) AS view_to_paid_pct FROM user_flags uf INNER JOIN users u ON u.id = uf.user_id GROUP BY u.acquisition_channel ORDER BY view_to_paid_pct DESC, u.acquisition_channel ASC;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Counting total event rows instead of DISTINCT users in a funnel',
                            'wrong' => 'SELECT event_name, COUNT(*) FROM web_events GROUP BY event_name;',
                            'right' => 'SELECT event_name, COUNT(DISTINCT user_id) AS unique_users FROM web_events GROUP BY event_name;',
                            'note' => 'Retries and multiple page views cause `COUNT(*)` to exceed 100% conversion if one user fires more events than signups!',
                        ],
                        [
                            'title' => 'Dividing funnel steps by total users instead of viewers',
                            'wrong' => "SELECT COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'checkout_paid') * 100.0 / COUNT(DISTINCT user_id) FROM web_events;",
                            'right' => "SELECT ROUND(COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'checkout_paid') * 100.0 / NULLIF(COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'view_item'), 0), 1) AS view_to_paid_pct FROM web_events;",
                            'note' => 'Step-by-step conversion rates always use the preceding step (`SUM(has_view)`) guarded by `NULLIF(..., 0)`.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Funnel Produk & Analisis Konversi Bertahap',
                    'objectives_json' => [
                        'Menyusun flag pencapaian tahap per pengguna (`signup -> view_item -> add_to_cart -> checkout_paid`) di dalam CTE.',
                        'Menghitung jumlah pengguna unik tiap tahap memakai `COUNT(DISTINCT user_id) FILTER (WHERE ...)`.',
                        'Memecah tingkat konversi menurut `acquisition_channel` untuk menemukan saluran yang bocor.',
                    ],
                    'analogy_md' => "Tim produk selalu memantau **funnel konversi**: dari seluruh pendaftar unik, berapa orang yang melihat produk, memasukkan ke keranjang, lalu benar-benar membayar?\n\nMenghitung total baris mentah menyesatkan karena satu pembeli yang melihat produk berkali-kali atau mengulang klik menggelembungkan angka event. Menghitung **`DISTINCT user_id` per tahap** menunjukkan kebocoran sebenarnya—dan memecahnya menurut `acquisition_channel` membuktikan apakah iklan berbayar (`ads`) hanya mendatangkan pengunjung yang melihat tanpa membeli!",
                    'technical_md' => "```sql\n-- 1. Funnel pengguna unik lintas platform\nSELECT\n    COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'signup') AS signed_up_users,\n    COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'view_item') AS viewed_item_users,\n    COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'add_to_cart') AS cart_users,\n    COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'checkout_paid') AS paid_users\nFROM web_events;\n\n-- 2. Rasio konversi View-ke-Paid per kanal akuisisi\nWITH user_flags AS (\n    SELECT\n        we.user_id,\n        MAX(CASE WHEN we.event_name = 'view_item' THEN 1 ELSE 0 END) AS has_view,\n        MAX(CASE WHEN we.event_name = 'checkout_paid' THEN 1 ELSE 0 END) AS has_paid\n    FROM web_events we\n    GROUP BY we.user_id\n)\nSELECT\n    u.acquisition_channel,\n    SUM(uf.has_view) AS viewers,\n    SUM(uf.has_paid) AS converted_users,\n    ROUND(SUM(uf.has_paid) * 100.0 / NULLIF(SUM(uf.has_view), 0), 1) AS view_to_paid_pct\nFROM user_flags uf\nINNER JOIN users u ON u.id = uf.user_id\nGROUP BY u.acquisition_channel\nORDER BY view_to_paid_pct DESC, u.acquisition_channel ASC;\n```",
                    'examples_json' => [
                        ['title' => 'Jumlah pengguna unik di tiap tahap funnel', 'sql' => "SELECT COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'signup') AS signed_up_users, COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'view_item') AS viewed_item_users, COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'add_to_cart') AS cart_users, COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'checkout_paid') AS paid_users FROM web_events;"],
                        ['title' => 'Matriks biner pencapaian tahap per pengguna', 'sql' => "SELECT user_id, MAX(CASE WHEN event_name = 'signup' THEN 1 ELSE 0 END) AS did_signup, MAX(CASE WHEN event_name = 'view_item' THEN 1 ELSE 0 END) AS did_view, MAX(CASE WHEN event_name = 'add_to_cart' THEN 1 ELSE 0 END) AS did_cart, MAX(CASE WHEN event_name = 'checkout_paid' THEN 1 ELSE 0 END) AS did_pay FROM web_events GROUP BY user_id ORDER BY user_id ASC;"],
                        ['title' => 'Tingkat konversi View-to-Paid menurut acquisition_channel', 'sql' => "WITH user_flags AS (SELECT we.user_id, MAX(CASE WHEN we.event_name = 'view_item' THEN 1 ELSE 0 END) AS has_view, MAX(CASE WHEN we.event_name = 'checkout_paid' THEN 1 ELSE 0 END) AS has_paid FROM web_events we GROUP BY we.user_id) SELECT u.acquisition_channel, SUM(uf.has_view) AS viewers, SUM(uf.has_paid) AS converted_users, ROUND(SUM(uf.has_paid) * 100.0 / NULLIF(SUM(uf.has_view), 0), 1) AS view_to_paid_pct FROM user_flags uf INNER JOIN users u ON u.id = uf.user_id GROUP BY u.acquisition_channel ORDER BY view_to_paid_pct DESC, u.acquisition_channel ASC;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Menghitung total baris event alih-alih pengguna unik di funnel',
                            'wrong' => 'SELECT event_name, COUNT(*) FROM web_events GROUP BY event_name;',
                            'right' => 'SELECT event_name, COUNT(DISTINCT user_id) AS unique_users FROM web_events GROUP BY event_name;',
                            'note' => 'Event duplikat atau ketukan berulang membuat konversi tampak melebihi 100% jika tidak memakai `DISTINCT user_id`.',
                        ],
                        [
                            'title' => 'Salah memilih penyebut saat menghitung konversi langkah tertentu',
                            'wrong' => "SELECT COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'checkout_paid') * 100.0 / COUNT(DISTINCT user_id) FROM web_events;",
                            'right' => "SELECT ROUND(COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'checkout_paid') * 100.0 / NULLIF(COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'view_item'), 0), 1) AS view_to_paid_pct FROM web_events;",
                            'note' => 'Konversi langkah selalu membagi dengan jumlah pengguna di tahap sebelumnya (`SUM(has_view)`) memakai `NULLIF`.',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => "Task 1 (Guided): From `web_events`, count distinct users at each funnel milestone (`'signup'`, `'view_item'`, `'add_to_cart'`, `'checkout_paid'`) using `COUNT(DISTINCT user_id) FILTER (WHERE ...)` with aliases `signed_up_users`, `viewed_item_users`, `cart_users`, `paid_users`.",
                        'id' => "Tugas 1 (Terbimbing): Dari `web_events`, hitung jumlah pengguna unik tiap tahap funnel (`'signup'`, `'view_item'`, `'add_to_cart'`, `'checkout_paid'`) memakai `COUNT(DISTINCT user_id) FILTER (WHERE ...)` dengan alias `signed_up_users`, `viewed_item_users`, `cart_users`, `paid_users`.",
                    ],
                    'starter_sql' => "SELECT\n    COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'signup') AS signed_up_users,\n    \nFROM web_events;",
                    'reference_solution_sql' => "SELECT COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'signup') AS signed_up_users, COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'view_item') AS viewed_item_users, COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'add_to_cart') AS cart_users, COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'checkout_paid') AS paid_users FROM web_events;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Use the same `COUNT(DISTINCT user_id) FILTER (WHERE event_name = ...)` pattern for all 4 funnel milestones.',
                            'Match aliases `signed_up_users`, `viewed_item_users`, `cart_users`, `paid_users`.',
                            "Run `SELECT COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'signup') AS signed_up_users, COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'view_item') AS viewed_item_users, COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'add_to_cart') AS cart_users, COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'checkout_paid') AS paid_users FROM web_events;`",
                        ],
                        'id' => [
                            'Pakai pola `COUNT(DISTINCT user_id) FILTER (WHERE event_name = ...)` untuk keempat tahap funnel.',
                            'Samakan alias `signed_up_users`, `viewed_item_users`, `cart_users`, `paid_users`.',
                            "Jalankan `SELECT COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'signup') AS signed_up_users, COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'view_item') AS viewed_item_users, COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'add_to_cart') AS cart_users, COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'checkout_paid') AS paid_users FROM web_events;`",
                        ],
                    ],
                    'xp_reward' => 55,
                ],
                [
                    'prompt' => [
                        'en' => "Task 2 (Applied): Using a CTE `user_flags` that computes `has_view` (`MAX(CASE WHEN event_name = 'view_item' THEN 1 ELSE 0 END)`) and `has_paid` per `user_id`, join `users u` and report `u.acquisition_channel`, `SUM(uf.has_view) AS viewers`, `SUM(uf.has_paid) AS converted_users`, and `ROUND(SUM(uf.has_paid) * 100.0 / NULLIF(SUM(uf.has_view), 0), 1) AS view_to_paid_pct`, ordered by `view_to_paid_pct DESC, u.acquisition_channel ASC`.",
                        'id' => "Tugas 2 (Terapan): Memakai CTE `user_flags` yang menghitung `has_view` (`MAX(CASE WHEN event_name = 'view_item' THEN 1 ELSE 0 END)`) dan `has_paid` per `user_id`, gabungkan dengan `users u` untuk menampilkan `u.acquisition_channel`, `SUM(uf.has_view) AS viewers`, `SUM(uf.has_paid) AS converted_users`, serta `ROUND(SUM(uf.has_paid) * 100.0 / NULLIF(SUM(uf.has_view), 0), 1) AS view_to_paid_pct`, urutkan `view_to_paid_pct DESC, u.acquisition_channel ASC`.",
                    ],
                    'starter_sql' => "WITH user_flags AS (\n    \n)\nSELECT\n    u.acquisition_channel,\n    SUM(uf.has_view) AS viewers,\n    SUM(uf.has_paid) AS converted_users,\n    ROUND(SUM(uf.has_paid) * 100.0 / NULLIF(SUM(uf.has_view), 0), 1) AS view_to_paid_pct\nFROM user_flags uf\nINNER JOIN users u ON u.id = uf.user_id\nGROUP BY u.acquisition_channel\nORDER BY view_to_paid_pct DESC, u.acquisition_channel ASC;",
                    'reference_solution_sql' => "WITH user_flags AS (SELECT we.user_id, MAX(CASE WHEN we.event_name = 'view_item' THEN 1 ELSE 0 END) AS has_view, MAX(CASE WHEN we.event_name = 'checkout_paid' THEN 1 ELSE 0 END) AS has_paid FROM web_events we GROUP BY we.user_id) SELECT u.acquisition_channel, SUM(uf.has_view) AS viewers, SUM(uf.has_paid) AS converted_users, ROUND(SUM(uf.has_paid) * 100.0 / NULLIF(SUM(uf.has_view), 0), 1) AS view_to_paid_pct FROM user_flags uf INNER JOIN users u ON u.id = uf.user_id GROUP BY u.acquisition_channel ORDER BY view_to_paid_pct DESC, u.acquisition_channel ASC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            "In `user_flags`, group `web_events` by `user_id` and compute `MAX(CASE WHEN event_name = 'view_item' THEN 1 ELSE 0 END)`.",
                            "Do the same for `'checkout_paid'` aliased `AS has_paid`.",
                            "Run `WITH user_flags AS (SELECT we.user_id, MAX(CASE WHEN we.event_name = 'view_item' THEN 1 ELSE 0 END) AS has_view, MAX(CASE WHEN we.event_name = 'checkout_paid' THEN 1 ELSE 0 END) AS has_paid FROM web_events we GROUP BY we.user_id) SELECT u.acquisition_channel, SUM(uf.has_view) AS viewers, SUM(uf.has_paid) AS converted_users, ROUND(SUM(uf.has_paid) * 100.0 / NULLIF(SUM(uf.has_view), 0), 1) AS view_to_paid_pct FROM user_flags uf INNER JOIN users u ON u.id = uf.user_id GROUP BY u.acquisition_channel ORDER BY view_to_paid_pct DESC, u.acquisition_channel ASC;`",
                        ],
                        'id' => [
                            "Di dalam `user_flags`, kelompokkan `web_events` per `user_id` dan hitung `MAX(CASE WHEN event_name = 'view_item' THEN 1 ELSE 0 END)`.",
                            "Lakukan hal sama untuk `'checkout_paid'` dengan alias `AS has_paid`.",
                            "Jalankan `WITH user_flags AS (SELECT we.user_id, MAX(CASE WHEN we.event_name = 'view_item' THEN 1 ELSE 0 END) AS has_view, MAX(CASE WHEN we.event_name = 'checkout_paid' THEN 1 ELSE 0 END) AS has_paid FROM web_events we GROUP BY we.user_id) SELECT u.acquisition_channel, SUM(uf.has_view) AS viewers, SUM(uf.has_paid) AS converted_users, ROUND(SUM(uf.has_paid) * 100.0 / NULLIF(SUM(uf.has_view), 0), 1) AS view_to_paid_pct FROM user_flags uf INNER JOIN users u ON u.id = uf.user_id GROUP BY u.acquisition_channel ORDER BY view_to_paid_pct DESC, u.acquisition_channel ASC;`",
                        ],
                    ],
                    'xp_reward' => 65,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'Why do analysts write `MAX(CASE WHEN event_name = \'add_to_cart\' THEN 1 ELSE 0 END)` per `user_id` first?',
                        'id' => 'Mengapa analis menulis `MAX(CASE WHEN event_name = \'add_to_cart\' THEN 1 ELSE 0 END)` per `user_id` terlebih dahulu?',
                    ],
                    'options_json' => [
                        'en' => [
                            'To reduce multiple retries/clicks into a single clean `1` or `0` milestone flag per user',
                            'To sort events alphabetically',
                            'To delete abandoned carts',
                            'Because SQLite lacks `GROUP BY`',
                        ],
                        'id' => [
                            'Untuk mereduksi klik ulang/duplikat menjadi satu flag `1` atau `0` bersih per pengguna',
                            'Untuk mengurutkan event secara alfabetis',
                            'Untuk menghapus keranjang yang ditinggalkan',
                            'Karena SQLite tidak punya `GROUP BY`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`MAX(CASE ... 1 ELSE 0 END)` yields `1` if the user reached that step at least once, ignoring duplicate hits.',
                        'id' => '`MAX(CASE ... 1 ELSE 0 END)` bernilai `1` jika pengguna pernah mencapai tahap tersebut minimal sekali.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'In the `nusatech_commerce` funnel query, which `acquisition_channel` had viewers who failed to pay (`view_to_paid_pct < 100`)?',
                        'id' => 'Pada data funnel `nusatech_commerce`, `acquisition_channel` mana yang memiliki penonton tanpa pembayaran (`view_to_paid_pct < 100`)?',
                    ],
                    'options_json' => [
                        'en' => ["`'ads'` (`25.0%` conversion — 1 out of 4 viewers converted)", "`'organic'`", "`'referral'`", "`'partner'`"],
                        'id' => ["`'ads'` (konversi `25.0%` — hanya 1 dari 4 penonton yang membayar)", "`'organic'`", "`'referral'`", "`'partner'`"],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'In `web_events`, users `3`, `8`, and `11` arrived via `ads` and dropped before paying.',
                        'id' => 'Di `web_events`, pengguna `3`, `8`, dan `11` datang dari `ads` lalu gugur sebelum membayar.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why should `COUNT(DISTINCT user_id)` replace `COUNT(*)` when summarizing funnel stages?',
                        'id' => 'Mengapa `COUNT(DISTINCT user_id)` wajib menggantikan `COUNT(*)` saat merangkum tahap funnel?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Funnels measure how many unique people progressed, not how many noisy duplicate pings fired',
                            '`COUNT(*)` skips `NULL` session IDs',
                            '`DISTINCT` guarantees descending sort order',
                            '`COUNT(*)` only works on integers',
                        ],
                        'id' => [
                            'Funnel mengukur jumlah orang unik yang melaju, bukan jumlah ping duplikat',
                            '`COUNT(*)` melewati session ID `NULL`',
                            '`DISTINCT` menjamin urutan menurun',
                            '`COUNT(*)` hanya berlaku untuk integer',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Funnel conversion rates must track unique users per milestone.',
                        'id' => 'Rasio konversi funnel wajib menghitung pengguna unik per tahap.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson76CohortRetentionAnalysis(): array
    {
        return [
            'slug' => 'cohort-retention-analysis',
            'order_index' => 2,
            'xp_reward' => 120,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Date/Time Functions (EXTRACT, AGE, DATE_TRUNC)', 'url' => 'https://www.postgresql.org/docs/current/functions-datetime.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Monthly Cohort Retention Analysis in SQL',
                    'objectives_json' => [
                        'Group users by acquisition cohort month (`DATE_TRUNC(\'month\', signup_date)::DATE`).',
                        'Calculate exact integer `month_number` offsets (`0, 1, 2, 3`) between `cohort_month` and `order_month` without 30-day rounding bugs.',
                        'Compute monthly cohort retention rates (`active_buyers * 100.0 / cohort_size`) ready for a heatmap matrix.',
                    ],
                    'analogy_md' => "Total monthly revenue can hide churn when aggressive ads flood the top of the funnel. **Cohort retention** separates users by the month they joined (`2026-08`, `2026-09`, `2026-10`, `2026-11`) and tracks what percentage of *that fixed cohort* returns to buy in `Month 0`, `Month 1`, `Month 2`, and `Month 3`.\n\nPro tip: avoid dividing day differences by `30` because August has 31 days and September has 30! Truncating both dates to month start first (`DATE_TRUNC('month', ...)::DATE`) and multiplying `(year_diff * 12) + month_diff` produces rock-solid integer cohort offsets every single time.",
                    'technical_md' => "```sql\n-- Full Cohort Retention Table (cohort_month, month_number, cohort_size, active_buyers, retention_pct)\nWITH cohorts AS (\n    SELECT\n        id AS user_id,\n        DATE_TRUNC('month', signup_date)::DATE AS cohort_month\n    FROM users\n),\ncohort_sizes AS (\n    SELECT cohort_month, COUNT(*) AS cohort_size\n    FROM cohorts\n    GROUP BY cohort_month\n),\nmonthly_activity AS (\n    SELECT DISTINCT\n        c.cohort_month,\n        c.user_id,\n        DATE_TRUNC('month', o.ordered_at)::DATE AS order_month\n    FROM cohorts c\n    INNER JOIN orders o ON o.user_id = c.user_id\n    WHERE o.status = 'paid'\n)\nSELECT\n    ma.cohort_month,\n    (EXTRACT(YEAR FROM ma.order_month)::INT - EXTRACT(YEAR FROM ma.cohort_month)::INT) * 12\n        + (EXTRACT(MONTH FROM ma.order_month)::INT - EXTRACT(MONTH FROM ma.cohort_month)::INT) AS month_number,\n    cs.cohort_size,\n    COUNT(*) AS active_buyers,\n    ROUND(COUNT(*) * 100.0 / cs.cohort_size, 1) AS retention_pct\nFROM monthly_activity ma\nINNER JOIN cohort_sizes cs ON cs.cohort_month = ma.cohort_month\nGROUP BY ma.cohort_month, month_number, cs.cohort_size\nORDER BY ma.cohort_month ASC, month_number ASC;\n```",
                    'examples_json' => [
                        ['title' => 'User count per signup cohort month', 'sql' => "SELECT DATE_TRUNC('month', signup_date)::DATE AS cohort_month, COUNT(*) AS cohort_size FROM users GROUP BY cohort_month ORDER BY cohort_month ASC;"],
                        ['title' => 'Active buyers by cohort_month and month_number offset', 'sql' => "WITH cohorts AS (SELECT id AS user_id, DATE_TRUNC('month', signup_date)::DATE AS cohort_month FROM users), monthly_activity AS (SELECT DISTINCT c.cohort_month, c.user_id, DATE_TRUNC('month', o.ordered_at)::DATE AS order_month FROM cohorts c INNER JOIN orders o ON o.user_id = c.user_id WHERE o.status = 'paid') SELECT cohort_month, (EXTRACT(YEAR FROM order_month)::INT - EXTRACT(YEAR FROM cohort_month)::INT) * 12 + (EXTRACT(MONTH FROM order_month)::INT - EXTRACT(MONTH FROM cohort_month)::INT) AS month_number, COUNT(*) AS active_buyers FROM monthly_activity GROUP BY cohort_month, month_number ORDER BY cohort_month ASC, month_number ASC;"],
                        ['title' => 'Complete Cohort Retention percentage table', 'sql' => "WITH cohorts AS (SELECT id AS user_id, DATE_TRUNC('month', signup_date)::DATE AS cohort_month FROM users), cohort_sizes AS (SELECT cohort_month, COUNT(*) AS cohort_size FROM cohorts GROUP BY cohort_month), monthly_activity AS (SELECT DISTINCT c.cohort_month, c.user_id, DATE_TRUNC('month', o.ordered_at)::DATE AS order_month FROM cohorts c INNER JOIN orders o ON o.user_id = c.user_id WHERE o.status = 'paid') SELECT ma.cohort_month, (EXTRACT(YEAR FROM ma.order_month)::INT - EXTRACT(YEAR FROM ma.cohort_month)::INT) * 12 + (EXTRACT(MONTH FROM ma.order_month)::INT - EXTRACT(MONTH FROM ma.cohort_month)::INT) AS month_number, cs.cohort_size, COUNT(*) AS active_buyers, ROUND(COUNT(*) * 100.0 / cs.cohort_size, 1) AS retention_pct FROM monthly_activity ma INNER JOIN cohort_sizes cs ON cs.cohort_month = ma.cohort_month GROUP BY ma.cohort_month, month_number, cs.cohort_size ORDER BY ma.cohort_month ASC, month_number ASC;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Using cohort active buyers as the retention denominator instead of total signups',
                            'wrong' => '-- Dividing Month 2 buyers by Month 0 buyers only instead of total cohort_size signups',
                            'right' => 'SELECT ma.cohort_month, cs.cohort_size, ROUND(COUNT(*) * 100.0 / cs.cohort_size, 1) AS retention_pct ...',
                            'note' => 'Acquisition cohort retention compares repeat buyers against **all users who signed up that month** (`cohort_size`), including those who never bought in Month 0.',
                        ],
                        [
                            'title' => 'Forgetting SELECT DISTINCT (cohort_month, user_id, order_month)',
                            'wrong' => 'SELECT cohort_month, month_number, COUNT(o.id) AS retained_users ...',
                            'right' => 'SELECT DISTINCT c.cohort_month, c.user_id, DATE_TRUNC(\'month\', o.ordered_at)::DATE AS order_month ...',
                            'note' => 'If a user places 2 orders in October, counting orders instead of distinct users produces `>100%` retention!',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Analisis Retensi Kohort Bulanan di SQL',
                    'objectives_json' => [
                        'Mengelompokkan pengguna berdasarkan bulan pendaftaran kohort (`DATE_TRUNC(\'month\', signup_date)::DATE`).',
                        'Menghitung indeks bulan `month_number` (`0, 1, 2, 3`) antara `cohort_month` dan `order_month` tanpa bug pembulatan 30 hari.',
                        'Menghitung persentase retensi kohort (`active_buyers * 100.0 / cohort_size`) siap saji untuk tabel heatmap.',
                    ],
                    'analogy_md' => "Total pendapatan bulanan sering menyembunyikan churn saat banjir iklan menutupi pengguna lama yang pergi. **Retensi kohort** memisahkan pengguna berdasarkan bulan daftar (`2026-08`, `2026-09`, `2026-10`, `2026-11`) lalu mengukur berapa persen *kohort tetap tersebut* yang kembali berbelanja di `Bulan 0`, `Bulan 1`, `Bulan 2`, hingga `Bulan 3`.\n\nTips penting: hindari membagi selisih hari dengan `30` karena panjang bulan bervariasi! Potong kedua tanggal ke awal bulan lewat `DATE_TRUNC('month', ...)::DATE` lalu hitung `(selisih_tahun * 12) + selisih_bulan` agar offset kohort selalu akurat.",
                    'technical_md' => "```sql\n-- Tabel Retensi Kohort Lengkap\nWITH cohorts AS (\n    SELECT\n        id AS user_id,\n        DATE_TRUNC('month', signup_date)::DATE AS cohort_month\n    FROM users\n),\ncohort_sizes AS (\n    SELECT cohort_month, COUNT(*) AS cohort_size\n    FROM cohorts\n    GROUP BY cohort_month\n),\nmonthly_activity AS (\n    SELECT DISTINCT\n        c.cohort_month,\n        c.user_id,\n        DATE_TRUNC('month', o.ordered_at)::DATE AS order_month\n    FROM cohorts c\n    INNER JOIN orders o ON o.user_id = c.user_id\n    WHERE o.status = 'paid'\n)\nSELECT\n    ma.cohort_month,\n    (EXTRACT(YEAR FROM ma.order_month)::INT - EXTRACT(YEAR FROM ma.cohort_month)::INT) * 12\n        + (EXTRACT(MONTH FROM ma.order_month)::INT - EXTRACT(MONTH FROM ma.cohort_month)::INT) AS month_number,\n    cs.cohort_size,\n    COUNT(*) AS active_buyers,\n    ROUND(COUNT(*) * 100.0 / cs.cohort_size, 1) AS retention_pct\nFROM monthly_activity ma\nINNER JOIN cohort_sizes cs ON cs.cohort_month = ma.cohort_month\nGROUP BY ma.cohort_month, month_number, cs.cohort_size\nORDER BY ma.cohort_month ASC, month_number ASC;\n```",
                    'examples_json' => [
                        ['title' => 'Ukuran tiap kohort bulan pendaftaran', 'sql' => "SELECT DATE_TRUNC('month', signup_date)::DATE AS cohort_month, COUNT(*) AS cohort_size FROM users GROUP BY cohort_month ORDER BY cohort_month ASC;"],
                        ['title' => 'Pembeli aktif menurut cohort_month dan month_number', 'sql' => "WITH cohorts AS (SELECT id AS user_id, DATE_TRUNC('month', signup_date)::DATE AS cohort_month FROM users), monthly_activity AS (SELECT DISTINCT c.cohort_month, c.user_id, DATE_TRUNC('month', o.ordered_at)::DATE AS order_month FROM cohorts c INNER JOIN orders o ON o.user_id = c.user_id WHERE o.status = 'paid') SELECT cohort_month, (EXTRACT(YEAR FROM order_month)::INT - EXTRACT(YEAR FROM cohort_month)::INT) * 12 + (EXTRACT(MONTH FROM order_month)::INT - EXTRACT(MONTH FROM cohort_month)::INT) AS month_number, COUNT(*) AS active_buyers FROM monthly_activity GROUP BY cohort_month, month_number ORDER BY cohort_month ASC, month_number ASC;"],
                        ['title' => 'Tabel lengkap persentase Retensi Kohort', 'sql' => "WITH cohorts AS (SELECT id AS user_id, DATE_TRUNC('month', signup_date)::DATE AS cohort_month FROM users), cohort_sizes AS (SELECT cohort_month, COUNT(*) AS cohort_size FROM cohorts GROUP BY cohort_month), monthly_activity AS (SELECT DISTINCT c.cohort_month, c.user_id, DATE_TRUNC('month', o.ordered_at)::DATE AS order_month FROM cohorts c INNER JOIN orders o ON o.user_id = c.user_id WHERE o.status = 'paid') SELECT ma.cohort_month, (EXTRACT(YEAR FROM ma.order_month)::INT - EXTRACT(YEAR FROM ma.cohort_month)::INT) * 12 + (EXTRACT(MONTH FROM ma.order_month)::INT - EXTRACT(MONTH FROM ma.cohort_month)::INT) AS month_number, cs.cohort_size, COUNT(*) AS active_buyers, ROUND(COUNT(*) * 100.0 / cs.cohort_size, 1) AS retention_pct FROM monthly_activity ma INNER JOIN cohort_sizes cs ON cs.cohort_month = ma.cohort_month GROUP BY ma.cohort_month, month_number, cs.cohort_size ORDER BY ma.cohort_month ASC, month_number ASC;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Menjadikan pembeli Bulan 0 sebagai penyebut alih-alih total pendaftar kohort',
                            'wrong' => '-- Membagi pembeli Bulan 2 dengan pembeli Bulan 0, bukan total pendaftar cohort_size',
                            'right' => 'SELECT ma.cohort_month, cs.cohort_size, ROUND(COUNT(*) * 100.0 / cs.cohort_size, 1) AS retention_pct ...',
                            'note' => 'Retensi kohort pendaftaran membandingkan pembeli aktif terhadap **seluruh pengguna yang mendaftar bulan itu** (`cohort_size`).',
                        ],
                        [
                            'title' => 'Lupa SELECT DISTINCT (cohort_month, user_id, order_month)',
                            'wrong' => 'SELECT cohort_month, month_number, COUNT(o.id) AS retained_users ...',
                            'right' => 'SELECT DISTINCT c.cohort_month, c.user_id, DATE_TRUNC(\'month\', o.ordered_at)::DATE AS order_month ...',
                            'note' => 'Jika 1 pengguna bertransaksi dua kali di bulan sama, menghitung `o.id` dapat membuat retensi melebihi `100%`!',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => "Task 1 (Guided): Using CTEs `cohorts` (`DATE_TRUNC('month', signup_date)::DATE AS cohort_month`) and `monthly_activity` (`DISTINCT c.cohort_month, c.user_id, DATE_TRUNC('month', o.ordered_at)::DATE AS order_month` for `o.status = 'paid'`), return `cohort_month`, `month_number`, and `COUNT(*) AS active_buyers`, ordered by `cohort_month ASC, month_number ASC`.",
                        'id' => "Tugas 1 (Terbimbing): Memakai CTE `cohorts` (`DATE_TRUNC('month', signup_date)::DATE AS cohort_month`) dan `monthly_activity` (`DISTINCT c.cohort_month, c.user_id, DATE_TRUNC('month', o.ordered_at)::DATE AS order_month` untuk `o.status = 'paid'`), tampilkan `cohort_month`, `month_number`, dan `COUNT(*) AS active_buyers`, urutkan `cohort_month ASC, month_number ASC`.",
                    ],
                    'starter_sql' => "WITH cohorts AS (\n    SELECT id AS user_id, DATE_TRUNC('month', signup_date)::DATE AS cohort_month\n    FROM users\n),\nmonthly_activity AS (\n    \n)\nSELECT\n    cohort_month,\n    (EXTRACT(YEAR FROM order_month)::INT - EXTRACT(YEAR FROM cohort_month)::INT) * 12\n        + (EXTRACT(MONTH FROM order_month)::INT - EXTRACT(MONTH FROM cohort_month)::INT) AS month_number,\n    COUNT(*) AS active_buyers\nFROM monthly_activity\nGROUP BY cohort_month, month_number\nORDER BY cohort_month ASC, month_number ASC;",
                    'reference_solution_sql' => "WITH cohorts AS (SELECT id AS user_id, DATE_TRUNC('month', signup_date)::DATE AS cohort_month FROM users), monthly_activity AS (SELECT DISTINCT c.cohort_month, c.user_id, DATE_TRUNC('month', o.ordered_at)::DATE AS order_month FROM cohorts c INNER JOIN orders o ON o.user_id = c.user_id WHERE o.status = 'paid') SELECT cohort_month, (EXTRACT(YEAR FROM order_month)::INT - EXTRACT(YEAR FROM cohort_month)::INT) * 12 + (EXTRACT(MONTH FROM order_month)::INT - EXTRACT(MONTH FROM cohort_month)::INT) AS month_number, COUNT(*) AS active_buyers FROM monthly_activity GROUP BY cohort_month, month_number ORDER BY cohort_month ASC, month_number ASC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            "Inside `monthly_activity`, select `DISTINCT c.cohort_month, c.user_id, DATE_TRUNC('month', o.ordered_at)::DATE AS order_month`.",
                            "Join `cohorts c INNER JOIN orders o ON o.user_id = c.user_id` and filter `WHERE o.status = 'paid'`.",
                            "Run `WITH cohorts AS (SELECT id AS user_id, DATE_TRUNC('month', signup_date)::DATE AS cohort_month FROM users), monthly_activity AS (SELECT DISTINCT c.cohort_month, c.user_id, DATE_TRUNC('month', o.ordered_at)::DATE AS order_month FROM cohorts c INNER JOIN orders o ON o.user_id = c.user_id WHERE o.status = 'paid') SELECT cohort_month, (EXTRACT(YEAR FROM order_month)::INT - EXTRACT(YEAR FROM cohort_month)::INT) * 12 + (EXTRACT(MONTH FROM order_month)::INT - EXTRACT(MONTH FROM cohort_month)::INT) AS month_number, COUNT(*) AS active_buyers FROM monthly_activity GROUP BY cohort_month, month_number ORDER BY cohort_month ASC, month_number ASC;`",
                        ],
                        'id' => [
                            "Di dalam `monthly_activity`, pilih `DISTINCT c.cohort_month, c.user_id, DATE_TRUNC('month', o.ordered_at)::DATE AS order_month`.",
                            "Gabungkan `cohorts c INNER JOIN orders o ON o.user_id = c.user_id` lalu saring `WHERE o.status = 'paid'`.",
                            "Jalankan `WITH cohorts AS (SELECT id AS user_id, DATE_TRUNC('month', signup_date)::DATE AS cohort_month FROM users), monthly_activity AS (SELECT DISTINCT c.cohort_month, c.user_id, DATE_TRUNC('month', o.ordered_at)::DATE AS order_month FROM cohorts c INNER JOIN orders o ON o.user_id = c.user_id WHERE o.status = 'paid') SELECT cohort_month, (EXTRACT(YEAR FROM order_month)::INT - EXTRACT(YEAR FROM cohort_month)::INT) * 12 + (EXTRACT(MONTH FROM order_month)::INT - EXTRACT(MONTH FROM cohort_month)::INT) AS month_number, COUNT(*) AS active_buyers FROM monthly_activity GROUP BY cohort_month, month_number ORDER BY cohort_month ASC, month_number ASC;`",
                        ],
                    ],
                    'xp_reward' => 55,
                ],
                [
                    'prompt' => [
                        'en' => 'Task 2 (Applied): Extend Task 1 with a `cohort_sizes` CTE (`COUNT(*) AS cohort_size` per `cohort_month`) and return `ma.cohort_month`, `month_number`, `cs.cohort_size`, `COUNT(*) AS active_buyers`, and `ROUND(COUNT(*) * 100.0 / cs.cohort_size, 1) AS retention_pct`, ordered by `ma.cohort_month ASC, month_number ASC`.',
                        'id' => 'Tugas 2 (Terapan): Perluas Tugas 1 dengan CTE `cohort_sizes` (`COUNT(*) AS cohort_size` per `cohort_month`) lalu kembalikan `ma.cohort_month`, `month_number`, `cs.cohort_size`, `COUNT(*) AS active_buyers`, serta `ROUND(COUNT(*) * 100.0 / cs.cohort_size, 1) AS retention_pct`, urutkan `ma.cohort_month ASC, month_number ASC`.',
                    ],
                    'starter_sql' => "WITH cohorts AS (\n    SELECT id AS user_id, DATE_TRUNC('month', signup_date)::DATE AS cohort_month\n    FROM users\n),\ncohort_sizes AS (\n    \n),\nmonthly_activity AS (\n    SELECT DISTINCT c.cohort_month, c.user_id, DATE_TRUNC('month', o.ordered_at)::DATE AS order_month\n    FROM cohorts c\n    INNER JOIN orders o ON o.user_id = c.user_id\n    WHERE o.status = 'paid'\n)\nSELECT\n    ma.cohort_month,\n    (EXTRACT(YEAR FROM ma.order_month)::INT - EXTRACT(YEAR FROM ma.cohort_month)::INT) * 12\n        + (EXTRACT(MONTH FROM ma.order_month)::INT - EXTRACT(MONTH FROM ma.cohort_month)::INT) AS month_number,\n    cs.cohort_size,\n    COUNT(*) AS active_buyers,\n    ___ AS retention_pct\nFROM monthly_activity ma\nINNER JOIN cohort_sizes cs ON cs.cohort_month = ma.cohort_month\nGROUP BY ma.cohort_month, month_number, cs.cohort_size\nORDER BY ma.cohort_month ASC, month_number ASC;",
                    'reference_solution_sql' => "WITH cohorts AS (SELECT id AS user_id, DATE_TRUNC('month', signup_date)::DATE AS cohort_month FROM users), cohort_sizes AS (SELECT cohort_month, COUNT(*) AS cohort_size FROM cohorts GROUP BY cohort_month), monthly_activity AS (SELECT DISTINCT c.cohort_month, c.user_id, DATE_TRUNC('month', o.ordered_at)::DATE AS order_month FROM cohorts c INNER JOIN orders o ON o.user_id = c.user_id WHERE o.status = 'paid') SELECT ma.cohort_month, (EXTRACT(YEAR FROM ma.order_month)::INT - EXTRACT(YEAR FROM ma.cohort_month)::INT) * 12 + (EXTRACT(MONTH FROM ma.order_month)::INT - EXTRACT(MONTH FROM ma.cohort_month)::INT) AS month_number, cs.cohort_size, COUNT(*) AS active_buyers, ROUND(COUNT(*) * 100.0 / cs.cohort_size, 1) AS retention_pct FROM monthly_activity ma INNER JOIN cohort_sizes cs ON cs.cohort_month = ma.cohort_month GROUP BY ma.cohort_month, month_number, cs.cohort_size ORDER BY ma.cohort_month ASC, month_number ASC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'In `cohort_sizes`, select `cohort_month, COUNT(*) AS cohort_size FROM cohorts GROUP BY cohort_month`.',
                            'Compute `ROUND(COUNT(*) * 100.0 / cs.cohort_size, 1) AS retention_pct`.',
                            "Run `WITH cohorts AS (SELECT id AS user_id, DATE_TRUNC('month', signup_date)::DATE AS cohort_month FROM users), cohort_sizes AS (SELECT cohort_month, COUNT(*) AS cohort_size FROM cohorts GROUP BY cohort_month), monthly_activity AS (SELECT DISTINCT c.cohort_month, c.user_id, DATE_TRUNC('month', o.ordered_at)::DATE AS order_month FROM cohorts c INNER JOIN orders o ON o.user_id = c.user_id WHERE o.status = 'paid') SELECT ma.cohort_month, (EXTRACT(YEAR FROM ma.order_month)::INT - EXTRACT(YEAR FROM ma.cohort_month)::INT) * 12 + (EXTRACT(MONTH FROM ma.order_month)::INT - EXTRACT(MONTH FROM ma.cohort_month)::INT) AS month_number, cs.cohort_size, COUNT(*) AS active_buyers, ROUND(COUNT(*) * 100.0 / cs.cohort_size, 1) AS retention_pct FROM monthly_activity ma INNER JOIN cohort_sizes cs ON cs.cohort_month = ma.cohort_month GROUP BY ma.cohort_month, month_number, cs.cohort_size ORDER BY ma.cohort_month ASC, month_number ASC;`",
                        ],
                        'id' => [
                            'Di dalam `cohort_sizes`, pilih `cohort_month, COUNT(*) AS cohort_size FROM cohorts GROUP BY cohort_month`.',
                            'Hitung `ROUND(COUNT(*) * 100.0 / cs.cohort_size, 1) AS retention_pct`.',
                            "Jalankan `WITH cohorts AS (SELECT id AS user_id, DATE_TRUNC('month', signup_date)::DATE AS cohort_month FROM users), cohort_sizes AS (SELECT cohort_month, COUNT(*) AS cohort_size FROM cohorts GROUP BY cohort_month), monthly_activity AS (SELECT DISTINCT c.cohort_month, c.user_id, DATE_TRUNC('month', o.ordered_at)::DATE AS order_month FROM cohorts c INNER JOIN orders o ON o.user_id = c.user_id WHERE o.status = 'paid') SELECT ma.cohort_month, (EXTRACT(YEAR FROM ma.order_month)::INT - EXTRACT(YEAR FROM ma.cohort_month)::INT) * 12 + (EXTRACT(MONTH FROM ma.order_month)::INT - EXTRACT(MONTH FROM cohort_month)::INT) ...` (gunakan `ma.cohort_month`).",
                        ],
                    ],
                    'xp_reward' => 65,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'What does `month_number = 0` represent in a signup cohort table?',
                        'id' => 'Apa arti `month_number = 0` pada tabel kohort pendaftaran?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Activity occurring inside the very same calendar month the user signed up',
                            'Activity occurring 1 year later',
                            'Users who cancelled their account',
                            'Orders with zero discount',
                        ],
                        'id' => [
                            'Aktivitas yang terjadi pada bulan kalender yang sama persis dengan bulan pendaftaran pengguna',
                            'Aktivitas 1 tahun kemudian',
                            'Pengguna yang menghapus akun',
                            'Pesanan dengan diskon nol',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'When `order_month = cohort_month`, the difference is `0` (`Month 0`).',
                        'id' => 'Saat `order_month = cohort_month`, selisih bulannya adalah `0` (`Bulan 0`).',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why should `monthly_activity` deduplicate `(cohort_month, user_id, order_month)` before counting?',
                        'id' => 'Mengapa `monthly_activity` perlu menduplikasi-bersih `(cohort_month, user_id, order_month)` sebelum dihitung?',
                    ],
                    'options_json' => [
                        'en' => [
                            'So a user with 3 orders in the same month counts once toward cohort retention rather than >100%',
                            'To drop refunded cohorts',
                            'Because PostgreSQL forbids `GROUP BY` on dates',
                            'To speed up string parsing',
                        ],
                        'id' => [
                            'Agar satu pengguna yang belanja 3 kali di bulan yang sama tetap dihitung 1 kali untuk retensi, bukan >100%',
                            'Untuk membuang kohort yang refund',
                            'Karena PostgreSQL melarang `GROUP BY` pada tanggal',
                            'Untuk mempercepat pemotongan teks',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Retention measures unique returning users, not raw transaction volume.',
                        'id' => 'Retensi mengukur jumlah pengguna unik yang kembali, bukan jumlah transaksi.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why is `(EXTRACT(YEAR ...) - EXTRACT(YEAR ...)) * 12 + (EXTRACT(MONTH ...) - EXTRACT(MONTH ...))` safer than `(order_date - signup_date) / 30`?',
                        'id' => 'Mengapa rumus selisih tahun*12 + selisih bulan lebih aman daripada `(order_date - signup_date) / 30`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Real calendar months have 28–31 days, so dividing by 30 causes calendar month boundary drift',
                            'Dates cannot be subtracted in PostgreSQL',
                            '`EXTRACT` automatically fills missing gaps',
                            'Division by 30 returns a JSON object',
                        ],
                        'id' => [
                            'Bulan kalender nyata bervariasi 28–31 hari sehingga pembagian 30 sering meleset di perbatasan bulan',
                            'Tanggal tidak bisa dikurangi di PostgreSQL',
                            '`EXTRACT` otomatis mengisi celah kosong',
                            'Pembagian 30 mengembalikan JSON',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Truncating both timestamps to month start first gives exact integer calendar-month offsets.',
                        'id' => 'Memotong ke awal bulan terlebih dahulu menghasilkan jarak bulan kalender yang tepat.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson77RfmSegmentationAndLtv(): array
    {
        return [
            'slug' => 'rfm-segmentation-and-ltv',
            'order_index' => 3,
            'xp_reward' => 125,
            'dataset' => 'finpay_wallet',
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Window NTILE & Date Arithmetic', 'url' => 'https://www.postgresql.org/docs/current/functions-window.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'RFM Customer Segmentation & Wallet Value Scoring',
                    'objectives_json' => [
                        'Compute **Recency** (`snapshot_date - MAX(tx_date)`), **Frequency** (`COUNT`), and **Monetary** (`SUM`) per FinPay wallet.',
                        'Pin an explicit analysis reference date (`\'2026-11-15\'::DATE`) so RFM queries remain deterministic and reproducible.',
                        'Combine `NTILE(3)` window scoring with `CASE WHEN` rules to tag `Champions`, `Big Spenders`, `At Risk`, and `Regular` wallets.',
                    ],
                    'analogy_md' => "On **FinPay**, Marketing wants to launch targeted cashback campaigns—not spam everyone equally! Instead of slicing by a single static balance column, CRM analysts score every customer on **RFM**:\n\n- **Recency (R):** How recently did they transact? *(Fewer days since last transaction = better!)*\n- **Frequency (F):** How many `'settled'` payments did they complete?\n- **Monetary (M):** How much total IDR flowed through their wallet?\n\nWith a 2-step CTE (first aggregate RFM per wallet, then apply `NTILE(3)` + `CASE WHEN` labels), PostgreSQL builds an executive CRM segmentation table in one reproducible query.",
                    'technical_md' => "```sql\n-- 1. Raw RFM table per wallet (anchored to 2026-11-15)\nSELECT\n    w.id AS wallet_id,\n    w.owner_name,\n    ('2026-11-15'::DATE - MAX(wt.tx_at)::DATE) AS recency_days,\n    COUNT(wt.id) AS frequency,\n    COALESCE(SUM(wt.amount_idr), 0) AS monetary_idr\nFROM wallets w\nLEFT JOIN wallet_transactions wt\n    ON wt.wallet_id = w.id AND wt.status = 'settled'\nGROUP BY w.id, w.owner_name\nORDER BY monetary_idr DESC, w.id ASC;\n\n-- 2. Score active settled wallets with NTILE(3) and assign CRM segments\nWITH rfm_base AS (\n    SELECT\n        w.id AS wallet_id,\n        w.owner_name,\n        ('2026-11-15'::DATE - MAX(wt.tx_at)::DATE) AS recency_days,\n        COUNT(wt.id) AS frequency,\n        SUM(wt.amount_idr) AS monetary_idr\n    FROM wallets w\n    INNER JOIN wallet_transactions wt ON wt.wallet_id = w.id\n    WHERE wt.status = 'settled'\n    GROUP BY w.id, w.owner_name\n),\nscored AS (\n    SELECT\n        *,\n        NTILE(3) OVER (ORDER BY recency_days DESC, wallet_id DESC) AS r_score,\n        NTILE(3) OVER (ORDER BY monetary_idr ASC, wallet_id ASC) AS m_score\n    FROM rfm_base\n)\nSELECT\n    wallet_id, owner_name, recency_days, frequency, monetary_idr, r_score, m_score,\n    CASE\n        WHEN r_score = 3 AND m_score = 3 THEN 'Champions'\n        WHEN m_score = 3 THEN 'Big Spenders'\n        WHEN r_score = 1 THEN 'At Risk'\n        ELSE 'Regular'\n    END AS rfm_segment\nFROM scored\nORDER BY monetary_idr DESC, wallet_id ASC;\n```",
                    'examples_json' => [
                        ['title' => 'Raw RFM metrics for all FinPay wallets (including inactive)', 'sql' => "SELECT w.id AS wallet_id, w.owner_name, ('2026-11-15'::DATE - MAX(wt.tx_at)::DATE) AS recency_days, COUNT(wt.id) AS frequency, COALESCE(SUM(wt.amount_idr), 0) AS monetary_idr FROM wallets w LEFT JOIN wallet_transactions wt ON wt.wallet_id = w.id AND wt.status = 'settled' GROUP BY w.id, w.owner_name ORDER BY monetary_idr DESC, w.id ASC;"],
                        ['title' => 'Complete RFM NTILE(3) scoring and CRM segments', 'sql' => "WITH rfm_base AS (SELECT w.id AS wallet_id, w.owner_name, ('2026-11-15'::DATE - MAX(wt.tx_at)::DATE) AS recency_days, COUNT(wt.id) AS frequency, SUM(wt.amount_idr) AS monetary_idr FROM wallets w INNER JOIN wallet_transactions wt ON wt.wallet_id = w.id WHERE wt.status = 'settled' GROUP BY w.id, w.owner_name), scored AS (SELECT *, NTILE(3) OVER (ORDER BY recency_days DESC, wallet_id DESC) AS r_score, NTILE(3) OVER (ORDER BY monetary_idr ASC, wallet_id ASC) AS m_score FROM rfm_base) SELECT wallet_id, owner_name, recency_days, frequency, monetary_idr, r_score, m_score, CASE WHEN r_score = 3 AND m_score = 3 THEN 'Champions' WHEN m_score = 3 THEN 'Big Spenders' WHEN r_score = 1 THEN 'At Risk' ELSE 'Regular' END AS rfm_segment FROM scored ORDER BY monetary_idr DESC, wallet_id ASC;"],
                        ['title' => 'Compare total monetary spend by KYC tier', 'sql' => "SELECT w.kyc_tier, COUNT(DISTINCT w.id) AS active_wallets, SUM(wt.amount_idr) AS total_settled_idr FROM wallets w INNER JOIN wallet_transactions wt ON wt.wallet_id = w.id WHERE wt.status = 'settled' GROUP BY w.kyc_tier ORDER BY total_settled_idr DESC;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Giving highest Recency score to largest recency_days',
                            'wrong' => 'NTILE(3) OVER (ORDER BY recency_days ASC) AS r_score',
                            'right' => 'NTILE(3) OVER (ORDER BY recency_days DESC, wallet_id DESC) AS r_score',
                            'note' => 'Large `recency_days` means the user has been **absent longer** (stale)! Order `recency_days DESC` so recent buyers (`3 days ago`) earn score `3`.',
                        ],
                        [
                            'title' => 'Using CURRENT_DATE in reproducible analytics pipelines',
                            'wrong' => '(CURRENT_DATE - MAX(wt.tx_at)::DATE) AS recency_days',
                            'right' => "('2026-11-15'::DATE - MAX(wt.tx_at)::DATE) AS recency_days",
                            'note' => 'Using `CURRENT_DATE` shifts metrics every midnight! Pin an explicit snapshot/reporting date for repeatable scoring.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Segmentasi Pelanggan RFM & Nilai Dompet (FinPay)',
                    'objectives_json' => [
                        'Menghitung **Recency** (`tanggal_referensi - MAX(tx_date)`), **Frequency** (`COUNT`), dan **Monetary** (`SUM`) per dompet FinPay.',
                        'Mengunci tanggal referensi eksplisit (`\'2026-11-15\'::DATE`) agar skoring RFM selalu deterministik dan dapat direproduksi.',
                        'Menggabungkan skoring window `NTILE(3)` dengan logika `CASE WHEN` untuk melabeli `Champions`, `Big Spenders`, `At Risk`, dan `Regular`.',
                    ],
                    'analogy_md' => "Pada **FinPay**, tim Marketing ingin mengirim kampanye cashback tepat sasaran—bukan menebar promo merata! Alih-alih melihat saldo sesaat saja, analis CRM menilai tiap pelanggan lewat **RFM**:\n\n- **Recency (R):** Kapan terakhir bertransaksi? *(Hari jeda lebih kecil = lebih aktif!)*\n- **Frequency (F):** Berapa kali menyelesaikan pembayaran `'settled'`?\n- **Monetary (M):** Berapa total nilai transaksi rupiahnya?\n\nLewat CTE dua tahap (agregasi metrik RFM per dompet, lalu skoring `NTILE(3)` + label `CASE WHEN`), PostgreSQL menghasilkan tabel segmentasi CRM lengkap dalam satu kueri.",
                    'technical_md' => "```sql\n-- 1. Metrik RFM mentah per dompet (mengacu tanggal 2026-11-15)\nSELECT\n    w.id AS wallet_id,\n    w.owner_name,\n    ('2026-11-15'::DATE - MAX(wt.tx_at)::DATE) AS recency_days,\n    COUNT(wt.id) AS frequency,\n    COALESCE(SUM(wt.amount_idr), 0) AS monetary_idr\nFROM wallets w\nLEFT JOIN wallet_transactions wt\n    ON wt.wallet_id = w.id AND wt.status = 'settled'\nGROUP BY w.id, w.owner_name\nORDER BY monetary_idr DESC, w.id ASC;\n\n-- 2. Beri skor NTILE(3) untuk dompet aktif lalu tentukan segmen CRM\nWITH rfm_base AS (\n    SELECT\n        w.id AS wallet_id,\n        w.owner_name,\n        ('2026-11-15'::DATE - MAX(wt.tx_at)::DATE) AS recency_days,\n        COUNT(wt.id) AS frequency,\n        SUM(wt.amount_idr) AS monetary_idr\n    FROM wallets w\n    INNER JOIN wallet_transactions wt ON wt.wallet_id = w.id\n    WHERE wt.status = 'settled'\n    GROUP BY w.id, w.owner_name\n),\nscored AS (\n    SELECT\n        *,\n        NTILE(3) OVER (ORDER BY recency_days DESC, wallet_id DESC) AS r_score,\n        NTILE(3) OVER (ORDER BY monetary_idr ASC, wallet_id ASC) AS m_score\n    FROM rfm_base\n)\nSELECT\n    wallet_id, owner_name, recency_days, frequency, monetary_idr, r_score, m_score,\n    CASE\n        WHEN r_score = 3 AND m_score = 3 THEN 'Champions'\n        WHEN m_score = 3 THEN 'Big Spenders'\n        WHEN r_score = 1 THEN 'At Risk'\n        ELSE 'Regular'\n    END AS rfm_segment\nFROM scored\nORDER BY monetary_idr DESC, wallet_id ASC;\n```",
                    'examples_json' => [
                        ['title' => 'Metrik RFM mentah untuk seluruh dompet (termasuk yang tidak aktif)', 'sql' => "SELECT w.id AS wallet_id, w.owner_name, ('2026-11-15'::DATE - MAX(wt.tx_at)::DATE) AS recency_days, COUNT(wt.id) AS frequency, COALESCE(SUM(wt.amount_idr), 0) AS monetary_idr FROM wallets w LEFT JOIN wallet_transactions wt ON wt.wallet_id = w.id AND wt.status = 'settled' GROUP BY w.id, w.owner_name ORDER BY monetary_idr DESC, w.id ASC;"],
                        ['title' => 'Skoring RFM lengkap dengan NTILE(3) dan label segmen', 'sql' => "WITH rfm_base AS (SELECT w.id AS wallet_id, w.owner_name, ('2026-11-15'::DATE - MAX(wt.tx_at)::DATE) AS recency_days, COUNT(wt.id) AS frequency, SUM(wt.amount_idr) AS monetary_idr FROM wallets w INNER JOIN wallet_transactions wt ON wt.wallet_id = w.id WHERE wt.status = 'settled' GROUP BY w.id, w.owner_name), scored AS (SELECT *, NTILE(3) OVER (ORDER BY recency_days DESC, wallet_id DESC) AS r_score, NTILE(3) OVER (ORDER BY monetary_idr ASC, wallet_id ASC) AS m_score FROM rfm_base) SELECT wallet_id, owner_name, recency_days, frequency, monetary_idr, r_score, m_score, CASE WHEN r_score = 3 AND m_score = 3 THEN 'Champions' WHEN m_score = 3 THEN 'Big Spenders' WHEN r_score = 1 THEN 'At Risk' ELSE 'Regular' END AS rfm_segment FROM scored ORDER BY monetary_idr DESC, wallet_id ASC;"],
                        ['title' => 'Total nilai transaksi settled menurut KYC tier', 'sql' => "SELECT w.kyc_tier, COUNT(DISTINCT w.id) AS active_wallets, SUM(wt.amount_idr) AS total_settled_idr FROM wallets w INNER JOIN wallet_transactions wt ON wt.wallet_id = w.id WHERE wt.status = 'settled' GROUP BY w.kyc_tier ORDER BY total_settled_idr DESC;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Memberi skor Recency tertinggi pada recency_days paling besar',
                            'wrong' => 'NTILE(3) OVER (ORDER BY recency_days ASC) AS r_score',
                            'right' => 'NTILE(3) OVER (ORDER BY recency_days DESC, wallet_id DESC) AS r_score',
                            'note' => '`recency_days` yang besar berarti pengguna sudah **lama tidak transaksi**! Urutkan `recency_days DESC` agar transaksi paling baru mendapat skor `3`.',
                        ],
                        [
                            'title' => 'Memakai CURRENT_DATE pada pipeline skoring yang harus stabil',
                            'wrong' => '(CURRENT_DATE - MAX(wt.tx_at)::DATE) AS recency_days',
                            'right' => "('2026-11-15'::DATE - MAX(wt.tx_at)::DATE) AS recency_days",
                            'note' => '`CURRENT_DATE` berubah setiap tengah malam; selalu kunci tanggal laporan eksplisit saat membuat fitur atau audit.',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => "Task 1 (Guided): On `finpay_wallet`, compute raw RFM metrics for every wallet (`wallets w LEFT JOIN wallet_transactions wt ON wt.wallet_id = w.id AND wt.status = 'settled'`) anchored to `'2026-11-15'::DATE`: select `w.id AS wallet_id`, `w.owner_name`, `('2026-11-15'::DATE - MAX(wt.tx_at)::DATE) AS recency_days`, `COUNT(wt.id) AS frequency`, and `COALESCE(SUM(wt.amount_idr), 0) AS monetary_idr`, grouped by `w.id, w.owner_name`, ordered by `monetary_idr DESC, w.id ASC`.",
                        'id' => "Tugas 1 (Terbimbing): Pada `finpay_wallet`, hitung metrik RFM mentah seluruh dompet (`wallets w LEFT JOIN wallet_transactions wt ON wt.wallet_id = w.id AND wt.status = 'settled'`) mengacu `'2026-11-15'::DATE`: pilih `w.id AS wallet_id`, `w.owner_name`, `('2026-11-15'::DATE - MAX(wt.tx_at)::DATE) AS recency_days`, `COUNT(wt.id) AS frequency`, serta `COALESCE(SUM(wt.amount_idr), 0) AS monetary_idr`, kelompokkan `w.id, w.owner_name`, urutkan `monetary_idr DESC, w.id ASC`.",
                    ],
                    'starter_sql' => "SELECT\n    w.id AS wallet_id,\n    w.owner_name,\n    ('2026-11-15'::DATE - MAX(wt.tx_at)::DATE) AS recency_days,\n    COUNT(wt.id) AS frequency,\n    COALESCE(SUM(wt.amount_idr), 0) AS monetary_idr\nFROM wallets w\nLEFT JOIN ___\nGROUP BY w.id, w.owner_name\nORDER BY monetary_idr DESC, w.id ASC;",
                    'reference_solution_sql' => "SELECT w.id AS wallet_id, w.owner_name, ('2026-11-15'::DATE - MAX(wt.tx_at)::DATE) AS recency_days, COUNT(wt.id) AS frequency, COALESCE(SUM(wt.amount_idr), 0) AS monetary_idr FROM wallets w LEFT JOIN wallet_transactions wt ON wt.wallet_id = w.id AND wt.status = 'settled' GROUP BY w.id, w.owner_name ORDER BY monetary_idr DESC, w.id ASC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            "Join `wallet_transactions wt ON wt.wallet_id = w.id AND wt.status = 'settled'` so wallet 8 (with only reversed tx) stays in the output with `0` monetary value.",
                            'Keep `COALESCE(SUM(wt.amount_idr), 0) AS monetary_idr`.',
                            "Run `SELECT w.id AS wallet_id, w.owner_name, ('2026-11-15'::DATE - MAX(wt.tx_at)::DATE) AS recency_days, COUNT(wt.id) AS frequency, COALESCE(SUM(wt.amount_idr), 0) AS monetary_idr FROM wallets w LEFT JOIN wallet_transactions wt ON wt.wallet_id = w.id AND wt.status = 'settled' GROUP BY w.id, w.owner_name ORDER BY monetary_idr DESC, w.id ASC;`",
                        ],
                        'id' => [
                            "Lakukan `LEFT JOIN wallet_transactions wt ON wt.wallet_id = w.id AND wt.status = 'settled'` agar Dompet 8 tetap muncul dengan nilai `0`.",
                            'Pertahankan `COALESCE(SUM(wt.amount_idr), 0) AS monetary_idr`.',
                            "Jalankan `SELECT w.id AS wallet_id, w.owner_name, ('2026-11-15'::DATE - MAX(wt.tx_at)::DATE) AS recency_days, COUNT(wt.id) AS frequency, COALESCE(SUM(wt.amount_idr), 0) AS monetary_idr FROM wallets w LEFT JOIN wallet_transactions wt ON wt.wallet_id = w.id AND wt.status = 'settled' GROUP BY w.id, w.owner_name ORDER BY monetary_idr DESC, w.id ASC;`",
                        ],
                    ],
                    'xp_reward' => 55,
                ],
                [
                    'prompt' => [
                        'en' => "Task 2 (Applied): Using two CTEs (`rfm_base` for active `'settled'` wallets anchored at `'2026-11-15'::DATE`, and `scored` computing `NTILE(3) OVER (ORDER BY recency_days DESC, wallet_id DESC) AS r_score` and `NTILE(3) OVER (ORDER BY monetary_idr ASC, wallet_id ASC) AS m_score`), select `wallet_id`, `owner_name`, `recency_days`, `frequency`, `monetary_idr`, `r_score`, `m_score`, and `rfm_segment` (`'Champions'` when `r_score = 3 AND m_score = 3`, `'Big Spenders'` when `m_score = 3`, `'At Risk'` when `r_score = 1`, else `'Regular'`), ordered by `monetary_idr DESC, wallet_id ASC`.",
                        'id' => "Tugas 2 (Terapan): Memakai dua CTE (`rfm_base` khusus dompet aktif `'settled'` mengacu `'2026-11-15'::DATE`, serta `scored` menghitung `NTILE(3) OVER (ORDER BY recency_days DESC, wallet_id DESC) AS r_score` dan `NTILE(3) OVER (ORDER BY monetary_idr ASC, wallet_id ASC) AS m_score`), tampilkan `wallet_id`, `owner_name`, `recency_days`, `frequency`, `monetary_idr`, `r_score`, `m_score`, serta `rfm_segment` (`'Champions'` jika `r_score = 3 AND m_score = 3`, `'Big Spenders'` jika `m_score = 3`, `'At Risk'` jika `r_score = 1`, selainnya `'Regular'`), urutkan `monetary_idr DESC, wallet_id ASC`.",
                    ],
                    'starter_sql' => "WITH rfm_base AS (\n    SELECT\n        w.id AS wallet_id,\n        w.owner_name,\n        ('2026-11-15'::DATE - MAX(wt.tx_at)::DATE) AS recency_days,\n        COUNT(wt.id) AS frequency,\n        SUM(wt.amount_idr) AS monetary_idr\n    FROM wallets w\n    INNER JOIN wallet_transactions wt ON wt.wallet_id = w.id\n    WHERE wt.status = 'settled'\n    GROUP BY w.id, w.owner_name\n),\nscored AS (\n    SELECT\n        *,\n        NTILE(3) OVER (ORDER BY recency_days DESC, wallet_id DESC) AS r_score,\n        NTILE(3) OVER (ORDER BY monetary_idr ASC, wallet_id ASC) AS m_score\n    FROM rfm_base\n)\nSELECT\n    wallet_id, owner_name, recency_days, frequency, monetary_idr, r_score, m_score,\n    ___ AS rfm_segment\nFROM scored\nORDER BY monetary_idr DESC, wallet_id ASC;",
                    'reference_solution_sql' => "WITH rfm_base AS (SELECT w.id AS wallet_id, w.owner_name, ('2026-11-15'::DATE - MAX(wt.tx_at)::DATE) AS recency_days, COUNT(wt.id) AS frequency, SUM(wt.amount_idr) AS monetary_idr FROM wallets w INNER JOIN wallet_transactions wt ON wt.wallet_id = w.id WHERE wt.status = 'settled' GROUP BY w.id, w.owner_name), scored AS (SELECT *, NTILE(3) OVER (ORDER BY recency_days DESC, wallet_id DESC) AS r_score, NTILE(3) OVER (ORDER BY monetary_idr ASC, wallet_id ASC) AS m_score FROM rfm_base) SELECT wallet_id, owner_name, recency_days, frequency, monetary_idr, r_score, m_score, CASE WHEN r_score = 3 AND m_score = 3 THEN 'Champions' WHEN m_score = 3 THEN 'Big Spenders' WHEN r_score = 1 THEN 'At Risk' ELSE 'Regular' END AS rfm_segment FROM scored ORDER BY monetary_idr DESC, wallet_id ASC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            "Check the highest priority branch first inside `CASE`: `WHEN r_score = 3 AND m_score = 3 THEN 'Champions'`.",
                            "Follow with `WHEN m_score = 3 THEN 'Big Spenders' WHEN r_score = 1 THEN 'At Risk' ELSE 'Regular' END AS rfm_segment`.",
                            "Run `WITH rfm_base AS (SELECT w.id AS wallet_id, w.owner_name, ('2026-11-15'::DATE - MAX(wt.tx_at)::DATE) AS recency_days, COUNT(wt.id) AS frequency, SUM(wt.amount_idr) AS monetary_idr FROM wallets w INNER JOIN wallet_transactions wt ON wt.wallet_id = w.id WHERE wt.status = 'settled' GROUP BY w.id, w.owner_name), scored AS (SELECT *, NTILE(3) OVER (ORDER BY recency_days DESC, wallet_id DESC) AS r_score, NTILE(3) OVER (ORDER BY monetary_idr ASC, wallet_id ASC) AS m_score FROM rfm_base) SELECT wallet_id, owner_name, recency_days, frequency, monetary_idr, r_score, m_score, CASE WHEN r_score = 3 AND m_score = 3 THEN 'Champions' WHEN m_score = 3 THEN 'Big Spenders' WHEN r_score = 1 THEN 'At Risk' ELSE 'Regular' END AS rfm_segment FROM scored ORDER BY monetary_idr DESC, wallet_id ASC;`",
                        ],
                        'id' => [
                            "Periksa kondisi paling spesifik lebih dulu di `CASE`: `WHEN r_score = 3 AND m_score = 3 THEN 'Champions'`.",
                            "Lanjutkan dengan `WHEN m_score = 3 THEN 'Big Spenders' WHEN r_score = 1 THEN 'At Risk' ELSE 'Regular' END AS rfm_segment`.",
                            "Jalankan `WITH rfm_base AS (SELECT w.id AS wallet_id, w.owner_name, ('2026-11-15'::DATE - MAX(wt.tx_at)::DATE) AS recency_days, COUNT(wt.id) AS frequency, SUM(wt.amount_idr) AS monetary_idr FROM wallets w INNER JOIN wallet_transactions wt ON wt.wallet_id = w.id WHERE wt.status = 'settled' GROUP BY w.id, w.owner_name), scored AS (SELECT *, NTILE(3) OVER (ORDER BY recency_days DESC, wallet_id DESC) AS r_score, NTILE(3) OVER (ORDER BY monetary_idr ASC, wallet_id ASC) AS m_score FROM rfm_base) SELECT wallet_id, owner_name, recency_days, frequency, monetary_idr, r_score, m_score, CASE WHEN r_score = 3 AND m_score = 3 THEN 'Champions' WHEN m_score = 3 THEN 'Big Spenders' WHEN r_score = 1 THEN 'At Risk' ELSE 'Regular' END AS rfm_segment FROM scored ORDER BY monetary_idr DESC, wallet_id ASC;`",
                        ],
                    ],
                    'xp_reward' => 70,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'In RFM scoring where `3` is best and `1` is worst, why does `r_score` use `ORDER BY recency_days DESC`?',
                        'id' => 'Dalam skoring RFM di mana `3` terbaik dan `1` terburuk, mengapa `r_score` memakai `ORDER BY recency_days DESC`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Because smaller `recency_days` means a more recent customer, so descending order places freshest customers in bucket `3`',
                            'Because `NTILE` only accepts `DESC`',
                            'To include reversed transactions',
                            'To sort owners alphabetically',
                        ],
                        'id' => [
                            'Karena nilai `recency_days` kecil berarti transaksi lebih baru, sehingga urutan turun menaruh pelanggan terbaru ke skor `3`',
                            'Karena `NTILE` hanya menerima `DESC`',
                            'Agar transaksi reversed ikut masuk',
                            'Untuk mengurutkan nama secara alfabetis',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Stale customers (large `recency_days`) belong in bucket `1`, while recent customers belong in `3`.',
                        'id' => 'Pelanggan lama vakum (`recency_days` besar) masuk skor `1`, sedangkan yang baru bertransaksi masuk skor `3`.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why should an RFM analysis query anchor dates against `\'2026-11-15\'::DATE` rather than `CURRENT_DATE` when validating models?',
                        'id' => 'Mengapa kueri analisis RFM mengacu pada `\'2026-11-15\'::DATE` daripada `CURRENT_DATE` saat memvalidasi model?',
                    ],
                    'options_json' => [
                        'en' => [
                            'A pinned snapshot date guarantees identical reproducible features and scores across reruns',
                            '`CURRENT_DATE` throws errors in PostgreSQL CTEs',
                            'Dates cannot subtract `CURRENT_DATE`',
                            '`CURRENT_DATE` drops `settled` rows',
                        ],
                        'id' => [
                            'Tanggal referensi tetap menjamin fitur dan skor selalu identik serta dapat direproduksi saat diulang',
                            '`CURRENT_DATE` selalu error di dalam CTE PostgreSQL',
                            'Tanggal tidak bisa dikurangi `CURRENT_DATE`',
                            '`CURRENT_DATE` membuang baris `settled`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Feature pipelines and historical backtests require fixed point-in-time reference dates.',
                        'id' => 'Pipeline fitur dan evaluasi historis membutuhkan tanggal referensi titik waktu yang tetap.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'What does `CASE` evaluation order guarantee if `r_score = 3` and `m_score = 3`?',
                        'id' => 'Apa dampak urutan cabang `CASE` ketika `r_score = 3` dan `m_score = 3`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Putting `r_score = 3 AND m_score = 3` before `m_score = 3` ensures Champions are not swallowed by Big Spenders',
                            'SQL checks every `WHEN` branch and picks the last match',
                            '`CASE` executes `ELSE` first',
                            'Order inside `CASE` makes no difference',
                        ],
                        'id' => [
                            'Menaruh `r_score = 3 AND m_score = 3` sebelum `m_score = 3` menjaga Champions tidak tertimpa Big Spenders',
                            'SQL memeriksa semua `WHEN` lalu memilih yang terakhir cocok',
                            '`CASE` selalu menjalankan `ELSE` lebih dulu',
                            'Urutan di dalam `CASE` tidak berpengaruh',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`CASE` stops at the first `WHEN` condition that evaluates to true.',
                        'id' => '`CASE` berhenti tepat pada kondisi `WHEN` pertama yang bernilai benar.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson78OutliersAbTestingAndMlFeatures(): array
    {
        return [
            'slug' => 'outliers-ab-testing-and-ml-features',
            'order_index' => 4,
            'xp_reward' => 140,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Ordered-Set Aggregates (PERCENTILE_CONT) & Statistics (STDDEV_SAMP)', 'url' => 'https://www.postgresql.org/docs/current/functions-aggregate.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Data Science Track Capstone: A/B Medians, Outliers & ML Feature Tables',
                    'objectives_json' => [
                        'Evaluate A/B experiments (`ab_experiments`) side by side: conversion rate, outlier-sensitive mean vs robust `PERCENTILE_CONT(0.5)` median.',
                        'Compute z-scores directly in SQL using `(val - AVG(val) OVER ()) / NULLIF(STDDEV_SAMP(val) OVER (), 0)`.',
                        'Assemble a clean, leak-free ML feature matrix (`clean_city`, `is_enterprise` one-hot flag, `paid_order_count`, `total_spend_idr`, `spend_z_score`).',
                    ],
                    'analogy_md' => "Welcome to the **Data Analyst & Data Science Capstone**! In `nusatech_commerce`, an enterprise whale in `ab_experiments` spent `11,800,000 IDR` inside the `'treatment'` variant. Look closely: does `'treatment'` lift spending for *typical* users too, or is one outlier skewing the mean? Comparing `AVG(spend_7d_idr)` against `PERCENTILE_CONT(0.5) WITHIN GROUP (ORDER BY spend_7d_idr)` reveals the median immediately!\n\nThen, instead of pulling raw tables into pandas first, senior Data Scientists push heavy feature engineering straight into SQL: cleaning messy dimensions (`INITCAP(BTRIM(...))`), encoding categoricals (`is_enterprise`), computing aggregates without leakage, and standardizing numerical features into `spend_z_score` ready for clustering or churn models.",
                    'technical_md' => "```sql\n-- 1. A/B Test scorecard: Conversion Rate, Mean, and Robust Median (PERCENTILE_CONT)\nSELECT\n    variant,\n    COUNT(*) AS total_users,\n    SUM(CASE WHEN converted_7d THEN 1 ELSE 0 END) AS conversions,\n    ROUND(AVG(CASE WHEN converted_7d THEN 100.0 ELSE 0.0 END), 1) AS conversion_rate_pct,\n    ROUND(AVG(spend_7d_idr), 0) AS mean_converter_spend,\n    ROUND(PERCENTILE_CONT(0.5) WITHIN GROUP (ORDER BY spend_7d_idr)::NUMERIC, 0) AS median_converter_spend\nFROM ab_experiments\nWHERE experiment_name = 'one_page_checkout'\nGROUP BY variant\nORDER BY variant ASC;\n\n-- 2. ML Customer Feature Table with Z-Score Standardization\nWITH user_metrics AS (\n    SELECT\n        u.id AS user_id,\n        INITCAP(BTRIM(u.city)) AS clean_city,\n        CASE WHEN u.segment = 'Enterprise' THEN 1 ELSE 0 END AS is_enterprise,\n        COUNT(DISTINCT o.id) AS paid_order_count,\n        COALESCE(SUM(oi.line_total_idr), 0) AS total_spend_idr\n    FROM users u\n    LEFT JOIN orders o ON o.user_id = u.id AND o.status = 'paid'\n    LEFT JOIN order_items oi ON oi.order_id = o.id\n    GROUP BY u.id, INITCAP(BTRIM(u.city)), u.segment\n)\nSELECT\n    user_id,\n    clean_city,\n    is_enterprise,\n    paid_order_count,\n    total_spend_idr,\n    ROUND(((total_spend_idr - AVG(total_spend_idr) OVER ()) / NULLIF(STDDEV_SAMP(total_spend_idr) OVER (), 0))::NUMERIC, 2) AS spend_z_score\nFROM user_metrics\nORDER BY total_spend_idr DESC, user_id ASC;\n```",
                    'examples_json' => [
                        ['title' => 'A/B Test conversion rate, mean vs median (PERCENTILE_CONT)', 'sql' => "SELECT variant, COUNT(*) AS total_users, SUM(CASE WHEN converted_7d THEN 1 ELSE 0 END) AS conversions, ROUND(AVG(CASE WHEN converted_7d THEN 100.0 ELSE 0.0 END), 1) AS conversion_rate_pct, ROUND(AVG(spend_7d_idr), 0) AS mean_converter_spend, ROUND(PERCENTILE_CONT(0.5) WITHIN GROUP (ORDER BY spend_7d_idr)::NUMERIC, 0) AS median_converter_spend FROM ab_experiments WHERE experiment_name = 'one_page_checkout' GROUP BY variant ORDER BY variant ASC;"],
                        ['title' => 'IQR outlier detection threshold on converter spend', 'sql' => 'WITH stats AS (SELECT PERCENTILE_CONT(0.25) WITHIN GROUP (ORDER BY spend_7d_idr) AS q1, PERCENTILE_CONT(0.75) WITHIN GROUP (ORDER BY spend_7d_idr) AS q3 FROM ab_experiments WHERE converted_7d = TRUE) SELECT ab.user_id, ab.variant, ab.spend_7d_idr, ROUND((s.q3 + 1.5 * (s.q3 - s.q1))::NUMERIC, 0) AS tukey_upper_fence FROM ab_experiments ab CROSS JOIN stats s WHERE ab.spend_7d_idr > s.q3 + 1.5 * (s.q3 - s.q1);'],
                        ['title' => 'Customer ML Feature Matrix with spend z-score', 'sql' => "WITH user_metrics AS (SELECT u.id AS user_id, INITCAP(BTRIM(u.city)) AS clean_city, CASE WHEN u.segment = 'Enterprise' THEN 1 ELSE 0 END AS is_enterprise, COUNT(DISTINCT o.id) AS paid_order_count, COALESCE(SUM(oi.line_total_idr), 0) AS total_spend_idr FROM users u LEFT JOIN orders o ON o.user_id = u.id AND o.status = 'paid' LEFT JOIN order_items oi ON oi.order_id = o.id GROUP BY u.id, INITCAP(BTRIM(u.city)), u.segment) SELECT user_id, clean_city, is_enterprise, paid_order_count, total_spend_idr, ROUND(((total_spend_idr - AVG(total_spend_idr) OVER ()) / NULLIF(STDDEV_SAMP(total_spend_idr) OVER (), 0))::NUMERIC, 2) AS spend_z_score FROM user_metrics ORDER BY total_spend_idr DESC, user_id ASC;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Calling ROUND(PERCENTILE_CONT(...), 0) without ::NUMERIC cast',
                            'wrong' => 'SELECT variant, ROUND(PERCENTILE_CONT(0.5) WITHIN GROUP (ORDER BY spend_7d_idr), 0) FROM ab_experiments GROUP BY variant;',
                            'right' => 'SELECT variant, ROUND(PERCENTILE_CONT(0.5) WITHIN GROUP (ORDER BY spend_7d_idr)::NUMERIC, 0) FROM ab_experiments GROUP BY variant;',
                            'note' => '`PERCENTILE_CONT` and `STDDEV_SAMP` outputs often return `double precision`; cast `::NUMERIC` before calling two-argument `ROUND(..., scale)`.',
                        ],
                        [
                            'title' => 'Including refunded or cancelled orders inside lifetime spend ML features',
                            'wrong' => 'LEFT JOIN orders o ON o.user_id = u.id',
                            'right' => "LEFT JOIN orders o ON o.user_id = u.id AND o.status = 'paid'",
                            'note' => 'Counting cancelled or refunded orders leaks noise and inflates customer LTV features!',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Kapston Data Science: Median A/B Test, Outlier & Tabel Fitur ML',
                    'objectives_json' => [
                        'Mengevaluasi eksperimen A/B (`ab_experiments`) secara menyeluruh: rasio konversi, rata-rata sensitif outlier, dan median tangguh `PERCENTILE_CONT(0.5)`.',
                        'Menghitung z-score fitur langsung di SQL memakai `(val - AVG(val) OVER ()) / NULLIF(STDDEV_SAMP(val) OVER (), 0)`.',
                        'Merakit matriks fitur ML yang bersih (`clean_city`, flag one-hot `is_enterprise`, `paid_order_count`, `total_spend_idr`, `spend_z_score`).',
                    ],
                    'analogy_md' => "Selamat datang di **Kapston Data Analyst & Data Science**! Pada `nusatech_commerce`, satu pelanggan Enterprise di varian `'treatment'` belanja `11.800.000 IDR`. Apakah varian baru menaikkan belanja pengguna *biasa*, atau hanya terkatrol satu outlier? Membandingkan `AVG(spend_7d_idr)` dengan median `PERCENTILE_CONT(0.5) WITHIN GROUP (ORDER BY spend_7d_idr)` langsung menjawabnya!\n\nLebih jauh lagi, alih-alih menarik tabel mentah ke Python terlebih dahulu, Data Scientist mendorong rekayasa fitur berat ke PostgreSQL: membersihkan teks (`INITCAP(BTRIM(...))`), membuat one-hot encoding (`is_enterprise`), menggabung transaksi lunas saja, serta menstandarkan angka menjadi `spend_z_score` siap pakai untuk clustering atau model churn.",
                    'technical_md' => "```sql\n-- 1. Kartu skor A/B Test: Konversi, Mean, dan Median Tangguh\nSELECT\n    variant,\n    COUNT(*) AS total_users,\n    SUM(CASE WHEN converted_7d THEN 1 ELSE 0 END) AS conversions,\n    ROUND(AVG(CASE WHEN converted_7d THEN 100.0 ELSE 0.0 END), 1) AS conversion_rate_pct,\n    ROUND(AVG(spend_7d_idr), 0) AS mean_converter_spend,\n    ROUND(PERCENTILE_CONT(0.5) WITHIN GROUP (ORDER BY spend_7d_idr)::NUMERIC, 0) AS median_converter_spend\nFROM ab_experiments\nWHERE experiment_name = 'one_page_checkout'\nGROUP BY variant\nORDER BY variant ASC;\n\n-- 2. Matriks Fitur Pelanggan ML dengan Standardisasi Z-Score\nWITH user_metrics AS (\n    SELECT\n        u.id AS user_id,\n        INITCAP(BTRIM(u.city)) AS clean_city,\n        CASE WHEN u.segment = 'Enterprise' THEN 1 ELSE 0 END AS is_enterprise,\n        COUNT(DISTINCT o.id) AS paid_order_count,\n        COALESCE(SUM(oi.line_total_idr), 0) AS total_spend_idr\n    FROM users u\n    LEFT JOIN orders o ON o.user_id = u.id AND o.status = 'paid'\n    LEFT JOIN order_items oi ON oi.order_id = o.id\n    GROUP BY u.id, INITCAP(BTRIM(u.city)), u.segment\n)\nSELECT\n    user_id,\n    clean_city,\n    is_enterprise,\n    paid_order_count,\n    total_spend_idr,\n    ROUND(((total_spend_idr - AVG(total_spend_idr) OVER ()) / NULLIF(STDDEV_SAMP(total_spend_idr) OVER (), 0))::NUMERIC, 2) AS spend_z_score\nFROM user_metrics\nORDER BY total_spend_idr DESC, user_id ASC;\n```",
                    'examples_json' => [
                        ['title' => 'Evaluasi A/B test: konversi, rata-rata vs median (PERCENTILE_CONT)', 'sql' => "SELECT variant, COUNT(*) AS total_users, SUM(CASE WHEN converted_7d THEN 1 ELSE 0 END) AS conversions, ROUND(AVG(CASE WHEN converted_7d THEN 100.0 ELSE 0.0 END), 1) AS conversion_rate_pct, ROUND(AVG(spend_7d_idr), 0) AS mean_converter_spend, ROUND(PERCENTILE_CONT(0.5) WITHIN GROUP (ORDER BY spend_7d_idr)::NUMERIC, 0) AS median_converter_spend FROM ab_experiments WHERE experiment_name = 'one_page_checkout' GROUP BY variant ORDER BY variant ASC;"],
                        ['title' => 'Deteksi outlier Tukey IQR pada belanja konversi', 'sql' => 'WITH stats AS (SELECT PERCENTILE_CONT(0.25) WITHIN GROUP (ORDER BY spend_7d_idr) AS q1, PERCENTILE_CONT(0.75) WITHIN GROUP (ORDER BY spend_7d_idr) AS q3 FROM ab_experiments WHERE converted_7d = TRUE) SELECT ab.user_id, ab.variant, ab.spend_7d_idr, ROUND((s.q3 + 1.5 * (s.q3 - s.q1))::NUMERIC, 0) AS tukey_upper_fence FROM ab_experiments ab CROSS JOIN stats s WHERE ab.spend_7d_idr > s.q3 + 1.5 * (s.q3 - s.q1);'],
                        ['title' => 'Tabel Fitur ML pelanggan lengkap dengan z-score belanja', 'sql' => "WITH user_metrics AS (SELECT u.id AS user_id, INITCAP(BTRIM(u.city)) AS clean_city, CASE WHEN u.segment = 'Enterprise' THEN 1 ELSE 0 END AS is_enterprise, COUNT(DISTINCT o.id) AS paid_order_count, COALESCE(SUM(oi.line_total_idr), 0) AS total_spend_idr FROM users u LEFT JOIN orders o ON o.user_id = u.id AND o.status = 'paid' LEFT JOIN order_items oi ON oi.order_id = o.id GROUP BY u.id, INITCAP(BTRIM(u.city)), u.segment) SELECT user_id, clean_city, is_enterprise, paid_order_count, total_spend_idr, ROUND(((total_spend_idr - AVG(total_spend_idr) OVER ()) / NULLIF(STDDEV_SAMP(total_spend_idr) OVER (), 0))::NUMERIC, 2) AS spend_z_score FROM user_metrics ORDER BY total_spend_idr DESC, user_id ASC;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Memanggil ROUND(PERCENTILE_CONT(...), 0) tanpa cast ::NUMERIC',
                            'wrong' => 'SELECT variant, ROUND(PERCENTILE_CONT(0.5) WITHIN GROUP (ORDER BY spend_7d_idr), 0) FROM ab_experiments GROUP BY variant;',
                            'right' => 'SELECT variant, ROUND(PERCENTILE_CONT(0.5) WITHIN GROUP (ORDER BY spend_7d_idr)::NUMERIC, 0) FROM ab_experiments GROUP BY variant;',
                            'note' => '`PERCENTILE_CONT` mengembalikan `double precision`; wajib cast `::NUMERIC` sebelum `ROUND(..., 0)`.',
                        ],
                        [
                            'title' => 'Mengikutsertakan order cancelled atau refunded ke dalam fitur total_spend_idr',
                            'wrong' => 'LEFT JOIN orders o ON o.user_id = u.id',
                            'right' => "LEFT JOIN orders o ON o.user_id = u.id AND o.status = 'paid'",
                            'note' => 'Pesanan batal/refund akan mengotori fitur LTV model ML.',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => "Task 1 (Guided): Evaluate `ab_experiments` for `experiment_name = 'one_page_checkout'`, grouped by `variant`. Return `variant`, `COUNT(*) AS total_users`, `SUM(CASE WHEN converted_7d THEN 1 ELSE 0 END) AS conversions`, `ROUND(AVG(CASE WHEN converted_7d THEN 100.0 ELSE 0.0 END), 1) AS conversion_rate_pct`, `ROUND(AVG(spend_7d_idr), 0) AS mean_converter_spend`, and `ROUND(PERCENTILE_CONT(0.5) WITHIN GROUP (ORDER BY spend_7d_idr)::NUMERIC, 0) AS median_converter_spend`, ordered by `variant ASC`.",
                        'id' => "Tugas 1 (Terbimbing): Evaluasi `ab_experiments` untuk `experiment_name = 'one_page_checkout'`, dikelompokkan menurut `variant`. Kembalikan `variant`, `COUNT(*) AS total_users`, `SUM(CASE WHEN converted_7d THEN 1 ELSE 0 END) AS conversions`, `ROUND(AVG(CASE WHEN converted_7d THEN 100.0 ELSE 0.0 END), 1) AS conversion_rate_pct`, `ROUND(AVG(spend_7d_idr), 0) AS mean_converter_spend`, dan `ROUND(PERCENTILE_CONT(0.5) WITHIN GROUP (ORDER BY spend_7d_idr)::NUMERIC, 0) AS median_converter_spend`, urutkan `variant ASC`.",
                    ],
                    'starter_sql' => "SELECT\n    variant,\n    COUNT(*) AS total_users,\n    SUM(CASE WHEN converted_7d THEN 1 ELSE 0 END) AS conversions,\n    ROUND(AVG(CASE WHEN converted_7d THEN 100.0 ELSE 0.0 END), 1) AS conversion_rate_pct,\n    ROUND(AVG(spend_7d_idr), 0) AS mean_converter_spend,\n    ___ AS median_converter_spend\nFROM ab_experiments\nWHERE experiment_name = 'one_page_checkout'\nGROUP BY variant\nORDER BY variant ASC;",
                    'reference_solution_sql' => "SELECT variant, COUNT(*) AS total_users, SUM(CASE WHEN converted_7d THEN 1 ELSE 0 END) AS conversions, ROUND(AVG(CASE WHEN converted_7d THEN 100.0 ELSE 0.0 END), 1) AS conversion_rate_pct, ROUND(AVG(spend_7d_idr), 0) AS mean_converter_spend, ROUND(PERCENTILE_CONT(0.5) WITHIN GROUP (ORDER BY spend_7d_idr)::NUMERIC, 0) AS median_converter_spend FROM ab_experiments WHERE experiment_name = 'one_page_checkout' GROUP BY variant ORDER BY variant ASC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Use PostgreSQL\'s ordered-set aggregate `PERCENTILE_CONT(0.5) WITHIN GROUP (ORDER BY spend_7d_idr)`.',
                            'Cast its result `::NUMERIC` inside `ROUND(..., 0) AS median_converter_spend`.',
                            "Run `SELECT variant, COUNT(*) AS total_users, SUM(CASE WHEN converted_7d THEN 1 ELSE 0 END) AS conversions, ROUND(AVG(CASE WHEN converted_7d THEN 100.0 ELSE 0.0 END), 1) AS conversion_rate_pct, ROUND(AVG(spend_7d_idr), 0) AS mean_converter_spend, ROUND(PERCENTILE_CONT(0.5) WITHIN GROUP (ORDER BY spend_7d_idr)::NUMERIC, 0) AS median_converter_spend FROM ab_experiments WHERE experiment_name = 'one_page_checkout' GROUP BY variant ORDER BY variant ASC;`",
                        ],
                        'id' => [
                            'Pakai agregat terurut `PERCENTILE_CONT(0.5) WITHIN GROUP (ORDER BY spend_7d_idr)`.',
                            'Cast hasilnya `::NUMERIC` di dalam `ROUND(..., 0) AS median_converter_spend`.',
                            "Jalankan `SELECT variant, COUNT(*) AS total_users, SUM(CASE WHEN converted_7d THEN 1 ELSE 0 END) AS conversions, ROUND(AVG(CASE WHEN converted_7d THEN 100.0 ELSE 0.0 END), 1) AS conversion_rate_pct, ROUND(AVG(spend_7d_idr), 0) AS mean_converter_spend, ROUND(PERCENTILE_CONT(0.5) WITHIN GROUP (ORDER BY spend_7d_idr)::NUMERIC, 0) AS median_converter_spend FROM ab_experiments WHERE experiment_name = 'one_page_checkout' GROUP BY variant ORDER BY variant ASC;`",
                        ],
                    ],
                    'xp_reward' => 65,
                ],
                [
                    'prompt' => [
                        'en' => "Task 2 (Applied — Capstone): Build a `user_metrics` CTE for every user in `users u` (`LEFT JOIN orders o ON o.user_id = u.id AND o.status = 'paid'` and `LEFT JOIN order_items oi ON oi.order_id = o.id`) producing `user_id`, `INITCAP(BTRIM(u.city)) AS clean_city`, `CASE WHEN u.segment = 'Enterprise' THEN 1 ELSE 0 END AS is_enterprise`, `COUNT(DISTINCT o.id) AS paid_order_count`, and `COALESCE(SUM(oi.line_total_idr), 0) AS total_spend_idr`. In the outer query, return all five columns plus `ROUND(((total_spend_idr - AVG(total_spend_idr) OVER ()) / NULLIF(STDDEV_SAMP(total_spend_idr) OVER (), 0))::NUMERIC, 2) AS spend_z_score`, ordered by `total_spend_idr DESC, user_id ASC`.",
                        'id' => "Tugas 2 (Terapan — Kapston): Bangun CTE `user_metrics` untuk semua pengguna di `users u` (`LEFT JOIN orders o ON o.user_id = u.id AND o.status = 'paid'` dan `LEFT JOIN order_items oi ON oi.order_id = o.id`) berisi `user_id`, `INITCAP(BTRIM(u.city)) AS clean_city`, `CASE WHEN u.segment = 'Enterprise' THEN 1 ELSE 0 END AS is_enterprise`, `COUNT(DISTINCT o.id) AS paid_order_count`, serta `COALESCE(SUM(oi.line_total_idr), 0) AS total_spend_idr`. Pada kueri luar, tampilkan kelima kolom tersebut plus `ROUND(((total_spend_idr - AVG(total_spend_idr) OVER ()) / NULLIF(STDDEV_SAMP(total_spend_idr) OVER (), 0))::NUMERIC, 2) AS spend_z_score`, urutkan `total_spend_idr DESC, user_id ASC`.",
                    ],
                    'starter_sql' => "WITH user_metrics AS (\n    SELECT\n        u.id AS user_id,\n        INITCAP(BTRIM(u.city)) AS clean_city,\n        CASE WHEN u.segment = 'Enterprise' THEN 1 ELSE 0 END AS is_enterprise,\n        COUNT(DISTINCT o.id) AS paid_order_count,\n        COALESCE(SUM(oi.line_total_idr), 0) AS total_spend_idr\n    FROM users u\n    LEFT JOIN orders o ON o.user_id = u.id AND o.status = 'paid'\n    LEFT JOIN order_items oi ON oi.order_id = o.id\n    GROUP BY u.id, INITCAP(BTRIM(u.city)), u.segment\n)\nSELECT\n    user_id,\n    clean_city,\n    is_enterprise,\n    paid_order_count,\n    total_spend_idr,\n    ___ AS spend_z_score\nFROM user_metrics\nORDER BY total_spend_idr DESC, user_id ASC;",
                    'reference_solution_sql' => "WITH user_metrics AS (SELECT u.id AS user_id, INITCAP(BTRIM(u.city)) AS clean_city, CASE WHEN u.segment = 'Enterprise' THEN 1 ELSE 0 END AS is_enterprise, COUNT(DISTINCT o.id) AS paid_order_count, COALESCE(SUM(oi.line_total_idr), 0) AS total_spend_idr FROM users u LEFT JOIN orders o ON o.user_id = u.id AND o.status = 'paid' LEFT JOIN order_items oi ON oi.order_id = o.id GROUP BY u.id, INITCAP(BTRIM(u.city)), u.segment) SELECT user_id, clean_city, is_enterprise, paid_order_count, total_spend_idr, ROUND(((total_spend_idr - AVG(total_spend_idr) OVER ()) / NULLIF(STDDEV_SAMP(total_spend_idr) OVER (), 0))::NUMERIC, 2) AS spend_z_score FROM user_metrics ORDER BY total_spend_idr DESC, user_id ASC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Compute the mean using `AVG(total_spend_idr) OVER ()` and sample std dev using `STDDEV_SAMP(total_spend_idr) OVER ()`.',
                            'Guard division with `NULLIF(..., 0)` and cast to `::NUMERIC` inside `ROUND(..., 2)`.',
                            "Run `WITH user_metrics AS (SELECT u.id AS user_id, INITCAP(BTRIM(u.city)) AS clean_city, CASE WHEN u.segment = 'Enterprise' THEN 1 ELSE 0 END AS is_enterprise, COUNT(DISTINCT o.id) AS paid_order_count, COALESCE(SUM(oi.line_total_idr), 0) AS total_spend_idr FROM users u LEFT JOIN orders o ON o.user_id = u.id AND o.status = 'paid' LEFT JOIN order_items oi ON oi.order_id = o.id GROUP BY u.id, INITCAP(BTRIM(u.city)), u.segment) SELECT user_id, clean_city, is_enterprise, paid_order_count, total_spend_idr, ROUND(((total_spend_idr - AVG(total_spend_idr) OVER ()) / NULLIF(STDDEV_SAMP(total_spend_idr) OVER (), 0))::NUMERIC, 2) AS spend_z_score FROM user_metrics ORDER BY total_spend_idr DESC, user_id ASC;`",
                        ],
                        'id' => [
                            'Hitung rata-rata dengan `AVG(total_spend_idr) OVER ()` dan simpangan baku sampel dengan `STDDEV_SAMP(total_spend_idr) OVER ()`.',
                            'Lindungi pembagian memakai `NULLIF(..., 0)` lalu cast `::NUMERIC` di dalam `ROUND(..., 2)`.',
                            "Jalankan `WITH user_metrics AS (SELECT u.id AS user_id, INITCAP(BTRIM(u.city)) AS clean_city, CASE WHEN u.segment = 'Enterprise' THEN 1 ELSE 0 END AS is_enterprise, COUNT(DISTINCT o.id) AS paid_order_count, COALESCE(SUM(oi.line_total_idr), 0) AS total_spend_idr FROM users u LEFT JOIN orders o ON o.user_id = u.id AND o.status = 'paid' LEFT JOIN order_items oi ON oi.order_id = o.id GROUP BY u.id, INITCAP(BTRIM(u.city)), u.segment) SELECT user_id, clean_city, is_enterprise, paid_order_count, total_spend_idr, ROUND(((total_spend_idr - AVG(total_spend_idr) OVER ()) / NULLIF(STDDEV_SAMP(total_spend_idr) OVER (), 0))::NUMERIC, 2) AS spend_z_score FROM user_metrics ORDER BY total_spend_idr DESC, user_id ASC;`",
                        ],
                    ],
                    'xp_reward' => 75,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'Why should an A/B test report `PERCENTILE_CONT(0.5)` median alongside `AVG()` for spend metrics?',
                        'id' => 'Mengapa laporan A/B test sebaiknya menyertakan median `PERCENTILE_CONT(0.5)` di samping `AVG()` untuk metrik belanja?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Extreme high-spending outliers heavily pull up the mean (`AVG`), whereas the median reveals typical converter behavior',
                            '`PERCENTILE_CONT` ignores `WHERE` filters',
                            '`AVG()` cannot handle integers',
                            'Medians require `GROUP BY NULL`',
                        ],
                        'id' => [
                            'Outlier belanja bernilai ekstrem menarik naik nilai rata-rata (`AVG`), sedangkan median menunjukkan perilaku pembeli lazim',
                            '`PERCENTILE_CONT` mengabaikan `WHERE`',
                            '`AVG()` tidak bisa memproses integer',
                            'Median butuh `GROUP BY NULL`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Spend distributions are heavily right-skewed, so checking both mean and median prevents single-whale bias.',
                        'id' => 'Distribusi belanja umumnya miring ke kanan sehingga median menjaga analisis dari bias satu pelanggan ekstrem.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'What does a `spend_z_score` of `+2.5` indicate about a customer?',
                        'id' => 'Apa arti `spend_z_score` sebesar `+2.5` pada seorang pelanggan?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Their total spend is 2.5 standard deviations above the mean across all customers',
                            'They placed 2.5 orders',
                            'Their city failed normalization',
                            'They are below the median',
                        ],
                        'id' => [
                            'Total belanjanya berada 2,5 simpangan baku di atas rata-rata seluruh pelanggan',
                            'Ia memesan 2,5 kali',
                            'Namanya gagal dinormalisasi',
                            'Belanjanya di bawah median',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'A z-score measures how many sample standard deviations an observation lies from the mean.',
                        'id' => 'Z-score mengukur jarak observasi terhadap rata-rata dalam satuan simpangan baku sampel.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why aggregate `user_metrics` in a CTE before computing `spend_z_score` with `OVER ()`?',
                        'id' => 'Mengapa `user_metrics` diagregasi lebih dulu dalam CTE sebelum menghitung `spend_z_score` memakai `OVER ()`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Because computing clean per-user totals first avoids nesting `SUM()` aggregates inside window calls and guarantees 1 row per user',
                            'Because PostgreSQL bans CTEs with `LEFT JOIN`',
                            'Because `STDDEV_SAMP` only reads CTEs',
                            'To drop `Enterprise` users automatically',
                        ],
                        'id' => [
                            'Karena mengagregasi total bersih per pengguna lebih dulu mencegah penumpukan agregat di dalam fungsi window dan menjamin tepat 1 baris per pengguna',
                            'Karena PostgreSQL melarang `LEFT JOIN` tanpa CTE',
                            'Karena `STDDEV_SAMP` hanya bisa membaca CTE',
                            'Untuk membuang segmen `Enterprise`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Staging per-user aggregates in a CTE keeps SQL feature engineering readable, modular, and free of fan-out bugs.',
                        'id' => 'Menyiapkan agregat per pengguna di dalam CTE membuat rekayasa fitur SQL rapi, modular, dan bebas bug duplikasi.',
                    ],
                ],
            ],
        ];
    }
}
