<?php

declare(strict_types=1);

namespace Database\Seeders\Levels;

use App\Enums\ExerciseCheckType;

class Level3AggregationCurriculum
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function modules(): array
    {
        return [
            [
                'slug' => 'core-aggregations',
                'order_index' => 1,
                'title' => [
                    'en' => 'Aggregates, Conditional Logic & Pivots',
                    'id' => 'Agregasi, Logika Kondisional & Pivot',
                ],
                'description' => [
                    'en' => 'Summarize metrics with COUNT/SUM/AVG/MIN/MAX, categorize outputs with CASE WHEN & COALESCE, and build single-pass FILTER scorecards.',
                    'id' => 'Ringkas metrik memakai COUNT/SUM/AVG/MIN/MAX, buat kategori dengan CASE WHEN & COALESCE, serta susun scorecard FILTER satu lintasan.',
                ],
                'lessons' => [
                    self::lesson31AggregateFunctionsAndNulls(),
                    self::lesson32ConditionalLogicCaseCoalesce(),
                    self::lesson33ConditionalAggregationPivots(),
                ],
            ],
            [
                'slug' => 'grouping-and-having',
                'order_index' => 2,
                'title' => [
                    'en' => 'GROUP BY, HAVING & Executive ROLLUPs',
                    'id' => 'GROUP BY, HAVING & Subtotal ROLLUP',
                ],
                'description' => [
                    'en' => 'Bucket rows into group summaries, filter finished buckets with HAVING vs WHERE, and generate subtotals with ROLLUP and GROUPING SETS.',
                    'id' => 'Kelompokkan baris menjadi ringkasan, saring kelompok dengan HAVING vs WHERE, serta buat subtotal dengan ROLLUP dan GROUPING SETS.',
                ],
                'lessons' => [
                    self::lesson34GroupByFundamentals(),
                    self::lesson35FilteringGroupsWithHaving(),
                    self::lesson36GroupingSetsAndRollups(),
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson31AggregateFunctionsAndNulls(): array
    {
        return [
            'slug' => 'aggregate-functions-and-nulls',
            'order_index' => 1,
            'xp_reward' => 75,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Aggregate Functions', 'url' => 'https://www.postgresql.org/docs/current/functions-aggregate.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Summarizing Data: COUNT, SUM, AVG, MIN, MAX & NULLs',
                    'objectives_json' => [
                        'Summarize tables into KPIs using COUNT, SUM, AVG, MIN, and MAX.',
                        'Distinguish COUNT(*), COUNT(column), and COUNT(DISTINCT column).',
                        'Format aggregate averages cleanly with ROUND(AVG(...), 0).',
                    ],
                    'analogy_md' => "Imagine walking into a café office and asking for the **daily summary card** instead of reading all 200 receipts: *\"How many drinks do we sell, what is our average price, and what is the priciest item?\"* Aggregate functions compress many input rows into one summary row.\n\nWatch out for the #1 trap with **`NULL`**: **`COUNT(*)` counts every row**, whereas **`COUNT(membership_tier)` skips rows where `membership_tier` is `NULL`**! Similarly, `AVG(col)` averages only non-NULL values (never treating `NULL` as zero).",
                    'technical_md' => "| Expression | What It Counts / Computes | NULL Handling |\n| :--- | :--- | :--- |\n| `COUNT(*)` | Total number of rows | Includes rows with `NULL`s |\n| `COUNT(col)` | Rows where `col` is not `NULL` | Skips `NULL`s |\n| `COUNT(DISTINCT col)` | Distinct non-NULL values | Skips `NULL`s |\n| `SUM`, `AVG`, `MIN`, `MAX` | Totals, means, bounds | Ignores `NULL`s |\n\n```sql\nSELECT\n    COUNT(*) AS total_items,\n    ROUND(AVG(price_idr), 0) AS avg_price,\n    MIN(price_idr) AS min_price,\n    MAX(price_idr) AS max_price\nFROM menu_items;\n```",
                    'examples_json' => [
                        ['title' => 'Menu pricing KPI summary', 'sql' => 'SELECT COUNT(*) AS total_items, ROUND(AVG(price_idr), 0) AS avg_price, MIN(price_idr) AS min_price, MAX(price_idr) AS max_price FROM menu_items;'],
                        ['title' => 'Compare COUNT(*) vs COUNT(col) vs COUNT(DISTINCT col)', 'sql' => 'SELECT COUNT(*) AS total_customers, COUNT(membership_tier) AS tiered_customers, COUNT(DISTINCT city) AS unique_cities FROM customers;'],
                        ['title' => 'Sum total seating capacity across all branches', 'sql' => 'SELECT COUNT(*) AS branch_count, SUM(seating_capacity) AS total_seats FROM branches;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Using COUNT(nullable_col) when wanting total row count',
                            'wrong' => 'SELECT COUNT(membership_tier) AS total_customers FROM customers;',
                            'right' => 'SELECT COUNT(*) AS total_customers FROM customers;',
                            'note' => '`COUNT(membership_tier)` silently skips customers whose tier is `NULL`!',
                        ],
                        [
                            'title' => 'Mixing a non-aggregated column with an aggregate without GROUP BY',
                            'wrong' => 'SELECT name, MAX(price_idr) FROM menu_items;',
                            'right' => 'SELECT MAX(price_idr) AS highest_price FROM menu_items;',
                            'note' => 'Without `GROUP BY`, PostgreSQL cannot combine a per-row column (`name`) with a table-wide aggregate (`MAX`).',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Meringkas Data: COUNT, SUM, AVG, MIN, MAX & Pengaruh NULL',
                    'objectives_json' => [
                        'Meringkas tabel menjadi metrik KPI memakai COUNT, SUM, AVG, MIN, dan MAX.',
                        'Membedakan COUNT(*), COUNT(kolom), dan COUNT(DISTINCT kolom).',
                        'Memformat rata-rata agregasi secara rapi dengan ROUND(AVG(...), 0).',
                    ],
                    'analogy_md' => "Bayangkan masuk ke kantor manajemen kafe dan meminta **kartu ringkasan harian** daripada membaca 200 struk satu per satu: *\"Ada berapa menu, berapa harga rata-rata, dan berapa harga termahal?\"* Fungsi agregasi memadatkan banyak baris menjadi satu baris ringkasan.\n\nWaspadai jebakan #1 terkait **`NULL`**: **`COUNT(*)` menghitung semua baris**, sedangkan **`COUNT(membership_tier)` melewati baris yang bernilai `NULL`**! Begitu pula `AVG(kolom)` hanya membagi dengan jumlah baris non-NULL.",
                    'technical_md' => "| Ekspresi | Yang Dihitung | Perlakuan terhadap NULL |\n| :--- | :--- | :--- |\n| `COUNT(*)` | Jumlah seluruh baris | Baris dengan `NULL` tetap dihitung |\n| `COUNT(col)` | Jumlah baris dengan `col` non-NULL | Melewati `NULL` |\n| `COUNT(DISTINCT col)` | Jumlah nilai unik non-NULL | Melewati `NULL` |\n| `SUM`, `AVG`, `MIN`, `MAX` | Total, rata-rata, min, maks | Mengabaikan `NULL` |\n\n```sql\nSELECT\n    COUNT(*) AS total_items,\n    ROUND(AVG(price_idr), 0) AS avg_price,\n    MIN(price_idr) AS min_price,\n    MAX(price_idr) AS max_price\nFROM menu_items;\n```",
                    'examples_json' => [
                        ['title' => 'Ringkasan KPI harga menu', 'sql' => 'SELECT COUNT(*) AS total_items, ROUND(AVG(price_idr), 0) AS avg_price, MIN(price_idr) AS min_price, MAX(price_idr) AS max_price FROM menu_items;'],
                        ['title' => 'Bandingkan COUNT(*) vs COUNT(col) vs COUNT(DISTINCT col)', 'sql' => 'SELECT COUNT(*) AS total_customers, COUNT(membership_tier) AS tiered_customers, COUNT(DISTINCT city) AS unique_cities FROM customers;'],
                        ['title' => 'Hitung total kapasitas kursi seluruh cabang', 'sql' => 'SELECT COUNT(*) AS branch_count, SUM(seating_capacity) AS total_seats FROM branches;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Memakai COUNT(kolom_nullable) saat ingin menghitung semua baris',
                            'wrong' => 'SELECT COUNT(membership_tier) AS total_customers FROM customers;',
                            'right' => 'SELECT COUNT(*) AS total_customers FROM customers;',
                            'note' => '`COUNT(membership_tier)` diam-diam melewati pelanggan yang tier-nya `NULL`!',
                        ],
                        [
                            'title' => 'Mencampur kolom biasa dengan fungsi agregasi tanpa GROUP BY',
                            'wrong' => 'SELECT name, MAX(price_idr) FROM menu_items;',
                            'right' => 'SELECT MAX(price_idr) AS highest_price FROM menu_items;',
                            'note' => 'Tanpa `GROUP BY`, PostgreSQL menolak mencampur kolom baris (`name`) dengan agregat seluruh tabel (`MAX`).',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => 'Task 1 (Guided): From `customers`, return `COUNT(*) AS total_customers`, `COUNT(membership_tier) AS tiered_customers`, and `COUNT(DISTINCT city) AS unique_cities`.',
                        'id' => 'Tugas 1 (Terbimbing): Dari `customers`, tampilkan `COUNT(*) AS total_customers`, `COUNT(membership_tier) AS tiered_customers`, dan `COUNT(DISTINCT city) AS unique_cities`.',
                    ],
                    'starter_sql' => "SELECT \nFROM customers;",
                    'reference_solution_sql' => 'SELECT COUNT(*) AS total_customers, COUNT(membership_tier) AS tiered_customers, COUNT(DISTINCT city) AS unique_cities FROM customers;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Use `COUNT(*)` for all rows and `COUNT(membership_tier)` for non-NULL tiers.',
                            'Use `COUNT(DISTINCT city)` for distinct cities.',
                            'Run `SELECT COUNT(*) AS total_customers, COUNT(membership_tier) AS tiered_customers, COUNT(DISTINCT city) AS unique_cities FROM customers;`',
                        ],
                        'id' => [
                            'Pakai `COUNT(*)` untuk semua baris dan `COUNT(membership_tier)` untuk yang tidak NULL.',
                            'Pakai `COUNT(DISTINCT city)` untuk jumlah kota unik.',
                            'Jalankan `SELECT COUNT(*) AS total_customers, COUNT(membership_tier) AS tiered_customers, COUNT(DISTINCT city) AS unique_cities FROM customers;`',
                        ],
                    ],
                    'xp_reward' => 35,
                ],
                [
                    'prompt' => [
                        'en' => 'Task 2 (Applied): For **available** (`is_available = TRUE`) items in `menu_items`, return `COUNT(*) AS available_count`, `ROUND(AVG(price_idr), 0) AS avg_price`, `MIN(price_idr) AS cheapest`, and `MAX(price_idr) AS priciest`.',
                        'id' => 'Tugas 2 (Terapan): Untuk item yang tersedia (`is_available = TRUE`) di `menu_items`, tampilkan `COUNT(*) AS available_count`, `ROUND(AVG(price_idr), 0) AS avg_price`, `MIN(price_idr) AS cheapest`, dan `MAX(price_idr) AS priciest`.',
                    ],
                    'starter_sql' => "SELECT \nFROM menu_items\nWHERE is_available = TRUE;",
                    'reference_solution_sql' => 'SELECT COUNT(*) AS available_count, ROUND(AVG(price_idr), 0) AS avg_price, MIN(price_idr) AS cheapest, MAX(price_idr) AS priciest FROM menu_items WHERE is_available = TRUE;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Round `AVG(price_idr)` to 0 decimal places with `ROUND(AVG(price_idr), 0)`.',
                            'Match all four aliases: `available_count`, `avg_price`, `cheapest`, `priciest`.',
                            'Run `SELECT COUNT(*) AS available_count, ROUND(AVG(price_idr), 0) AS avg_price, MIN(price_idr) AS cheapest, MAX(price_idr) AS priciest FROM menu_items WHERE is_available = TRUE;`',
                        ],
                        'id' => [
                            'Bulatkan rata-rata ke 0 desimal memakai `ROUND(AVG(price_idr), 0)`.',
                            'Pastikan keempat alias cocok: `available_count`, `avg_price`, `cheapest`, `priciest`.',
                            'Jalankan `SELECT COUNT(*) AS available_count, ROUND(AVG(price_idr), 0) AS avg_price, MIN(price_idr) AS cheapest, MAX(price_idr) AS priciest FROM menu_items WHERE is_available = TRUE;`',
                        ],
                    ],
                    'xp_reward' => 45,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'If `customers` has 14 rows and 4 have `membership_tier IS NULL`, what does `COUNT(membership_tier)` return?',
                        'id' => 'Jika `customers` berisi 14 baris dan 4 baris memiliki `membership_tier IS NULL`, berapa hasil `COUNT(membership_tier)`?',
                    ],
                    'options_json' => [
                        'en' => ['14', '10', '4', 'NULL'],
                        'id' => ['14', '10', '4', 'NULL'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => '`COUNT(column)` counts only non-NULL values (`14 - 4 = 10`).',
                        'id' => '`COUNT(kolom)` hanya menghitung baris non-NULL (`14 - 4 = 10`).',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'How do `SUM()` and `AVG()` treat `NULL` values?',
                        'id' => 'Bagaimana `SUM()` dan `AVG()` memperlakukan nilai `NULL`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'They ignore `NULL`s completely instead of treating them as 0',
                            'They throw a division error',
                            'They treat `NULL` as 0 in `AVG()`',
                            'They return `NULL` if even one row is `NULL`',
                        ],
                        'id' => [
                            'Mengabaikan `NULL` sepenuhnya dan tidak menganggapnya sebagai 0',
                            'Melempar error pembagian',
                            'Menganggap `NULL` sebagai 0 di `AVG()`',
                            'Mengembalikan `NULL` jika ada satu baris `NULL`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Standard SQL aggregates skip `NULL` values so missing observations do not skew averages.',
                        'id' => 'Agregasi SQL mengabaikan `NULL` agar nilai kosong tidak mendistorsi rata-rata.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'What does `COUNT(DISTINCT city)` compute?',
                        'id' => 'Apa yang dihitung oleh `COUNT(DISTINCT city)`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'The number of unique non-NULL city names',
                            'All rows in the table',
                            'The longest city name',
                            'Only cities starting with A',
                        ],
                        'id' => [
                            'Jumlah nama kota unik yang tidak bernilai NULL',
                            'Seluruh baris di tabel',
                            'Nama kota terpanjang',
                            'Hanya kota berawalan A',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`COUNT(DISTINCT col)` collapses duplicates before counting non-NULL items.',
                        'id' => '`COUNT(DISTINCT col)` menyaring duplikat lebih dulu sebelum menghitung nilai non-NULL.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson32ConditionalLogicCaseCoalesce(): array
    {
        return [
            'slug' => 'conditional-logic-case-coalesce',
            'order_index' => 2,
            'xp_reward' => 75,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Conditional Expressions (CASE, COALESCE, NULLIF)', 'url' => 'https://www.postgresql.org/docs/current/functions-conditional.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Conditional Logic: CASE WHEN, COALESCE & NULLIF',
                    'objectives_json' => [
                        'Classify continuous values into clean business buckets using CASE WHEN ... END.',
                        'Replace NULL values gracefully using COALESCE(val, fallback).',
                        'Prevent zero-division crashes in ratios using NULLIF(denominator, 0).',
                    ],
                    'analogy_md' => "**`CASE WHEN`** is SQL's `if / else if / else` expression inside a column—turning raw numbers like `28000` into clear labels like `'Premium'` or `'Everyday'`.\n\nMeanwhile, **`COALESCE`** is a safety net (*\"use `membership_tier`, or `'Standard'` if `NULL`\"*), and **`NULLIF(x, 0)`** is a circuit breaker against division-by-zero errors: if `x` equals `0`, `NULLIF` returns `NULL`, so `total / NULLIF(x, 0)` returns `NULL` instead of crashing your entire dashboard!",
                    'technical_md' => "```sql\n-- 1. Bucket menu prices with CASE WHEN (top-to-bottom short-circuit)\nSELECT\n    name,\n    price_idr,\n    CASE\n        WHEN price_idr >= 30000 THEN 'Premium'\n        WHEN price_idr >= 22000 THEN 'Regular'\n        ELSE 'Value'\n    END AS price_tier\nFROM menu_items;\n\n-- 2. Replace NULLs with COALESCE and prevent / 0 with NULLIF\nSELECT name, COALESCE(membership_tier, 'Standard') AS tier_label FROM customers;\n```\n\n| Function | Purpose | Example |\n| :--- | :--- | :--- |\n| `CASE WHEN ... END` | Multi-branch conditional labeling | `CASE WHEN price_idr >= 30000 THEN 'Premium' ELSE 'Regular' END` |\n| `COALESCE(a, b, ...)` | First non-NULL value from left | `COALESCE(membership_tier, 'Standard')` |\n| `NULLIF(a, b)` | Returns `NULL` if `a = b`, else `a` | `amount / NULLIF(qty, 0)` |",
                    'examples_json' => [
                        ['title' => 'Classify menu items into 3 price tiers', 'sql' => "SELECT name, price_idr, CASE WHEN price_idr >= 30000 THEN 'Premium' WHEN price_idr >= 22000 THEN 'Regular' ELSE 'Value' END AS price_tier FROM menu_items ORDER BY price_idr DESC;"],
                        ['title' => 'Fill NULL membership tiers with COALESCE', 'sql' => "SELECT id, name, COALESCE(membership_tier, 'Standard') AS tier_label FROM customers ORDER BY id;"],
                        ['title' => 'Guard division with NULLIF against 0', 'sql' => 'SELECT 100 / NULLIF(0, 0) AS safe_ratio, COALESCE(100 / NULLIF(0, 0), 0) AS zero_fallback;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Forgetting END before AS in a CASE expression',
                            'wrong' => "SELECT name, CASE WHEN price_idr >= 28000 THEN 'High' ELSE 'Normal' AS tier FROM menu_items;",
                            'right' => "SELECT name, CASE WHEN price_idr >= 28000 THEN 'High' ELSE 'Normal' END AS tier FROM menu_items;",
                            'note' => 'Every `CASE` block must close with `END` before its `AS alias`.',
                        ],
                        [
                            'title' => 'Ordering overlapping CASE WHEN branches narrowest-last',
                            'wrong' => "SELECT name, price_idr, CASE WHEN price_idr >= 20000 THEN 'Regular' WHEN price_idr >= 30000 THEN 'Premium' ELSE 'Value' END AS tier FROM menu_items;",
                            'right' => "SELECT name, price_idr, CASE WHEN price_idr >= 30000 THEN 'Premium' WHEN price_idr >= 20000 THEN 'Regular' ELSE 'Value' END AS tier FROM menu_items;",
                            'note' => '`CASE` stops at the **first** matching `WHEN` branch, so put stricter thresholds (`>= 30000`) first!',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Logika Kondisional: CASE WHEN, COALESCE & NULLIF',
                    'objectives_json' => [
                        'Mengelompokkan angka ke dalam label bisnis memakai CASE WHEN ... END.',
                        'Mengganti nilai NULL secara rapi menggunakan COALESCE(nilai, cadangan).',
                        'Mencegah error pembagian nol dalam rasio memakai NULLIF(penyebut, 0).',
                    ],
                    'analogy_md' => "**`CASE WHEN`** adalah logika `if / else if / else` di dalam kolom SQL—mengubah angka seperti `28000` menjadi kategori `'Premium'` atau `'Regular'`.\n\nSementara itu, **`COALESCE`** berperan sebagai jaring pengaman (*\"pakai `membership_tier`, atau `'Standard'` jika `NULL`\"*), dan **`NULLIF(x, 0)`** adalah sekring pelindung terhadap pembagian nol: jika `x = 0`, `NULLIF` mengembalikan `NULL` sehingga laporan tidak crash!",
                    'technical_md' => "```sql\n-- 1. Kelompokkan harga menu dengan CASE WHEN (berhenti pada syarat pertama yang cocok)\nSELECT\n    name,\n    price_idr,\n    CASE\n        WHEN price_idr >= 30000 THEN 'Premium'\n        WHEN price_idr >= 22000 THEN 'Regular'\n        ELSE 'Value'\n    END AS price_tier\nFROM menu_items;\n\n-- 2. Ganti NULL dengan COALESCE dan cegah / 0 dengan NULLIF\nSELECT name, COALESCE(membership_tier, 'Standard') AS tier_label FROM customers;\n```\n\n| Fungsi | Kegunaan | Contoh |\n| :--- | :--- | :--- |\n| `CASE WHEN ... END` | Pelabelan bercabang multi-kondisi | `CASE WHEN price_idr >= 30000 THEN 'Premium' ELSE 'Regular' END` |\n| `COALESCE(a, b, ...)` | Nilai non-NULL pertama dari kiri | `COALESCE(membership_tier, 'Standard')` |\n| `NULLIF(a, b)` | Mengembalikan `NULL` jika `a = b`, selain itu `a` | `amount / NULLIF(qty, 0)` |",
                    'examples_json' => [
                        ['title' => 'Klasifikasikan menu ke 3 tingkatan harga', 'sql' => "SELECT name, price_idr, CASE WHEN price_idr >= 30000 THEN 'Premium' WHEN price_idr >= 22000 THEN 'Regular' ELSE 'Value' END AS price_tier FROM menu_items ORDER BY price_idr DESC;"],
                        ['title' => 'Isi membership_tier NULL dengan COALESCE', 'sql' => "SELECT id, name, COALESCE(membership_tier, 'Standard') AS tier_label FROM customers ORDER BY id;"],
                        ['title' => 'Amankan pembagian terhadap angka nol dengan NULLIF', 'sql' => 'SELECT 100 / NULLIF(0, 0) AS safe_ratio, COALESCE(100 / NULLIF(0, 0), 0) AS zero_fallback;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Lupa menutup CASE dengan END sebelum AS',
                            'wrong' => "SELECT name, CASE WHEN price_idr >= 28000 THEN 'High' ELSE 'Normal' AS tier FROM menu_items;",
                            'right' => "SELECT name, CASE WHEN price_idr >= 28000 THEN 'High' ELSE 'Normal' END AS tier FROM menu_items;",
                            'note' => 'Setiap blok `CASE` wajib ditutup dengan `END` sebelum alias `AS`.',
                        ],
                        [
                            'title' => 'Urutan cabang CASE WHEN terbalik',
                            'wrong' => "SELECT name, price_idr, CASE WHEN price_idr >= 20000 THEN 'Regular' WHEN price_idr >= 30000 THEN 'Premium' ELSE 'Value' END AS tier FROM menu_items;",
                            'right' => "SELECT name, price_idr, CASE WHEN price_idr >= 30000 THEN 'Premium' WHEN price_idr >= 20000 THEN 'Regular' ELSE 'Value' END AS tier FROM menu_items;",
                            'note' => '`CASE` berhenti di cabang `WHEN` **pertama** yang bernilai benar, jadi taruh batas paling ketat (`>= 30000`) paling atas!',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => "Task 1 (Guided): Select `name` and `COALESCE(membership_tier, 'Standard') AS tier_label` from `customers`, ordered by `id ASC`.",
                        'id' => "Tugas 1 (Terbimbing): Pilih `name` dan `COALESCE(membership_tier, 'Standard') AS tier_label` dari `customers`, urutkan `id ASC`.",
                    ],
                    'starter_sql' => "SELECT name, \nFROM customers\nORDER BY id ASC;",
                    'reference_solution_sql' => "SELECT name, COALESCE(membership_tier, 'Standard') AS tier_label FROM customers ORDER BY id ASC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            "Pass `membership_tier` first and `'Standard'` second into `COALESCE(...)`.",
                            'Alias the column `AS tier_label`.',
                            "Run `SELECT name, COALESCE(membership_tier, 'Standard') AS tier_label FROM customers ORDER BY id ASC;`",
                        ],
                        'id' => [
                            "Masukkan `membership_tier` lalu `'Standard'` ke dalam `COALESCE(...)`.",
                            'Beri alias `AS tier_label`.',
                            "Jalankan `SELECT name, COALESCE(membership_tier, 'Standard') AS tier_label FROM customers ORDER BY id ASC;`",
                        ],
                    ],
                    'xp_reward' => 30,
                ],
                [
                    'prompt' => [
                        'en' => "Task 2 (Applied): Select `name`, `price_idr`, and a `CASE` column aliased as `price_tier` from `menu_items` (`>= 30000` -> `'Premium'`, `>= 22000` -> `'Regular'`, else `'Value'`), ordered by `id ASC`.",
                        'id' => "Tugas 2 (Terapan): Pilih `name`, `price_idr`, dan kolom `CASE` beralias `price_tier` dari `menu_items` (`>= 30000` -> `'Premium'`, `>= 22000` -> `'Regular'`, selain itu `'Value'`), urut `id ASC`.",
                    ],
                    'starter_sql' => "SELECT name, price_idr,\n    CASE\n        \n    END AS price_tier\nFROM menu_items\nORDER BY id ASC;",
                    'reference_solution_sql' => "SELECT name, price_idr, CASE WHEN price_idr >= 30000 THEN 'Premium' WHEN price_idr >= 22000 THEN 'Regular' ELSE 'Value' END AS price_tier FROM menu_items ORDER BY id ASC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Check the highest threshold (`>= 30000`) first, then `>= 22000`, then `ELSE`.',
                            'Finish with `END AS price_tier` and `ORDER BY id ASC`.',
                            "Run `SELECT name, price_idr, CASE WHEN price_idr >= 30000 THEN 'Premium' WHEN price_idr >= 22000 THEN 'Regular' ELSE 'Value' END AS price_tier FROM menu_items ORDER BY id ASC;`",
                        ],
                        'id' => [
                            'Uji batas tertinggi (`>= 30000`) lebih dulu, lalu `>= 22000`, lalu `ELSE`.',
                            'Tutup dengan `END AS price_tier` dan `ORDER BY id ASC`.',
                            "Jalankan `SELECT name, price_idr, CASE WHEN price_idr >= 30000 THEN 'Premium' WHEN price_idr >= 22000 THEN 'Regular' ELSE 'Value' END AS price_tier FROM menu_items ORDER BY id ASC;`",
                        ],
                    ],
                    'xp_reward' => 45,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'What does `COALESCE(NULL, NULL, \'Guest\')` return?',
                        'id' => 'Apa hasil dari `COALESCE(NULL, NULL, \'Guest\')`?',
                    ],
                    'options_json' => [
                        'en' => ['NULL', "'Guest'", '0', 'Syntax error'],
                        'id' => ['NULL', "'Guest'", '0', 'Error sintaks'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => '`COALESCE` returns the first non-NULL expression evaluated from left to right.',
                        'id' => '`COALESCE` mengembalikan argumen pertama yang tidak bernilai NULL dari kiri ke kanan.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'How does `NULLIF(total_discount, 0)` help prevent division-by-zero errors?',
                        'id' => 'Bagaimana `NULLIF(total_discount, 0)` mencegah error pembagian nol?',
                    ],
                    'options_json' => [
                        'en' => [
                            'When `total_discount` is `0`, `NULLIF` returns `NULL`, so division yields `NULL` cleanly instead of crashing',
                            'It converts `0` into `1`',
                            'It deletes rows with `0`',
                            'It rounds the denominator up',
                        ],
                        'id' => [
                            'Saat `total_discount` bernilai `0`, `NULLIF` mengembalikan `NULL` sehingga pembagian menghasilkan `NULL` tanpa crash',
                            'Mengubah `0` menjadi `1`',
                            'Menghapus baris bernilai `0`',
                            'Membulatkan penyebut ke atas',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Dividing by `NULL` returns `NULL` safely in SQL, avoiding runtime division-by-zero exceptions.',
                        'id' => 'Membagi dengan `NULL` di SQL menghasilkan `NULL` secara aman tanpa error pembagian nol.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Which keyword closes a `CASE WHEN ... THEN ... ELSE ...` block?',
                        'id' => 'Kata kunci apa yang menutup blok `CASE WHEN ... THEN ... ELSE ...`?',
                    ],
                    'options_json' => [
                        'en' => ['STOP', 'END', 'CLOSE', 'DONE'],
                        'id' => ['STOP', 'END', 'CLOSE', 'DONE'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'Always close `CASE` expressions with `END`.',
                        'id' => 'Selalu tutup ekspresi `CASE` dengan kata kunci `END`.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson33ConditionalAggregationPivots(): array
    {
        return [
            'slug' => 'conditional-aggregation-pivots',
            'order_index' => 3,
            'xp_reward' => 80,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Aggregate FILTER Clause', 'url' => 'https://www.postgresql.org/docs/current/sql-expressions.html#SYNTAX-AGGREGATES'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Pivot Scorecards with FILTER (WHERE ...) & Conditional SUM',
                    'objectives_json' => [
                        'Create multi-metric executive scorecards in a single table scan using FILTER (WHERE ...).',
                        'Translate PostgreSQL FILTER syntax to portable CASE WHEN inside SUM/COUNT for MySQL/SQL Server.',
                        'Combine conditional counts and conditional sums cleanly.',
                    ],
                    'analogy_md' => "Suppose an executive asks for three numbers side by side on a single dashboard card: **Completed Orders**, **Cancelled Orders**, and **Refunded Orders**. If you put `WHERE status = 'completed'`, the other statuses disappear! Instead, PostgreSQL lets each aggregate count its own slice in **one single pass** using `COUNT(*) FILTER (WHERE ...)`—like three smart counters standing beside the same conveyor belt.",
                    'technical_md' => "PostgreSQL implements standard SQL's clean `FILTER` clause on any aggregate function:\n\n```sql\nSELECT\n    COUNT(*) AS total_orders,\n    COUNT(*) FILTER (WHERE status = 'completed') AS completed_orders,\n    COUNT(*) FILTER (WHERE status = 'cancelled') AS cancelled_orders,\n    COUNT(*) FILTER (WHERE status = 'refunded') AS refunded_orders\nFROM orders;\n```\n\n**Dialect Note:** PostgreSQL and SQLite 3.30+ support `FILTER (WHERE ...)` natively. In MySQL or SQL Server, write the equivalent conditional aggregate: `SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END)` or `COUNT(CASE WHEN status = 'completed' THEN 1 END)`.",
                    'examples_json' => [
                        ['title' => 'Single-row order status scorecard', 'sql' => "SELECT\n    COUNT(*) AS total_orders,\n    COUNT(*) FILTER (WHERE status = 'completed') AS completed_orders,\n    COUNT(*) FILTER (WHERE status = 'cancelled') AS cancelled_orders,\n    COUNT(*) FILTER (WHERE status = 'refunded') AS refunded_orders\nFROM orders;"],
                        ['title' => 'Category counts across menu_items', 'sql' => "SELECT\n    COUNT(*) FILTER (WHERE category = 'Coffee') AS coffee_items,\n    COUNT(*) FILTER (WHERE category = 'Pastry') AS pastry_items,\n    COUNT(*) FILTER (WHERE is_available = TRUE) AS available_items\nFROM menu_items;"],
                        ['title' => 'Portable CASE WHEN equivalent for MySQL/SQL Server', 'sql' => "SELECT\n    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) AS completed_orders,\n    SUM(CASE WHEN payment_method = 'QRIS' THEN 1 ELSE 0 END) AS qris_orders\nFROM orders;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Using ELSE 0 inside COUNT(CASE WHEN ...)',
                            'wrong' => "SELECT COUNT(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) AS completed_orders FROM orders;",
                            'right' => "SELECT COUNT(CASE WHEN status = 'completed' THEN 1 END) AS completed_orders FROM orders;",
                            'note' => '`COUNT()` counts `0` just like `1`! With `COUNT(CASE ...)`, omit `ELSE 0` so non-matching rows become `NULL` and are skipped.',
                        ],
                        [
                            'title' => 'Putting FILTER inside the COUNT parentheses',
                            'wrong' => "SELECT COUNT(* FILTER (WHERE status = 'completed')) FROM orders;",
                            'right' => "SELECT COUNT(*) FILTER (WHERE status = 'completed') FROM orders;",
                            'note' => '`FILTER (WHERE ...)` always sits *after* the aggregate function call, not inside `(...)`.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Scorecard Pivot dengan FILTER (WHERE ...) & Agregasi Kondisional',
                    'objectives_json' => [
                        'Menyusun scorecard banyak metrik dalam satu pembacaan tabel memakai FILTER (WHERE ...).',
                        'Menerjemahkan sintaks FILTER PostgreSQL ke pola portabel CASE WHEN untuk MySQL/SQL Server.',
                        'Menggabungkan hitungan dan penjumlahan kondisional secara rapi.',
                    ],
                    'analogy_md' => "Misalkan pimpinan meminta tiga angka berdampingan dalam satu baris kartu dasbor: **Pesanan Selesai**, **Pesanan Dibatalkan**, dan **Pesanan Refund**. Jika kamu menaruh `WHERE status = 'completed'`, dua status lainnya ikut terhapus! Dengan `COUNT(*) FILTER (WHERE ...)`, setiap kolom agregasi menghitung irisan datanya sendiri dalam **satu kali lintasan**.",
                    'technical_md' => "PostgreSQL mendukung klausa standar `FILTER` pada seluruh fungsi agregasi:\n\n```sql\nSELECT\n    COUNT(*) AS total_orders,\n    COUNT(*) FILTER (WHERE status = 'completed') AS completed_orders,\n    COUNT(*) FILTER (WHERE status = 'cancelled') AS cancelled_orders,\n    COUNT(*) FILTER (WHERE status = 'refunded') AS refunded_orders\nFROM orders;\n```\n\n**Catatan Dialek:** PostgreSQL dan SQLite 3.30+ mendukung `FILTER (WHERE ...)` secara langsung. Di MySQL atau SQL Server, gunakan pola setara: `SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END)` atau `COUNT(CASE WHEN status = 'completed' THEN 1 END)`.",
                    'examples_json' => [
                        ['title' => 'Scorecard status pesanan satu baris', 'sql' => "SELECT\n    COUNT(*) AS total_orders,\n    COUNT(*) FILTER (WHERE status = 'completed') AS completed_orders,\n    COUNT(*) FILTER (WHERE status = 'cancelled') AS cancelled_orders,\n    COUNT(*) FILTER (WHERE status = 'refunded') AS refunded_orders\nFROM orders;"],
                        ['title' => 'Hitung item per kategori di menu_items', 'sql' => "SELECT\n    COUNT(*) FILTER (WHERE category = 'Coffee') AS coffee_items,\n    COUNT(*) FILTER (WHERE category = 'Pastry') AS pastry_items,\n    COUNT(*) FILTER (WHERE is_available = TRUE) AS available_items\nFROM menu_items;"],
                        ['title' => 'Pola portabel CASE WHEN untuk MySQL/SQL Server', 'sql' => "SELECT\n    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) AS completed_orders,\n    SUM(CASE WHEN payment_method = 'QRIS' THEN 1 ELSE 0 END) AS qris_orders\nFROM orders;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Menulis ELSE 0 di dalam COUNT(CASE WHEN ...)',
                            'wrong' => "SELECT COUNT(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) AS completed_orders FROM orders;",
                            'right' => "SELECT COUNT(CASE WHEN status = 'completed' THEN 1 END) AS completed_orders FROM orders;",
                            'note' => '`COUNT()` tetap menghitung angka `0`! Saat memakai `COUNT(CASE ...)`, hapus `ELSE 0` agar baris lain menjadi `NULL` dan dilewati.',
                        ],
                        [
                            'title' => 'Menaruh FILTER di dalam tanda kurung COUNT',
                            'wrong' => "SELECT COUNT(* FILTER (WHERE status = 'completed')) FROM orders;",
                            'right' => "SELECT COUNT(*) FILTER (WHERE status = 'completed') FROM orders;",
                            'note' => '`FILTER (WHERE ...)` selalu diletakkan *setelah* kurung tutup fungsi agregasi.',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => "Task 1 (Guided): From `orders`, return `COUNT(*) AS total_orders`, `COUNT(*) FILTER (WHERE status = 'completed') AS completed_orders`, and `COUNT(*) FILTER (WHERE status = 'cancelled') AS cancelled_orders`.",
                        'id' => "Tugas 1 (Terbimbing): Dari `orders`, tampilkan `COUNT(*) AS total_orders`, `COUNT(*) FILTER (WHERE status = 'completed') AS completed_orders`, dan `COUNT(*) FILTER (WHERE status = 'cancelled') AS cancelled_orders`.",
                    ],
                    'starter_sql' => "SELECT\n    COUNT(*) AS total_orders,\n    \nFROM orders;",
                    'reference_solution_sql' => "SELECT COUNT(*) AS total_orders, COUNT(*) FILTER (WHERE status = 'completed') AS completed_orders, COUNT(*) FILTER (WHERE status = 'cancelled') AS cancelled_orders FROM orders;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Place `FILTER (WHERE ...)` right after `COUNT(*)`.',
                            'Include aliases `completed_orders` and `cancelled_orders`.',
                            "Run `SELECT COUNT(*) AS total_orders, COUNT(*) FILTER (WHERE status = 'completed') AS completed_orders, COUNT(*) FILTER (WHERE status = 'cancelled') AS cancelled_orders FROM orders;`",
                        ],
                        'id' => [
                            'Letakkan `FILTER (WHERE ...)` tepat setelah `COUNT(*)`.',
                            'Gunakan alias `completed_orders` dan `cancelled_orders`.',
                            "Jalankan `SELECT COUNT(*) AS total_orders, COUNT(*) FILTER (WHERE status = 'completed') AS completed_orders, COUNT(*) FILTER (WHERE status = 'cancelled') AS cancelled_orders FROM orders;`",
                        ],
                    ],
                    'xp_reward' => 35,
                ],
                [
                    'prompt' => [
                        'en' => "Task 2 (Applied): From `customers`, build a tier scorecard showing `COUNT(*) FILTER (WHERE membership_tier = 'Gold') AS gold_count`, `COUNT(*) FILTER (WHERE membership_tier = 'Silver') AS silver_count`, and `COUNT(*) FILTER (WHERE membership_tier IS NULL) AS standard_count`.",
                        'id' => "Tugas 2 (Terapan): Dari `customers`, buat scorecard tier berisi `COUNT(*) FILTER (WHERE membership_tier = 'Gold') AS gold_count`, `COUNT(*) FILTER (WHERE membership_tier = 'Silver') AS silver_count`, dan `COUNT(*) FILTER (WHERE membership_tier IS NULL) AS standard_count`.",
                    ],
                    'starter_sql' => "SELECT\n    \nFROM customers;",
                    'reference_solution_sql' => "SELECT COUNT(*) FILTER (WHERE membership_tier = 'Gold') AS gold_count, COUNT(*) FILTER (WHERE membership_tier = 'Silver') AS silver_count, COUNT(*) FILTER (WHERE membership_tier IS NULL) AS standard_count FROM customers;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Use `IS NULL` inside the third `FILTER (WHERE ...)` clause.',
                            'Match aliases `gold_count`, `silver_count`, and `standard_count`.',
                            "Run `SELECT COUNT(*) FILTER (WHERE membership_tier = 'Gold') AS gold_count, COUNT(*) FILTER (WHERE membership_tier = 'Silver') AS silver_count, COUNT(*) FILTER (WHERE membership_tier IS NULL) AS standard_count FROM customers;`",
                        ],
                        'id' => [
                            'Gunakan `IS NULL` di dalam klausa `FILTER (WHERE ...)` yang ketiga.',
                            'Samakan alias `gold_count`, `silver_count`, dan `standard_count`.',
                            "Jalankan `SELECT COUNT(*) FILTER (WHERE membership_tier = 'Gold') AS gold_count, COUNT(*) FILTER (WHERE membership_tier = 'Silver') AS silver_count, COUNT(*) FILTER (WHERE membership_tier IS NULL) AS standard_count FROM customers;`",
                        ],
                    ],
                    'xp_reward' => 45,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'Why does `COUNT(CASE WHEN status = \'completed\' THEN 1 ELSE 0 END)` return the wrong count?',
                        'id' => 'Mengapa `COUNT(CASE WHEN status = \'completed\' THEN 1 ELSE 0 END)` menghasilkan angka yang salah?',
                    ],
                    'options_json' => [
                        'en' => [
                            '`COUNT()` counts `0` as a non-NULL value just like `1`; omit `ELSE 0` or use `SUM()` instead',
                            '`COUNT()` ignores `1`',
                            '`CASE` cannot sit inside `COUNT()`',
                            'SQL converts `0` to `1`',
                        ],
                        'id' => [
                            '`COUNT()` tetap menghitung `0` sebagai nilai non-NULL sama seperti `1`; hapus `ELSE 0` atau pakai `SUM()`',
                            '`COUNT()` mengabaikan angka `1`',
                            '`CASE` tidak boleh di dalam `COUNT()`',
                            'SQL mengubah `0` menjadi `1`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`COUNT()` skips only `NULL`, so `ELSE 0` counts non-matching rows too.',
                        'id' => '`COUNT()` hanya melewati `NULL`, sehingga `ELSE 0` tetap ikut terhitung.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Where must `FILTER (WHERE ...)` be placed in PostgreSQL?',
                        'id' => 'Di mana posisi `FILTER (WHERE ...)` yang benar di PostgreSQL?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Immediately after an aggregate call, e.g., `COUNT(*) FILTER (WHERE ...)`',
                            'Before `SELECT`',
                            'Inside `FROM`',
                            'After `LIMIT`',
                        ],
                        'id' => [
                            'Tepat setelah pemanggilan fungsi agregasi, mis. `COUNT(*) FILTER (WHERE ...)`',
                            'Sebelum `SELECT`',
                            'Di dalam `FROM`',
                            'Setelah `LIMIT`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`FILTER (WHERE ...)` attaches to an aggregate expression in `SELECT` or `HAVING`.',
                        'id' => '`FILTER (WHERE ...)` menempel langsung setelah ekspresi agregasi di `SELECT` atau `HAVING`.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'What is the main advantage of `FILTER (WHERE ...)` over running 3 separate `SELECT COUNT(*)` queries?',
                        'id' => 'Apa keunggulan utama `FILTER (WHERE ...)` dibanding menjalankan 3 kueri `SELECT COUNT(*)` terpisah?',
                    ],
                    'options_json' => [
                        'en' => [
                            'All conditional metrics are computed side by side in a single table scan',
                            'It skips `FROM` completely',
                            'It automatically saves a permanent view',
                            'It ignores `NULL`s in `GROUP BY`',
                        ],
                        'id' => [
                            'Semua metrik kondisional dihitung berdampingan dalam satu lintasan pembacaan tabel',
                            'Melewati klausa `FROM` sepenuhnya',
                            'Otomatis membuat view permanen',
                            'Mengabaikan `NULL` di `GROUP BY`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Single-pass conditional aggregation scans the table once and returns one clean pivot row.',
                        'id' => 'Agregasi kondisional satu lintasan membaca tabel satu kali dan menghasilkan satu baris ringkasan rapi.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson34GroupByFundamentals(): array
    {
        return [
            'slug' => 'group-by-fundamentals',
            'order_index' => 4,
            'xp_reward' => 80,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: GROUP BY Clause', 'url' => 'https://www.postgresql.org/docs/current/queries-table-expressions.html#QUERIES-GROUP'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Grouping Rows with Single & Multi-Column GROUP BY',
                    'objectives_json' => [
                        'Bucket rows into summary groups using single-column and multi-column GROUP BY.',
                        'Apply the SQL rule: every non-aggregated SELECT column must appear in GROUP BY.',
                        'Combine WHERE (pre-grouping filter) with GROUP BY and ORDER BY.',
                    ],
                    'analogy_md' => "Think of **`GROUP BY`** as sorting café receipts into separate buckets on a table—one bucket for `Jakarta`, one for `Bandung`, one for `Surabaya`, and one for `Yogyakarta`. Once every receipt sits in its bucket, SQL runs `COUNT(*)` or `AVG(loyalty_points)` **independently inside each bucket**.\n\nIf you group by two columns (`GROUP BY city, membership_tier`), SQL simply makes smaller buckets—one for `(Jakarta, Gold)`, one for `(Jakarta, Silver)`, and so on!",
                    'technical_md' => "```sql\nSELECT\n    city,\n    COUNT(*) AS customer_count,\n    ROUND(AVG(loyalty_points), 0) AS avg_points\nFROM customers\nGROUP BY city\nORDER BY customer_count DESC, city ASC;\n```\n\n**The Golden Rule of `GROUP BY`:** Every unaggregated column in `SELECT` **must** also appear in `GROUP BY`. Why? Because each bucket collapses many rows into one output row, so PostgreSQL cannot guess which individual row's ungrouped value to show.\n\nNotice also: in PostgreSQL, `NULL` values in the `GROUP BY` column are grouped together into their own single `NULL` bucket.",
                    'examples_json' => [
                        ['title' => 'Customers and average loyalty points per city', 'sql' => 'SELECT city, COUNT(*) AS customer_count, ROUND(AVG(loyalty_points), 0) AS avg_points FROM customers GROUP BY city ORDER BY customer_count DESC, city ASC;'],
                        ['title' => 'Multi-column GROUP BY on orders (status & payment_method)', 'sql' => 'SELECT status, payment_method, COUNT(*) AS order_count FROM orders GROUP BY status, payment_method ORDER BY status, order_count DESC;'],
                        ['title' => 'GROUP BY on nullable membership_tier (includes NULL bucket)', 'sql' => 'SELECT membership_tier, COUNT(*) AS customer_count FROM customers GROUP BY membership_tier ORDER BY customer_count DESC;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Selecting an ungrouped non-aggregated column',
                            'wrong' => 'SELECT city, name, COUNT(*) FROM customers GROUP BY city;',
                            'right' => 'SELECT city, COUNT(*) AS customer_count FROM customers GROUP BY city;',
                            'note' => '`name` differs for every customer in Jakarta, so it cannot be selected without grouping by it or aggregating it.',
                        ],
                        [
                            'title' => 'Putting GROUP BY before WHERE',
                            'wrong' => "SELECT payment_method, COUNT(*) FROM orders GROUP BY payment_method WHERE status = 'completed';",
                            'right' => "SELECT payment_method, COUNT(*) FROM orders WHERE status = 'completed' GROUP BY payment_method;",
                            'note' => '`WHERE` filters individual rows *before* `GROUP BY` buckets them.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Mengelompokkan Baris dengan GROUP BY Satu & Banyak Kolom',
                    'objectives_json' => [
                        'Mengelompokkan baris menjadi ringkasan memakai GROUP BY satu maupun multi-kolom.',
                        'Menerapkan aturan wajib: setiap kolom SELECT non-agregat harus tercantum di GROUP BY.',
                        'Menggabungkan WHERE (filter sebelum grup) dengan GROUP BY dan ORDER BY.',
                    ],
                    'analogy_md' => "Bayangkan **`GROUP BY`** seperti memilah struk kafe ke beberapa keranjang terpisah—satu keranjang untuk `Jakarta`, satu untuk `Bandung`, satu untuk `Surabaya`, dan satu untuk `Yogyakarta`. Setelah terpilah, SQL menghitung `COUNT(*)` atau `AVG(loyalty_points)` **masing-masing di dalam tiap keranjang**.\n\nJika mengelompokkan dua kolom (`GROUP BY city, membership_tier`), SQL membuat keranjang yang lebih rinci—misalnya `(Jakarta, Gold)` dan `(Jakarta, Silver)`!",
                    'technical_md' => "```sql\nSELECT\n    city,\n    COUNT(*) AS customer_count,\n    ROUND(AVG(loyalty_points), 0) AS avg_points\nFROM customers\nGROUP BY city\nORDER BY customer_count DESC, city ASC;\n```\n\n**Aturan Emas `GROUP BY`:** Setiap kolom di `SELECT` yang tidak dibungkus fungsi agregasi **wajib** masuk ke `GROUP BY`. Mengapa? Karena tiap kelompok menyusutkan banyak baris menjadi satu baris output.\n\nPerhatikan juga: di PostgreSQL, seluruh baris bernilai `NULL` pada kolom `GROUP BY` dikumpulkan menjadi satu kelompok `NULL` tersendiri.",
                    'examples_json' => [
                        ['title' => 'Jumlah pelanggan dan rata-rata poin per kota', 'sql' => 'SELECT city, COUNT(*) AS customer_count, ROUND(AVG(loyalty_points), 0) AS avg_points FROM customers GROUP BY city ORDER BY customer_count DESC, city ASC;'],
                        ['title' => 'GROUP BY multi-kolom pada orders (status & payment_method)', 'sql' => 'SELECT status, payment_method, COUNT(*) AS order_count FROM orders GROUP BY status, payment_method ORDER BY status, order_count DESC;'],
                        ['title' => 'GROUP BY kolom nullable (NULL membentuk grup sendiri)', 'sql' => 'SELECT membership_tier, COUNT(*) AS customer_count FROM customers GROUP BY membership_tier ORDER BY customer_count DESC;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Memilih kolom yang tidak di-GROUP BY dan tidak diagregasi',
                            'wrong' => 'SELECT city, name, COUNT(*) FROM customers GROUP BY city;',
                            'right' => 'SELECT city, COUNT(*) AS customer_count FROM customers GROUP BY city;',
                            'note' => '`name` berbeda untuk tiap pelanggan di Jakarta sehingga tidak bisa tampil dalam satu baris ringkasan kota.',
                        ],
                        [
                            'title' => 'Menaruh GROUP BY sebelum WHERE',
                            'wrong' => "SELECT payment_method, COUNT(*) FROM orders GROUP BY payment_method WHERE status = 'completed';",
                            'right' => "SELECT payment_method, COUNT(*) FROM orders WHERE status = 'completed' GROUP BY payment_method;",
                            'note' => '`WHERE` menyaring baris lebih dulu *sebelum* `GROUP BY` mengelompokkannya.',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => 'Task 1 (Guided): From `customers`, select `city`, `COUNT(*) AS customer_count`, and `ROUND(AVG(loyalty_points), 0) AS avg_points`, grouped by `city` and ordered by `customer_count DESC, city ASC`.',
                        'id' => 'Tugas 1 (Terbimbing): Dari `customers`, pilih `city`, `COUNT(*) AS customer_count`, dan `ROUND(AVG(loyalty_points), 0) AS avg_points`, kelompokkan per `city`, urutkan `customer_count DESC, city ASC`.',
                    ],
                    'starter_sql' => "SELECT city, COUNT(*) AS customer_count, ROUND(AVG(loyalty_points), 0) AS avg_points\nFROM customers\n",
                    'reference_solution_sql' => 'SELECT city, COUNT(*) AS customer_count, ROUND(AVG(loyalty_points), 0) AS avg_points FROM customers GROUP BY city ORDER BY customer_count DESC, city ASC;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Add `GROUP BY city` before `ORDER BY`.',
                            'Sort with `ORDER BY customer_count DESC, city ASC;`.',
                            'Run `SELECT city, COUNT(*) AS customer_count, ROUND(AVG(loyalty_points), 0) AS avg_points FROM customers GROUP BY city ORDER BY customer_count DESC, city ASC;`',
                        ],
                        'id' => [
                            'Tambahkan `GROUP BY city` sebelum `ORDER BY`.',
                            'Urutkan dengan `ORDER BY customer_count DESC, city ASC;`.',
                            'Jalankan `SELECT city, COUNT(*) AS customer_count, ROUND(AVG(loyalty_points), 0) AS avg_points FROM customers GROUP BY city ORDER BY customer_count DESC, city ASC;`',
                        ],
                    ],
                    'xp_reward' => 35,
                ],
                [
                    'prompt' => [
                        'en' => "Task 2 (Applied): For `'completed'` orders in `orders`, select `payment_method`, `COUNT(*) AS order_count`, and `SUM(promo_discount_idr) AS total_discount`, grouped by `payment_method` and ordered by `order_count DESC, payment_method ASC`.",
                        'id' => "Tugas 2 (Terapan): Untuk pesanan `'completed'` di `orders`, pilih `payment_method`, `COUNT(*) AS order_count`, dan `SUM(promo_discount_idr) AS total_discount`, kelompokkan per `payment_method`, urutkan `order_count DESC, payment_method ASC`.",
                    ],
                    'starter_sql' => "SELECT payment_method, COUNT(*) AS order_count, SUM(promo_discount_idr) AS total_discount\nFROM orders\nWHERE ",
                    'reference_solution_sql' => "SELECT payment_method, COUNT(*) AS order_count, SUM(promo_discount_idr) AS total_discount FROM orders WHERE status = 'completed' GROUP BY payment_method ORDER BY order_count DESC, payment_method ASC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            "Filter `WHERE status = 'completed'` first.",
                            'Group by `payment_method` and sort `ORDER BY order_count DESC, payment_method ASC;`.',
                            "Run `SELECT payment_method, COUNT(*) AS order_count, SUM(promo_discount_idr) AS total_discount FROM orders WHERE status = 'completed' GROUP BY payment_method ORDER BY order_count DESC, payment_method ASC;`",
                        ],
                        'id' => [
                            "Saring `WHERE status = 'completed'` terlebih dahulu.",
                            'Kelompokkan per `payment_method` lalu urutkan `ORDER BY order_count DESC, payment_method ASC;`.',
                            "Jalankan `SELECT payment_method, COUNT(*) AS order_count, SUM(promo_discount_idr) AS total_discount FROM orders WHERE status = 'completed' GROUP BY payment_method ORDER BY order_count DESC, payment_method ASC;`",
                        ],
                    ],
                    'xp_reward' => 45,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'If you write `SELECT city, COUNT(*) FROM customers`, what must be inside `GROUP BY`?',
                        'id' => 'Jika menulis `SELECT city, COUNT(*) FROM customers`, apa yang wajib ada di `GROUP BY`?',
                    ],
                    'options_json' => [
                        'en' => ['COUNT(*)', 'city', 'id', 'Nothing'],
                        'id' => ['COUNT(*)', 'city', 'id', 'Tidak ada'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'Every non-aggregated column in `SELECT` (`city`) must be listed in `GROUP BY`.',
                        'id' => 'Setiap kolom non-agregasi pada `SELECT` (`city`) wajib dicantumkan di `GROUP BY`.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'How does `GROUP BY membership_tier` handle rows where `membership_tier` is `NULL`?',
                        'id' => 'Bagaimana `GROUP BY membership_tier` memperlakukan baris dengan `membership_tier` bernilai `NULL`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'All `NULL` rows are grouped together into one single `NULL` group',
                            'Every `NULL` row becomes its own separate group',
                            '`NULL` rows are always dropped',
                            'PostgreSQL raises an error',
                        ],
                        'id' => [
                            'Semua baris `NULL` disatukan ke dalam satu grup `NULL` tersendiri',
                            'Tiap baris `NULL` membentuk grup terpisah',
                            'Baris `NULL` selalu dibuang',
                            'PostgreSQL melempar error',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'In `GROUP BY`, `NULL` values are considered equal for grouping purposes and form one bucket.',
                        'id' => 'Di `GROUP BY`, seluruh nilai `NULL` disatukan ke dalam satu kelompok `NULL`.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Which happens first when both `WHERE` and `GROUP BY` appear in a query?',
                        'id' => 'Mana yang dievaluasi lebih dulu saat `WHERE` dan `GROUP BY` dipakai bersamaan?',
                    ],
                    'options_json' => [
                        'en' => ['`WHERE` filters rows first, then `GROUP BY` buckets surviving rows', '`GROUP BY` runs first, then `WHERE`', 'They run simultaneously in `LIMIT`', '`SELECT` runs before both'],
                        'id' => ['`WHERE` menyaring baris dulu, lalu `GROUP BY` mengelompokkan baris tersisa', '`GROUP BY` berjalan dulu, baru `WHERE`', 'Keduanya berjalan di `LIMIT`', '`SELECT` berjalan sebelum keduanya'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Logical order is `FROM` -> `WHERE` -> `GROUP BY` -> `SELECT` -> `ORDER BY`.',
                        'id' => 'Urutan eksekusi logis adalah `FROM` -> `WHERE` -> `GROUP BY` -> `SELECT` -> `ORDER BY`.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson35FilteringGroupsWithHaving(): array
    {
        return [
            'slug' => 'filtering-groups-with-having',
            'order_index' => 5,
            'xp_reward' => 85,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: GROUP BY & HAVING', 'url' => 'https://www.postgresql.org/docs/current/queries-table-expressions.html#QUERIES-GROUP'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Filtering Groups with HAVING vs Row-Level WHERE',
                    'objectives_json' => [
                        'Distinguish row-level filtering (WHERE) from group-level filtering (HAVING).',
                        'Combine WHERE, GROUP BY, HAVING, and ORDER BY in one analytical query.',
                        'Explain why aggregate conditions fail inside WHERE and why non-aggregate filters belong in WHERE.',
                    ],
                    'analogy_md' => "Return to our bucket analogy. Suppose you want to find **menu categories that have at least 3 available items**:\n\n1. **`WHERE is_available = TRUE`** decides which items enter the room *before* sorting into buckets (row filter).\n2. **`GROUP BY category`** sorts those surviving items into category buckets and counts each bucket.\n3. **`HAVING COUNT(*) >= 3`** inspects the finished buckets and throws away any bucket with fewer than 3 items (group filter)!",
                    'technical_md' => "PostgreSQL evaluates every query in this strict logical sequence:\n`FROM` -> `WHERE` -> `GROUP BY` -> `HAVING` -> `SELECT` -> `ORDER BY` -> `LIMIT`\n\n```sql\nSELECT\n    category,\n    COUNT(*) AS item_count,\n    ROUND(AVG(price_idr), 0) AS avg_price\nFROM menu_items\nWHERE is_available = TRUE\nGROUP BY category\nHAVING COUNT(*) >= 2\nORDER BY item_count DESC, category ASC;\n```\n\n| Question to Ask | Correct Clause |\n| :--- | :--- |\n| Does it test a single row before grouping? (e.g. `is_available = TRUE`) | **`WHERE`** (faster: trims rows early!) |\n| Does it test an aggregate across a group? (e.g. `COUNT(*) >= 3`, `SUM(...) > 100000`) | **`HAVING`** |",
                    'examples_json' => [
                        ['title' => 'Categories with 2+ available items', 'sql' => 'SELECT category, COUNT(*) AS item_count, ROUND(AVG(price_idr), 0) AS avg_price FROM menu_items WHERE is_available = TRUE GROUP BY category HAVING COUNT(*) >= 2 ORDER BY item_count DESC;'],
                        ['title' => 'Cities with 2+ tiered customers', 'sql' => 'SELECT city, COUNT(*) AS tiered_count FROM customers WHERE membership_tier IS NOT NULL GROUP BY city HAVING COUNT(*) >= 2 ORDER BY tiered_count DESC;'],
                        ['title' => 'Repeat buyers with 2+ completed orders', 'sql' => "SELECT customer_id, COUNT(*) AS completed_orders FROM orders WHERE status = 'completed' GROUP BY customer_id HAVING COUNT(*) >= 2 ORDER BY completed_orders DESC, customer_id ASC;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Putting an aggregate condition inside WHERE',
                            'wrong' => 'SELECT category, COUNT(*) FROM menu_items WHERE COUNT(*) >= 2 GROUP BY category;',
                            'right' => 'SELECT category, COUNT(*) FROM menu_items GROUP BY category HAVING COUNT(*) >= 2;',
                            'note' => '`WHERE` runs before `GROUP BY`, so aggregates do not exist yet; move aggregate filters to `HAVING`.',
                        ],
                        [
                            'title' => 'Putting a row-level filter inside HAVING unnecessarily',
                            'wrong' => "SELECT payment_method, COUNT(*) FROM orders GROUP BY payment_method, status HAVING status = 'completed';",
                            'right' => "SELECT payment_method, COUNT(*) FROM orders WHERE status = 'completed' GROUP BY payment_method;",
                            'note' => 'Filtering individual rows in `WHERE` before `GROUP BY` avoids grouping rows you plan to discard anyway.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Menyaring Grup dengan HAVING vs WHERE Baris',
                    'objectives_json' => [
                        'Membedakan penyaringan tingkat baris (WHERE) dari penyaringan tingkat kelompok (HAVING).',
                        'Menggabungkan WHERE, GROUP BY, HAVING, dan ORDER BY dalam satu kueri analitik.',
                        'Menjelaskan mengapa agregat ditolak di WHERE dan filter baris sebaiknya ditaruh di WHERE.',
                    ],
                    'analogy_md' => "Kembali ke analogi keranjang. Misalkan kamu ingin mencari **kategori menu yang memiliki minimal 3 item tersedia**:\n\n1. **`WHERE is_available = TRUE`** menentukan item mana yang boleh masuk ruangan *sebelum* dipilah (filter baris).\n2. **`GROUP BY category`** memilah item tersebut ke keranjang per kategori lalu menghitung isinya.\n3. **`HAVING COUNT(*) >= 3`** memeriksa tiap keranjang jadi dan menyingkirkan yang isinya kurang dari 3 (filter grup)!",
                    'technical_md' => "PostgreSQL mengevaluasi kueri sesuai urutan logis berikut:\n`FROM` -> `WHERE` -> `GROUP BY` -> `HAVING` -> `SELECT` -> `ORDER BY` -> `LIMIT`\n\n```sql\nSELECT\n    category,\n    COUNT(*) AS item_count,\n    ROUND(AVG(price_idr), 0) AS avg_price\nFROM menu_items\nWHERE is_available = TRUE\nGROUP BY category\nHAVING COUNT(*) >= 2\nORDER BY item_count DESC, category ASC;\n```\n\n| Pertanyaan | Klausa Tepat |\n| :--- | :--- |\n| Menguji tiap baris sebelum dikelompokkan? (mis. `is_available = TRUE`) | **`WHERE`** (lebih cepat karena memangkas data lebih awal) |\n| Menguji hasil agregasi per kelompok? (mis. `COUNT(*) >= 3`) | **`HAVING`** |",
                    'examples_json' => [
                        ['title' => 'Kategori dengan minimal 2 item tersedia', 'sql' => 'SELECT category, COUNT(*) AS item_count, ROUND(AVG(price_idr), 0) AS avg_price FROM menu_items WHERE is_available = TRUE GROUP BY category HAVING COUNT(*) >= 2 ORDER BY item_count DESC;'],
                        ['title' => 'Kota dengan minimal 2 pelanggan bertier', 'sql' => 'SELECT city, COUNT(*) AS tiered_count FROM customers WHERE membership_tier IS NOT NULL GROUP BY city HAVING COUNT(*) >= 2 ORDER BY tiered_count DESC;'],
                        ['title' => 'Pelanggan dengan 2+ pesanan selesai', 'sql' => "SELECT customer_id, COUNT(*) AS completed_orders FROM orders WHERE status = 'completed' GROUP BY customer_id HAVING COUNT(*) >= 2 ORDER BY completed_orders DESC, customer_id ASC;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Menaruh fungsi agregasi di dalam WHERE',
                            'wrong' => 'SELECT category, COUNT(*) FROM menu_items WHERE COUNT(*) >= 2 GROUP BY category;',
                            'right' => 'SELECT category, COUNT(*) FROM menu_items GROUP BY category HAVING COUNT(*) >= 2;',
                            'note' => '`WHERE` berjalan sebelum `GROUP BY` sehingga agregat belum dihitung; pindahkan ke `HAVING`.',
                        ],
                        [
                            'title' => 'Menaruh filter baris biasa ke HAVING',
                            'wrong' => "SELECT payment_method, COUNT(*) FROM orders GROUP BY payment_method, status HAVING status = 'completed';",
                            'right' => "SELECT payment_method, COUNT(*) FROM orders WHERE status = 'completed' GROUP BY payment_method;",
                            'note' => 'Menyaring baris lebih awal di `WHERE` mencegah SQL mengelompokkan baris yang akan dibuang.',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => 'Task 1 (Guided): From `menu_items`, select `category`, `COUNT(*) AS item_count`, and `ROUND(AVG(price_idr), 0) AS avg_price`, grouped by `category`, keeping only categories with `COUNT(*) >= 3`, ordered by `item_count DESC, category ASC`.',
                        'id' => 'Tugas 1 (Terbimbing): Dari `menu_items`, pilih `category`, `COUNT(*) AS item_count`, dan `ROUND(AVG(price_idr), 0) AS avg_price`, kelompokkan per `category`, saring hanya yang `COUNT(*) >= 3`, urutkan `item_count DESC, category ASC`.',
                    ],
                    'starter_sql' => "SELECT category, COUNT(*) AS item_count, ROUND(AVG(price_idr), 0) AS avg_price\nFROM menu_items\nGROUP BY ",
                    'reference_solution_sql' => 'SELECT category, COUNT(*) AS item_count, ROUND(AVG(price_idr), 0) AS avg_price FROM menu_items GROUP BY category HAVING COUNT(*) >= 3 ORDER BY item_count DESC, category ASC;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Group by `category`.',
                            'Filter groups post-aggregation with `HAVING COUNT(*) >= 3`.',
                            'Finish with `ORDER BY item_count DESC, category ASC;`.',
                        ],
                        'id' => [
                            'Kelompokkan dengan `GROUP BY category`.',
                            'Saring grup dengan `HAVING COUNT(*) >= 3`.',
                            'Akhiri dengan `ORDER BY item_count DESC, category ASC;`.',
                        ],
                    ],
                    'xp_reward' => 35,
                ],
                [
                    'prompt' => [
                        'en' => 'Task 2 (Applied): Find cities in `customers` that have at least 2 customers with a non-NULL `membership_tier` (`WHERE membership_tier IS NOT NULL`), returning `city`, `COUNT(*) AS tiered_customers`, and `SUM(loyalty_points) AS total_points`, ordered by `total_points DESC`.',
                        'id' => 'Tugas 2 (Terapan): Cari kota di `customers` yang punya minimal 2 pelanggan dengan `membership_tier IS NOT NULL`, tampilkan `city`, `COUNT(*) AS tiered_customers`, dan `SUM(loyalty_points) AS total_points`, urutkan `total_points DESC`.',
                    ],
                    'starter_sql' => "SELECT city, COUNT(*) AS tiered_customers, SUM(loyalty_points) AS total_points\nFROM customers\nWHERE ",
                    'reference_solution_sql' => 'SELECT city, COUNT(*) AS tiered_customers, SUM(loyalty_points) AS total_points FROM customers WHERE membership_tier IS NOT NULL GROUP BY city HAVING COUNT(*) >= 2 ORDER BY total_points DESC;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Filter non-NULL tiers in `WHERE membership_tier IS NOT NULL`.',
                            'Group by `city` and filter `HAVING COUNT(*) >= 2`.',
                            'Order by `total_points DESC;`.',
                        ],
                        'id' => [
                            'Saring tier non-NULL lewat `WHERE membership_tier IS NOT NULL`.',
                            'Kelompokkan per `city` lalu saring `HAVING COUNT(*) >= 2`.',
                            'Urutkan `ORDER BY total_points DESC;`.',
                        ],
                    ],
                    'xp_reward' => 45,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'What is the core difference between `WHERE` and `HAVING`?',
                        'id' => 'Apa perbedaan mendasar antara `WHERE` dan `HAVING`?',
                    ],
                    'options_json' => [
                        'en' => [
                            '`WHERE` filters individual rows before `GROUP BY`; `HAVING` filters grouped aggregates after `GROUP BY`',
                            'They are interchangeable synonyms',
                            '`HAVING` runs before `FROM`',
                            '`WHERE` only supports numeric columns',
                        ],
                        'id' => [
                            '`WHERE` menyaring baris individu sebelum `GROUP BY`; `HAVING` menyaring hasil kelompok setelah `GROUP BY`',
                            'Keduanya sama persis',
                            '`HAVING` berjalan sebelum `FROM`',
                            '`WHERE` hanya mendukung angka',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`WHERE` trims rows pre-grouping; `HAVING` filters completed groups post-aggregation.',
                        'id' => '`WHERE` menyaring baris sebelum dikelompokkan; `HAVING` menyaring kelompok sesudah agregasi.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why should a condition like `status = \'completed\'` sit in `WHERE` instead of `HAVING`?',
                        'id' => 'Mengapa syarat seperti `status = \'completed\'` sebaiknya diletakkan di `WHERE` daripada `HAVING`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Filtering early in `WHERE` drops unwanted rows before grouping and lets PostgreSQL use indexes',
                            'Because `HAVING` does not accept string comparisons',
                            'Because `WHERE` runs after `ORDER BY`',
                            'It makes no difference at all',
                        ],
                        'id' => [
                            'Menyaring lebih awal di `WHERE` membuang baris tak terpakai sebelum pengelompokan dan bisa memakai indeks',
                            'Karena `HAVING` tidak menerima teks',
                            'Karena `WHERE` berjalan setelah `ORDER BY`',
                            'Tidak ada bedanya sama sekali',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Row-level predicates belong in `WHERE` for clarity and index performance.',
                        'id' => 'Syarat tingkat baris selalu lebih optimal dan jelas jika berada di `WHERE`.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Can a query have both `WHERE` and `HAVING`?',
                        'id' => 'Bolehkah satu kueri memakai `WHERE` dan `HAVING` sekaligus?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Yes—`WHERE` filters rows before `GROUP BY`, then `HAVING` filters groups after `GROUP BY`',
                            'No, SQL allows only one of them',
                            'Only inside `JOIN`',
                            'Only when `LIMIT` is omitted',
                        ],
                        'id' => [
                            'Ya—`WHERE` menyaring baris sebelum `GROUP BY`, lalu `HAVING` menyaring grup setelah `GROUP BY`',
                            'Tidak, SQL hanya mengizinkan salah satu',
                            'Hanya di dalam `JOIN`',
                            'Hanya jika tanpa `LIMIT`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Combining `WHERE` + `GROUP BY` + `HAVING` is standard practice in analytical SQL.',
                        'id' => 'Menggabungkan `WHERE` + `GROUP BY` + `HAVING` adalah pola standar analisis SQL.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson36GroupingSetsAndRollups(): array
    {
        return [
            'slug' => 'grouping-sets-and-rollups',
            'order_index' => 6,
            'xp_reward' => 85,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: GROUPING SETS, CUBE, and ROLLUP', 'url' => 'https://www.postgresql.org/docs/current/queries-table-expressions.html#QUERIES-GROUPING-SETS'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Executive Subtotals with ROLLUP & GROUPING SETS',
                    'objectives_json' => [
                        'Generate category rows plus a grand total row in one query using GROUP BY ROLLUP(...).',
                        'Build custom multi-dimensional summaries using GROUPING SETS (...).',
                        'Distinguish genuine data NULLs from subtotal NULLs using the GROUPING(col) function.',
                    ],
                    'analogy_md' => "When you export a monthly café report to leadership, they rarely want just the category rows—they immediately ask, *\"Where is the Grand Total at the bottom?\"* Previously, you had to run one `GROUP BY` query and `UNION ALL` a second grand-total query.\n\n**`ROLLUP`** and **`GROUPING SETS`** do that automatically in **one single query**, injecting subtotal and grand-total rows right into your result table.",
                    'technical_md' => "```sql\n-- Category summary PLUS Grand Total row in one query\nSELECT\n    COALESCE(category, 'ALL CATEGORIES') AS category_label,\n    COUNT(*) AS item_count,\n    ROUND(AVG(price_idr), 0) AS avg_price\nFROM menu_items\nGROUP BY ROLLUP(category)\nORDER BY GROUPING(category), item_count DESC;\n```\n\n- **`ROLLUP(a, b)`** produces grouping sets `(a, b)`, `(a)`, and `()` (grand total).\n- **`GROUPING SETS ((a), (b), ())`** produces the exact custom combinations you list.\n- **`GROUPING(col)`** returns `1` on a subtotal/total row (even if the column itself has real `NULL`s!) and `0` on regular group rows.\n\n**Dialect Note:** PostgreSQL, SQL Server, Oracle, and MySQL 8+ (`WITH ROLLUP`) support rollup totals; SQLite lacks `ROLLUP` and requires `UNION ALL`.",
                    'examples_json' => [
                        ['title' => 'Menu breakdown with grand total via ROLLUP', 'sql' => "SELECT COALESCE(category, 'ALL CATEGORIES') AS category_label, COUNT(*) AS item_count, ROUND(AVG(price_idr), 0) AS avg_price FROM menu_items GROUP BY ROLLUP(category) ORDER BY GROUPING(category), item_count DESC;"],
                        ['title' => 'Use GROUPING(membership_tier) to distinguish real NULLs from grand total', 'sql' => "SELECT CASE WHEN GROUPING(membership_tier) = 1 THEN 'GRAND TOTAL' ELSE COALESCE(membership_tier, 'No Tier') END AS tier_group, COUNT(*) AS customer_count FROM customers GROUP BY ROLLUP(membership_tier);"],
                        ['title' => 'Custom breakdowns with GROUPING SETS', 'sql' => 'SELECT city, status, COUNT(*) AS order_count FROM orders o JOIN branches b ON b.id = o.branch_id GROUP BY GROUPING SETS ((city), (status), ());'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Using COALESCE alone on a nullable column inside ROLLUP',
                            'wrong' => "SELECT COALESCE(membership_tier, 'TOTAL') AS label, COUNT(*) FROM customers GROUP BY ROLLUP(membership_tier);",
                            'right' => "SELECT CASE WHEN GROUPING(membership_tier) = 1 THEN 'GRAND TOTAL' ELSE COALESCE(membership_tier, 'Standard') END AS label, COUNT(*) FROM customers GROUP BY ROLLUP(membership_tier);",
                            'note' => 'Real `NULL` rows in `membership_tier` would get mislabeled as `TOTAL` without checking `GROUPING(membership_tier) = 1`!',
                        ],
                        [
                            'title' => 'Forgetting double parentheses inside GROUPING SETS',
                            'wrong' => 'SELECT city, COUNT(*) FROM customers GROUP BY GROUPING SETS (city, ());',
                            'right' => 'SELECT city, COUNT(*) FROM customers GROUP BY GROUPING SETS ((city), ());',
                            'note' => 'Each grouping set is a tuple `(col1, col2)`, so wrap each set inside its own parentheses.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Subtotal Laporan dengan ROLLUP & GROUPING SETS',
                    'objectives_json' => [
                        'Menghasilkan baris rincian kategori sekaligus baris grand total dalam satu kueri dengan GROUP BY ROLLUP(...).',
                        'Menyusun kombinasi ringkasan fleksibel memakai GROUPING SETS (...).',
                        'Membedakan NULL asli dari NULL hasil subtotal memakai fungsi GROUPING(kolom).',
                    ],
                    'analogy_md' => "Saat mengirim laporan kafe ke manajemen, mereka hampir selalu bertanya: *\"Mana baris Total Keseluruhan di paling bawah?\"* Sebelumnya kamu harus menggabungkan dua kueri terpisah dengan `UNION ALL`.\n\n**`ROLLUP`** dan **`GROUPING SETS`** melakukannya otomatis dalam **satu kueri saja**, menyisipkan baris subtotal dan grand total langsung ke hasil.",
                    'technical_md' => "```sql\n-- Ringkasan kategori PLUS baris Grand Total dalam satu kueri\nSELECT\n    COALESCE(category, 'ALL CATEGORIES') AS category_label,\n    COUNT(*) AS item_count,\n    ROUND(AVG(price_idr), 0) AS avg_price\nFROM menu_items\nGROUP BY ROLLUP(category)\nORDER BY GROUPING(category), item_count DESC;\n```\n\n- **`ROLLUP(a, b)`** menghasilkan kelompok `(a, b)`, `(a)`, dan `()` (grand total).\n- **`GROUPING SETS ((a), (b), ())`** hanya menghitung kombinasi yang kamu tulis.\n- **`GROUPING(col)`** bernilai `1` pada baris subtotal/total (meski data asli punya `NULL`!) dan `0` pada baris grup biasa.\n\n**Catatan Dialek:** PostgreSQL, SQL Server, dan MySQL 8+ (`WITH ROLLUP`) mendukung rollup; SQLite belum mendukung `ROLLUP` sehingga memakai `UNION ALL`.",
                    'examples_json' => [
                        ['title' => 'Rincian menu beserta grand total dengan ROLLUP', 'sql' => "SELECT COALESCE(category, 'ALL CATEGORIES') AS category_label, COUNT(*) AS item_count, ROUND(AVG(price_idr), 0) AS avg_price FROM menu_items GROUP BY ROLLUP(category) ORDER BY GROUPING(category), item_count DESC;"],
                        ['title' => 'Bedakan NULL asli dan total dengan GROUPING()', 'sql' => "SELECT CASE WHEN GROUPING(membership_tier) = 1 THEN 'GRAND TOTAL' ELSE COALESCE(membership_tier, 'No Tier') END AS tier_group, COUNT(*) AS customer_count FROM customers GROUP BY ROLLUP(membership_tier);"],
                        ['title' => 'Kombinasi ringkasan kustom memakai GROUPING SETS', 'sql' => 'SELECT city, status, COUNT(*) AS order_count FROM orders o JOIN branches b ON b.id = o.branch_id GROUP BY GROUPING SETS ((city), (status), ());'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Memakai COALESCE saja pada kolom nullable di ROLLUP',
                            'wrong' => "SELECT COALESCE(membership_tier, 'TOTAL') AS label, COUNT(*) FROM customers GROUP BY ROLLUP(membership_tier);",
                            'right' => "SELECT CASE WHEN GROUPING(membership_tier) = 1 THEN 'GRAND TOTAL' ELSE COALESCE(membership_tier, 'Standard') END AS label, COUNT(*) FROM customers GROUP BY ROLLUP(membership_tier);",
                            'note' => 'Baris pelanggan tanpa tier (`NULL`) akan salah dilabeli `TOTAL` jika tidak dicek lewat `GROUPING(membership_tier) = 1`!',
                        ],
                        [
                            'title' => 'Lupa tanda kurung ganda pada GROUPING SETS',
                            'wrong' => 'SELECT city, COUNT(*) FROM customers GROUP BY GROUPING SETS (city, ());',
                            'right' => 'SELECT city, COUNT(*) FROM customers GROUP BY GROUPING SETS ((city), ());',
                            'note' => 'Setiap himpunan di `GROUPING SETS` berbentuk tuple `(kolom)`, jadi perlu kurung masing-masing.',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => "Task 1 (Guided): From `menu_items`, use `GROUP BY ROLLUP(category)` to select `COALESCE(category, 'ALL CATEGORIES') AS category_label` and `COUNT(*) AS item_count`, ordered by `GROUPING(category) ASC, item_count DESC`.",
                        'id' => "Tugas 1 (Terbimbing): Dari `menu_items`, gunakan `GROUP BY ROLLUP(category)` untuk memilih `COALESCE(category, 'ALL CATEGORIES') AS category_label` dan `COUNT(*) AS item_count`, urutkan `GROUPING(category) ASC, item_count DESC`.",
                    ],
                    'starter_sql' => "SELECT COALESCE(category, 'ALL CATEGORIES') AS category_label, COUNT(*) AS item_count\nFROM menu_items\nGROUP BY ",
                    'reference_solution_sql' => "SELECT COALESCE(category, 'ALL CATEGORIES') AS category_label, COUNT(*) AS item_count FROM menu_items GROUP BY ROLLUP(category) ORDER BY GROUPING(category) ASC, item_count DESC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Use `GROUP BY ROLLUP(category)` to append the grand-total row.',
                            'Order by `GROUPING(category) ASC` so the grand total stays at the bottom.',
                            "Run `SELECT COALESCE(category, 'ALL CATEGORIES') AS category_label, COUNT(*) AS item_count FROM menu_items GROUP BY ROLLUP(category) ORDER BY GROUPING(category) ASC, item_count DESC;`",
                        ],
                        'id' => [
                            'Gunakan `GROUP BY ROLLUP(category)` agar baris grand total otomatis ditambahkan.',
                            'Urutkan `GROUPING(category) ASC` agar baris grand total berada di paling bawah.',
                            "Jalankan `SELECT COALESCE(category, 'ALL CATEGORIES') AS category_label, COUNT(*) AS item_count FROM menu_items GROUP BY ROLLUP(category) ORDER BY GROUPING(category) ASC, item_count DESC;`",
                        ],
                    ],
                    'xp_reward' => 40,
                ],
                [
                    'prompt' => [
                        'en' => "Task 2 (Applied): From `customers`, use `GROUP BY ROLLUP(membership_tier)` and `GROUPING(membership_tier)` so the grand-total row is labeled `'GRAND TOTAL'`, NULL-tier rows are labeled `'Standard'`, and others keep their tier name as `tier_label`, alongside `COUNT(*) AS customer_count`, ordered by `GROUPING(membership_tier) ASC, customer_count DESC`.",
                        'id' => "Tugas 2 (Terapan): Dari `customers`, pakai `GROUP BY ROLLUP(membership_tier)` dan `GROUPING(membership_tier)` agar baris grand total berlabel `'GRAND TOTAL'`, baris tier NULL berlabel `'Standard'`, dan lainnya memakai nama tiernya sebagai `tier_label`, bersama `COUNT(*) AS customer_count`, urutkan `GROUPING(membership_tier) ASC, customer_count DESC`.",
                    ],
                    'starter_sql' => "SELECT\n    CASE WHEN GROUPING(membership_tier) = 1 THEN 'GRAND TOTAL' ELSE COALESCE(membership_tier, 'Standard') END AS tier_label,\n    COUNT(*) AS customer_count\nFROM customers\n",
                    'reference_solution_sql' => "SELECT CASE WHEN GROUPING(membership_tier) = 1 THEN 'GRAND TOTAL' ELSE COALESCE(membership_tier, 'Standard') END AS tier_label, COUNT(*) AS customer_count FROM customers GROUP BY ROLLUP(membership_tier) ORDER BY GROUPING(membership_tier) ASC, customer_count DESC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Group using `GROUP BY ROLLUP(membership_tier)`.',
                            'Order with `ORDER BY GROUPING(membership_tier) ASC, customer_count DESC;`.',
                            "Run `SELECT CASE WHEN GROUPING(membership_tier) = 1 THEN 'GRAND TOTAL' ELSE COALESCE(membership_tier, 'Standard') END AS tier_label, COUNT(*) AS customer_count FROM customers GROUP BY ROLLUP(membership_tier) ORDER BY GROUPING(membership_tier) ASC, customer_count DESC;`",
                        ],
                        'id' => [
                            'Kelompokkan memakai `GROUP BY ROLLUP(membership_tier)`.',
                            'Urutkan dengan `ORDER BY GROUPING(membership_tier) ASC, customer_count DESC;`.',
                            "Jalankan `SELECT CASE WHEN GROUPING(membership_tier) = 1 THEN 'GRAND TOTAL' ELSE COALESCE(membership_tier, 'Standard') END AS tier_label, COUNT(*) AS customer_count FROM customers GROUP BY ROLLUP(membership_tier) ORDER BY GROUPING(membership_tier) ASC, customer_count DESC;`",
                        ],
                    ],
                    'xp_reward' => 45,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'What grouping combinations does `GROUP BY ROLLUP(city, membership_tier)` generate?',
                        'id' => 'Kombinasi grup apa saja yang dihasilkan oleh `GROUP BY ROLLUP(city, membership_tier)`?',
                    ],
                    'options_json' => [
                        'en' => [
                            '`(city, membership_tier)`, `(city)`, and `()` (grand total)',
                            'Only `(city)`',
                            'Only `(membership_tier)`',
                            '`(city, membership_tier)` and `(membership_tier)` without grand total',
                        ],
                        'id' => [
                            '`(city, membership_tier)`, `(city)`, dan `()` (grand total)',
                            'Hanya `(city)`',
                            'Hanya `(membership_tier)`',
                            '`(city, membership_tier)` dan `(membership_tier)` tanpa grand total',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`ROLLUP(a, b)` steps hierarchically from `(a, b)` to `(a)` to `()`.',
                        'id' => '`ROLLUP(a, b)` membentuk tingkat subtotal hierarkis dari `(a, b)`, `(a)`, hingga `()`.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why does `GROUPING(col)` exist alongside `ROLLUP`?',
                        'id' => 'Mengapa fungsi `GROUPING(col)` diperlukan bersama `ROLLUP`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'It returns `1` for subtotal/grand-total `NULL`s and `0` for genuine `NULL` data values',
                            'It sorts text alphabetically',
                            'It deletes `NULL` rows automatically',
                            'It creates a new table',
                        ],
                        'id' => [
                            'Mengembalikan `1` untuk `NULL` hasil subtotal/total dan `0` untuk nilai `NULL` asli pada data',
                            'Mengurutkan teks secara alfabetis',
                            'Menghapus baris `NULL` otomatis',
                            'Membuat tabel baru',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`GROUPING(col)` tells you whether `NULL` came from aggregation rollup (`1`) or raw table data (`0`).',
                        'id' => '`GROUPING(col)` membedakan apakah `NULL` berasal dari subtotal rollup (`1`) atau memang data kosong (`0`).',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'What does `()` inside `GROUPING SETS ((city), ())` represent?',
                        'id' => 'Apa arti `()` di dalam `GROUPING SETS ((city), ())`?',
                    ],
                    'options_json' => [
                        'en' => ['The grand total row across the entire table', 'An empty syntax error', 'A zero-row filter', 'Sorting descending'],
                        'id' => ['Baris grand total untuk seluruh tabel', 'Error sintaks kosong', 'Filter nol baris', 'Urutan menurun'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'The empty grouping set `()` aggregates all filtered rows into one grand total row.',
                        'id' => 'Grouping set kosong `()` menggabungkan seluruh baris menjadi satu baris grand total.',
                    ],
                ],
            ],
        ];
    }
}
