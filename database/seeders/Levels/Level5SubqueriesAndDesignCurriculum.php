<?php

declare(strict_types=1);

namespace Database\Seeders\Levels;

use App\Enums\ExerciseCheckType;

class Level5SubqueriesAndDesignCurriculum
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function modules(): array
    {
        return [
            [
                'slug' => 'subqueries-and-ctes',
                'order_index' => 1,
                'title' => [
                    'en' => 'Subqueries, EXISTS & Modular CTEs',
                    'id' => 'Subquery, EXISTS & CTE Modular',
                ],
                'description' => [
                    'en' => 'Compare rows against dynamic aggregates, avoid NOT IN NULL traps with EXISTS, and build multi-step and recursive WITH pipelines.',
                    'id' => 'Bandingkan baris dengan agregat dinamis, hindari jebakan NOT IN memakai EXISTS, serta bangun pipeline WITH bertahap dan rekursif.',
                ],
                'lessons' => [
                    self::lesson51ScalarAndTableSubqueries(),
                    self::lesson52CorrelatedSubqueriesAndExists(),
                    self::lesson53CommonTableExpressionsAndRecursion(),
                ],
            ],
            [
                'slug' => 'design-views-and-performance',
                'order_index' => 2,
                'title' => [
                    'en' => 'Normalization, Views & Index Optimization',
                    'id' => 'Normalisasi, View & Optimasi Indeks',
                ],
                'description' => [
                    'en' => 'Design clean 1NF–3NF schemas, encapsulate logic inside reusable views, and write index-friendly SARGable queries verified with EXPLAIN.',
                    'id' => 'Rancang skema 1NF–3NF yang rapi, bungkus logika dalam view siap pakai, serta tulis kueri SARGable ramah indeks dengan EXPLAIN.',
                ],
                'lessons' => [
                    self::lesson54Normalization1nf2nf3nf(),
                    self::lesson55ReusableViewsAndCtas(),
                    self::lesson56IndexesSargabilityAndExplain(),
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson51ScalarAndTableSubqueries(): array
    {
        return [
            'slug' => 'scalar-and-table-subqueries',
            'order_index' => 1,
            'xp_reward' => 95,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Scalar Subqueries & Subquery Expressions', 'url' => 'https://www.postgresql.org/docs/current/sql-expressions.html#SQL-SYNTAX-SCALAR-SUBQUERIES'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Scalar Subqueries & Pre-Aggregated Derived Tables',
                    'objectives_json' => [
                        'Compare row values dynamically against a computed average using a scalar subquery.',
                        'Pre-aggregate a child table inside a FROM (...) derived table to compute averages of totals cleanly.',
                        'Remember why derived tables in FROM always require an alias in PostgreSQL.',
                    ],
                    'analogy_md' => "Suppose your manager asks two questions on `nusatech_commerce`: *\"Which products cost more than today's average product price?\"* and *\"What is our average revenue **per paid order**?\"*\n\nYou cannot hardcode an average number because prices change tomorrow! A **scalar subquery** inside `WHERE unit_price_idr > (SELECT AVG(...))` calculates the live threshold automatically. Meanwhile, a **derived table** inside `FROM (...) AS order_totals` summarizes `order_items` per order *first*, then averages those finished order totals!",
                    'technical_md' => "```sql\n-- 1. Scalar subquery (must return <= 1 row, 1 column)\nSELECT id, name, unit_price_idr\nFROM products\nWHERE unit_price_idr > (SELECT AVG(unit_price_idr) FROM products)\nORDER BY unit_price_idr DESC;\n\n-- 2. Derived table in FROM (must have an alias!)\nSELECT ROUND(AVG(order_gross), 0) AS avg_order_value\nFROM (\n    SELECT o.id, SUM(oi.line_total_idr) AS order_gross\n    FROM orders o\n    INNER JOIN order_items oi ON oi.order_id = o.id\n    WHERE o.status = 'paid'\n    GROUP BY o.id\n) AS paid_orders;\n```",
                    'examples_json' => [
                        ['title' => 'Products priced above catalog average', 'sql' => 'SELECT id, name, unit_price_idr FROM products WHERE unit_price_idr > (SELECT AVG(unit_price_idr) FROM products) ORDER BY unit_price_idr DESC;'],
                        ['title' => 'Average order value (AOV) via derived table', 'sql' => "SELECT COUNT(*) AS paid_orders, ROUND(AVG(order_gross), 0) AS avg_order_value FROM (SELECT o.id, SUM(oi.line_total_idr) AS order_gross FROM orders o INNER JOIN order_items oi ON oi.order_id = o.id WHERE o.status = 'paid' GROUP BY o.id) AS paid_orders;"],
                        ['title' => 'Show catalog average alongside each product', 'sql' => 'SELECT name, unit_price_idr, ROUND((SELECT AVG(unit_price_idr) FROM products), 0) AS catalog_avg FROM products ORDER BY unit_price_idr DESC;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Omitting an alias on a derived table in FROM',
                            'wrong' => 'SELECT AVG(total_qty) FROM (SELECT order_id, SUM(quantity) AS total_qty FROM order_items GROUP BY order_id);',
                            'right' => 'SELECT AVG(total_qty) FROM (SELECT order_id, SUM(quantity) AS total_qty FROM order_items GROUP BY order_id) AS order_summary;',
                            'note' => 'PostgreSQL requires every subquery inside `FROM` to have an alias (`AS order_summary`).',
                        ],
                        [
                            'title' => 'Returning multiple rows to a scalar comparison operator',
                            'wrong' => 'SELECT name, unit_price_idr FROM products WHERE unit_price_idr > (SELECT AVG(unit_price_idr) FROM products GROUP BY category);',
                            'right' => 'SELECT name, unit_price_idr FROM products WHERE unit_price_idr > (SELECT AVG(unit_price_idr) FROM products);',
                            'note' => 'Operators like `>` expect exactly 1 scalar value, not 4 category averages!',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Scalar Subquery & Derived Table Pra-Agregasi',
                    'objectives_json' => [
                        'Membandingkan nilai baris secara dinamis terhadap rata-rata memakai scalar subquery.',
                        'Melakukan pra-agregasi tabel anak di dalam derived table FROM (...) untuk menghitung rata-rata total pesanan.',
                        'Mengingat kewajiban memberi alias pada setiap derived table di PostgreSQL.',
                    ],
                    'analogy_md' => "Misalkan manajer bertanya: *\"Produk mana yang harganya di atas rata-rata katalog saat ini?\"* dan *\"Berapa rata-rata nilai belanja **per pesanan lunas**?\"*\n\nKamu tidak boleh mengetik angka rata-rata secara manual karena katalog terus berubah! **Scalar subquery** di `WHERE unit_price_idr > (SELECT AVG(...))` menghitung ambang batas secara otomatis. Sementara **derived table** di `FROM (...) AS paid_orders` menjumlahkan isi keranjang per pesanan terlebih dahulu, baru merata-ratakan total pesanan tersebut!",
                    'technical_md' => "```sql\n-- 1. Scalar subquery (wajib mengembalikan maks 1 baris, 1 kolom)\nSELECT id, name, unit_price_idr\nFROM products\nWHERE unit_price_idr > (SELECT AVG(unit_price_idr) FROM products)\nORDER BY unit_price_idr DESC;\n\n-- 2. Derived table di FROM (wajib diberi alias!)\nSELECT ROUND(AVG(order_gross), 0) AS avg_order_value\nFROM (\n    SELECT o.id, SUM(oi.line_total_idr) AS order_gross\n    FROM orders o\n    INNER JOIN order_items oi ON oi.order_id = o.id\n    WHERE o.status = 'paid'\n    GROUP BY o.id\n) AS paid_orders;\n```",
                    'examples_json' => [
                        ['title' => 'Produk dengan harga di atas rata-rata katalog', 'sql' => 'SELECT id, name, unit_price_idr FROM products WHERE unit_price_idr > (SELECT AVG(unit_price_idr) FROM products) ORDER BY unit_price_idr DESC;'],
                        ['title' => 'Rata-rata nilai pesanan (AOV) lewat derived table', 'sql' => "SELECT COUNT(*) AS paid_orders, ROUND(AVG(order_gross), 0) AS avg_order_value FROM (SELECT o.id, SUM(oi.line_total_idr) AS order_gross FROM orders o INNER JOIN order_items oi ON oi.order_id = o.id WHERE o.status = 'paid' GROUP BY o.id) AS paid_orders;"],
                        ['title' => 'Tampilkan rata-rata katalog di samping tiap produk', 'sql' => 'SELECT name, unit_price_idr, ROUND((SELECT AVG(unit_price_idr) FROM products), 0) AS catalog_avg FROM products ORDER BY unit_price_idr DESC;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Lupa memberi alias pada derived table di FROM',
                            'wrong' => 'SELECT AVG(total_qty) FROM (SELECT order_id, SUM(quantity) AS total_qty FROM order_items GROUP BY order_id);',
                            'right' => 'SELECT AVG(total_qty) FROM (SELECT order_id, SUM(quantity) AS total_qty FROM order_items GROUP BY order_id) AS order_summary;',
                            'note' => 'PostgreSQL mewajibkan setiap subquery di `FROM` memiliki alias (`AS order_summary`).',
                        ],
                        [
                            'title' => 'Mengembalikan banyak baris ke operator perbandingan skalar',
                            'wrong' => 'SELECT name, unit_price_idr FROM products WHERE unit_price_idr > (SELECT AVG(unit_price_idr) FROM products GROUP BY category);',
                            'right' => 'SELECT name, unit_price_idr FROM products WHERE unit_price_idr > (SELECT AVG(unit_price_idr) FROM products);',
                            'note' => 'Operator `>` hanya menerima tepat 1 nilai skalar, bukan 4 baris rata-rata kategori!',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => 'Task 1 (Guided): Select `id`, `name`, and `unit_price_idr` from `products` where `unit_price_idr` is greater than the average `unit_price_idr` of all products, ordered by `unit_price_idr DESC`.',
                        'id' => 'Tugas 1 (Terbimbing): Pilih `id`, `name`, dan `unit_price_idr` dari `products` yang `unit_price_idr`-nya lebih besar dari rata-rata `unit_price_idr` seluruh produk, urutkan `unit_price_idr DESC`.',
                    ],
                    'starter_sql' => "SELECT id, name, unit_price_idr\nFROM products\nWHERE unit_price_idr > (\n    \n)\nORDER BY unit_price_idr DESC;",
                    'reference_solution_sql' => 'SELECT id, name, unit_price_idr FROM products WHERE unit_price_idr > (SELECT AVG(unit_price_idr) FROM products) ORDER BY unit_price_idr DESC;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'hints_json' => [
                        'en' => [
                            'Compute the overall catalog average inside the parentheses.',
                            'Write `SELECT AVG(unit_price_idr) FROM products`.',
                            'Run `SELECT id, name, unit_price_idr FROM products WHERE unit_price_idr > (SELECT AVG(unit_price_idr) FROM products) ORDER BY unit_price_idr DESC;`',
                        ],
                        'id' => [
                            'Hitung rata-rata harga seluruh produk di dalam kurung.',
                            'Tulis `SELECT AVG(unit_price_idr) FROM products`.',
                            'Jalankan `SELECT id, name, unit_price_idr FROM products WHERE unit_price_idr > (SELECT AVG(unit_price_idr) FROM products) ORDER BY unit_price_idr DESC;`',
                        ],
                    ],
                    'xp_reward' => 45,
                ],
                [
                    'prompt' => [
                        'en' => "Task 2 (Applied): Using a derived table in `FROM`, compute `COUNT(*) AS paid_order_count` and `ROUND(AVG(order_gross), 0) AS avg_order_gross` across all `'paid'` orders (where each order's `order_gross` is `SUM(oi.line_total_idr)`).",
                        'id' => "Tugas 2 (Terapan): Memakai derived table di `FROM`, hitung `COUNT(*) AS paid_order_count` dan `ROUND(AVG(order_gross), 0) AS avg_order_gross` untuk seluruh pesanan `'paid'` (di mana `order_gross` tiap pesanan adalah `SUM(oi.line_total_idr)`).",
                    ],
                    'starter_sql' => "SELECT COUNT(*) AS paid_order_count, ROUND(AVG(order_gross), 0) AS avg_order_gross\nFROM (\n    \n) AS paid_orders;",
                    'reference_solution_sql' => "SELECT COUNT(*) AS paid_order_count, ROUND(AVG(order_gross), 0) AS avg_order_gross FROM (SELECT o.id, SUM(oi.line_total_idr) AS order_gross FROM orders o INNER JOIN order_items oi ON oi.order_id = o.id WHERE o.status = 'paid' GROUP BY o.id) AS paid_orders;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Inside `paid_orders`, join `orders o` and `order_items oi ON oi.order_id = o.id`.',
                            "Filter `WHERE o.status = 'paid'`, select `o.id, SUM(oi.line_total_idr) AS order_gross`, and `GROUP BY o.id`.",
                            "Run `SELECT COUNT(*) AS paid_order_count, ROUND(AVG(order_gross), 0) AS avg_order_gross FROM (SELECT o.id, SUM(oi.line_total_idr) AS order_gross FROM orders o INNER JOIN order_items oi ON oi.order_id = o.id WHERE o.status = 'paid' GROUP BY o.id) AS paid_orders;`",
                        ],
                        'id' => [
                            'Di dalam `paid_orders`, gabungkan `orders o` dan `order_items oi ON oi.order_id = o.id`.',
                            "Saring `WHERE o.status = 'paid'`, pilih `o.id, SUM(oi.line_total_idr) AS order_gross`, dan `GROUP BY o.id`.",
                            "Jalankan `SELECT COUNT(*) AS paid_order_count, ROUND(AVG(order_gross), 0) AS avg_order_gross FROM (SELECT o.id, SUM(oi.line_total_idr) AS order_gross FROM orders o INNER JOIN order_items oi ON oi.order_id = o.id WHERE o.status = 'paid' GROUP BY o.id) AS paid_orders;`",
                        ],
                    ],
                    'xp_reward' => 50,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'What shape must a scalar subquery inside `WHERE unit_price_idr > (...)` return?',
                        'id' => 'Bentuk hasil apa yang wajib dikembalikan scalar subquery di dalam `WHERE unit_price_idr > (...)`?',
                    ],
                    'options_json' => [
                        'en' => ['At most 1 row and 1 column', 'At least 5 rows', 'Multiple columns', 'A JSONB object'],
                        'id' => ['Maksimal 1 baris dan 1 kolom', 'Minimal 5 baris', 'Banyak kolom', 'Objek JSONB'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Scalar comparison operators expect a single value (at most 1 row, 1 column).',
                        'id' => 'Operator perbandingan skalar membutuhkan tepat satu nilai tunggal.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why does PostgreSQL reject `SELECT * FROM (SELECT id FROM orders);`?',
                        'id' => 'Mengapa PostgreSQL menolak `SELECT * FROM (SELECT id FROM orders);`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'A subquery inside `FROM` (derived table) must be given a table alias',
                            'Subqueries cannot select `id`',
                            '`FROM` cannot read `orders`',
                            'It lacks `ORDER BY`',
                        ],
                        'id' => [
                            'Subquery di dalam `FROM` (derived table) wajib diberi alias tabel',
                            'Subquery tidak boleh memilih `id`',
                            '`FROM` tidak bisa membaca `orders`',
                            'Kurang klausa `ORDER BY`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Every subquery in `FROM` needs an alias (e.g. `AS sub`).',
                        'id' => 'Setiap subquery pada klausa `FROM` wajib diberi alias (misal `AS sub`).',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why is averaging `order_gross` from a derived table grouped by `o.id` better than running `AVG(oi.line_total_idr)` directly?',
                        'id' => 'Mengapa menghitung rata-rata `order_gross` dari derived table per `o.id` lebih tepat daripada `AVG(oi.line_total_idr)` langsung?',
                    ],
                    'options_json' => [
                        'en' => [
                            '`AVG(oi.line_total_idr)` computes average line-item price, whereas grouping by `o.id` first computes true Average Order Value',
                            '`AVG()` cannot read `order_items`',
                            'Derived tables always sort faster',
                            '`order_items` excludes discounts automatically',
                        ],
                        'id' => [
                            '`AVG(oi.line_total_idr)` hanya menghitung rata-rata per baris item, bukan rata-rata total belanja per pesanan',
                            '`AVG()` tidak bisa membaca `order_items`',
                            'Derived table selalu mengurutkan otomatis',
                            '`order_items` otomatis memotong diskon',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'You must aggregate to the order grain (`o.id`) before taking an average across orders.',
                        'id' => 'Kamu harus menjumlahkan per pesanan (`o.id`) terlebih dahulu sebelum menghitung rata-rata nilai pesanan.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson52CorrelatedSubqueriesAndExists(): array
    {
        return [
            'slug' => 'correlated-subqueries-and-exists',
            'order_index' => 2,
            'xp_reward' => 95,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: EXISTS & NOT EXISTS', 'url' => 'https://www.postgresql.org/docs/current/functions-subquery.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Correlated Subqueries, EXISTS & Avoiding NOT IN Traps',
                    'objectives_json' => [
                        'Test row existence cleanly with EXISTS (SELECT 1 FROM ...).',
                        'Understand how correlated subqueries reference an outer table alias.',
                        'Avoid the infamous NOT IN + NULL trap by preferring NOT EXISTS.',
                    ],
                    'analogy_md' => "Suppose you ask: *\"Which NusaTech users have placed at least one paid order?\"* If you use an `INNER JOIN`, a user with 3 orders appears 3 times. With **`EXISTS`**, PostgreSQL simply checks each user like a doorman peeking into the `orders` room: **the instant it spots 1 paid order for `u.id`, it yells `TRUE` and stops scanning!**\n\nAnd why avoid **`NOT IN (subquery)`**? Because in SQL three-valued logic, `u.id NOT IN (1, 2, NULL)` silently evaluates to `UNKNOWN` and returns **zero rows** whenever even a single `NULL` sneaks into the subquery!",
                    'technical_md' => "```sql\n-- Users with at least one paid order (no row multiplication!)\nSELECT u.id, u.full_name, u.segment\nFROM users u\nWHERE EXISTS (\n    SELECT 1\n    FROM orders o\n    WHERE o.user_id = u.id AND o.status = 'paid'\n)\nORDER BY u.id;\n\n-- Users who have NEVER placed a paid order (NULL-safe!)\nSELECT u.id, u.full_name, u.segment\nFROM users u\nWHERE NOT EXISTS (\n    SELECT 1\n    FROM orders o\n    WHERE o.user_id = u.id AND o.status = 'paid'\n)\nORDER BY u.id;\n```",
                    'examples_json' => [
                        ['title' => 'Users with at least one paid order via EXISTS', 'sql' => "SELECT u.id, u.full_name, u.segment FROM users u WHERE EXISTS (SELECT 1 FROM orders o WHERE o.user_id = u.id AND o.status = 'paid') ORDER BY u.id;"],
                        ['title' => 'Users with zero paid orders via NOT EXISTS', 'sql' => "SELECT u.id, u.full_name, u.segment FROM users u WHERE NOT EXISTS (SELECT 1 FROM orders o WHERE o.user_id = u.id AND o.status = 'paid') ORDER BY u.id;"],
                        ['title' => 'Correlated scalar subquery: latest order date per user', 'sql' => 'SELECT u.id, u.full_name, (SELECT MAX(o.ordered_at) FROM orders o WHERE o.user_id = u.id) AS last_order_at FROM users u ORDER BY u.id;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Using NOT IN when the subquery can contain NULL',
                            'wrong' => 'SELECT id, full_name FROM users WHERE id NOT IN (SELECT spend_7d_idr FROM ab_experiments);',
                            'right' => 'SELECT u.id, u.full_name FROM users u WHERE NOT EXISTS (SELECT 1 FROM orders o WHERE o.user_id = u.id);',
                            'note' => 'If `SELECT ...` returns even a single `NULL` (like `spend_7d_idr` for non-converters), `NOT IN` returns **0 rows**! `NOT EXISTS` never suffers from this bug.',
                        ],
                        [
                            'title' => 'Forgetting the correlation predicate inside EXISTS',
                            'wrong' => "SELECT u.id, u.full_name FROM users u WHERE EXISTS (SELECT 1 FROM orders o WHERE o.status = 'paid');",
                            'right' => "SELECT u.id, u.full_name FROM users u WHERE EXISTS (SELECT 1 FROM orders o WHERE o.user_id = u.id AND o.status = 'paid');",
                            'note' => 'Without `o.user_id = u.id`, `EXISTS` returns `TRUE` for *every* user as soon as any paid order exists anywhere in the table!',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Correlated Subquery, EXISTS & Menghindari Jebakan NOT IN',
                    'objectives_json' => [
                        'Menguji keberadaan baris secara efisien dengan EXISTS (SELECT 1 FROM ...).',
                        'Memahami cara correlated subquery merujuk alias tabel luar.',
                        'Menghindari bug fatal NOT IN + NULL dengan memilih NOT EXISTS.',
                    ],
                    'analogy_md' => "Misalkan kamu bertanya: *\"Pengguna NusaTech mana yang pernah melakukan minimal 1 pesanan lunas?\"* Dengan `INNER JOIN`, pengguna yang pesan 3 kali tampil 3 kali. Dengan **`EXISTS`**, PostgreSQL memeriksa per pengguna: **begitu menemukan 1 pesanan lunas milik `u.id`, ia langsung mengembalikan `TRUE` dan berhenti memindai!**\n\nLalu mengapa **`NOT IN (subquery)`** berbahaya? Dalam logika tiga nilai SQL, `u.id NOT IN (1, 2, NULL)` menghasilkan `UNKNOWN` dan mengembalikan **0 baris** jika ada satu saja `NULL` di subquery!",
                    'technical_md' => "```sql\n-- Pengguna dengan minimal 1 pesanan lunas (tanpa duplikasi baris!)\nSELECT u.id, u.full_name, u.segment\nFROM users u\nWHERE EXISTS (\n    SELECT 1\n    FROM orders o\n    WHERE o.user_id = u.id AND o.status = 'paid'\n)\nORDER BY u.id;\n\n-- Pengguna yang BELUM pernah punya pesanan lunas (aman dari NULL!)\nSELECT u.id, u.full_name, u.segment\nFROM users u\nWHERE NOT EXISTS (\n    SELECT 1\n    FROM orders o\n    WHERE o.user_id = u.id AND o.status = 'paid'\n)\nORDER BY u.id;\n```",
                    'examples_json' => [
                        ['title' => 'Pengguna dengan pesanan lunas memakai EXISTS', 'sql' => "SELECT u.id, u.full_name, u.segment FROM users u WHERE EXISTS (SELECT 1 FROM orders o WHERE o.user_id = u.id AND o.status = 'paid') ORDER BY u.id;"],
                        ['title' => 'Pengguna tanpa pesanan lunas memakai NOT EXISTS', 'sql' => "SELECT u.id, u.full_name, u.segment FROM users u WHERE NOT EXISTS (SELECT 1 FROM orders o WHERE o.user_id = u.id AND o.status = 'paid') ORDER BY u.id;"],
                        ['title' => 'Correlated scalar subquery: tanggal pesanan terakhir per pengguna', 'sql' => 'SELECT u.id, u.full_name, (SELECT MAX(o.ordered_at) FROM orders o WHERE o.user_id = u.id) AS last_order_at FROM users u ORDER BY u.id;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Memakai NOT IN saat subquery berpotensi mengandung NULL',
                            'wrong' => 'SELECT id, full_name FROM users WHERE id NOT IN (SELECT spend_7d_idr FROM ab_experiments);',
                            'right' => 'SELECT u.id, u.full_name FROM users u WHERE NOT EXISTS (SELECT 1 FROM orders o WHERE o.user_id = u.id);',
                            'note' => 'Jika hasil subquery mengandung satu saja `NULL`, `NOT IN` mengembalikan **0 baris**! `NOT EXISTS` selalu aman.',
                        ],
                        [
                            'title' => 'Lupa syarat korelasi di dalam EXISTS',
                            'wrong' => "SELECT u.id, u.full_name FROM users u WHERE EXISTS (SELECT 1 FROM orders o WHERE o.status = 'paid');",
                            'right' => "SELECT u.id, u.full_name FROM users u WHERE EXISTS (SELECT 1 FROM orders o WHERE o.user_id = u.id AND o.status = 'paid');",
                            'note' => 'Tanpa `o.user_id = u.id`, `EXISTS` bernilai `TRUE` untuk *semua* pengguna selama ada 1 saja pesanan lunas di tabel!',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => "Task 1 (Guided): Select `u.id`, `u.full_name`, and `u.segment` from `users u` where `EXISTS` a `'paid'` order in `orders o` belonging to `u.id`, ordered by `u.id ASC`.",
                        'id' => "Tugas 1 (Terbimbing): Pilih `u.id`, `u.full_name`, dan `u.segment` dari `users u` yang memiliki (`EXISTS`) pesanan `'paid'` di `orders o` milik `u.id`, urutkan `u.id ASC`.",
                    ],
                    'starter_sql' => "SELECT u.id, u.full_name, u.segment\nFROM users u\nWHERE EXISTS (\n    SELECT 1 FROM orders o WHERE \n)\nORDER BY u.id ASC;",
                    'reference_solution_sql' => "SELECT u.id, u.full_name, u.segment FROM users u WHERE EXISTS (SELECT 1 FROM orders o WHERE o.user_id = u.id AND o.status = 'paid') ORDER BY u.id ASC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'hints_json' => [
                        'en' => [
                            'Connect inner `orders o` to outer `users u` with `o.user_id = u.id`.',
                            "Add `AND o.status = 'paid'` inside the subquery.",
                            "Run `SELECT u.id, u.full_name, u.segment FROM users u WHERE EXISTS (SELECT 1 FROM orders o WHERE o.user_id = u.id AND o.status = 'paid') ORDER BY u.id ASC;`",
                        ],
                        'id' => [
                            'Hubungkan `orders o` ke tabel luar `users u` lewat `o.user_id = u.id`.',
                            "Tambahkan `AND o.status = 'paid'` di dalam subquery.",
                            "Jalankan `SELECT u.id, u.full_name, u.segment FROM users u WHERE EXISTS (SELECT 1 FROM orders o WHERE o.user_id = u.id AND o.status = 'paid') ORDER BY u.id ASC;`",
                        ],
                    ],
                    'xp_reward' => 45,
                ],
                [
                    'prompt' => [
                        'en' => "Task 2 (Applied): Use `NOT EXISTS` to find `u.id`, `u.full_name`, and `u.segment` of `users u` who have **no** `'paid'` orders in `orders o`, ordered by `u.id ASC`.",
                        'id' => "Tugas 2 (Terapan): Gunakan `NOT EXISTS` untuk mencari `u.id`, `u.full_name`, dan `u.segment` dari `users u` yang **belum memiliki** pesanan `'paid'` di `orders o`, urutkan `u.id ASC`.",
                    ],
                    'starter_sql' => "SELECT u.id, u.full_name, u.segment\nFROM users u\nWHERE NOT EXISTS (\n    \n)\nORDER BY u.id ASC;",
                    'reference_solution_sql' => "SELECT u.id, u.full_name, u.segment FROM users u WHERE NOT EXISTS (SELECT 1 FROM orders o WHERE o.user_id = u.id AND o.status = 'paid') ORDER BY u.id ASC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'hints_json' => [
                        'en' => [
                            'Correlate `o.user_id = u.id` and filter `o.status = \'paid\'` inside `NOT EXISTS (...)`.',
                            'Keep `ORDER BY u.id ASC;`.',
                            "Run `SELECT u.id, u.full_name, u.segment FROM users u WHERE NOT EXISTS (SELECT 1 FROM orders o WHERE o.user_id = u.id AND o.status = 'paid') ORDER BY u.id ASC;`",
                        ],
                        'id' => [
                            'Korelasikan `o.user_id = u.id` dan saring `o.status = \'paid\'` di dalam `NOT EXISTS (...)`.',
                            'Pertahankan `ORDER BY u.id ASC;`.',
                            "Jalankan `SELECT u.id, u.full_name, u.segment FROM users u WHERE NOT EXISTS (SELECT 1 FROM orders o WHERE o.user_id = u.id AND o.status = 'paid') ORDER BY u.id ASC;`",
                        ],
                    ],
                    'xp_reward' => 50,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'Why is `NOT EXISTS` safer than `NOT IN (subquery)`?',
                        'id' => 'Mengapa `NOT EXISTS` lebih aman dibanding `NOT IN (subquery)`?',
                    ],
                    'options_json' => [
                        'en' => [
                            '`NOT IN` returns 0 rows if the subquery contains even a single `NULL`',
                            '`NOT EXISTS` ignores `WHERE`',
                            '`NOT IN` cannot compare integers',
                            '`NOT EXISTS` deletes `NULL` rows',
                        ],
                        'id' => [
                            '`NOT IN` mengembalikan 0 baris jika subquery mengandung satu saja `NULL`',
                            '`NOT EXISTS` mengabaikan `WHERE`',
                            '`NOT IN` tidak bisa membandingkan angka',
                            '`NOT EXISTS` menghapus baris `NULL`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'In three-valued logic, `x NOT IN (1, NULL)` evaluates to `UNKNOWN`, returning no rows.',
                        'id' => 'Dalam logika tiga nilai, `x NOT IN (1, NULL)` bernilai `UNKNOWN` sehingga hasilnya kosong.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'What happens if you omit `o.user_id = u.id` inside `WHERE EXISTS (SELECT 1 FROM orders o WHERE o.status = \'paid\')`?',
                        'id' => 'Apa yang terjadi jika lupa menulis `o.user_id = u.id` di dalam `WHERE EXISTS (SELECT 1 FROM orders o WHERE o.status = \'paid\')`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'It returns every user in `users` as soon as any paid order exists anywhere',
                            'PostgreSQL raises a syntax error',
                            'It returns 0 users',
                            'It deletes unpaid orders',
                        ],
                        'id' => [
                            'Mengembalikan seluruh baris `users` selama ada minimal satu pesanan lunas di tabel `orders`',
                            'PostgreSQL melempar syntax error',
                            'Mengembalikan 0 pengguna',
                            'Menghapus pesanan belum dibayar',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Without a correlation condition linking inner and outer tables, `EXISTS` checks global existence only.',
                        'id' => 'Tanpa syarat korelasi antara tabel dalam dan luar, `EXISTS` hanya mengecek keberadaan secara global.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why do engineers write `SELECT 1` inside `EXISTS (SELECT 1 FROM ...)`?',
                        'id' => 'Mengapa developer biasa menulis `SELECT 1` di dalam `EXISTS (SELECT 1 FROM ...)`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Because `EXISTS` only checks whether at least one matching row exists, ignoring column values',
                            'Because `EXISTS` only works on the integer `1`',
                            'Because `SELECT *` fails inside `EXISTS`',
                            'To limit results to 1 row globally',
                        ],
                        'id' => [
                            'Karena `EXISTS` hanya memeriksa apakah ada baris yang cocok tanpa mempedulikan isi kolomnya',
                            'Karena `EXISTS` hanya menerima angka `1`',
                            'Karena `SELECT *` error di dalam `EXISTS`',
                            'Untuk membatasi hasil akhir jadi 1 baris',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`EXISTS` short-circuits on the first matching row regardless of what columns are listed in its `SELECT`.',
                        'id' => '`EXISTS` langsung berhenti pada baris pertama yang cocok tanpa mempedulikan daftar kolomnya.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson53CommonTableExpressionsAndRecursion(): array
    {
        return [
            'slug' => 'common-table-expressions-and-recursion',
            'order_index' => 3,
            'xp_reward' => 100,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: WITH Queries (CTEs & Recursive CTEs)', 'url' => 'https://www.postgresql.org/docs/current/queries-with.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Readable CTE Pipelines (WITH) & Recursive CTEs',
                    'objectives_json' => [
                        'Refactor deeply nested subqueries into clean top-to-bottom WITH CTE pipelines.',
                        'Chain multiple comma-separated CTEs inside one analytical query.',
                        'Build sequential spines or hierarchies using WITH RECURSIVE.',
                    ],
                    'analogy_md' => "Deeply nested subqueries read **inside-out** like Russian nesting dolls—painful to read and awful to debug. A **Common Table Expression (`WITH`)** turns that tangle into a **top-to-bottom recipe**: *Step 1 (`paid_totals`) -> Step 2 (`user_summary`) -> Final `SELECT`.*\n\nEven better, **`WITH RECURSIVE`** lets a CTE reference *itself*—starting from a base anchor row (day 1) and looping step by step (`day + 1`) until a termination condition stops it!",
                    'technical_md' => "```sql\n-- Multi-step CTE pipeline (write WITH once, separate CTEs with commas)\nWITH paid_totals AS (\n    SELECT o.user_id, SUM(oi.line_total_idr) AS gross_spend\n    FROM orders o\n    INNER JOIN order_items oi ON oi.order_id = o.id\n    WHERE o.status = 'paid'\n    GROUP BY o.user_id\n)\nSELECT u.full_name, u.segment, pt.gross_spend\nFROM paid_totals pt\nINNER JOIN users u ON u.id = pt.user_id\nORDER BY pt.gross_spend DESC;\n```\n\nAnd a **`WITH RECURSIVE`** calendar spine has two parts joined by `UNION ALL`: an **anchor member** (`2026-11-01`) + a **recursive step** (`d + 1 WHERE d < '2026-11-07'`):\n\n```sql\nWITH RECURSIVE date_spine AS (\n    SELECT DATE '2026-11-01' AS day_date\n    UNION ALL\n    SELECT (day_date + INTERVAL '1 day')::DATE\n    FROM date_spine\n    WHERE day_date < DATE '2026-11-07'\n)\nSELECT day_date FROM date_spine;\n```",
                    'examples_json' => [
                        ['title' => 'Paid spend per user via CTE', 'sql' => "WITH paid_totals AS (\n    SELECT o.user_id, SUM(oi.line_total_idr) AS gross_spend\n    FROM orders o\n    INNER JOIN order_items oi ON oi.order_id = o.id\n    WHERE o.status = 'paid'\n    GROUP BY o.user_id\n)\nSELECT u.full_name, u.segment, pt.gross_spend\nFROM paid_totals pt\nINNER JOIN users u ON u.id = pt.user_id\nORDER BY pt.gross_spend DESC;"],
                        ['title' => 'Chain two CTEs (order_net -> segment_summary)', 'sql' => "WITH order_net AS (\n    SELECT o.id, o.user_id, SUM(oi.line_total_idr) - o.discount_idr AS net_idr\n    FROM orders o\n    INNER JOIN order_items oi ON oi.order_id = o.id\n    WHERE o.status = 'paid'\n    GROUP BY o.id, o.user_id, o.discount_idr\n),\nsegment_summary AS (\n    SELECT u.segment, COUNT(DISTINCT onet.id) AS paid_orders, SUM(onet.net_idr) AS net_revenue\n    FROM order_net onet\n    INNER JOIN users u ON u.id = onet.user_id\n    GROUP BY u.segment\n)\nSELECT * FROM segment_summary ORDER BY net_revenue DESC;"],
                        ['title' => 'Generate a 7-day calendar spine with WITH RECURSIVE', 'sql' => "WITH RECURSIVE date_spine AS (\n    SELECT DATE '2026-11-01' AS day_date\n    UNION ALL\n    SELECT (day_date + INTERVAL '1 day')::DATE\n    FROM date_spine\n    WHERE day_date < DATE '2026-11-07'\n)\nSELECT day_date FROM date_spine ORDER BY day_date;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Repeating the WITH keyword before a second CTE',
                            'wrong' => "WITH a AS (SELECT id FROM users),\nWITH b AS (SELECT id FROM a)\nSELECT * FROM b;",
                            'right' => "WITH a AS (SELECT id FROM users),\nb AS (SELECT id FROM a)\nSELECT * FROM b;",
                            'note' => 'Write `WITH` once at the top, then separate multiple CTEs with commas `,`.',
                        ],
                        [
                            'title' => 'Omitting the WHERE termination guard in WITH RECURSIVE',
                            'wrong' => "WITH RECURSIVE nums AS (\n    SELECT 1 AS n\n    UNION ALL\n    SELECT n + 1 FROM nums\n)\nSELECT * FROM nums;",
                            'right' => "WITH RECURSIVE nums AS (\n    SELECT 1 AS n\n    UNION ALL\n    SELECT n + 1 FROM nums WHERE n < 7\n)\nSELECT * FROM nums;",
                            'note' => 'Without a `WHERE` stop condition (or `LIMIT`), an infinite recursive CTE runs until stopped by the sandbox timeout!',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Pipeline CTE Rapi (WITH) & CTE Rekursif',
                    'objectives_json' => [
                        'Merapikan subquery bertumpuk menjadi pipeline WITH bertahap yang mudah dibaca dari atas ke bawah.',
                        'Merangkai beberapa CTE dipisah koma dalam satu kueri analitik.',
                        'Membuat deret berurutan atau penelusuran hierarki memakai WITH RECURSIVE.',
                    ],
                    'analogy_md' => "Subquery bersarang dalam harus dibaca **dari dalam ke luar** seperti boneka matryoshka—sulit dipahami dan rawan error. **Common Table Expression (`WITH`)** mengubahnya menjadi **resep berurutan dari atas ke bawah**: *Langkah 1 (`paid_totals`) -> Langkah 2 (`segment_summary`) -> `SELECT` akhir.*\n\nLebih jauh lagi, **`WITH RECURSIVE`** memungkinkan CTE memanggil *dirinya sendiri*—dimulai dari satu baris jangkar (`hari ke-1`) lalu bertambah langkah demi langkah sampai syarat berhenti terpenuhi!",
                    'technical_md' => "```sql\n-- Pipeline CTE (tulis WITH sekali saja, pisahkan antar CTE dengan koma)\nWITH paid_totals AS (\n    SELECT o.user_id, SUM(oi.line_total_idr) AS gross_spend\n    FROM orders o\n    INNER JOIN order_items oi ON oi.order_id = o.id\n    WHERE o.status = 'paid'\n    GROUP BY o.user_id\n)\nSELECT u.full_name, u.segment, pt.gross_spend\nFROM paid_totals pt\nINNER JOIN users u ON u.id = pt.user_id\nORDER BY pt.gross_spend DESC;\n```\n\nStruktur **`WITH RECURSIVE`** punya dua bagian dihubungkan `UNION ALL`: **anggota jangkar** + **langkah rekursif**:\n\n```sql\nWITH RECURSIVE date_spine AS (\n    SELECT DATE '2026-11-01' AS day_date\n    UNION ALL\n    SELECT (day_date + INTERVAL '1 day')::DATE\n    FROM date_spine\n    WHERE day_date < DATE '2026-11-07'\n)\nSELECT day_date FROM date_spine;\n```",
                    'examples_json' => [
                        ['title' => 'Total belanja lunas per pengguna lewat CTE', 'sql' => "WITH paid_totals AS (\n    SELECT o.user_id, SUM(oi.line_total_idr) AS gross_spend\n    FROM orders o\n    INNER JOIN order_items oi ON oi.order_id = o.id\n    WHERE o.status = 'paid'\n    GROUP BY o.user_id\n)\nSELECT u.full_name, u.segment, pt.gross_spend\nFROM paid_totals pt\nINNER JOIN users u ON u.id = pt.user_id\nORDER BY pt.gross_spend DESC;"],
                        ['title' => 'Merangkai dua CTE (order_net -> segment_summary)', 'sql' => "WITH order_net AS (\n    SELECT o.id, o.user_id, SUM(oi.line_total_idr) - o.discount_idr AS net_idr\n    FROM orders o\n    INNER JOIN order_items oi ON oi.order_id = o.id\n    WHERE o.status = 'paid'\n    GROUP BY o.id, o.user_id, o.discount_idr\n),\nsegment_summary AS (\n    SELECT u.segment, COUNT(DISTINCT onet.id) AS paid_orders, SUM(onet.net_idr) AS net_revenue\n    FROM order_net onet\n    INNER JOIN users u ON u.id = onet.user_id\n    GROUP BY u.segment\n)\nSELECT * FROM segment_summary ORDER BY net_revenue DESC;"],
                        ['title' => 'Buat deret tanggal 7 hari dengan WITH RECURSIVE', 'sql' => "WITH RECURSIVE date_spine AS (\n    SELECT DATE '2026-11-01' AS day_date\n    UNION ALL\n    SELECT (day_date + INTERVAL '1 day')::DATE\n    FROM date_spine\n    WHERE day_date < DATE '2026-11-07'\n)\nSELECT day_date FROM date_spine ORDER BY day_date;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Menulis ulang kata kunci WITH sebelum CTE kedua',
                            'wrong' => "WITH a AS (SELECT id FROM users),\nWITH b AS (SELECT id FROM a)\nSELECT * FROM b;",
                            'right' => "WITH a AS (SELECT id FROM users),\nb AS (SELECT id FROM a)\nSELECT * FROM b;",
                            'note' => 'Tulis `WITH` satu kali di bagian paling atas, lalu pisahkan tiap CTE dengan koma `,`.',
                        ],
                        [
                            'title' => 'Lupa syarat berhenti WHERE pada WITH RECURSIVE',
                            'wrong' => "WITH RECURSIVE nums AS (\n    SELECT 1 AS n\n    UNION ALL\n    SELECT n + 1 FROM nums\n)\nSELECT * FROM nums;",
                            'right' => "WITH RECURSIVE nums AS (\n    SELECT 1 AS n\n    UNION ALL\n    SELECT n + 1 FROM nums WHERE n < 7\n)\nSELECT * FROM nums;",
                            'note' => 'Tanpa kondisi `WHERE` penghenti, CTE rekursif berputar tanpa henti hingga diputus oleh batas waktu sandbox!',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => "Task 1 (Guided): Write a CTE `paid_totals` computing `o.user_id` and `SUM(oi.line_total_idr) AS gross_spend` for `o.status = 'paid'`, then join it with `users u` to select `u.full_name` and `pt.gross_spend`, ordered by `pt.gross_spend DESC, u.id ASC`.",
                        'id' => "Tugas 1 (Terbimbing): Buat CTE `paid_totals` menghitung `o.user_id` dan `SUM(oi.line_total_idr) AS gross_spend` untuk `o.status = 'paid'`, lalu gabungkan dengan `users u` memilih `u.full_name` dan `pt.gross_spend`, urut `pt.gross_spend DESC, u.id ASC`.",
                    ],
                    'starter_sql' => "WITH paid_totals AS (\n    SELECT o.user_id, SUM(oi.line_total_idr) AS gross_spend\n    FROM orders o\n    INNER JOIN order_items oi ON oi.order_id = o.id\n    WHERE o.status = 'paid'\n    GROUP BY o.user_id\n)\nSELECT \n",
                    'reference_solution_sql' => "WITH paid_totals AS (SELECT o.user_id, SUM(oi.line_total_idr) AS gross_spend FROM orders o INNER JOIN order_items oi ON oi.order_id = o.id WHERE o.status = 'paid' GROUP BY o.user_id) SELECT u.full_name, pt.gross_spend FROM paid_totals pt INNER JOIN users u ON u.id = pt.user_id ORDER BY pt.gross_spend DESC, u.id ASC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Join `paid_totals pt` with `users u ON u.id = pt.user_id`.',
                            'Select `u.full_name, pt.gross_spend` and order by `pt.gross_spend DESC, u.id ASC;`.',
                            "Run `WITH paid_totals AS (SELECT o.user_id, SUM(oi.line_total_idr) AS gross_spend FROM orders o INNER JOIN order_items oi ON oi.order_id = o.id WHERE o.status = 'paid' GROUP BY o.user_id) SELECT u.full_name, pt.gross_spend FROM paid_totals pt INNER JOIN users u ON u.id = pt.user_id ORDER BY pt.gross_spend DESC, u.id ASC;`",
                        ],
                        'id' => [
                            'Gabungkan `paid_totals pt` dengan `users u ON u.id = pt.user_id`.',
                            'Pilih `u.full_name, pt.gross_spend` dan urutkan `pt.gross_spend DESC, u.id ASC;`.',
                            "Jalankan `WITH paid_totals AS (SELECT o.user_id, SUM(oi.line_total_idr) AS gross_spend FROM orders o INNER JOIN order_items oi ON oi.order_id = o.id WHERE o.status = 'paid' GROUP BY o.user_id) SELECT u.full_name, pt.gross_spend FROM paid_totals pt INNER JOIN users u ON u.id = pt.user_id ORDER BY pt.gross_spend DESC, u.id ASC;`",
                        ],
                    ],
                    'xp_reward' => 45,
                ],
                [
                    'prompt' => [
                        'en' => "Task 2 (Applied): Write a `WITH RECURSIVE date_spine` CTE starting at `DATE '2026-11-01'` and incrementing 1 day at a time up to `'2026-11-07'` (`day_date` column), returning all 7 dates ordered by `day_date ASC`.",
                        'id' => "Tugas 2 (Terapan): Tulis CTE `WITH RECURSIVE date_spine` mulai dari `DATE '2026-11-01'` bertambah 1 hari hingga `'2026-11-07'` (kolom `day_date`), tampilkan seluruh 7 tanggal urut `day_date ASC`.",
                    ],
                    'starter_sql' => "WITH RECURSIVE date_spine AS (\n    SELECT DATE '2026-11-01' AS day_date\n    UNION ALL\n    \n)\nSELECT day_date FROM date_spine ORDER BY day_date ASC;",
                    'reference_solution_sql' => "WITH RECURSIVE date_spine AS (SELECT DATE '2026-11-01' AS day_date UNION ALL SELECT (day_date + INTERVAL '1 day')::DATE FROM date_spine WHERE day_date < DATE '2026-11-07') SELECT day_date FROM date_spine ORDER BY day_date ASC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            "Increment dates in the recursive step with `(day_date + INTERVAL '1 day')::DATE`.",
                            "Stop before passing Nov 7 using `WHERE day_date < DATE '2026-11-07'`.",
                            "Run `WITH RECURSIVE date_spine AS (SELECT DATE '2026-11-01' AS day_date UNION ALL SELECT (day_date + INTERVAL '1 day')::DATE FROM date_spine WHERE day_date < DATE '2026-11-07') SELECT day_date FROM date_spine ORDER BY day_date ASC;`",
                        ],
                        'id' => [
                            "Tambahkan 1 hari di langkah rekursif memakai `(day_date + INTERVAL '1 day')::DATE`.",
                            "Hentikan sebelum melewati 7 Nov dengan `WHERE day_date < DATE '2026-11-07'`.",
                            "Jalankan `WITH RECURSIVE date_spine AS (SELECT DATE '2026-11-01' AS day_date UNION ALL SELECT (day_date + INTERVAL '1 day')::DATE FROM date_spine WHERE day_date < DATE '2026-11-07') SELECT day_date FROM date_spine ORDER BY day_date ASC;`",
                        ],
                    ],
                    'xp_reward' => 55,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'How long does a CTE (`WITH` clause) exist?',
                        'id' => 'Berapa lama masa hidup sebuah CTE (`WITH`)?',
                    ],
                    'options_json' => [
                        'en' => ['Forever in the database', 'Only for the execution of that single SQL statement', 'Until user logout', 'For 24 hours'],
                        'id' => ['Selamanya di basis data', 'Hanya selama satu perintah SQL tersebut dijalankan', 'Sampai pengguna logout', 'Selama 24 jam'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'A CTE is a temporary named result set scoped solely to its enclosing query.',
                        'id' => 'CTE adalah hasil sementara bernama yang hanya berlaku di dalam satu perintah SQL tempat ia ditulis.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Which two parts make up every `WITH RECURSIVE` CTE?',
                        'id' => 'Dua bagian apa yang menyusun setiap CTE `WITH RECURSIVE`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'An anchor (non-recursive) query and a recursive query combined with `UNION` / `UNION ALL`',
                            'A `CREATE TABLE` and a `DROP TABLE`',
                            'A `HAVING` and a `ROLLUP`',
                            'Two `ORDER BY` clauses',
                        ],
                        'id' => [
                            'Kueri jangkar (awal) dan kueri rekursif yang digabung dengan `UNION` / `UNION ALL`',
                            '`CREATE TABLE` dan `DROP TABLE`',
                            '`HAVING` dan `ROLLUP`',
                            'Dua klausa `ORDER BY`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'The anchor seeds the initial row(s), and the recursive step iterates until it produces 0 new rows.',
                        'id' => 'Jangkar menghasilkan baris awal, lalu bagian rekursif mengulang sampai tidak ada baris baru.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'How do you define two CTEs (`step_1` and `step_2`) in the same query?',
                        'id' => 'Bagaimana cara mendefinisikan dua CTE (`step_1` dan `step_2`) dalam satu kueri?',
                    ],
                    'options_json' => [
                        'en' => [
                            '`WITH step_1 AS (...), step_2 AS (...)`',
                            '`WITH step_1 AS (...) WITH step_2 AS (...)`',
                            '`WITH step_1 AS (...) AND step_2 AS (...)`',
                            '`CTE step_1 AS (...), step_2 AS (...)`',
                        ],
                        'id' => [
                            '`WITH step_1 AS (...), step_2 AS (...)`',
                            '`WITH step_1 AS (...) WITH step_2 AS (...)`',
                            '`WITH step_1 AS (...) AND step_2 AS (...)`',
                            '`CTE step_1 AS (...), step_2 AS (...)`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Write `WITH` once and separate subsequent CTE definitions with commas.',
                        'id' => 'Tulis `WITH` sekali saja di awal lalu pisahkan definisi CTE berikutnya dengan koma.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson54Normalization1nf2nf3nf(): array
    {
        return [
            'slug' => 'normalization-1nf-2nf-3nf',
            'order_index' => 4,
            'xp_reward' => 95,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Table Design & Foreign Keys', 'url' => 'https://www.postgresql.org/docs/current/ddl-constraints.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Database Normalization (1NF–3NF) & Star Schema Modeling',
                    'objectives_json' => [
                        'Explain 1NF (atomic cells), 2NF (no partial key dependencies), and 3NF (no transitive dependencies).',
                        'Prevent update, insert, and deletion anomalies through normalized table boundaries.',
                        'Aggregate normalized order-grain vs item-grain tables accurately without double-counting.',
                    ],
                    'analogy_md' => "Imagine storing `product_name`, `product_category`, and `cost_idr` inside every row of `order_items`. When a supplier raises a monitor's cost, you would have to hunt down and update **hundreds of old rows**—and if you delete the only order containing a product, you lose the product from your catalog completely!\n\n**Normalization (`1NF -> 2NF -> 3NF`)** eliminates those anomalies by storing each fact in **exactly one authoritative home** (`products` owns cost & category; `orders` owns discount & status; `order_items` owns quantity & line total).",
                    'technical_md' => "| Normal Form | Rule | How `nusatech_commerce` Follows It |\n| :--- | :--- | :--- |\n| **1NF** | Atomic values (no comma lists), unique rows | Each item in `order_items` is its own row |\n| **2NF** | Non-key columns depend on the **whole** Primary Key | `line_total_idr` depends on `order_items.id`, not just `product_id` |\n| **3NF** | No non-key column depends on another non-key column | `products.category` lives on `products`, never copied onto `orders` |\n\n```sql\n-- Compute true order net revenue by respecting order grain vs item grain\nWITH item_totals AS (\n    SELECT order_id, SUM(line_total_idr) AS gross_items_idr\n    FROM order_items\n    GROUP BY order_id\n)\nSELECT o.id AS order_id, it.gross_items_idr - o.discount_idr AS net_revenue_idr\nFROM orders o\nINNER JOIN item_totals it ON it.order_id = o.id\nWHERE o.status = 'paid'\nORDER BY net_revenue_idr DESC;\n```",
                    'examples_json' => [
                        ['title' => 'Pre-aggregate child order_items before joining orders', 'sql' => "WITH item_totals AS (SELECT order_id, SUM(line_total_idr) AS gross_idr FROM order_items GROUP BY order_id)\nSELECT o.id, o.discount_idr, it.gross_idr - o.discount_idr AS net_idr FROM orders o INNER JOIN item_totals it ON it.order_id = o.id WHERE o.status = 'paid' ORDER BY o.id;"],
                        ['title' => 'Verify category revenue from normalized star joins', 'sql' => "SELECT p.category, SUM(oi.line_total_idr) AS gross_revenue, SUM(oi.quantity * p.cost_idr) AS product_cost FROM order_items oi INNER JOIN orders o ON o.id = oi.order_id INNER JOIN products p ON p.id = oi.product_id WHERE o.status = 'paid' GROUP BY p.category ORDER BY gross_revenue DESC;"],
                        ['title' => 'Compare total paid order discounts accurately at order grain', 'sql' => "SELECT COUNT(*) AS paid_orders, SUM(discount_idr) AS total_discounts_idr FROM orders WHERE status = 'paid';"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Summing order-level discount_idr across joined order_items',
                            'wrong' => "SELECT u.segment, SUM(o.discount_idr) AS total_discount FROM orders o INNER JOIN order_items oi ON oi.order_id = o.id INNER JOIN users u ON u.id = o.user_id WHERE o.status = 'paid' GROUP BY u.segment;",
                            'right' => "SELECT u.segment, SUM(o.discount_idr) AS total_discount FROM orders o INNER JOIN users u ON u.id = o.user_id WHERE o.status = 'paid' GROUP BY u.segment;",
                            'note' => 'Joining `order_items` repeats each order row per item, inflating `SUM(o.discount_idr)`! Keep order-grain sums at order grain.',
                        ],
                        [
                            'title' => 'Assuming 3NF forbids ever joining tables for analytics',
                            'wrong' => 'SELECT product_id, SUM(line_total_idr) FROM order_items GROUP BY product_id;',
                            'right' => 'SELECT p.category, p.name, SUM(oi.line_total_idr) AS revenue FROM order_items oi INNER JOIN products p ON p.id = oi.product_id GROUP BY p.id, p.category, p.name;',
                            'note' => 'Normalized tables store facts once without duplication, and fast `JOIN`s reassemble them for reporting.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Normalisasi Basis Data (1NF–3NF) & Pemodelan Star Schema',
                    'objectives_json' => [
                        'Menjelaskan 1NF (sel atomik), 2NF (tanpa ketergantungan parsial), dan 3NF (tanpa ketergantungan transitif).',
                        'Mencegah anomali ubah, tambah, dan hapus lewat batas tabel yang ternormalisasi.',
                        'Menjumlahkan data di tingkat grain pesanan vs item secara akurat tanpa hitung ganda.',
                    ],
                    'analogy_md' => "Bayangkan jika `product_name`, `product_category`, dan `cost_idr` ikut disalin di setiap baris `order_items`. Saat biaya produksi monitor naik, kamu harus memperbarui **ratusan baris transaksi lama**—dan jika satu-satunya pesanan dihapus, informasi produk ikut lenyap!\n\n**Normalisasi (`1NF -> 2NF -> 3NF`)** mencegah anomali itu dengan memberi setiap fakta **tepat satu rumah resmi** (`products` menyimpan biaya & kategori; `orders` menyimpan diskon & status; `order_items` menyimpan kuantitas & subtotal item).",
                    'technical_md' => "| Bentuk Normal | Aturan | Penerapan di `nusatech_commerce` |\n| :--- | :--- | :--- |\n| **1NF** | Nilai atomik (tanpa daftar koma), baris unik | Tiap barang di `order_items` punya baris sendiri |\n| **2NF** | Kolom non-kunci bergantung penuh pada Primary Key | `line_total_idr` bergantung pada `order_items.id` |\n| **3NF** | Kolom non-kunci tidak bergantung pada non-kunci lain | `category` disimpan di `products`, bukan di `orders` |\n\n```sql\n-- Hitung pendapatan bersih dengan menghormati grain pesanan vs grain item\nWITH item_totals AS (\n    SELECT order_id, SUM(line_total_idr) AS gross_items_idr\n    FROM order_items\n    GROUP BY order_id\n)\nSELECT o.id AS order_id, it.gross_items_idr - o.discount_idr AS net_revenue_idr\nFROM orders o\nINNER JOIN item_totals it ON it.order_id = o.id\nWHERE o.status = 'paid'\nORDER BY net_revenue_idr DESC;\n```",
                    'examples_json' => [
                        ['title' => 'Pra-agregasi order_items sebelum join ke orders', 'sql' => "WITH item_totals AS (SELECT order_id, SUM(line_total_idr) AS gross_idr FROM order_items GROUP BY order_id)\nSELECT o.id, o.discount_idr, it.gross_idr - o.discount_idr AS net_idr FROM orders o INNER JOIN item_totals it ON it.order_id = o.id WHERE o.status = 'paid' ORDER BY o.id;"],
                        ['title' => 'Pendapatan & biaya per kategori lewat star join', 'sql' => "SELECT p.category, SUM(oi.line_total_idr) AS gross_revenue, SUM(oi.quantity * p.cost_idr) AS product_cost FROM order_items oi INNER JOIN orders o ON o.id = oi.order_id INNER JOIN products p ON p.id = oi.product_id WHERE o.status = 'paid' GROUP BY p.category ORDER BY gross_revenue DESC;"],
                        ['title' => 'Hitung total diskon pesanan lunas di grain orders', 'sql' => "SELECT COUNT(*) AS paid_orders, SUM(discount_idr) AS total_discounts_idr FROM orders WHERE status = 'paid';"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Menjumlahkan discount_idr milik orders setelah join ke order_items',
                            'wrong' => "SELECT u.segment, SUM(o.discount_idr) AS total_discount FROM orders o INNER JOIN order_items oi ON oi.order_id = o.id INNER JOIN users u ON u.id = o.user_id WHERE o.status = 'paid' GROUP BY u.segment;",
                            'right' => "SELECT u.segment, SUM(o.discount_idr) AS total_discount FROM orders o INNER JOIN users u ON u.id = o.user_id WHERE o.status = 'paid' GROUP BY u.segment;",
                            'note' => 'Join ke `order_items` menggandakan baris pesanan per item sehingga `SUM(o.discount_idr)` ikut membengkak!',
                        ],
                        [
                            'title' => 'Mengira 3NF melarang join saat membuat laporan',
                            'wrong' => 'SELECT product_id, SUM(line_total_idr) FROM order_items GROUP BY product_id;',
                            'right' => 'SELECT p.category, p.name, SUM(oi.line_total_idr) AS revenue FROM order_items oi INNER JOIN products p ON p.id = oi.product_id GROUP BY p.id, p.category, p.name;',
                            'note' => 'Normalisasi menyimpan fakta satu kali tanpa duplikasi, lalu `JOIN` merangkainya kembali saat analisis.',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => "Task 1 (Guided): Respecting order grain, pre-aggregate `order_items` in a CTE `item_totals` (`order_id`, `SUM(line_total_idr) AS gross_idr`), then join with `'paid'` `orders o` to select `o.id AS order_id`, `it.gross_idr`, `o.discount_idr`, and `it.gross_idr - o.discount_idr AS net_idr`, ordered by `net_idr DESC, o.id ASC`.",
                        'id' => "Tugas 1 (Terbimbing): Hormati grain pesanan dengan pra-agregasi `order_items` di CTE `item_totals` (`order_id`, `SUM(line_total_idr) AS gross_idr`), lalu gabungkan dengan `orders o` yang `'paid'` untuk memilih `o.id AS order_id`, `it.gross_idr`, `o.discount_idr`, dan `it.gross_idr - o.discount_idr AS net_idr`, urut `net_idr DESC, o.id ASC`.",
                    ],
                    'starter_sql' => "WITH item_totals AS (\n    SELECT order_id, SUM(line_total_idr) AS gross_idr\n    FROM order_items\n    GROUP BY order_id\n)\nSELECT \n",
                    'reference_solution_sql' => "WITH item_totals AS (SELECT order_id, SUM(line_total_idr) AS gross_idr FROM order_items GROUP BY order_id) SELECT o.id AS order_id, it.gross_idr, o.discount_idr, it.gross_idr - o.discount_idr AS net_idr FROM orders o INNER JOIN item_totals it ON it.order_id = o.id WHERE o.status = 'paid' ORDER BY net_idr DESC, o.id ASC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Join `orders o` with `item_totals it ON it.order_id = o.id`.',
                            "Filter `WHERE o.status = 'paid'`.",
                            'Select `o.id AS order_id, it.gross_idr, o.discount_idr, it.gross_idr - o.discount_idr AS net_idr` and `ORDER BY net_idr DESC, o.id ASC;`.',
                        ],
                        'id' => [
                            'Gabungkan `orders o` dengan `item_totals it ON it.order_id = o.id`.',
                            "Saring `WHERE o.status = 'paid'`.",
                            'Pilih `o.id AS order_id, it.gross_idr, o.discount_idr, it.gross_idr - o.discount_idr AS net_idr` dan `ORDER BY net_idr DESC, o.id ASC;`.',
                        ],
                    ],
                    'xp_reward' => 45,
                ],
                [
                    'prompt' => [
                        'en' => "Task 2 (Applied): Build a star-schema summary per `u.segment`: compute `COUNT(DISTINCT o.id) AS paid_orders`, `SUM(it.gross_idr - o.discount_idr) AS net_revenue`, and `SUM(o.discount_idr) AS total_discounts` using the `item_totals` CTE joined to `orders o` and `users u` for `o.status = 'paid'`, ordered by `net_revenue DESC`.",
                        'id' => "Tugas 2 (Terapan): Buat ringkasan star-schema per `u.segment`: hitung `COUNT(DISTINCT o.id) AS paid_orders`, `SUM(it.gross_idr - o.discount_idr) AS net_revenue`, dan `SUM(o.discount_idr) AS total_discounts` memakai CTE `item_totals` digabung ke `orders o` dan `users u` untuk `o.status = 'paid'`, urut `net_revenue DESC`.",
                    ],
                    'starter_sql' => "WITH item_totals AS (\n    SELECT order_id, SUM(line_total_idr) AS gross_idr\n    FROM order_items\n    GROUP BY order_id\n)\nSELECT u.segment,\n    \nFROM orders o\n",
                    'reference_solution_sql' => "WITH item_totals AS (SELECT order_id, SUM(line_total_idr) AS gross_idr FROM order_items GROUP BY order_id) SELECT u.segment, COUNT(DISTINCT o.id) AS paid_orders, SUM(it.gross_idr - o.discount_idr) AS net_revenue, SUM(o.discount_idr) AS total_discounts FROM orders o INNER JOIN item_totals it ON it.order_id = o.id INNER JOIN users u ON u.id = o.user_id WHERE o.status = 'paid' GROUP BY u.segment ORDER BY net_revenue DESC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Join `item_totals it ON it.order_id = o.id` and `users u ON u.id = o.user_id`.',
                            "Filter `WHERE o.status = 'paid'` and `GROUP BY u.segment`.",
                            'Order by `net_revenue DESC;`.',
                        ],
                        'id' => [
                            'Gabungkan `item_totals it ON it.order_id = o.id` dan `users u ON u.id = o.user_id`.',
                            "Saring `WHERE o.status = 'paid'` lalu `GROUP BY u.segment`.",
                            'Urutkan `ORDER BY net_revenue DESC;`.',
                        ],
                    ],
                    'xp_reward' => 50,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'Which Normal Form requires every cell to hold an atomic (indivisible) value rather than comma-separated lists?',
                        'id' => 'Bentuk normal mana yang mewajibkan setiap sel menyimpan nilai atomik (bukan daftar dipisah koma)?',
                    ],
                    'options_json' => [
                        'en' => ['1NF (First Normal Form)', '3NF (Third Normal Form)', 'Star Schema', 'Denormalization'],
                        'id' => ['1NF (First Normal Form)', '3NF (Third Normal Form)', 'Star Schema', 'Denormalisasi'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '1NF eliminates repeating groups and multi-valued cells.',
                        'id' => '1NF mewajibkan kolom bernilai atomik tanpa daftar berulang di dalam satu sel.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why does `3NF` keep `products.category` in `products` instead of copying it into every `order_items` row?',
                        'id' => 'Mengapa `3NF` menempatkan `products.category` di tabel `products`, bukan menyalinnya ke tiap baris `order_items`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'To avoid update anomalies when a product’s category changes and eliminate redundant storage',
                            'Because PostgreSQL cannot store text in `order_items`',
                            'Because `order_items` forbids Foreign Keys',
                            'To slow down `JOIN` queries',
                        ],
                        'id' => [
                            'Menghindari anomali pembaruan saat kategori produk berubah serta menghilangkan duplikasi data',
                            'Karena PostgreSQL tidak bisa menyimpan teks di `order_items`',
                            'Karena `order_items` melarang Foreign Key',
                            'Untuk memperlambat kueri `JOIN`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Storing an attribute in one authoritative table eliminates update/insert/delete anomalies.',
                        'id' => 'Menyimpan atribut di satu tabel sumber utama mencegah data tidak sinkron saat diperbarui.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'How do you safely combine `orders.discount_idr` with `order_items` totals without fan-out inflation?',
                        'id' => 'Bagaimana cara aman menggabungkan `orders.discount_idr` dengan total `order_items` tanpa pembengkakan fan-out?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Pre-aggregate `order_items` per `order_id` first, then join 1:1 back to `orders`',
                            'Multiply `discount_idr` by `quantity`',
                            'Use `CROSS JOIN`',
                            'Drop `GROUP BY`',
                        ],
                        'id' => [
                            'Lakukan pra-agregasi `order_items` per `order_id` lebih dulu, lalu join 1:1 kembali ke `orders`',
                            'Kalikan `discount_idr` dengan `quantity`',
                            'Gunakan `CROSS JOIN`',
                            'Hapus `GROUP BY`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Aggregating the child table to the parent grain (`order_id`) turns a 1:N join into a safe 1:1 join.',
                        'id' => 'Mengagregasi tabel anak ke level `order_id` terlebih dahulu mengubah join 1:N menjadi join 1:1 yang aman.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson55ReusableViewsAndCtas(): array
    {
        return [
            'slug' => 'reusable-views-and-ctas',
            'order_index' => 5,
            'xp_reward' => 95,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: CREATE VIEW', 'url' => 'https://www.postgresql.org/docs/current/sql-createview.html'],
                ['label' => 'PostgreSQL Docs: Materialized Views', 'url' => 'https://www.postgresql.org/docs/current/rules-materializedviews.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Encapsulating Logic with Views (CREATE VIEW)',
                    'objectives_json' => [
                        'Save reusable analytical queries as named database views with CREATE VIEW.',
                        'Use views to hide sensitive columns (such as wholesale cost_idr) from downstream consumers.',
                        'Contrast live regular views with cached MATERIALIZED VIEWs.',
                    ],
                    'analogy_md' => "If ten analysts keep copy-pasting the same 20-line CTE to calculate clean net order revenue, sooner or later one person forgets `WHERE o.status = 'paid'` and publishes conflicting numbers!\n\nA **View (`CREATE VIEW`)** saves that canonical SQL query under a reusable name—like `v_paid_order_summary`. To every downstream report or BI tool, a View looks and queries just like a table, while always reading live data from the underlying tables.",
                    'technical_md' => "```sql\nCREATE OR REPLACE VIEW v_public_catalog AS\nSELECT id, sku, name, category, unit_price_idr\nFROM products\nWHERE is_active = TRUE;\n\nSELECT * FROM v_public_catalog ORDER BY id;\n```\n\n| Feature | Regular `VIEW` | `MATERIALIZED VIEW` |\n| :--- | :--- | :--- |\n| Storage | Stores **query definition only** | Stores **physical snapshot rows** on disk |\n| Freshness | Always 100% live on every `SELECT` | Updated manually via `REFRESH MATERIALIZED VIEW` |\n| Best For | Clean abstraction, column masking (`cost_idr` hidden) | Heavy dashboards querying millions of historical rows |\n\n**Dialect Note:** `CREATE OR REPLACE VIEW` works identically in PostgreSQL and MySQL (SQLite uses `CREATE VIEW IF NOT EXISTS` or `DROP VIEW IF EXISTS` first).",
                    'examples_json' => [
                        ['title' => 'Create and query a public catalog view (hiding cost_idr)', 'sql' => "CREATE OR REPLACE VIEW v_public_catalog AS\nSELECT id, sku, name, category, unit_price_idr\nFROM products\nWHERE is_active = TRUE;\n\nSELECT * FROM v_public_catalog ORDER BY id;"],
                        ['title' => 'Create a view summarizing paid orders per customer', 'sql' => "CREATE OR REPLACE VIEW v_customer_orders AS\nSELECT u.id AS user_id, u.full_name, COUNT(o.id) AS paid_order_count\nFROM users u\nLEFT JOIN orders o ON o.user_id = u.id AND o.status = 'paid'\nGROUP BY u.id, u.full_name;\n\nSELECT * FROM v_customer_orders ORDER BY paid_order_count DESC, user_id ASC;"],
                        ['title' => 'Inspect existing views via information_schema', 'sql' => "SELECT table_name FROM information_schema.views WHERE table_schema = 'public';"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Expecting CREATE VIEW alone to display rows without SELECTing from it',
                            'wrong' => "CREATE VIEW v_demo AS SELECT id, name FROM products;\n-- No SELECT follows",
                            'right' => "CREATE VIEW v_demo AS SELECT id, name FROM products;\nSELECT * FROM v_demo;",
                            'note' => '`CREATE VIEW` stores the definition; run `SELECT * FROM view_name;` to inspect its output rows.',
                        ],
                        [
                            'title' => 'Forgetting AS between view name and SELECT query',
                            'wrong' => 'CREATE VIEW v_demo SELECT id, name FROM products;',
                            'right' => 'CREATE VIEW v_demo AS SELECT id, name FROM products;',
                            'note' => 'Always write `CREATE VIEW view_name AS SELECT ...;`.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Membungkus Logika dengan View (CREATE VIEW)',
                    'objectives_json' => [
                        'Menyimpan kueri analitik yang sering dipakai sebagai view bernama dengan CREATE VIEW.',
                        'Memakai view untuk menyembunyikan kolom sensitif (seperti cost_idr) dari pengguna laporan.',
                        'Membedakan view biasa yang selalu live dari MATERIALIZED VIEW yang tersimpan fisik.',
                    ],
                    'analogy_md' => "Jika sepuluh analis terus menyalin-tempel 20 baris CTE yang sama untuk menghitung pendapatan bersih, cepat atau lambat ada satu orang yang lupa menulis `WHERE o.status = 'paid'` dan menghasilkan angka yang berbeda!\n\n**View (`CREATE VIEW`)** menyimpan kueri standar tersebut di bawah satu nama tetap—seperti `v_paid_order_summary`. Bagi alat BI atau anggota tim lain, View dapat dikueri layaknya tabel biasa sekaligus selalu membaca data terbaru.",
                    'technical_md' => "```sql\nCREATE OR REPLACE VIEW v_public_catalog AS\nSELECT id, sku, name, category, unit_price_idr\nFROM products\nWHERE is_active = TRUE;\n\nSELECT * FROM v_public_catalog ORDER BY id;\n```\n\n| Aspek | `VIEW` Biasa | `MATERIALIZED VIEW` |\n| :--- | :--- | :--- |\n| Penyimpanan | Hanya menyimpan **definisi kueri** | Menyimpan **hasil snapshot fisik** di disk |\n| Kesegaran Data | Selalu 100% langsung (live) saat dikueri | Diperbarui lewat `REFRESH MATERIALIZED VIEW` |\n| Cocok Untuk | Abstraksi rapi & menyembunyikan kolom sensitif | Dasbor berat di atas jutaan baris historis |\n\n**Catatan Dialek:** `CREATE OR REPLACE VIEW` berlaku sama di PostgreSQL dan MySQL (SQLite memakai `DROP VIEW IF EXISTS` lalu `CREATE VIEW`).",
                    'examples_json' => [
                        ['title' => 'Buat dan kueri view katalog publik (menyembunyikan cost_idr)', 'sql' => "CREATE OR REPLACE VIEW v_public_catalog AS\nSELECT id, sku, name, category, unit_price_idr\nFROM products\nWHERE is_active = TRUE;\n\nSELECT * FROM v_public_catalog ORDER BY id;"],
                        ['title' => 'Buat view ringkasan pesanan lunas per pelanggan', 'sql' => "CREATE OR REPLACE VIEW v_customer_orders AS\nSELECT u.id AS user_id, u.full_name, COUNT(o.id) AS paid_order_count\nFROM users u\nLEFT JOIN orders o ON o.user_id = u.id AND o.status = 'paid'\nGROUP BY u.id, u.full_name;\n\nSELECT * FROM v_customer_orders ORDER BY paid_order_count DESC, user_id ASC;"],
                        ['title' => 'Lihat daftar view yang ada di information_schema', 'sql' => "SELECT table_name FROM information_schema.views WHERE table_schema = 'public';"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Mengira CREATE VIEW otomatis mencetak tabel hasil',
                            'wrong' => "CREATE VIEW v_demo AS SELECT id, name FROM products;\n-- Tanpa SELECT lanjutan",
                            'right' => "CREATE VIEW v_demo AS SELECT id, name FROM products;\nSELECT * FROM v_demo;",
                            'note' => '`CREATE VIEW` hanya menyimpan definisi view; jalankan `SELECT * FROM nama_view;` untuk melihat datanya.',
                        ],
                        [
                            'title' => 'Lupa kata kunci AS sebelum SELECT',
                            'wrong' => 'CREATE VIEW v_demo SELECT id, name FROM products;',
                            'right' => 'CREATE VIEW v_demo AS SELECT id, name FROM products;',
                            'note' => 'Selalu tulis `CREATE VIEW nama_view AS SELECT ...;`.',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => 'Task 1 (Guided): Create a view named `v_active_catalog` returning `id`, `sku`, `name`, `category`, and `unit_price_idr` from `products` where `is_active = TRUE` (hiding internal `cost_idr`).',
                        'id' => 'Tugas 1 (Terbimbing): Buat view bernama `v_active_catalog` yang menampilkan `id`, `sku`, `name`, `category`, dan `unit_price_idr` dari `products` untuk `is_active = TRUE` (menyembunyikan `cost_idr`).',
                    ],
                    'starter_sql' => "CREATE VIEW v_active_catalog AS\nSELECT \nFROM products\nWHERE is_active = TRUE;",
                    'reference_solution_sql' => 'CREATE VIEW v_active_catalog AS SELECT id, sku, name, category, unit_price_idr FROM products WHERE is_active = TRUE;',
                    'check_type' => ExerciseCheckType::DmlState,
                    'verify_query_sql' => 'SELECT * FROM v_active_catalog ORDER BY id;',
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'List `id, sku, name, category, unit_price_idr` (omit `cost_idr` and `is_active`).',
                            'Keep `WHERE is_active = TRUE;`.',
                            'Run `CREATE VIEW v_active_catalog AS SELECT id, sku, name, category, unit_price_idr FROM products WHERE is_active = TRUE;`',
                        ],
                        'id' => [
                            'Pilih `id, sku, name, category, unit_price_idr` (jangan sertakan `cost_idr` dan `is_active`).',
                            'Pertahankan `WHERE is_active = TRUE;`.',
                            'Jalankan `CREATE VIEW v_active_catalog AS SELECT id, sku, name, category, unit_price_idr FROM products WHERE is_active = TRUE;`',
                        ],
                    ],
                    'xp_reward' => 45,
                ],
                [
                    'prompt' => [
                        'en' => "Task 2 (Applied): Create a view named `v_paid_order_summary` selecting `o.id AS order_id`, `o.user_id`, `SUM(oi.line_total_idr) AS gross_idr`, and `SUM(oi.line_total_idr) - o.discount_idr AS net_idr` from `orders o` joined to `order_items oi ON oi.order_id = o.id` where `o.status = 'paid'`, grouped by `o.id, o.user_id, o.discount_idr`.",
                        'id' => "Tugas 2 (Terapan): Buat view `v_paid_order_summary` yang memilih `o.id AS order_id`, `o.user_id`, `SUM(oi.line_total_idr) AS gross_idr`, dan `SUM(oi.line_total_idr) - o.discount_idr AS net_idr` dari `orders o` digabung ke `order_items oi ON oi.order_id = o.id` untuk `o.status = 'paid'`, dikelompokkan per `o.id, o.user_id, o.discount_idr`.",
                    ],
                    'starter_sql' => "CREATE VIEW v_paid_order_summary AS\nSELECT o.id AS order_id, o.user_id,\n       \nFROM orders o\n",
                    'reference_solution_sql' => "CREATE VIEW v_paid_order_summary AS SELECT o.id AS order_id, o.user_id, SUM(oi.line_total_idr) AS gross_idr, SUM(oi.line_total_idr) - o.discount_idr AS net_idr FROM orders o INNER JOIN order_items oi ON oi.order_id = o.id WHERE o.status = 'paid' GROUP BY o.id, o.user_id, o.discount_idr;",
                    'check_type' => ExerciseCheckType::DmlState,
                    'verify_query_sql' => 'SELECT * FROM v_paid_order_summary ORDER BY order_id;',
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Join `order_items oi ON oi.order_id = o.id` and filter `WHERE o.status = \'paid\'`.',
                            'Group by `o.id, o.user_id, o.discount_idr`.',
                            "Run `CREATE VIEW v_paid_order_summary AS SELECT o.id AS order_id, o.user_id, SUM(oi.line_total_idr) AS gross_idr, SUM(oi.line_total_idr) - o.discount_idr AS net_idr FROM orders o INNER JOIN order_items oi ON oi.order_id = o.id WHERE o.status = 'paid' GROUP BY o.id, o.user_id, o.discount_idr;`",
                        ],
                        'id' => [
                            'Gabungkan `order_items oi ON oi.order_id = o.id` dan saring `WHERE o.status = \'paid\'`.',
                            'Kelompokkan per `o.id, o.user_id, o.discount_idr`.',
                            "Jalankan `CREATE VIEW v_paid_order_summary AS SELECT o.id AS order_id, o.user_id, SUM(oi.line_total_idr) AS gross_idr, SUM(oi.line_total_idr) - o.discount_idr AS net_idr FROM orders o INNER JOIN order_items oi ON oi.order_id = o.id WHERE o.status = 'paid' GROUP BY o.id, o.user_id, o.discount_idr;`",
                        ],
                    ],
                    'xp_reward' => 50,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'When a new paid order is inserted into `orders`, does a standard `VIEW` reflect it immediately on the next `SELECT`?',
                        'id' => 'Saat pesanan lunas baru masuk ke `orders`, apakah `VIEW` standar langsung menampilkannya pada `SELECT` berikutnya?',
                    ],
                    'options_json' => [
                        'en' => ['Yes, a standard `VIEW` executes its underlying query dynamically every time it is read', 'No, it requires `REFRESH VIEW`', 'Only after restarting PostgreSQL', 'Only for `INSERT`s on Mondays'],
                        'id' => ['Ya, `VIEW` standar menjalankan kueri dasarnya secara langsung setiap kali dibaca', 'Tidak, harus menjalankan `REFRESH VIEW`', 'Hanya setelah restart PostgreSQL', 'Hanya untuk input di hari Senin'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Standard views store no copied rows—they run live against the base tables, unlike materialized views.',
                        'id' => 'View biasa tidak menyimpan salinan data; ia membaca langsung dari tabel dasar saat dikueri.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'How is a `MATERIALIZED VIEW` updated after underlying table data changes?',
                        'id' => 'Bagaimana cara memperbarui isi `MATERIALIZED VIEW` setelah data tabel sumber berubah?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Run `REFRESH MATERIALIZED VIEW view_name;`',
                            'It updates automatically without any command',
                            'Run `ORDER BY` on it',
                            'Re-run `PRIMARY KEY`',
                        ],
                        'id' => [
                            'Menjalankan `REFRESH MATERIALIZED VIEW nama_view;`',
                            'Otomatis terbarui tanpa perintah apa pun',
                            'Menjalankan `ORDER BY`',
                            'Membuat ulang `PRIMARY KEY`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Materialized views cache query results physically until refreshed.',
                        'id' => 'Materialized view menyimpan snapshot fisik sampai di-refresh secara eksplisit.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why are views commonly used to expose `v_active_catalog` without `cost_idr`?',
                        'id' => 'Mengapa view sering dipakai untuk menyajikan `v_active_catalog` tanpa kolom `cost_idr`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Column projection inside a view hides sensitive business fields while sharing approved metrics cleanly',
                            'Views encrypt integers automatically',
                            'Views delete `cost_idr` from `products`',
                            'PostgreSQL requires views for `WHERE`',
                        ],
                        'id' => [
                            'Proyeksi kolom di view menyembunyikan data sensitif sambil membagikan metrik yang disepakati secara rapi',
                            'View mengenkripsi angka otomatis',
                            'View menghapus `cost_idr` dari `products`',
                            'PostgreSQL mewajibkan view untuk `WHERE`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Views act as clean, controlled interfaces over raw production tables.',
                        'id' => 'View berperan sebagai antarmuka aman dan terstandar di atas tabel produksi.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson56IndexesSargabilityAndExplain(): array
    {
        return [
            'slug' => 'indexes-sargability-and-explain',
            'order_index' => 6,
            'xp_reward' => 100,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Indexes & B-Tree', 'url' => 'https://www.postgresql.org/docs/current/indexes-types.html'],
                ['label' => 'PostgreSQL Docs: Using EXPLAIN', 'url' => 'https://www.postgresql.org/docs/current/using-explain.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Indexes, B-Trees, SARGable Predicates & Reading EXPLAIN',
                    'objectives_json' => [
                        'Explain how B-Tree indexes avoid full sequential table scans on large tables.',
                        'Write SARGable WHERE predicates by leaving indexed columns unwrapped (no EXTRACT/DATE around the column).',
                        'Create composite indexes and inspect query plans with EXPLAIN.',
                    ],
                    'analogy_md' => "Suppose you need every order placed in October 2026 inside a 50-million-row `orders` table. Without an **index**, PostgreSQL reads all 50 million pages cover to cover (**Sequential Scan**). With a **B-Tree index** on `ordered_at`, it jumps straight to October like flipping to an encyclopedia's sorted index!\n\nHere is the catch: if you wrap the column in a function like `EXTRACT(MONTH FROM ordered_at) = 10`, PostgreSQL **cannot** look up `'10'` in a timestamp-sorted B-Tree! Leaving the column bare (`ordered_at >= '2026-10-01' AND ordered_at < '2026-11-01'`) keeps the predicate **SARGable** (*Search ARGument-able*).",
                    'technical_md' => "```sql\n-- Create a composite B-Tree index (column order matters!)\nCREATE INDEX idx_orders_user_status ON orders (user_id, status);\n\n-- Inspect the query planner's chosen scan strategy\nEXPLAIN SELECT id, ordered_at FROM orders WHERE user_id = 1 AND status = 'paid';\n```\n\n| Predicate Style | SARGable (Uses B-Tree)? | Why? |\n| :--- | :--- | :--- |\n| `ordered_at >= '2026-10-01' AND ordered_at < '2026-11-01'` | **Yes** | Column sits bare on left side of range comparison |\n| `EXTRACT(MONTH FROM ordered_at) = 10` | **No** | Function hides raw sorted timestamp from B-Tree |\n| `sku LIKE 'NT-KB%'` (prefix) | **Yes** | Prefix matches alphabetical B-Tree range |\n| `sku LIKE '%KB%'` (leading `%`) | **No** | Leading wildcard breaks B-Tree prefix sorting |\n\nNote on **Composite Index Left-Prefix Rule**: `(user_id, status)` accelerates `WHERE user_id = 1` and `WHERE user_id = 1 AND status = 'paid'`, but NOT `WHERE status = 'paid'` alone!",
                    'examples_json' => [
                        ['title' => 'SARGable half-open timestamp range for October 2026', 'sql' => "SELECT id, user_id, ordered_at, status FROM orders WHERE ordered_at >= '2026-10-01' AND ordered_at < '2026-11-01' ORDER BY ordered_at;"],
                        ['title' => 'Inspect query execution plan with EXPLAIN', 'sql' => "EXPLAIN SELECT id, ordered_at FROM orders WHERE user_id = 1 AND status = 'paid';"],
                        ['title' => 'Create an index and inspect pg_indexes', 'sql' => "CREATE INDEX idx_orders_ordered_at ON orders (ordered_at);\nSELECT indexname, tablename, indexdef FROM pg_indexes WHERE schemaname = 'public' AND tablename = 'orders';"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Wrapping an indexed timestamp column in EXTRACT() or TO_CHAR()',
                            'wrong' => "SELECT id, ordered_at FROM orders WHERE TO_CHAR(ordered_at, 'YYYY-MM') = '2026-10';",
                            'right' => "SELECT id, ordered_at FROM orders WHERE ordered_at >= '2026-10-01' AND ordered_at < '2026-11-01';",
                            'note' => 'Half-open range bounds (`>= start AND < next_month_start`) are SARGable and also avoid missing `'.'2026-10-31 23:59:59'.'`!',
                        ],
                        [
                            'title' => 'Using <= end_date on a TIMESTAMP column',
                            'wrong' => "SELECT id, ordered_at FROM orders WHERE ordered_at BETWEEN '2026-10-01' AND '2026-10-31';",
                            'right' => "SELECT id, ordered_at FROM orders WHERE ordered_at >= '2026-10-01' AND ordered_at < '2026-11-01';",
                            'note' => '`'.'2026-10-31'.'` casts to midnight `00:00:00`, accidentally dropping orders placed later on October 31!',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Indeks B-Tree, Predikat SARGable & Membaca EXPLAIN',
                    'objectives_json' => [
                        'Menjelaskan cara indeks B-Tree menghindari pemindaian sekuensial penuh pada tabel besar.',
                        'Menulis filter WHERE yang SARGable dengan membiarkan kolom terindeks polos tanpa dibungkus fungsi.',
                        'Membuat composite index dan membaca rencana eksekusi lewat EXPLAIN.',
                    ],
                    'analogy_md' => "Bayangkan mencari seluruh pesanan Oktober 2026 di tabel `orders` berisi 50 juta baris. Tanpa **indeks**, PostgreSQL harus membaca seluruh 50 juta halaman dari awal sampai akhir (**Sequential Scan**). Dengan **indeks B-Tree** pada `ordered_at`, mesin melompat tepat ke bulan Oktober seperti membuka daftar indeks buku!\n\nNamun ada syarat penting: jika kamu membungkus kolom dengan fungsi seperti `EXTRACT(MONTH FROM ordered_at) = 10`, PostgreSQL **tidak bisa** mencari angka `10` di B-Tree yang terurut berdasarkan stempel waktu! Biarkan kolom polos (`ordered_at >= '2026-10-01' AND ordered_at < '2026-11-01'`) agar tetap **SARGable**.",
                    'technical_md' => "```sql\n-- Buat composite B-Tree index (urutan kolom berpengaruh!)\nCREATE INDEX idx_orders_user_status ON orders (user_id, status);\n\n-- Periksa rencana eksekusi query planner dengan EXPLAIN\nEXPLAIN SELECT id, ordered_at FROM orders WHERE user_id = 1 AND status = 'paid';\n```\n\n| Gaya Filter | SARGable (Pakai B-Tree)? | Mengapa? |\n| :--- | :--- | :--- |\n| `ordered_at >= '2026-10-01' AND ordered_at < '2026-11-01'` | **Ya** | Kolom berdiri polos di sisi kiri perbandingan rentang |\n| `EXTRACT(MONTH FROM ordered_at) = 10` | **Tidak** | Fungsi menyembunyikan nilai asli dari struktur B-Tree |\n| `sku LIKE 'NT-KB%'` (awalan) | **Ya** | Awalan tetap mengikuti urutan alfabetis B-Tree |\n| `sku LIKE '%KB%'` (`%` di depan) | **Tidak** | Wildcard di depan merusak pencarian rentang awalan |\n\nIngat **Aturan Left-Prefix pada Composite Index**: `(user_id, status)` mempercepat filter `user_id` saja maupun `(user_id, status)`, tetapi TIDAK mempercepat filter `status` saja!",
                    'examples_json' => [
                        ['title' => 'Rentang setengah terbuka yang SARGable untuk Oktober 2026', 'sql' => "SELECT id, user_id, ordered_at, status FROM orders WHERE ordered_at >= '2026-10-01' AND ordered_at < '2026-11-01' ORDER BY ordered_at;"],
                        ['title' => 'Periksa rencana eksekusi kueri dengan EXPLAIN', 'sql' => "EXPLAIN SELECT id, ordered_at FROM orders WHERE user_id = 1 AND status = 'paid';"],
                        ['title' => 'Buat indeks dan periksa katalog pg_indexes', 'sql' => "CREATE INDEX idx_orders_ordered_at ON orders (ordered_at);\nSELECT indexname, tablename, indexdef FROM pg_indexes WHERE schemaname = 'public' AND tablename = 'orders';"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Membungkus kolom timestamp dengan EXTRACT() atau TO_CHAR()',
                            'wrong' => "SELECT id, ordered_at FROM orders WHERE TO_CHAR(ordered_at, 'YYYY-MM') = '2026-10';",
                            'right' => "SELECT id, ordered_at FROM orders WHERE ordered_at >= '2026-10-01' AND ordered_at < '2026-11-01';",
                            'note' => 'Rentang setengah terbuka (`>= awal AND < awal_bulan_berikutnya`) bersifat SARGable sekaligus menangkap jam 23:59 tanggal 31!',
                        ],
                        [
                            'title' => 'Memakai BETWEEN tanggal polos pada kolom TIMESTAMP',
                            'wrong' => "SELECT id, ordered_at FROM orders WHERE ordered_at BETWEEN '2026-10-01' AND '2026-10-31';",
                            'right' => "SELECT id, ordered_at FROM orders WHERE ordered_at >= '2026-10-01' AND ordered_at < '2026-11-01';",
                            'note' => '`'.'2026-10-31'.'` diterjemahkan menjadi tengah malam `00:00:00`, sehingga pesanan siang/malam tanggal 31 Oktober terlewat!',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => "Task 1 (Guided): Write a SARGable query selecting `id`, `user_id`, and `ordered_at` from `orders` for all October 2026 paid orders using `ordered_at >= '2026-10-01' AND ordered_at < '2026-11-01'` and `status = 'paid'`, ordered by `ordered_at ASC`.",
                        'id' => "Tugas 1 (Terbimbing): Tulis kueri SARGable memilih `id`, `user_id`, dan `ordered_at` dari `orders` untuk semua pesanan `'paid'` bulan Oktober 2026 memakai `ordered_at >= '2026-10-01' AND ordered_at < '2026-11-01'` serta `status = 'paid'`, urut `ordered_at ASC`.",
                    ],
                    'starter_sql' => "SELECT id, user_id, ordered_at\nFROM orders\nWHERE status = 'paid'\n  AND ",
                    'reference_solution_sql' => "SELECT id, user_id, ordered_at FROM orders WHERE status = 'paid' AND ordered_at >= '2026-10-01' AND ordered_at < '2026-11-01' ORDER BY ordered_at ASC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'hints_json' => [
                        'en' => [
                            'Leave `ordered_at` unwrapped—do not use `EXTRACT` or `TO_CHAR`.',
                            "Use `ordered_at >= '2026-10-01' AND ordered_at < '2026-11-01'`.",
                            "Run `SELECT id, user_id, ordered_at FROM orders WHERE status = 'paid' AND ordered_at >= '2026-10-01' AND ordered_at < '2026-11-01' ORDER BY ordered_at ASC;`",
                        ],
                        'id' => [
                            'Biarkan `ordered_at` polos—jangan bungkus dengan `EXTRACT` atau `TO_CHAR`.',
                            "Gunakan `ordered_at >= '2026-10-01' AND ordered_at < '2026-11-01'`.",
                            "Jalankan `SELECT id, user_id, ordered_at FROM orders WHERE status = 'paid' AND ordered_at >= '2026-10-01' AND ordered_at < '2026-11-01' ORDER BY ordered_at ASC;`",
                        ],
                    ],
                    'xp_reward' => 45,
                ],
                [
                    'prompt' => [
                        'en' => 'Task 2 (Applied): Create a composite B-Tree index named `idx_orders_user_status` on the `orders` table covering `(user_id, status)`.',
                        'id' => 'Tugas 2 (Terapan): Buat composite B-Tree index bernama `idx_orders_user_status` pada tabel `orders` untuk kolom `(user_id, status)`.',
                    ],
                    'starter_sql' => "CREATE INDEX idx_orders_user_status\nON ",
                    'reference_solution_sql' => 'CREATE INDEX idx_orders_user_status ON orders (user_id, status);',
                    'check_type' => ExerciseCheckType::DmlState,
                    'verify_query_sql' => "SELECT indexname, tablename FROM pg_indexes WHERE schemaname = 'public' AND indexname = 'idx_orders_user_status';",
                    'hints_json' => [
                        'en' => [
                            'Syntax: `CREATE INDEX index_name ON table_name (col1, col2);`',
                            'List `(user_id, status)` in exact order on `orders`.',
                            'Run `CREATE INDEX idx_orders_user_status ON orders (user_id, status);`',
                        ],
                        'id' => [
                            'Sintaks: `CREATE INDEX nama_indeks ON nama_tabel (kolom1, kolom2);`',
                            'Cantumkan `(user_id, status)` berurutan pada `orders`.',
                            'Jalankan `CREATE INDEX idx_orders_user_status ON orders (user_id, status);`',
                        ],
                    ],
                    'xp_reward' => 55,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'Which date filter is SARGable (allows PostgreSQL to use a B-Tree index on `ordered_at`)?',
                        'id' => 'Filter tanggal mana yang SARGable (memampukan PostgreSQL memakai indeks B-Tree pada `ordered_at`)?',
                    ],
                    'options_json' => [
                        'en' => [
                            "ordered_at >= '2026-10-01' AND ordered_at < '2026-11-01'",
                            'EXTRACT(MONTH FROM ordered_at) = 10',
                            "TO_CHAR(ordered_at, 'YYYY-MM') = '2026-10'",
                            "DATE(ordered_at) = '2026-10-01'",
                        ],
                        'id' => [
                            "ordered_at >= '2026-10-01' AND ordered_at < '2026-11-01'",
                            'EXTRACT(MONTH FROM ordered_at) = 10',
                            "TO_CHAR(ordered_at, 'YYYY-MM') = '2026-10'",
                            "DATE(ordered_at) = '2026-10-01'",
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Range bounds leave `ordered_at` unwrapped so B-Tree index scans can jump directly to October.',
                        'id' => 'Batas rentang membiarkan `ordered_at` polos sehingga B-Tree index scan dapat langsung dipakai.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Given a composite index `(user_id, status)` on `orders`, which query CANNOT use the B-Tree index effectively via the left-prefix rule?',
                        'id' => 'Dengan composite index `(user_id, status)` di `orders`, kueri mana yang TIDAK efektif memakai indeks tersebut menurut aturan left-prefix?',
                    ],
                    'options_json' => [
                        'en' => [
                            "WHERE status = 'paid' (omits leading `user_id` column)",
                            'WHERE user_id = 1',
                            "WHERE user_id = 1 AND status = 'paid'",
                            "WHERE status = 'paid' AND user_id = 1",
                        ],
                        'id' => [
                            "WHERE status = 'paid' (tidak menyebut kolom pertama `user_id`)",
                            'WHERE user_id = 1',
                            "WHERE user_id = 1 AND status = 'paid'",
                            "WHERE status = 'paid' AND user_id = 1",
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'A composite index `(a, b)` is sorted first by `a`, so filtering only on `b` cannot skip through the tree.',
                        'id' => 'Composite index `(a, b)` diurutkan berdasar `a` terlebih dahulu, sehingga filter `b` saja tidak bisa memanfaatkan urutan pohon.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why should you prefer `ordered_at < \'2026-11-01\'` over `BETWEEN \'2026-10-01\' AND \'2026-10-31\'` on a `TIMESTAMP` column?',
                        'id' => 'Mengapa `ordered_at < \'2026-11-01\'` lebih aman daripada `BETWEEN \'2026-10-01\' AND \'2026-10-31\'` pada kolom `TIMESTAMP`?',
                    ],
                    'options_json' => [
                        'en' => [
                            '`\'2026-10-31\'` casts to `00:00:00`, missing orders placed during the rest of October 31',
                            '`BETWEEN` rejects dates',
                            '`<` skips sorting',
                            '`BETWEEN` runs twice',
                        ],
                        'id' => [
                            '`\'2026-10-31\'` dianggap jam `00:00:00`, sehingga pesanan di tanggal 31 Oktober setelah tengah malam terlewat',
                            '`BETWEEN` menolak tanggal',
                            '`<` melewati pengurutan',
                            '`BETWEEN` berjalan dua kali',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Half-open `[start, next_day)` intervals capture every millisecond up to `23:59:59.999999`.',
                        'id' => 'Interval setengah terbuka `[awal, hari_berikutnya)` menangkap seluruh transaksi hingga detik terakhir hari itu.',
                    ],
                ],
            ],
        ];
    }
}
