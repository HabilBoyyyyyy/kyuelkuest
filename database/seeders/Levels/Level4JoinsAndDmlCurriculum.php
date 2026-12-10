<?php

declare(strict_types=1);

namespace Database\Seeders\Levels;

use App\Enums\ExerciseCheckType;

class Level4JoinsAndDmlCurriculum
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function modules(): array
    {
        return [
            [
                'slug' => 'core-joins',
                'order_index' => 1,
                'title' => [
                    'en' => 'Inner, Outer & Hierarchical Self-JOINs',
                    'id' => 'Inner, Outer & Self-JOIN Hierarkis',
                ],
                'description' => [
                    'en' => 'Combine tables accurately with INNER JOIN, preserve unmatched records with LEFT/RIGHT/FULL JOIN, and traverse hierarchies with Self-JOIN.',
                    'id' => 'Gabungkan tabel dengan INNER JOIN, pertahankan baris tak berpasangan dengan LEFT/RIGHT/FULL JOIN, dan telusuri hierarki dengan Self-JOIN.',
                ],
                'lessons' => [
                    self::lesson41InnerJoinFundamentals(),
                    self::lesson42LeftRightAndFullJoins(),
                    self::lesson43SelfJoinsAndCrossJoins(),
                ],
            ],
            [
                'slug' => 'multi-joins-and-sets',
                'order_index' => 2,
                'title' => [
                    'en' => 'Multi-Table Chains, Fan-Out & Set Operations',
                    'id' => 'Join Banyak Tabel, Fan-Out & Operasi Himpunan',
                ],
                'description' => [
                    'en' => 'Join 3–4 tables safely without double-counting parent rows, and compare datasets vertically using UNION, INTERSECT, and EXCEPT.',
                    'id' => 'Gabungkan 3–4 tabel tanpa menghitung ganda baris induk, serta bandingkan himpunan data memakai UNION, INTERSECT, dan EXCEPT.',
                ],
                'lessons' => [
                    self::lesson44MultiTableJoinsAndFanout(),
                    self::lesson45SetOperations(),
                ],
            ],
            [
                'slug' => 'safe-dml-and-transactions',
                'order_index' => 3,
                'title' => [
                    'en' => 'Safe DML Mutations & ACID Transactions',
                    'id' => 'DML Aman & Transaksi ACID',
                ],
                'description' => [
                    'en' => 'Modify rows safely with UPDATE, DELETE, RETURNING, and ON CONFLICT upserts, and bundle multi-step writes into atomic transactions.',
                    'id' => 'Ubah data secara aman memakai UPDATE, DELETE, RETURNING, dan upsert ON CONFLICT, serta bungkus penulisan ke transaksi atomik.',
                ],
                'lessons' => [
                    self::lesson46SafeInsertUpdateDelete(),
                    self::lesson47TransactionsAndReferentialActions(),
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson41InnerJoinFundamentals(): array
    {
        return [
            'slug' => 'inner-join-fundamentals',
            'order_index' => 1,
            'xp_reward' => 85,
            'dataset' => 'kopi_nusantara_shop',
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Joined Tables (INNER JOIN)', 'url' => 'https://www.postgresql.org/docs/current/queries-table-expressions.html#QUERIES-JOIN'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Matching Related Tables with INNER JOIN',
                    'objectives_json' => [
                        'Combine parent and child tables cleanly using INNER JOIN ... ON.',
                        'Use short table aliases (o, c, b) to disambiguate shared column names like id or city.',
                        'Anticipate 1:N row multiplication when a customer places multiple orders.',
                    ],
                    'analogy_md' => "Suppose you look at `orders` and see `customer_id = 1` and `branch_id = 2`. Humans cannot read IDs at a glance—you want the customer's name (`Maya Pratama`) and branch (`Kopi Nusantara Kemang`). **`INNER JOIN`** acts like matching two halves of a claim ticket: whenever `orders.customer_id` equals `customers.id`, PostgreSQL stitches both rows together side by side.\n\nKeep one key intuition in mind: because one customer can place 4 orders, joining `customers` to `orders` produces **4 rows for that customer**—one per order. That is expected 1:N multiplication, not duplicate data!",
                    'technical_md' => "```sql\nSELECT\n    o.id AS order_id,\n    c.name AS customer_name,\n    b.name AS branch_name,\n    o.order_date\nFROM orders AS o\nINNER JOIN customers AS c ON c.id = o.customer_id\nINNER JOIN branches AS b ON b.id = o.branch_id\nWHERE o.status = 'completed'\nORDER BY o.id ASC;\n```\n\n| Detail | Best Practice |\n| :--- | :--- |\n| Qualified names | Always write `o.id` or `c.name` once 2+ tables share column names like `id` or `city` |\n| Modern `JOIN ... ON` | Always prefer `INNER JOIN ... ON` over old comma syntax `FROM orders, customers WHERE ...` |\n| Unmatched rows | `INNER JOIN` drops customers who have **0 orders**—use `LEFT JOIN` if you need to keep them! |",
                    'examples_json' => [
                        ['title' => 'Orders matched with customer names', 'sql' => 'SELECT o.id AS order_id, c.name AS customer_name, o.order_date, o.status FROM orders o INNER JOIN customers c ON c.id = o.customer_id ORDER BY o.id;'],
                        ['title' => 'Join orders, customers, and branches', 'sql' => "SELECT o.id AS order_id, c.name AS customer_name, b.name AS branch_name, o.payment_method FROM orders o INNER JOIN customers c ON c.id = o.customer_id INNER JOIN branches b ON b.id = o.branch_id WHERE o.status = 'completed' ORDER BY o.id;"],
                        ['title' => 'Detect cross-city orders (customer city != branch city)', 'sql' => 'SELECT o.id AS order_id, c.name, c.city AS home_city, b.city AS branch_city FROM orders o INNER JOIN customers c ON c.id = o.customer_id INNER JOIN branches b ON b.id = o.branch_id WHERE c.city <> b.city;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Ambiguous column reference when both tables have id or city',
                            'wrong' => 'SELECT id, name, city FROM orders o INNER JOIN customers c ON c.id = o.customer_id;',
                            'right' => 'SELECT o.id AS order_id, c.name, c.city FROM orders o INNER JOIN customers c ON c.id = o.customer_id;',
                            'note' => 'Both `orders` and `customers` have an `id` column, so you must prefix `o.id` or `c.id`.',
                        ],
                        [
                            'title' => 'Joining on the wrong primary/foreign key pair',
                            'wrong' => 'SELECT o.id, c.name FROM orders o INNER JOIN customers c ON o.id = c.id;',
                            'right' => 'SELECT o.id, c.name FROM orders o INNER JOIN customers c ON o.customer_id = c.id;',
                            'note' => 'Always match the child’s Foreign Key (`o.customer_id`) to the parent’s Primary Key (`c.id`), never `o.id = c.id`!',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Menggabungkan Tabel Berelasi dengan INNER JOIN',
                    'objectives_json' => [
                        'Menggabungkan tabel induk dan anak secara tepat memakai INNER JOIN ... ON.',
                        'Memakai alias tabel singkat (o, c, b) untuk menghindari ambiguitas nama kolom seperti id atau city.',
                        'Memahami pelipatgandaan baris 1:N saat satu pelanggan memiliki banyak pesanan.',
                    ],
                    'analogy_md' => "Saat melihat tabel `orders`, kamu melihat angka `customer_id = 1` dan `branch_id = 2`. Manusia sulit membaca angka ID mentah—kita ingin nama pelanggan (`Maya Pratama`) dan cabangnya (`Kopi Nusantara Kemang`). **`INNER JOIN`** menyatukan dua baris berpasangan setiap kali `orders.customer_id` cocok dengan `customers.id`.\n\nIngat satu intuisi penting: jika seorang pelanggan memesan 4 kali, menggabungkan `customers` dengan `orders` menghasilkan **4 baris untuk pelanggan tersebut**—satu baris per pesanan. Itu wajar dalam relasi 1:N!",
                    'technical_md' => "```sql\nSELECT\n    o.id AS order_id,\n    c.name AS customer_name,\n    b.name AS branch_name,\n    o.order_date\nFROM orders AS o\nINNER JOIN customers AS c ON c.id = o.customer_id\nINNER JOIN branches AS b ON b.id = o.branch_id\nWHERE o.status = 'completed'\nORDER BY o.id ASC;\n```\n\n| Detail | Praktik Terbaik |\n| :--- | :--- |\n| Nama berkualifikasi | Selalu tulis `o.id` atau `c.name` saat 2+ tabel punya kolom bernama sama seperti `id` atau `city` |\n| Sintaks modern | Selalu pakai `INNER JOIN ... ON` daripada koma lama `FROM orders, customers WHERE ...` |\n| Baris tanpa pasangan | `INNER JOIN` membuang pelanggan yang belum pernah memesan—pakai `LEFT JOIN` jika ingin tetap tampil! |",
                    'examples_json' => [
                        ['title' => 'Pesanan digabung dengan nama pelanggan', 'sql' => 'SELECT o.id AS order_id, c.name AS customer_name, o.order_date, o.status FROM orders o INNER JOIN customers c ON c.id = o.customer_id ORDER BY o.id;'],
                        ['title' => 'Gabungkan orders, customers, dan branches', 'sql' => "SELECT o.id AS order_id, c.name AS customer_name, b.name AS branch_name, o.payment_method FROM orders o INNER JOIN customers c ON c.id = o.customer_id INNER JOIN branches b ON b.id = o.branch_id WHERE o.status = 'completed' ORDER BY o.id;"],
                        ['title' => 'Cek pesanan lintas kota (kota pelanggan != kota cabang)', 'sql' => 'SELECT o.id AS order_id, c.name, c.city AS home_city, b.city AS branch_city FROM orders o INNER JOIN customers c ON c.id = o.customer_id INNER JOIN branches b ON b.id = o.branch_id WHERE c.city <> b.city;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Kolom ambigu karena kedua tabel sama-sama punya id atau city',
                            'wrong' => 'SELECT id, name, city FROM orders o INNER JOIN customers c ON c.id = o.customer_id;',
                            'right' => 'SELECT o.id AS order_id, c.name, c.city FROM orders o INNER JOIN customers c ON c.id = o.customer_id;',
                            'note' => 'Baik `orders` maupun `customers` memiliki kolom `id`, sehingga wajib diawali `o.id` atau `c.id`.',
                        ],
                        [
                            'title' => 'Menjodohkan pasangan PK dan FK yang keliru',
                            'wrong' => 'SELECT o.id, c.name FROM orders o INNER JOIN customers c ON o.id = c.id;',
                            'right' => 'SELECT o.id, c.name FROM orders o INNER JOIN customers c ON o.customer_id = c.id;',
                            'note' => 'Selalu cocokkan Foreign Key tabel anak (`o.customer_id`) ke Primary Key tabel induk (`c.id`)!',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => "Task 1 (Guided): Join `orders` (`o`) and `customers` (`c`) on `o.customer_id = c.id`. Return `o.id AS order_id`, `c.name AS customer_name`, and `o.order_date` where `o.status = 'completed'`, ordered by `o.id ASC`.",
                        'id' => "Tugas 1 (Terbimbing): Gabungkan `orders` (`o`) dan `customers` (`c`) pada `o.customer_id = c.id`. Tampilkan `o.id AS order_id`, `c.name AS customer_name`, dan `o.order_date` untuk `o.status = 'completed'`, urutkan `o.id ASC`.",
                    ],
                    'starter_sql' => "SELECT o.id AS order_id, c.name AS customer_name, o.order_date\nFROM orders o\nINNER JOIN customers c ON ",
                    'reference_solution_sql' => "SELECT o.id AS order_id, c.name AS customer_name, o.order_date FROM orders o INNER JOIN customers c ON o.customer_id = c.id WHERE o.status = 'completed' ORDER BY o.id ASC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Join on `o.customer_id = c.id`.',
                            "Filter `WHERE o.status = 'completed'` and sort `ORDER BY o.id ASC;`.",
                            "Run `SELECT o.id AS order_id, c.name AS customer_name, o.order_date FROM orders o INNER JOIN customers c ON o.customer_id = c.id WHERE o.status = 'completed' ORDER BY o.id ASC;`",
                        ],
                        'id' => [
                            'Cocokkan pada `o.customer_id = c.id`.',
                            "Saring `WHERE o.status = 'completed'` lalu urutkan `ORDER BY o.id ASC;`.",
                            "Jalankan `SELECT o.id AS order_id, c.name AS customer_name, o.order_date FROM orders o INNER JOIN customers c ON o.customer_id = c.id WHERE o.status = 'completed' ORDER BY o.id ASC;`",
                        ],
                    ],
                    'xp_reward' => 40,
                ],
                [
                    'prompt' => [
                        'en' => "Task 2 (Applied): Join `orders` (`o`), `customers` (`c`), and `branches` (`b`) to list `o.id AS order_id`, `c.name AS customer_name`, `b.name AS branch_name`, and `o.payment_method` for `'completed'` orders at branches in `'Jakarta'`, ordered by `o.id ASC`.",
                        'id' => "Tugas 2 (Terapan): Gabungkan `orders` (`o`), `customers` (`c`), dan `branches` (`b`) untuk menampilkan `o.id AS order_id`, `c.name AS customer_name`, `b.name AS branch_name`, dan `o.payment_method` untuk pesanan `'completed'` di cabang kota `'Jakarta'`, urut `o.id ASC`.",
                    ],
                    'starter_sql' => "SELECT o.id AS order_id, c.name AS customer_name, b.name AS branch_name, o.payment_method\nFROM orders o\n",
                    'reference_solution_sql' => "SELECT o.id AS order_id, c.name AS customer_name, b.name AS branch_name, o.payment_method FROM orders o INNER JOIN customers c ON c.id = o.customer_id INNER JOIN branches b ON b.id = o.branch_id WHERE o.status = 'completed' AND b.city = 'Jakarta' ORDER BY o.id ASC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Join `customers c ON c.id = o.customer_id` and `branches b ON b.id = o.branch_id`.',
                            "Filter `WHERE o.status = 'completed' AND b.city = 'Jakarta'`.",
                            "Run `SELECT o.id AS order_id, c.name AS customer_name, b.name AS branch_name, o.payment_method FROM orders o INNER JOIN customers c ON c.id = o.customer_id INNER JOIN branches b ON b.id = o.branch_id WHERE o.status = 'completed' AND b.city = 'Jakarta' ORDER BY o.id ASC;`",
                        ],
                        'id' => [
                            'Gabungkan `customers c ON c.id = o.customer_id` dan `branches b ON b.id = o.branch_id`.',
                            "Saring `WHERE o.status = 'completed' AND b.city = 'Jakarta'`.",
                            "Jalankan `SELECT o.id AS order_id, c.name AS customer_name, b.name AS branch_name, o.payment_method FROM orders o INNER JOIN customers c ON c.id = o.customer_id INNER JOIN branches b ON b.id = o.branch_id WHERE o.status = 'completed' AND b.city = 'Jakarta' ORDER BY o.id ASC;`",
                        ],
                    ],
                    'xp_reward' => 45,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'What happens to a customer with 0 orders when you `INNER JOIN customers` with `orders`?',
                        'id' => 'Apa yang terjadi pada pelanggan dengan 0 pesanan saat dilakukan `INNER JOIN customers` dengan `orders`?',
                    ],
                    'options_json' => [
                        'en' => ['They are excluded from the output', 'They appear once with NULL order columns', 'PostgreSQL throws a runtime error', 'They create a dummy order'],
                        'id' => ['Pelanggan tersebut tidak muncul di hasil', 'Muncul 1 kali dengan kolom pesanan bernilai NULL', 'PostgreSQL melempar error', 'Membuat pesanan tiruan'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`INNER JOIN` keeps only rows that find a match in both tables.',
                        'id' => '`INNER JOIN` hanya mempertahankan baris yang memiliki pasangan cocok di kedua tabel.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'If Customer #1 placed 4 orders, how many times does Customer #1 appear in `SELECT * FROM customers c INNER JOIN orders o ON o.customer_id = c.id`?',
                        'id' => 'Jika Pelanggan #1 punya 4 pesanan, berapa kali ia muncul pada `INNER JOIN` `customers` dan `orders`?',
                    ],
                    'options_json' => [
                        'en' => ['1 time', '4 times (once per matching order)', '0 times', '16 times'],
                        'id' => ['1 kali', '4 kali (sekali per pesanan yang cocok)', '0 kali', '16 kali'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'In a 1:N join, each matching child row pairs with the parent row.',
                        'id' => 'Pada relasi 1:N, setiap baris anak yang cocok membentuk satu baris gabungan bersama baris induknya.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why does `SELECT id FROM orders o INNER JOIN customers c ON c.id = o.customer_id` fail?',
                        'id' => 'Mengapa `SELECT id FROM orders o INNER JOIN customers c ON c.id = o.customer_id` gagal?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Column reference `id` is ambiguous because both `orders` and `customers` have an `id` column',
                            '`INNER JOIN` cannot return IDs',
                            'Table aliases cannot be 1 letter',
                            '`ON` must come after `ORDER BY`',
                        ],
                        'id' => [
                            'Kolom `id` ambigu karena baik `orders` maupun `customers` sama-sama memiliki kolom `id`',
                            '`INNER JOIN` tidak bisa menampilkan ID',
                            'Alias tabel tidak boleh 1 huruf',
                            '`ON` harus berada setelah `ORDER BY`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Prefix shared column names with table aliases (`o.id` or `c.id`) so PostgreSQL knows which table you mean.',
                        'id' => 'Berikan awalan alias tabel (`o.id` atau `c.id`) agar tidak ambigu.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson42LeftRightAndFullJoins(): array
    {
        return [
            'slug' => 'left-right-and-full-joins',
            'order_index' => 2,
            'xp_reward' => 90,
            'dataset' => 'medika_clinic',
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Outer Joins (LEFT, RIGHT, FULL)', 'url' => 'https://www.postgresql.org/docs/current/queries-table-expressions.html#QUERIES-JOIN'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Outer Joins: LEFT JOIN, RIGHT JOIN, FULL OUTER JOIN & Anti-Joins',
                    'objectives_json' => [
                        'Preserve unmatched rows from one or both sides using LEFT, RIGHT, and FULL OUTER JOIN.',
                        'Discover missing relationships (e.g., departments with 0 doctors) using the LEFT JOIN ... WHERE right.id IS NULL anti-join.',
                        'Avoid the classic trap where filtering a right-table column in WHERE turns a LEFT JOIN into an INNER JOIN.',
                    ],
                    'analogy_md' => "Inside our **Medika Nusantara Clinic** dataset, department #6 (`Sports Medicine`) currently has **0 doctors**, and doctor #10 (`Dr. Reza Mahendra`) is a visiting consultant with **`department_id = NULL`**. An `INNER JOIN` hides both!\n\n- **`LEFT JOIN`** keeps **all** departments (even `Sports Medicine` with `NULL` doctor columns).\n- **`RIGHT JOIN`** keeps **all** doctors (even `Dr. Reza` with `NULL` department columns).\n- **`FULL OUTER JOIN`** keeps **both** unmatched sides at once—ideal for auditing orphaned records on either side!",
                    'technical_md' => "```sql\n-- Anti-join: find departments with ZERO assigned doctors\nSELECT dep.id, dep.name\nFROM departments dep\nLEFT JOIN doctors doc ON doc.department_id = dep.id\nWHERE doc.id IS NULL;\n\n-- Full audit: unmatched departments AND unassigned doctors together\nSELECT dep.name AS department_name, doc.full_name AS doctor_name\nFROM departments dep\nFULL OUTER JOIN doctors doc ON doc.department_id = dep.id\nORDER BY dep.name NULLS LAST, doc.full_name NULLS LAST;\n```\n\n**Silent Bug Alert:** Never put a right-table filter like `WHERE doc.years_experience >= 10` after a `LEFT JOIN` if you still want empty departments—`NULL >= 10` is `UNKNOWN`, so `WHERE` deletes the unmatched rows! Put that filter inside the `ON` clause instead (`ON doc.department_id = dep.id AND doc.years_experience >= 10`).",
                    'examples_json' => [
                        ['title' => 'Departments with doctor counts (keeps empty Sports Medicine)', 'sql' => 'SELECT dep.name AS department_name, COUNT(doc.id) AS doctor_count FROM departments dep LEFT JOIN doctors doc ON doc.department_id = dep.id GROUP BY dep.id, dep.name ORDER BY doctor_count ASC, dep.name ASC;'],
                        ['title' => 'Anti-join: find departments with zero doctors', 'sql' => 'SELECT dep.id, dep.name, dep.floor_number FROM departments dep LEFT JOIN doctors doc ON doc.department_id = dep.id WHERE doc.id IS NULL;'],
                        ['title' => 'FULL OUTER JOIN auditing both sides', 'sql' => 'SELECT dep.name AS department_name, doc.full_name AS doctor_name FROM departments dep FULL OUTER JOIN doctors doc ON doc.department_id = dep.id ORDER BY department_name NULLS LAST, doctor_name NULLS LAST;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Accidentally turning a LEFT JOIN into an INNER JOIN in WHERE',
                            'wrong' => 'SELECT dep.name, doc.full_name FROM departments dep LEFT JOIN doctors doc ON doc.department_id = dep.id WHERE doc.years_experience >= 10;',
                            'right' => 'SELECT dep.name, doc.full_name FROM departments dep LEFT JOIN doctors doc ON doc.department_id = dep.id AND doc.years_experience >= 10;',
                            'note' => 'Filtering `doc.years_experience` in `WHERE` discards rows where `doc` is `NULL`; moving it into `ON` keeps empty departments.',
                        ],
                        [
                            'title' => 'Running COUNT(*) instead of COUNT(child.id) after LEFT JOIN',
                            'wrong' => 'SELECT dep.name, COUNT(*) AS doctor_count FROM departments dep LEFT JOIN doctors doc ON doc.department_id = dep.id GROUP BY dep.id, dep.name;',
                            'right' => 'SELECT dep.name, COUNT(doc.id) AS doctor_count FROM departments dep LEFT JOIN doctors doc ON doc.department_id = dep.id GROUP BY dep.id, dep.name;',
                            'note' => '`COUNT(*)` counts the `NULL`-padded row as `1`! Always count `doc.id` so empty departments report `0`.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Outer Join: LEFT JOIN, RIGHT JOIN, FULL OUTER JOIN & Anti-Join',
                    'objectives_json' => [
                        'Mempertahankan baris tanpa pasangan dari satu atau kedua sisi memakai LEFT, RIGHT, dan FULL OUTER JOIN.',
                        'Menemukan data yatim/kosong (departemen tanpa dokter) memakai pola anti-join LEFT JOIN ... WHERE right.id IS NULL.',
                        'Menghindari jebakan umum filter tabel kanan di WHERE yang diam-diam mengubah LEFT JOIN menjadi INNER JOIN.',
                    ],
                    'analogy_md' => "Di dataset **Medika Nusantara Clinic**, departemen #6 (`Sports Medicine`) saat ini memiliki **0 dokter**, dan dokter #10 (`Dr. Reza Mahendra`) adalah konsultan tamu dengan **`department_id = NULL`**. `INNER JOIN` menyembunyikan keduanya!\n\n- **`LEFT JOIN`** mempertahankan **semua** departemen (termasuk `Sports Medicine` dengan kolom dokter `NULL`).\n- **`RIGHT JOIN`** mempertahankan **semua** dokter (termasuk `Dr. Reza` dengan kolom departemen `NULL`).\n- **`FULL OUTER JOIN`** menampilkan **keduanya** sekaligus—sempurna untuk mengaudit data yatim!",
                    'technical_md' => "```sql\n-- Anti-join: cari departemen yang belum punya dokter sama sekali\nSELECT dep.id, dep.name\nFROM departments dep\nLEFT JOIN doctors doc ON doc.department_id = dep.id\nWHERE doc.id IS NULL;\n\n-- Audit penuh: departemen kosong DAN dokter tanpa departemen\nSELECT dep.name AS department_name, doc.full_name AS doctor_name\nFROM departments dep\nFULL OUTER JOIN doctors doc ON doc.department_id = dep.id\nORDER BY dep.name NULLS LAST, doc.full_name NULLS LAST;\n```\n\n**Waspada Bug Senyap:** Jangan menaruh filter tabel kanan seperti `WHERE doc.years_experience >= 10` di `WHERE` setelah `LEFT JOIN` jika ingin departemen kosong tetap tampil! Pindahkan syarat tersebut ke dalam klausa `ON` (`ON doc.department_id = dep.id AND doc.years_experience >= 10`).",
                    'examples_json' => [
                        ['title' => 'Jumlah dokter per departemen (Sports Medicine bernilai 0)', 'sql' => 'SELECT dep.name AS department_name, COUNT(doc.id) AS doctor_count FROM departments dep LEFT JOIN doctors doc ON doc.department_id = dep.id GROUP BY dep.id, dep.name ORDER BY doctor_count ASC, dep.name ASC;'],
                        ['title' => 'Anti-join: cari departemen tanpa dokter', 'sql' => 'SELECT dep.id, dep.name, dep.floor_number FROM departments dep LEFT JOIN doctors doc ON doc.department_id = dep.id WHERE doc.id IS NULL;'],
                        ['title' => 'FULL OUTER JOIN mengaudit kedua sisi sekaligus', 'sql' => 'SELECT dep.name AS department_name, doc.full_name AS doctor_name FROM departments dep FULL OUTER JOIN doctors doc ON doc.department_id = dep.id ORDER BY department_name NULLS LAST, doctor_name NULLS LAST;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Filter tabel kanan di WHERE menghancurkan LEFT JOIN',
                            'wrong' => 'SELECT dep.name, doc.full_name FROM departments dep LEFT JOIN doctors doc ON doc.department_id = dep.id WHERE doc.years_experience >= 10;',
                            'right' => 'SELECT dep.name, doc.full_name FROM departments dep LEFT JOIN doctors doc ON doc.department_id = dep.id AND doc.years_experience >= 10;',
                            'note' => 'Menyaring `doc.years_experience` di `WHERE` membuang baris yang kolom dokternya `NULL`; pindahkan ke `ON`.',
                        ],
                        [
                            'title' => 'Memakai COUNT(*) alih-alih COUNT(doc.id) setelah LEFT JOIN',
                            'wrong' => 'SELECT dep.name, COUNT(*) AS doctor_count FROM departments dep LEFT JOIN doctors doc ON doc.department_id = dep.id GROUP BY dep.id, dep.name;',
                            'right' => 'SELECT dep.name, COUNT(doc.id) AS doctor_count FROM departments dep LEFT JOIN doctors doc ON doc.department_id = dep.id GROUP BY dep.id, dep.name;',
                            'note' => '`COUNT(*)` tetap menghitung baris departemen kosong sebagai `1`! Pakai `COUNT(doc.id)` agar bernilai `0`.',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => 'Task 1 (Guided): Use `LEFT JOIN` between `departments` (`dep`) and `doctors` (`doc`) to return `dep.id`, `dep.name`, and `COUNT(doc.id) AS doctor_count`, grouped by `dep.id, dep.name` and ordered by `doctor_count ASC, dep.id ASC`.',
                        'id' => 'Tugas 1 (Terbimbing): Gunakan `LEFT JOIN` antara `departments` (`dep`) dan `doctors` (`doc`) untuk menampilkan `dep.id`, `dep.name`, dan `COUNT(doc.id) AS doctor_count`, kelompokkan `dep.id, dep.name`, urutkan `doctor_count ASC, dep.id ASC`.',
                    ],
                    'starter_sql' => "SELECT dep.id, dep.name, COUNT(doc.id) AS doctor_count\nFROM departments dep\nLEFT JOIN doctors doc ON ",
                    'reference_solution_sql' => 'SELECT dep.id, dep.name, COUNT(doc.id) AS doctor_count FROM departments dep LEFT JOIN doctors doc ON doc.department_id = dep.id GROUP BY dep.id, dep.name ORDER BY doctor_count ASC, dep.id ASC;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Join on `doc.department_id = dep.id`.',
                            'Count `doc.id` (not `*`), then `GROUP BY dep.id, dep.name`.',
                            'Finish with `ORDER BY doctor_count ASC, dep.id ASC;`.',
                        ],
                        'id' => [
                            'Gabungkan pada `doc.department_id = dep.id`.',
                            'Hitung `COUNT(doc.id)` (bukan `*`), lalu `GROUP BY dep.id, dep.name`.',
                            'Akhiri dengan `ORDER BY doctor_count ASC, dep.id ASC;`.',
                        ],
                    ],
                    'xp_reward' => 40,
                ],
                [
                    'prompt' => [
                        'en' => 'Task 2 (Applied): Run a `FULL OUTER JOIN` between `departments` (`dep`) and `doctors` (`doc`) selecting `dep.name AS department_name` and `doc.full_name AS doctor_name` ONLY for unmatched rows (`WHERE dep.id IS NULL OR doc.id IS NULL`), ordered by `doctor_name ASC NULLS LAST, department_name ASC NULLS LAST`.',
                        'id' => 'Tugas 2 (Terapan): Jalankan `FULL OUTER JOIN` antara `departments` (`dep`) dan `doctors` (`doc`) memilih `dep.name AS department_name` dan `doc.full_name AS doctor_name` HANYA untuk baris tanpa pasangan (`WHERE dep.id IS NULL OR doc.id IS NULL`), urut `doctor_name ASC NULLS LAST, department_name ASC NULLS LAST`.',
                    ],
                    'starter_sql' => "SELECT dep.name AS department_name, doc.full_name AS doctor_name\nFROM departments dep\nFULL OUTER JOIN doctors doc ON ",
                    'reference_solution_sql' => 'SELECT dep.name AS department_name, doc.full_name AS doctor_name FROM departments dep FULL OUTER JOIN doctors doc ON doc.department_id = dep.id WHERE dep.id IS NULL OR doc.id IS NULL ORDER BY doctor_name ASC NULLS LAST, department_name ASC NULLS LAST;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Join on `doc.department_id = dep.id`.',
                            'Keep only unmatched sides with `WHERE dep.id IS NULL OR doc.id IS NULL`.',
                            'Run `SELECT dep.name AS department_name, doc.full_name AS doctor_name FROM departments dep FULL OUTER JOIN doctors doc ON doc.department_id = dep.id WHERE dep.id IS NULL OR doc.id IS NULL ORDER BY doctor_name ASC NULLS LAST, department_name ASC NULLS LAST;`',
                        ],
                        'id' => [
                            'Gabungkan pada `doc.department_id = dep.id`.',
                            'Saring sisi tanpa pasangan dengan `WHERE dep.id IS NULL OR doc.id IS NULL`.',
                            'Jalankan `SELECT dep.name AS department_name, doc.full_name AS doctor_name FROM departments dep FULL OUTER JOIN doctors doc ON doc.department_id = dep.id WHERE dep.id IS NULL OR doc.id IS NULL ORDER BY doctor_name ASC NULLS LAST, department_name ASC NULLS LAST;`',
                        ],
                    ],
                    'xp_reward' => 50,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'Why should you write `COUNT(doc.id)` instead of `COUNT(*)` when counting child rows after a `LEFT JOIN`?',
                        'id' => 'Mengapa sebaiknya memakai `COUNT(doc.id)` daripada `COUNT(*)` saat menghitung baris anak setelah `LEFT JOIN`?',
                    ],
                    'options_json' => [
                        'en' => [
                            '`COUNT(*)` counts the NULL-padded row as 1, whereas `COUNT(doc.id)` accurately returns 0 when no child matches',
                            '`COUNT(*)` fails with `LEFT JOIN`',
                            '`COUNT(doc.id)` multiplies counts by 2',
                            'They always return the same number',
                        ],
                        'id' => [
                            '`COUNT(*)` menghitung baris bertambalan NULL sebagai 1, sedangkan `COUNT(doc.id)` tepat menghasilkan 0',
                            '`COUNT(*)` error jika dipakai dengan `LEFT JOIN`',
                            '`COUNT(doc.id)` mengalikan hasil dengan 2',
                            'Keduanya selalu menghasilkan angka yang sama',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'A `LEFT JOIN` emits a row with `NULL`s in the right table when there is no match; `COUNT(right.pk)` skips those `NULL`s.',
                        'id' => '`LEFT JOIN` tetap memunculkan 1 baris berisi `NULL` saat tidak ada pasangan; `COUNT(right.pk)` mengabaikan `NULL` tersebut.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Which `WHERE` condition turns a `LEFT JOIN departments dep LEFT JOIN doctors doc` into an `INNER JOIN`?',
                        'id' => 'Syarat `WHERE` mana yang diam-diam mengubah `LEFT JOIN departments dep LEFT JOIN doctors doc` menjadi `INNER JOIN`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'WHERE doc.years_experience >= 5',
                            'WHERE doc.id IS NULL',
                            'WHERE dep.floor_number = 4',
                            'WHERE dep.name IS NOT NULL',
                        ],
                        'id' => [
                            'WHERE doc.years_experience >= 5',
                            'WHERE doc.id IS NULL',
                            'WHERE dep.floor_number = 4',
                            'WHERE dep.name IS NOT NULL',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Filtering a right-table column to a non-NULL comparison in `WHERE` eliminates all NULL-padded rows.',
                        'id' => 'Menyaring kolom tabel kanan dengan perbandingan biasa di `WHERE` menggugurkan baris yang berisi `NULL`.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Which join preserves unmatched rows from **both** the left and right tables simultaneously?',
                        'id' => 'Join mana yang mempertahankan baris tanpa pasangan dari **kedua** tabel kiri dan kanan sekaligus?',
                    ],
                    'options_json' => [
                        'en' => ['INNER JOIN', 'LEFT JOIN', 'FULL OUTER JOIN', 'CROSS JOIN'],
                        'id' => ['INNER JOIN', 'LEFT JOIN', 'FULL OUTER JOIN', 'CROSS JOIN'],
                    ],
                    'correct_option_index' => 2,
                    'explanation' => [
                        'en' => '`FULL OUTER JOIN` retains every row from both sides, filling missing counterparts with `NULL`.',
                        'id' => '`FULL OUTER JOIN` mempertahankan seluruh baris dari kedua tabel, mengisi sisi kosong dengan `NULL`.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson43SelfJoinsAndCrossJoins(): array
    {
        return [
            'slug' => 'self-joins-and-cross-joins',
            'order_index' => 3,
            'xp_reward' => 85,
            'dataset' => 'medika_clinic',
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Table Joins & Aliases', 'url' => 'https://www.postgresql.org/docs/current/queries-table-expressions.html#QUERIES-JOIN'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Self-Joins (Mentorship Hierarchies) & CROSS JOIN Grids',
                    'objectives_json' => [
                        'Join a table to itself using two distinct table aliases (d and m) to resolve hierarchies.',
                        'Use LEFT JOIN in a Self-Join so top-level leaders (mentor_id IS NULL) are not dropped.',
                        'Understand CROSS JOIN Cartesian products and when they are useful (vs accidental).',
                    ],
                    'analogy_md' => "In `doctors`, senior physicians mentor junior physicians—so `Dr. Maya Kusuma` has `mentor_id = 1`, which points to `Dr. Hendra Wijaya` **inside the very same `doctors` table**! How can one table join to itself? By giving it **two separate nicknames** (`doctors d` for the mentee, and `doctors m` for the mentor).\n\nMeanwhile, **`CROSS JOIN`** pairs *every* row of Table A with *every* row of Table B (e.g., 6 departments x 5 blood types = 30 scheduling slots). Intentional `CROSS JOIN`s build matrices; accidental `CROSS JOIN`s (forgetting `ON`) blow up query size!",
                    'technical_md' => "```sql\n-- Self-Join keeping top-level senior doctors (mentor_id IS NULL)\nSELECT\n    d.full_name AS doctor_name,\n    COALESCE(m.full_name, 'Senior Head (No Mentor)') AS mentor_name\nFROM doctors d\nLEFT JOIN doctors m ON m.id = d.mentor_id\nORDER BY d.id ASC;\n```\n\n| Join Type | Syntax | Use Case |\n| :--- | :--- | :--- |\n| **Self-Join (`INNER`)** | `FROM doctors d JOIN doctors m ON m.id = d.mentor_id` | Only doctors who have a mentor |\n| **Self-Join (`LEFT`)** | `FROM doctors d LEFT JOIN doctors m ON m.id = d.mentor_id` | All doctors, showing `NULL` for top heads |\n| **`CROSS JOIN`** | `FROM departments CROSS JOIN ...` | Every `(A, B)` pair (Cartesian product) |",
                    'examples_json' => [
                        ['title' => 'List doctors alongside their mentor (INNER self-join)', 'sql' => 'SELECT d.full_name AS doctor_name, d.specialty, m.full_name AS mentor_name FROM doctors d INNER JOIN doctors m ON m.id = d.mentor_id ORDER BY d.id;'],
                        ['title' => 'List ALL doctors including top mentors (LEFT self-join)', 'sql' => "SELECT d.full_name AS doctor_name, COALESCE(m.full_name, 'Department Head') AS mentor_name FROM doctors d LEFT JOIN doctors m ON m.id = d.mentor_id ORDER BY d.id;"],
                        ['title' => 'CROSS JOIN to generate (floor, category) combinations', 'sql' => 'SELECT DISTINCT d.floor_number, p.category FROM departments d CROSS JOIN pharmacy_stock p ORDER BY d.floor_number, p.category LIMIT 12;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Self-joining without giving the two instances distinct aliases',
                            'wrong' => 'SELECT full_name FROM doctors JOIN doctors ON doctors.mentor_id = doctors.id;',
                            'right' => 'SELECT d.full_name AS doctor_name, m.full_name AS mentor_name FROM doctors d JOIN doctors m ON d.mentor_id = m.id;',
                            'note' => 'PostgreSQL requires unique aliases (`d` and `m`) when the same table appears twice in `FROM`.',
                        ],
                        [
                            'title' => 'Reversing the parent/child columns in a self-join',
                            'wrong' => 'SELECT d.full_name AS doctor, m.full_name AS mentor FROM doctors d INNER JOIN doctors m ON d.id = m.mentor_id;',
                            'right' => 'SELECT d.full_name AS doctor, m.full_name AS mentor FROM doctors d INNER JOIN doctors m ON d.mentor_id = m.id;',
                            'note' => '`d.mentor_id = m.id` looks up *`d`’s mentor*; reversing it looks up *`d`’s mentees* instead!',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Self-Join (Hierarki Mentor) & Kisi CROSS JOIN',
                    'objectives_json' => [
                        'Menggabungkan satu tabel dengan dirinya sendiri memakai dua alias berbeda (d dan m).',
                        'Memakai LEFT JOIN pada Self-Join agar dokter kepala (mentor_id IS NULL) tetap muncul.',
                        'Memahami perkalian Kartesius CROSS JOIN dan kapan ia berguna vs tidak disengaja.',
                    ],
                    'analogy_md' => "Di tabel `doctors`, dokter senior membimbing dokter junior—jadi `Dr. Maya Kusuma` punya `mentor_id = 1` yang menunjuk ke `Dr. Hendra Wijaya` **di dalam tabel `doctors` yang sama**! Bagaimana satu tabel bergabung ke dirinya sendiri? Cukup beri **dua nama panggilan berbeda** (`doctors d` sebagai mentee, dan `doctors m` sebagai mentor).\n\nSementara itu, **`CROSS JOIN`** memasangkan *setiap* baris Tabel A dengan *setiap* baris Tabel B (misalnya membuat jadwal matriks). `CROSS JOIN` terencana sangat berguna; yang tidak disengaja bisa meledakkan jumlah baris!",
                    'technical_md' => "```sql\n-- Self-Join yang tetap menampilkan dokter kepala (mentor_id IS NULL)\nSELECT\n    d.full_name AS doctor_name,\n    COALESCE(m.full_name, 'Senior Head (No Mentor)') AS mentor_name\nFROM doctors d\nLEFT JOIN doctors m ON m.id = d.mentor_id\nORDER BY d.id ASC;\n```\n\n| Jenis Join | Sintaks | Kasus Penggunaan |\n| :--- | :--- | :--- |\n| **Self-Join (`INNER`)** | `FROM doctors d JOIN doctors m ON m.id = d.mentor_id` | Hanya dokter yang memiliki mentor |\n| **Self-Join (`LEFT`)** | `FROM doctors d LEFT JOIN doctors m ON m.id = d.mentor_id` | Semua dokter termasuk kepala tanpa mentor |\n| **`CROSS JOIN`** | `FROM departments CROSS JOIN ...` | Semua kombinasi `(A, B)` (Cartesian product) |",
                    'examples_json' => [
                        ['title' => 'Daftar dokter dan mentornya (INNER self-join)', 'sql' => 'SELECT d.full_name AS doctor_name, d.specialty, m.full_name AS mentor_name FROM doctors d INNER JOIN doctors m ON m.id = d.mentor_id ORDER BY d.id;'],
                        ['title' => 'Daftar SEMUA dokter termasuk dokter kepala (LEFT self-join)', 'sql' => "SELECT d.full_name AS doctor_name, COALESCE(m.full_name, 'Department Head') AS mentor_name FROM doctors d LEFT JOIN doctors m ON m.id = d.mentor_id ORDER BY d.id;"],
                        ['title' => 'CROSS JOIN membuat kombinasi lantai dan kategori obat', 'sql' => 'SELECT DISTINCT d.floor_number, p.category FROM departments d CROSS JOIN pharmacy_stock p ORDER BY d.floor_number, p.category LIMIT 12;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Self-join tanpa memberi dua alias berbeda',
                            'wrong' => 'SELECT full_name FROM doctors JOIN doctors ON doctors.mentor_id = doctors.id;',
                            'right' => 'SELECT d.full_name AS doctor_name, m.full_name AS mentor_name FROM doctors d JOIN doctors m ON d.mentor_id = m.id;',
                            'note' => 'PostgreSQL mewajibkan dua alias unik (`d` dan `m`) saat tabel yang sama dipakai dua kali di `FROM`.',
                        ],
                        [
                            'title' => 'Terbalik mencocokkan kolom mentor dan id',
                            'wrong' => 'SELECT d.full_name AS doctor, m.full_name AS mentor FROM doctors d INNER JOIN doctors m ON d.id = m.mentor_id;',
                            'right' => 'SELECT d.full_name AS doctor, m.full_name AS mentor FROM doctors d INNER JOIN doctors m ON d.mentor_id = m.id;',
                            'note' => '`d.mentor_id = m.id` mencari *mentor milik `d`*; membaliknya justru mencari *anak didik `d`*!',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => 'Task 1 (Guided): Self-join `doctors` (`d`) with `doctors` (`m`) using `INNER JOIN` on `d.mentor_id = m.id`. Return `d.full_name AS doctor_name` and `m.full_name AS mentor_name`, ordered by `d.id ASC`.',
                        'id' => 'Tugas 1 (Terbimbing): Lakukan self-join `doctors` (`d`) dengan `doctors` (`m`) memakai `INNER JOIN` pada `d.mentor_id = m.id`. Tampilkan `d.full_name AS doctor_name` dan `m.full_name AS mentor_name`, urutkan `d.id ASC`.',
                    ],
                    'starter_sql' => "SELECT d.full_name AS doctor_name, m.full_name AS mentor_name\nFROM doctors d\nINNER JOIN doctors m ON ",
                    'reference_solution_sql' => 'SELECT d.full_name AS doctor_name, m.full_name AS mentor_name FROM doctors d INNER JOIN doctors m ON d.mentor_id = m.id ORDER BY d.id ASC;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Match `d.mentor_id = m.id`.',
                            'Sort by `ORDER BY d.id ASC;`.',
                            'Run `SELECT d.full_name AS doctor_name, m.full_name AS mentor_name FROM doctors d INNER JOIN doctors m ON d.mentor_id = m.id ORDER BY d.id ASC;`',
                        ],
                        'id' => [
                            'Cocokkan dengan `d.mentor_id = m.id`.',
                            'Urutkan memakai `ORDER BY d.id ASC;`.',
                            'Jalankan `SELECT d.full_name AS doctor_name, m.full_name AS mentor_name FROM doctors d INNER JOIN doctors m ON d.mentor_id = m.id ORDER BY d.id ASC;`',
                        ],
                    ],
                    'xp_reward' => 40,
                ],
                [
                    'prompt' => [
                        'en' => "Task 2 (Applied): Use a `LEFT JOIN` self-join on `doctors` (`d` -> `m`) so top-level heads are included. Select `d.full_name AS doctor_name` and `COALESCE(m.full_name, 'Independent Head') AS mentor_name`, ordered by `d.id ASC`.",
                        'id' => "Tugas 2 (Terapan): Gunakan self-join `LEFT JOIN` pada `doctors` (`d` -> `m`) agar dokter kepala tetap muncul. Pilih `d.full_name AS doctor_name` dan `COALESCE(m.full_name, 'Independent Head') AS mentor_name`, urutkan `d.id ASC`.",
                    ],
                    'starter_sql' => "SELECT d.full_name AS doctor_name,\n    COALESCE(m.full_name, 'Independent Head') AS mentor_name\nFROM doctors d\n",
                    'reference_solution_sql' => "SELECT d.full_name AS doctor_name, COALESCE(m.full_name, 'Independent Head') AS mentor_name FROM doctors d LEFT JOIN doctors m ON d.mentor_id = m.id ORDER BY d.id ASC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Use `LEFT JOIN doctors m ON d.mentor_id = m.id`.',
                            'Sort with `ORDER BY d.id ASC;`.',
                            "Run `SELECT d.full_name AS doctor_name, COALESCE(m.full_name, 'Independent Head') AS mentor_name FROM doctors d LEFT JOIN doctors m ON d.mentor_id = m.id ORDER BY d.id ASC;`",
                        ],
                        'id' => [
                            'Gunakan `LEFT JOIN doctors m ON d.mentor_id = m.id`.',
                            'Urutkan dengan `ORDER BY d.id ASC;`.',
                            "Jalankan `SELECT d.full_name AS doctor_name, COALESCE(m.full_name, 'Independent Head') AS mentor_name FROM doctors d LEFT JOIN doctors m ON d.mentor_id = m.id ORDER BY d.id ASC;`",
                        ],
                    ],
                    'xp_reward' => 45,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'What is mandatory whenever you join a table to itself (Self-Join)?',
                        'id' => 'Apa yang wajib dilakukan saat menggabungkan sebuah tabel dengan dirinya sendiri (Self-Join)?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Give each reference a distinct table alias (e.g., `d` and `m`)',
                            'Duplicate the table permanently',
                            'Use `CROSS JOIN` only',
                            'Drop the Primary Key',
                        ],
                        'id' => [
                            'Memberikan alias tabel yang berbeda untuk tiap peran (mis. `d` dan `m`)',
                            'Menduplikasi tabel secara permanen',
                            'Hanya boleh memakai `CROSS JOIN`',
                            'Menghapus Primary Key',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Distinct aliases let PostgreSQL treat the two references as separate roles (mentee vs mentor).',
                        'id' => 'Alias berbeda memampukan PostgreSQL membedakan peran kiri dan kanan (mentee vs mentor).',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'If Table A has 5 rows and Table B has 4 rows, how many rows does `A CROSS JOIN B` return?',
                        'id' => 'Jika Tabel A punya 5 baris dan Tabel B punya 4 baris, berapa baris hasil `A CROSS JOIN B`?',
                    ],
                    'options_json' => [
                        'en' => ['9', '20', '5', '4'],
                        'id' => ['9', '20', '5', '4'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => '`CROSS JOIN` returns the Cartesian product: `5 * 4 = 20` rows.',
                        'id' => '`CROSS JOIN` menghasilkan perkalian Kartesius: `5 * 4 = 20` baris.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why did `LEFT JOIN` preserve `Dr. Hendra Wijaya` in our doctor-mentor query?',
                        'id' => 'Mengapa `LEFT JOIN` tetap menampilkan `Dr. Hendra Wijaya` pada kueri dokter-mentor?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Because `Dr. Hendra` has `mentor_id IS NULL` and `LEFT JOIN` keeps unmatched left-side rows',
                            'Because `Dr. Hendra` mentored himself',
                            'Because `LEFT JOIN` deletes `NULL`s',
                            'Because `COALESCE` ran before `FROM`',
                        ],
                        'id' => [
                            'Karena `Dr. Hendra` punya `mentor_id IS NULL` dan `LEFT JOIN` mempertahankan baris kiri tanpa pasangan',
                            'Karena `Dr. Hendra` menjadi mentor dirinya sendiri',
                            'Karena `LEFT JOIN` menghapus `NULL`',
                            'Karena `COALESCE` berjalan sebelum `FROM`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Top-level leaders with `mentor_id IS NULL` have no parent match, so `LEFT JOIN` keeps them with `NULL` mentor fields.',
                        'id' => 'Kepala senior dengan `mentor_id IS NULL` tidak punya pasangan mentor, sehingga `LEFT JOIN` tetap menampilkannya.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson44MultiTableJoinsAndFanout(): array
    {
        return [
            'slug' => 'multi-table-joins-and-fanout',
            'order_index' => 4,
            'xp_reward' => 95,
            'dataset' => 'kopi_nusantara_shop',
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Chaining Joined Tables', 'url' => 'https://www.postgresql.org/docs/current/queries-table-expressions.html#QUERIES-JOIN'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Chaining 3–4 Tables & Preventing Join Fan-Out',
                    'objectives_json' => [
                        'Chain 3–4 tables (orders -> customers -> order_items -> menu_items) to compute order totals.',
                        'Spot the silent Join Fan-Out bug where parent-level columns (like promo_discount_idr) get summed multiple times.',
                        'Compute net order revenue accurately across multi-item orders.',
                    ],
                    'analogy_md' => "When a café customer buys 2 Croissants and 1 Matcha Latte on Order #106, `orders` has **1 row** (with `promo_discount_idr = 5000`), while `order_items` has **2 rows**.\n\nIf you blindly write `SUM(oi.quantity * oi.unit_price_idr - o.promo_discount_idr)` across those 2 joined rows, SQL subtracts `5000` **twice** (`10000`)! That classic analytics bug is called **Join Fan-Out**. Notice the fix: subtract `o.promo_discount_idr` **once per order** (`SUM(...) - o.promo_discount_idr` when grouped by `o.id`) or pre-aggregate `order_items` first.",
                    'technical_md' => "```sql\n-- Safe 4-table net revenue per completed order (grouped at order grain!)\nSELECT\n    o.id AS order_id,\n    c.name AS customer_name,\n    SUM(oi.quantity * oi.unit_price_idr) AS gross_total,\n    SUM(oi.quantity * oi.unit_price_idr) - o.promo_discount_idr AS net_total\nFROM orders o\nINNER JOIN customers c ON c.id = o.customer_id\nINNER JOIN order_items oi ON oi.order_id = o.id\nINNER JOIN menu_items m ON m.id = oi.menu_item_id\nWHERE o.status = 'completed'\nGROUP BY o.id, c.name, o.promo_discount_idr\nORDER BY net_total DESC, o.id ASC;\n```\n\n**Fan-Out Rule of Thumb:** Whenever you join a `1` table (`orders`) to a `Many` table (`order_items`), never `SUM(parent_column)` directly—either group at the parent grain (`GROUP BY o.id, o.promo_discount_idr`) or aggregate the child table in a subquery/CTE before joining!",
                    'examples_json' => [
                        ['title' => 'Itemized receipt lines across 3 tables', 'sql' => 'SELECT o.id AS order_id, m.name AS item_name, oi.quantity, oi.quantity * oi.unit_price_idr AS line_total FROM orders o INNER JOIN order_items oi ON oi.order_id = o.id INNER JOIN menu_items m ON m.id = oi.menu_item_id ORDER BY o.id, oi.id;'],
                        ['title' => 'Completed order net revenue without discount fan-out', 'sql' => "SELECT o.id AS order_id, c.name AS customer_name, SUM(oi.quantity * oi.unit_price_idr) - o.promo_discount_idr AS net_total FROM orders o INNER JOIN customers c ON c.id = o.customer_id INNER JOIN order_items oi ON oi.order_id = o.id WHERE o.status = 'completed' GROUP BY o.id, c.name, o.promo_discount_idr ORDER BY net_total DESC, o.id ASC;"],
                        ['title' => 'Revenue by menu category across completed orders', 'sql' => "SELECT m.category, SUM(oi.quantity) AS units_sold, SUM(oi.quantity * oi.unit_price_idr) AS gross_revenue FROM order_items oi INNER JOIN orders o ON o.id = oi.order_id INNER JOIN menu_items m ON m.id = oi.menu_item_id WHERE o.status = 'completed' GROUP BY m.category ORDER BY gross_revenue DESC;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Fan-out bug: subtracting promo_discount_idr inside SUM() per line item',
                            'wrong' => "SELECT o.id, SUM(oi.quantity * oi.unit_price_idr - o.promo_discount_idr) AS net_total FROM orders o INNER JOIN order_items oi ON oi.order_id = o.id WHERE o.status = 'completed' GROUP BY o.id;",
                            'right' => "SELECT o.id, SUM(oi.quantity * oi.unit_price_idr) - o.promo_discount_idr AS net_total FROM orders o INNER JOIN order_items oi ON oi.order_id = o.id WHERE o.status = 'completed' GROUP BY o.id, o.promo_discount_idr;",
                            'note' => 'Putting `o.promo_discount_idr` inside `SUM(...)` subtracts the order-level discount once per item row!',
                        ],
                        [
                            'title' => 'Counting cancelled and refunded orders inside gross revenue',
                            'wrong' => 'SELECT m.category, SUM(oi.quantity * oi.unit_price_idr) AS revenue FROM order_items oi INNER JOIN menu_items m ON m.id = oi.menu_item_id GROUP BY m.category;',
                            'right' => "SELECT m.category, SUM(oi.quantity * oi.unit_price_idr) AS revenue FROM order_items oi INNER JOIN orders o ON o.id = oi.order_id INNER JOIN menu_items m ON m.id = oi.menu_item_id WHERE o.status = 'completed' GROUP BY m.category;",
                            'note' => 'Always join `orders` to filter `o.status = \'completed\'` before summing sales revenue.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Merangkai 3–4 Tabel & Mencegah Jebakan Join Fan-Out',
                    'objectives_json' => [
                        'Merangkai 3–4 tabel (orders -> customers -> order_items -> menu_items) untuk menghitung total transaksi.',
                        'Mengenali bug Join Fan-Out ketika kolom tabel induk (seperti promo_discount_idr) terhitung berulang kali.',
                        'Menghitung pendapatan bersih pesanan secara akurat tanpa penggandaan diskon.',
                    ],
                    'analogy_md' => "Ketika pelanggan membeli 2 Croissant dan 1 Matcha Latte dalam Pesanan #106, tabel `orders` hanya punya **1 baris** (`promo_discount_idr = 5000`), sementara `order_items` punya **2 baris**.\n\nJika kamu langsung menulis `SUM(oi.quantity * oi.unit_price_idr - o.promo_discount_idr)`, SQL akan mengurangi `5000` **dua kali** (`10000`)! Bug klasik ini disebut **Join Fan-Out**. Solusinya: kurangkan `o.promo_discount_idr` **sekali saja di luar `SUM()`** saat mengelompokkan per `o.id`!",
                    'technical_md' => "```sql\n-- Pendapatan bersih pesanan selesai (tanpa fan-out diskon)\nSELECT\n    o.id AS order_id,\n    c.name AS customer_name,\n    SUM(oi.quantity * oi.unit_price_idr) AS gross_total,\n    SUM(oi.quantity * oi.unit_price_idr) - o.promo_discount_idr AS net_total\nFROM orders o\nINNER JOIN customers c ON c.id = o.customer_id\nINNER JOIN order_items oi ON oi.order_id = o.id\nINNER JOIN menu_items m ON m.id = oi.menu_item_id\nWHERE o.status = 'completed'\nGROUP BY o.id, c.name, o.promo_discount_idr\nORDER BY net_total DESC, o.id ASC;\n```\n\n**Aturan Anti-Fan-Out:** Saat menggabungkan tabel `1` (`orders`) ke tabel `Banyak` (`order_items`), jangan pernah langsung menjalankan `SUM(kolom_induk)` di level baris anak!",
                    'examples_json' => [
                        ['title' => 'Rincian struk per item di 3 tabel', 'sql' => 'SELECT o.id AS order_id, m.name AS item_name, oi.quantity, oi.quantity * oi.unit_price_idr AS line_total FROM orders o INNER JOIN order_items oi ON oi.order_id = o.id INNER JOIN menu_items m ON m.id = oi.menu_item_id ORDER BY o.id, oi.id;'],
                        ['title' => 'Pendapatan bersih per pesanan selesai tanpa fan-out diskon', 'sql' => "SELECT o.id AS order_id, c.name AS customer_name, SUM(oi.quantity * oi.unit_price_idr) - o.promo_discount_idr AS net_total FROM orders o INNER JOIN customers c ON c.id = o.customer_id INNER JOIN order_items oi ON oi.order_id = o.id WHERE o.status = 'completed' GROUP BY o.id, c.name, o.promo_discount_idr ORDER BY net_total DESC, o.id ASC;"],
                        ['title' => 'Pendapatan kotor per kategori menu untuk pesanan selesai', 'sql' => "SELECT m.category, SUM(oi.quantity) AS units_sold, SUM(oi.quantity * oi.unit_price_idr) AS gross_revenue FROM order_items oi INNER JOIN orders o ON o.id = oi.order_id INNER JOIN menu_items m ON m.id = oi.menu_item_id WHERE o.status = 'completed' GROUP BY m.category ORDER BY gross_revenue DESC;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Bug fan-out: memasukkan promo_discount_idr ke dalam SUM()',
                            'wrong' => "SELECT o.id, SUM(oi.quantity * oi.unit_price_idr - o.promo_discount_idr) AS net_total FROM orders o INNER JOIN order_items oi ON oi.order_id = o.id WHERE o.status = 'completed' GROUP BY o.id;",
                            'right' => "SELECT o.id, SUM(oi.quantity * oi.unit_price_idr) - o.promo_discount_idr AS net_total FROM orders o INNER JOIN order_items oi ON oi.order_id = o.id WHERE o.status = 'completed' GROUP BY o.id, o.promo_discount_idr;",
                            'note' => 'Menaruh `o.promo_discount_idr` di dalam `SUM(...)` mengurangi diskon berkali-kali sesuai jumlah item!',
                        ],
                        [
                            'title' => 'Menghitung pesanan cancelled dan refunded ke pendapatan',
                            'wrong' => 'SELECT m.category, SUM(oi.quantity * oi.unit_price_idr) AS revenue FROM order_items oi INNER JOIN menu_items m ON m.id = oi.menu_item_id GROUP BY m.category;',
                            'right' => "SELECT m.category, SUM(oi.quantity * oi.unit_price_idr) AS revenue FROM order_items oi INNER JOIN orders o ON o.id = oi.order_id INNER JOIN menu_items m ON m.id = oi.menu_item_id WHERE o.status = 'completed' GROUP BY m.category;",
                            'note' => 'Selalu gabungkan `orders` untuk menyaring `o.status = \'completed\'` sebelum menjumlahkan penjualan.',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => "Task 1 (Guided): Join `orders` (`o`), `customers` (`c`), `order_items` (`oi`), and `menu_items` (`m`) for `o.status = 'completed'`. Select `o.id AS order_id`, `c.name AS customer_name`, and `SUM(oi.quantity * m.price_idr) AS gross_total`, grouped by `o.id, c.name` and ordered by `gross_total DESC, o.id ASC`.",
                        'id' => "Tugas 1 (Terbimbing): Gabungkan `orders` (`o`), `customers` (`c`), `order_items` (`oi`), dan `menu_items` (`m`) untuk `o.status = 'completed'`. Pilih `o.id AS order_id`, `c.name AS customer_name`, dan `SUM(oi.quantity * m.price_idr) AS gross_total`, kelompokkan `o.id, c.name`, urut `gross_total DESC, o.id ASC`.",
                    ],
                    'starter_sql' => "SELECT o.id AS order_id, c.name AS customer_name, SUM(oi.quantity * m.price_idr) AS gross_total\nFROM orders o\nINNER JOIN customers c ON c.id = o.customer_id\n",
                    'reference_solution_sql' => "SELECT o.id AS order_id, c.name AS customer_name, SUM(oi.quantity * m.price_idr) AS gross_total FROM orders o INNER JOIN customers c ON c.id = o.customer_id INNER JOIN order_items oi ON oi.order_id = o.id INNER JOIN menu_items m ON m.id = oi.menu_item_id WHERE o.status = 'completed' GROUP BY o.id, c.name ORDER BY gross_total DESC, o.id ASC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Join `order_items oi ON oi.order_id = o.id` and `menu_items m ON m.id = oi.menu_item_id`.',
                            "Filter `WHERE o.status = 'completed'` and group by `o.id, c.name`.",
                            'Order by `gross_total DESC, o.id ASC;`.',
                        ],
                        'id' => [
                            'Gabungkan `order_items oi ON oi.order_id = o.id` dan `menu_items m ON m.id = oi.menu_item_id`.',
                            "Saring `WHERE o.status = 'completed'` lalu kelompokkan `o.id, c.name`.",
                            'Urutkan `ORDER BY gross_total DESC, o.id ASC;`.',
                        ],
                    ],
                    'xp_reward' => 40,
                ],
                [
                    'prompt' => [
                        'en' => "Task 2 (Applied): Compute each branch's completed gross revenue by joining `branches` (`b`), `orders` (`o`), and `order_items` (`oi`) where `o.status = 'completed'`. Select `b.name AS branch_name`, `COUNT(DISTINCT o.id) AS completed_orders`, and `SUM(oi.quantity * oi.unit_price_idr) AS gross_revenue`, grouped by `b.id, b.name` and ordered by `gross_revenue DESC`.",
                        'id' => "Tugas 2 (Terapan): Hitung pendapatan kotor tiap cabang dengan menggabungkan `branches` (`b`), `orders` (`o`), dan `order_items` (`oi`) untuk `o.status = 'completed'`. Pilih `b.name AS branch_name`, `COUNT(DISTINCT o.id) AS completed_orders`, dan `SUM(oi.quantity * oi.unit_price_idr) AS gross_revenue`, kelompokkan `b.id, b.name`, urut `gross_revenue DESC`.",
                    ],
                    'starter_sql' => "SELECT b.name AS branch_name, COUNT(DISTINCT o.id) AS completed_orders, SUM(oi.quantity * oi.unit_price_idr) AS gross_revenue\nFROM branches b\n",
                    'reference_solution_sql' => "SELECT b.name AS branch_name, COUNT(DISTINCT o.id) AS completed_orders, SUM(oi.quantity * oi.unit_price_idr) AS gross_revenue FROM branches b INNER JOIN orders o ON o.branch_id = b.id INNER JOIN order_items oi ON oi.order_id = o.id WHERE o.status = 'completed' GROUP BY b.id, b.name ORDER BY gross_revenue DESC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'strict_column_names' => true,
                    'hints_json' => [
                        'en' => [
                            'Notice why `COUNT(DISTINCT o.id)` is needed: joining `order_items` repeats `o.id` per item!',
                            "Join `orders o ON o.branch_id = b.id` and `order_items oi ON oi.order_id = o.id`, filtering `WHERE o.status = 'completed'`.",
                            'Group by `b.id, b.name` and `ORDER BY gross_revenue DESC;`.',
                        ],
                        'id' => [
                            'Perhatikan mengapa `COUNT(DISTINCT o.id)` penting: join ke `order_items` mengulang `o.id` per item!',
                            "Gabungkan `orders o ON o.branch_id = b.id` dan `order_items oi ON oi.order_id = o.id`, saring `WHERE o.status = 'completed'`.",
                            'Kelompokkan per `b.id, b.name` dan `ORDER BY gross_revenue DESC;`.',
                        ],
                    ],
                    'xp_reward' => 50,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'Why did `COUNT(DISTINCT o.id)` give the right order count when `orders` was joined to `order_items`?',
                        'id' => 'Mengapa `COUNT(DISTINCT o.id)` memberikan jumlah pesanan yang benar saat `orders` digabung dengan `order_items`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Because an order with 3 items appears as 3 joined rows, so `COUNT(*)` would triple-count it',
                            '`COUNT(*)` skips `orders`',
                            '`DISTINCT` sorts descending',
                            '`order_items` has no `order_id`',
                        ],
                        'id' => [
                            'Karena 1 pesanan berisi 3 item muncul sebagai 3 baris, sehingga `COUNT(*)` akan menghitungnya 3 kali',
                            '`COUNT(*)` melewati `orders`',
                            '`DISTINCT` mengurutkan menurun',
                            '`order_items` tidak memiliki `order_id`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Joining 1:N to `order_items` fans out parent order rows; `COUNT(DISTINCT o.id)` avoids overcounting.',
                        'id' => 'Join 1:N ke `order_items` menggandakan baris induk pesanan; `COUNT(DISTINCT o.id)` mencegah hitung ganda.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'What happens if you sum `o.promo_discount_idr` inside `SUM(oi.quantity * oi.unit_price_idr - o.promo_discount_idr)`?',
                        'id' => 'Apa dampak menjumlahkan `o.promo_discount_idr` di dalam `SUM(oi.quantity * oi.unit_price_idr - o.promo_discount_idr)`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'The order discount gets subtracted once per item row instead of once per order (Join Fan-Out)',
                            'PostgreSQL catches it automatically and fixes the math',
                            'Discounts turn positive',
                            'It skips rows with 0 discount',
                        ],
                        'id' => [
                            'Diskon pesanan terkurangkan berkali-kali sesuai jumlah baris item (Join Fan-Out)',
                            'PostgreSQL otomatis memperbaiki perhitungannya',
                            'Diskon berubah jadi positif',
                            'Melewati baris tanpa diskon',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Parent-level columns must not be summed directly after fanning out to a child table.',
                        'id' => 'Kolom level induk tidak boleh langsung masuk `SUM()` setelah di-join ke tabel anak.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Which table connects `orders` to `menu_items` in `kopi_nusantara_shop`?',
                        'id' => 'Tabel mana yang menghubungkan `orders` ke `menu_items` di `kopi_nusantara_shop`?',
                    ],
                    'options_json' => [
                        'en' => ['customers', 'branches', 'order_items', 'payments'],
                        'id' => ['customers', 'branches', 'order_items', 'payments'],
                    ],
                    'correct_option_index' => 2,
                    'explanation' => [
                        'en' => '`order_items` is the junction table linking `orders` and `menu_items` with `quantity`.',
                        'id' => '`order_items` adalah tabel penghubung antara `orders` dan `menu_items` beserta kolom `quantity`.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson45SetOperations(): array
    {
        return [
            'slug' => 'set-operations-union-intersect-except',
            'order_index' => 5,
            'xp_reward' => 85,
            'dataset' => 'medika_clinic',
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Combining Queries (UNION, INTERSECT, EXCEPT)', 'url' => 'https://www.postgresql.org/docs/current/queries-union.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Set Operations: UNION ALL, UNION, INTERSECT & EXCEPT',
                    'objectives_json' => [
                        'Stack compatible query results vertically using UNION ALL and UNION.',
                        'Find overlapping members between two cohorts using INTERSECT.',
                        'Find missing or churned members between two periods using EXCEPT.',
                    ],
                    'analogy_md' => "If `JOIN` widens your table **horizontally** by gluing columns side by side, **Set Operations** stack or compare two tables **vertically**—just like Venn diagrams!\n\nSuppose Medika Clinic wants to compare **October 2026 patients** vs **November 2026 patients**:\n- **`UNION ALL`**: Stack both lists together fast (keeps repeat visitors twice).\n- **`UNION`**: Stack both lists and remove duplicates.\n- **`INTERSECT`**: Who visited in **both** October AND November? (Loyal returning patients)\n- **`EXCEPT`**: Who visited in October and did **NOT** return in November? (One-and-done drop-offs)",
                    'technical_md' => "```sql\n-- Returning patients seen in BOTH October and November 2026\nSELECT patient_id FROM appointments WHERE visit_date BETWEEN '2026-10-01' AND '2026-10-31' AND status = 'completed'\nINTERSECT\nSELECT patient_id FROM appointments WHERE visit_date BETWEEN '2026-11-01' AND '2026-11-30' AND status = 'completed'\nORDER BY patient_id;\n```\n\n| Operator | Venn Meaning | Deduplicates? |\n| :--- | :--- | :--- |\n| `UNION ALL` | `A + B` stacked | No (Fastest!) |\n| `UNION` | `A ∪ B` | Yes |\n| `INTERSECT` | `A ∩ B` | Yes |\n| `EXCEPT` | `A - B` | Yes |\n\n**Rules:** Both queries must return the **exact same number of columns** with compatible data types; column names come from the **first** query, and `ORDER BY` goes once at the very bottom.",
                    'examples_json' => [
                        ['title' => 'Patients who visited in BOTH Oct and Nov (INTERSECT)', 'sql' => "SELECT patient_id FROM appointments WHERE visit_date BETWEEN '2026-10-01' AND '2026-10-31' AND status = 'completed'\nINTERSECT\nSELECT patient_id FROM appointments WHERE visit_date BETWEEN '2026-11-01' AND '2026-11-30' AND status = 'completed'\nORDER BY patient_id;"],
                        ['title' => 'October patients who did NOT return in Nov (EXCEPT)', 'sql' => "SELECT patient_id FROM appointments WHERE visit_date BETWEEN '2026-10-01' AND '2026-10-31' AND status = 'completed'\nEXCEPT\nSELECT patient_id FROM appointments WHERE visit_date BETWEEN '2026-11-01' AND '2026-11-30' AND status = 'completed'\nORDER BY patient_id;"],
                        ['title' => 'Unified directory of doctors and patients with UNION ALL', 'sql' => "SELECT full_name, 'Doctor' AS role_type FROM doctors\nUNION ALL\nSELECT full_name, 'Patient' AS role_type FROM patients\nORDER BY role_type, full_name;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Mismatched column count between top and bottom queries',
                            'wrong' => "SELECT full_name, specialty FROM doctors\nUNION ALL\nSELECT full_name FROM patients;",
                            'right' => "SELECT full_name, specialty AS detail FROM doctors\nUNION ALL\nSELECT full_name, city AS detail FROM patients;",
                            'note' => 'Both `SELECT` queries in a set operation must return the exact same number of columns.',
                        ],
                        [
                            'title' => 'Putting ORDER BY on the first branch instead of at the end',
                            'wrong' => "SELECT full_name FROM doctors ORDER BY full_name\nUNION ALL\nSELECT full_name FROM patients;",
                            'right' => "SELECT full_name FROM doctors\nUNION ALL\nSELECT full_name FROM patients\nORDER BY full_name;",
                            'note' => 'Place `ORDER BY` once at the very end to sort the combined set.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Operasi Himpunan: UNION ALL, UNION, INTERSECT & EXCEPT',
                    'objectives_json' => [
                        'Menumpuk dua hasil kueri secara vertikal memakai UNION ALL dan UNION.',
                        'Mencari irisan anggota yang muncul di dua periode memakai INTERSECT.',
                        'Mencari anggota yang ada di himpunan A tetapi tidak di B memakai EXCEPT.',
                    ],
                    'analogy_md' => "Jika `JOIN` melebarkan tabel **ke samping**, **Operasi Himpunan** menumpuk atau membandingkan dua hasil kueri **secara vertikal**—persis seperti diagram Venn!\n\nMisalkan Klinik Medika membandingkan **pasien Oktober 2026** vs **pasien November 2026**:\n- **`UNION ALL`**: Gabungkan semua baris secepat mungkin (pengunjung berulang tampil dua kali).\n- **`UNION`**: Gabungkan sambil menghapus duplikat.\n- **`INTERSECT`**: Siapa yang berkunjung di Oktober **DAN** November? (Pasien kembali)\n- **`EXCEPT`**: Siapa yang berkunjung di Oktober tetapi **TIDAK** kembali di November?",
                    'technical_md' => "```sql\n-- Pasien yang menyelesaikan kunjungan di Oktober DAN November 2026\nSELECT patient_id FROM appointments WHERE visit_date BETWEEN '2026-10-01' AND '2026-10-31' AND status = 'completed'\nINTERSECT\nSELECT patient_id FROM appointments WHERE visit_date BETWEEN '2026-11-01' AND '2026-11-30' AND status = 'completed'\nORDER BY patient_id;\n```\n\n| Operator | Makna Venn | Hapus Duplikat? |\n| :--- | :--- | :--- |\n| `UNION ALL` | `A + B` ditumpuk | Tidak (Paling cepat!) |\n| `UNION` | `A ∪ B` | Ya |\n| `INTERSECT` | `A ∩ B` | Ya |\n| `EXCEPT` | `A - B` | Ya |\n\n**Syarat:** Kedua kueri harus memiliki **jumlah kolom sama** dan tipe data kompatibel; nama kolom diambil dari kueri **pertama**, dan `ORDER BY` ditaruh di paling akhir.",
                    'examples_json' => [
                        ['title' => 'Pasien yang datang di Oktober DAN November (INTERSECT)', 'sql' => "SELECT patient_id FROM appointments WHERE visit_date BETWEEN '2026-10-01' AND '2026-10-31' AND status = 'completed'\nINTERSECT\nSELECT patient_id FROM appointments WHERE visit_date BETWEEN '2026-11-01' AND '2026-11-30' AND status = 'completed'\nORDER BY patient_id;"],
                        ['title' => 'Pasien Oktober yang tidak kembali di November (EXCEPT)', 'sql' => "SELECT patient_id FROM appointments WHERE visit_date BETWEEN '2026-10-01' AND '2026-10-31' AND status = 'completed'\nEXCEPT\nSELECT patient_id FROM appointments WHERE visit_date BETWEEN '2026-11-01' AND '2026-11-30' AND status = 'completed'\nORDER BY patient_id;"],
                        ['title' => 'Direktori gabungan dokter dan pasien dengan UNION ALL', 'sql' => "SELECT full_name, 'Doctor' AS role_type FROM doctors\nUNION ALL\nSELECT full_name, 'Patient' AS role_type FROM patients\nORDER BY role_type, full_name;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Jumlah kolom antara kueri atas dan bawah tidak sama',
                            'wrong' => "SELECT full_name, specialty FROM doctors\nUNION ALL\nSELECT full_name FROM patients;",
                            'right' => "SELECT full_name, specialty AS detail FROM doctors\nUNION ALL\nSELECT full_name, city AS detail FROM patients;",
                            'note' => 'Kedua kueri pada operasi himpunan wajib menghasilkan jumlah kolom yang sama persis.',
                        ],
                        [
                            'title' => 'Menaruh ORDER BY di cabang pertama',
                            'wrong' => "SELECT full_name FROM doctors ORDER BY full_name\nUNION ALL\nSELECT full_name FROM patients;",
                            'right' => "SELECT full_name FROM doctors\nUNION ALL\nSELECT full_name FROM patients\nORDER BY full_name;",
                            'note' => 'Letakkan `ORDER BY` satu kali di paling bawah untuk mengurutkan hasil gabungan.',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => "Task 1 (Guided): Use `INTERSECT` on `appointments` to find `patient_id`s that had a `'completed'` visit in October 2026 (`'2026-10-01'` to `'2026-10-31'`) AND a `'completed'` visit in November 2026 (`'2026-11-01'` to `'2026-11-30'`), ordered by `patient_id ASC`.",
                        'id' => "Tugas 1 (Terbimbing): Gunakan `INTERSECT` pada `appointments` untuk mencari `patient_id` yang menyelesaikan kunjungan (`'completed'`) di Oktober 2026 (`'2026-10-01'`–`'2026-10-31'`) DAN November 2026 (`'2026-11-01'`–`'2026-11-30'`), urutkan `patient_id ASC`.",
                    ],
                    'starter_sql' => "SELECT patient_id FROM appointments WHERE status = 'completed' AND visit_date BETWEEN '2026-10-01' AND '2026-10-31'\nINTERSECT\n",
                    'reference_solution_sql' => "SELECT patient_id FROM appointments WHERE status = 'completed' AND visit_date BETWEEN '2026-10-01' AND '2026-10-31' INTERSECT SELECT patient_id FROM appointments WHERE status = 'completed' AND visit_date BETWEEN '2026-11-01' AND '2026-11-30' ORDER BY patient_id ASC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'hints_json' => [
                        'en' => [
                            'Write the second `SELECT patient_id FROM appointments ...` for November dates after `INTERSECT`.',
                            'Add `ORDER BY patient_id ASC;` at the end.',
                            "Run `SELECT patient_id FROM appointments WHERE status = 'completed' AND visit_date BETWEEN '2026-10-01' AND '2026-10-31' INTERSECT SELECT patient_id FROM appointments WHERE status = 'completed' AND visit_date BETWEEN '2026-11-01' AND '2026-11-30' ORDER BY patient_id ASC;`",
                        ],
                        'id' => [
                            'Tulis `SELECT patient_id FROM appointments ...` kedua untuk tanggal November setelah `INTERSECT`.',
                            'Tambahkan `ORDER BY patient_id ASC;` di paling akhir.',
                            "Jalankan `SELECT patient_id FROM appointments WHERE status = 'completed' AND visit_date BETWEEN '2026-10-01' AND '2026-10-31' INTERSECT SELECT patient_id FROM appointments WHERE status = 'completed' AND visit_date BETWEEN '2026-11-01' AND '2026-11-30' ORDER BY patient_id ASC;`",
                        ],
                    ],
                    'xp_reward' => 40,
                ],
                [
                    'prompt' => [
                        'en' => "Task 2 (Applied): Use `EXCEPT` on `appointments` to find `patient_id`s who completed a visit in October 2026 (`'2026-10-01'` to `'2026-10-31'`) but did NOT complete any visit in November 2026 (`'2026-11-01'` to `'2026-11-30'`), ordered by `patient_id ASC`.",
                        'id' => 'Tugas 2 (Terapan): Gunakan `EXCEPT` pada `appointments` untuk mencari `patient_id` yang menyelesaikan kunjungan di Oktober 2026 tetapi TIDAK punya kunjungan selesai di November 2026, urutkan `patient_id ASC`.',
                    ],
                    'starter_sql' => "SELECT patient_id FROM appointments WHERE status = 'completed' AND visit_date BETWEEN '2026-10-01' AND '2026-10-31'\nEXCEPT\n",
                    'reference_solution_sql' => "SELECT patient_id FROM appointments WHERE status = 'completed' AND visit_date BETWEEN '2026-10-01' AND '2026-10-31' EXCEPT SELECT patient_id FROM appointments WHERE status = 'completed' AND visit_date BETWEEN '2026-11-01' AND '2026-11-30' ORDER BY patient_id ASC;",
                    'check_type' => ExerciseCheckType::SelectResult,
                    'order_sensitive' => true,
                    'hints_json' => [
                        'en' => [
                            'Place the November completed-visit query right after `EXCEPT`.',
                            'Finish with `ORDER BY patient_id ASC;`.',
                            "Run `SELECT patient_id FROM appointments WHERE status = 'completed' AND visit_date BETWEEN '2026-10-01' AND '2026-10-31' EXCEPT SELECT patient_id FROM appointments WHERE status = 'completed' AND visit_date BETWEEN '2026-11-01' AND '2026-11-30' ORDER BY patient_id ASC;`",
                        ],
                        'id' => [
                            'Letakkan kueri kunjungan selesai November tepat setelah `EXCEPT`.',
                            'Akhiri dengan `ORDER BY patient_id ASC;`.',
                            "Jalankan `SELECT patient_id FROM appointments WHERE status = 'completed' AND visit_date BETWEEN '2026-10-01' AND '2026-10-31' EXCEPT SELECT patient_id FROM appointments WHERE status = 'completed' AND visit_date BETWEEN '2026-11-01' AND '2026-11-30' ORDER BY patient_id ASC;`",
                        ],
                    ],
                    'xp_reward' => 45,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'Why is `UNION ALL` faster than `UNION`?',
                        'id' => 'Mengapa `UNION ALL` lebih cepat dibandingkan `UNION`?',
                    ],
                    'options_json' => [
                        'en' => ['`UNION ALL` skips the sort/hash deduplication step', '`UNION ALL` ignores `WHERE`', '`UNION` runs queries twice', '`UNION ALL` drops columns'],
                        'id' => ['`UNION ALL` melewati proses pengurutan/hash untuk menghapus duplikat', '`UNION ALL` mengabaikan `WHERE`', '`UNION` menjalankan kueri dua kali', '`UNION ALL` membuang kolom'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`UNION` deduplicates rows; `UNION ALL` appends all rows immediately.',
                        'id' => '`UNION` menyaring duplikat terlebih dahulu; `UNION ALL` langsung menumpuk semua baris.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'What does `Query A EXCEPT Query B` return?',
                        'id' => 'Apa hasil dari `Kueri A EXCEPT Kueri B`?',
                    ],
                    'options_json' => [
                        'en' => ['Distinct rows present in A that do not appear in B', 'Rows present in both A and B', 'All rows from A and B combined', 'Only rows in B'],
                        'id' => ['Baris unik yang ada di A tetapi tidak ada di B', 'Baris yang ada di A dan B', 'Gabungan seluruh baris A dan B', 'Hanya baris di B'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`EXCEPT` computes set difference (`A - B`).',
                        'id' => '`EXCEPT` menghitung selisih himpunan (`A - B`).',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Which rule applies to `UNION`, `INTERSECT`, and `EXCEPT`?',
                        'id' => 'Aturan mana yang wajib dipenuhi pada `UNION`, `INTERSECT`, dan `EXCEPT`?',
                    ],
                    'options_json' => [
                        'en' => ['Both queries must have the same column count and compatible column types', 'Both must query the same table', 'Both must have the same row count', 'Both must include `GROUP BY`'],
                        'id' => ['Kedua kueri harus punya jumlah kolom sama dan tipe data kompatibel', 'Harus membaca tabel yang sama', 'Jumlah baris harus sama', 'Harus memakai `GROUP BY`'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Vertical set operations stack columns position-by-position, so column counts and types must match.',
                        'id' => 'Operasi himpunan menumpuk kolom berdasarkan posisi sehingga jumlah dan tipenya harus cocok.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson46SafeInsertUpdateDelete(): array
    {
        return [
            'slug' => 'safe-insert-update-delete',
            'order_index' => 6,
            'xp_reward' => 90,
            'dataset' => 'kopi_nusantara_shop',
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: INSERT & ON CONFLICT', 'url' => 'https://www.postgresql.org/docs/current/sql-insert.html'],
                ['label' => 'PostgreSQL Docs: UPDATE & DELETE', 'url' => 'https://www.postgresql.org/docs/current/dml.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Safe DML: INSERT, UPDATE, DELETE & Upserts (ON CONFLICT)',
                    'objectives_json' => [
                        'Update and delete targeted records safely using WHERE (previewed with SELECT first).',
                        'Return modified rows immediately using PostgreSQL RETURNING *.',
                        'Perform idempotent upserts using INSERT ... ON CONFLICT (...) DO UPDATE.',
                    ],
                    'analogy_md' => "Running `UPDATE` or `DELETE` without a `WHERE` clause is the database equivalent of deleting every file on a shared drive when you meant to remove one draft. Seasoned engineers follow a strict two-step habit: **test the `WHERE` filter with `SELECT` first**, then swap `SELECT` for `UPDATE` or `DELETE`.\n\nAnd when importing price updates that might already exist by `sku`, PostgreSQL's **`ON CONFLICT (sku) DO UPDATE`** (often called an **upsert**) updates existing rows cleanly instead of crashing on `UNIQUE` violations!",
                    'technical_md' => "```sql\n-- 1. Safe targeted UPDATE with RETURNING preview\nUPDATE menu_items\nSET is_available = TRUE, price_idr = 30000\nWHERE id = 5\nRETURNING id, name, price_idr, is_available;\n\n-- 2. PostgreSQL Upsert via ON CONFLICT\nINSERT INTO menu_items (id, sku, name, category, price_idr, cost_idr, calories, is_seasonal, is_available)\nVALUES (99, 'KN-CF-01', 'Es Kopi Susu Gula Aren', 'Coffee', 26000, 9500, 190, FALSE, TRUE)\nON CONFLICT (sku) DO UPDATE\nSET price_idr = EXCLUDED.price_idr;\n```\n\n**Dialect Note:** `ON CONFLICT (...) DO UPDATE` is PostgreSQL/SQLite syntax. MySQL uses `ON DUPLICATE KEY UPDATE`, and SQL Server uses `MERGE`. `RETURNING` is standard in PostgreSQL and SQLite 3.35+.",
                    'examples_json' => [
                        ['title' => 'Preview target row before updating', 'sql' => 'SELECT id, name, price_idr, is_available FROM menu_items WHERE id = 5;'],
                        ['title' => 'Update price with RETURNING confirmation', 'sql' => 'UPDATE menu_items SET price_idr = 22000 WHERE id = 2 RETURNING id, name, price_idr;'],
                        ['title' => 'Upsert menu price by unique SKU', 'sql' => "INSERT INTO menu_items (id, sku, name, category, price_idr, cost_idr, calories, is_seasonal, is_available)\nVALUES (99, 'KN-CF-01', 'Es Kopi Susu Gula Aren', 'Coffee', 26000, 9500, 190, FALSE, TRUE)\nON CONFLICT (sku) DO UPDATE SET price_idr = EXCLUDED.price_idr\nRETURNING id, sku, name, price_idr;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Omitting WHERE on UPDATE or DELETE',
                            'wrong' => 'UPDATE menu_items SET price_idr = 10000;',
                            'right' => 'UPDATE menu_items SET price_idr = 10000 WHERE id = 6;',
                            'note' => 'Without `WHERE`, `UPDATE` overwrites every single row in the table! (Click Reset Dataset to restore anytime.)',
                        ],
                        [
                            'title' => 'Using AND instead of commas in UPDATE ... SET',
                            'wrong' => 'UPDATE menu_items SET is_available = TRUE AND price_idr = 30000 WHERE id = 5;',
                            'right' => 'UPDATE menu_items SET is_available = TRUE, price_idr = 30000 WHERE id = 5;',
                            'note' => 'Separate multiple column assignments in `SET` with commas `,`, never `AND`.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'DML Aman: INSERT, UPDATE, DELETE & Upsert (ON CONFLICT)',
                    'objectives_json' => [
                        'Mengubah dan menghapus baris secara terarah memakai WHERE (diuji dengan SELECT terlebih dahulu).',
                        'Melihat langsung baris yang berubah dengan klausa RETURNING * khas PostgreSQL.',
                        'Melakukan upsert idempoten menggunakan INSERT ... ON CONFLICT (...) DO UPDATE.',
                    ],
                    'analogy_md' => "Menjalankan `UPDATE` atau `DELETE` tanpa `WHERE` ibarat mengecat ulang seluruh rumah di satu jalan padahal kamu hanya berniat mengecat rumah nomor 5. Kebiasaan aman developer senior: **uji filter `WHERE` memakai `SELECT` terlebih dahulu**, baru ubah menjadi `UPDATE` atau `DELETE`.\n\nSaat memperbarui daftar harga berdasarkan `sku` yang mungkin sudah ada, **`ON CONFLICT (sku) DO UPDATE`** (*upsert*) memperbarui baris lama secara mulus tanpa melempar error duplikat `UNIQUE`!",
                    'technical_md' => "```sql\n-- 1. UPDATE terarah dengan konfirmasi RETURNING\nUPDATE menu_items\nSET is_available = TRUE, price_idr = 30000\nWHERE id = 5\nRETURNING id, name, price_idr, is_available;\n\n-- 2. Upsert PostgreSQL lewat ON CONFLICT\nINSERT INTO menu_items (id, sku, name, category, price_idr, cost_idr, calories, is_seasonal, is_available)\nVALUES (99, 'KN-CF-01', 'Es Kopi Susu Gula Aren', 'Coffee', 26000, 9500, 190, FALSE, TRUE)\nON CONFLICT (sku) DO UPDATE\nSET price_idr = EXCLUDED.price_idr;\n```\n\n**Catatan Dialek:** `ON CONFLICT (...) DO UPDATE` adalah sintaks PostgreSQL/SQLite. MySQL memakai `ON DUPLICATE KEY UPDATE`, sedangkan SQL Server memakai `MERGE`.",
                    'examples_json' => [
                        ['title' => 'Pratinjau baris target sebelum UPDATE', 'sql' => 'SELECT id, name, price_idr, is_available FROM menu_items WHERE id = 5;'],
                        ['title' => 'Update harga dengan konfirmasi RETURNING', 'sql' => 'UPDATE menu_items SET price_idr = 22000 WHERE id = 2 RETURNING id, name, price_idr;'],
                        ['title' => 'Upsert harga menu berdasarkan SKU unik', 'sql' => "INSERT INTO menu_items (id, sku, name, category, price_idr, cost_idr, calories, is_seasonal, is_available)\nVALUES (99, 'KN-CF-01', 'Es Kopi Susu Gula Aren', 'Coffee', 26000, 9500, 190, FALSE, TRUE)\nON CONFLICT (sku) DO UPDATE SET price_idr = EXCLUDED.price_idr\nRETURNING id, sku, name, price_idr;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Lupa menulis WHERE pada UPDATE atau DELETE',
                            'wrong' => 'UPDATE menu_items SET price_idr = 10000;',
                            'right' => 'UPDATE menu_items SET price_idr = 10000 WHERE id = 6;',
                            'note' => 'Tanpa `WHERE`, `UPDATE` menimpa seluruh baris di tabel! (Klik Atur Ulang Data untuk mengembalikan.)',
                        ],
                        [
                            'title' => 'Memakai AND alih-alih koma pada UPDATE ... SET',
                            'wrong' => 'UPDATE menu_items SET is_available = TRUE AND price_idr = 30000 WHERE id = 5;',
                            'right' => 'UPDATE menu_items SET is_available = TRUE, price_idr = 30000 WHERE id = 5;',
                            'note' => 'Pisahkan beberapa kolom yang diubah pada `SET` dengan tanda koma `,`, bukan `AND`.',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => 'Task 1 (Guided): Update `Cold Brew Toraja` (`id = 5`) in `menu_items` so `is_available = TRUE` and `price_idr = 30000`.',
                        'id' => 'Tugas 1 (Terbimbing): Perbarui `Cold Brew Toraja` (`id = 5`) di `menu_items` agar `is_available = TRUE` dan `price_idr = 30000`.',
                    ],
                    'starter_sql' => "UPDATE menu_items\nSET \nWHERE ",
                    'reference_solution_sql' => 'UPDATE menu_items SET is_available = TRUE, price_idr = 30000 WHERE id = 5;',
                    'check_type' => ExerciseCheckType::DmlState,
                    'verify_query_sql' => 'SELECT id, name, price_idr, is_available FROM menu_items ORDER BY id;',
                    'order_sensitive' => true,
                    'hints_json' => [
                        'en' => [
                            'Separate the two column assignments in `SET` with a comma.',
                            'Target only `WHERE id = 5;`.',
                            'Run `UPDATE menu_items SET is_available = TRUE, price_idr = 30000 WHERE id = 5;`',
                        ],
                        'id' => [
                            'Pisahkan kedua pengubahan kolom di `SET` dengan koma.',
                            'Targetkan hanya `WHERE id = 5;`.',
                            'Jalankan `UPDATE menu_items SET is_available = TRUE, price_idr = 30000 WHERE id = 5;`',
                        ],
                    ],
                    'xp_reward' => 40,
                ],
                [
                    'prompt' => [
                        'en' => "Task 2 (Applied): Upsert `'KN-CF-01'` in `menu_items` (`VALUES (99, 'KN-CF-01', 'Es Kopi Susu Gula Aren', 'Coffee', 26000, 9500, 190, FALSE, TRUE)`) using `ON CONFLICT (sku) DO UPDATE SET price_idr = EXCLUDED.price_idr;`.",
                        'id' => "Tugas 2 (Terapan): Lakukan upsert `'KN-CF-01'` di `menu_items` (`VALUES (99, 'KN-CF-01', 'Es Kopi Susu Gula Aren', 'Coffee', 26000, 9500, 190, FALSE, TRUE)`) memakai `ON CONFLICT (sku) DO UPDATE SET price_idr = EXCLUDED.price_idr;`.",
                    ],
                    'starter_sql' => "INSERT INTO menu_items (id, sku, name, category, price_idr, cost_idr, calories, is_seasonal, is_available)\nVALUES (99, 'KN-CF-01', 'Es Kopi Susu Gula Aren', 'Coffee', 26000, 9500, 190, FALSE, TRUE)\nON CONFLICT ",
                    'reference_solution_sql' => "INSERT INTO menu_items (id, sku, name, category, price_idr, cost_idr, calories, is_seasonal, is_available) VALUES (99, 'KN-CF-01', 'Es Kopi Susu Gula Aren', 'Coffee', 26000, 9500, 190, FALSE, TRUE) ON CONFLICT (sku) DO UPDATE SET price_idr = EXCLUDED.price_idr;",
                    'check_type' => ExerciseCheckType::DmlState,
                    'verify_query_sql' => 'SELECT id, sku, name, price_idr FROM menu_items ORDER BY id;',
                    'order_sensitive' => true,
                    'hints_json' => [
                        'en' => [
                            'Conflict target is `(sku)` because `sku` has a `UNIQUE` constraint.',
                            'Use `EXCLUDED.price_idr` to read the new price from the attempted insert row.',
                            "Run `INSERT INTO menu_items (id, sku, name, category, price_idr, cost_idr, calories, is_seasonal, is_available) VALUES (99, 'KN-CF-01', 'Es Kopi Susu Gula Aren', 'Coffee', 26000, 9500, 190, FALSE, TRUE) ON CONFLICT (sku) DO UPDATE SET price_idr = EXCLUDED.price_idr;`",
                        ],
                        'id' => [
                            'Target konflik adalah `(sku)` karena `sku` memiliki aturan `UNIQUE`.',
                            'Gunakan `EXCLUDED.price_idr` untuk mengambil harga baru dari baris yang ingin dimasukkan.',
                            "Jalankan `INSERT INTO menu_items (id, sku, name, category, price_idr, cost_idr, calories, is_seasonal, is_available) VALUES (99, 'KN-CF-01', 'Es Kopi Susu Gula Aren', 'Coffee', 26000, 9500, 190, FALSE, TRUE) ON CONFLICT (sku) DO UPDATE SET price_idr = EXCLUDED.price_idr;`",
                        ],
                    ],
                    'xp_reward' => 50,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'What happens if you run `DELETE FROM customers;` without a `WHERE` clause?',
                        'id' => 'Apa yang terjadi jika kamu menjalankan `DELETE FROM customers;` tanpa `WHERE`?',
                    ],
                    'options_json' => [
                        'en' => ['Only the newest row is deleted', 'Every row in `customers` is deleted', 'Nothing changes', 'Only NULL rows are deleted'],
                        'id' => ['Hanya baris terbaru yang terhapus', 'Seluruh baris di tabel `customers` terhapus', 'Tidak ada yang berubah', 'Hanya baris NULL yang terhapus'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'Always test your `WHERE` filter with `SELECT` before running `UPDATE` or `DELETE`.',
                        'id' => 'Selalu uji kondisi `WHERE` dengan `SELECT` sebelum menjalankan `UPDATE` atau `DELETE`.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Inside `ON CONFLICT (sku) DO UPDATE SET price_idr = EXCLUDED.price_idr`, what does `EXCLUDED` refer to?',
                        'id' => 'Di dalam `ON CONFLICT (sku) DO UPDATE SET price_idr = EXCLUDED.price_idr`, apa yang dirujuk oleh `EXCLUDED`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'The incoming row values from the `INSERT` statement that collided with an existing row',
                            'Deleted rows from last week',
                            'Every row in `menu_items`',
                            'A syntax error',
                        ],
                        'id' => [
                            'Nilai baris baru dari perintah `INSERT` yang bertabrakan dengan baris yang sudah ada',
                            'Baris yang sudah dihapus minggu lalu',
                            'Seluruh baris di `menu_items`',
                            'Error sintaks',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`EXCLUDED` lets you access the proposed `INSERT` values when handling a conflict.',
                        'id' => '`EXCLUDED` menampung nilai usulan `INSERT` yang gagal masuk karena konflik unik.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'What does adding `RETURNING id, price_idr` at the end of an `UPDATE` do in PostgreSQL?',
                        'id' => 'Apa fungsi menambahkan `RETURNING id, price_idr` di akhir perintah `UPDATE` di PostgreSQL?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Immediately outputs the updated columns for every affected row without needing a separate `SELECT`',
                            'Reverts the update',
                            'Locks the table forever',
                            'Duplicates the row',
                        ],
                        'id' => [
                            'Langsung menampilkan kolom hasil perubahan untuk setiap baris terdampak tanpa perlu `SELECT` terpisah',
                            'Membatalkan perubahan',
                            'Mengunci tabel selamanya',
                            'Menduplikasi baris',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`RETURNING` is a signature PostgreSQL convenience for inspecting mutated rows in one round trip.',
                        'id' => '`RETURNING` adalah fitur andalan PostgreSQL untuk melihat hasil mutasi dalam satu eksekusi.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson47TransactionsAndReferentialActions(): array
    {
        return [
            'slug' => 'transactions-and-referential-actions',
            'order_index' => 7,
            'xp_reward' => 95,
            'dataset' => 'medika_clinic',
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Transactions (BEGIN, COMMIT, ROLLBACK)', 'url' => 'https://www.postgresql.org/docs/current/tutorial-transactions.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'ACID Transactions (BEGIN, COMMIT, ROLLBACK) & Foreign Key Rules',
                    'objectives_json' => [
                        'Wrap multi-step updates inside atomic BEGIN ... COMMIT blocks.',
                        'Undo partial mistakes safely using ROLLBACK.',
                        'Explain the four ACID properties and ON DELETE CASCADE vs RESTRICT.',
                    ],
                    'analogy_md' => "Suppose Medika Clinic moves 20 boxes of Paracetamol (`id = 1`) to Vitamin C (`id = 2`) inventory, or transfers Rp 500,000 between two bank accounts. If step 1 subtracts 20 boxes and the server crashes before step 2 adds them, 20 boxes vanish into thin air!\n\nA **Transaction (`BEGIN ... COMMIT`)** puts an unbreakable bubble around both steps: **all steps succeed together, or none happen at all (`ROLLBACK`)**. That \"all-or-nothing\" guarantee is the **Atomicity** in **ACID**.",
                    'technical_md' => "```sql\nBEGIN;\nUPDATE pharmacy_stock SET stock_qty = stock_qty - 20 WHERE id = 1;\nUPDATE pharmacy_stock SET stock_qty = stock_qty + 20 WHERE id = 2;\nCOMMIT;\n```\n\n| ACID Property | Meaning |\n| :--- | :--- |\n| **Atomicity** | All statements in the transaction succeed or all roll back |\n| **Consistency** | Every constraint (`CHECK (stock_qty >= 0)`, FKs) holds at `COMMIT` |\n| **Isolation** | Concurrent transactions do not corrupt each other's intermediate state |\n| **Durability** | Once `COMMIT` finishes, changes survive power loss |\n\nAnd for Foreign Keys: `ON DELETE RESTRICT` blocks deleting a parent with active children, whereas `ON DELETE CASCADE` deletes child rows automatically—use `CASCADE` carefully!",
                    'examples_json' => [
                        ['title' => 'Atomic pharmacy stock adjustment with BEGIN / COMMIT', 'sql' => "BEGIN;\nUPDATE pharmacy_stock SET stock_qty = stock_qty - 10 WHERE id = 1;\nUPDATE pharmacy_stock SET stock_qty = stock_qty + 10 WHERE id = 2;\nCOMMIT;\nSELECT id, medicine_code, stock_qty FROM pharmacy_stock WHERE id IN (1, 2) ORDER BY id;"],
                        ['title' => 'Safely test and ROLLBACK a mistake', 'sql' => "BEGIN;\nUPDATE pharmacy_stock SET stock_qty = 0 WHERE id = 1;\nROLLBACK;\nSELECT id, medicine_code, stock_qty FROM pharmacy_stock WHERE id = 1;"],
                        ['title' => 'Atomic appointment cancellation + zero billing', 'sql' => "BEGIN;\nUPDATE appointments SET status = 'cancelled', billed_idr = 0 WHERE id = 315;\nCOMMIT;\nSELECT id, status, billed_idr FROM appointments WHERE id = 315;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Running two coupled updates without BEGIN / COMMIT',
                            'wrong' => "UPDATE pharmacy_stock SET stock_qty = stock_qty - 20 WHERE id = 1;\nUPDATE pharmacy_stock SET stock_qty = stock_qty + 20 WHERE id = 2;",
                            'right' => "BEGIN;\nUPDATE pharmacy_stock SET stock_qty = stock_qty - 20 WHERE id = 1;\nUPDATE pharmacy_stock SET stock_qty = stock_qty + 20 WHERE id = 2;\nCOMMIT;",
                            'note' => 'Without an explicit `BEGIN ... COMMIT` transaction, each statement commits independently—leaving partial state if the second statement fails!',
                        ],
                        [
                            'title' => 'Deleting a parent doctor referenced by appointments',
                            'wrong' => 'DELETE FROM doctors WHERE id = 1;',
                            'right' => "BEGIN;\nUPDATE appointments SET status = 'cancelled' WHERE doctor_id = 1;\nCOMMIT;",
                            'note' => 'Active Foreign Key references block deleting `doctors.id = 1` to protect historical medical records.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Transaksi ACID (BEGIN, COMMIT, ROLLBACK) & Aturan Foreign Key',
                    'objectives_json' => [
                        'Membungkus beberapa perubahan berpasangan di dalam blok atomik BEGIN ... COMMIT.',
                        'Membatalkan kesalahan sementara secara aman memakai ROLLBACK.',
                        'Menjelaskan empat sifat ACID serta perbedaan ON DELETE CASCADE vs RESTRICT.',
                    ],
                    'analogy_md' => "Bayangkan Klinik Medika memindahkan 20 unit stok dari item #1 ke item #2, atau mentransfer Rp 500.000 antar rekening. Jika langkah 1 mengurangi stok dan listrik padam sebelum langkah 2 menambah stok, 20 unit hilang begitu saja!\n\n**Transaksi (`BEGIN ... COMMIT`)** membungkus kedua langkah menjadi satu paket utuh: **semuanya berhasil bersama, atau semuanya dibatalkan bersama (`ROLLBACK`)**. Jaminan \"semua-atau-tidak-sama-sekali\" inilah **Atomicity** dalam **ACID**.",
                    'technical_md' => "```sql\nBEGIN;\nUPDATE pharmacy_stock SET stock_qty = stock_qty - 20 WHERE id = 1;\nUPDATE pharmacy_stock SET stock_qty = stock_qty + 20 WHERE id = 2;\nCOMMIT;\n```\n\n| Sifat ACID | Makna |\n| :--- | :--- |\n| **Atomicity** | Semua perintah berhasil bersama atau dibatalkan seluruhnya |\n| **Consistency** | Seluruh constraint (`CHECK (stock_qty >= 0)`, FK) tetap terjaga saat `COMMIT` |\n| **Isolation** | Transaksi bersamaan tidak saling merusak kondisi tengah |\n| **Durability** | Setelah `COMMIT`, perubahan tersimpan permanen |\n\nUntuk Foreign Key: `ON DELETE RESTRICT` melarang penghapusan induk yang masih punya anak, sedangkan `ON DELETE CASCADE` ikut menghapus baris anak otomatis—gunakan dengan hati-hati!",
                    'examples_json' => [
                        ['title' => 'Penyesuaian stok farmasi atomik dengan BEGIN / COMMIT', 'sql' => "BEGIN;\nUPDATE pharmacy_stock SET stock_qty = stock_qty - 10 WHERE id = 1;\nUPDATE pharmacy_stock SET stock_qty = stock_qty + 10 WHERE id = 2;\nCOMMIT;\nSELECT id, medicine_code, stock_qty FROM pharmacy_stock WHERE id IN (1, 2) ORDER BY id;"],
                        ['title' => 'Uji perubahan lalu batalkan dengan ROLLBACK', 'sql' => "BEGIN;\nUPDATE pharmacy_stock SET stock_qty = 0 WHERE id = 1;\nROLLBACK;\nSELECT id, medicine_code, stock_qty FROM pharmacy_stock WHERE id = 1;"],
                        ['title' => 'Pembatalan janji temu atomik + nolkan tagihan', 'sql' => "BEGIN;\nUPDATE appointments SET status = 'cancelled', billed_idr = 0 WHERE id = 315;\nCOMMIT;\nSELECT id, status, billed_idr FROM appointments WHERE id = 315;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Menjalankan dua UPDATE berpasangan tanpa BEGIN / COMMIT',
                            'wrong' => "UPDATE pharmacy_stock SET stock_qty = stock_qty - 20 WHERE id = 1;\nUPDATE pharmacy_stock SET stock_qty = stock_qty + 20 WHERE id = 2;",
                            'right' => "BEGIN;\nUPDATE pharmacy_stock SET stock_qty = stock_qty - 20 WHERE id = 1;\nUPDATE pharmacy_stock SET stock_qty = stock_qty + 20 WHERE id = 2;\nCOMMIT;",
                            'note' => 'Tanpa `BEGIN ... COMMIT`, tiap perintah langsung tersimpan terpisah sehingga berisiko tidak seimbang jika perintah kedua gagal!',
                        ],
                        [
                            'title' => 'Menghapus dokter yang masih dirujuk oleh appointments',
                            'wrong' => 'DELETE FROM doctors WHERE id = 1;',
                            'right' => "BEGIN;\nUPDATE appointments SET status = 'cancelled' WHERE doctor_id = 1;\nCOMMIT;",
                            'note' => 'Referensi Foreign Key melindungi riwayat medis dengan menolak penghapusan dokter yang masih punya janji temu.',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => 'Task 1 (Guided): Wrap an atomic transfer inside `BEGIN; ... COMMIT;` that subtracts `20` from `stock_qty` on `pharmacy_stock` where `id = 1` and adds `20` to `stock_qty` where `id = 2`.',
                        'id' => 'Tugas 1 (Terbimbing): Bungkus transfer stok atomik di dalam `BEGIN; ... COMMIT;` yang mengurangi `20` dari `stock_qty` pada `pharmacy_stock` `id = 1` dan menambah `20` ke `stock_qty` `id = 2`.',
                    ],
                    'starter_sql' => "BEGIN;\nUPDATE pharmacy_stock SET stock_qty = stock_qty - 20 WHERE id = 1;\n\nCOMMIT;",
                    'reference_solution_sql' => 'BEGIN; UPDATE pharmacy_stock SET stock_qty = stock_qty - 20 WHERE id = 1; UPDATE pharmacy_stock SET stock_qty = stock_qty + 20 WHERE id = 2; COMMIT;',
                    'check_type' => ExerciseCheckType::DmlState,
                    'verify_query_sql' => 'SELECT id, medicine_code, stock_qty FROM pharmacy_stock WHERE id IN (1, 2) ORDER BY id;',
                    'order_sensitive' => true,
                    'hints_json' => [
                        'en' => [
                            'Add the second `UPDATE` for `id = 2` before `COMMIT;`.',
                            'Use `SET stock_qty = stock_qty + 20 WHERE id = 2;`.',
                            'Run `BEGIN; UPDATE pharmacy_stock SET stock_qty = stock_qty - 20 WHERE id = 1; UPDATE pharmacy_stock SET stock_qty = stock_qty + 20 WHERE id = 2; COMMIT;`',
                        ],
                        'id' => [
                            'Tambahkan `UPDATE` kedua untuk `id = 2` sebelum `COMMIT;`.',
                            'Tulis `SET stock_qty = stock_qty + 20 WHERE id = 2;`.',
                            'Jalankan `BEGIN; UPDATE pharmacy_stock SET stock_qty = stock_qty - 20 WHERE id = 1; UPDATE pharmacy_stock SET stock_qty = stock_qty + 20 WHERE id = 2; COMMIT;`',
                        ],
                    ],
                    'xp_reward' => 45,
                ],
                [
                    'prompt' => [
                        'en' => "Task 2 (Applied): Inside a transaction (`BEGIN; ... COMMIT;`), cancel appointment `id = 315` in `appointments` by setting `status = 'cancelled'` and `billed_idr = 0`.",
                        'id' => "Tugas 2 (Terapan): Di dalam transaksi (`BEGIN; ... COMMIT;`), batalkan janji temu `id = 315` di `appointments` dengan mengatur `status = 'cancelled'` dan `billed_idr = 0`.",
                    ],
                    'starter_sql' => "BEGIN;\n\nCOMMIT;",
                    'reference_solution_sql' => "BEGIN; UPDATE appointments SET status = 'cancelled', billed_idr = 0 WHERE id = 315; COMMIT;",
                    'check_type' => ExerciseCheckType::DmlState,
                    'verify_query_sql' => 'SELECT id, status, billed_idr FROM appointments WHERE id = 315;',
                    'hints_json' => [
                        'en' => [
                            'Write `UPDATE appointments SET status = \'cancelled\', billed_idr = 0 WHERE id = 315;` inside `BEGIN; ... COMMIT;`.',
                            'Separate `SET` fields with a comma.',
                            "Run `BEGIN; UPDATE appointments SET status = 'cancelled', billed_idr = 0 WHERE id = 315; COMMIT;`",
                        ],
                        'id' => [
                            'Tulis `UPDATE appointments SET status = \'cancelled\', billed_idr = 0 WHERE id = 315;` di antara `BEGIN;` dan `COMMIT;`.',
                            'Pisahkan kolom pada `SET` dengan koma.',
                            "Jalankan `BEGIN; UPDATE appointments SET status = 'cancelled', billed_idr = 0 WHERE id = 315; COMMIT;`",
                        ],
                    ],
                    'xp_reward' => 50,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'Which ACID property guarantees that a multi-step transaction either completes 100% or rolls back cleanly with 0 partial changes?',
                        'id' => 'Sifat ACID mana yang menjamin transaksi multi-langkah berhasil 100% atau dibatalkan penuh tanpa sisa perubahan setengah jalan?',
                    ],
                    'options_json' => [
                        'en' => ['Atomicity', 'Latency', 'Pagination', 'Normalization'],
                        'id' => ['Atomicity', 'Latency', 'Pagination', 'Normalization'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Atomicity ensures transactions are indivisible all-or-nothing units.',
                        'id' => 'Atomicity memastikan transaksi bersifat bulat (berhasil semua atau batal semua).',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'What does executing `ROLLBACK;` inside an open transaction do?',
                        'id' => 'Apa fungsi menjalankan `ROLLBACK;` di dalam transaksi yang masih terbuka?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Reverts every uncommitted change made since `BEGIN`',
                            'Saves changes permanently',
                            'Deletes the entire table',
                            'Skips `WHERE` filters',
                        ],
                        'id' => [
                            'Membatalkan seluruh perubahan sejak `BEGIN` yang belum di-COMMIT',
                            'Menyimpan perubahan secara permanen',
                            'Menghapus seluruh tabel',
                            'Melewati filter `WHERE`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`ROLLBACK` discards pending changes safely and restores pre-transaction state.',
                        'id' => '`ROLLBACK` membatalkan perubahan sementara dan mengembalikan keadaan sebelum transaksi dimulai.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why does deleting a doctor with existing `appointments` fail by default?',
                        'id' => 'Mengapa menghapus dokter yang masih memiliki `appointments` ditolak secara default?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Foreign Key referential integrity prevents orphan appointment rows',
                            '`DELETE` cannot filter by `id`',
                            'Transactions forbid `DELETE`',
                            'Because `doctors` has no Primary Key',
                        ],
                        'id' => [
                            'Integritas referensial Foreign Key mencegah baris janji temu menjadi yatim/rusak',
                            '`DELETE` tidak bisa memakai `id`',
                            'Transaksi melarang `DELETE`',
                            'Karena `doctors` tidak punya Primary Key',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'By default, Foreign Keys restrict parent deletion while referencing child records exist.',
                        'id' => 'Secara bawaan, Foreign Key menolak penghapusan baris induk selama masih dirujuk oleh tabel anak.',
                    ],
                ],
            ],
        ];
    }
}
