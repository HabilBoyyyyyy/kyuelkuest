<?php

declare(strict_types=1);

namespace Database\Seeders\Levels;

use App\Enums\ExerciseCheckType;

class Level1FundamentalsCurriculum
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function modules(): array
    {
        return [
            [
                'slug' => 'intro-to-tables',
                'order_index' => 1,
                'title' => [
                    'en' => 'Relational Thinking & Table Anatomy',
                    'id' => 'Berpikir Relasional & Anatomi Tabel',
                ],
                'description' => [
                    'en' => 'Understand why relational databases outperform spreadsheets, how tables organize entities, and how PostgreSQL enforces strict data types.',
                    'id' => 'Pahami mengapa basis data relasional mengungguli spreadsheet, cara tabel menata entitas, dan ketatnya tipe data PostgreSQL.',
                ],
                'lessons' => [
                    self::lesson11WhatIsADatabase(),
                    self::lesson12TablesRowsColumnsAndTypes(),
                ],
            ],
            [
                'slug' => 'data-integrity-and-constraints',
                'order_index' => 2,
                'title' => [
                    'en' => 'NULL, Constraints & Hands-On DDL',
                    'id' => 'NULL, Constraint & Praktik DDL',
                ],
                'description' => [
                    'en' => 'Read schema guardrails, distinguish NULL from zero or blank text, and build your own validated tables using CREATE TABLE.',
                    'id' => 'Baca aturan pengaman skema, bedakan NULL dari angka nol atau teks kosong, dan bangun tabel tervalidasi dengan CREATE TABLE.',
                ],
                'lessons' => [
                    self::lesson13ReadingSchemasAndNull(),
                    self::lesson14CreatingTablesWithDdl(),
                ],
            ],
            [
                'slug' => 'keys-and-relationships',
                'order_index' => 3,
                'title' => [
                    'en' => 'Keys & Relational Modeling',
                    'id' => 'Kunci & Pemodelan Relasional',
                ],
                'description' => [
                    'en' => 'Connect tables safely with Primary Keys and Foreign Keys, and model 1:1, 1:N, and M:N relationships using clean junction tables.',
                    'id' => 'Hubungkan tabel secara aman memakai Primary Key dan Foreign Key, serta modelkan relasi 1:1, 1:N, dan M:N dengan tabel penghubung.',
                ],
                'lessons' => [
                    self::lesson15PrimaryAndForeignKeys(),
                    self::lesson16TableRelationships(),
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson11WhatIsADatabase(): array
    {
        return [
            'slug' => 'what-is-a-database',
            'order_index' => 1,
            'xp_reward' => 50,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Architectural Fundamentals', 'url' => 'https://www.postgresql.org/docs/current/tutorial-arch.html'],
                ['label' => 'PostgreSQL Docs: Concepts', 'url' => 'https://www.postgresql.org/docs/current/tutorial-concepts.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'What Is Data & Why Databases Beat Spreadsheets',
                    'objectives_json' => [
                        'Explain three concrete limits of spreadsheets for growing multi-user applications.',
                        'Contrast declarative SQL querying with imperative for-loop programming.',
                        'Inspect tables inside the Campus Digital Library using SELECT * FROM ...;',
                    ],
                    'analogy_md' => "Imagine running a university library on a shared spreadsheet. At 20 students, it feels effortless. At 5,000 students, two librarians overwrite the same cell at once, someone accidentally types `\"three\"` instead of `3` in the stock column, and student emails get copied into dozens of borrowing tabs. Fix one typo and ten tabs go stale.\n\nA **Relational Database Management System (RDBMS)** such as **PostgreSQL** solves this by giving every real-world concept its own structured table—`students`, `authors`, `books`, `loans`—and acting as an uncompromising referee. Every rule stays enforced even when hundreds of users read and write simultaneously.",
                    'technical_md' => "To ask PostgreSQL questions, you write **SQL** (*Structured Query Language*). Unlike Python or JavaScript where you write explicit `for` loops to scan arrays, SQL is **declarative**: you describe the exact shape of the answer you want, and PostgreSQL's query planner decides the fastest way to read it from disk or memory.\n\n```sql\nSELECT * FROM students;\n```\n\n| Keyword / Symbol | Role in the Statement |\n| :--- | :--- |\n| `SELECT` | Declares which columns should appear in the output table |\n| `*` | Wildcard shorthand meaning \"every column defined in the table\" |\n| `FROM students` | Names the source table holding the records |\n| `;` | Terminates the SQL statement so multiple statements stay separate |\n\n**Dialect Note:** Basic `SELECT * FROM table_name;` works identically across PostgreSQL, MySQL, SQLite, and SQL Server. Always inspect the **Schema** tab first so you spell plural table names (`books`, not `book`) accurately.",
                    'examples_json' => [
                        ['title' => 'Inspect all registered students', 'sql' => 'SELECT * FROM students;'],
                        ['title' => 'Inspect all authors in the catalog', 'sql' => 'SELECT * FROM authors;'],
                        ['title' => 'Inspect all borrowing records', 'sql' => 'SELECT * FROM loans;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Using singular instead of exact plural table name',
                            'wrong' => 'SELECT * FROM book;',
                            'right' => 'SELECT * FROM books;',
                            'note' => 'PostgreSQL looks up table names literally; the table in our schema is plural (`books`).',
                        ],
                        [
                            'title' => 'Omitting the FROM keyword',
                            'wrong' => 'SELECT * books;',
                            'right' => 'SELECT * FROM books;',
                            'note' => 'Without `FROM`, PostgreSQL does not know which table contains the requested columns.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Apa Itu Data & Mengapa Basis Data Mengungguli Spreadsheet',
                    'objectives_json' => [
                        'Menjelaskan tiga keterbatasan utama spreadsheet untuk aplikasi multi-pengguna yang terus berkembang.',
                        'Membedakan cara kerja SQL yang deklaratif dengan perulangan imperatif.',
                        'Memeriksa isi tabel Perpustakaan Kampus memakai SELECT * FROM ...;',
                    ],
                    'analogy_md' => "Bayangkan mengelola perpustakaan universitas hanya dengan satu file spreadsheet bersama. Untuk 20 mahasiswa, rasanya mudah. Namun saat mencapai 5.000 mahasiswa, dua petugas bisa menimpa sel yang sama secara bersamaan, seseorang mengetik `\"tiga\"` di kolom stok angka, dan email mahasiswa disalin ke puluhan tab peminjaman hingga tidak sinkron.\n\n**Relational Database Management System (RDBMS)** seperti **PostgreSQL** mengatasi masalah ini dengan memisahkan setiap entitas ke tabelnya masing-masing—`students`, `authors`, `books`, `loans`—dan menjaganya dengan aturan ketat meski diakses ratusan pengguna serentak.",
                    'technical_md' => "Untuk bertanya ke PostgreSQL, kamu memakai **SQL** (*Structured Query Language*). Berbeda dari Python atau JavaScript yang mengharuskanmu menulis perulangan `for` langkah demi langkah, SQL bersifat **deklaratif**: kamu cukup mendeskripsikan hasil yang diinginkan, lalu query planner PostgreSQL memilih jalur tercepatnya.\n\n```sql\nSELECT * FROM students;\n```\n\n| Kata Kunci / Simbol | Peran di Dalam Perintah |\n| :--- | :--- |\n| `SELECT` | Menentukan kolom apa saja yang ingin ditampilkan |\n| `*` | Simbol wildcard yang berarti \"semua kolom pada tabel\" |\n| `FROM students` | Menunjuk tabel sumber data |\n| `;` | Menutup pernyataan SQL agar terpisah rapi |\n\n**Catatan Dialek:** Perintah dasar `SELECT * FROM nama_tabel;` bekerja sama persis di PostgreSQL, MySQL, SQLite, dan SQL Server. Selalu cek tab **Skema** agar ejaan nama tabel (`books`, bukan `book`) tepat.",
                    'examples_json' => [
                        ['title' => 'Lihat seluruh mahasiswa terdaftar', 'sql' => 'SELECT * FROM students;'],
                        ['title' => 'Lihat seluruh penulis di katalog', 'sql' => 'SELECT * FROM authors;'],
                        ['title' => 'Lihat seluruh catatan peminjaman', 'sql' => 'SELECT * FROM loans;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Nama tabel kurang huruf s',
                            'wrong' => 'SELECT * FROM book;',
                            'right' => 'SELECT * FROM books;',
                            'note' => 'PostgreSQL memeriksa nama tabel secara persis; di skema kita namanya `books`.',
                        ],
                        [
                            'title' => 'Lupa menulis kata kunci FROM',
                            'wrong' => 'SELECT * books;',
                            'right' => 'SELECT * FROM books;',
                            'note' => 'Tanpa `FROM`, PostgreSQL tidak tahu tabel mana yang harus dibaca.',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => 'Retrieve every column and row from the `books` table.',
                        'id' => 'Tampilkan seluruh kolom dan baris dari tabel `books`.',
                    ],
                    'starter_sql' => "-- Write your query below\nSELECT ",
                    'reference_solution_sql' => 'SELECT * FROM books;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'hints_json' => [
                        'en' => [
                            'Use `*` right after `SELECT` to include all columns.',
                            'Follow the structure: `SELECT * FROM table_name;`',
                            'Type and run `SELECT * FROM books;`',
                        ],
                        'id' => [
                            'Gunakan `*` tepat setelah `SELECT` untuk memilih semua kolom.',
                            'Ikuti pola: `SELECT * FROM nama_tabel;`',
                            'Jalankan `SELECT * FROM books;`',
                        ],
                    ],
                    'xp_reward' => 50,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'Why is SQL classified as a declarative language?',
                        'id' => 'Mengapa SQL digolongkan sebagai bahasa deklaratif?',
                    ],
                    'options_json' => [
                        'en' => [
                            'You write manual nested loops for every table',
                            'You state what result you want, and the engine chooses how to execute it',
                            'It only formats HTML tables',
                            'It requires clicking cells in a spreadsheet',
                        ],
                        'id' => [
                            'Kamu menulis perulangan manual untuk tiap tabel',
                            'Kamu menyatakan hasil yang dicari, dan mesin menentukan cara eksekusinya',
                            'Hanya dipakai untuk mengatur tampilan tabel HTML',
                            'Harus mengklik sel seperti di spreadsheet',
                        ],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'Declarative SQL focuses on the desired output set while PostgreSQL’s planner optimizes disk/memory scans.',
                        'id' => 'SQL deklaratif berfokus pada hasil akhir yang diinginkan sementara planner PostgreSQL mengoptimalkan eksekusinya.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Which capability makes an RDBMS dramatically safer than a shared spreadsheet for multi-user teams?',
                        'id' => 'Kemampuan apa yang membuat RDBMS jauh lebih aman dibanding spreadsheet bersama untuk tim?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Strict schemas, data types, and safe concurrent access across normalized tables',
                            'Automatic rainbow cell coloring',
                            'Storing all tables inside one unvalidated text file',
                            'Allowing any text inside number columns',
                        ],
                        'id' => [
                            'Skema ketat, tipe data tervalidasi, dan akses bersamaan yang aman antar tabel',
                            'Pewarnaan sel otomatis',
                            'Menyimpan seluruh data dalam satu file teks bebas',
                            'Mengizinkan huruf bebas di kolom angka',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'RDBMS engines validate types, enforce constraints, and handle concurrent writes cleanly.',
                        'id' => 'RDBMS memvalidasi tipe, menegakkan aturan integritas, dan mengatur penulisan bersamaan secara aman.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'What does the `*` symbol mean in `SELECT * FROM books;`?',
                        'id' => 'Apa arti simbol `*` dalam `SELECT * FROM books;`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Select only the first row',
                            'Select every column defined in the books table',
                            'Multiply all numeric columns',
                            'Delete duplicate titles',
                        ],
                        'id' => [
                            'Hanya mengambil baris pertama',
                            'Mengambil seluruh kolom yang ada di tabel books',
                            'Mengalikan seluruh kolom angka',
                            'Menghapus judul duplikat',
                        ],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'The asterisk (`*`) expands to all columns in the `FROM` table.',
                        'id' => 'Tanda bintang (`*`) berarti seluruh kolom dari tabel pada klausa `FROM`.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson12TablesRowsColumnsAndTypes(): array
    {
        return [
            'slug' => 'tables-rows-columns-and-data-types',
            'order_index' => 2,
            'xp_reward' => 55,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Data Types', 'url' => 'https://www.postgresql.org/docs/current/datatype.html'],
                ['label' => 'PostgreSQL Docs: SELECT Lists', 'url' => 'https://www.postgresql.org/docs/current/queries-select-lists.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Tables, Rows, Columns & PostgreSQL Data Types',
                    'objectives_json' => [
                        'Distinguish tables (relations), rows (tuples/records), and columns (attributes).',
                        'Choose between INT, NUMERIC(p,s), VARCHAR/TEXT, DATE, and BOOLEAN.',
                        'Project only the specific columns a feature needs instead of SELECT *.',
                    ],
                    'analogy_md' => "Think of a **table** as a disciplined student directory. Each **row** is one complete record—for instance, student #1 Maya Pratama—and each **column** is a fixed attribute like `major` or `gpa`. If a row is missing its `gpa`, the shape of the table still stays identical for every row.\n\n**Data types** act like custom-fitted trays inside a toolbox: a wrench slot rejects a hammer, and a `NUMERIC(3,2)` GPA column rejects `\"excellent\"` before corrupted data ever enters your analytics pipeline.",
                    'technical_md' => "In PostgreSQL, every column declares an explicit static **data type** when the table is created:\n\n| PostgreSQL Type | What It Stores | Example in `campus_library` |\n| :--- | :--- | :--- |\n| `INT` | Exact whole numbers | `enrollment_year` (`2024`), `available_copies` (`3`) |\n| `NUMERIC(3,2)` | Exact fixed-point decimals (no float rounding bugs) | `gpa` (`3.82`) |\n| `VARCHAR(n)` / `TEXT` | Character strings (bounded or unbounded) | `name`, `major`, `advisor_note` |\n| `DATE` | Calendar date (`YYYY-MM-DD`) | `loan_date` (`'2026-10-01'`) |\n| `BOOLEAN` | Strict truth value (`TRUE` / `FALSE`) | `is_active`, `returned` |\n\nIn production code, list exact columns rather than `SELECT *` so queries transfer less data and stay resilient if new columns are added later:\n\n```sql\nSELECT name, major, gpa, is_active\nFROM students;\n```\n\n**Dialect Note:** PostgreSQL uses native `BOOLEAN` (`TRUE`/`FALSE`), whereas MySQL maps `BOOL` to `TINYINT(1)` and SQLite stores `1`/`0`.",
                    'examples_json' => [
                        ['title' => 'Project student academic summary columns', 'sql' => 'SELECT name, major, gpa, is_active FROM students;'],
                        ['title' => 'Inspect book categories and publication years', 'sql' => 'SELECT title, category, published_year, available_copies FROM books;'],
                        ['title' => 'Inspect loan dates and fines', 'sql' => 'SELECT id, loan_date, due_date, fine_idr FROM loans;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Forgetting commas between selected columns',
                            'wrong' => 'SELECT title author FROM books;',
                            'right' => 'SELECT title, author FROM books;',
                            'note' => 'Without a comma, SQL treats `author` as an alias for `title` and only returns one column!',
                        ],
                        [
                            'title' => 'Wrapping column names in single quotes',
                            'wrong' => "SELECT 'title', 'category' FROM books;",
                            'right' => 'SELECT title, category FROM books;',
                            'note' => 'Single quotes create literal text strings instead of reading column values.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Tabel, Baris, Kolom & Tipe Data PostgreSQL',
                    'objectives_json' => [
                        'Membedakan tabel (relasi), baris (record), dan kolom (atribut).',
                        'Memilih antara INT, NUMERIC(p,s), VARCHAR/TEXT, DATE, dan BOOLEAN.',
                        'Memilih kolom spesifik yang dibutuhkan daripada selalu memakai SELECT *.',
                    ],
                    'analogy_md' => "Bayangkan sebuah **tabel** seperti buku direktori mahasiswa yang rapi. Setiap **baris** mewakili satu entitas utuh—misalnya mahasiswa #1 Maya Pratama—sedangkan setiap **kolom** menyimpan satu atribut seperti `major` atau `gpa`.\n\n**Tipe data** bekerja seperti sekat khusus di kotak perkakas: lubang kunci pas menolak palu, dan kolom `NUMERIC(3,2)` untuk IPK menolak teks `\"bagus\"` sebelum data kotor merusak laporan.",
                    'technical_md' => "Di PostgreSQL, setiap kolom memiliki **tipe data** statis yang ditetapkan saat tabel dibuat:\n\n| Tipe PostgreSQL | Isi yang Disimpan | Contoh di `campus_library` |\n| :--- | :--- | :--- |\n| `INT` | Bilangan bulat | `enrollment_year` (`2024`), `available_copies` (`3`) |\n| `NUMERIC(3,2)` | Desimal presisi pasti (aman untuk nilai/uang) | `gpa` (`3.82`) |\n| `VARCHAR(n)` / `TEXT` | Teks karakter | `name`, `major`, `advisor_note` |\n| `DATE` | Tanggal kalender (`YYYY-MM-DD`) | `loan_date` (`'2026-10-01'`) |\n| `BOOLEAN` | Nilai kebenaran (`TRUE` / `FALSE`) | `is_active`, `returned` |\n\nDi aplikasi nyata, sebutkan kolom spesifik alih-alih `SELECT *` agar pembacaan lebih ringan dan aman:\n\n```sql\nSELECT name, major, gpa, is_active\nFROM students;\n```\n\n**Catatan Dialek:** PostgreSQL mendukung `BOOLEAN` asli (`TRUE`/`FALSE`), sedangkan MySQL memakai `TINYINT(1)` dan SQLite menyimpan `1`/`0`.",
                    'examples_json' => [
                        ['title' => 'Ambil ringkasan akademik mahasiswa', 'sql' => 'SELECT name, major, gpa, is_active FROM students;'],
                        ['title' => 'Lihat kategori, tahun terbit, dan stok buku', 'sql' => 'SELECT title, category, published_year, available_copies FROM books;'],
                        ['title' => 'Lihat tanggal pinjam, jatuh tempo, dan denda', 'sql' => 'SELECT id, loan_date, due_date, fine_idr FROM loans;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Lupa koma pemisah antar kolom',
                            'wrong' => 'SELECT title author FROM books;',
                            'right' => 'SELECT title, author FROM books;',
                            'note' => 'Tanpa koma, PostgreSQL mengira `author` adalah alias untuk `title` dan hanya mengembalikan 1 kolom!',
                        ],
                        [
                            'title' => 'Membungkus nama kolom dengan kutip tunggal',
                            'wrong' => "SELECT 'title', 'category' FROM books;",
                            'right' => 'SELECT title, category FROM books;',
                            'note' => 'Kutip tunggal menghasilkan teks literal, bukan mengambil data dari kolom tabel.',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => 'Task 1 (Guided): Select only `title`, `category`, `published_year`, and `available_copies` from the `books` table.',
                        'id' => 'Tugas 1 (Terbimbing): Pilih hanya kolom `title`, `category`, `published_year`, dan `available_copies` dari tabel `books`.',
                    ],
                    'starter_sql' => "SELECT title, \nFROM books;",
                    'reference_solution_sql' => 'SELECT title, category, published_year, available_copies FROM books;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'hints_json' => [
                        'en' => [
                            'Check the `books` table in the Schema tab to confirm exact column spelling.',
                            'List all four columns separated by commas before `FROM books;`.',
                            'Run `SELECT title, category, published_year, available_copies FROM books;`',
                        ],
                        'id' => [
                            'Cek tabel `books` di tab Skema untuk memastikan ejaan kolom.',
                            'Pisahkan keempat kolom dengan koma sebelum `FROM books;`.',
                            'Jalankan `SELECT title, category, published_year, available_copies FROM books;`',
                        ],
                    ],
                    'xp_reward' => 30,
                ],
                [
                    'prompt' => [
                        'en' => 'Task 2 (Applied): From `students`, select `name`, `major`, `gpa`, and `is_active` so the Dean can review active student standings.',
                        'id' => 'Tugas 2 (Terapan): Dari `students`, pilih `name`, `major`, `gpa`, dan `is_active` untuk meninjau status akademik mahasiswa.',
                    ],
                    'starter_sql' => "SELECT \nFROM students;",
                    'reference_solution_sql' => 'SELECT name, major, gpa, is_active FROM students;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'hints_json' => [
                        'en' => [
                            'Target the `students` table.',
                            'Select the four columns: `name`, `major`, `gpa`, and `is_active`.',
                            'Run `SELECT name, major, gpa, is_active FROM students;`',
                        ],
                        'id' => [
                            'Gunakan tabel `students`.',
                            'Pilih empat kolom: `name`, `major`, `gpa`, dan `is_active`.',
                            'Jalankan `SELECT name, major, gpa, is_active FROM students;`',
                        ],
                    ],
                    'xp_reward' => 35,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'What happens when you execute `SELECT title author FROM books;` without a comma?',
                        'id' => 'Apa yang terjadi jika menjalankan `SELECT title author FROM books;` tanpa tanda koma?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Both `title` and `author` columns are returned',
                            'Only `title` is returned, renamed with the alias `author`',
                            'PostgreSQL deletes the `author` column',
                            'Rows are sorted alphabetically by `author`',
                        ],
                        'id' => [
                            'Kedua kolom `title` dan `author` ditampilkan',
                            'Hanya kolom `title` yang tampil, diberi nama alias `author`',
                            'PostgreSQL menghapus kolom `author`',
                            'Baris diurutkan menurut `author`',
                        ],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'A space between two identifiers in `SELECT` defines an implicit column alias.',
                        'id' => 'Spasi di antara dua pengenal pada `SELECT` dibaca SQL sebagai alias kolom.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why should exact `NUMERIC(3,2)` be chosen over approximate `FLOAT` for GPA or currency columns?',
                        'id' => 'Mengapa tipe `NUMERIC(3,2)` lebih tepat daripada `FLOAT` untuk nilai IPK atau nominal uang?',
                    ],
                    'options_json' => [
                        'en' => [
                            '`NUMERIC` stores exact decimal digits without binary floating-point rounding drift',
                            '`FLOAT` cannot store numbers larger than 10',
                            '`NUMERIC` turns numbers into text strings',
                            '`FLOAT` is not supported in PostgreSQL',
                        ],
                        'id' => [
                            '`NUMERIC` menyimpan desimal secara presisi tanpa pembulatan biner',
                            '`FLOAT` tidak bisa menyimpan angka di atas 10',
                            '`NUMERIC` mengubah angka menjadi teks',
                            '`FLOAT` tidak tersedia di PostgreSQL',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Fixed-point `NUMERIC` avoids subtle binary float inaccuracies like `0.1 + 0.2 = 0.30000000000000004`.',
                        'id' => '`NUMERIC` menghindari galat pembulatan floating-point biner seperti `0.1 + 0.2`.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Which SQL output do you get from `SELECT \'name\' FROM students;`?',
                        'id' => 'Hasil apa yang muncul dari `SELECT \'name\' FROM students;`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Every student’s real name',
                            'The literal word `name` repeated once per row',
                            'Only NULL values',
                            'The table schema',
                        ],
                        'id' => [
                            'Nama asli setiap mahasiswa',
                            'Teks literal `name` berulang sebanyak jumlah baris',
                            'Hanya nilai NULL',
                            'Struktur skema tabel',
                        ],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'Single quotes always denote string literals in SQL, not column names.',
                        'id' => 'Tanda kutip tunggal selalu berarti teks literal di SQL, bukan referensi kolom.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson13ReadingSchemasAndNull(): array
    {
        return [
            'slug' => 'reading-schemas-and-constraints',
            'order_index' => 3,
            'xp_reward' => 60,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Constraints', 'url' => 'https://www.postgresql.org/docs/current/ddl-constraints.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Schemas, Guardrail Constraints & The Meaning of NULL',
                    'objectives_json' => [
                        'Interpret NOT NULL, UNIQUE, CHECK, and DEFAULT constraints in a table definition.',
                        'Explain why NULL represents missing/unknown state—not 0 or an empty string.',
                        'Inspect nullable and constrained columns in query outputs.',
                    ],
                    'analogy_md' => "Think of **constraints** as automated bouncers standing at the database entrance. `NOT NULL` refuses blank student names, `UNIQUE` stops two accounts from claiming the same email or ISBN, and `CHECK (available_copies >= 0)` makes negative book inventory physically impossible.\n\nMeanwhile, **`NULL`** is one of the most misunderstood ideas in databases. `NULL` does **not** mean `0` and does **not** mean an empty string `''`. If a student has `advisor_note = NULL`, it simply means *\"no advisor note has been recorded yet.\"* Treating `NULL` as `0` in math or filtering can silently corrupt business reports.",
                    'technical_md' => "Here is how the four everyday column constraints protect `campus_library`:\n\n| Constraint | Guarantee | Example in `campus_library` |\n| :--- | :--- | :--- |\n| `NOT NULL` | Rejects missing values on insert/update | `students.name`, `books.title` |\n| `UNIQUE` | Blocks duplicate non-NULL values | `students.email`, `books.isbn` |\n| `CHECK (...)` | Enforces domain rules | `gpa >= 0.00 AND gpa <= 4.00`, `available_copies >= 0` |\n| `DEFAULT` | Supplies a fallback if omitted | `is_active DEFAULT TRUE`, `fine_idr DEFAULT 0` |\n\nInspect nullable columns like `advisor_note` directly:\n\n```sql\nSELECT id, name, advisor_note\nFROM students;\n```\n\nNotice how our playground highlights `NULL` with a distinct badge so you never mistake it for the text `'NULL'`!",
                    'examples_json' => [
                        ['title' => 'Inspect nullable advisor_note values', 'sql' => 'SELECT id, name, is_active, advisor_note FROM students;'],
                        ['title' => 'Inspect unique ISBNs and stock counts', 'sql' => 'SELECT id, isbn, title, available_copies FROM books;'],
                        ['title' => 'Inspect default fine_idr values on loans', 'sql' => 'SELECT id, student_id, returned, fine_idr FROM loans;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Testing NULL with = NULL instead of IS NULL',
                            'wrong' => 'SELECT name, advisor_note FROM students WHERE advisor_note = NULL;',
                            'right' => 'SELECT name, advisor_note FROM students WHERE advisor_note IS NULL;',
                            'note' => 'Comparing anything to `NULL` with `=` evaluates to `UNKNOWN`, returning zero rows! Use `IS NULL`.',
                        ],
                        [
                            'title' => 'Checking for empty string instead of NULL',
                            'wrong' => "SELECT name FROM students WHERE advisor_note = '';",
                            'right' => 'SELECT name FROM students WHERE advisor_note IS NULL;',
                            'note' => 'Absent database values are stored as `NULL`, not as empty strings `""`.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Skema, Constraint Pengaman & Makna NULL Sebenarnya',
                    'objectives_json' => [
                        'Membaca aturan NOT NULL, UNIQUE, CHECK, dan DEFAULT pada definisi tabel.',
                        'Menjelaskan mengapa NULL berarti data tidak diketahui/belum ada—bukan 0 atau teks kosong.',
                        'Memeriksa kolom yang boleh bernilai NULL dan kolom dengan constraint di hasil kueri.',
                    ],
                    'analogy_md' => "Bayangkan **constraint** sebagai penjaga pintu otomatis di gerbang basis data. `NOT NULL` menolak nama mahasiswa kosong, `UNIQUE` mencegah dua orang memakai email atau ISBN yang sama, dan `CHECK (available_copies >= 0)` mencegah stok buku bernilai minus.\n\nSementara itu, **`NULL`** sering disalahpahami pemula. `NULL` **bukan** angka `0` dan **bukan** teks kosong `''`. Saat `advisor_note` bernilai `NULL`, artinya *\"memang belum ada catatan pembimbing.\"* Menganggap `NULL` sama dengan nol bisa merusak perhitungan rata-rata dan laporan.",
                    'technical_md' => "Berikut empat constraint harian yang menjaga kualitas data `campus_library`:\n\n| Constraint | Jaminan | Contoh di `campus_library` |\n| :--- | :--- | :--- |\n| `NOT NULL` | Menolak nilai kosong saat input/ubah | `students.name`, `books.title` |\n| `UNIQUE` | Mencegah nilai duplikat | `students.email`, `books.isbn` |\n| `CHECK (...)` | Memvalidasi aturan logika bisnis | `gpa >= 0.00 AND gpa <= 4.00`, `available_copies >= 0` |\n| `DEFAULT` | Nilai bawaan jika kolom tidak diisi | `is_active DEFAULT TRUE`, `fine_idr DEFAULT 0` |\n\nPeriksa kolom nullable seperti `advisor_note`:\n\n```sql\nSELECT id, name, advisor_note\nFROM students;\n```\n\nPlayground memberi lencana khusus pada `NULL` agar kamu langsung membedakannya dari teks biasa `'NULL'`.",
                    'examples_json' => [
                        ['title' => 'Lihat catatan pembimbing (sebagian NULL)', 'sql' => 'SELECT id, name, is_active, advisor_note FROM students;'],
                        ['title' => 'Lihat ISBN unik dan stok buku', 'sql' => 'SELECT id, isbn, title, available_copies FROM books;'],
                        ['title' => 'Lihat status kembali dan nilai default denda', 'sql' => 'SELECT id, student_id, returned, fine_idr FROM loans;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Memakai = NULL alih-alih IS NULL',
                            'wrong' => 'SELECT name, advisor_note FROM students WHERE advisor_note = NULL;',
                            'right' => 'SELECT name, advisor_note FROM students WHERE advisor_note IS NULL;',
                            'note' => 'Membandingkan apa pun dengan `= NULL` menghasilkan `UNKNOWN` sehingga mengembalikan 0 baris!',
                        ],
                        [
                            'title' => 'Menyamakan NULL dengan teks kosong',
                            'wrong' => "SELECT name FROM students WHERE advisor_note = '';",
                            'right' => 'SELECT name FROM students WHERE advisor_note IS NULL;',
                            'note' => 'Nilai yang belum tersedia disimpan sebagai `NULL`, bukan string kosong `""`.',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => 'Task 1 (Guided): Select `name`, `email`, and `advisor_note` from `students` to inspect unique emails alongside nullable advisor notes.',
                        'id' => 'Tugas 1 (Terbimbing): Pilih `name`, `email`, dan `advisor_note` dari `students` untuk memeriksa email unik serta kolom catatan yang boleh NULL.',
                    ],
                    'starter_sql' => "SELECT name, \nFROM students;",
                    'reference_solution_sql' => 'SELECT name, email, advisor_note FROM students;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'hints_json' => [
                        'en' => [
                            'Check the column names in `students` via the Schema tab.',
                            'Include `name`, `email`, and `advisor_note` separated by commas.',
                            'Run `SELECT name, email, advisor_note FROM students;`',
                        ],
                        'id' => [
                            'Cek nama kolom di tabel `students` pada tab Skema.',
                            'Tulis `name`, `email`, dan `advisor_note` dipisah koma.',
                            'Jalankan `SELECT name, email, advisor_note FROM students;`',
                        ],
                    ],
                    'xp_reward' => 30,
                ],
                [
                    'prompt' => [
                        'en' => 'Task 2 (Applied): Select `isbn`, `title`, and `available_copies` from `books` to audit the catalog constraints.',
                        'id' => 'Tugas 2 (Terapan): Pilih `isbn`, `title`, dan `available_copies` dari `books` untuk memeriksa stok dan ISBN unik katalog.',
                    ],
                    'starter_sql' => "SELECT \nFROM books;",
                    'reference_solution_sql' => 'SELECT isbn, title, available_copies FROM books;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'hints_json' => [
                        'en' => [
                            'Read from the `books` table.',
                            'Project the three requested columns: `isbn`, `title`, `available_copies`.',
                            'Run `SELECT isbn, title, available_copies FROM books;`',
                        ],
                        'id' => [
                            'Baca dari tabel `books`.',
                            'Tampilkan tiga kolom yang diminta: `isbn`, `title`, `available_copies`.',
                            'Jalankan `SELECT isbn, title, available_copies FROM books;`',
                        ],
                    ],
                    'xp_reward' => 35,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'What does `NULL` represent in PostgreSQL?',
                        'id' => 'Apa makna `NULL` di PostgreSQL?',
                    ],
                    'options_json' => [
                        'en' => [
                            'The integer 0',
                            'An empty string ""',
                            'A missing, absent, or unknown value',
                            'A deleted table',
                        ],
                        'id' => [
                            'Angka nol (0)',
                            'Teks kosong ""',
                            'Nilai yang tidak ada atau belum diketahui',
                            'Tabel yang terhapus',
                        ],
                    ],
                    'correct_option_index' => 2,
                    'explanation' => [
                        'en' => '`NULL` marks the absence of a value, distinct from `0`, `FALSE`, or `""`.',
                        'id' => '`NULL` menandai ketiadaan nilai, berbeda dengan `0`, `FALSE`, maupun `""`.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Which constraint stops two rows in `books` from sharing the same `isbn`?',
                        'id' => 'Constraint mana yang mencegah dua baris di `books` memakai `isbn` yang sama?',
                    ],
                    'options_json' => [
                        'en' => ['DEFAULT', 'UNIQUE', 'CHECK', 'BOOLEAN'],
                        'id' => ['DEFAULT', 'UNIQUE', 'CHECK', 'BOOLEAN'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => '`UNIQUE` guarantees no two rows contain identical non-NULL values in that column.',
                        'id' => '`UNIQUE` memastikan tidak ada dua baris dengan nilai yang sama pada kolom tersebut.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'What happens if an app attempts to insert `available_copies = -2` into `books`?',
                        'id' => 'Apa yang terjadi jika aplikasi mencoba memasukkan `available_copies = -2` ke tabel `books`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'PostgreSQL converts `-2` to `0` silently',
                            'PostgreSQL rejects the insert because `CHECK (available_copies >= 0)` fails',
                            'It inserts `-2` as `NULL`',
                            'It drops the `books` table',
                        ],
                        'id' => [
                            'PostgreSQL diam-diam mengubah `-2` menjadi `0`',
                            'PostgreSQL menolak perintah karena melanggar `CHECK (available_copies >= 0)`',
                            'Disimpan sebagai `NULL`',
                            'Menghapus tabel `books`',
                        ],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'Failed `CHECK` constraints abort the write immediately to protect data integrity.',
                        'id' => 'Constraint `CHECK` yang gagal langsung membatalkan penulisan demi menjaga integritas data.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson14CreatingTablesWithDdl(): array
    {
        return [
            'slug' => 'creating-tables-with-ddl',
            'order_index' => 4,
            'xp_reward' => 65,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Creating a New Table (DDL)', 'url' => 'https://www.postgresql.org/docs/current/sql-createtable.html'],
                ['label' => 'PostgreSQL Docs: information_schema.columns', 'url' => 'https://www.postgresql.org/docs/current/infoschema-columns.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Building Tables with CREATE TABLE (DDL)',
                    'objectives_json' => [
                        'Write CREATE TABLE statements using proper column types and constraints.',
                        'Combine PRIMARY KEY, NOT NULL, UNIQUE, CHECK, and DEFAULT in one table definition.',
                        'Inspect newly created tables dynamically via information_schema.columns.',
                    ],
                    'analogy_md' => "Before a library can shelve books or issue borrower cards, carpenters have to build the bookshelves and label each compartment. In SQL, **DDL (*Data Definition Language*)** is the blueprint stage where commands like `CREATE TABLE` define the structure, types, and guardrails of your data.\n\nIn KyuelKuest's browser PostgreSQL sandbox, you are not limited to reading existing tables—you can actually run `CREATE TABLE` yourself! Clicking **Reset Dataset** restores the clean starter database anytime.",
                    'technical_md' => "A production-grade `CREATE TABLE` statement pairs exact column types with protective constraints:\n\n```sql\nCREATE TABLE reading_events (\n    id INT PRIMARY KEY,\n    event_code VARCHAR(30) UNIQUE NOT NULL,\n    max_seats INT NOT NULL CHECK (max_seats > 0),\n    is_open BOOLEAN NOT NULL DEFAULT TRUE\n);\n```\n\nPostgreSQL tracks every table and column inside the standard `information_schema.columns` catalog:\n\n```sql\nSELECT column_name, data_type, is_nullable\nFROM information_schema.columns\nWHERE table_schema = 'public' AND table_name = 'students'\nORDER BY ordinal_position;\n```\n\n**Dialect Note:** Standard SQL `CREATE TABLE` syntax works across PostgreSQL, MySQL, SQLite, and SQL Server, though PostgreSQL reports `VARCHAR(n)` as `character varying` inside `information_schema.columns`.",
                    'examples_json' => [
                        ['title' => 'Create a reading_events table', 'sql' => "CREATE TABLE reading_events (\n    id INT PRIMARY KEY,\n    event_code VARCHAR(30) UNIQUE NOT NULL,\n    max_seats INT NOT NULL CHECK (max_seats > 0),\n    is_open BOOLEAN NOT NULL DEFAULT TRUE\n);"],
                        ['title' => 'Inspect columns of books via information_schema', 'sql' => "SELECT column_name, data_type, is_nullable\nFROM information_schema.columns\nWHERE table_schema = 'public' AND table_name = 'books'\nORDER BY ordinal_position;"],
                        ['title' => 'Create a table only if it does not exist yet', 'sql' => "CREATE TABLE IF NOT EXISTS campus_notices (\n    id INT PRIMARY KEY,\n    headline VARCHAR(120) NOT NULL,\n    published_on DATE NOT NULL\n);"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Leaving a trailing comma after the last column definition',
                            'wrong' => "CREATE TABLE demo_rooms (\n    id INT PRIMARY KEY,\n    room_name VARCHAR(50) NOT NULL,\n);",
                            'right' => "CREATE TABLE demo_rooms (\n    id INT PRIMARY KEY,\n    room_name VARCHAR(50) NOT NULL\n);",
                            'note' => 'SQL rejects a trailing comma right before the closing parenthesis `)`.',
                        ],
                        [
                            'title' => 'Putting NOT NULL before the data type',
                            'wrong' => "CREATE TABLE demo_tags (\n    id INT PRIMARY KEY,\n    label NOT NULL VARCHAR(30)\n);",
                            'right' => "CREATE TABLE demo_tags (\n    id INT PRIMARY KEY,\n    label VARCHAR(30) NOT NULL\n);",
                            'note' => 'Always write `column_name DATA_TYPE CONSTRAINTS` in that exact order.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Membangun Tabel dengan CREATE TABLE (DDL)',
                    'objectives_json' => [
                        'Menulis perintah CREATE TABLE beserta tipe kolom dan constraint yang tepat.',
                        'Menggabungkan PRIMARY KEY, NOT NULL, UNIQUE, CHECK, dan DEFAULT dalam satu tabel.',
                        'Memeriksa tabel baru secara dinamis lewat information_schema.columns.',
                    ],
                    'analogy_md' => "Sebelum perpustakaan menata buku atau mencetak kartu anggota, tukang kayu harus merakit rak dan memberi label ukuran tiap sekatnya. Di SQL, **DDL (*Data Definition Language*)** adalah tahap cetak biru di mana perintah seperti `CREATE TABLE` menetapkan struktur, tipe data, dan pengaman tabel.\n\nDi sandbox PostgreSQL browser KyuelKuest, kamu tidak cuma bisa membaca tabel yang sudah ada—kamu juga bisa menjalankan `CREATE TABLE` langsung! Klik **Atur Ulang Data** kapan saja untuk kembali ke kondisi awal.",
                    'technical_md' => "Perintah `CREATE TABLE` yang rapi memadukan tipe kolom yang tepat dan constraint pelindung:\n\n```sql\nCREATE TABLE reading_events (\n    id INT PRIMARY KEY,\n    event_code VARCHAR(30) UNIQUE NOT NULL,\n    max_seats INT NOT NULL CHECK (max_seats > 0),\n    is_open BOOLEAN NOT NULL DEFAULT TRUE\n);\n```\n\nPostgreSQL mencatat metadata seluruh tabel dan kolom di katalog standar `information_schema.columns`:\n\n```sql\nSELECT column_name, data_type, is_nullable\nFROM information_schema.columns\nWHERE table_schema = 'public' AND table_name = 'students'\nORDER BY ordinal_position;\n```\n\n**Catatan Dialek:** Sintaks standar `CREATE TABLE` berlaku di PostgreSQL, MySQL, SQLite, dan SQL Server, sedangkan PostgreSQL mencatat `VARCHAR(n)` sebagai `character varying` di `information_schema`.",
                    'examples_json' => [
                        ['title' => 'Buat tabel reading_events', 'sql' => "CREATE TABLE reading_events (\n    id INT PRIMARY KEY,\n    event_code VARCHAR(30) UNIQUE NOT NULL,\n    max_seats INT NOT NULL CHECK (max_seats > 0),\n    is_open BOOLEAN NOT NULL DEFAULT TRUE\n);"],
                        ['title' => 'Periksa kolom tabel books lewat information_schema', 'sql' => "SELECT column_name, data_type, is_nullable\nFROM information_schema.columns\nWHERE table_schema = 'public' AND table_name = 'books'\nORDER BY ordinal_position;"],
                        ['title' => 'Buat tabel secara aman dengan IF NOT EXISTS', 'sql' => "CREATE TABLE IF NOT EXISTS campus_notices (\n    id INT PRIMARY KEY,\n    headline VARCHAR(120) NOT NULL,\n    published_on DATE NOT NULL\n);"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Menulis koma berlebih sebelum kurung tutup',
                            'wrong' => "CREATE TABLE demo_rooms (\n    id INT PRIMARY KEY,\n    room_name VARCHAR(50) NOT NULL,\n);",
                            'right' => "CREATE TABLE demo_rooms (\n    id INT PRIMARY KEY,\n    room_name VARCHAR(50) NOT NULL\n);",
                            'note' => 'SQL menolak koma terakhir tepat sebelum tanda kurung tutup `)`.',
                        ],
                        [
                            'title' => 'Menaruh NOT NULL sebelum tipe data',
                            'wrong' => "CREATE TABLE demo_tags (\n    id INT PRIMARY KEY,\n    label NOT NULL VARCHAR(30)\n);",
                            'right' => "CREATE TABLE demo_tags (\n    id INT PRIMARY KEY,\n    label VARCHAR(30) NOT NULL\n);",
                            'note' => 'Urutan yang benar selalu: `nama_kolom TIPE_DATA CONSTRAINT`.',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => 'Task 1 (Guided): Create a table named `study_rooms` with columns `id INT PRIMARY KEY`, `room_code VARCHAR(20) UNIQUE NOT NULL`, `capacity INT NOT NULL CHECK (capacity > 0)`, and `has_projector BOOLEAN NOT NULL DEFAULT TRUE`.',
                        'id' => 'Tugas 1 (Terbimbing): Buat tabel bernama `study_rooms` dengan kolom `id INT PRIMARY KEY`, `room_code VARCHAR(20) UNIQUE NOT NULL`, `capacity INT NOT NULL CHECK (capacity > 0)`, dan `has_projector BOOLEAN NOT NULL DEFAULT TRUE`.',
                    ],
                    'starter_sql' => "CREATE TABLE study_rooms (\n    id INT PRIMARY KEY,\n    room_code VARCHAR(20) UNIQUE NOT NULL,\n    \n);",
                    'reference_solution_sql' => 'CREATE TABLE study_rooms (id INT PRIMARY KEY, room_code VARCHAR(20) UNIQUE NOT NULL, capacity INT NOT NULL CHECK (capacity > 0), has_projector BOOLEAN NOT NULL DEFAULT TRUE);',
                    'check_type' => ExerciseCheckType::DmlState,
                    'verify_query_sql' => "SELECT column_name, data_type, is_nullable FROM information_schema.columns WHERE table_schema = 'public' AND table_name = 'study_rooms' ORDER BY ordinal_position;",
                    'order_sensitive' => true,
                    'hints_json' => [
                        'en' => [
                            'Add `capacity` as `INT NOT NULL CHECK (capacity > 0)` and `has_projector` as `BOOLEAN NOT NULL DEFAULT TRUE`.',
                            'Do not leave a comma after the final column before `);`.',
                            'Run `CREATE TABLE study_rooms (id INT PRIMARY KEY, room_code VARCHAR(20) UNIQUE NOT NULL, capacity INT NOT NULL CHECK (capacity > 0), has_projector BOOLEAN NOT NULL DEFAULT TRUE);`',
                        ],
                        'id' => [
                            'Tambahkan `capacity INT NOT NULL CHECK (capacity > 0)` dan `has_projector BOOLEAN NOT NULL DEFAULT TRUE`.',
                            'Pastikan tidak ada koma setelah kolom terakhir sebelum `);`.',
                            'Jalankan `CREATE TABLE study_rooms (id INT PRIMARY KEY, room_code VARCHAR(20) UNIQUE NOT NULL, capacity INT NOT NULL CHECK (capacity > 0), has_projector BOOLEAN NOT NULL DEFAULT TRUE);`',
                        ],
                    ],
                    'xp_reward' => 35,
                ],
                [
                    'prompt' => [
                        'en' => 'Task 2 (Applied): Create a `book_reviews` table with `id INT PRIMARY KEY`, `book_id INT NOT NULL REFERENCES books(id)`, `rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5)`, and `comment TEXT`.',
                        'id' => 'Tugas 2 (Terapan): Buat tabel `book_reviews` dengan kolom `id INT PRIMARY KEY`, `book_id INT NOT NULL REFERENCES books(id)`, `rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5)`, dan `comment TEXT`.',
                    ],
                    'starter_sql' => "CREATE TABLE book_reviews (\n    \n);",
                    'reference_solution_sql' => 'CREATE TABLE book_reviews (id INT PRIMARY KEY, book_id INT NOT NULL REFERENCES books(id), rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5), comment TEXT);',
                    'check_type' => ExerciseCheckType::DmlState,
                    'verify_query_sql' => "SELECT column_name, data_type, is_nullable FROM information_schema.columns WHERE table_schema = 'public' AND table_name = 'book_reviews' ORDER BY ordinal_position;",
                    'order_sensitive' => true,
                    'hints_json' => [
                        'en' => [
                            'Link `book_id` to `books(id)` with `INT NOT NULL REFERENCES books(id)`.',
                            'Restrict `rating` using `INT NOT NULL CHECK (rating BETWEEN 1 AND 5)` and leave `comment` nullable (`TEXT`).',
                            'Run `CREATE TABLE book_reviews (id INT PRIMARY KEY, book_id INT NOT NULL REFERENCES books(id), rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5), comment TEXT);`',
                        ],
                        'id' => [
                            'Hubungkan `book_id` ke `books(id)` memakai `INT NOT NULL REFERENCES books(id)`.',
                            'Batasi `rating` dengan `INT NOT NULL CHECK (rating BETWEEN 1 AND 5)` dan biarkan `comment TEXT` boleh NULL.',
                            'Jalankan `CREATE TABLE book_reviews (id INT PRIMARY KEY, book_id INT NOT NULL REFERENCES books(id), rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5), comment TEXT);`',
                        ],
                    ],
                    'xp_reward' => 40,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'Which category of SQL statements includes `CREATE TABLE`?',
                        'id' => 'Kelompok perintah SQL mana yang mencakup `CREATE TABLE`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'DDL (Data Definition Language)',
                            'DML (Data Manipulation Language)',
                            'Aggregate functions',
                            'Window functions',
                        ],
                        'id' => [
                            'DDL (Data Definition Language)',
                            'DML (Data Manipulation Language)',
                            'Fungsi agregasi',
                            'Window function',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'DDL defines and alters database structures such as tables, constraints, and indexes.',
                        'id' => 'DDL mendefinisikan dan mengubah struktur basis data seperti tabel, constraint, dan indeks.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Which column definition syntax is valid in PostgreSQL?',
                        'id' => 'Sintaks definisi kolom mana yang valid di PostgreSQL?',
                    ],
                    'options_json' => [
                        'en' => [
                            'seats NOT NULL INT',
                            'seats INT NOT NULL CHECK (seats > 0)',
                            'INT seats CHECK (seats > 0)',
                            'seats CHECK (seats > 0) INT',
                        ],
                        'id' => [
                            'seats NOT NULL INT',
                            'seats INT NOT NULL CHECK (seats > 0)',
                            'INT seats CHECK (seats > 0)',
                            'seats CHECK (seats > 0) INT',
                        ],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'PostgreSQL expects `column_name DATA_TYPE [CONSTRAINTS...]`.',
                        'id' => 'PostgreSQL mewajibkan urutan `nama_kolom TIPE_DATA [CONSTRAINT...]`.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why should you avoid a trailing comma after the final column inside `CREATE TABLE (...)`?',
                        'id' => 'Mengapa koma di akhir kolom terakhir dalam `CREATE TABLE (...)` harus dihindari?',
                    ],
                    'options_json' => [
                        'en' => [
                            'It causes a syntax error because SQL expects another column or constraint after a comma',
                            'It deletes the first column',
                            'It disables `PRIMARY KEY`',
                            'It converts all types to `TEXT`',
                        ],
                        'id' => [
                            'Menimbulkan syntax error karena SQL mengira masih ada kolom/constraint berikutnya',
                            'Menghapus kolom pertama',
                            'Menonaktifkan `PRIMARY KEY`',
                            'Mengubah semua tipe menjadi `TEXT`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Unlike JavaScript arrays or PHP, SQL DDL does not permit trailing commas inside column lists.',
                        'id' => 'Berbeda dari array JavaScript atau PHP, DDL SQL tidak mengizinkan koma penutup di daftar kolom.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson15PrimaryAndForeignKeys(): array
    {
        return [
            'slug' => 'primary-and-foreign-keys',
            'order_index' => 5,
            'xp_reward' => 60,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Primary & Foreign Keys', 'url' => 'https://www.postgresql.org/docs/current/ddl-constraints.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Primary Keys, Surrogate IDs & Foreign Key Integrity',
                    'objectives_json' => [
                        'Explain why immutable surrogate IDs beat names or emails as Primary Keys.',
                        'Trace how Foreign Keys enforce referential integrity between parent and child tables.',
                        'Inspect linked PK and FK columns across authors, books, and loans.',
                    ],
                    'analogy_md' => "Two students can easily share the exact same name—and someone can change their email address later. That is why a university issues every learner an immutable **Student ID**, and every book a permanent **Book ID**. That unchangeable identifier is the table's **Primary Key (`PK`)**.\n\nWhen a student borrows a book, the `loans` slip does **not** copy the student's name, email, major, and the book's full title. It simply writes down `student_id` and `book_id`—two **Foreign Keys (`FK`)** pointing back to the official parent rows. If someone tries to log a loan for `student_id = 999`, PostgreSQL slams the brakes with a Foreign Key violation!",
                    'technical_md' => "| Key Type | Rules & Purpose | Example in `campus_library` |\n| :--- | :--- | :--- |\n| **Primary Key (`PK`)** | Automatically enforces `UNIQUE` + `NOT NULL`; identifies 1 exact row | `students.id`, `authors.id`, `books.id` |\n| **Foreign Key (`FK`)** | References a `PK` (or `UNIQUE`) column in a parent table; blocks orphan links | `books.author_id -> authors.id`, `loans.student_id -> students.id` |\n\n```sql\n-- Child table (loans) stores foreign keys pointing to students and books\nSELECT id, student_id, book_id, loan_date, returned\nFROM loans;\n```\n\n**Dialect Note:** Modern PostgreSQL generates auto-incrementing surrogate PKs with `GENERATED ALWAYS AS IDENTITY` (or legacy `SERIAL`), MySQL uses `AUTO_INCREMENT`, and SQL Server uses `IDENTITY(1,1)`.",
                    'examples_json' => [
                        ['title' => 'Inspect parent author PKs', 'sql' => 'SELECT id, full_name, country FROM authors;'],
                        ['title' => 'Inspect child books pointing to authors via author_id FK', 'sql' => 'SELECT id, author_id, title FROM books;'],
                        ['title' => 'Inspect loans PK and both FKs', 'sql' => 'SELECT id, student_id, book_id, loan_date, returned FROM loans;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Using a person’s name as a Primary Key',
                            'wrong' => "CREATE TABLE demo_members (\n    full_name VARCHAR(100) PRIMARY KEY,\n    city VARCHAR(60)\n);",
                            'right' => "CREATE TABLE demo_members (\n    id INT PRIMARY KEY,\n    full_name VARCHAR(100) NOT NULL,\n    city VARCHAR(60)\n);",
                            'note' => 'Real people share names and update them; use an immutable integer or UUID surrogate ID as the Primary Key.',
                        ],
                        [
                            'title' => 'Inserting a child row with a nonexistent Foreign Key ID',
                            'wrong' => "INSERT INTO loans (id, student_id, book_id, loan_date, due_date, returned, fine_idr)\nVALUES (9999, 999, 101, '2026-10-25', '2026-11-01', FALSE, 0);",
                            'right' => "INSERT INTO loans (id, student_id, book_id, loan_date, due_date, returned, fine_idr)\nVALUES (9999, 1, 101, '2026-10-25', '2026-11-01', FALSE, 0);",
                            'note' => 'No student has `id = 999`, so PostgreSQL rejects the orphan loan to protect referential integrity.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Primary Key, ID Pengganti & Integritas Foreign Key',
                    'objectives_json' => [
                        'Menjelaskan mengapa ID pengganti (surrogate ID) lebih unggul daripada nama atau email sebagai Primary Key.',
                        'Menelusuri cara Foreign Key menjaga integritas referensial antara tabel induk dan tabel anak.',
                        'Memeriksa kolom PK dan FK di tabel authors, books, dan loans.',
                    ],
                    'analogy_md' => "Dua mahasiswa bisa memiliki nama yang persis sama, dan email seseorang bisa berubah. Karena itu, kampus memberi setiap mahasiswa **NIM** tetap dan setiap buku kode ID permanen—itulah **Primary Key (`PK`)**.\n\nSaat meminjam buku, slip `loans` tidak menyalin ulang nama, email, jurusan, atau judul buku. Ia cukup mencatat `student_id` dan `book_id`—dua **Foreign Key (`FK`)** yang merujuk tabel induknya. Jika seseorang mencoba mencatat `student_id = 999` yang fiktif, PostgreSQL langsung menolaknya!",
                    'technical_md' => "| Jenis Kunci | Aturan & Fungsi | Contoh di `campus_library` |\n| :--- | :--- | :--- |\n| **Primary Key (`PK`)** | Otomatis menegakkan `UNIQUE` + `NOT NULL`; mengidentifikasi tepat 1 baris | `students.id`, `authors.id`, `books.id` |\n| **Foreign Key (`FK`)** | Merujuk kolom `PK`/`UNIQUE` di tabel induk; mencegah referensi yatim | `books.author_id -> authors.id`, `loans.student_id -> students.id` |\n\n```sql\n-- Tabel anak (loans) menyimpan foreign key menuju students dan books\nSELECT id, student_id, book_id, loan_date, returned\nFROM loans;\n```\n\n**Catatan Dialek:** PostgreSQL modern membuat ID otomatis memakai `GENERATED ALWAYS AS IDENTITY` (atau `SERIAL`), MySQL memakai `AUTO_INCREMENT`, dan SQL Server memakai `IDENTITY(1,1)`.",
                    'examples_json' => [
                        ['title' => 'Lihat Primary Key pada tabel induk authors', 'sql' => 'SELECT id, full_name, country FROM authors;'],
                        ['title' => 'Lihat FK author_id di tabel anak books', 'sql' => 'SELECT id, author_id, title FROM books;'],
                        ['title' => 'Lihat PK dan kedua FK di tabel loans', 'sql' => 'SELECT id, student_id, book_id, loan_date, returned FROM loans;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Memakai nama orang sebagai Primary Key',
                            'wrong' => "CREATE TABLE demo_members (\n    full_name VARCHAR(100) PRIMARY KEY,\n    city VARCHAR(60)\n);",
                            'right' => "CREATE TABLE demo_members (\n    id INT PRIMARY KEY,\n    full_name VARCHAR(100) NOT NULL,\n    city VARCHAR(60)\n);",
                            'note' => 'Nama orang bisa kembar atau berubah; gunakan ID angka atau UUID yang tetap sebagai Primary Key.',
                        ],
                        [
                            'title' => 'Memasukkan baris anak dengan Foreign Key fiktif',
                            'wrong' => "INSERT INTO loans (id, student_id, book_id, loan_date, due_date, returned, fine_idr)\nVALUES (9999, 999, 101, '2026-10-25', '2026-11-01', FALSE, 0);",
                            'right' => "INSERT INTO loans (id, student_id, book_id, loan_date, due_date, returned, fine_idr)\nVALUES (9999, 1, 101, '2026-10-25', '2026-11-01', FALSE, 0);",
                            'note' => 'Mahasiswa `id = 999` tidak ada, sehingga PostgreSQL menolak pinjaman yatim tersebut.',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => 'Task 1 (Guided): Select `id`, `author_id`, and `title` from `books` to see how every book points to its author’s Primary Key.',
                        'id' => 'Tugas 1 (Terbimbing): Pilih `id`, `author_id`, dan `title` dari `books` untuk melihat cara tiap buku merujuk Primary Key penulisnya.',
                    ],
                    'starter_sql' => "SELECT id, \nFROM books;",
                    'reference_solution_sql' => 'SELECT id, author_id, title FROM books;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'hints_json' => [
                        'en' => [
                            'Check the columns of `books` in the Schema tab.',
                            'Select `id`, `author_id`, and `title`.',
                            'Run `SELECT id, author_id, title FROM books;`',
                        ],
                        'id' => [
                            'Cek kolom tabel `books` di tab Skema.',
                            'Pilih `id`, `author_id`, dan `title`.',
                            'Jalankan `SELECT id, author_id, title FROM books;`',
                        ],
                    ],
                    'xp_reward' => 30,
                ],
                [
                    'prompt' => [
                        'en' => 'Task 2 (Applied): Select `student_id`, `book_id`, `loan_date`, and `due_date` from `loans`.',
                        'id' => 'Tugas 2 (Terapan): Pilih `student_id`, `book_id`, `loan_date`, dan `due_date` dari `loans`.',
                    ],
                    'starter_sql' => "SELECT \nFROM loans;",
                    'reference_solution_sql' => 'SELECT student_id, book_id, loan_date, due_date FROM loans;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'hints_json' => [
                        'en' => [
                            'Query the `loans` table.',
                            'List all four columns separated by commas.',
                            'Run `SELECT student_id, book_id, loan_date, due_date FROM loans;`',
                        ],
                        'id' => [
                            'Ambil data dari tabel `loans`.',
                            'Tulis keempat kolom dipisah koma.',
                            'Jalankan `SELECT student_id, book_id, loan_date, due_date FROM loans;`',
                        ],
                    ],
                    'xp_reward' => 35,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'What happens if you try to insert a row in `loans` with `student_id = 999` when student 999 does not exist?',
                        'id' => 'Apa yang terjadi jika kamu memasukkan baris di `loans` dengan `student_id = 999` yang tidak ada di `students`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'PostgreSQL silently creates student 999',
                            'PostgreSQL rejects the insert with a Foreign Key constraint violation',
                            'It stores `student_id` as `NULL`',
                            'It clears the `students` table',
                        ],
                        'id' => [
                            'PostgreSQL otomatis membuat mahasiswa 999',
                            'PostgreSQL menolaknya dengan error pelanggaran Foreign Key',
                            'Tersimpan sebagai `NULL`',
                            'Menghapus tabel `students`',
                        ],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'Foreign Keys enforce referential integrity so child rows cannot point to nonexistent parent rows.',
                        'id' => 'Foreign Key menjaga integritas referensial sehingga baris anak tidak bisa merujuk induk fiktif.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Which two rules always apply to a Primary Key column?',
                        'id' => 'Dua aturan mana yang selalu berlaku pada kolom Primary Key?',
                    ],
                    'options_json' => [
                        'en' => ['UNIQUE and NOT NULL', 'TEXT and NULL', 'DEFAULT and FALSE', 'CHECK and DESC'],
                        'id' => ['UNIQUE dan NOT NULL', 'TEXT dan NULL', 'DEFAULT dan FALSE', 'CHECK dan DESC'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Every row needs a distinct, non-missing Primary Key to identify it unambiguously.',
                        'id' => 'Setiap baris wajib memiliki Primary Key yang unik dan tidak boleh kosong.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why are integer or UUID surrogate IDs preferred over email addresses as Primary Keys?',
                        'id' => 'Mengapa ID angka atau UUID lebih disukai dibanding alamat email sebagai Primary Key?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Users may change their email, whereas updating a Primary Key ripples across every Foreign Key table',
                            'PostgreSQL forbids `UNIQUE` on emails',
                            'Emails cannot be indexed',
                            'Integers ignore `NOT NULL`',
                        ],
                        'id' => [
                            'Pengguna bisa mengganti email, sedangkan mengubah Primary Key berdampak ke semua tabel Foreign Key',
                            'PostgreSQL melarang `UNIQUE` pada email',
                            'Email tidak bisa diindeks',
                            'Angka mengabaikan `NOT NULL`',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Primary Keys should stay immutable so Foreign Key references never need cascading rewrites.',
                        'id' => 'Primary Key sebaiknya tidak pernah berubah agar rujukan Foreign Key tetap stabil.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private static function lesson16TableRelationships(): array
    {
        return [
            'slug' => 'table-relationships',
            'order_index' => 6,
            'xp_reward' => 65,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Foreign Keys & Table Relationships', 'url' => 'https://www.postgresql.org/docs/current/tutorial-fk.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Relationships: 1:1, 1:N, M:N Junction Tables & ERDs',
                    'objectives_json' => [
                        'Tell apart One-to-One (1:1), One-to-Many (1:N), and Many-to-Many (M:N) relationships.',
                        'Explain why junction tables beat comma-separated lists inside one cell.',
                        'Build a composite-key Many-to-Many junction table in PostgreSQL.',
                    ],
                    'analogy_md' => "Once you split entities into clean tables, how do they talk to each other? Every real-world connection fits one of three patterns:\n\n- **One-to-One (1:1):** One student holds one physical library locker.\n- **One-to-Many (1:N):** One author (`authors`) writes many books (`books`), and each book belongs to one primary author.\n- **Many-to-Many (M:N):** One student borrows many books over a semester, and one book is borrowed by many students. Rather than stuffing `'101,103,107'` into a single text box, relational databases place a dedicated **junction table** (`loans`) in between with Foreign Keys to both sides!",
                    'technical_md' => "| Cardinality | How It Is Modeled | Example in `campus_library` |\n| :--- | :--- | :--- |\n| **1:1** | `UNIQUE` + `FK` on one side | Student <-> Library Locker |\n| **1:N** | `FK` column on the \"Many\" child table | `books.author_id -> authors.id` |\n| **M:N** | **Junction table** holding FKs to both parents | `loans` (`student_id` + `book_id`) |\n\nA clean M:N junction table often uses a **composite Primary Key** (`PRIMARY KEY (col_a, col_b)`) when each pair can appear at most once:\n\n```sql\nCREATE TABLE book_tags (\n    book_id INT NOT NULL REFERENCES books(id),\n    tag_name VARCHAR(30) NOT NULL,\n    PRIMARY KEY (book_id, tag_name)\n);\n```",
                    'examples_json' => [
                        ['title' => 'Inspect M:N student-book links in loans', 'sql' => 'SELECT id, student_id, book_id, loan_date, returned FROM loans;'],
                        ['title' => 'Inspect 1:N author-to-books relationship', 'sql' => 'SELECT id, author_id, title FROM books ORDER BY author_id, id;'],
                        ['title' => 'Create a composite-key junction table', 'sql' => "CREATE TABLE book_tags (\n    book_id INT NOT NULL REFERENCES books(id),\n    tag_name VARCHAR(30) NOT NULL,\n    PRIMARY KEY (book_id, tag_name)\n);"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Storing comma-separated IDs inside one column',
                            'wrong' => "CREATE TABLE bad_borrowers (\n    student_id INT PRIMARY KEY,\n    borrowed_book_ids VARCHAR(200) NOT NULL\n);",
                            'right' => "CREATE TABLE good_borrow_links (\n    student_id INT NOT NULL REFERENCES students(id),\n    book_id INT NOT NULL REFERENCES books(id),\n    PRIMARY KEY (student_id, book_id)\n);",
                            'note' => 'Comma-separated strings break Foreign Keys, prevent indexing, and make counting or joining painful.',
                        ],
                        [
                            'title' => 'Forgetting PRIMARY KEY on a junction table',
                            'wrong' => "CREATE TABLE dup_tags (\n    book_id INT NOT NULL REFERENCES books(id),\n    tag_name VARCHAR(30) NOT NULL\n);",
                            'right' => "CREATE TABLE clean_tags (\n    book_id INT NOT NULL REFERENCES books(id),\n    tag_name VARCHAR(30) NOT NULL,\n    PRIMARY KEY (book_id, tag_name)\n);",
                            'note' => 'Without a composite Primary Key (or surrogate ID), identical `(book_id, tag_name)` pairs can duplicate silently.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Relasi Tabel: 1:1, 1:N, Tabel Penghubung M:N & ERD',
                    'objectives_json' => [
                        'Membedakan relasi One-to-One (1:1), One-to-Many (1:N), dan Many-to-Many (M:N).',
                        'Menjelaskan mengapa tabel penghubung jauh lebih baik daripada daftar dipisah koma.',
                        'Membangun tabel penghubung Many-to-Many dengan composite Primary Key di PostgreSQL.',
                    ],
                    'analogy_md' => "Setelah data dipisah ke tabel masing-masing, bagaimana tabel-tabel itu saling terhubung? Setiap hubungan nyata masuk ke salah satu dari tiga pola:\n\n- **One-to-One (1:1):** Satu mahasiswa punya satu loker perpustakaan.\n- **One-to-Many (1:N):** Satu penulis (`authors`) menulis banyak buku (`books`).\n- **Many-to-Many (M:N):** Satu mahasiswa meminjam banyak buku, dan satu buku dipinjam banyak mahasiswa. Alih-alih menjejali `'101,103,107'` dalam satu sel, basis data memakai **tabel penghubung** (`loans`) di tengah dengan Foreign Key ke kedua sisi!",
                    'technical_md' => "| Kardinalitas | Cara Pemodelan | Contoh di `campus_library` |\n| :--- | :--- | :--- |\n| **1:1** | `UNIQUE` + `FK` di salah satu sisi | Mahasiswa <-> Loker |\n| **1:N** | Kolom `FK` di sisi tabel anak (\"Banyak\") | `books.author_id -> authors.id` |\n| **M:N** | **Tabel penghubung** berisi FK ke kedua tabel induk | `loans` (`student_id` + `book_id`) |\n\nTabel penghubung M:N sering memakai **composite Primary Key** (`PRIMARY KEY (kolom_a, kolom_b)`) agar pasangan duplikat ditolak:\n\n```sql\nCREATE TABLE book_tags (\n    book_id INT NOT NULL REFERENCES books(id),\n    tag_name VARCHAR(30) NOT NULL,\n    PRIMARY KEY (book_id, tag_name)\n);\n```",
                    'examples_json' => [
                        ['title' => 'Lihat tautan M:N mahasiswa-buku di loans', 'sql' => 'SELECT id, student_id, book_id, loan_date, returned FROM loans;'],
                        ['title' => 'Lihat relasi 1:N penulis ke buku', 'sql' => 'SELECT id, author_id, title FROM books ORDER BY author_id, id;'],
                        ['title' => 'Buat tabel penghubung dengan composite PK', 'sql' => "CREATE TABLE book_tags (\n    book_id INT NOT NULL REFERENCES books(id),\n    tag_name VARCHAR(30) NOT NULL,\n    PRIMARY KEY (book_id, tag_name)\n);"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Menyimpan daftar ID dipisah koma di satu kolom',
                            'wrong' => "CREATE TABLE bad_borrowers (\n    student_id INT PRIMARY KEY,\n    borrowed_book_ids VARCHAR(200) NOT NULL\n);",
                            'right' => "CREATE TABLE good_borrow_links (\n    student_id INT NOT NULL REFERENCES students(id),\n    book_id INT NOT NULL REFERENCES books(id),\n    PRIMARY KEY (student_id, book_id)\n);",
                            'note' => 'Teks dipisah koma mematikan Foreign Key, merusak indeks, dan menyulitkan penjumlahan/join.',
                        ],
                        [
                            'title' => 'Lupa Primary Key pada tabel penghubung',
                            'wrong' => "CREATE TABLE dup_tags (\n    book_id INT NOT NULL REFERENCES books(id),\n    tag_name VARCHAR(30) NOT NULL\n);",
                            'right' => "CREATE TABLE clean_tags (\n    book_id INT NOT NULL REFERENCES books(id),\n    tag_name VARCHAR(30) NOT NULL,\n    PRIMARY KEY (book_id, tag_name)\n);",
                            'note' => 'Tanpa composite Primary Key (atau ID unik), pasangan `(book_id, tag_name)` bisa masuk dua kali.',
                        ],
                    ],
                ],
            ],
            'exercises' => [
                [
                    'prompt' => [
                        'en' => 'Task 1 (Guided): Select `id`, `student_id`, and `book_id` from `loans` to inspect every Many-to-Many bridge record.',
                        'id' => 'Tugas 1 (Terbimbing): Pilih `id`, `student_id`, dan `book_id` dari `loans` untuk memeriksa setiap catatan tabel penghubung Many-to-Many.',
                    ],
                    'starter_sql' => "SELECT \nFROM loans;",
                    'reference_solution_sql' => 'SELECT id, student_id, book_id FROM loans;',
                    'check_type' => ExerciseCheckType::SelectResult,
                    'hints_json' => [
                        'en' => [
                            'List `id, student_id, book_id` after `SELECT`.',
                            'Read from `loans`.',
                            'Run `SELECT id, student_id, book_id FROM loans;`',
                        ],
                        'id' => [
                            'Tulis `id, student_id, book_id` setelah `SELECT`.',
                            'Baca dari tabel `loans`.',
                            'Jalankan `SELECT id, student_id, book_id FROM loans;`',
                        ],
                    ],
                    'xp_reward' => 30,
                ],
                [
                    'prompt' => [
                        'en' => 'Task 2 (Applied): Create a Many-to-Many junction table `club_memberships` with `student_id INT NOT NULL REFERENCES students(id)`, `club_code VARCHAR(30) NOT NULL`, and a composite `PRIMARY KEY (student_id, club_code)`.',
                        'id' => 'Tugas 2 (Terapan): Buat tabel penghubung Many-to-Many `club_memberships` dengan kolom `student_id INT NOT NULL REFERENCES students(id)`, `club_code VARCHAR(30) NOT NULL`, serta composite `PRIMARY KEY (student_id, club_code)`.',
                    ],
                    'starter_sql' => "CREATE TABLE club_memberships (\n    student_id INT NOT NULL REFERENCES students(id),\n    \n);",
                    'reference_solution_sql' => 'CREATE TABLE club_memberships (student_id INT NOT NULL REFERENCES students(id), club_code VARCHAR(30) NOT NULL, PRIMARY KEY (student_id, club_code));',
                    'check_type' => ExerciseCheckType::DmlState,
                    'verify_query_sql' => "SELECT column_name, data_type, is_nullable FROM information_schema.columns WHERE table_schema = 'public' AND table_name = 'club_memberships' ORDER BY ordinal_position;",
                    'order_sensitive' => true,
                    'hints_json' => [
                        'en' => [
                            'Add `club_code VARCHAR(30) NOT NULL` as the second column.',
                            'Add table-level constraint `PRIMARY KEY (student_id, club_code)` at the end.',
                            'Run `CREATE TABLE club_memberships (student_id INT NOT NULL REFERENCES students(id), club_code VARCHAR(30) NOT NULL, PRIMARY KEY (student_id, club_code));`',
                        ],
                        'id' => [
                            'Tambahkan `club_code VARCHAR(30) NOT NULL` sebagai kolom kedua.',
                            'Tambahkan `PRIMARY KEY (student_id, club_code)` di bagian akhir.',
                            'Jalankan `CREATE TABLE club_memberships (student_id INT NOT NULL REFERENCES students(id), club_code VARCHAR(30) NOT NULL, PRIMARY KEY (student_id, club_code));`',
                        ],
                    ],
                    'xp_reward' => 45,
                ],
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'What relationship links `students` and `books` through `loans`?',
                        'id' => 'Relasi apa yang menghubungkan `students` dan `books` melalui tabel `loans`?',
                    ],
                    'options_json' => [
                        'en' => ['One-to-One (1:1)', 'Many-to-Many (M:N)', 'Self-referential', 'Unrelated'],
                        'id' => ['One-to-One (1:1)', 'Many-to-Many (M:N)', 'Relasi diri sendiri', 'Tidak berhubungan'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'One student can borrow many books, and one book can be borrowed by many students—an M:N relationship.',
                        'id' => 'Satu mahasiswa bisa meminjam banyak buku, dan satu buku bisa dipinjam banyak mahasiswa (M:N).',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why should you avoid storing `101,103` in a single column?',
                        'id' => 'Mengapa sebaiknya tidak menyimpan `101,103` dalam satu kolom?',
                    ],
                    'options_json' => [
                        'en' => [
                            'It breaks Foreign Key checks, hinders indexing, and makes joining unreliable',
                            'PostgreSQL limits VARCHAR columns to 3 characters',
                            'Commas cannot be saved in SQL',
                            'It doubles query speed',
                        ],
                        'id' => [
                            'Mematahkan validasi Foreign Key, menghambat indeks, dan menyulitkan join',
                            'PostgreSQL membatasi VARCHAR maksimal 3 huruf',
                            'Koma tidak bisa disimpan di SQL',
                            'Membuat kueri dua kali lebih cepat',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Atomic values in junction rows allow reliable Foreign Keys, indexes, and joins.',
                        'id' => 'Nilai atomik di tiap baris tabel penghubung memungkinkan Foreign Key, indeks, dan join yang akurat.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'What does `PRIMARY KEY (student_id, club_code)` guarantee?',
                        'id' => 'Apa yang dijamin oleh `PRIMARY KEY (student_id, club_code)`?',
                    ],
                    'options_json' => [
                        'en' => [
                            'Each student can join a given club at most once, while still joining multiple different clubs',
                            'Each student can only ever join one club total',
                            'Each club can only have one student',
                            'Both columns may be NULL',
                        ],
                        'id' => [
                            'Setiap mahasiswa maksimal bergabung sekali ke klub yang sama, tetapi boleh mengikuti banyak klub berbeda',
                            'Setiap mahasiswa hanya boleh ikut satu klub seumur hidup',
                            'Setiap klub hanya boleh punya satu anggota',
                            'Kedua kolom boleh bernilai NULL',
                        ],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'A composite Primary Key enforces uniqueness on the combination `(student_id, club_code)` together.',
                        'id' => 'Composite Primary Key memastikan kombinasi `(student_id, club_code)` tidak terduplikasi.',
                    ],
                ],
            ],
        ];
    }
}
