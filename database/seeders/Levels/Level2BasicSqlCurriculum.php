<?php

declare(strict_types=1);

namespace Database\Seeders\Levels;

use App\Enums\ExerciseCheckType;

class Level2BasicSqlCurriculum
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function modules(): array
    {
        return [
            [
                'slug' => 'selecting-and-aliasing',
                'order_index' => 1,
                'title' => [
                    'en' => 'Projection, Aliases, Math & DISTINCT',
                    'id' => 'Proyeksi, Alias, Aritmatika & DISTINCT',
                ],
                'description' => [
                    'en' => 'Shape query columns with readable AS aliases, inline arithmetic expressions, DISTINCT deduplication, and text formatting.',
                    'id' => 'Bentuk kolom hasil dengan alias AS yang rapi, perhitungan langsung, DISTINCT, dan pemformatan teks dasar.',
                ],
                'lessons' => [
                    self::lesson21SelectAndAliases(),
                    self::lesson22DistinctAndTextBasics(),
                ],
            ],
            [
                'slug' => 'filtering-rows',
                'order_index' => 2,
                'title' => [
                    'en' => 'Precision Filtering with WHERE',
                    'id' => 'Penyaringan Presisi dengan WHERE',
                ],
                'description' => [
                    'en' => 'Filter records cleanly with comparison operators, BETWEEN ranges, IN lists, ILIKE patterns, boolean precedence, and IS NULL.',
                    'id' => 'Saring baris secara tepat memakai operator perbandingan, rentang BETWEEN, daftar IN, pola ILIKE, logika boolean, dan IS NULL.',
                ],
                'lessons' => [
                    self::lesson23FilteringWithWhere(),
                    self::lesson24RangesListsAndPatterns(),
                    self::lesson25BooleanLogicAndNulls(),
                ],
            ],
            [
                'slug' => 'sorting-and-pagination',
                'order_index' => 3,
                'title' => [
                    'en' => 'Sorting & Top-N Pagination',
                    'id' => 'Pengurutan & Paginasi Top-N',
                ],
                'description' => [
                    'en' => 'Control row order deterministically using ORDER BY, tie-breakers, NULLS LAST, LIMIT, and OFFSET.',
                    'id' => 'Kendalikan urutan baris secara pasti memakai ORDER BY, pemecah seri, NULLS LAST, LIMIT, dan OFFSET.',
                ],
                'lessons' => [
                    self::lesson26SortingWithOrderBy(),
                    self::lesson27LimitingAndPagination(),
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson21SelectAndAliases(): array
    {
        return [
            'slug' => 'select-and-column-aliases',
            'order_index' => 1,
            'xp_reward' => 60,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: SELECT Lists & Column Labels', 'url' => 'https://www.postgresql.org/docs/current/queries-select-lists.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'SELECT, Column Aliases (AS) & Inline Arithmetic',
                    'objectives_json' => [
                        'Rename output columns cleanly using the AS keyword.',
                        'Compute inline arithmetic expressions (+, -, *, /) on numeric columns.',
                        'Understand integer division vs numeric division in PostgreSQL.',
                    ],
                    'analogy_md' => "Think of a **column alias (`AS`)** like printing customer-friendly labels on a Kopi Nusantara menu board. Behind the scenes, the kitchen ledger stores `price_idr` and `cost_idr`, while the printed receipt shows `menu_price` and `gross_margin`.\n\nRenaming with `AS` changes **only** the output of your current query—it never renames columns inside the database table.",
                    'technical_md' => "You can combine raw columns and calculated expressions right inside `SELECT`:\n\n```sql\nSELECT\n    name AS item_name,\n    price_idr,\n    cost_idr,\n    price_idr - cost_idr AS margin_idr\nFROM menu_items;\n```\n\n| Arithmetic Expression | Meaning in PostgreSQL |\n| :--- | :--- |\n| `price_idr - cost_idr` | Gross profit per item in IDR |\n| `price_idr * 1.1` | Price including 10% tax (returns `NUMERIC`) |\n| `5 / 2` vs `5.0 / 2` | Integer division returns `2`; decimal division returns `2.5` |\n\n**Dialect Note:** Always use unquoted `snake_case` or `\"double quotes\"` for aliases in PostgreSQL—never `'single quotes'`, which denote text strings.",
                    'examples_json' => [
                        ['title' => 'Rename columns with AS', 'sql' => 'SELECT name AS item_name, price_idr AS price FROM menu_items;'],
                        ['title' => 'Compute unit gross margin per menu item', 'sql' => 'SELECT name, price_idr, cost_idr, price_idr - cost_idr AS margin_idr FROM menu_items;'],
                        ['title' => 'Preview 11% VAT tax on menu items', 'sql' => 'SELECT name, price_idr, ROUND(price_idr * 1.11, 0) AS price_with_vat FROM menu_items;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Using single quotes around an alias',
                            'wrong' => "SELECT name AS 'item_name' FROM menu_items;",
                            'right' => 'SELECT name AS item_name FROM menu_items;',
                            'note' => 'PostgreSQL expects identifiers (unquoted or `"double-quoted"`) after `AS`, not single-quoted strings.',
                        ],
                        [
                            'title' => 'Assuming integer division keeps decimals',
                            'wrong' => 'SELECT name, (price_idr - cost_idr) / price_idr AS margin_ratio FROM menu_items;',
                            'right' => 'SELECT name, ROUND((price_idr - cost_idr) * 100.0 / price_idr, 1) AS margin_pct FROM menu_items;',
                            'note' => 'Dividing two `INT` columns truncates decimals (`0`!) in PostgreSQL unless you multiply by `100.0` or cast to `NUMERIC`.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'SELECT, Alias Kolom (AS) & Aritmatika Langsung',
                    'objectives_json' => [
                        'Mengubah nama label kolom hasil kueri secara rapi memakai kata kunci AS.',
                        'Menghitung ekspresi aritmatika langsung (+, -, *, /) pada kolom angka.',
                        'Memahami pembagian bilangan bulat vs pembagian desimal di PostgreSQL.',
                    ],
                    'analogy_md' => "Bayangkan **alias kolom (`AS`)** seperti mencetak label papan menu yang ramah pembaca di Kopi Nusantara. Di sistem dapur, kolom bernama `price_idr` dan `cost_idr`, sedangkan di laporan cukup tampil sebagai `item_name` dan `margin_idr`.\n\nMemberi `AS` hanya mengubah judul kolom pada **hasil kueri ini saja**—struktur tabel asli tidak berubah sama sekali.",
                    'technical_md' => "Kamu bisa menggabungkan kolom asli dan perhitungan langsung di dalam `SELECT`:\n\n```sql\nSELECT\n    name AS item_name,\n    price_idr,\n    cost_idr,\n    price_idr - cost_idr AS margin_idr\nFROM menu_items;\n```\n\n| Ekspresi Aritmatika | Arti di PostgreSQL |\n| :--- | :--- |\n| `price_idr - cost_idr` | Margin kotor per item dalam rupiah |\n| `price_idr * 1.1` | Harga plus pajak 10% (otomatis `NUMERIC`) |\n| `5 / 2` vs `5.0 / 2` | Pembagian bulat menghasilkan `2`; desimal menghasilkan `2.5` |\n\n**Catatan Dialek:** Di PostgreSQL, tulis alias memakai `snake_case` tanpa kutip atau `\"kutip ganda\"`—jangan pernah pakai `'kutip tunggal'`.",
                    'examples_json' => [
                        ['title' => 'Beri nama alias kolom dengan AS', 'sql' => 'SELECT name AS item_name, price_idr AS price FROM menu_items;'],
                        ['title' => 'Hitung margin kotor per item menu', 'sql' => 'SELECT name, price_idr, cost_idr, price_idr - cost_idr AS margin_idr FROM menu_items;'],
                        ['title' => 'Hitung simulasi PPN 11% pada harga menu', 'sql' => 'SELECT name, price_idr, ROUND(price_idr * 1.11, 0) AS price_with_vat FROM menu_items;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Memakai kutip tunggal untuk alias kolom',
                            'wrong' => "SELECT name AS 'item_name' FROM menu_items;",
                            'right' => 'SELECT name AS item_name FROM menu_items;',
                            'note' => 'PostgreSQL mengharapkan nama pengenal setelah `AS`, bukan literal string berkutip tunggal.',
                        ],
                        [
                            'title' => 'Mengira pembagian dua INT menghasilkan desimal',
                            'wrong' => 'SELECT name, (price_idr - cost_idr) / price_idr AS margin_ratio FROM menu_items;',
                            'right' => 'SELECT name, ROUND((price_idr - cost_idr) * 100.0 / price_idr, 1) AS margin_pct FROM menu_items;',
                            'note' => 'Pembagian `INT / INT` membuang angka di belakang koma (hasilnya `0`!) kecuali dikali `100.0` atau diubah ke desimal.',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => 'Task 1 (Guided): Select `name` aliased as `item_name` and `price_idr` aliased as `price` from `menu_items`.',
                        'id' => 'Tugas 1 (Terbimbing): Pilih `name` dengan alias `item_name` dan `price_idr` dengan alias `price` dari `menu_items`.',
                    ],
                    'starter_sql' => "SELECT name AS \nFROM menu_items;",
                    'reference_solution_sql' => 'SELECT name AS item_name, price_idr AS price FROM menu_items;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Use `column_name AS alias_name` for each selected column.',
                            'Check exact alias names: `item_name` and `price`.',
                            'Run `SELECT name AS item_name, price_idr AS price FROM menu_items;`',
                        ],
                        'id' => [
                            'Gunakan `nama_kolom AS nama_alias` untuk tiap kolom.',
                            'Pastikan nama alias tepat: `item_name` dan `price`.',
                            'Jalankan `SELECT name AS item_name, price_idr AS price FROM menu_items;`',
                        ],
                    ],
                    'xp_reward' => 30,
                ],
                [
                    'prompt' => [
                        'en' => 'Task 2 (Applied): From `menu_items`, select `name`, `price_idr`, and the calculated column `price_idr - cost_idr` aliased as `margin_idr`.',
                        'id' => 'Tugas 2 (Terapan): Dari `menu_items`, pilih `name`, `price_idr`, dan kolom hitung `price_idr - cost_idr` dengan alias `margin_idr`.',
                    ],
                    'starter_sql' => "SELECT name, price_idr, \nFROM menu_items;",
                    'reference_solution_sql' => 'SELECT name, price_idr, price_idr - cost_idr AS margin_idr FROM menu_items;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Subtract `cost_idr` from `price_idr` right inside the `SELECT` list.',
                            'Label the expression `AS margin_idr`.',
                            'Run `SELECT name, price_idr, price_idr - cost_idr AS margin_idr FROM menu_items;`',
                        ],
                        'id' => [
                            'Kurangkan `cost_idr` dari `price_idr` langsung di daftar `SELECT`.',
                            'Beri label `AS margin_idr`.',
                            'Jalankan `SELECT name, price_idr, price_idr - cost_idr AS margin_idr FROM menu_items;`',
                        ],
                    ],
                    'xp_reward' => 35,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'Does `SELECT name AS item_name` rename the column permanently in the `menu_items` table?',
                        'id' => 'Apakah `SELECT name AS item_name` mengubah nama kolom secara permanen di tabel `menu_items`?',
                    ],
                    'options_json' => [
                        'en' => ['Yes, permanently', 'No, only in the output of that query', 'Only after a page refresh', 'It creates a copy of the table'],
                        'id' => ['Ya, secara permanen', 'Tidak, hanya pada tabel hasil kueri tersebut', 'Hanya setelah refresh halaman', 'Membuat salinan tabel'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'Aliases only relabel output columns for the current query result.',
                        'id' => 'Alias hanya memberi label ulang pada kolom hasil untuk kueri tersebut.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'What does `SELECT 5 / 2;` return in PostgreSQL?',
                        'id' => 'Apa hasil dari `SELECT 5 / 2;` di PostgreSQL?',
                    ],
                    'options_json' => [
                        'en' => ['2.5', '2', '3', 'Error'],
                        'id' => ['2.5', '2', '3', 'Error'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'Integer division in PostgreSQL truncates the fractional remainder (`5 / 2 = 2`); write `5.0 / 2` for `2.5`.',
                        'id' => 'Pembagian bilangan bulat di PostgreSQL membuang sisa desimal (`5 / 2 = 2`); tulis `5.0 / 2` untuk hasil `2.5`.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Which alias syntax causes a syntax error in PostgreSQL?',
                        'id' => 'Sintaks alias mana yang memicu syntax error di PostgreSQL?',
                    ],
                    'options_json' => [
                        'en' => [
                            'SELECT price_idr AS unit_price FROM menu_items;',
                            'SELECT price_idr AS "Unit Price" FROM menu_items;',
                            "SELECT price_idr AS 'unit_price' FROM menu_items;",
                            'SELECT price_idr unit_price FROM menu_items;',
                        ],
                        'id' => [
                            'SELECT price_idr AS unit_price FROM menu_items;',
                            'SELECT price_idr AS "Unit Price" FROM menu_items;',
                            "SELECT price_idr AS 'unit_price' FROM menu_items;",
                            'SELECT price_idr unit_price FROM menu_items;',
                        ],
                    ],
                    'correct_option_index' => 2,
                    'explanation' => [
                        'en' => 'Single quotes represent literal text values, not column aliases.',
                        'id' => 'Kutip tunggal hanya dipakai untuk nilai teks literal, bukan alias kolom.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson22DistinctAndTextBasics(): array
    {
        return [
            'slug' => 'distinct-and-text-basics',
            'order_index' => 2,
            'xp_reward' => 60,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: SELECT DISTINCT', 'url' => 'https://www.postgresql.org/docs/current/queries-select-lists.html#QUERIES-DISTINCT'],
                ['label' => 'PostgreSQL Docs: String Functions & Operators', 'url' => 'https://www.postgresql.org/docs/current/functions-string.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Removing Duplicates with DISTINCT & Basic String Expressions',
                    'objectives_json' => [
                        'Deduplicate repeated values across one or multiple columns using SELECT DISTINCT.',
                        'Combine text columns smoothly with || or CONCAT().',
                        'Standardize display casing using UPPER() and LOWER().',
                    ],
                    'analogy_md' => "If a manager asks, *\"Which cities do we have customers in?\"*, printing `Jakarta, Bandung, Jakarta, Surabaya, Jakarta...` fourteen times is noisy. **`SELECT DISTINCT`** sweeps through the column and keeps only one copy of each unique value.\n\nMeanwhile, string concatenation (`||` or `CONCAT`) and casing functions (`UPPER`, `LOWER`) let you format clean display labels like `'[Coffee] Es Kopi Susu Gula Aren'` directly inside your SQL output.",
                    'technical_md' => "When you write `SELECT DISTINCT`, PostgreSQL removes duplicate **combinations** of every column in the `SELECT` list:\n\n```sql\n-- Unique cities in our customer base\nSELECT DISTINCT city\nFROM customers;\n\n-- Unique (city, membership_tier) pairs\nSELECT DISTINCT city, membership_tier\nFROM customers;\n```\n\nTo format text cleanly:\n- `||` joins strings (`'a' || ' - ' || 'b'`), though any `NULL` input turns `||` into `NULL`!\n- `CONCAT(a, ' - ', b)` safely treats `NULL` as empty text `''`.\n- `UPPER(col)` and `LOWER(col)` normalize case.\n\n**Dialect Note:** In MySQL, `||` means logical `OR` unless `PIPES_AS_CONCAT` is enabled—use `CONCAT()` if you need cross-dialect portability between PostgreSQL and MySQL.",
                    'examples_json' => [
                        ['title' => 'List unique menu categories', 'sql' => 'SELECT DISTINCT category FROM menu_items;'],
                        ['title' => 'List unique customer city and tier combinations', 'sql' => 'SELECT DISTINCT city, membership_tier FROM customers;'],
                        ['title' => 'Build formatted SKU labels safely with CONCAT', 'sql' => "SELECT CONCAT(UPPER(category), ': ', name) AS menu_label FROM menu_items;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Putting DISTINCT after the first column instead of right after SELECT',
                            'wrong' => 'SELECT category, DISTINCT is_available FROM menu_items;',
                            'right' => 'SELECT DISTINCT category, is_available FROM menu_items;',
                            'note' => '`DISTINCT` applies to the entire output row and must sit immediately after `SELECT`.',
                        ],
                        [
                            'title' => 'Using || with a nullable column (producing NULL)',
                            'wrong' => "SELECT name || ' (' || membership_tier || ')' AS badge FROM customers;",
                            'right' => "SELECT CONCAT(name, ' (', COALESCE(membership_tier, 'Standard'), ')') AS badge FROM customers;",
                            'note' => 'Joining any string with `NULL` using `||` collapses the whole result to `NULL`!',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Menghapus Duplikat dengan DISTINCT & Dasar Pengolahan Teks',
                    'objectives_json' => [
                        'Menghilangkan baris duplikat pada satu atau beberapa kolom memakai SELECT DISTINCT.',
                        'Menggabungkan teks kolom secara aman menggunakan || atau CONCAT().',
                        'Menyeragamkan huruf kapital dengan UPPER() dan LOWER().',
                    ],
                    'analogy_md' => "Jika manajer bertanya, *\"Kota mana saja yang sudah punya pelanggan?\"*, menampilkan `Jakarta, Bandung, Jakarta, Surabaya, Jakarta...` berulang-ulang tentu merepotkan. **`SELECT DISTINCT`** menyaring kolom tersebut dan menyisakan satu nilai unik untuk setiap kota.\n\nSementara itu, penggabungan string (`||` atau `CONCAT`) serta `UPPER`/`LOWER` membantu menyusun label tampilan rapi seperti `'COFFEE: Es Kopi Susu Gula Aren'` langsung dari SQL.",
                    'technical_md' => "Saat menulis `SELECT DISTINCT`, PostgreSQL menghapus **kombinasi baris** yang kembar di seluruh kolom `SELECT`:\n\n```sql\n-- Daftar kota unik pelanggan\nSELECT DISTINCT city\nFROM customers;\n\n-- Kombinasi unik (city, membership_tier)\nSELECT DISTINCT city, membership_tier\nFROM customers;\n```\n\nUntuk memformat teks:\n- `||` menggabung string (`'a' || ' - ' || 'b'`), tetapi jika salah satu bernilai `NULL`, seluruh hasil menjadi `NULL`!\n- `CONCAT(a, ' - ', b)` menganggap `NULL` sebagai teks kosong.\n- `UPPER(col)` dan `LOWER(col)` mengubah kapitalisasi huruf.\n\n**Catatan Dialek:** Di MySQL standar, `||` berarti operator logika `OR`; gunakan `CONCAT()` jika ingin kueri jalan di PostgreSQL maupun MySQL.",
                    'examples_json' => [
                        ['title' => 'Daftar kategori menu unik', 'sql' => 'SELECT DISTINCT category FROM menu_items;'],
                        ['title' => 'Kombinasi unik kota dan tier pelanggan', 'sql' => 'SELECT DISTINCT city, membership_tier FROM customers;'],
                        ['title' => 'Buat label menu rapi dengan UPPER dan CONCAT', 'sql' => "SELECT CONCAT(UPPER(category), ': ', name) AS menu_label FROM menu_items;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Meletakkan DISTINCT di tengah daftar kolom',
                            'wrong' => 'SELECT category, DISTINCT is_available FROM menu_items;',
                            'right' => 'SELECT DISTINCT category, is_available FROM menu_items;',
                            'note' => '`DISTINCT` berlaku untuk keseluruhan baris output dan harus diletakkan tepat setelah `SELECT`.',
                        ],
                        [
                            'title' => 'Memakai || pada kolom yang bisa bernilai NULL',
                            'wrong' => "SELECT name || ' (' || membership_tier || ')' AS badge FROM customers;",
                            'right' => "SELECT CONCAT(name, ' (', COALESCE(membership_tier, 'Standard'), ')') AS badge FROM customers;",
                            'note' => 'Menggabung string dengan `NULL` memakai `||` mengubah seluruh teks menjadi `NULL`!',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => 'Task 1 (Guided): Return every unique `city` from the `customers` table without duplicates.',
                        'id' => 'Tugas 1 (Terbimbing): Tampilkan daftar unik `city` dari tabel `customers` tanpa duplikat.',
                    ],
                    'starter_sql' => "SELECT \nFROM customers;",
                    'reference_solution_sql' => 'SELECT DISTINCT city FROM customers;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'hints_json' => [
                        'en' => [
                            'Place `DISTINCT` right after `SELECT`.',
                            'Select `city` from `customers`.',
                            'Run `SELECT DISTINCT city FROM customers;`',
                        ],
                        'id' => [
                            'Letakkan `DISTINCT` tepat setelah `SELECT`.',
                            'Pilih kolom `city` dari `customers`.',
                            'Jalankan `SELECT DISTINCT city FROM customers;`',
                        ],
                    ],
                    'xp_reward' => 30,
                ],
                [
                    'prompt' => [
                        'en' => 'Task 2 (Applied): From `branches`, select `name` and `UPPER(city) AS city_upper` for all cafe locations.',
                        'id' => 'Tugas 2 (Terapan): Dari `branches`, pilih `name` dan `UPPER(city) AS city_upper` untuk semua cabang kafe.',
                    ],
                    'starter_sql' => "SELECT name, \nFROM branches;",
                    'reference_solution_sql' => 'SELECT name, UPPER(city) AS city_upper FROM branches;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Query the `branches` table.',
                            'Wrap `city` inside `UPPER(city)` and alias it `AS city_upper`.',
                            'Run `SELECT name, UPPER(city) AS city_upper FROM branches;`',
                        ],
                        'id' => [
                            'Ambil dari tabel `branches`.',
                            'Bungkus `city` dengan `UPPER(city)` lalu beri alias `AS city_upper`.',
                            'Jalankan `SELECT name, UPPER(city) AS city_upper FROM branches;`',
                        ],
                    ],
                    'xp_reward' => 35,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'What does `SELECT DISTINCT category, is_available FROM menu_items;` return?',
                        'id' => 'Apa yang dikembalikan `SELECT DISTINCT category, is_available FROM menu_items;`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Each unique combination of `(category, is_available)` once',
                            'Only unique categories ignoring `is_available`',
                            'Every row in `menu_items`',
                            'Only rows where `is_available` is `TRUE`',
                        ],
                        'id' => [
                            'Setiap pasangan unik `(category, is_available)` satu kali',
                            'Hanya kategori unik tanpa memedulikan `is_available`',
                            'Semua baris di `menu_items`',
                            'Hanya baris yang `is_available = TRUE`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`DISTINCT` deduplicates across the full tuple of selected columns.',
                        'id' => '`DISTINCT` menghapus duplikat berdasarkan kombinasi seluruh kolom di `SELECT`.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'What does `\'Hello \' || NULL` evaluate to in PostgreSQL?',
                        'id' => 'Apa hasil dari `\'Halo \' || NULL` di PostgreSQL?',
                    ],
                    'options_json' => [
                        'en' => ["'Hello '", "'Hello NULL'", 'NULL', 'Syntax error'],
                        'id' => ["'Halo '", "'Halo NULL'", 'NULL', 'Error sintaks'],
                    ],
                    'correct_option_index' => 2,
                    'explanation' => [
                        'en' => 'Standard `||` propagates `NULL`; use `CONCAT()` or `COALESCE()` when columns may be `NULL`.',
                        'id' => 'Operator `||` menyebarkan `NULL`; gunakan `CONCAT()` atau `COALESCE()` jika nilai bisa `NULL`.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why should portable SQL scripts prefer `CONCAT(a, b)` over `a || b`?',
                        'id' => 'Mengapa skrip SQL lintas-database sebaiknya memakai `CONCAT(a, b)` daripada `a || b`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'In default MySQL, `||` means logical OR rather than string concatenation',
                            '`||` only works on integers',
                            '`CONCAT` deletes duplicate spaces',
                            'PostgreSQL does not support `||`',
                        ],
                        'id' => [
                            'Di MySQL bawaan, `||` berarti logika OR, bukan penggabung teks',
                            '`||` hanya berlaku untuk angka',
                            '`CONCAT` menghapus spasi ganda',
                            'PostgreSQL tidak mendukung `||`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`CONCAT()` works consistently in PostgreSQL, MySQL, and SQL Server without `NULL` propagation.',
                        'id' => '`CONCAT()` berjalan konsisten di PostgreSQL, MySQL, dan SQL Server tanpa merubah hasil jadi `NULL`.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson23FilteringWithWhere(): array
    {
        return [
            'slug' => 'filtering-with-where',
            'order_index' => 3,
            'xp_reward' => 65,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Comparison Functions & Operators', 'url' => 'https://www.postgresql.org/docs/current/functions-comparison.html'],
                ['label' => 'PostgreSQL Docs: WHERE Clause', 'url' => 'https://www.postgresql.org/docs/current/queries-table-expressions.html#QUERIES-WHERE'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Filtering Rows with WHERE & Comparison Operators',
                    'objectives_json' => [
                        'Filter rows accurately using =, != (or <>), <, <=, >, and >=.',
                        'Understand why SELECT column aliases cannot be referenced inside WHERE.',
                        'Compare dates, booleans, numbers, and case-sensitive text strings in PostgreSQL.',
                    ],
                    'analogy_md' => "Think of `WHERE` like setting filters on a food delivery app: *\"Show me available Coffee drinks under Rp 25,000.\"* Instead of reading all 14 menu items manually, `WHERE` checks every row against your condition and passes only matching rows forward.\n\nCrucially, PostgreSQL evaluates **`FROM` first, `WHERE` second, and `SELECT` third**. That single rule explains why you cannot invent an alias in `SELECT` (like `price_idr AS p`) and immediately use `p` inside `WHERE`—when `WHERE` runs, `SELECT` has not happened yet!",
                    'technical_md' => "Comparison operators evaluate row by row:\n\n| Operator | Meaning | Example |\n| :--- | :--- | :--- |\n| `=` / `<>` (`!=`) | Equal / Not equal | `status = 'completed'`, `status <> 'cancelled'` |\n| `<`, `<=`, `>`, `>=` | Numeric, text, or date bounds | `price_idr <= 25000`, `order_date >= '2026-11-05'` |\n\n```sql\nSELECT name, price_idr\nFROM menu_items\nWHERE category = 'Coffee' AND price_idr <= 25000;\n```\n\n**Critical Execution Order:** `FROM` -> `WHERE` -> `SELECT`.\nBecause `WHERE` executes before `SELECT`, repeat the original expression (`price_idr - cost_idr > 15000`) in `WHERE` instead of referencing a `SELECT` alias.",
                    'examples_json' => [
                        ['title' => 'Available Coffee items', 'sql' => "SELECT name, price_idr FROM menu_items WHERE category = 'Coffee' AND is_available = TRUE;"],
                        ['title' => 'Completed orders from Nov 10 onward', 'sql' => "SELECT id, customer_id, order_date, payment_method FROM orders WHERE status = 'completed' AND order_date >= '2026-11-10';"],
                        ['title' => 'Filter on calculated margin directly in WHERE', 'sql' => 'SELECT name, price_idr - cost_idr AS margin_idr FROM menu_items WHERE price_idr - cost_idr >= 18000;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Referencing a SELECT alias inside WHERE',
                            'wrong' => 'SELECT name, price_idr AS p FROM menu_items WHERE p > 25000;',
                            'right' => 'SELECT name, price_idr AS p FROM menu_items WHERE price_idr > 25000;',
                            'note' => '`WHERE` runs before `SELECT` in SQL logical execution order, so `p` does not exist yet.',
                        ],
                        [
                            'title' => 'Using == instead of = in SQL',
                            'wrong' => "SELECT name FROM customers WHERE city == 'Jakarta';",
                            'right' => "SELECT name FROM customers WHERE city = 'Jakarta';",
                            'note' => 'SQL uses a single `=` for equality comparisons, never `==`.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Menyaring Baris dengan WHERE & Operator Perbandingan',
                    'objectives_json' => [
                        'Menyaring baris secara akurat memakai =, != (atau <>), <, <=, >, dan >=.',
                        'Memahami alasan alias kolom di SELECT tidak bisa dipakai di dalam WHERE.',
                        'Membandingkan tanggal, boolean, angka, dan teks secara tepat di PostgreSQL.',
                    ],
                    'analogy_md' => "Bayangkan `WHERE` seperti filter di aplikasi pesan antar: *\"Tampilkan minuman Coffee yang tersedia dengan harga di bawah Rp 25.000.\"* Alih-alih memeriksa semua item satu per satu, `WHERE` menguji tiap baris dan hanya meloloskan yang memenuhi syarat.\n\nPenting diingat: PostgreSQL mengevaluasi **`FROM` lebih dulu, lalu `WHERE`, baru `SELECT`**. Urutan ini menjelaskan mengapa alias yang dibuat di `SELECT` (misal `price_idr AS p`) belum dikenal saat `WHERE` dijalankan!",
                    'technical_md' => "Operator perbandingan menguji setiap baris satu per satu:\n\n| Operator | Arti | Contoh |\n| :--- | :--- | :--- |\n| `=` / `<>` (`!=`) | Sama dengan / Tidak sama dengan | `status = 'completed'`, `status <> 'cancelled'` |\n| `<`, `<=`, `>`, `>=` | Batas angka, teks, atau tanggal | `price_idr <= 25000`, `order_date >= '2026-11-05'` |\n\n```sql\nSELECT name, price_idr\nFROM menu_items\nWHERE category = 'Coffee' AND price_idr <= 25000;\n```\n\n**Urutan Eksekusi Penting:** `FROM` -> `WHERE` -> `SELECT`.\nKarena `WHERE` berjalan sebelum `SELECT`, tulis ulang ekspresi aslinya (`price_idr - cost_idr >= 18000`) di `WHERE`, bukan aliasnya.",
                    'examples_json' => [
                        ['title' => 'Menu Coffee yang tersedia', 'sql' => "SELECT name, price_idr FROM menu_items WHERE category = 'Coffee' AND is_available = TRUE;"],
                        ['title' => 'Pesanan selesai sejak 10 November', 'sql' => "SELECT id, customer_id, order_date, payment_method FROM orders WHERE status = 'completed' AND order_date >= '2026-11-10';"],
                        ['title' => 'Filter ekspresi margin langsung di WHERE', 'sql' => 'SELECT name, price_idr - cost_idr AS margin_idr FROM menu_items WHERE price_idr - cost_idr >= 18000;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Memakai alias SELECT di dalam WHERE',
                            'wrong' => 'SELECT name, price_idr AS p FROM menu_items WHERE p > 25000;',
                            'right' => 'SELECT name, price_idr AS p FROM menu_items WHERE price_idr > 25000;',
                            'note' => '`WHERE` dievaluasi sebelum `SELECT` sehingga alias `p` belum terbentuk.',
                        ],
                        [
                            'title' => 'Menulis == alih-alih = di SQL',
                            'wrong' => "SELECT name FROM customers WHERE city == 'Jakarta';",
                            'right' => "SELECT name FROM customers WHERE city = 'Jakarta';",
                            'note' => 'SQL memakai satu tanda sama dengan (`=`) untuk perbandingan kesamaan, bukan `==`.',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => 'Task 1 (Guided): Select `name`, `category`, and `price_idr` from `menu_items` where `is_available = TRUE` and `price_idr <= 24000`.',
                        'id' => 'Tugas 1 (Terbimbing): Pilih `name`, `category`, dan `price_idr` dari `menu_items` yang `is_available = TRUE` dan `price_idr <= 24000`.',
                    ],
                    'starter_sql' => "SELECT name, category, price_idr\nFROM menu_items\nWHERE ",
                    'reference_solution_sql' => 'SELECT name, category, price_idr FROM menu_items WHERE is_available = TRUE AND price_idr <= 24000;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'hints_json' => [
                        'en' => [
                            'Combine two conditions in `WHERE` using `AND`.',
                            'Check availability with `is_available = TRUE` and price with `price_idr <= 24000`.',
                            'Run `SELECT name, category, price_idr FROM menu_items WHERE is_available = TRUE AND price_idr <= 24000;`',
                        ],
                        'id' => [
                            'Gabungkan dua syarat di `WHERE` menggunakan `AND`.',
                            'Saring `is_available = TRUE` dan `price_idr <= 24000`.',
                            'Jalankan `SELECT name, category, price_idr FROM menu_items WHERE is_available = TRUE AND price_idr <= 24000;`',
                        ],
                    ],
                    'xp_reward' => 30,
                ],
                [
                    'prompt' => [
                        'en' => "Task 2 (Applied): Select `id`, `customer_id`, `order_date`, and `payment_method` from `orders` where `status = 'completed'` and `order_date >= '2026-11-10'`.",
                        'id' => "Tugas 2 (Terapan): Pilih `id`, `customer_id`, `order_date`, dan `payment_method` dari `orders` yang `status = 'completed'` dan `order_date >= '2026-11-10'`.",
                    ],
                    'starter_sql' => "SELECT id, customer_id, order_date, payment_method\nFROM orders\nWHERE ",
                    'reference_solution_sql' => "SELECT id, customer_id, order_date, payment_method FROM orders WHERE status = 'completed' AND order_date >= '2026-11-10';",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'hints_json' => [
                        'en' => [
                            'Wrap string and date literals in single quotes: `\'completed\'` and `\'2026-11-10\'`.',
                            'Join both conditions with `AND`.',
                            "Run `SELECT id, customer_id, order_date, payment_method FROM orders WHERE status = 'completed' AND order_date >= '2026-11-10';`",
                        ],
                        'id' => [
                            'Bungkus teks dan tanggal dengan kutip tunggal: `\'completed\'` dan `\'2026-11-10\'`.',
                            'Gabungkan kedua syarat memakai `AND`.',
                            "Jalankan `SELECT id, customer_id, order_date, payment_method FROM orders WHERE status = 'completed' AND order_date >= '2026-11-10';`",
                        ],
                    ],
                    'xp_reward' => 35,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'Why does `SELECT price_idr AS p FROM menu_items WHERE p > 20000;` fail?',
                        'id' => 'Mengapa `SELECT price_idr AS p FROM menu_items WHERE p > 20000;` menghasilkan error?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Aliases cannot be single letters',
                            '`WHERE` runs before `SELECT`, so `p` does not exist yet during filtering',
                            '`>` cannot compare prices',
                            '`menu_items` has no `price_idr` column',
                        ],
                        'id' => [
                            'Alias tidak boleh satu huruf',
                            '`WHERE` dievaluasi sebelum `SELECT`, jadi alias `p` belum ada saat penyaringan',
                            '`>` tidak bisa membandingkan harga',
                            '`menu_items` tidak memiliki kolom `price_idr`',
                        ],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'PostgreSQL evaluates `FROM` -> `WHERE` -> `SELECT`, so aliases defined in `SELECT` are unavailable in `WHERE`.',
                        'id' => 'PostgreSQL memproses `FROM` -> `WHERE` -> `SELECT`, sehingga alias `SELECT` belum tersedia di `WHERE`.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Which two operators both mean "not equal" in PostgreSQL?',
                        'id' => 'Dua operator mana yang sama-sama berarti "tidak sama dengan" di PostgreSQL?',
                    ],
                    'options_json' => [
                        'en' => ['!= and <>', '== and ===', '~= and /=', '>< and =!'],
                        'id' => ['!= dan <>', '== dan ===', '~= dan /=', '>< dan =!'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Both `<>` (standard SQL) and `!=` work identically in PostgreSQL.',
                        'id' => 'Baik `<>` (standar SQL) maupun `!=` sama-sama valid di PostgreSQL.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'In `WHERE category = \'Coffee\'`, what happens if you accidentally write `\'coffee\'` lowercase?',
                        'id' => 'Pada `WHERE category = \'Coffee\'`, apa yang terjadi jika kamu menulis `\'coffee\'` huruf kecil semua?',
                    ],
                    'options_json' => [
                        'en' => [
                            'PostgreSQL still matches `Coffee` automatically',
                            'No rows match because `=` string comparison is case-sensitive in PostgreSQL',
                            'PostgreSQL converts the column to lowercase permanently',
                            'It throws a syntax error',
                        ],
                        'id' => [
                            'PostgreSQL otomatis mencocokkan `Coffee`',
                            'Tidak ada baris yang cocok karena perbandingan `=` bersifat peka huruf besar/kecil (case-sensitive)',
                            'PostgreSQL mengubah data di tabel jadi huruf kecil',
                            'Memunculkan syntax error',
                        ],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'Text equality `=` in PostgreSQL is case-sensitive unless you normalize with `LOWER()` or use `ILIKE`.',
                        'id' => 'Perbandingan teks `=` di PostgreSQL bersifat case-sensitive kecuali memakai `LOWER()` atau `ILIKE`.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson24RangesListsAndPatterns(): array
    {
        return [
            'slug' => 'ranges-lists-and-patterns',
            'order_index' => 4,
            'xp_reward' => 65,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Pattern Matching (LIKE / ILIKE)', 'url' => 'https://www.postgresql.org/docs/current/functions-matching.html'],
                ['label' => 'PostgreSQL Docs: BETWEEN & IN', 'url' => 'https://www.postgresql.org/docs/current/functions-comparison.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Smart Filters: BETWEEN, IN & Pattern Matching (LIKE / ILIKE)',
                    'objectives_json' => [
                        'Filter inclusive number and date ranges with BETWEEN ... AND ...',
                        'Match discrete value lists cleanly using IN (...) and NOT IN (...).',
                        'Search partial text patterns with LIKE, ILIKE, % (any chars), and _ (one char).',
                    ],
                    'analogy_md' => "Writing `city = 'Jakarta' OR city = 'Bandung' OR city = 'Surabaya'` gets tedious fast. **`IN`** turns that long chain into a crisp checklist: `city IN ('Jakarta', 'Bandung', 'Surabaya')`.\n\nLikewise, **`BETWEEN 20000 AND 30000`** checks an inclusive range cleanly, while **`ILIKE '%kopi%'`** acts like a case-insensitive search bar that matches `'Es Kopi Susu Gula Aren'` and `'Kopi Tubruk Gayo'` anywhere in the name.",
                    'technical_md' => "| Filter Tool | Behavior | Key Detail |\n| :--- | :--- | :--- |\n| `a BETWEEN x AND y` | Inclusive range (`a >= x AND a <= y`) | Both endpoints are included! |\n| `a IN (v1, v2, ...)` | Matches any value in the list | Cleaner than repeated `OR` |\n| `a LIKE '%pat%'` | Case-sensitive wildcard search | `%` = 0+ chars, `_` = exactly 1 char |\n| `a ILIKE '%pat%'` | Case-**insensitive** wildcard search | PostgreSQL superpower! |\n\n```sql\nSELECT name, category, price_idr\nFROM menu_items\nWHERE name ILIKE '%kopi%'\n  AND price_idr BETWEEN 15000 AND 30000;\n```\n\n**Dialect Note:** `ILIKE` is PostgreSQL-specific. MySQL and SQLite use `LIKE` (which is case-insensitive for ASCII letters by default).",
                    'examples_json' => [
                        ['title' => 'Search drinks containing "kopi" case-insensitively', 'sql' => "SELECT name, category, price_idr FROM menu_items WHERE name ILIKE '%kopi%';"],
                        ['title' => 'Filter menu items by inclusive price range', 'sql' => 'SELECT name, price_idr, calories FROM menu_items WHERE price_idr BETWEEN 20000 AND 28000;'],
                        ['title' => 'Filter customers in Jakarta or Bandung', 'sql' => "SELECT name, city, membership_tier FROM customers WHERE city IN ('Jakarta', 'Bandung');"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Forgetting % wildcards inside LIKE / ILIKE',
                            'wrong' => "SELECT name FROM menu_items WHERE name ILIKE 'kopi';",
                            'right' => "SELECT name FROM menu_items WHERE name ILIKE '%kopi%';",
                            'note' => 'Without `%` wildcards, `ILIKE` matches only the exact full string `"kopi"`.',
                        ],
                        [
                            'title' => 'Reversing bounds in BETWEEN (high AND low)',
                            'wrong' => 'SELECT name, price_idr FROM menu_items WHERE price_idr BETWEEN 30000 AND 20000;',
                            'right' => 'SELECT name, price_idr FROM menu_items WHERE price_idr BETWEEN 20000 AND 30000;',
                            'note' => '`BETWEEN` always requires `lower_bound AND upper_bound`—reversing them returns 0 rows.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Filter Cerdas: BETWEEN, IN & Pencarian Pola (LIKE / ILIKE)',
                    'objectives_json' => [
                        'Menyaring rentang angka dan tanggal inklusif menggunakan BETWEEN ... AND ...',
                        'Mencocokkan daftar nilai secara ringkas dengan IN (...) dan NOT IN (...).',
                        'Mencari potongan teks memakai LIKE, ILIKE, % (bebas karakter), dan _ (1 karakter).',
                    ],
                    'analogy_md' => "Menulis `city = 'Jakarta' OR city = 'Bandung' OR city = 'Surabaya'` berulang-ulang cepat membuat kueri berantakan. **`IN`** meringkasnya menjadi daftar bersih: `city IN ('Jakarta', 'Bandung', 'Surabaya')`.\n\nBegitu juga **`BETWEEN 20000 AND 30000`** untuk rentang harga inklusif, dan **`ILIKE '%kopi%'`** yang bekerja layaknya kotak pencarian tanpa mempedulikan huruf besar atau kecil.",
                    'technical_md' => "| Fitur Filter | Cara Kerja | Catatan Penting |\n| :--- | :--- | :--- |\n| `a BETWEEN x AND y` | Rentang inklusif (`a >= x AND a <= y`) | Kedua batas ikut termasuk |\n| `a IN (v1, v2, ...)` | Cocok dengan salah satu isi daftar | Lebih rapi dari banyak `OR` |\n| `a LIKE '%pola%'` | Pencarian pola peka huruf kapital | `%` = 0+ karakter, `_` = tepat 1 karakter |\n| `a ILIKE '%pola%'` | Pencarian pola **tidak** peka kapital | Fitur khas PostgreSQL |\n\n```sql\nSELECT name, category, price_idr\nFROM menu_items\nWHERE name ILIKE '%kopi%'\n  AND price_idr BETWEEN 15000 AND 30000;\n```\n\n**Catatan Dialek:** `ILIKE` adalah fitur PostgreSQL. Di MySQL dan SQLite, `LIKE` sudah tidak peka huruf kapital untuk karakter ASCII.",
                    'examples_json' => [
                        ['title' => 'Cari menu yang mengandung kata "kopi"', 'sql' => "SELECT name, category, price_idr FROM menu_items WHERE name ILIKE '%kopi%';"],
                        ['title' => 'Saring menu pada rentang harga 20rb - 28rb', 'sql' => 'SELECT name, price_idr, calories FROM menu_items WHERE price_idr BETWEEN 20000 AND 28000;'],
                        ['title' => 'Saring pelanggan di Jakarta atau Bandung', 'sql' => "SELECT name, city, membership_tier FROM customers WHERE city IN ('Jakarta', 'Bandung');"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Lupa wildcard % di LIKE / ILIKE',
                            'wrong' => "SELECT name FROM menu_items WHERE name ILIKE 'kopi';",
                            'right' => "SELECT name FROM menu_items WHERE name ILIKE '%kopi%';",
                            'note' => 'Tanpa `%`, `ILIKE` hanya cocok jika seluruh nama menu persis `"kopi"`.',
                        ],
                        [
                            'title' => 'Menukar urutan batas BETWEEN (tinggi dulu baru rendah)',
                            'wrong' => 'SELECT name, price_idr FROM menu_items WHERE price_idr BETWEEN 30000 AND 20000;',
                            'right' => 'SELECT name, price_idr FROM menu_items WHERE price_idr BETWEEN 20000 AND 30000;',
                            'note' => '`BETWEEN` wajib berurutan `batas_bawah AND batas_atas`; jika terbalik hasilnya 0 baris.',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => 'Task 1 (Guided): Select `name`, `category`, and `calories` from `menu_items` where `calories` is `BETWEEN 150 AND 350`.',
                        'id' => 'Tugas 1 (Terbimbing): Pilih `name`, `category`, dan `calories` dari `menu_items` dengan `calories` `BETWEEN 150 AND 350`.',
                    ],
                    'starter_sql' => "SELECT name, category, calories\nFROM menu_items\nWHERE ",
                    'reference_solution_sql' => 'SELECT name, category, calories FROM menu_items WHERE calories BETWEEN 150 AND 350;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'hints_json' => [
                        'en' => [
                            'Use the inclusive `BETWEEN` operator on `calories`.',
                            'Syntax: `calories BETWEEN 150 AND 350`.',
                            'Run `SELECT name, category, calories FROM menu_items WHERE calories BETWEEN 150 AND 350;`',
                        ],
                        'id' => [
                            'Gunakan operator `BETWEEN` pada kolom `calories`.',
                            'Sintaks: `calories BETWEEN 150 AND 350`.',
                            'Jalankan `SELECT name, category, calories FROM menu_items WHERE calories BETWEEN 150 AND 350;`',
                        ],
                    ],
                    'xp_reward' => 30,
                ],
                [
                    'prompt' => [
                        'en' => "Task 2 (Applied): Select `name`, `city`, and `loyalty_points` from `customers` where `city IN ('Jakarta', 'Bandung', 'Yogyakarta')` and `name ILIKE '%a%'`.",
                        'id' => "Tugas 2 (Terapan): Pilih `name`, `city`, dan `loyalty_points` dari `customers` yang `city IN ('Jakarta', 'Bandung', 'Yogyakarta')` dan `name ILIKE '%a%'`.",
                    ],
                    'starter_sql' => "SELECT name, city, loyalty_points\nFROM customers\nWHERE ",
                    'reference_solution_sql' => "SELECT name, city, loyalty_points FROM customers WHERE city IN ('Jakarta', 'Bandung', 'Yogyakarta') AND name ILIKE '%a%';",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'hints_json' => [
                        'en' => [
                            'Combine an `IN (...)` city check and an `ILIKE` pattern check with `AND`.',
                            "Pattern for containing letter 'a' case-insensitively: `name ILIKE '%a%'`.",
                            "Run `SELECT name, city, loyalty_points FROM customers WHERE city IN ('Jakarta', 'Bandung', 'Yogyakarta') AND name ILIKE '%a%';`",
                        ],
                        'id' => [
                            'Gabungkan filter `IN (...)` untuk kota dan `ILIKE` untuk nama memakai `AND`.',
                            "Pola mengandung huruf 'a' tanpa peduli kapital: `name ILIKE '%a%'`.",
                            "Jalankan `SELECT name, city, loyalty_points FROM customers WHERE city IN ('Jakarta', 'Bandung', 'Yogyakarta') AND name ILIKE '%a%';`",
                        ],
                    ],
                    'xp_reward' => 40,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'Does `price_idr BETWEEN 20000 AND 26000` include items priced at `20000` and `26000`?',
                        'id' => 'Apakah `price_idr BETWEEN 20000 AND 26000` mengikutsertakan item berharga `20000` dan `26000`?',
                    ],
                    'options_json' => [
                        'en' => ['Yes, both boundary values are included', 'No, only values strictly inside', 'Only 20000 is included', 'Only 26000 is included'],
                        'id' => ['Ya, kedua nilai batas ikut termasuk', 'Tidak, hanya nilai di antaranya', 'Hanya 20000 yang masuk', 'Hanya 26000 yang masuk'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`BETWEEN x AND y` is always inclusive (`>= x AND <= y`).',
                        'id' => '`BETWEEN x AND y` selalu bersifat inklusif (`>= x AND <= y`).',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'In `LIKE` / `ILIKE`, what does the underscore `_` wildcard match?',
                        'id' => 'Pada `LIKE` / `ILIKE`, apa yang dicocokkan oleh wildcard garis bawah `_`?',
                    ],
                    'options_json' => [
                        'en' => ['Zero or more characters', 'Exactly one single character', 'Only numeric digits', 'An actual space character only'],
                        'id' => ['Nol atau lebih karakter', 'Tepat satu karakter apa saja', 'Hanya angka', 'Hanya karakter spasi'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => '`%` matches any sequence of 0+ characters, whereas `_` matches exactly 1 character.',
                        'id' => '`%` cocok dengan 0 atau lebih karakter, sedangkan `_` cocok dengan tepat 1 karakter.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Which expression cleanly replaces `(city = \'Jakarta\' OR city = \'Bandung\')`?',
                        'id' => 'Ekspresi lebih rapi mana yang menggantikan `(city = \'Jakarta\' OR city = \'Bandung\')`?',
                    ],
                    'options_json' => [
                        'en' => [
                            "city IN ('Jakarta', 'Bandung')",
                            "city BETWEEN 'Jakarta' AND 'Bandung'",
                            "city LIKE 'Jakarta, Bandung'",
                            "city = ('Jakarta', 'Bandung')",
                        ],
                        'id' => [
                            "city IN ('Jakarta', 'Bandung')",
                            "city BETWEEN 'Jakarta' AND 'Bandung'",
                            "city LIKE 'Jakarta, Bandung'",
                            "city = ('Jakarta', 'Bandung')",
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`IN (...)` tests whether a column equals any value inside the list.',
                        'id' => '`IN (...)` memeriksa apakah kolom sama dengan salah satu nilai di daftar.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson25BooleanLogicAndNulls(): array
    {
        return [
            'slug' => 'boolean-logic-and-null-filters',
            'order_index' => 5,
            'xp_reward' => 65,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Operator Precedence', 'url' => 'https://www.postgresql.org/docs/current/sql-syntax-lexical.html#SQL-PRECEDENCE'],
                ['label' => 'PostgreSQL Docs: Logical Operators (Three-Valued Logic)', 'url' => 'https://www.postgresql.org/docs/current/functions-logical.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Boolean Precedence (AND, OR, NOT) & Three-Valued NULL Logic',
                    'objectives_json' => [
                        'Combine AND, OR, and NOT without falling into precedence bugs.',
                        'Filter missing or present values cleanly using IS NULL and IS NOT NULL.',
                        'Understand SQL three-valued logic (TRUE, FALSE, UNKNOWN) when NULL appears in filters.',
                    ],
                    'analogy_md' => "In school math, `2 + 3 * 4` equals `14` (not `20`) because multiplication binds tighter than addition. SQL has the exact same trap: **`AND` binds tighter than `OR`**! If you write `category = 'Coffee' OR category = 'Pastry' AND price_idr <= 25000`, SQL reads `Coffee` **or** `(cheap Pastry)`—letting pricey Rp 32,000 Cold Brew slip right through!\n\nLikewise, SQL uses **three-valued logic** (`TRUE`, `FALSE`, `UNKNOWN`). Because `NULL` means \"unknown\", asking `membership_tier != 'Gold'` yields `UNKNOWN` for customers with `NULL` tier—so `WHERE` silently drops them unless you explicitly include `OR membership_tier IS NULL`.",
                    'technical_md' => "Look at how parentheses fix `AND`/`OR` precedence:\n\n```sql\n-- BUG: matches expensive Coffee items too!\nSELECT name, category, price_idr FROM menu_items\nWHERE category = 'Coffee' OR category = 'Pastry' AND price_idr <= 25000;\n\n-- SAFE: parentheses group the OR first\nSELECT name, category, price_idr FROM menu_items\nWHERE (category = 'Coffee' OR category = 'Pastry') AND price_idr <= 25000;\n```\n\nAnd look at SQL three-valued truth behavior with `NULL`:\n\n| Expression when `membership_tier` is `NULL` | Result | Included by `WHERE`? |\n| :--- | :--- | :--- |\n| `membership_tier = 'Gold'` | `UNKNOWN` | No |\n| `membership_tier != 'Gold'` | `UNKNOWN` | No (Surprise!) |\n| `membership_tier IS NULL` | `TRUE` | Yes |\n| `membership_tier IS DISTINCT FROM 'Gold'` | `TRUE` | Yes (NULL-safe `!=`) |",
                    'examples_json' => [
                        ['title' => 'Parenthesized OR combined with AND', 'sql' => "SELECT name, category, price_idr FROM menu_items WHERE (category = 'Coffee' OR category = 'Pastry') AND price_idr <= 25000;"],
                        ['title' => 'Find Jakarta members with a tier (IS NOT NULL)', 'sql' => "SELECT name, city, membership_tier FROM customers WHERE city = 'Jakarta' AND membership_tier IS NOT NULL;"],
                        ['title' => 'NULL-safe inequality with IS DISTINCT FROM', 'sql' => "SELECT name, membership_tier FROM customers WHERE membership_tier IS DISTINCT FROM 'Gold';"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Mixing OR and AND without parentheses',
                            'wrong' => "SELECT name, category, price_idr FROM menu_items WHERE category = 'Coffee' OR category = 'Pastry' AND price_idr <= 25000;",
                            'right' => "SELECT name, category, price_idr FROM menu_items WHERE (category = 'Coffee' OR category = 'Pastry') AND price_idr <= 25000;",
                            'note' => 'Without parentheses, `AND` binds first and leaves expensive Coffee rows unfiltered.',
                        ],
                        [
                            'title' => 'Expecting != to include NULL rows',
                            'wrong' => "SELECT name, membership_tier FROM customers WHERE membership_tier != 'Gold';",
                            'right' => "SELECT name, membership_tier FROM customers WHERE membership_tier != 'Gold' OR membership_tier IS NULL;",
                            'note' => '`NULL != \'Gold\'` evaluates to `UNKNOWN`; add `OR ... IS NULL` (or use `IS DISTINCT FROM`) to keep NULL rows.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Prioritas Boolean (AND, OR, NOT) & Logika Tiga Nilai NULL',
                    'objectives_json' => [
                        'Menggabungkan AND, OR, dan NOT tanpa terjebak bug urutan prioritas.',
                        'Menyaring nilai ada atau kosong secara tepat dengan IS NULL dan IS NOT NULL.',
                        'Memahami logika tiga nilai SQL (TRUE, FALSE, UNKNOWN) saat kolom bernilai NULL.',
                    ],
                    'analogy_md' => "Di matematika, `2 + 3 * 4` bernilai `14` karena perkalian dihitung lebih dulu daripada penjumlahan. SQL punya jebakan serupa: **`AND` mengikat lebih kuat daripada `OR`**! Jika kamu menulis `category = 'Coffee' OR category = 'Pastry' AND price_idr <= 25000`, SQL membacanya sebagai `Coffee` **atau** `(Pastry murah)`—sehingga kopi Rp 32.000 ikut lolos!\n\nSelain itu, SQL memakai **logika tiga nilai** (`TRUE`, `FALSE`, `UNKNOWN`). Menguji `membership_tier != 'Gold'` pada baris `NULL` menghasilkan `UNKNOWN`, sehingga pelanggan tanpa tier ikut terbuang diam-diam kecuali kamu menambahkan `OR membership_tier IS NULL`.",
                    'technical_md' => "Lihat cara tanda kurung memperbaiki prioritas `AND`/`OR`:\n\n```sql\n-- BUG: kopi mahal ikut lolos!\nSELECT name, category, price_idr FROM menu_items\nWHERE category = 'Coffee' OR category = 'Pastry' AND price_idr <= 25000;\n\n-- AMAN: kurung mengevaluasi OR terlebih dahulu\nSELECT name, category, price_idr FROM menu_items\nWHERE (category = 'Coffee' OR category = 'Pastry') AND price_idr <= 25000;\n```\n\nPerilaku logika tiga nilai pada baris `membership_tier = NULL`:\n\n| Ekspresi saat `membership_tier` = `NULL` | Hasil | Lolos `WHERE`? |\n| :--- | :--- | :--- |\n| `membership_tier = 'Gold'` | `UNKNOWN` | Tidak |\n| `membership_tier != 'Gold'` | `UNKNOWN` | Tidak (Sering mengecoh!) |\n| `membership_tier IS NULL` | `TRUE` | Ya |\n| `membership_tier IS DISTINCT FROM 'Gold'` | `TRUE` | Ya (`!=` aman terhadap NULL) |",
                    'examples_json' => [
                        ['title' => 'Gunakan kurung untuk mengelompokkan OR dengan AND', 'sql' => "SELECT name, category, price_idr FROM menu_items WHERE (category = 'Coffee' OR category = 'Pastry') AND price_idr <= 25000;"],
                        ['title' => 'Pelanggan Jakarta yang sudah punya tier (IS NOT NULL)', 'sql' => "SELECT name, city, membership_tier FROM customers WHERE city = 'Jakarta' AND membership_tier IS NOT NULL;"],
                        ['title' => 'Perbandingan tidak sama yang aman dari NULL', 'sql' => "SELECT name, membership_tier FROM customers WHERE membership_tier IS DISTINCT FROM 'Gold';"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Mencampur OR dan AND tanpa tanda kurung',
                            'wrong' => "SELECT name, category, price_idr FROM menu_items WHERE category = 'Coffee' OR category = 'Pastry' AND price_idr <= 25000;",
                            'right' => "SELECT name, category, price_idr FROM menu_items WHERE (category = 'Coffee' OR category = 'Pastry') AND price_idr <= 25000;",
                            'note' => 'Tanpa kurung, `AND` dievaluasi duluan sehingga Coffee berharga mahal tetap tampil.',
                        ],
                        [
                            'title' => 'Mengira != ikut menampilkan baris NULL',
                            'wrong' => "SELECT name, membership_tier FROM customers WHERE membership_tier != 'Gold';",
                            'right' => "SELECT name, membership_tier FROM customers WHERE membership_tier != 'Gold' OR membership_tier IS NULL;",
                            'note' => '`NULL != \'Gold\'` bernilai `UNKNOWN`; tambahkan `OR ... IS NULL` atau pakai `IS DISTINCT FROM`.',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => "Task 1 (Guided): Select `name`, `category`, and `price_idr` from `menu_items` where `category` is `'Coffee'` OR `'Pastry'`, AND `price_idr <= 25000`.",
                        'id' => "Tugas 1 (Terbimbing): Pilih `name`, `category`, dan `price_idr` dari `menu_items` yang `category`-nya `'Coffee'` ATAU `'Pastry'`, DAN `price_idr <= 25000`.",
                    ],
                    'starter_sql' => "SELECT name, category, price_idr\nFROM menu_items\nWHERE ",
                    'reference_solution_sql' => "SELECT name, category, price_idr FROM menu_items WHERE (category = 'Coffee' OR category = 'Pastry') AND price_idr <= 25000;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'hints_json' => [
                        'en' => [
                            'Wrap the `OR` condition inside parentheses `(...)`.',
                            'Add `AND price_idr <= 25000` after the closing parenthesis.',
                            "Run `SELECT name, category, price_idr FROM menu_items WHERE (category = 'Coffee' OR category = 'Pastry') AND price_idr <= 25000;`",
                        ],
                        'id' => [
                            'Bungkus kondisi `OR` dengan tanda kurung `(...)`.',
                            'Tambahkan `AND price_idr <= 25000` di luar tanda kurung.',
                            "Jalankan `SELECT name, category, price_idr FROM menu_items WHERE (category = 'Coffee' OR category = 'Pastry') AND price_idr <= 25000;`",
                        ],
                    ],
                    'xp_reward' => 30,
                ],
                [
                    'prompt' => [
                        'en' => "Task 2 (Applied): Find `name` and `city` of all customers in `'Jakarta'` whose `membership_tier` is NOT NULL.",
                        'id' => "Tugas 2 (Terapan): Temukan `name` dan `city` pelanggan di `'Jakarta'` yang `membership_tier`-nya tidak NULL (`IS NOT NULL`).",
                    ],
                    'starter_sql' => "SELECT name, city\nFROM customers\nWHERE ",
                    'reference_solution_sql' => "SELECT name, city FROM customers WHERE city = 'Jakarta' AND membership_tier IS NOT NULL;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'hints_json' => [
                        'en' => [
                            'Filter by `city` and `membership_tier` together using `AND`.',
                            'Use `IS NOT NULL` rather than `!= NULL`.',
                            "Run `SELECT name, city FROM customers WHERE city = 'Jakarta' AND membership_tier IS NOT NULL;`",
                        ],
                        'id' => [
                            'Gabungkan filter `city` dan `membership_tier` dengan `AND`.',
                            'Gunakan `IS NOT NULL`, bukan `!= NULL`.',
                            "Jalankan `SELECT name, city FROM customers WHERE city = 'Jakarta' AND membership_tier IS NOT NULL;`",
                        ],
                    ],
                    'xp_reward' => 35,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'Which logical operator has higher precedence in SQL when parentheses are omitted?',
                        'id' => 'Operator logika mana yang memiliki prioritas lebih tinggi jika tanpa tanda kurung?',
                    ],
                    'options_json' => [
                        'en' => ['OR', 'AND', 'They always run left-to-right', 'LIKE'],
                        'id' => ['OR', 'AND', 'Selalu dari kiri ke kanan', 'LIKE'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'Precedence order is `NOT`, then `AND`, then `OR`.',
                        'id' => 'Urutan prioritas di SQL adalah `NOT`, lalu `AND`, lalu `OR`.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'What does `membership_tier != \'Gold\'` evaluate to on a row where `membership_tier` is `NULL`?',
                        'id' => 'Apa nilai dari `membership_tier != \'Gold\'` pada baris dengan `membership_tier` bernilai `NULL`?',
                    ],
                    'options_json' => [
                        'en' => ['TRUE', 'FALSE', 'UNKNOWN (excluded by WHERE)', '0'],
                        'id' => ['TRUE', 'FALSE', 'UNKNOWN (tidak lolos WHERE)', '0'],
                    ],
                    'correct_option_index' => 2,
                    'explanation' => [
                        'en' => 'Almost any comparison operator (`=`, `!=`, `<`) involving `NULL` yields `UNKNOWN`, which `WHERE` filters out.',
                        'id' => 'Hampir semua perbandingan (`=`, `!=`, `<`) dengan `NULL` menghasilkan `UNKNOWN` sehingga gugur di `WHERE`.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Which PostgreSQL operator safely treats two `NULL`s as equal and `NULL` vs `\'Gold\'` as distinct?',
                        'id' => 'Operator PostgreSQL mana yang membandingkan `NULL` secara aman (`NULL` vs `\'Gold\'` bernilai TRUE)?',
                    ],
                    'options_json' => [
                        'en' => ['IS DISTINCT FROM', '==', '!=', 'BETWEEN'],
                        'id' => ['IS DISTINCT FROM', '==', '!=', 'BETWEEN'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`IS DISTINCT FROM` and `IS NOT DISTINCT FROM` are PostgreSQL NULL-safe comparison operators.',
                        'id' => '`IS DISTINCT FROM` dan `IS NOT DISTINCT FROM` adalah operator pembanding aman terhadap `NULL` di PostgreSQL.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson26SortingWithOrderBy(): array
    {
        return [
            'slug' => 'sorting-with-order-by',
            'order_index' => 6,
            'xp_reward' => 65,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Sorting Rows (ORDER BY)', 'url' => 'https://www.postgresql.org/docs/current/queries-order.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Sorting Rows: ASC, DESC, Tie-Breakers & NULLS LAST',
                    'objectives_json' => [
                        'Sort results ascending (ASC) or descending (DESC) across multiple columns.',
                        'Add deterministic tie-breaker columns so tied rows appear in predictable order.',
                        'Control where NULL values appear using NULLS FIRST and NULLS LAST.',
                    ],
                    'analogy_md' => "Relational tables are **unordered bags of rows**—PostgreSQL makes zero promises about row order unless you explicitly add `ORDER BY`. Even if rows happen to appear in ID order today, an update or index scan tomorrow can scramble them.\n\nWhen two items tie on price, adding a second column (`ORDER BY price_idr DESC, name ASC`) acts like a tournament tie-breaker. And in PostgreSQL, **`NULL` sorts higher than any real value by default** (`DESC` puts `NULL`s at the very top!) unless you write `NULLS LAST`.",
                    'technical_md' => "```sql\nSELECT name, category, price_idr\nFROM menu_items\nWHERE is_available = TRUE\nORDER BY category ASC, price_idr DESC, name ASC;\n```\n\n| Clause Option | Default Behavior in PostgreSQL | Recommended Fix for Clean Reports |\n| :--- | :--- | :--- |\n| `ORDER BY col ASC` | `NULLS LAST` | Usually already clean |\n| `ORDER BY col DESC` | **`NULLS FIRST`** (NULLs jump to row #1!) | Add `NULLS LAST` when ranking non-null values |\n\nBecause `ORDER BY` evaluates **after** `SELECT`, you *are* allowed to sort by a `SELECT` alias (`ORDER BY margin_idr DESC`).\n\n**Dialect Note:** PostgreSQL and Oracle support `NULLS FIRST` / `NULLS LAST` natively (SQLite 3.30+ supports it too); MySQL places `NULL`s first on `ASC` and requires `ORDER BY col IS NULL, col DESC`.",
                    'examples_json' => [
                        ['title' => 'Sort menu by category A-Z then price high-to-low', 'sql' => 'SELECT category, name, price_idr FROM menu_items ORDER BY category ASC, price_idr DESC, name ASC;'],
                        ['title' => 'Sort customers putting NULL tiers at the bottom', 'sql' => 'SELECT name, membership_tier, loyalty_points FROM customers ORDER BY membership_tier ASC NULLS LAST, loyalty_points DESC;'],
                        ['title' => 'Sort by a computed SELECT alias', 'sql' => 'SELECT name, price_idr - cost_idr AS margin_idr FROM menu_items ORDER BY margin_idr DESC, id ASC;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Letting NULLs float to the top on DESC sort',
                            'wrong' => 'SELECT name, membership_tier FROM customers ORDER BY membership_tier DESC;',
                            'right' => 'SELECT name, membership_tier FROM customers ORDER BY membership_tier DESC NULLS LAST, name ASC;',
                            'note' => 'In PostgreSQL, `DESC` places `NULL` values first by default unless you specify `NULLS LAST`.',
                        ],
                        [
                            'title' => 'Writing DESC once expecting it to apply to all columns',
                            'wrong' => 'SELECT category, price_idr FROM menu_items ORDER BY category, price_idr DESC;',
                            'right' => 'SELECT category, price_idr FROM menu_items ORDER BY category DESC, price_idr DESC;',
                            'note' => 'Each column in `ORDER BY` has its own `ASC`/`DESC` direction (defaulting to `ASC` if omitted).',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Mengurutkan Baris: ASC, DESC, Pemecah Seri & NULLS LAST',
                    'objectives_json' => [
                        'Mengurutkan hasil naik (ASC) atau turun (DESC) berdasarkan satu atau lebih kolom.',
                        'Menambahkan kolom pemecah seri agar urutan baris yang bernilai sama tetap konsisten.',
                        'Mengatur posisi nilai NULL memakai NULLS FIRST dan NULLS LAST.',
                    ],
                    'analogy_md' => "Tabel relasional pada dasarnya adalah **kumpulan baris tanpa urutan baku**—PostgreSQL tidak menjamin urutan tampilannya kecuali kamu menulis `ORDER BY`. Jika hari ini tampak rapi sesuai `id`, besok setelah data diperbarui urutannya bisa berubah.\n\nSaat dua item memiliki harga sama, menambahkan kolom kedua (`ORDER BY price_idr DESC, name ASC`) berfungsi sebagai pemecah seri. Selain itu, di PostgreSQL nilai **`NULL` secara bawaan dianggap paling besar** (muncul di baris teratas saat `DESC`!) kecuali kamu tambahkan `NULLS LAST`.",
                    'technical_md' => "```sql\nSELECT name, category, price_idr\nFROM menu_items\nWHERE is_available = TRUE\nORDER BY category ASC, price_idr DESC, name ASC;\n```\n\n| Opsi Urutan | Perilaku Bawaan PostgreSQL | Praktik Terbaik Laporan |\n| :--- | :--- | :--- |\n| `ORDER BY col ASC` | `NULLS LAST` | Umumnya sudah rapi |\n| `ORDER BY col DESC` | **`NULLS FIRST`** (NULL muncul paling atas!) | Tambahkan `NULLS LAST` untuk peringkat |\n\nKarena `ORDER BY` dievaluasi **setelah** `SELECT`, kamu boleh mengurutkan memakai alias dari `SELECT` (`ORDER BY margin_idr DESC`).\n\n**Catatan Dialek:** PostgreSQL dan SQLite 3.30+ mendukung `NULLS FIRST` / `NULLS LAST` secara langsung; MySQL menaruh `NULL` di awal saat `ASC`.",
                    'examples_json' => [
                        ['title' => 'Urutkan menu per kategori A-Z lalu harga tertinggi', 'sql' => 'SELECT category, name, price_idr FROM menu_items ORDER BY category ASC, price_idr DESC, name ASC;'],
                        ['title' => 'Urutkan pelanggan dengan tier NULL di paling bawah', 'sql' => 'SELECT name, membership_tier, loyalty_points FROM customers ORDER BY membership_tier ASC NULLS LAST, loyalty_points DESC;'],
                        ['title' => 'Urutkan berdasarkan alias hasil perhitungan SELECT', 'sql' => 'SELECT name, price_idr - cost_idr AS margin_idr FROM menu_items ORDER BY margin_idr DESC, id ASC;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Membiarkan NULL naik ke paling atas saat DESC',
                            'wrong' => 'SELECT name, membership_tier FROM customers ORDER BY membership_tier DESC;',
                            'right' => 'SELECT name, membership_tier FROM customers ORDER BY membership_tier DESC NULLS LAST, name ASC;',
                            'note' => 'Secara default di PostgreSQL, `DESC` menempatkan `NULL` paling atas kecuali diberi `NULLS LAST`.',
                        ],
                        [
                            'title' => 'Mengira satu kata DESC berlaku untuk semua kolom',
                            'wrong' => 'SELECT category, price_idr FROM menu_items ORDER BY category, price_idr DESC;',
                            'right' => 'SELECT category, price_idr FROM menu_items ORDER BY category DESC, price_idr DESC;',
                            'note' => 'Arah `ASC`/`DESC` berlaku per kolom; jika tidak ditulis maka dianggap `ASC`.',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => 'Task 1 (Guided): Select `category`, `name`, and `price_idr` from `menu_items` where `is_available = TRUE`, ordered by `category ASC`, then `price_idr DESC`, then `name ASC`.',
                        'id' => 'Tugas 1 (Terbimbing): Pilih `category`, `name`, dan `price_idr` dari `menu_items` yang `is_available = TRUE`, urutkan `category ASC`, lalu `price_idr DESC`, lalu `name ASC`.',
                    ],
                    'starter_sql' => "SELECT category, name, price_idr\nFROM menu_items\nWHERE is_available = TRUE\nORDER BY ",
                    'reference_solution_sql' => 'SELECT category, name, price_idr FROM menu_items WHERE is_available = TRUE ORDER BY category ASC, price_idr DESC, name ASC;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'hints_json' => [
                        'en' => [
                            'Separate each sort column in `ORDER BY` with a comma.',
                            'Write `category ASC, price_idr DESC, name ASC`.',
                            'Run `SELECT category, name, price_idr FROM menu_items WHERE is_available = TRUE ORDER BY category ASC, price_idr DESC, name ASC;`',
                        ],
                        'id' => [
                            'Pisahkan tiap kolom pengurutan di `ORDER BY` dengan koma.',
                            'Tulis `category ASC, price_idr DESC, name ASC`.',
                            'Jalankan `SELECT category, name, price_idr FROM menu_items WHERE is_available = TRUE ORDER BY category ASC, price_idr DESC, name ASC;`',
                        ],
                    ],
                    'xp_reward' => 30,
                ],
                [
                    'prompt' => [
                        'en' => 'Task 2 (Applied): Select `name`, `membership_tier`, and `loyalty_points` from `customers`, ordered by `membership_tier ASC NULLS LAST`, then `loyalty_points DESC`.',
                        'id' => 'Tugas 2 (Terapan): Pilih `name`, `membership_tier`, dan `loyalty_points` dari `customers`, urutkan `membership_tier ASC NULLS LAST`, lalu `loyalty_points DESC`.',
                    ],
                    'starter_sql' => "SELECT name, membership_tier, loyalty_points\nFROM customers\nORDER BY ",
                    'reference_solution_sql' => 'SELECT name, membership_tier, loyalty_points FROM customers ORDER BY membership_tier ASC NULLS LAST, loyalty_points DESC;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'hints_json' => [
                        'en' => [
                            'Add `NULLS LAST` after `membership_tier ASC`.',
                            'Add `, loyalty_points DESC` as the second sort key.',
                            'Run `SELECT name, membership_tier, loyalty_points FROM customers ORDER BY membership_tier ASC NULLS LAST, loyalty_points DESC;`',
                        ],
                        'id' => [
                            'Tambahkan `NULLS LAST` setelah `membership_tier ASC`.',
                            'Tambahkan `, loyalty_points DESC` sebagai pengurutan kedua.',
                            'Jalankan `SELECT name, membership_tier, loyalty_points FROM customers ORDER BY membership_tier ASC NULLS LAST, loyalty_points DESC;`',
                        ],
                    ],
                    'xp_reward' => 35,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'By default in PostgreSQL, where do `NULL` values appear when running `ORDER BY membership_tier DESC`?',
                        'id' => 'Secara bawaan di PostgreSQL, di mana nilai `NULL` muncul saat menjalankan `ORDER BY membership_tier DESC`?',
                    ],
                    'options_json' => [
                        'en' => ['At the very top (`NULLS FIRST`)', 'At the very bottom (`NULLS LAST`)', 'Excluded from output', 'Replaced by 0'],
                        'id' => ['Di paling atas (`NULLS FIRST`)', 'Di paling bawah (`NULLS LAST`)', 'Dihilangkan dari hasil', 'Diubah jadi 0'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'PostgreSQL considers `NULL` larger than non-NULL values, so `DESC` places `NULL`s first unless `NULLS LAST` is specified.',
                        'id' => 'PostgreSQL menganggap `NULL` lebih besar dari nilai non-NULL, sehingga `DESC` menaruh `NULL` di awal kecuali diberi `NULLS LAST`.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why can `ORDER BY` reference an alias created in `SELECT`, while `WHERE` cannot?',
                        'id' => 'Mengapa `ORDER BY` bisa memakai alias yang dibuat di `SELECT`, sedangkan `WHERE` tidak bisa?',
                    ],
                    'options_json' => [
                        'en' => [
                            '`ORDER BY` executes after `SELECT`, whereas `WHERE` executes before `SELECT`',
                            '`WHERE` does not allow column names',
                            '`ORDER BY` runs before `FROM`',
                            '`SELECT` runs last of all',
                        ],
                        'id' => [
                            '`ORDER BY` dievaluasi setelah `SELECT`, sedangkan `WHERE` sebelum `SELECT`',
                            '`WHERE` tidak mengizinkan nama kolom',
                            '`ORDER BY` berjalan sebelum `FROM`',
                            '`SELECT` berjalan paling akhir',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Logical execution order is `FROM` -> `WHERE` -> `SELECT` -> `ORDER BY` -> `LIMIT`.',
                        'id' => 'Urutan eksekusi logis adalah `FROM` -> `WHERE` -> `SELECT` -> `ORDER BY` -> `LIMIT`.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'If you write `ORDER BY city, loyalty_points DESC`, how is `city` sorted?',
                        'id' => 'Jika menulis `ORDER BY city, loyalty_points DESC`, bagaimana arah urutan kolom `city`?',
                    ],
                    'options_json' => [
                        'en' => ['Ascending (`ASC`), because each column defaults to `ASC` independently', 'Descending (`DESC`)', 'Randomly', 'By string length'],
                        'id' => ['Naik (`ASC`), karena tiap kolom default `ASC` secara terpisah', 'Turun (`DESC`)', 'Acak', 'Berdasarkan panjang huruf'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Omitted sort direction always defaults to `ASC` per column.',
                        'id' => 'Arah pengurutan yang tidak ditulis selalu dianggap `ASC` untuk kolom tersebut.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson27LimitingAndPagination(): array
    {
        return [
            'slug' => 'limiting-and-pagination',
            'order_index' => 7,
            'xp_reward' => 65,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: LIMIT and OFFSET', 'url' => 'https://www.postgresql.org/docs/current/queries-limit.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Top-N Leaderboards & Page Slices with LIMIT & OFFSET',
                    'objectives_json' => [
                        'Return Top-N leaderboards by pairing ORDER BY with LIMIT.',
                        'Paginate through sorted tables cleanly using LIMIT N OFFSET M.',
                        'Explain why using LIMIT without ORDER BY produces unpredictable slices.',
                    ],
                    'analogy_md' => "Imagine browsing a café menu app that displays **4 items per page**. Page 1 shows items 1–4 (`LIMIT 4 OFFSET 0`), Page 2 skips the first 4 and shows items 5–8 (`LIMIT 4 OFFSET 4`), and so on.\n\nJust remember the golden rule: **`LIMIT` without `ORDER BY` is like grabbing 4 cards from a shuffled deck**—you get 4 items, but not necessarily the top 4 or a consistent page!",
                    'technical_md' => "```sql\n-- Top 3 most expensive available items\nSELECT name, price_idr\nFROM menu_items\nWHERE is_available = TRUE\nORDER BY price_idr DESC, id ASC\nLIMIT 3;\n\n-- Page 2 of 4 items sorted by id\nSELECT id, name, price_idr\nFROM menu_items\nORDER BY id ASC\nLIMIT 4 OFFSET 4;\n```\n\n| Clause Order (Syntax) | Execution Order |\n| :--- | :--- |\n| `SELECT` -> `FROM` -> `WHERE` -> `ORDER BY` -> `LIMIT` -> `OFFSET` | `FROM` -> `WHERE` -> `SELECT` -> `ORDER BY` -> `LIMIT/OFFSET` |\n\n**Dialect Note:** PostgreSQL, MySQL, and SQLite use `LIMIT n OFFSET m`. SQL Server uses `SELECT TOP n` or standard `OFFSET m ROWS FETCH NEXT n ROWS ONLY` (also supported by PostgreSQL!).",
                    'examples_json' => [
                        ['title' => 'Top 3 highest-priced available items', 'sql' => 'SELECT name, price_idr FROM menu_items WHERE is_available = TRUE ORDER BY price_idr DESC, id ASC LIMIT 3;'],
                        ['title' => 'Top 3 lowest-calorie drinks', 'sql' => "SELECT name, category, calories FROM menu_items WHERE category IN ('Coffee', 'Non-Coffee') ORDER BY calories ASC, id ASC LIMIT 3;"],
                        ['title' => 'Page 2 (rows 5-8) of menu_items by id', 'sql' => 'SELECT id, name, price_idr FROM menu_items ORDER BY id ASC LIMIT 4 OFFSET 4;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Putting LIMIT before ORDER BY',
                            'wrong' => 'SELECT name, price_idr FROM menu_items LIMIT 3 ORDER BY price_idr DESC;',
                            'right' => 'SELECT name, price_idr FROM menu_items ORDER BY price_idr DESC LIMIT 3;',
                            'note' => '`ORDER BY` always precedes `LIMIT` and `OFFSET`.',
                        ],
                        [
                            'title' => 'Calculating wrong OFFSET for Page 2 of size 4',
                            'wrong' => 'SELECT id, name FROM menu_items ORDER BY id ASC LIMIT 4 OFFSET 2;',
                            'right' => 'SELECT id, name FROM menu_items ORDER BY id ASC LIMIT 4 OFFSET 4;',
                            'note' => '`OFFSET` counts **rows to skip** (`(page - 1) * page_size`), not page numbers!',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Peringkat Top-N & Paginasi Halaman dengan LIMIT & OFFSET',
                    'objectives_json' => [
                        'Menampilkan daftar Top-N dengan memasangkan ORDER BY dan LIMIT.',
                        'Membuat paginasi halaman tabel secara akurat menggunakan LIMIT N OFFSET M.',
                        'Menjelaskan mengapa LIMIT tanpa ORDER BY menghasilkan potongan baris yang tidak pasti.',
                    ],
                    'analogy_md' => "Bayangkan aplikasi menu kafe yang menampilkan **4 item per halaman**. Halaman 1 menampilkan item 1–4 (`LIMIT 4 OFFSET 0`), Halaman 2 melompati 4 item pertama dan menampilkan item 5–8 (`LIMIT 4 OFFSET 4`), dan seterusnya.\n\nIngat satu aturan emas: **`LIMIT` tanpa `ORDER BY` seperti mengambil 4 kartu dari tumpukan acak**—memang mendapat 4 baris, tetapi belum tentu yang termahal atau konsisten antar halaman!",
                    'technical_md' => "```sql\n-- 3 menu tersedia dengan harga tertinggi\nSELECT name, price_idr\nFROM menu_items\nWHERE is_available = TRUE\nORDER BY price_idr DESC, id ASC\nLIMIT 3;\n\n-- Halaman 2 (4 item per halaman) urut id\nSELECT id, name, price_idr\nFROM menu_items\nORDER BY id ASC\nLIMIT 4 OFFSET 4;\n```\n\n| Urutan Penulisan Sintaks | Urutan Eksekusi |\n| :--- | :--- |\n| `SELECT` -> `FROM` -> `WHERE` -> `ORDER BY` -> `LIMIT` -> `OFFSET` | `FROM` -> `WHERE` -> `SELECT` -> `ORDER BY` -> `LIMIT/OFFSET` |\n\n**Catatan Dialek:** PostgreSQL, MySQL, dan SQLite memakai `LIMIT n OFFSET m`. SQL Server memakai `SELECT TOP n` atau sintaks standar `OFFSET m ROWS FETCH NEXT n ROWS ONLY` (didukung juga di PostgreSQL!).",
                    'examples_json' => [
                        ['title' => '3 menu tersedia termahal', 'sql' => 'SELECT name, price_idr FROM menu_items WHERE is_available = TRUE ORDER BY price_idr DESC, id ASC LIMIT 3;'],
                        ['title' => '3 minuman terendah kalori', 'sql' => "SELECT name, category, calories FROM menu_items WHERE category IN ('Coffee', 'Non-Coffee') ORDER BY calories ASC, id ASC LIMIT 3;"],
                        ['title' => 'Halaman 2 (baris 5-8) dari menu_items', 'sql' => 'SELECT id, name, price_idr FROM menu_items ORDER BY id ASC LIMIT 4 OFFSET 4;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Menaruh LIMIT sebelum ORDER BY',
                            'wrong' => 'SELECT name, price_idr FROM menu_items LIMIT 3 ORDER BY price_idr DESC;',
                            'right' => 'SELECT name, price_idr FROM menu_items ORDER BY price_idr DESC LIMIT 3;',
                            'note' => '`ORDER BY` selalu ditulis sebelum `LIMIT` dan `OFFSET`.',
                        ],
                        [
                            'title' => 'Salah menghitung OFFSET untuk Halaman 2 isi 4 baris',
                            'wrong' => 'SELECT id, name FROM menu_items ORDER BY id ASC LIMIT 4 OFFSET 2;',
                            'right' => 'SELECT id, name FROM menu_items ORDER BY id ASC LIMIT 4 OFFSET 4;',
                            'note' => '`OFFSET` menghitung **jumlah baris yang dilewati** (`(halaman - 1) * ukuran_halaman`), bukan nomor halaman!',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => 'Task 1 (Guided): Return `name` and `price_idr` of the top 3 most expensive **available** (`is_available = TRUE`) items in `menu_items`, ordered highest to lowest.',
                        'id' => 'Tugas 1 (Terbimbing): Tampilkan `name` dan `price_idr` dari 3 menu termahal yang tersedia (`is_available = TRUE`) di `menu_items`, urut dari harga tertinggi.',
                    ],
                    'starter_sql' => "SELECT name, price_idr\nFROM menu_items\n",
                    'reference_solution_sql' => 'SELECT name, price_idr FROM menu_items WHERE is_available = TRUE ORDER BY price_idr DESC LIMIT 3;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'hints_json' => [
                        'en' => [
                            'Filter `WHERE is_available = TRUE` before sorting.',
                            'Sort descending using `ORDER BY price_idr DESC`.',
                            'Cap output at 3 rows with `LIMIT 3;`.',
                        ],
                        'id' => [
                            'Saring `WHERE is_available = TRUE` sebelum mengurutkan.',
                            'Urutkan menurun memakai `ORDER BY price_idr DESC`.',
                            'Batasi hasil 3 baris dengan `LIMIT 3;`.',
                        ],
                    ],
                    'xp_reward' => 30,
                ],
                [
                    'prompt' => [
                        'en' => 'Task 2 (Applied): Fetch Page 2 (4 rows per page) of `customers` sorted by `loyalty_points DESC, id ASC`, returning `id`, `name`, and `loyalty_points`.',
                        'id' => 'Tugas 2 (Terapan): Ambil Halaman 2 (4 baris per halaman) dari `customers` urut `loyalty_points DESC, id ASC`, menampilkan `id`, `name`, dan `loyalty_points`.',
                    ],
                    'starter_sql' => "SELECT id, name, loyalty_points\nFROM customers\nORDER BY loyalty_points DESC, id ASC\n",
                    'reference_solution_sql' => 'SELECT id, name, loyalty_points FROM customers ORDER BY loyalty_points DESC, id ASC LIMIT 4 OFFSET 4;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'hints_json' => [
                        'en' => [
                            'Page 2 of size 4 skips the first `(2 - 1) * 4 = 4` rows.',
                            'Combine `LIMIT 4` with `OFFSET 4`.',
                            'Run `SELECT id, name, loyalty_points FROM customers ORDER BY loyalty_points DESC, id ASC LIMIT 4 OFFSET 4;`',
                        ],
                        'id' => [
                            'Halaman 2 dengan ukuran 4 melewati `(2 - 1) * 4 = 4` baris pertama.',
                            'Gabungkan `LIMIT 4` dan `OFFSET 4`.',
                            'Jalankan `SELECT id, name, loyalty_points FROM customers ORDER BY loyalty_points DESC, id ASC LIMIT 4 OFFSET 4;`',
                        ],
                    ],
                    'xp_reward' => 40,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'Which clause order is syntactically valid in PostgreSQL?',
                        'id' => 'Urutan penulisan klausa mana yang valid di PostgreSQL?',
                    ],
                    'options_json' => [
                        'en' => [
                            'SELECT -> FROM -> WHERE -> ORDER BY -> LIMIT -> OFFSET',
                            'SELECT -> WHERE -> FROM -> LIMIT -> ORDER BY',
                            'FROM -> SELECT -> LIMIT -> WHERE',
                            'ORDER BY -> LIMIT -> SELECT -> FROM',
                        ],
                        'id' => [
                            'SELECT -> FROM -> WHERE -> ORDER BY -> LIMIT -> OFFSET',
                            'SELECT -> WHERE -> FROM -> LIMIT -> ORDER BY',
                            'FROM -> SELECT -> LIMIT -> WHERE',
                            'ORDER BY -> LIMIT -> SELECT -> FROM',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'SQL syntax requires `SELECT ... FROM ... WHERE ... ORDER BY ... LIMIT ... OFFSET ...`.',
                        'id' => 'Urutan sintaks SQL adalah `SELECT ... FROM ... WHERE ... ORDER BY ... LIMIT ... OFFSET ...`.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'If a table shows 10 items per page, what `LIMIT` and `OFFSET` load Page 3?',
                        'id' => 'Jika tabel menampilkan 10 item per halaman, `LIMIT` dan `OFFSET` mana yang memuat Halaman 3?',
                    ],
                    'options_json' => [
                        'en' => ['LIMIT 10 OFFSET 20', 'LIMIT 10 OFFSET 30', 'LIMIT 3 OFFSET 10', 'LIMIT 20 OFFSET 10'],
                        'id' => ['LIMIT 10 OFFSET 20', 'LIMIT 10 OFFSET 30', 'LIMIT 3 OFFSET 10', 'LIMIT 20 OFFSET 10'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Page 3 skips Pages 1 and 2 (`(3 - 1) * 10 = 20` rows) and takes 10 rows.',
                        'id' => 'Halaman 3 melewati Halaman 1 dan 2 (`(3 - 1) * 10 = 20` baris) lalu mengambil 10 baris.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why should `LIMIT` almost always be paired with a deterministic `ORDER BY`?',
                        'id' => 'Mengapa `LIMIT` hampir selalu perlu dipasangkan dengan `ORDER BY` yang deterministik?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Without `ORDER BY`, PostgreSQL may return rows in arbitrary order and repeat/skip items across pages',
                            '`LIMIT` throws a syntax error without `ORDER BY`',
                            '`ORDER BY` doubles `LIMIT` capacity',
                            '`OFFSET` deletes skipped rows without `ORDER BY`',
                        ],
                        'id' => [
                            'Tanpa `ORDER BY`, PostgreSQL dapat mengembalikan baris dalam urutan acak sehingga halaman tidak konsisten',
                            '`LIMIT` menimbulkan error tanpa `ORDER BY`',
                            '`ORDER BY` menggandakan batas `LIMIT`',
                            '`OFFSET` menghapus baris yang dilewati tanpa `ORDER BY`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Without `ORDER BY` (plus a unique tie-breaker like `id`), pagination order is undefined.',
                        'id' => 'Tanpa `ORDER BY` (ditambah pemecah seri unik seperti `id`), urutan paginasi tidak terjamin.',
                    ],
                ],
            ],
        ];
    }
}
