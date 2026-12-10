<?php

declare(strict_types=1);

namespace Database\Seeders\Levels;

use App\Enums\ExerciseCheckType;

class Level6WindowFunctionsCurriculum
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function modules(): array
    {
        return [
            [
                'slug' => 'window-partitions-and-rankings',
                'order_index' => 1,
                'title' => [
                    'en' => 'Window Partitions, Rankings & Quantiles',
                    'id' => 'Partisi Window, Peringkat & Kuantil',
                ],
                'description' => [
                    'en' => 'Compute row-preserving benchmarks with OVER (PARTITION BY ...), rank ties cleanly with ROW_NUMBER/RANK/DENSE_RANK, and segment distributions with NTILE and PERCENT_RANK.',
                    'id' => 'Hitung tolok ukur tanpa menghilangkan baris memakai OVER (PARTITION BY ...), buat peringkat seri dengan ROW_NUMBER/RANK/DENSE_RANK, dan segmentasi distribusi lewat NTILE serta PERCENT_RANK.',
                ],
                'lessons' => [
                    self::lesson61WindowOverAndPartitionBy(),
                    self::lesson62RankingRowNumberRankDenseRank(),
                    self::lesson63BucketingNtileAndPercentRank(),
                ],
            ],
            [
                'slug' => 'offsets-running-totals-and-frames',
                'order_index' => 2,
                'title' => [
                    'en' => 'Period Offsets, Running Totals & Rolling Frames',
                    'id' => 'Offset Periode, Total Berjalan & Frame Bergerak',
                ],
                'description' => [
                    'en' => 'Measure day-over-day deltas with LAG/LEAD, track cumulative wallet spend with explicit ROWS frames, and build 3-day and 7-day rolling KPIs with named WINDOW definitions.',
                    'id' => 'Ukur selisih antar-periode memakai LAG/LEAD, lacak pengeluaran kumulatif dengan frame ROWS eksplisit, serta bangun KPI bergerak 3-hari dan 7-hari memakai klausa WINDOW.',
                ],
                'lessons' => [
                    self::lesson64LagLeadFirstAndLastValue(),
                    self::lesson65RunningTotalsAndCumulativeMetrics(),
                    self::lesson66SlidingWindowFrames(),
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson61WindowOverAndPartitionBy(): array
    {
        return [
            'slug' => 'window-over-and-partition-by',
            'order_index' => 1,
            'xp_reward' => 100,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Window Functions Tutorial', 'url' => 'https://www.postgresql.org/docs/current/tutorial-window.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Window Functions: OVER () & PARTITION BY',
                    'objectives_json' => [
                        'Contrast GROUP BY (which collapses rows) with OVER (...) (which appends group context to every row).',
                        'Scope window calculations per category or KYC tier using OVER (PARTITION BY ...).',
                        'Compute percentage-of-group and percentage-of-total shares without self-joins or subqueries.',
                    ],
                    'analogy_md' => "In `GROUP BY`, putting 10 wallets into 3 `kyc_tier` buckets crushes 10 individual rows down to 3 summary rows. You see the average balance per tier, but you lose the individual wallet names!\n\nA **window function** uses `OVER (...)` like a transparent lens laid across the table: every wallet stays on its own row, while `AVG(balance_idr) OVER (PARTITION BY kyc_tier)` peeks across peer wallets in the same tier and stamps the benchmark right beside `balance_idr`!",
                    'technical_md' => "```sql\n-- Compare each wallet to its KYC tier average AND platform average\nSELECT\n    id,\n    owner_name,\n    kyc_tier,\n    balance_idr,\n    ROUND(AVG(balance_idr) OVER (PARTITION BY kyc_tier), 0) AS tier_avg_balance,\n    ROUND(AVG(balance_idr) OVER (), 0) AS overall_avg_balance\nFROM wallets\nORDER BY id ASC;\n\n-- Share of category spend per settled transaction\nSELECT\n    wt.id,\n    m.category,\n    wt.amount_idr,\n    ROUND(wt.amount_idr * 100.0 / SUM(wt.amount_idr) OVER (PARTITION BY m.category), 2) AS pct_of_category\nFROM wallet_transactions wt\nINNER JOIN merchants m ON m.id = wt.merchant_id\nWHERE wt.status = 'settled'\nORDER BY wt.id ASC;\n```",
                    'examples_json' => [
                        ['title' => 'Wallet balance vs KYC tier average', 'sql' => 'SELECT id, owner_name, kyc_tier, balance_idr, ROUND(AVG(balance_idr) OVER (PARTITION BY kyc_tier), 0) AS tier_avg_balance FROM wallets ORDER BY id ASC;'],
                        ['title' => 'Share of overall platform wallet balance', 'sql' => 'SELECT id, owner_name, balance_idr, ROUND(balance_idr * 100.0 / SUM(balance_idr) OVER (), 2) AS pct_of_total_balance FROM wallets ORDER BY balance_idr DESC;'],
                        ['title' => 'Merchant share of settled transaction volume', 'sql' => "SELECT wt.id, m.name, m.category, wt.amount_idr, ROUND(wt.amount_idr * 100.0 / SUM(wt.amount_idr) OVER (PARTITION BY m.category), 2) AS pct_of_category FROM wallet_transactions wt INNER JOIN merchants m ON m.id = wt.merchant_id WHERE wt.status = 'settled' ORDER BY wt.id ASC;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Filtering a window function directly inside WHERE',
                            'wrong' => 'SELECT id, owner_name, balance_idr FROM wallets WHERE balance_idr > AVG(balance_idr) OVER (PARTITION BY kyc_tier);',
                            'right' => 'WITH ranked AS (SELECT id, owner_name, balance_idr, AVG(balance_idr) OVER (PARTITION BY kyc_tier) AS tier_avg FROM wallets) SELECT id, owner_name, balance_idr FROM ranked WHERE balance_idr > tier_avg;',
                            'note' => 'SQL evaluates `WHERE` before window functions run. Compute the window in a CTE first, then filter in the outer `WHERE`!',
                        ],
                        [
                            'title' => 'Forgetting * 100.0 during integer share division',
                            'wrong' => 'SELECT id, ROUND(balance_idr / SUM(balance_idr) OVER () * 100, 2) AS pct FROM wallets;',
                            'right' => 'SELECT id, ROUND(balance_idr * 100.0 / SUM(balance_idr) OVER (), 2) AS pct FROM wallets;',
                            'note' => 'Integer `balance_idr / SUM(...)` can lose precision or evaluate before scaling. Multiply by `100.0` first to force numeric division.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Window Function: OVER () & PARTITION BY',
                    'objectives_json' => [
                        'Membedakan GROUP BY (yang meringkas baris) dari OVER (...) (yang mempertahankan setiap baris sambil menambah konteks kelompok).',
                        'Membatasi cakupan perhitungan window per kategori atau tier KYC memakai OVER (PARTITION BY ...).',
                        'Menghitung porsi persentase terhadap grup maupun total keseluruhan tanpa self-join.',
                    ],
                    'analogy_md' => "Pada `GROUP BY`, 10 dompet yang dikelompokkan ke 3 `kyc_tier` menyusut menjadi hanya 3 baris ringkasan—kamu melihat rata-rata tiap tier, tetapi kehilangan nama masing-masing pemilik dompet!\n\nSebaliknya, **window function** memakai `OVER (...)` bak lensa transparan di atas tabel: setiap dompet tetap tampil di barisnya sendiri, sementara `AVG(balance_idr) OVER (PARTITION BY kyc_tier)` mengintip seluruh dompet di tier yang sama dan menempelkan tolok ukurnya tepat di sebelah `balance_idr`!",
                    'technical_md' => "```sql\n-- Bandingkan saldo tiap dompet terhadap rata-rata tier KYC & keseluruhan\nSELECT\n    id,\n    owner_name,\n    kyc_tier,\n    balance_idr,\n    ROUND(AVG(balance_idr) OVER (PARTITION BY kyc_tier), 0) AS tier_avg_balance,\n    ROUND(AVG(balance_idr) OVER (), 0) AS overall_avg_balance\nFROM wallets\nORDER BY id ASC;\n\n-- Porsi nominal tiap transaksi settled di dalam kategori merchant-nya\nSELECT\n    wt.id,\n    m.category,\n    wt.amount_idr,\n    ROUND(wt.amount_idr * 100.0 / SUM(wt.amount_idr) OVER (PARTITION BY m.category), 2) AS pct_of_category\nFROM wallet_transactions wt\nINNER JOIN merchants m ON m.id = wt.merchant_id\nWHERE wt.status = 'settled'\nORDER BY wt.id ASC;\n```",
                    'examples_json' => [
                        ['title' => 'Saldo dompet dibanding rata-rata tier KYC', 'sql' => 'SELECT id, owner_name, kyc_tier, balance_idr, ROUND(AVG(balance_idr) OVER (PARTITION BY kyc_tier), 0) AS tier_avg_balance FROM wallets ORDER BY id ASC;'],
                        ['title' => 'Porsi saldo dompet terhadap total platform', 'sql' => 'SELECT id, owner_name, balance_idr, ROUND(balance_idr * 100.0 / SUM(balance_idr) OVER (), 2) AS pct_of_total_balance FROM wallets ORDER BY balance_idr DESC;'],
                        ['title' => 'Porsi volume transaksi settled per kategori merchant', 'sql' => "SELECT wt.id, m.name, m.category, wt.amount_idr, ROUND(wt.amount_idr * 100.0 / SUM(wt.amount_idr) OVER (PARTITION BY m.category), 2) AS pct_of_category FROM wallet_transactions wt INNER JOIN merchants m ON m.id = wt.merchant_id WHERE wt.status = 'settled' ORDER BY wt.id ASC;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Menyaring window function langsung di klausa WHERE',
                            'wrong' => 'SELECT id, owner_name, balance_idr FROM wallets WHERE balance_idr > AVG(balance_idr) OVER (PARTITION BY kyc_tier);',
                            'right' => 'WITH ranked AS (SELECT id, owner_name, balance_idr, AVG(balance_idr) OVER (PARTITION BY kyc_tier) AS tier_avg FROM wallets) SELECT id, owner_name, balance_idr FROM ranked WHERE balance_idr > tier_avg;',
                            'note' => 'SQL mengeksekusi `WHERE` sebelum window function dihitung. Hitung window di dalam CTE lebih dulu, lalu saring di query luar!',
                        ],
                        [
                            'title' => 'Lupa * 100.0 saat membagi integer untuk persentase',
                            'wrong' => 'SELECT id, ROUND(balance_idr / SUM(balance_idr) OVER () * 100, 2) AS pct FROM wallets;',
                            'right' => 'SELECT id, ROUND(balance_idr * 100.0 / SUM(balance_idr) OVER (), 2) AS pct FROM wallets;',
                            'note' => 'Kalikan dengan `100.0` terlebih dahulu agar pembagian bersifat numerik presisi.',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => 'Task 1 (Guided): From `wallets`, select `id`, `owner_name`, `kyc_tier`, `balance_idr`, and `ROUND(AVG(balance_idr) OVER (PARTITION BY kyc_tier), 0) AS tier_avg_balance`, ordered by `id ASC`.',
                        'id' => 'Tugas 1 (Terbimbing): Dari `wallets`, pilih `id`, `owner_name`, `kyc_tier`, `balance_idr`, dan `ROUND(AVG(balance_idr) OVER (PARTITION BY kyc_tier), 0) AS tier_avg_balance`, urutkan `id ASC`.',
                    ],
                    'starter_sql' => "SELECT\n    id,\n    owner_name,\n    kyc_tier,\n    balance_idr,\n    ROUND(AVG(balance_idr) OVER (___), 0) AS tier_avg_balance\nFROM wallets\nORDER BY id ASC;",
                    'reference_solution_sql' => 'SELECT id, owner_name, kyc_tier, balance_idr, ROUND(AVG(balance_idr) OVER (PARTITION BY kyc_tier), 0) AS tier_avg_balance FROM wallets ORDER BY id ASC;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Use `PARTITION BY kyc_tier` inside `OVER (...)` so the average resets per KYC tier.',
                            'Keep `ROUND(..., 0) AS tier_avg_balance` so column names match.',
                            'Run `SELECT id, owner_name, kyc_tier, balance_idr, ROUND(AVG(balance_idr) OVER (PARTITION BY kyc_tier), 0) AS tier_avg_balance FROM wallets ORDER BY id ASC;`',
                        ],
                        'id' => [
                            'Gunakan `PARTITION BY kyc_tier` di dalam `OVER (...)` agar rata-rata dihitung per tier KYC.',
                            'Pertahankan `ROUND(..., 0) AS tier_avg_balance`.',
                            'Jalankan `SELECT id, owner_name, kyc_tier, balance_idr, ROUND(AVG(balance_idr) OVER (PARTITION BY kyc_tier), 0) AS tier_avg_balance FROM wallets ORDER BY id ASC;`',
                        ],
                    ],
                    'xp_reward' => 45,
                ],
                [
                    'prompt' => [
                        'en' => "Task 2 (Applied): Join `wallet_transactions wt` with `merchants m` for `wt.status = 'settled'`. Select `wt.id`, `m.category`, `wt.amount_idr`, and each transaction's share within its merchant category as `ROUND(wt.amount_idr * 100.0 / SUM(wt.amount_idr) OVER (PARTITION BY m.category), 2) AS pct_of_category`, ordered by `wt.id ASC`.",
                        'id' => "Tugas 2 (Terapan): Gabungkan `wallet_transactions wt` dengan `merchants m` khusus `wt.status = 'settled'`. Pilih `wt.id`, `m.category`, `wt.amount_idr`, serta porsi transaksi terhadap kategori merchant-nya memakai `ROUND(wt.amount_idr * 100.0 / SUM(wt.amount_idr) OVER (PARTITION BY m.category), 2) AS pct_of_category`, urutkan `wt.id ASC`.",
                    ],
                    'starter_sql' => "SELECT\n    wt.id,\n    m.category,\n    wt.amount_idr,\n    \nFROM wallet_transactions wt\nINNER JOIN merchants m ON m.id = wt.merchant_id\nWHERE wt.status = 'settled'\nORDER BY wt.id ASC;",
                    'reference_solution_sql' => "SELECT wt.id, m.category, wt.amount_idr, ROUND(wt.amount_idr * 100.0 / SUM(wt.amount_idr) OVER (PARTITION BY m.category), 2) AS pct_of_category FROM wallet_transactions wt INNER JOIN merchants m ON m.id = wt.merchant_id WHERE wt.status = 'settled' ORDER BY wt.id ASC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Compute the category total via `SUM(wt.amount_idr) OVER (PARTITION BY m.category)`.',
                            'Divide `wt.amount_idr * 100.0` by that category sum and wrap with `ROUND(..., 2) AS pct_of_category`.',
                            "Run `SELECT wt.id, m.category, wt.amount_idr, ROUND(wt.amount_idr * 100.0 / SUM(wt.amount_idr) OVER (PARTITION BY m.category), 2) AS pct_of_category FROM wallet_transactions wt INNER JOIN merchants m ON m.id = wt.merchant_id WHERE wt.status = 'settled' ORDER BY wt.id ASC;`",
                        ],
                        'id' => [
                            'Hitung total per kategori lewat `SUM(wt.amount_idr) OVER (PARTITION BY m.category)`.',
                            'Bagi `wt.amount_idr * 100.0` dengan total tersebut lalu bungkus dengan `ROUND(..., 2) AS pct_of_category`.',
                            "Jalankan `SELECT wt.id, m.category, wt.amount_idr, ROUND(wt.amount_idr * 100.0 / SUM(wt.amount_idr) OVER (PARTITION BY m.category), 2) AS pct_of_category FROM wallet_transactions wt INNER JOIN merchants m ON m.id = wt.merchant_id WHERE wt.status = 'settled' ORDER BY wt.id ASC;`",
                        ],
                    ],
                    'xp_reward' => 55,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'What is the main structural difference between `AVG(x)` with `GROUP BY` and `AVG(x) OVER (...)`?',
                        'id' => 'Apa perbedaan struktural utama antara `AVG(x)` dengan `GROUP BY` dan `AVG(x) OVER (...)`?',
                    ],
                    'options_json' => [
                        'en' => [
                            '`GROUP BY` collapses rows into one per group; `OVER (...)` preserves every input row',
                            '`OVER (...)` always returns only 1 row',
                            '`GROUP BY` cannot compute averages',
                            '`OVER (...)` automatically deletes `NULL` rows',
                        ],
                        'id' => [
                            '`GROUP BY` menciutkan baris menjadi satu per grup; `OVER (...)` mempertahankan setiap baris asli',
                            '`OVER (...)` selalu hanya mengembalikan 1 baris',
                            '`GROUP BY` tidak bisa menghitung rata-rata',
                            '`OVER (...)` otomatis menghapus baris `NULL`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Window functions compute group aggregates while keeping row-level granularity intact.',
                        'id' => 'Window function menghitung agregat kelompok tanpa menghilangkan detail baris.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'What does an empty `OVER ()` clause compute?',
                        'id' => 'Apa yang dihitung oleh klausa `OVER ()` yang kosong?',
                    ],
                    'options_json' => [
                        'en' => ['The window over the entire query result set as a single partition', 'A syntax error', 'Zero for every row', 'A random sample of 10 rows'],
                        'id' => ['Window yang mencakup seluruh hasil kueri sebagai satu partisi tunggal', 'Kesalahan sintaks', 'Nilai nol untuk semua baris', 'Sampel acak 10 baris'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Empty parentheses in `OVER ()` treat all rows passing `WHERE` as one grand partition.',
                        'id' => 'Tanda kurung kosong `OVER ()` memperlakukan seluruh baris lolos `WHERE` sebagai satu partisi utuh.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why can you not put `ROW_NUMBER() OVER (...) = 1` directly inside `WHERE`?',
                        'id' => 'Mengapa `ROW_NUMBER() OVER (...) = 1` tidak boleh ditaruh langsung di dalam `WHERE`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Window functions are evaluated after `WHERE`, `GROUP BY`, and `HAVING`, so filtering them requires a CTE or subquery',
                            'PostgreSQL forbids numbers in `WHERE`',
                            '`ROW_NUMBER()` only works in `DELETE` statements',
                            '`WHERE` runs after `ORDER BY`',
                        ],
                        'id' => [
                            'Window function baru dievaluasi sesudah `WHERE`, `GROUP BY`, dan `HAVING`, sehingga penyaringannya harus lewat CTE atau subquery',
                            'PostgreSQL melarang angka di `WHERE`',
                            '`ROW_NUMBER()` hanya berlaku di `DELETE`',
                            '`WHERE` berjalan sesudah `ORDER BY`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Wrap the window expression in a CTE first, then filter in the outer query `WHERE`.',
                        'id' => 'Bungkus ekspresi window di dalam CTE lebih dulu, lalu saring di `WHERE` kueri luar.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson62RankingRowNumberRankDenseRank(): array
    {
        return [
            'slug' => 'ranking-row-number-rank-dense-rank',
            'order_index' => 2,
            'xp_reward' => 100,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Window Function List (Ranking)', 'url' => 'https://www.postgresql.org/docs/current/functions-window.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Ranking & Top-N Per Group: ROW_NUMBER, RANK & DENSE_RANK',
                    'objectives_json' => [
                        'Predict how `ROW_NUMBER()`, `RANK()`, and `DENSE_RANK()` behave when values tie.',
                        'Enforce deterministic tie-breakers inside `ORDER BY` so `ROW_NUMBER()` stays reproducible.',
                        'Solve the classic "Top-N per category/wallet" analytics pattern with a CTE and `WHERE rn <= N`.',
                    ],
                    'analogy_md' => "Suppose two merchants charge the exact same fee (`70 bps`). How should a leaderboard number them?\n\n- `ROW_NUMBER()`: hands out unique tickets `1, 2, 3, 4` even on a tie—always add a unique column like `id ASC` to break ties cleanly.\n- `RANK()`: Olympics style! Two silver ties share `4, 4`, and the next rank **skips** to `6`.\n- `DENSE_RANK()`: compact tiers `4, 4, 5` with **zero gaps**.\n\nPair `ROW_NUMBER() OVER (PARTITION BY ... ORDER BY ...)` with a CTE and `WHERE rn <= 2` to extract Top-N leaders inside every group!",
                    'technical_md' => "```sql\n-- 1. Compare all three ranking functions on merchant fee_bps (notice ties at 70!)\nSELECT\n    id,\n    name,\n    fee_bps,\n    ROW_NUMBER() OVER (ORDER BY fee_bps DESC, id ASC) AS row_num,\n    RANK() OVER (ORDER BY fee_bps DESC) AS rnk,\n    DENSE_RANK() OVER (ORDER BY fee_bps DESC) AS dense_rnk\nFROM merchants\nORDER BY fee_bps DESC, id ASC;\n\n-- 2. Top-N per group: Top 2 highest settled transactions per wallet\nWITH ranked_tx AS (\n    SELECT\n        wallet_id,\n        id AS tx_id,\n        amount_idr,\n        ROW_NUMBER() OVER (PARTITION BY wallet_id ORDER BY amount_idr DESC, id ASC) AS rn\n    FROM wallet_transactions\n    WHERE status = 'settled'\n)\nSELECT wallet_id, tx_id, amount_idr, rn\nFROM ranked_tx\nWHERE rn <= 2\nORDER BY wallet_id ASC, rn ASC;\n```",
                    'examples_json' => [
                        ['title' => 'ROW_NUMBER vs RANK vs DENSE_RANK on merchants', 'sql' => 'SELECT id, name, fee_bps, ROW_NUMBER() OVER (ORDER BY fee_bps DESC, id ASC) AS row_num, RANK() OVER (ORDER BY fee_bps DESC) AS rnk, DENSE_RANK() OVER (ORDER BY fee_bps DESC) AS dense_rnk FROM merchants ORDER BY fee_bps DESC, id ASC;'],
                        ['title' => 'Top 1 latest transaction per wallet', 'sql' => 'WITH latest AS (SELECT wallet_id, id, amount_idr, tx_at, ROW_NUMBER() OVER (PARTITION BY wallet_id ORDER BY tx_at DESC, id DESC) AS rn FROM wallet_transactions) SELECT wallet_id, id, amount_idr, tx_at FROM latest WHERE rn = 1 ORDER BY wallet_id ASC;'],
                        ['title' => 'Top 2 settled transactions per wallet', 'sql' => "WITH ranked_tx AS (SELECT wallet_id, id AS tx_id, amount_idr, ROW_NUMBER() OVER (PARTITION BY wallet_id ORDER BY amount_idr DESC, id ASC) AS rn FROM wallet_transactions WHERE status = 'settled') SELECT wallet_id, tx_id, amount_idr, rn FROM ranked_tx WHERE rn <= 2 ORDER BY wallet_id ASC, rn ASC;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Omitting a tie-breaker inside ROW_NUMBER()',
                            'wrong' => 'SELECT id, name, fee_bps, ROW_NUMBER() OVER (ORDER BY fee_bps DESC) AS rn FROM merchants;',
                            'right' => 'SELECT id, name, fee_bps, ROW_NUMBER() OVER (ORDER BY fee_bps DESC, id ASC) AS rn FROM merchants;',
                            'note' => 'Merchants 1 and 9 both have `fee_bps = 70`. Adding `, id ASC` guarantees a deterministic rank every run.',
                        ],
                        [
                            'title' => 'Using LIMIT instead of PARTITION BY for Top-N per group',
                            'wrong' => 'SELECT wallet_id, id, amount_idr FROM wallet_transactions ORDER BY amount_idr DESC LIMIT 2;',
                            'right' => 'WITH r AS (SELECT wallet_id, id, amount_idr, ROW_NUMBER() OVER (PARTITION BY wallet_id ORDER BY amount_idr DESC, id ASC) AS rn FROM wallet_transactions) SELECT wallet_id, id, amount_idr FROM r WHERE rn <= 2;',
                            'note' => '`LIMIT 2` returns only 2 rows across the whole table, not 2 rows per wallet!',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Ranking & Top-N per Grup: ROW_NUMBER, RANK & DENSE_RANK',
                    'objectives_json' => [
                        'Membedakan perilaku `ROW_NUMBER()`, `RANK()`, dan `DENSE_RANK()` saat muncul nilai seri.',
                        'Menambahkan tie-breaker deterministik di dalam `ORDER BY` agar `ROW_NUMBER()` selalu konsisten.',
                        'Menyelesaikan pola analitik klasik Top-N per grup memakai CTE dan `WHERE rn <= N`.',
                    ],
                    'analogy_md' => "Misalkan dua merchant memiliki biaya yang persis sama (`70 bps`). Bagaimana papan peringkat memberi nomor?\n\n- `ROW_NUMBER()`: memberi nomor unik `1, 2, 3, 4` bahkan saat seri—selalu tambahkan kolom unik seperti `id ASC` sebagai penentu!\n- `RANK()`: gaya Olimpiade! Nilai seri berbagi posisi `4, 4`, lalu peringkat berikutnya **melompat** ke `6`.\n- `DENSE_RANK()`: nomor rapat `4, 4, 5` **tanpa celah**.\n\nGabungkan `ROW_NUMBER() OVER (PARTITION BY ... ORDER BY ...)` dengan CTE dan `WHERE rn <= 2` untuk menarik Top-N pemimpin di setiap grup!",
                    'technical_md' => "```sql\n-- 1. Bandingkan ketiga fungsi peringkat pada fee_bps merchant\nSELECT\n    id,\n    name,\n    fee_bps,\n    ROW_NUMBER() OVER (ORDER BY fee_bps DESC, id ASC) AS row_num,\n    RANK() OVER (ORDER BY fee_bps DESC) AS rnk,\n    DENSE_RANK() OVER (ORDER BY fee_bps DESC) AS dense_rnk\nFROM merchants\nORDER BY fee_bps DESC, id ASC;\n\n-- 2. Top-N per grup: 2 transaksi settled terbesar tiap dompet\nWITH ranked_tx AS (\n    SELECT\n        wallet_id,\n        id AS tx_id,\n        amount_idr,\n        ROW_NUMBER() OVER (PARTITION BY wallet_id ORDER BY amount_idr DESC, id ASC) AS rn\n    FROM wallet_transactions\n    WHERE status = 'settled'\n)\nSELECT wallet_id, tx_id, amount_idr, rn\nFROM ranked_tx\nWHERE rn <= 2\nORDER BY wallet_id ASC, rn ASC;\n```",
                    'examples_json' => [
                        ['title' => 'ROW_NUMBER vs RANK vs DENSE_RANK pada merchants', 'sql' => 'SELECT id, name, fee_bps, ROW_NUMBER() OVER (ORDER BY fee_bps DESC, id ASC) AS row_num, RANK() OVER (ORDER BY fee_bps DESC) AS rnk, DENSE_RANK() OVER (ORDER BY fee_bps DESC) AS dense_rnk FROM merchants ORDER BY fee_bps DESC, id ASC;'],
                        ['title' => '1 transaksi paling baru tiap dompet', 'sql' => 'WITH latest AS (SELECT wallet_id, id, amount_idr, tx_at, ROW_NUMBER() OVER (PARTITION BY wallet_id ORDER BY tx_at DESC, id DESC) AS rn FROM wallet_transactions) SELECT wallet_id, id, amount_idr, tx_at FROM latest WHERE rn = 1 ORDER BY wallet_id ASC;'],
                        ['title' => 'Top 2 transaksi settled terbesar tiap dompet', 'sql' => "WITH ranked_tx AS (SELECT wallet_id, id AS tx_id, amount_idr, ROW_NUMBER() OVER (PARTITION BY wallet_id ORDER BY amount_idr DESC, id ASC) AS rn FROM wallet_transactions WHERE status = 'settled') SELECT wallet_id, tx_id, amount_idr, rn FROM ranked_tx WHERE rn <= 2 ORDER BY wallet_id ASC, rn ASC;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Lupa menambahkan tie-breaker pada ROW_NUMBER()',
                            'wrong' => 'SELECT id, name, fee_bps, ROW_NUMBER() OVER (ORDER BY fee_bps DESC) AS rn FROM merchants;',
                            'right' => 'SELECT id, name, fee_bps, ROW_NUMBER() OVER (ORDER BY fee_bps DESC, id ASC) AS rn FROM merchants;',
                            'note' => 'Merchant 1 dan 9 sama-sama punya `fee_bps = 70`. Tambahan `, id ASC` menjamin urutan stabil.',
                        ],
                        [
                            'title' => 'Memakai LIMIT untuk mencari Top-N per grup',
                            'wrong' => 'SELECT wallet_id, id, amount_idr FROM wallet_transactions ORDER BY amount_idr DESC LIMIT 2;',
                            'right' => 'WITH r AS (SELECT wallet_id, id, amount_idr, ROW_NUMBER() OVER (PARTITION BY wallet_id ORDER BY amount_idr DESC, id ASC) AS rn FROM wallet_transactions) SELECT wallet_id, id, amount_idr FROM r WHERE rn <= 2;',
                            'note' => '`LIMIT 2` hanya mengembalikan 2 baris dari seluruh tabel, bukan 2 baris per dompet!',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => 'Task 1 (Guided): Select `id`, `name`, `category`, `fee_bps`, plus `ROW_NUMBER() OVER (ORDER BY fee_bps DESC, id ASC) AS row_num`, `RANK() OVER (ORDER BY fee_bps DESC) AS rnk`, and `DENSE_RANK() OVER (ORDER BY fee_bps DESC) AS dense_rnk` from `merchants`, ordered by `fee_bps DESC, id ASC`.',
                        'id' => 'Tugas 1 (Terbimbing): Pilih `id`, `name`, `category`, `fee_bps`, lalu `ROW_NUMBER() OVER (ORDER BY fee_bps DESC, id ASC) AS row_num`, `RANK() OVER (ORDER BY fee_bps DESC) AS rnk`, dan `DENSE_RANK() OVER (ORDER BY fee_bps DESC) AS dense_rnk` dari `merchants`, urutkan `fee_bps DESC, id ASC`.',
                    ],
                    'starter_sql' => "SELECT\n    id,\n    name,\n    category,\n    fee_bps,\n    ROW_NUMBER() OVER (ORDER BY fee_bps DESC, id ASC) AS row_num,\n    \nFROM merchants\nORDER BY fee_bps DESC, id ASC;",
                    'reference_solution_sql' => 'SELECT id, name, category, fee_bps, ROW_NUMBER() OVER (ORDER BY fee_bps DESC, id ASC) AS row_num, RANK() OVER (ORDER BY fee_bps DESC) AS rnk, DENSE_RANK() OVER (ORDER BY fee_bps DESC) AS dense_rnk FROM merchants ORDER BY fee_bps DESC, id ASC;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Add `RANK() OVER (ORDER BY fee_bps DESC) AS rnk`.',
                            'Add `DENSE_RANK() OVER (ORDER BY fee_bps DESC) AS dense_rnk`.',
                            'Run `SELECT id, name, category, fee_bps, ROW_NUMBER() OVER (ORDER BY fee_bps DESC, id ASC) AS row_num, RANK() OVER (ORDER BY fee_bps DESC) AS rnk, DENSE_RANK() OVER (ORDER BY fee_bps DESC) AS dense_rnk FROM merchants ORDER BY fee_bps DESC, id ASC;`',
                        ],
                        'id' => [
                            'Tambahkan `RANK() OVER (ORDER BY fee_bps DESC) AS rnk`.',
                            'Tambahkan `DENSE_RANK() OVER (ORDER BY fee_bps DESC) AS dense_rnk`.',
                            'Jalankan `SELECT id, name, category, fee_bps, ROW_NUMBER() OVER (ORDER BY fee_bps DESC, id ASC) AS row_num, RANK() OVER (ORDER BY fee_bps DESC) AS rnk, DENSE_RANK() OVER (ORDER BY fee_bps DESC) AS dense_rnk FROM merchants ORDER BY fee_bps DESC, id ASC;`',
                        ],
                    ],
                    'xp_reward' => 45,
                ],
                [
                    'prompt' => [
                        'en' => "Task 2 (Applied): Using a CTE on `wallet_transactions` filtered by `status = 'settled'`, rank each wallet's transactions using `ROW_NUMBER() OVER (PARTITION BY wallet_id ORDER BY amount_idr DESC, id ASC) AS rn`, and return `wallet_id`, `id AS tx_id`, `amount_idr`, and `rn` for `rn <= 2`, ordered by `wallet_id ASC, rn ASC`.",
                        'id' => "Tugas 2 (Terapan): Memakai CTE pada `wallet_transactions` khusus `status = 'settled'`, beri peringkat transaksi per dompet memakai `ROW_NUMBER() OVER (PARTITION BY wallet_id ORDER BY amount_idr DESC, id ASC) AS rn`, lalu kembalikan `wallet_id`, `id AS tx_id`, `amount_idr`, dan `rn` untuk `rn <= 2`, urutkan `wallet_id ASC, rn ASC`.",
                    ],
                    'starter_sql' => "WITH ranked_tx AS (\n    \n)\nSELECT wallet_id, tx_id, amount_idr, rn\nFROM ranked_tx\nWHERE rn <= 2\nORDER BY wallet_id ASC, rn ASC;",
                    'reference_solution_sql' => "WITH ranked_tx AS (SELECT wallet_id, id AS tx_id, amount_idr, ROW_NUMBER() OVER (PARTITION BY wallet_id ORDER BY amount_idr DESC, id ASC) AS rn FROM wallet_transactions WHERE status = 'settled') SELECT wallet_id, tx_id, amount_idr, rn FROM ranked_tx WHERE rn <= 2 ORDER BY wallet_id ASC, rn ASC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            "Inside `ranked_tx`, filter `WHERE status = 'settled'` and select `wallet_id, id AS tx_id, amount_idr`.",
                            'Compute `ROW_NUMBER() OVER (PARTITION BY wallet_id ORDER BY amount_idr DESC, id ASC) AS rn`.',
                            "Run `WITH ranked_tx AS (SELECT wallet_id, id AS tx_id, amount_idr, ROW_NUMBER() OVER (PARTITION BY wallet_id ORDER BY amount_idr DESC, id ASC) AS rn FROM wallet_transactions WHERE status = 'settled') SELECT wallet_id, tx_id, amount_idr, rn FROM ranked_tx WHERE rn <= 2 ORDER BY wallet_id ASC, rn ASC;`",
                        ],
                        'id' => [
                            "Di dalam `ranked_tx`, saring `WHERE status = 'settled'` dan pilih `wallet_id, id AS tx_id, amount_idr`.",
                            'Hitung `ROW_NUMBER() OVER (PARTITION BY wallet_id ORDER BY amount_idr DESC, id ASC) AS rn`.',
                            "Jalankan `WITH ranked_tx AS (SELECT wallet_id, id AS tx_id, amount_idr, ROW_NUMBER() OVER (PARTITION BY wallet_id ORDER BY amount_idr DESC, id ASC) AS rn FROM wallet_transactions WHERE status = 'settled') SELECT wallet_id, tx_id, amount_idr, rn FROM ranked_tx WHERE rn <= 2 ORDER BY wallet_id ASC, rn ASC;`",
                        ],
                    ],
                    'xp_reward' => 55,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'If two rows tie for 2nd place (`100, 90, 90, 80`), what ranks does `RANK()` assign?',
                        'id' => 'Jika dua baris seri di posisi ke-2 (`100, 90, 90, 80`), peringkat berapa saja yang diberikan `RANK()`?',
                    ],
                    'options_json' => [
                        'en' => ['1, 2, 2, 4', '1, 2, 2, 3', '1, 2, 3, 4', '1, 3, 3, 4'],
                        'id' => ['1, 2, 2, 4', '1, 2, 2, 3', '1, 2, 3, 4', '1, 3, 3, 4'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`RANK()` leaves a gap after ties (`1, 2, 2, 4`), whereas `DENSE_RANK()` produces `1, 2, 2, 3`.',
                        'id' => '`RANK()` melompati nomor sesudah seri (`1, 2, 2, 4`), sedangkan `DENSE_RANK()` menghasilkan `1, 2, 2, 3`.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why should `ORDER BY` inside `ROW_NUMBER()` end with a unique column like `id`?',
                        'id' => 'Mengapa `ORDER BY` di dalam `ROW_NUMBER()` sebaiknya diakhiri kolom unik seperti `id`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'To break ties deterministically so the same row always gets the same row number',
                            'Because `ROW_NUMBER()` fails without `id`',
                            'To automatically remove duplicate rows',
                            'To speed up `DELETE` queries',
                        ],
                        'id' => [
                            'Sebagai tie-breaker deterministik agar baris yang sama selalu mendapat nomor urut yang sama',
                            'Karena `ROW_NUMBER()` pasti error tanpa `id`',
                            'Untuk menghapus baris duplikat otomatis',
                            'Untuk mempercepat kueri `DELETE`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Without a unique tie-breaker, tied rows can swap `ROW_NUMBER()` across query runs.',
                        'id' => 'Tanpa tie-breaker unik, baris bernilai sama bisa bertukar nomor urut antar-eksekusi.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Which ranking function never produces gaps (`1, 2, 2, 3`) on tied scores?',
                        'id' => 'Fungsi peringkat mana yang tidak pernah membuat celah nomor (`1, 2, 2, 3`) saat nilai seri?',
                    ],
                    'options_json' => [
                        'en' => ['`DENSE_RANK()`', '`RANK()`', '`NTILE(3)`', '`PERCENT_RANK()`'],
                        'id' => ['`DENSE_RANK()`', '`RANK()`', '`NTILE(3)`', '`PERCENT_RANK()`'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`DENSE_RANK()` increments by 1 without skipping positions after ties.',
                        'id' => '`DENSE_RANK()` menaikkan peringkat tepat 1 langkah tanpa melompati angka sesudah seri.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson63BucketingNtileAndPercentRank(): array
    {
        return [
            'slug' => 'bucketing-ntile-and-percent-rank',
            'order_index' => 3,
            'xp_reward' => 100,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Window Functions (NTILE, PERCENT_RANK, CUME_DIST)', 'url' => 'https://www.postgresql.org/docs/current/functions-window.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Distributions, Quartiles & Percentiles: NTILE, PERCENT_RANK & CUME_DIST',
                    'objectives_json' => [
                        'Split ordered populations into equal-sized quartiles, quintiles, or deciles using `NTILE(n)`.',
                        'Measure relative standing from `0.00` to `1.00` using `PERCENT_RANK()` and `CUME_DIST()`.',
                        'Remember why PostgreSQL `ROUND(expr::NUMERIC, 2)` requires casting `double precision` window outputs to `NUMERIC`.',
                    ],
                    'analogy_md' => "Product and growth teams love segmentation: *\"Put our wallets into 4 tiers by balance—top 25% VIPs in Quartile 1 down to Quartile 4\"* or *\"What percentile is each wallet at?\"*\n\n- `NTILE(4) OVER (ORDER BY balance_idr DESC, id ASC)` slices 10 wallets as evenly as possible into 4 buckets (`3, 3, 2, 2` rows).\n- `PERCENT_RANK()` computes `(rank - 1) / (total_rows - 1)` from `0.0` (lowest) to `1.0` (highest).\n- `CUME_DIST()` tells you the fraction of rows **less than or equal to** the current row (`<= 1.0`, never `0.0`).",
                    'technical_md' => "```sql\n-- 1. Balance quartiles (1 = highest balance quartile, 4 = lowest)\nSELECT\n    id,\n    owner_name,\n    balance_idr,\n    NTILE(4) OVER (ORDER BY balance_idr DESC, id ASC) AS balance_quartile\nFROM wallets\nORDER BY balance_quartile ASC, balance_idr DESC, id ASC;\n\n-- 2. Percentile standing (cast double precision to NUMERIC before ROUND!)\nSELECT\n    id,\n    owner_name,\n    balance_idr,\n    ROUND(PERCENT_RANK() OVER (ORDER BY balance_idr ASC)::NUMERIC, 2) AS pct_rank,\n    ROUND(CUME_DIST() OVER (ORDER BY balance_idr ASC)::NUMERIC, 2) AS cum_dist\nFROM wallets\nORDER BY balance_idr ASC, id ASC;\n```",
                    'examples_json' => [
                        ['title' => 'Segment wallets into 4 balance quartiles', 'sql' => 'SELECT id, owner_name, balance_idr, NTILE(4) OVER (ORDER BY balance_idr DESC, id ASC) AS balance_quartile FROM wallets ORDER BY balance_quartile ASC, balance_idr DESC, id ASC;'],
                        ['title' => 'PERCENT_RANK and CUME_DIST across wallet balances', 'sql' => 'SELECT id, owner_name, balance_idr, ROUND(PERCENT_RANK() OVER (ORDER BY balance_idr ASC)::NUMERIC, 2) AS pct_rank, ROUND(CUME_DIST() OVER (ORDER BY balance_idr ASC)::NUMERIC, 2) AS cum_dist FROM wallets ORDER BY balance_idr ASC, id ASC;'],
                        ['title' => 'Summarize min and max balance per quartile with a CTE', 'sql' => 'WITH q AS (SELECT balance_idr, NTILE(4) OVER (ORDER BY balance_idr DESC, id ASC) AS quartile FROM wallets) SELECT quartile, COUNT(*) AS wallet_count, MIN(balance_idr) AS min_bal, MAX(balance_idr) AS max_bal FROM q GROUP BY quartile ORDER BY quartile ASC;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Calling ROUND(PERCENT_RANK() ..., 2) without ::NUMERIC cast in PostgreSQL',
                            'wrong' => 'SELECT id, ROUND(PERCENT_RANK() OVER (ORDER BY balance_idr), 2) FROM wallets;',
                            'right' => 'SELECT id, ROUND(PERCENT_RANK() OVER (ORDER BY balance_idr)::NUMERIC, 2) FROM wallets;',
                            'note' => '`PERCENT_RANK()` and `CUME_DIST()` return `double precision`, and PostgreSQL `ROUND(x, digits)` only accepts `NUMERIC`!',
                        ],
                        [
                            'title' => 'Assuming NTILE(4) puts identical values into the same bucket',
                            'wrong' => '-- Expecting NTILE(4) never to split tied values across quartiles',
                            'right' => 'SELECT id, NTILE(4) OVER (ORDER BY balance_idr DESC, id ASC) AS q FROM wallets;',
                            'note' => '`NTILE` splits **row counts** equally, even if tied values straddle a bucket boundary. Use `PERCENT_RANK()` when ties must share one score.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Distribusi, Kuartil & Persentil: NTILE, PERCENT_RANK & CUME_DIST',
                    'objectives_json' => [
                        'Membagi populasi terurut menjadi kuartil, kuintil, atau desil sama rata memakai `NTILE(n)`.',
                        'Mengukur posisi persentil relatif dari `0.00` hingga `1.00` memakai `PERCENT_RANK()` dan `CUME_DIST()`.',
                        'Mengingat alasan PostgreSQL mewajibkan cast `::NUMERIC` pada `ROUND(PERCENT_RANK() ...::NUMERIC, 2)`.',
                    ],
                    'analogy_md' => "Tim produk sering meminta segmentasi: *\"Kelompokkan dompet menjadi 4 kuartil berdasarkan saldo—25% saldo tertinggi di Kuartil 1 hingga Kuartil 4\"* atau *\"Ada di persentil berapa tiap dompet?\"*\n\n- `NTILE(4) OVER (ORDER BY balance_idr DESC, id ASC)` membagi 10 dompet serata mungkin ke 4 ember (`3, 3, 2, 2` baris).\n- `PERCENT_RANK()` menghitung `(rank - 1) / (total_baris - 1)` dari `0.0` sampai `1.0`.\n- `CUME_DIST()` menghitung proporsi baris yang nilainya **kurang dari atau sama dengan** baris saat ini.",
                    'technical_md' => "```sql\n-- 1. Kuartil saldo dompet (1 = kuartil saldo tertinggi, 4 = terendah)\nSELECT\n    id,\n    owner_name,\n    balance_idr,\n    NTILE(4) OVER (ORDER BY balance_idr DESC, id ASC) AS balance_quartile\nFROM wallets\nORDER BY balance_quartile ASC, balance_idr DESC, id ASC;\n\n-- 2. Peringkat persentil (cast ke NUMERIC sebelum memanggil ROUND!)\nSELECT\n    id,\n    owner_name,\n    balance_idr,\n    ROUND(PERCENT_RANK() OVER (ORDER BY balance_idr ASC)::NUMERIC, 2) AS pct_rank,\n    ROUND(CUME_DIST() OVER (ORDER BY balance_idr ASC)::NUMERIC, 2) AS cum_dist\nFROM wallets\nORDER BY balance_idr ASC, id ASC;\n```",
                    'examples_json' => [
                        ['title' => 'Bagi dompet menjadi 4 kuartil saldo', 'sql' => 'SELECT id, owner_name, balance_idr, NTILE(4) OVER (ORDER BY balance_idr DESC, id ASC) AS balance_quartile FROM wallets ORDER BY balance_quartile ASC, balance_idr DESC, id ASC;'],
                        ['title' => 'PERCENT_RANK dan CUME_DIST saldo dompet', 'sql' => 'SELECT id, owner_name, balance_idr, ROUND(PERCENT_RANK() OVER (ORDER BY balance_idr ASC)::NUMERIC, 2) AS pct_rank, ROUND(CUME_DIST() OVER (ORDER BY balance_idr ASC)::NUMERIC, 2) AS cum_dist FROM wallets ORDER BY balance_idr ASC, id ASC;'],
                        ['title' => 'Ringkas rentang saldo minimum & maksimum per kuartil', 'sql' => 'WITH q AS (SELECT balance_idr, NTILE(4) OVER (ORDER BY balance_idr DESC, id ASC) AS quartile FROM wallets) SELECT quartile, COUNT(*) AS wallet_count, MIN(balance_idr) AS min_bal, MAX(balance_idr) AS max_bal FROM q GROUP BY quartile ORDER BY quartile ASC;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Memanggil ROUND(PERCENT_RANK() ..., 2) tanpa ::NUMERIC di PostgreSQL',
                            'wrong' => 'SELECT id, ROUND(PERCENT_RANK() OVER (ORDER BY balance_idr), 2) FROM wallets;',
                            'right' => 'SELECT id, ROUND(PERCENT_RANK() OVER (ORDER BY balance_idr)::NUMERIC, 2) FROM wallets;',
                            'note' => '`PERCENT_RANK()` dan `CUME_DIST()` bertipe `double precision`, sedangkan `ROUND(x, d)` butuh `NUMERIC`!',
                        ],
                        [
                            'title' => 'Mengira NTILE(4) menjaga nilai kembar tetap satu ember',
                            'wrong' => '-- Mengasumsikan NTILE tidak pernah membelah nilai seri di perbatasan kuartil',
                            'right' => 'SELECT id, NTILE(4) OVER (ORDER BY balance_idr DESC, id ASC) AS q FROM wallets;',
                            'note' => '`NTILE` membagi **jumlah baris** secara merata. Gunakan `PERCENT_RANK()` jika nilai kembar wajib punya skor identik.',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => 'Task 1 (Guided): Assign each wallet a quartile from 1 (highest balance) to 4 (lowest) using `NTILE(4) OVER (ORDER BY balance_idr DESC, id ASC) AS balance_quartile`. Select `id`, `owner_name`, `balance_idr`, `balance_quartile` from `wallets`, ordered by `balance_quartile ASC, balance_idr DESC, id ASC`.',
                        'id' => 'Tugas 1 (Terbimbing): Beri setiap dompet nomor kuartil dari 1 (saldo tertinggi) sampai 4 (terendah) memakai `NTILE(4) OVER (ORDER BY balance_idr DESC, id ASC) AS balance_quartile`. Pilih `id`, `owner_name`, `balance_idr`, `balance_quartile` dari `wallets`, urutkan `balance_quartile ASC, balance_idr DESC, id ASC`.',
                    ],
                    'starter_sql' => "SELECT\n    id,\n    owner_name,\n    balance_idr,\n    \nFROM wallets\nORDER BY balance_quartile ASC, balance_idr DESC, id ASC;",
                    'reference_solution_sql' => 'SELECT id, owner_name, balance_idr, NTILE(4) OVER (ORDER BY balance_idr DESC, id ASC) AS balance_quartile FROM wallets ORDER BY balance_quartile ASC, balance_idr DESC, id ASC;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Call `NTILE(4) OVER (...)` with `ORDER BY balance_idr DESC, id ASC`.',
                            'Alias the column `AS balance_quartile`.',
                            'Run `SELECT id, owner_name, balance_idr, NTILE(4) OVER (ORDER BY balance_idr DESC, id ASC) AS balance_quartile FROM wallets ORDER BY balance_quartile ASC, balance_idr DESC, id ASC;`',
                        ],
                        'id' => [
                            'Panggil `NTILE(4) OVER (...)` dengan `ORDER BY balance_idr DESC, id ASC`.',
                            'Beri alias `AS balance_quartile`.',
                            'Jalankan `SELECT id, owner_name, balance_idr, NTILE(4) OVER (ORDER BY balance_idr DESC, id ASC) AS balance_quartile FROM wallets ORDER BY balance_quartile ASC, balance_idr DESC, id ASC;`',
                        ],
                    ],
                    'xp_reward' => 45,
                ],
                [
                    'prompt' => [
                        'en' => 'Task 2 (Applied): From `wallets`, compute `id`, `owner_name`, `balance_idr`, `ROUND(PERCENT_RANK() OVER (ORDER BY balance_idr ASC)::NUMERIC, 2) AS pct_rank`, and `ROUND(CUME_DIST() OVER (ORDER BY balance_idr ASC)::NUMERIC, 2) AS cum_dist`, ordered by `balance_idr ASC, id ASC`.',
                        'id' => 'Tugas 2 (Terapan): Dari `wallets`, hitung `id`, `owner_name`, `balance_idr`, `ROUND(PERCENT_RANK() OVER (ORDER BY balance_idr ASC)::NUMERIC, 2) AS pct_rank`, serta `ROUND(CUME_DIST() OVER (ORDER BY balance_idr ASC)::NUMERIC, 2) AS cum_dist`, urutkan `balance_idr ASC, id ASC`.',
                    ],
                    'starter_sql' => "SELECT\n    id,\n    owner_name,\n    balance_idr,\n    \nFROM wallets\nORDER BY balance_idr ASC, id ASC;",
                    'reference_solution_sql' => 'SELECT id, owner_name, balance_idr, ROUND(PERCENT_RANK() OVER (ORDER BY balance_idr ASC)::NUMERIC, 2) AS pct_rank, ROUND(CUME_DIST() OVER (ORDER BY balance_idr ASC)::NUMERIC, 2) AS cum_dist FROM wallets ORDER BY balance_idr ASC, id ASC;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Remember to cast `PERCENT_RANK() OVER (...)::NUMERIC` and `CUME_DIST() OVER (...)::NUMERIC` before `ROUND(..., 2)`.',
                            'Order both windows by `balance_idr ASC`.',
                            'Run `SELECT id, owner_name, balance_idr, ROUND(PERCENT_RANK() OVER (ORDER BY balance_idr ASC)::NUMERIC, 2) AS pct_rank, ROUND(CUME_DIST() OVER (ORDER BY balance_idr ASC)::NUMERIC, 2) AS cum_dist FROM wallets ORDER BY balance_idr ASC, id ASC;`',
                        ],
                        'id' => [
                            'Ingat cast `PERCENT_RANK() OVER (...)::NUMERIC` dan `CUME_DIST() OVER (...)::NUMERIC` sebelum `ROUND(..., 2)`.',
                            'Urutkan kedua window dengan `ORDER BY balance_idr ASC`.',
                            'Jalankan `SELECT id, owner_name, balance_idr, ROUND(PERCENT_RANK() OVER (ORDER BY balance_idr ASC)::NUMERIC, 2) AS pct_rank, ROUND(CUME_DIST() OVER (ORDER BY balance_idr ASC)::NUMERIC, 2) AS cum_dist FROM wallets ORDER BY balance_idr ASC, id ASC;`',
                        ],
                    ],
                    'xp_reward' => 55,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'If 10 rows are passed to `NTILE(4)`, how many rows go into each bucket (`1, 2, 3, 4`)?',
                        'id' => 'Jika 10 baris dibagi memakai `NTILE(4)`, berapa baris isi tiap ember (`1, 2, 3, 4`)?',
                    ],
                    'options_json' => [
                        'en' => ['`3, 3, 2, 2` (larger buckets come first)', '`2, 2, 3, 3`', '`4, 4, 2, 0`', 'PostgreSQL throws an error because 10 is not divisible by 4'],
                        'id' => ['`3, 3, 2, 2` (ember lebih besar ditaruh di awal)', '`2, 2, 3, 3`', '`4, 4, 2, 0`', 'PostgreSQL error karena 10 tidak habis dibagi 4'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'PostgreSQL distributes remainder rows one each to the leading buckets (`3, 3, 2, 2`).',
                        'id' => 'PostgreSQL membagikan sisa pembagian ke ember terdepan satu per satu (`3, 3, 2, 2`).',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why does `ROUND(PERCENT_RANK() OVER (ORDER BY x), 2)` fail without `::NUMERIC` in PostgreSQL?',
                        'id' => 'Mengapa `ROUND(PERCENT_RANK() OVER (ORDER BY x), 2)` gagal tanpa `::NUMERIC` di PostgreSQL?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Two-argument `ROUND(value, scale)` requires `NUMERIC`, while `PERCENT_RANK()` returns `double precision`',
                            '`PERCENT_RANK()` returns a `TEXT` string',
                            '`ROUND()` cannot run in the same `SELECT` as window functions',
                            'Decimal rounding requires `CAST AS INT`',
                        ],
                        'id' => [
                            '`ROUND(value, scale)` dua argumen mewajibkan tipe `NUMERIC`, sedangkan `PERCENT_RANK()` mengembalikan `double precision`',
                            '`PERCENT_RANK()` mengembalikan teks `TEXT`',
                            '`ROUND()` tidak boleh dipakai bersama window function',
                            'Pembulatan desimal butuh `CAST AS INT`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Cast `double precision` outputs with `::NUMERIC` before calling two-argument `ROUND(..., 2)`.',
                        'id' => 'Ubah tipe `double precision` memakai `::NUMERIC` sebelum memanggil `ROUND(..., 2)`.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'What is the minimum possible value returned by `PERCENT_RANK()` (when >= 2 rows) vs `CUME_DIST()`?',
                        'id' => 'Berapa nilai minimum yang dihasilkan `PERCENT_RANK()` vs `CUME_DIST()`?',
                    ],
                    'options_json' => [
                        'en' => [
                            '`PERCENT_RANK()` starts at `0`, whereas `CUME_DIST()` is strictly `> 0` (`>= 1 / N`)',
                            'Both always start at `1.0`',
                            '`PERCENT_RANK()` starts at `-1`',
                            'Both start at `0`',
                        ],
                        'id' => [
                            '`PERCENT_RANK()` mulai dari `0`, sedangkan `CUME_DIST()` selalu `> 0` (`>= 1 / N`)',
                            'Keduanya mulai dari `1.0`',
                            '`PERCENT_RANK()` mulai dari `-1`',
                            'Keduanya mulai dari `0`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Because `CUME_DIST()` counts rows `<= current`, even the first row includes at least itself (`>= 1/N`).',
                        'id' => 'Karena `CUME_DIST()` menghitung baris `<= saat ini`, baris pertama pun minimal bernilai `1/N`.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson64LagLeadFirstAndLastValue(): array
    {
        return [
            'slug' => 'lag-lead-first-and-last-value',
            'order_index' => 1,
            'xp_reward' => 110,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Value Functions (LAG, LEAD, FIRST_VALUE, LAST_VALUE)', 'url' => 'https://www.postgresql.org/docs/current/functions-window.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Time Deltas & Peers: LAG, LEAD, FIRST_VALUE & LAST_VALUE',
                    'objectives_json' => [
                        'Compare any row against the previous or next chronological row using `LAG(col, offset, default)` and `LEAD(...)`.',
                        'Calculate day-over-day (DoD) KPI deltas and inter-transaction differences cleanly.',
                        'Avoid the classic `LAST_VALUE()` frame pitfall by extending the window frame to `UNBOUNDED FOLLOWING`.',
                    ],
                    'analogy_md' => "Stakeholders rarely ask for isolated numbers—they ask **\"How much did volume grow compared to yesterday?\"** or **\"Did this wallet spend more or less than its previous transaction?\"**\n\nWithout `LAG()`, you would need an ugly `self-join` on `day - 1` (which breaks whenever days are missing!). With `LAG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date)`, SQL effortlessly reaches backward 1 row in sorted order.\n\nWatch one famous trap on `LAST_VALUE()`: by default, PostgreSQL stops reading at `CURRENT ROW`, so `LAST_VALUE()` just repeats the current row! Add `ROWS BETWEEN UNBOUNDED PRECEDING AND UNBOUNDED FOLLOWING` whenever you truly want the partition's final value.",
                    'technical_md' => "```sql\n-- 1. Day-over-day KPI delta on daily_kpi_snapshots\nSELECT\n    snapshot_date,\n    gross_volume_mio_idr,\n    LAG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date) AS prev_day_volume,\n    gross_volume_mio_idr - LAG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date) AS day_delta_mio\nFROM daily_kpi_snapshots\nORDER BY snapshot_date ASC;\n\n-- 2. Compare each wallet's transaction against its previous settled transaction\nSELECT\n    wallet_id,\n    id AS tx_id,\n    tx_at,\n    amount_idr,\n    LAG(amount_idr, 1, 0) OVER (PARTITION BY wallet_id ORDER BY tx_at, id) AS prev_wallet_tx_amount,\n    amount_idr - LAG(amount_idr, 1, 0) OVER (PARTITION BY wallet_id ORDER BY tx_at, id) AS amount_diff_from_prev\nFROM wallet_transactions\nWHERE status = 'settled'\nORDER BY wallet_id ASC, tx_at ASC, id ASC;\n```",
                    'examples_json' => [
                        ['title' => 'Day-over-day KPI volume change with LAG', 'sql' => 'SELECT snapshot_date, gross_volume_mio_idr, LAG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date) AS prev_day_volume, gross_volume_mio_idr - LAG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date) AS day_delta_mio FROM daily_kpi_snapshots ORDER BY snapshot_date ASC;'],
                        ['title' => 'Peek ahead 1 day with LEAD', 'sql' => 'SELECT snapshot_date, active_wallets, LEAD(active_wallets) OVER (ORDER BY snapshot_date) AS next_day_wallets FROM daily_kpi_snapshots ORDER BY snapshot_date ASC;'],
                        ['title' => 'First and true last transaction amount per wallet', 'sql' => "SELECT wallet_id, id, amount_idr, FIRST_VALUE(amount_idr) OVER (PARTITION BY wallet_id ORDER BY tx_at, id) AS first_tx_amount, LAST_VALUE(amount_idr) OVER (PARTITION BY wallet_id ORDER BY tx_at, id ROWS BETWEEN UNBOUNDED PRECEDING AND UNBOUNDED FOLLOWING) AS latest_tx_amount FROM wallet_transactions WHERE status = 'settled' ORDER BY wallet_id ASC, tx_at ASC, id ASC;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Using LAST_VALUE() with the default frame',
                            'wrong' => 'SELECT snapshot_date, LAST_VALUE(gross_volume_mio_idr) OVER (ORDER BY snapshot_date) AS period_end_vol FROM daily_kpi_snapshots;',
                            'right' => 'SELECT snapshot_date, LAST_VALUE(gross_volume_mio_idr) OVER (ORDER BY snapshot_date ROWS BETWEEN UNBOUNDED PRECEDING AND UNBOUNDED FOLLOWING) AS period_end_vol FROM daily_kpi_snapshots;',
                            'note' => 'Because the default frame ends at `CURRENT ROW`, `LAST_VALUE()` returns the current row unless you specify `UNBOUNDED FOLLOWING`.',
                        ],
                        [
                            'title' => 'Forgetting PARTITION BY when using LAG() across user timelines',
                            'wrong' => 'SELECT wallet_id, tx_at, amount_idr, LAG(amount_idr) OVER (ORDER BY tx_at) AS prev_tx FROM wallet_transactions;',
                            'right' => 'SELECT wallet_id, tx_at, amount_idr, LAG(amount_idr) OVER (PARTITION BY wallet_id ORDER BY tx_at, id) AS prev_tx FROM wallet_transactions;',
                            'note' => 'Without `PARTITION BY wallet_id`, Wallet 2 accidentally pulls Wallet 1\'s last transaction!',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Selisih Waktu: LAG, LEAD, FIRST_VALUE & LAST_VALUE',
                    'objectives_json' => [
                        'Membandingkan tiap baris dengan baris sebelum atau sesudahnya memakai `LAG(kolom, offset, default)` dan `LEAD(...)`.',
                        'Menghitung perubahan KPI harian (DoD) maupun selisih nominal antar-transaksi per pengguna.',
                        'Menghindari jebakan frame bawaan `LAST_VALUE()` dengan memperluas frame ke `UNBOUNDED FOLLOWING`.',
                    ],
                    'analogy_md' => "Pemangku kepentingan jarang puas dengan angka berdiri sendiri—mereka selalu bertanya **\"Berapa kenaikan volume hari ini dibanding kemarin?\"** atau **\"Apakah belanja dompet ini naik dibanding transaksi sebelumnya?\"**\n\nTanpa `LAG()`, kamu terpaksa melakukan `self-join` rapuh pada `tanggal - 1` yang langsung rusak bila ada tanggal bolong. Dengan `LAG(...) OVER (ORDER BY snapshot_date)`, SQL cukup melangkah mundur 1 baris di urutan tersebut!\n\nHati-hati dengan jebakan klasik `LAST_VALUE()`: secara bawaan frame berhenti di `CURRENT ROW`, sehingga `LAST_VALUE()` malah mengembalikan baris saat ini! Tambahkan `ROWS BETWEEN UNBOUNDED PRECEDING AND UNBOUNDED FOLLOWING` jika kamu benar-benar ingin nilai terakhir partisi.",
                    'technical_md' => "```sql\n-- 1. Perubahan volume harian (DoD) pada daily_kpi_snapshots\nSELECT\n    snapshot_date,\n    gross_volume_mio_idr,\n    LAG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date) AS prev_day_volume,\n    gross_volume_mio_idr - LAG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date) AS day_delta_mio\nFROM daily_kpi_snapshots\nORDER BY snapshot_date ASC;\n\n-- 2. Bandingkan tiap transaksi settled dengan transaksi sebelumnya milik dompet yang sama\nSELECT\n    wallet_id,\n    id AS tx_id,\n    tx_at,\n    amount_idr,\n    LAG(amount_idr, 1, 0) OVER (PARTITION BY wallet_id ORDER BY tx_at, id) AS prev_wallet_tx_amount,\n    amount_idr - LAG(amount_idr, 1, 0) OVER (PARTITION BY wallet_id ORDER BY tx_at, id) AS amount_diff_from_prev\nFROM wallet_transactions\nWHERE status = 'settled'\nORDER BY wallet_id ASC, tx_at ASC, id ASC;\n```",
                    'examples_json' => [
                        ['title' => 'Selisih volume harian dengan LAG', 'sql' => 'SELECT snapshot_date, gross_volume_mio_idr, LAG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date) AS prev_day_volume, gross_volume_mio_idr - LAG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date) AS day_delta_mio FROM daily_kpi_snapshots ORDER BY snapshot_date ASC;'],
                        ['title' => 'Mengintip active_wallets hari berikutnya pakai LEAD', 'sql' => 'SELECT snapshot_date, active_wallets, LEAD(active_wallets) OVER (ORDER BY snapshot_date) AS next_day_wallets FROM daily_kpi_snapshots ORDER BY snapshot_date ASC;'],
                        ['title' => 'Nilai transaksi pertama & terakhir yang benar per dompet', 'sql' => "SELECT wallet_id, id, amount_idr, FIRST_VALUE(amount_idr) OVER (PARTITION BY wallet_id ORDER BY tx_at, id) AS first_tx_amount, LAST_VALUE(amount_idr) OVER (PARTITION BY wallet_id ORDER BY tx_at, id ROWS BETWEEN UNBOUNDED PRECEDING AND UNBOUNDED FOLLOWING) AS latest_tx_amount FROM wallet_transactions WHERE status = 'settled' ORDER BY wallet_id ASC, tx_at ASC, id ASC;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Memakai LAST_VALUE() dengan frame bawaan',
                            'wrong' => 'SELECT snapshot_date, LAST_VALUE(gross_volume_mio_idr) OVER (ORDER BY snapshot_date) AS period_end_vol FROM daily_kpi_snapshots;',
                            'right' => 'SELECT snapshot_date, LAST_VALUE(gross_volume_mio_idr) OVER (ORDER BY snapshot_date ROWS BETWEEN UNBOUNDED PRECEDING AND UNBOUNDED FOLLOWING) AS period_end_vol FROM daily_kpi_snapshots;',
                            'note' => 'Karena frame bawaan berakhir di `CURRENT ROW`, `LAST_VALUE()` butuh `UNBOUNDED FOLLOWING` agar mengembalikan nilai ujung partisi.',
                        ],
                        [
                            'title' => 'Lupa PARTITION BY pada LAG() lintas timeline pengguna',
                            'wrong' => 'SELECT wallet_id, tx_at, amount_idr, LAG(amount_idr) OVER (ORDER BY tx_at) AS prev_tx FROM wallet_transactions;',
                            'right' => 'SELECT wallet_id, tx_at, amount_idr, LAG(amount_idr) OVER (PARTITION BY wallet_id ORDER BY tx_at, id) AS prev_tx FROM wallet_transactions;',
                            'note' => 'Tanpa `PARTITION BY wallet_id`, transaksi pertama Dompet 2 akan mengambil transaksi terakhir Dompet 1!',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => 'Task 1 (Guided): From `daily_kpi_snapshots`, select `snapshot_date`, `gross_volume_mio_idr`, `LAG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date) AS prev_day_volume`, and `gross_volume_mio_idr - LAG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date) AS day_delta_mio`, ordered by `snapshot_date ASC`.',
                        'id' => 'Tugas 1 (Terbimbing): Dari `daily_kpi_snapshots`, pilih `snapshot_date`, `gross_volume_mio_idr`, `LAG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date) AS prev_day_volume`, serta `gross_volume_mio_idr - LAG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date) AS day_delta_mio`, urutkan `snapshot_date ASC`.',
                    ],
                    'starter_sql' => "SELECT\n    snapshot_date,\n    gross_volume_mio_idr,\n    LAG(gross_volume_mio_idr) OVER (___) AS prev_day_volume,\n    \nFROM daily_kpi_snapshots\nORDER BY snapshot_date ASC;",
                    'reference_solution_sql' => 'SELECT snapshot_date, gross_volume_mio_idr, LAG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date) AS prev_day_volume, gross_volume_mio_idr - LAG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date) AS day_delta_mio FROM daily_kpi_snapshots ORDER BY snapshot_date ASC;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Sort the window by `ORDER BY snapshot_date`.',
                            'Subtract `LAG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date)` from `gross_volume_mio_idr` and alias `AS day_delta_mio`.',
                            'Run `SELECT snapshot_date, gross_volume_mio_idr, LAG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date) AS prev_day_volume, gross_volume_mio_idr - LAG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date) AS day_delta_mio FROM daily_kpi_snapshots ORDER BY snapshot_date ASC;`',
                        ],
                        'id' => [
                            'Urutkan window memakai `ORDER BY snapshot_date`.',
                            'Kurangkan `gross_volume_mio_idr` dengan `LAG(...)` lalu beri alias `AS day_delta_mio`.',
                            'Jalankan `SELECT snapshot_date, gross_volume_mio_idr, LAG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date) AS prev_day_volume, gross_volume_mio_idr - LAG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date) AS day_delta_mio FROM daily_kpi_snapshots ORDER BY snapshot_date ASC;`',
                        ],
                    ],
                    'xp_reward' => 50,
                ],
                [
                    'prompt' => [
                        'en' => "Task 2 (Applied): For `'settled'` rows in `wallet_transactions`, return `wallet_id`, `id AS tx_id`, `tx_at`, `amount_idr`, `LAG(amount_idr, 1, 0) OVER (PARTITION BY wallet_id ORDER BY tx_at, id) AS prev_wallet_tx_amount`, and `amount_idr - LAG(amount_idr, 1, 0) OVER (PARTITION BY wallet_id ORDER BY tx_at, id) AS amount_diff_from_prev`, ordered by `wallet_id ASC, tx_at ASC, id ASC`.",
                        'id' => "Tugas 2 (Terapan): Untuk baris `'settled'` di `wallet_transactions`, kembalikan `wallet_id`, `id AS tx_id`, `tx_at`, `amount_idr`, `LAG(amount_idr, 1, 0) OVER (PARTITION BY wallet_id ORDER BY tx_at, id) AS prev_wallet_tx_amount`, dan `amount_idr - LAG(amount_idr, 1, 0) OVER (PARTITION BY wallet_id ORDER BY tx_at, id) AS amount_diff_from_prev`, urutkan `wallet_id ASC, tx_at ASC, id ASC`.",
                    ],
                    'starter_sql' => "SELECT\n    wallet_id,\n    id AS tx_id,\n    tx_at,\n    amount_idr,\n    \nFROM wallet_transactions\nWHERE status = 'settled'\nORDER BY wallet_id ASC, tx_at ASC, id ASC;",
                    'reference_solution_sql' => "SELECT wallet_id, id AS tx_id, tx_at, amount_idr, LAG(amount_idr, 1, 0) OVER (PARTITION BY wallet_id ORDER BY tx_at, id) AS prev_wallet_tx_amount, amount_idr - LAG(amount_idr, 1, 0) OVER (PARTITION BY wallet_id ORDER BY tx_at, id) AS amount_diff_from_prev FROM wallet_transactions WHERE status = 'settled' ORDER BY wallet_id ASC, tx_at ASC, id ASC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Use `LAG(amount_idr, 1, 0)` so each wallet\'s first transaction defaults to `0` instead of `NULL`.',
                            'Partition by `wallet_id` and order by `tx_at, id`.',
                            "Run `SELECT wallet_id, id AS tx_id, tx_at, amount_idr, LAG(amount_idr, 1, 0) OVER (PARTITION BY wallet_id ORDER BY tx_at, id) AS prev_wallet_tx_amount, amount_idr - LAG(amount_idr, 1, 0) OVER (PARTITION BY wallet_id ORDER BY tx_at, id) AS amount_diff_from_prev FROM wallet_transactions WHERE status = 'settled' ORDER BY wallet_id ASC, tx_at ASC, id ASC;`",
                        ],
                        'id' => [
                            'Pakai `LAG(amount_idr, 1, 0)` agar transaksi pertama tiap dompet bernilai bawaan `0`, bukan `NULL`.',
                            'Partisikan menurut `wallet_id` dan urutkan `tx_at, id`.',
                            "Jalankan `SELECT wallet_id, id AS tx_id, tx_at, amount_idr, LAG(amount_idr, 1, 0) OVER (PARTITION BY wallet_id ORDER BY tx_at, id) AS prev_wallet_tx_amount, amount_idr - LAG(amount_idr, 1, 0) OVER (PARTITION BY wallet_id ORDER BY tx_at, id) AS amount_diff_from_prev FROM wallet_transactions WHERE status = 'settled' ORDER BY wallet_id ASC, tx_at ASC, id ASC;`",
                        ],
                    ],
                    'xp_reward' => 60,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'What do the 2nd and 3rd arguments in `LAG(amount_idr, 1, 0)` mean?',
                        'id' => 'Apa arti argumen ke-2 dan ke-3 pada `LAG(amount_idr, 1, 0)`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Look back `1` row, and return `0` instead of `NULL` when there is no prior row',
                            'Multiply by 1 and divide by 0',
                            'Look ahead 1 row and round to 0 decimals',
                            'Skip rows where amount is between 1 and 0',
                        ],
                        'id' => [
                            'Mundur `1` baris, dan kembalikan `0` alih-alih `NULL` jika tidak ada baris sebelumnya',
                            'Kalikan 1 lalu bagi 0',
                            'Maju 1 baris dan bulatkan 0 desimal',
                            'Lewati baris bernilai antara 1 dan 0',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`LAG(expr, offset, default)` sets how many rows to step back and what fallback value to emit at partition start.',
                        'id' => '`LAG(expr, offset, default)` mengatur jarak langkah mundur dan nilai bawaan di awal partisi.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why does `LAST_VALUE(x) OVER (ORDER BY d)` often return `x` of the current row instead of the final row?',
                        'id' => 'Mengapa `LAST_VALUE(x) OVER (ORDER BY d)` sering mengembalikan nilai baris saat ini, bukan baris terakhir partisi?',
                    ],
                    'options_json' => [
                        'en' => [
                            'When `ORDER BY` is present without an explicit frame, the default frame stops at `CURRENT ROW`',
                            '`LAST_VALUE()` sorts descending automatically',
                            'PostgreSQL aliases `LAST_VALUE()` to `LAG()`',
                            '`OVER (ORDER BY d)` ignores `NULL` rows',
                        ],
                        'id' => [
                            'Saat ada `ORDER BY` tanpa frame eksplisit, frame bawaan berhenti di `CURRENT ROW`',
                            '`LAST_VALUE()` otomatis mengurutkan turun',
                            'PostgreSQL mengaliaskan `LAST_VALUE()` ke `LAG()`',
                            '`OVER (ORDER BY d)` mengabaikan baris `NULL`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Add `ROWS BETWEEN UNBOUNDED PRECEDING AND UNBOUNDED FOLLOWING` so `LAST_VALUE()` can see the end of the partition.',
                        'id' => 'Tambahkan `ROWS BETWEEN UNBOUNDED PRECEDING AND UNBOUNDED FOLLOWING` agar `LAST_VALUE()` menjangkau akhir partisi.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Which function retrieves the value from the **next** row in the partition?',
                        'id' => 'Fungsi mana yang mengambil nilai dari baris **berikutnya** dalam partisi?',
                    ],
                    'options_json' => [
                        'en' => ['`LEAD()`', '`LAG()`', '`NTILE()`', '`ROW_NUMBER()`'],
                        'id' => ['`LEAD()`', '`LAG()`', '`NTILE()`', '`ROW_NUMBER()`'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`LEAD()` looks forward by offset rows, whereas `LAG()` looks backward.',
                        'id' => '`LEAD()` membaca maju ke baris sesudahnya, sedangkan `LAG()` membaca mundur.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson65RunningTotalsAndCumulativeMetrics(): array
    {
        return [
            'slug' => 'running-totals-and-cumulative-metrics',
            'order_index' => 2,
            'xp_reward' => 110,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Window Frame Clause (ROWS vs RANGE)', 'url' => 'https://www.postgresql.org/docs/current/sql-expressions.html#SYNTAX-WINDOW-FUNCTIONS'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Running Totals, Cumulative Metrics & ROWS vs RANGE',
                    'objectives_json' => [
                        'Build cumulative month-to-date totals (`SUM(...) OVER (ORDER BY ...)`).',
                        'Track per-user cumulative ledger balances cleanly using `PARTITION BY` + `ORDER BY` + `ROWS BETWEEN`.',
                        'Understand the critical difference between `ROWS` (exact physical row steps) and `RANGE` (logical peer groups on tied keys).',
                    ],
                    'analogy_md' => "A bank statement shows a **running balance** after every swipe. Whenever `OVER (...)` includes `ORDER BY`, SQL switches from a whole-partition aggregate into a **cumulative window** from the start of the partition up to the current row!\n\nSubtle engineer detail: the invisible default frame is `RANGE BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW`. If two transactions share the exact same timestamp (`ORDER BY tx_at`), `RANGE` lumps both rows together! Writing `ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW` with a unique tie-breaker `, id ASC` ensures strictly row-by-row step accumulation.",
                    'technical_md' => "```sql\n-- 1. Cumulative platform KPI volume across November snapshots\nSELECT\n    snapshot_date,\n    gross_volume_mio_idr,\n    SUM(gross_volume_mio_idr) OVER (\n        ORDER BY snapshot_date ASC\n        ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW\n    ) AS cumulative_gross_mio\nFROM daily_kpi_snapshots\nORDER BY snapshot_date ASC;\n\n-- 2. Running cumulative spend per wallet\nSELECT\n    wallet_id,\n    id AS tx_id,\n    tx_at,\n    amount_idr,\n    SUM(amount_idr) OVER (\n        PARTITION BY wallet_id\n        ORDER BY tx_at ASC, id ASC\n        ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW\n    ) AS running_spend_idr\nFROM wallet_transactions\nWHERE status = 'settled'\nORDER BY wallet_id ASC, tx_at ASC, id ASC;\n```",
                    'examples_json' => [
                        ['title' => 'Cumulative gross KPI volume by day', 'sql' => 'SELECT snapshot_date, gross_volume_mio_idr, SUM(gross_volume_mio_idr) OVER (ORDER BY snapshot_date ASC ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) AS cumulative_gross_mio FROM daily_kpi_snapshots ORDER BY snapshot_date ASC;'],
                        ['title' => 'Running cumulative spend per wallet', 'sql' => "SELECT wallet_id, id AS tx_id, tx_at, amount_idr, SUM(amount_idr) OVER (PARTITION BY wallet_id ORDER BY tx_at ASC, id ASC ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) AS running_spend_idr FROM wallet_transactions WHERE status = 'settled' ORDER BY wallet_id ASC, tx_at ASC, id ASC;"],
                        ['title' => 'Cumulative transaction count and running max per wallet', 'sql' => "SELECT wallet_id, id, amount_idr, COUNT(*) OVER (PARTITION BY wallet_id ORDER BY tx_at ASC, id ASC ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) AS tx_seq_no, MAX(amount_idr) OVER (PARTITION BY wallet_id ORDER BY tx_at ASC, id ASC ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) AS highest_tx_so_far FROM wallet_transactions WHERE status = 'settled' ORDER BY wallet_id ASC, tx_at ASC, id ASC;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Relying on RANGE when ORDER BY has non-unique dates',
                            'wrong' => 'SELECT id, tx_at, amount_idr, SUM(amount_idr) OVER (ORDER BY DATE(tx_at)) AS running_sum FROM wallet_transactions;',
                            'right' => 'SELECT id, tx_at, amount_idr, SUM(amount_idr) OVER (ORDER BY DATE(tx_at), id ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) AS running_sum FROM wallet_transactions;',
                            'note' => 'Without `ROWS BETWEEN` and `, id`, two transactions on the same day receive identical cumulative sums under default `RANGE`!',
                        ],
                        [
                            'title' => 'Expecting a running total without ORDER BY inside OVER()',
                            'wrong' => 'SELECT snapshot_date, gross_volume_mio_idr, SUM(gross_volume_mio_idr) OVER () AS running_total FROM daily_kpi_snapshots;',
                            'right' => 'SELECT snapshot_date, gross_volume_mio_idr, SUM(gross_volume_mio_idr) OVER (ORDER BY snapshot_date ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) AS running_total FROM daily_kpi_snapshots;',
                            'note' => 'Without `ORDER BY`, `SUM(...) OVER ()` computes the static grand total on every row instead of growing cumulatively.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Total Berjalan, Metrik Kumulatif & ROWS vs RANGE',
                    'objectives_json' => [
                        'Membangun total kumulatif berjalan (`SUM(...) OVER (ORDER BY ...)`).',
                        'Melacak akumulasi pengeluaran per dompet memakai kombinasi `PARTITION BY` + `ORDER BY` + `ROWS BETWEEN`.',
                        'Memahami perbedaan penting antara `ROWS` (langkah baris fisik) dan `RANGE` (kelompok nilai logis saat ada angka seri).',
                    ],
                    'analogy_md' => "Mutasi rekening bank selalu menampilkan **saldo berjalan** tiap kali ada transaksi baru. Begitu `OVER (...)` berisi `ORDER BY`, SQL mengubah agregat partisi penuh menjadi **akumulasi bertahap** dari awal partisi hingga baris saat ini!\n\nDetail penting: frame bawaan SQL adalah `RANGE BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW`. Jika dua transaksi jatuh di waktu yang sama persis (`ORDER BY tx_at`), `RANGE` akan menjumlahkan keduanya sekaligus! Menulis `ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW` bersama tie-breaker `, id ASC` menjamin akumulasi bertambah murni satu baris demi satu baris.",
                    'technical_md' => "```sql\n-- 1. Volume KPI kumulatif sepanjang bulan November\nSELECT\n    snapshot_date,\n    gross_volume_mio_idr,\n    SUM(gross_volume_mio_idr) OVER (\n        ORDER BY snapshot_date ASC\n        ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW\n    ) AS cumulative_gross_mio\nFROM daily_kpi_snapshots\nORDER BY snapshot_date ASC;\n\n-- 2. Total belanja berjalan per dompet\nSELECT\n    wallet_id,\n    id AS tx_id,\n    tx_at,\n    amount_idr,\n    SUM(amount_idr) OVER (\n        PARTITION BY wallet_id\n        ORDER BY tx_at ASC, id ASC\n        ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW\n    ) AS running_spend_idr\nFROM wallet_transactions\nWHERE status = 'settled'\nORDER BY wallet_id ASC, tx_at ASC, id ASC;\n```",
                    'examples_json' => [
                        ['title' => 'Akumulasi volume KPI harian', 'sql' => 'SELECT snapshot_date, gross_volume_mio_idr, SUM(gross_volume_mio_idr) OVER (ORDER BY snapshot_date ASC ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) AS cumulative_gross_mio FROM daily_kpi_snapshots ORDER BY snapshot_date ASC;'],
                        ['title' => 'Pengeluaran kumulatif berjalan per dompet', 'sql' => "SELECT wallet_id, id AS tx_id, tx_at, amount_idr, SUM(amount_idr) OVER (PARTITION BY wallet_id ORDER BY tx_at ASC, id ASC ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) AS running_spend_idr FROM wallet_transactions WHERE status = 'settled' ORDER BY wallet_id ASC, tx_at ASC, id ASC;"],
                        ['title' => 'Nomor urut transaksi & rekor transaksi terbesar sejauh ini', 'sql' => "SELECT wallet_id, id, amount_idr, COUNT(*) OVER (PARTITION BY wallet_id ORDER BY tx_at ASC, id ASC ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) AS tx_seq_no, MAX(amount_idr) OVER (PARTITION BY wallet_id ORDER BY tx_at ASC, id ASC ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) AS highest_tx_so_far FROM wallet_transactions WHERE status = 'settled' ORDER BY wallet_id ASC, tx_at ASC, id ASC;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Mengandalkan RANGE saat kunci ORDER BY tidak unik',
                            'wrong' => 'SELECT id, tx_at, amount_idr, SUM(amount_idr) OVER (ORDER BY DATE(tx_at)) AS running_sum FROM wallet_transactions;',
                            'right' => 'SELECT id, tx_at, amount_idr, SUM(amount_idr) OVER (ORDER BY DATE(tx_at), id ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) AS running_sum FROM wallet_transactions;',
                            'note' => 'Tanpa `ROWS BETWEEN` dan `, id`, dua transaksi pada tanggal sama mendapat angka kumulatif identik akibat perilaku `RANGE`.',
                        ],
                        [
                            'title' => 'Mengharapkan running total tanpa ORDER BY di OVER()',
                            'wrong' => 'SELECT snapshot_date, gross_volume_mio_idr, SUM(gross_volume_mio_idr) OVER () AS running_total FROM daily_kpi_snapshots;',
                            'right' => 'SELECT snapshot_date, gross_volume_mio_idr, SUM(gross_volume_mio_idr) OVER (ORDER BY snapshot_date ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) AS running_total FROM daily_kpi_snapshots;',
                            'note' => 'Tanpa `ORDER BY`, `SUM(...) OVER ()` mengembalikan total besar statis di semua baris.',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => 'Task 1 (Guided): From `daily_kpi_snapshots`, compute `snapshot_date`, `gross_volume_mio_idr`, and a running cumulative total `cumulative_gross_mio` ordered by `snapshot_date ASC` using an explicit `ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW` frame.',
                        'id' => 'Tugas 1 (Terbimbing): Dari `daily_kpi_snapshots`, hitung `snapshot_date`, `gross_volume_mio_idr`, dan total berjalan `cumulative_gross_mio` berurutan `snapshot_date ASC` memakai frame eksplisit `ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW`.',
                    ],
                    'starter_sql' => "SELECT\n    snapshot_date,\n    gross_volume_mio_idr,\n    SUM(gross_volume_mio_idr) OVER (\n        ORDER BY snapshot_date ASC\n        ___\n    ) AS cumulative_gross_mio\nFROM daily_kpi_snapshots\nORDER BY snapshot_date ASC;",
                    'reference_solution_sql' => 'SELECT snapshot_date, gross_volume_mio_idr, SUM(gross_volume_mio_idr) OVER (ORDER BY snapshot_date ASC ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) AS cumulative_gross_mio FROM daily_kpi_snapshots ORDER BY snapshot_date ASC;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Fill the frame inside `OVER (...)` with `ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW`.',
                            'Keep `ORDER BY snapshot_date ASC` both in `OVER` and in the final query.',
                            'Run `SELECT snapshot_date, gross_volume_mio_idr, SUM(gross_volume_mio_idr) OVER (ORDER BY snapshot_date ASC ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) AS cumulative_gross_mio FROM daily_kpi_snapshots ORDER BY snapshot_date ASC;`',
                        ],
                        'id' => [
                            'Isi frame di dalam `OVER (...)` dengan `ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW`.',
                            'Pertahankan `ORDER BY snapshot_date ASC` di `OVER` dan kueri luar.',
                            'Jalankan `SELECT snapshot_date, gross_volume_mio_idr, SUM(gross_volume_mio_idr) OVER (ORDER BY snapshot_date ASC ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) AS cumulative_gross_mio FROM daily_kpi_snapshots ORDER BY snapshot_date ASC;`',
                        ],
                    ],
                    'xp_reward' => 50,
                ],
                [
                    'prompt' => [
                        'en' => "Task 2 (Applied): For `'settled'` transactions in `wallet_transactions`, return `wallet_id`, `id AS tx_id`, `tx_at`, `amount_idr`, and each wallet's cumulative spend `running_spend_idr` (`SUM(amount_idr)` ordered by `tx_at ASC, id ASC` with `ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW`), ordered by `wallet_id ASC, tx_at ASC, id ASC`.",
                        'id' => "Tugas 2 (Terapan): Untuk transaksi `'settled'` di `wallet_transactions`, kembalikan `wallet_id`, `id AS tx_id`, `tx_at`, `amount_idr`, dan akumulasi belanja tiap dompet `running_spend_idr` (`SUM(amount_idr)` diurutkan `tx_at ASC, id ASC` dengan `ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW`), urutkan `wallet_id ASC, tx_at ASC, id ASC`.",
                    ],
                    'starter_sql' => "SELECT\n    wallet_id,\n    id AS tx_id,\n    tx_at,\n    amount_idr,\n    \nFROM wallet_transactions\nWHERE status = 'settled'\nORDER BY wallet_id ASC, tx_at ASC, id ASC;",
                    'reference_solution_sql' => "SELECT wallet_id, id AS tx_id, tx_at, amount_idr, SUM(amount_idr) OVER (PARTITION BY wallet_id ORDER BY tx_at ASC, id ASC ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) AS running_spend_idr FROM wallet_transactions WHERE status = 'settled' ORDER BY wallet_id ASC, tx_at ASC, id ASC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Use `PARTITION BY wallet_id` so the running sum resets to `0` for each new wallet.',
                            'Add `ORDER BY tx_at ASC, id ASC ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW`.',
                            "Run `SELECT wallet_id, id AS tx_id, tx_at, amount_idr, SUM(amount_idr) OVER (PARTITION BY wallet_id ORDER BY tx_at ASC, id ASC ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) AS running_spend_idr FROM wallet_transactions WHERE status = 'settled' ORDER BY wallet_id ASC, tx_at ASC, id ASC;`",
                        ],
                        'id' => [
                            'Pakai `PARTITION BY wallet_id` agar akumulasi reset ke nol untuk setiap dompet.',
                            'Tambahkan `ORDER BY tx_at ASC, id ASC ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW`.',
                            "Jalankan `SELECT wallet_id, id AS tx_id, tx_at, amount_idr, SUM(amount_idr) OVER (PARTITION BY wallet_id ORDER BY tx_at ASC, id ASC ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW) AS running_spend_idr FROM wallet_transactions WHERE status = 'settled' ORDER BY wallet_id ASC, tx_at ASC, id ASC;`",
                        ],
                    ],
                    'xp_reward' => 60,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'What happens if `SUM(amount) OVER (ORDER BY dt)` runs on two rows sharing the exact same date `dt`?',
                        'id' => 'Apa yang terjadi jika `SUM(amount) OVER (ORDER BY dt)` berjalan pada dua baris dengan tanggal `dt` yang persis sama?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Default `RANGE` includes both peer rows in the frame, giving both the combined sum instead of stepping row by row',
                            'PostgreSQL raises a duplicate key error',
                            'The second row returns `NULL`',
                            'SQL automatically deletes one of the rows',
                        ],
                        'id' => [
                            'Frame bawaan `RANGE` menggabungkan kedua baris seri tersebut sekaligus, bukan melangkah satu per satu',
                            'PostgreSQL melempar error duplikat',
                            'Baris kedua bernilai `NULL`',
                            'SQL otomatis menghapus salah satu baris',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Use `ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW` plus a unique tie-breaker when you want strict row-by-row steps.',
                        'id' => 'Gunakan `ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW` beserta tie-breaker unik untuk akumulasi per baris fisik.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Inside `OVER (PARTITION BY wallet_id ORDER BY tx_at)`, what does `UNBOUNDED PRECEDING` mean?',
                        'id' => 'Di dalam `OVER (PARTITION BY wallet_id ORDER BY tx_at)`, apa arti `UNBOUNDED PRECEDING`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Start the window frame at the very first row of the current partition',
                            'Include rows from every other partition too',
                            'Limit the query to 1 row',
                            'Skip rows with negative values',
                        ],
                        'id' => [
                            'Memulai frame window dari baris paling pertama pada partisi saat ini',
                            'Mengikutsertakan baris dari semua partisi lain',
                            'Membatasi kueri menjadi 1 baris saja',
                            'Melewati baris bernilai negatif',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Frame boundaries always stay inside the current `PARTITION BY` group.',
                        'id' => 'Batas frame selalu tetap berada di dalam kelompok `PARTITION BY` yang aktif.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Which frame mode counts logical value distance or peer groups rather than physical row positions?',
                        'id' => 'Mode frame mana yang menghitung jarak nilai logis atau kelompok nilai seri alih-alih posisi baris fisik?',
                    ],
                    'options_json' => [
                        'en' => ['`RANGE`', '`ROWS`', '`PARTITION`', '`LIMIT`'],
                        'id' => ['`RANGE`', '`ROWS`', '`PARTITION`', '`LIMIT`'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`ROWS` steps by physical row count; `RANGE` groups rows with equal `ORDER BY` values or value intervals.',
                        'id' => '`ROWS` menghitung jumlah baris fisik; `RANGE` mengelompokkan nilai `ORDER BY` yang setara atau rentang nilai.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson66SlidingWindowFrames(): array
    {
        return [
            'slug' => 'sliding-window-frames',
            'order_index' => 3,
            'xp_reward' => 110,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Named WINDOW Definitions', 'url' => 'https://www.postgresql.org/docs/current/sql-select.html#SQL-WINDOW'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Rolling Averages, Sliding Windows & Named WINDOW Clauses',
                    'objectives_json' => [
                        'Smooth noisy daily KPI spikes using `ROWS BETWEEN 2 PRECEDING AND CURRENT ROW` (3-day) and `6 PRECEDING` (7-day) sliding frames.',
                        'Distinguish trailing frames (`N PRECEDING AND CURRENT ROW`) from centered frames (`1 PRECEDING AND 1 FOLLOWING`).',
                        'Eliminate repeated `OVER (...)` boilerplate by declaring a reusable `WINDOW w AS (...)` clause at the query bottom.',
                    ],
                    'analogy_md' => "Daily payment volume bounces wildly between weekdays and weekends. Product leaders smooth out the noise with a **7-day rolling average** (`6 PRECEDING AND CURRENT ROW` = 6 prior days + today = 7 days total!).\n\nWhenever two or three columns share the exact same partition and sliding frame (`rolling_7d_avg`, `rolling_7d_peak`, `rolling_7d_min`), copying the long `OVER (...)` block three times is error-prone. Instead, PostgreSQL lets you define **`WINDOW w AS (...)`** once after `HAVING` and reuse `OVER w` cleanly!",
                    'technical_md' => "```sql\n-- 1. 3-day trailing moving average (2 preceding + current = 3 rows)\nSELECT\n    snapshot_date,\n    gross_volume_mio_idr,\n    ROUND(AVG(gross_volume_mio_idr) OVER (\n        ORDER BY snapshot_date ASC\n        ROWS BETWEEN 2 PRECEDING AND CURRENT ROW\n    ), 2) AS rolling_3d_avg_mio\nFROM daily_kpi_snapshots\nORDER BY snapshot_date ASC;\n\n-- 2. Reusable named WINDOW clause for multiple 7-day rolling KPIs\nSELECT\n    snapshot_date,\n    active_wallets,\n    gross_volume_mio_idr,\n    ROUND(AVG(gross_volume_mio_idr) OVER w, 2) AS rolling_7d_avg_mio,\n    MAX(active_wallets) OVER w AS rolling_7d_peak_wallets\nFROM daily_kpi_snapshots\nWINDOW w AS (ORDER BY snapshot_date ASC ROWS BETWEEN 6 PRECEDING AND CURRENT ROW)\nORDER BY snapshot_date ASC;\n```",
                    'examples_json' => [
                        ['title' => '3-day trailing moving average', 'sql' => 'SELECT snapshot_date, gross_volume_mio_idr, ROUND(AVG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date ASC ROWS BETWEEN 2 PRECEDING AND CURRENT ROW), 2) AS rolling_3d_avg_mio FROM daily_kpi_snapshots ORDER BY snapshot_date ASC;'],
                        ['title' => '7-day rolling average & peak with named WINDOW w', 'sql' => 'SELECT snapshot_date, active_wallets, gross_volume_mio_idr, ROUND(AVG(gross_volume_mio_idr) OVER w, 2) AS rolling_7d_avg_mio, MAX(active_wallets) OVER w AS rolling_7d_peak_wallets FROM daily_kpi_snapshots WINDOW w AS (ORDER BY snapshot_date ASC ROWS BETWEEN 6 PRECEDING AND CURRENT ROW) ORDER BY snapshot_date ASC;'],
                        ['title' => 'Centered 3-day smoothing window (1 before + current + 1 after)', 'sql' => 'SELECT snapshot_date, gross_volume_mio_idr, ROUND(AVG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date ASC ROWS BETWEEN 1 PRECEDING AND 1 FOLLOWING), 2) AS centered_3d_avg_mio FROM daily_kpi_snapshots ORDER BY snapshot_date ASC;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Writing 7 PRECEDING for a 7-day rolling window',
                            'wrong' => 'SELECT snapshot_date, AVG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date ROWS BETWEEN 7 PRECEDING AND CURRENT ROW) FROM daily_kpi_snapshots;',
                            'right' => 'SELECT snapshot_date, AVG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date ROWS BETWEEN 6 PRECEDING AND CURRENT ROW) FROM daily_kpi_snapshots;',
                            'note' => '`CURRENT ROW` already counts as 1 row! `6 PRECEDING + CURRENT ROW = 7 rows` total, whereas `7 PRECEDING` includes 8 rows.',
                        ],
                        [
                            'title' => 'Placing the WINDOW clause after ORDER BY',
                            'wrong' => 'SELECT snapshot_date, AVG(gross_volume_mio_idr) OVER w FROM daily_kpi_snapshots ORDER BY snapshot_date WINDOW w AS (ORDER BY snapshot_date);',
                            'right' => 'SELECT snapshot_date, AVG(gross_volume_mio_idr) OVER w FROM daily_kpi_snapshots WINDOW w AS (ORDER BY snapshot_date) ORDER BY snapshot_date;',
                            'note' => 'In SQL clause order, `WINDOW` always goes **between** `HAVING` and `ORDER BY`.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Rata-Rata Bergerak, Sliding Window & Klausa WINDOW',
                    'objectives_json' => [
                        'Menghaluskan fluktuasi KPI harian memakai frame geser `ROWS BETWEEN 2 PRECEDING AND CURRENT ROW` (3-hari) dan `6 PRECEDING` (7-hari).',
                        'Membedakan frame mundur (`N PRECEDING AND CURRENT ROW`) dari frame terpusat (`1 PRECEDING AND 1 FOLLOWING`).',
                        'Menghapus pengulangan `OVER (...)` yang panjang dengan mendeklarasikan `WINDOW w AS (...)` di bagian bawah kueri.',
                    ],
                    'analogy_md' => "Volume transaksi harian sering naik-turun tajam antara hari kerja dan akhir pekan. Analis data menghaluskannya dengan **rata-rata bergerak 7-hari** (`6 PRECEDING AND CURRENT ROW` = 6 hari sebelumnya + hari ini = tepat 7 hari!).\n\nKetika beberapa kolom memakai jendela geser yang persis sama (misalnya rata-rata 7 hari dan puncak 7 hari), menyalin definisi `OVER (...)` berulang-ulang rawan salah ketik. PostgreSQL menyediakan **`WINDOW w AS (...)`** setelah `HAVING` agar kita cukup menulis `OVER w` dengan bersih!",
                    'technical_md' => "```sql\n-- 1. Rata-rata bergerak 3-hari (2 hari sebelumnya + hari ini = 3 baris)\nSELECT\n    snapshot_date,\n    gross_volume_mio_idr,\n    ROUND(AVG(gross_volume_mio_idr) OVER (\n        ORDER BY snapshot_date ASC\n        ROWS BETWEEN 2 PRECEDING AND CURRENT ROW\n    ), 2) AS rolling_3d_avg_mio\nFROM daily_kpi_snapshots\nORDER BY snapshot_date ASC;\n\n-- 2. Klausa WINDOW w yang dapat dipakai ulang untuk beberapa metrik 7-hari\nSELECT\n    snapshot_date,\n    active_wallets,\n    gross_volume_mio_idr,\n    ROUND(AVG(gross_volume_mio_idr) OVER w, 2) AS rolling_7d_avg_mio,\n    MAX(active_wallets) OVER w AS rolling_7d_peak_wallets\nFROM daily_kpi_snapshots\nWINDOW w AS (ORDER BY snapshot_date ASC ROWS BETWEEN 6 PRECEDING AND CURRENT ROW)\nORDER BY snapshot_date ASC;\n```",
                    'examples_json' => [
                        ['title' => 'Rata-rata bergerak 3-hari mundur', 'sql' => 'SELECT snapshot_date, gross_volume_mio_idr, ROUND(AVG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date ASC ROWS BETWEEN 2 PRECEDING AND CURRENT ROW), 2) AS rolling_3d_avg_mio FROM daily_kpi_snapshots ORDER BY snapshot_date ASC;'],
                        ['title' => 'Rata-rata & puncak 7-hari dengan klausa WINDOW w', 'sql' => 'SELECT snapshot_date, active_wallets, gross_volume_mio_idr, ROUND(AVG(gross_volume_mio_idr) OVER w, 2) AS rolling_7d_avg_mio, MAX(active_wallets) OVER w AS rolling_7d_peak_wallets FROM daily_kpi_snapshots WINDOW w AS (ORDER BY snapshot_date ASC ROWS BETWEEN 6 PRECEDING AND CURRENT ROW) ORDER BY snapshot_date ASC;'],
                        ['title' => 'Smoothing terpusat 3-hari (1 sebelum + saat ini + 1 sesudah)', 'sql' => 'SELECT snapshot_date, gross_volume_mio_idr, ROUND(AVG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date ASC ROWS BETWEEN 1 PRECEDING AND 1 FOLLOWING), 2) AS centered_3d_avg_mio FROM daily_kpi_snapshots ORDER BY snapshot_date ASC;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Menulis 7 PRECEDING untuk jendela 7-hari',
                            'wrong' => 'SELECT snapshot_date, AVG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date ROWS BETWEEN 7 PRECEDING AND CURRENT ROW) FROM daily_kpi_snapshots;',
                            'right' => 'SELECT snapshot_date, AVG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date ROWS BETWEEN 6 PRECEDING AND CURRENT ROW) FROM daily_kpi_snapshots;',
                            'note' => '`CURRENT ROW` sudah terhitung 1 baris! `6 PRECEDING + CURRENT ROW = 7 baris`, sedangkan `7 PRECEDING` menjadi 8 baris.',
                        ],
                        [
                            'title' => 'Menaruh klausa WINDOW sesudah ORDER BY',
                            'wrong' => 'SELECT snapshot_date, AVG(gross_volume_mio_idr) OVER w FROM daily_kpi_snapshots ORDER BY snapshot_date WINDOW w AS (ORDER BY snapshot_date);',
                            'right' => 'SELECT snapshot_date, AVG(gross_volume_mio_idr) OVER w FROM daily_kpi_snapshots WINDOW w AS (ORDER BY snapshot_date) ORDER BY snapshot_date;',
                            'note' => 'Dalam tata bahasa SQL, `WINDOW` selalu berada **di antara** `HAVING` dan `ORDER BY`.',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => 'Task 1 (Guided): From `daily_kpi_snapshots`, compute `snapshot_date`, `gross_volume_mio_idr`, and a 3-row trailing moving average `ROUND(AVG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date ASC ROWS BETWEEN 2 PRECEDING AND CURRENT ROW), 2) AS rolling_3d_avg_mio`, ordered by `snapshot_date ASC`.',
                        'id' => 'Tugas 1 (Terbimbing): Dari `daily_kpi_snapshots`, hitung `snapshot_date`, `gross_volume_mio_idr`, dan rata-rata bergerak 3-baris `ROUND(AVG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date ASC ROWS BETWEEN 2 PRECEDING AND CURRENT ROW), 2) AS rolling_3d_avg_mio`, urutkan `snapshot_date ASC`.',
                    ],
                    'starter_sql' => "SELECT\n    snapshot_date,\n    gross_volume_mio_idr,\n    ROUND(AVG(gross_volume_mio_idr) OVER (\n        ORDER BY snapshot_date ASC\n        ___\n    ), 2) AS rolling_3d_avg_mio\nFROM daily_kpi_snapshots\nORDER BY snapshot_date ASC;",
                    'reference_solution_sql' => 'SELECT snapshot_date, gross_volume_mio_idr, ROUND(AVG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date ASC ROWS BETWEEN 2 PRECEDING AND CURRENT ROW), 2) AS rolling_3d_avg_mio FROM daily_kpi_snapshots ORDER BY snapshot_date ASC;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Use `ROWS BETWEEN 2 PRECEDING AND CURRENT ROW` for a 3-row rolling window.',
                            'Keep `ROUND(..., 2) AS rolling_3d_avg_mio`.',
                            'Run `SELECT snapshot_date, gross_volume_mio_idr, ROUND(AVG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date ASC ROWS BETWEEN 2 PRECEDING AND CURRENT ROW), 2) AS rolling_3d_avg_mio FROM daily_kpi_snapshots ORDER BY snapshot_date ASC;`',
                        ],
                        'id' => [
                            'Gunakan `ROWS BETWEEN 2 PRECEDING AND CURRENT ROW` untuk jendela 3-baris.',
                            'Pertahankan `ROUND(..., 2) AS rolling_3d_avg_mio`.',
                            'Jalankan `SELECT snapshot_date, gross_volume_mio_idr, ROUND(AVG(gross_volume_mio_idr) OVER (ORDER BY snapshot_date ASC ROWS BETWEEN 2 PRECEDING AND CURRENT ROW), 2) AS rolling_3d_avg_mio FROM daily_kpi_snapshots ORDER BY snapshot_date ASC;`',
                        ],
                    ],
                    'xp_reward' => 50,
                ],
                [
                    'prompt' => [
                        'en' => 'Task 2 (Applied): Using a named `WINDOW w AS (ORDER BY snapshot_date ASC ROWS BETWEEN 6 PRECEDING AND CURRENT ROW)` on `daily_kpi_snapshots`, select `snapshot_date`, `active_wallets`, `gross_volume_mio_idr`, `ROUND(AVG(gross_volume_mio_idr) OVER w, 2) AS rolling_7d_avg_mio`, and `MAX(active_wallets) OVER w AS rolling_7d_peak_wallets`, ordered by `snapshot_date ASC`.',
                        'id' => 'Tugas 2 (Terapan): Memakai `WINDOW w AS (ORDER BY snapshot_date ASC ROWS BETWEEN 6 PRECEDING AND CURRENT ROW)` pada `daily_kpi_snapshots`, pilih `snapshot_date`, `active_wallets`, `gross_volume_mio_idr`, `ROUND(AVG(gross_volume_mio_idr) OVER w, 2) AS rolling_7d_avg_mio`, serta `MAX(active_wallets) OVER w AS rolling_7d_peak_wallets`, urutkan `snapshot_date ASC`.',
                    ],
                    'starter_sql' => "SELECT\n    snapshot_date,\n    active_wallets,\n    gross_volume_mio_idr,\n    \nFROM daily_kpi_snapshots\nWINDOW w AS (___)\nORDER BY snapshot_date ASC;",
                    'reference_solution_sql' => 'SELECT snapshot_date, active_wallets, gross_volume_mio_idr, ROUND(AVG(gross_volume_mio_idr) OVER w, 2) AS rolling_7d_avg_mio, MAX(active_wallets) OVER w AS rolling_7d_peak_wallets FROM daily_kpi_snapshots WINDOW w AS (ORDER BY snapshot_date ASC ROWS BETWEEN 6 PRECEDING AND CURRENT ROW) ORDER BY snapshot_date ASC;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Define `WINDOW w AS (ORDER BY snapshot_date ASC ROWS BETWEEN 6 PRECEDING AND CURRENT ROW)` right before `ORDER BY`.',
                            'Reference `OVER w` for both `rolling_7d_avg_mio` and `rolling_7d_peak_wallets`.',
                            'Run `SELECT snapshot_date, active_wallets, gross_volume_mio_idr, ROUND(AVG(gross_volume_mio_idr) OVER w, 2) AS rolling_7d_avg_mio, MAX(active_wallets) OVER w AS rolling_7d_peak_wallets FROM daily_kpi_snapshots WINDOW w AS (ORDER BY snapshot_date ASC ROWS BETWEEN 6 PRECEDING AND CURRENT ROW) ORDER BY snapshot_date ASC;`',
                        ],
                        'id' => [
                            'Definisikan `WINDOW w AS (ORDER BY snapshot_date ASC ROWS BETWEEN 6 PRECEDING AND CURRENT ROW)` tepat sebelum `ORDER BY`.',
                            'Pakai `OVER w` untuk `rolling_7d_avg_mio` dan `rolling_7d_peak_wallets`.',
                            'Jalankan `SELECT snapshot_date, active_wallets, gross_volume_mio_idr, ROUND(AVG(gross_volume_mio_idr) OVER w, 2) AS rolling_7d_avg_mio, MAX(active_wallets) OVER w AS rolling_7d_peak_wallets FROM daily_kpi_snapshots WINDOW w AS (ORDER BY snapshot_date ASC ROWS BETWEEN 6 PRECEDING AND CURRENT ROW) ORDER BY snapshot_date ASC;`',
                        ],
                    ],
                    'xp_reward' => 60,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'How many rows are included in `ROWS BETWEEN 6 PRECEDING AND CURRENT ROW` once at least 7 rows exist?',
                        'id' => 'Berapa jumlah baris yang tercakup pada `ROWS BETWEEN 6 PRECEDING AND CURRENT ROW` setelah tersedia minimal 7 baris?',
                    ],
                    'options_json' => [
                        'en' => ['7 rows (6 before + current row)', '6 rows', '8 rows', '13 rows'],
                        'id' => ['7 baris (6 sebelumnya + baris saat ini)', '6 baris', '8 baris', '13 baris'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Count `6 preceding` plus `1 current row` = `7 rows` total.',
                        'id' => '`6 baris sebelumnya` ditambah `1 baris saat ini` berjumlah tepat `7 baris`.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Where does the named `WINDOW w AS (...)` clause appear in standard SQL clause order?',
                        'id' => 'Di mana letak klausa `WINDOW w AS (...)` dalam urutan klausa SQL standar?',
                    ],
                    'options_json' => [
                        'en' => ['After `HAVING` and before `ORDER BY`', 'Before `FROM`', 'Inside `WHERE`', 'After `LIMIT`'],
                        'id' => ['Sesudah `HAVING` dan sebelum `ORDER BY`', 'Sebelum `FROM`', 'Di dalam `WHERE`', 'Sesudah `LIMIT`'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'SQL evaluates `SELECT ... FROM ... WHERE ... GROUP BY ... HAVING ... WINDOW ... ORDER BY ... LIMIT`.',
                        'id' => 'Urutan standar SQL adalah `SELECT ... FROM ... WHERE ... GROUP BY ... HAVING ... WINDOW ... ORDER BY ... LIMIT`.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Which frame centers a 3-row average symmetrically around the current row (yesterday, today, tomorrow)?',
                        'id' => 'Frame mana yang menghitung rata-rata simetris 3-baris di sekitar baris saat ini (kemarin, hari ini, besok)?',
                    ],
                    'options_json' => [
                        'en' => [
                            '`ROWS BETWEEN 1 PRECEDING AND 1 FOLLOWING`',
                            '`ROWS BETWEEN 3 PRECEDING AND CURRENT ROW`',
                            '`ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW`',
                            '`ROWS BETWEEN CURRENT ROW AND 3 FOLLOWING`',
                        ],
                        'id' => [
                            '`ROWS BETWEEN 1 PRECEDING AND 1 FOLLOWING`',
                            '`ROWS BETWEEN 3 PRECEDING AND CURRENT ROW`',
                            '`ROWS BETWEEN UNBOUNDED PRECEDING AND CURRENT ROW`',
                            '`ROWS BETWEEN CURRENT ROW AND 3 FOLLOWING`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`1 PRECEDING` + `CURRENT ROW` + `1 FOLLOWING` forms a centered 3-row window.',
                        'id' => '`1 PRECEDING` + `CURRENT ROW` + `1 FOLLOWING` membentuk jendela simetris 3-baris.',
                    ],
                ],
            ],
        ];
    }
}
