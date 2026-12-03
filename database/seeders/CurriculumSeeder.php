<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\ContentStatus;
use App\Enums\ExerciseCheckType;
use App\Models\Dataset;
use App\Models\Exercise;
use App\Models\Lesson;
use App\Models\LessonTranslation;
use App\Models\Level;
use App\Models\Module;
use App\Models\QuizQuestion;
use Illuminate\Database\Seeder;

class CurriculumSeeder extends Seeder
{
    public function run(): void
    {
        $library = Dataset::query()->where('slug', 'campus_library')->firstOrFail();
        $cafe = Dataset::query()->where('slug', 'kopi_nusantara_shop')->firstOrFail();
        $commerce = Dataset::query()->where('slug', 'nusatech_commerce')->firstOrFail();

        $level1 = Level::query()->updateOrCreate(['slug' => 'database-fundamentals'], [
            'order_index' => 1,
            'title' => ['en' => 'Database Fundamentals', 'id' => 'Dasar-Dasar Basis Data'],
            'description' => [
                'en' => 'Think relationally from day one: schemas, data types, NULL, constraints, and Primary/Foreign Keys.',
                'id' => 'Berpikir relasional sejak hari pertama: skema, tipe data, NULL, constraint, serta Primary & Foreign Key.',
            ],
            'is_published' => true,
        ]);

        $level2 = Level::query()->updateOrCreate(['slug' => 'basic-sql'], [
            'order_index' => 2,
            'title' => ['en' => 'Basic SQL', 'id' => 'Dasar SQL'],
            'description' => [
                'en' => 'Master SELECT, aliases, WHERE, boolean precedence, ORDER BY, CASE/COALESCE, and safe DML updates.',
                'id' => 'Kuasai SELECT, alias, WHERE, prioritas logika boolean, ORDER BY, CASE/COALESCE, serta DML yang aman.',
            ],
            'is_published' => true,
        ]);

        $level3 = Level::query()->updateOrCreate(['slug' => 'intermediate-sql'], [
            'order_index' => 3,
            'title' => ['en' => 'Intermediate SQL', 'id' => 'SQL Menengah'],
            'description' => [
                'en' => 'Summarize data with aggregates, GROUP BY, HAVING, multi-table JOINs, and set operations.',
                'id' => 'Ringkas data dengan fungsi agregasi, GROUP BY, HAVING, JOIN banyak tabel, dan operasi himpunan.',
            ],
            'is_published' => true,
        ]);

        $level4 = Level::query()->updateOrCreate(['slug' => 'advanced-sql'], [
            'order_index' => 4,
            'title' => ['en' => 'Advanced SQL', 'id' => 'SQL Lanjutan'],
            'description' => [
                'en' => 'Solve complex analytical problems with subqueries, CTEs, and Window Functions (RANK, running totals).',
                'id' => 'Pecahkan masalah analitik kompleks dengan subquery, CTE, dan Window Function (RANK, running total).',
            ],
            'is_published' => true,
        ]);

        $level5 = Level::query()->updateOrCreate(['slug' => 'data-analyst-ds-track'], [
            'order_index' => 5,
            'title' => ['en' => 'Data Analyst & Data Science Track', 'id' => 'Jalur Data Analyst & Data Science'],
            'description' => [
                'en' => 'Apply PostgreSQL JSONB, data cleaning, conversion funnels, and executive profitability audits.',
                'id' => 'Terapkan PostgreSQL JSONB, pembersihan data, analisis funnel konversi, dan audit margin bisnis.',
            ],
            'is_published' => true,
        ]);

        $this->seedLevel1($level1, $library);
        $this->seedLevel2($level2, $cafe);
        $this->seedLevel3($level3, $cafe);
        $this->seedLevel4($level4, $commerce);
        $this->seedLevel5($level5, $commerce);
    }

    private function seedLevel1(Level $level1, Dataset $library): void
    {
        $m11 = Module::query()->updateOrCreate(['slug' => 'intro-to-tables'], [
            'level_id' => $level1->id,
            'order_index' => 1,
            'title' => ['en' => 'Relational Thinking & Schemas', 'id' => 'Berpikir Relasional & Skema'],
            'description' => [
                'en' => 'Understand why databases beat spreadsheets, how PostgreSQL types columns, and what NULL really means.',
                'id' => 'Pahami keunggulan basis data dibanding spreadsheet, tipe kolom PostgreSQL, dan makna NULL sebenarnya.',
            ],
            'is_published' => true,
        ]);

        $m12 = Module::query()->updateOrCreate(['slug' => 'keys-and-relationships'], [
            'level_id' => $level1->id,
            'order_index' => 2,
            'title' => ['en' => 'Keys & Relational Modeling', 'id' => 'Kunci & Pemodelan Relasional'],
            'description' => [
                'en' => 'Connect entities cleanly with Primary Keys, Foreign Keys, and junction tables.',
                'id' => 'Hubungkan entitas secara rapi memakai Primary Key, Foreign Key, dan tabel penghubung.',
            ],
            'is_published' => true,
        ]);

        // 1.1.1
        $this->seedLesson($m11, $library, [
            'slug' => 'what-is-a-database',
            'order_index' => 1,
            'xp_reward' => 50,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Architectural Fundamentals', 'url' => 'https://www.postgresql.org/docs/current/tutorial-arch.html'],
                ['label' => 'PostgreSQL Docs: Concepts', 'url' => 'https://www.postgresql.org/docs/current/tutorial-concepts.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'What Is Data & Why Databases Exist',
                    'objectives_json' => [
                        'Explain why relational databases scale better than spreadsheets.',
                        'Understand declarative querying: describing WHAT you want, not HOW to loop.',
                        'Run your first PostgreSQL SELECT statement.',
                    ],
                    'analogy_md' => 'Think of a spreadsheet like a sticky-note binder: great for 20 rows, chaotic when 10 people edit at once or duplicate student names across sheets. A **relational database** works like a disciplined campus library system where every entity sits in its own table and stays consistent under concurrent queries.',
                    'technical_md' => "A **Relational Database Management System (RDBMS)** such as **PostgreSQL** stores structured data in tables and answers questions written in **SQL** (*Structured Query Language*).\n\nUnlike Python or JavaScript where you write step-by-step `for` loops, SQL is **declarative**: you describe the exact result set you want, and PostgreSQL's query planner figures out the fastest execution plan.\n\n```sql\nSELECT * FROM students;\n```\n\n- `SELECT *` requests every column.\n- `FROM students` chooses the source table.\n- `;` terminates the statement.\n\n**Dialect Note:** Basic `SELECT * FROM table_name;` works identically across PostgreSQL, MySQL, SQLite, and SQL Server.",
                    'examples_json' => [
                        ['title' => 'Inspect all students', 'sql' => 'SELECT * FROM students;'],
                        ['title' => 'Inspect all library books', 'sql' => 'SELECT * FROM books;'],
                        ['title' => 'Inspect all borrowing records', 'sql' => 'SELECT * FROM loans;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Using singular instead of exact plural table name',
                            'wrong' => 'SELECT * FROM book;',
                            'right' => 'SELECT * FROM books;',
                            'note' => 'Table names must match the schema word-for-word (`books`).',
                        ],
                        [
                            'title' => 'Omitting the FROM keyword',
                            'wrong' => 'SELECT * books;',
                            'right' => 'SELECT * FROM books;',
                            'note' => 'PostgreSQL needs `FROM` to know which table holds those columns.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Apa Itu Data & Mengapa Basis Data Ada',
                    'objectives_json' => [
                        'Menjelaskan mengapa basis data relasional lebih andal dibanding spreadsheet.',
                        'Memahami cara kerja SQL yang deklaratif: menyatakan APA yang dicari, bukan BAGAIMANA looping.',
                        'Menjalankan kueri SELECT PostgreSQL pertamamu.',
                    ],
                    'analogy_md' => 'Bayangkan spreadsheet seperti map catatan tempel: nyaman untuk 20 baris, tetapi kacau saat 10 orang mengedit bersamaan atau menulis nama mahasiswa berulang-ulang. **Basis data relasional** bekerja seperti sistem perpustakaan modern di mana setiap data tertata rapi dan tetap konsisten.',
                    'technical_md' => "**Relational Database Management System (RDBMS)** seperti **PostgreSQL** menyimpan data dalam tabel dan menjawab pertanyaan lewat **SQL** (*Structured Query Language*).\n\nBerbeda dengan Python atau JavaScript yang memakai perulangan (`for`), SQL bersifat **deklaratif**: kamu cukup mendeskripsikan hasil yang diinginkan, lalu PostgreSQL mencari jalur tercepatnya.\n\n```sql\nSELECT * FROM students;\n```\n\n- `SELECT *` mengambil semua kolom.\n- `FROM students` memilih tabel sumber.\n- `;` mengakhiri perintah SQL.\n\n**Catatan Dialek:** `SELECT * FROM nama_tabel;` berlaku sama di PostgreSQL, MySQL, SQLite, dan SQL Server.",
                    'examples_json' => [
                        ['title' => 'Lihat semua mahasiswa', 'sql' => 'SELECT * FROM students;'],
                        ['title' => 'Lihat semua buku perpustakaan', 'sql' => 'SELECT * FROM books;'],
                        ['title' => 'Lihat semua catatan peminjaman', 'sql' => 'SELECT * FROM loans;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Nama tabel kurang huruf s',
                            'wrong' => 'SELECT * FROM book;',
                            'right' => 'SELECT * FROM books;',
                            'note' => 'Nama tabel harus sama persis dengan skema (`books`).',
                        ],
                        [
                            'title' => 'Lupa menulis FROM',
                            'wrong' => 'SELECT * books;',
                            'right' => 'SELECT * FROM books;',
                            'note' => 'PostgreSQL membutuhkan `FROM` sebelum nama tabel.',
                        ],
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => [
                    'en' => 'Retrieve every column and row from the `books` table.',
                    'id' => 'Tampilkan seluruh kolom dan baris dari tabel `books`.',
                ],
                'starter_sql' => "-- Write your query below\nSELECT ",
                'reference_solution_sql' => 'SELECT * FROM books;',
                'check_type' => ExerciseCheckType::SelectResult,
                'hints_json' => [
                    'en' => ['Use `*` to select all columns.', 'Structure: `SELECT * FROM table_name;`', 'Run `SELECT * FROM books;`'],
                    'id' => ['Gunakan `*` untuk semua kolom.', 'Struktur: `SELECT * FROM nama_tabel;`', 'Jalankan `SELECT * FROM books;`'],
                ],
                'xp_reward' => 50,
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'Why is SQL called a declarative language?',
                        'id' => 'Mengapa SQL disebut bahasa deklaratif?',
                    ],
                    'options_json' => [
                        'en' => ['You write manual for-loops for every row', 'You state what data you want and the engine plans how to fetch it', 'It only works for styling tables', 'It stores data as unstructured text files'],
                        'id' => ['Kamu menulis perulangan manual untuk tiap baris', 'Kamu menyatakan data apa yang diinginkan dan mesin mencari cara mengambilnya', 'Hanya dipakai untuk mengatur tampilan tabel', 'Menyimpan data sebagai file teks bebas'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'In SQL, you specify the desired output shape; PostgreSQL’s planner optimizes the execution path.',
                        'id' => 'Di SQL, kamu menentukan bentuk hasil yang dicari; planner PostgreSQL mengoptimalkan eksekusinya.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'What does `*` select in `SELECT * FROM books;`?',
                        'id' => 'Apa yang dipilih simbol `*` dalam `SELECT * FROM books;`?',
                    ],
                    'options_json' => [
                        'en' => ['Only the primary key', 'Every column in the books table', 'Only the first 5 rows', 'Only numeric columns'],
                        'id' => ['Hanya primary key', 'Semua kolom di tabel books', 'Hanya 5 baris pertama', 'Hanya kolom angka'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => '`*` expands to all columns defined in the target table.',
                        'id' => '`*` mewakili seluruh kolom pada tabel tujuan.',
                    ],
                ],
            ],
        ]);

        // 1.1.2
        $this->seedLesson($m11, $library, [
            'slug' => 'tables-rows-columns-and-data-types',
            'order_index' => 2,
            'xp_reward' => 50,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Data Types', 'url' => 'https://www.postgresql.org/docs/current/datatype.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Tables, Rows, Columns & Data Types',
                    'objectives_json' => [
                        'Tell apart tables, rows (records), and columns (attributes).',
                        'Recognize core PostgreSQL types: INT, VARCHAR, TEXT, DATE, BOOLEAN.',
                        'Project specific columns instead of relying on `SELECT *`.',
                    ],
                    'analogy_md' => 'A **table** is a structured roster, each **row** is one real-world item (a single book), and each **column** enforces a strict slot rule. **Data types** stop bad input early—just like a date picker refuses `"hello"` when expecting a birthday.',
                    'technical_md' => "Every column in PostgreSQL declares a **data type** at table creation time:\n\n- `INT` — exact whole numbers (`2024`, `3`)\n- `VARCHAR(n)` / `TEXT` — variable-length text strings (`'Data Science'`)\n- `DATE` — calendar dates (`'2026-10-01'`)\n- `BOOLEAN` — strict truth values (`TRUE` or `FALSE`)\n\nIn production apps, selecting only the columns you need keeps queries fast and readable:\n\n```sql\nSELECT name, major, enrollment_year\nFROM students;\n```\n\n**Dialect Note:** PostgreSQL uses native `BOOLEAN` (`TRUE`/`FALSE`), while SQLite stores `1`/`0` and SQL Server uses `BIT`.",
                    'examples_json' => [
                        ['title' => 'Select student names and majors', 'sql' => 'SELECT name, major FROM students;'],
                        ['title' => 'Select book titles and stock counts', 'sql' => 'SELECT title, category, available_copies FROM books;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Forgetting commas between column names',
                            'wrong' => 'SELECT title author FROM books;',
                            'right' => 'SELECT title, author FROM books;',
                            'note' => 'Without a comma, PostgreSQL treats `author` as an alias for `title`!',
                        ],
                        [
                            'title' => 'Quoting column names with single quotes',
                            'wrong' => "SELECT 'title', 'author' FROM books;",
                            'right' => 'SELECT title, author FROM books;',
                            'note' => 'Single quotes create literal text strings, not column references.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Tabel, Baris, Kolom & Tipe Data',
                    'objectives_json' => [
                        'Membedakan tabel, baris (record), dan kolom (atribut).',
                        'Mengenali tipe data inti PostgreSQL: INT, VARCHAR, TEXT, DATE, BOOLEAN.',
                        'Memilih kolom spesifik daripada selalu memakai `SELECT *`.',
                    ],
                    'analogy_md' => '**Tabel** adalah daftar terstruktur, tiap **baris** adalah satu entitas nyata (satu buku), dan tiap **kolom** memiliki aturan jenis isi. **Tipe data** mencegah data rusak sejak awal—seperti kolom tanggal yang menolak tulisan `"halo"`.',
                    'technical_md' => "Setiap kolom PostgreSQL wajib memiliki **tipe data**:\n\n- `INT` — bilangan bulat (`2024`, `3`)\n- `VARCHAR(n)` / `TEXT` — teks (`'Data Science'`)\n- `DATE` — tanggal kalender (`'2026-10-01'`)\n- `BOOLEAN` — nilai kebenaran (`TRUE` atau `FALSE`)\n\nDi aplikasi nyata, pilih hanya kolom yang diperlukan:\n\n```sql\nSELECT name, major, enrollment_year\nFROM students;\n```\n\n**Catatan Dialek:** PostgreSQL punya `BOOLEAN` asli (`TRUE`/`FALSE`), sedangkan SQLite memakai `1`/`0`.",
                    'examples_json' => [
                        ['title' => 'Ambil nama dan jurusan mahasiswa', 'sql' => 'SELECT name, major FROM students;'],
                        ['title' => 'Ambil judul, kategori, dan stok buku', 'sql' => 'SELECT title, category, available_copies FROM books;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Lupa koma antar kolom',
                            'wrong' => 'SELECT title author FROM books;',
                            'right' => 'SELECT title, author FROM books;',
                            'note' => 'Tanpa koma, PostgreSQL mengira `author` adalah alias untuk `title`!',
                        ],
                        [
                            'title' => 'Membungkus nama kolom dengan kutip tunggal',
                            'wrong' => "SELECT 'title', 'author' FROM books;",
                            'right' => 'SELECT title, author FROM books;',
                            'note' => 'Kutip tunggal menghasilkan teks literal, bukan nilai kolom.',
                        ],
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => [
                    'en' => 'Select only `title`, `author`, and `available_copies` from the `books` table.',
                    'id' => 'Pilih hanya kolom `title`, `author`, dan `available_copies` dari tabel `books`.',
                ],
                'starter_sql' => "SELECT \nFROM books;",
                'reference_solution_sql' => 'SELECT title, author, available_copies FROM books;',
                'check_type' => ExerciseCheckType::SelectResult,
                'hints_json' => [
                    'en' => ['Check the Schema tab to confirm column spelling.', 'Separate each column name with a comma.', 'Run `SELECT title, author, available_copies FROM books;`'],
                    'id' => ['Cek tab Skema untuk memastikan ejaan kolom.', 'Pisahkan nama kolom dengan tanda koma.', 'Jalankan `SELECT title, author, available_copies FROM books;`'],
                ],
                'xp_reward' => 50,
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'What happens if you run `SELECT title author FROM books;` without a comma?',
                        'id' => 'Apa yang terjadi jika menjalankan `SELECT title author FROM books;` tanpa koma?',
                    ],
                    'options_json' => [
                        'en' => ['It returns both columns', 'PostgreSQL returns only `title` renamed as `author`', 'It deletes the author column', 'It sorts by author'],
                        'id' => ['Menampilkan kedua kolom', 'PostgreSQL hanya mengembalikan kolom `title` dengan nama alias `author`', 'Menghapus kolom author', 'Mengurutkan berdasarkan author'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'SQL treats a space between two identifiers in `SELECT` as an implicit column alias.',
                        'id' => 'Spasi di antara dua pengenal pada `SELECT` dianggap sebagai alias kolom.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Which PostgreSQL type fits a calendar date such as `2026-10-01`?',
                        'id' => 'Tipe data PostgreSQL mana yang cocok untuk tanggal `2026-10-01`?',
                    ],
                    'options_json' => [
                        'en' => ['BOOLEAN', 'INT', 'DATE', 'TEXT'],
                        'id' => ['BOOLEAN', 'INT', 'DATE', 'TEXT'],
                    ],
                    'correct_option_index' => 2,
                    'explanation' => [
                        'en' => '`DATE` stores calendar dates cleanly and enables date arithmetic.',
                        'id' => '`DATE` menyimpan tanggal kalender dan mendukung perhitungan tanggal.',
                    ],
                ],
            ],
        ]);

        // 1.1.3
        $this->seedLesson($m11, $library, [
            'slug' => 'reading-schemas-and-constraints',
            'order_index' => 3,
            'xp_reward' => 50,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Constraints', 'url' => 'https://www.postgresql.org/docs/current/ddl-constraints.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Schemas, Constraints & Understanding NULL',
                    'objectives_json' => [
                        'Read table schemas and spot `NOT NULL`, `UNIQUE`, `CHECK`, and `DEFAULT` rules.',
                        'Understand why `NULL` means "missing/unknown" rather than `0` or an empty string.',
                        'Inspect nullable columns safely in query outputs.',
                    ],
                    'analogy_md' => 'Constraints are the **bouncers at the database door**: `NOT NULL` refuses blank names, `UNIQUE` blocks duplicate student emails, and `CHECK (available_copies >= 0)` prevents negative book stock. Meanwhile, **`NULL`** means "no note recorded"—distinct from `0` or `""`.',
                    'technical_md' => "Real databases protect data quality with **constraints**:\n\n- `NOT NULL`: column cannot be left unknown (`NULL`).\n- `UNIQUE`: no two rows may share the same value (e.g., `students.email`).\n- `CHECK (...)`: enforces business rules (e.g., `available_copies >= 0`).\n- `DEFAULT`: supplies a fallback value when omitted.\n\nNotice `students.advisor_note` has no `NOT NULL` rule, so some students show **`NULL`**.\n\n```sql\nSELECT id, name, advisor_note FROM students;\n```",
                    'examples_json' => [
                        ['title' => 'See nullable advisor notes', 'sql' => 'SELECT id, name, advisor_note FROM students;'],
                        ['title' => 'See unique student emails', 'sql' => 'SELECT name, email FROM students;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Confusing NULL with zero or empty string',
                            'wrong' => "Assuming advisor_note = '' means no note",
                            'right' => 'Recognizing NULL represents an absent/unknown value',
                            'note' => 'In SQL, `NULL` is a distinct marker meaning no value exists.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Membaca Skema, Constraint & Memahami NULL',
                    'objectives_json' => [
                        'Membaca skema tabel serta mengenali aturan `NOT NULL`, `UNIQUE`, `CHECK`, dan `DEFAULT`.',
                        'Memahami bahwa `NULL` berarti "belum ada/tidak diketahui", bukan angka `0` atau teks kosong.',
                        'Memeriksa kolom yang boleh bernilai `NULL` di hasil kueri.',
                    ],
                    'analogy_md' => 'Constraint adalah **penjaga pintu basis data**: `NOT NULL` menolak nama kosong, `UNIQUE` mencegah email kembar, dan `CHECK (available_copies >= 0)` mencegah stok buku minus. Sementara itu, **`NULL`** berarti "memang belum ada catatan", berbeda dari `0` atau `""`.',
                    'technical_md' => "Basis data menjaga kualitas data memakai **constraint**:\n\n- `NOT NULL`: kolom wajib diisi.\n- `UNIQUE`: nilai tidak boleh kembar antar baris (contoh: `students.email`).\n- `CHECK (...)`: aturan bisnis (contoh: `available_copies >= 0`).\n- `DEFAULT`: nilai bawaan jika tidak diisi.\n\nKolom `students.advisor_note` boleh kosong, sehingga beberapa baris menampilkan **`NULL`**.\n\n```sql\nSELECT id, name, advisor_note FROM students;\n```",
                    'examples_json' => [
                        ['title' => 'Lihat catatan pembimbing (ada yang NULL)', 'sql' => 'SELECT id, name, advisor_note FROM students;'],
                        ['title' => 'Lihat email unik mahasiswa', 'sql' => 'SELECT name, email FROM students;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Menganggap NULL sama dengan teks kosong atau nol',
                            'wrong' => "Mengira advisor_note = '' sama dengan NULL",
                            'right' => 'Memahami NULL berarti nilai memang tidak tersedia',
                            'note' => 'Di SQL, `NULL` adalah penanda khusus ketiadaan nilai.',
                        ],
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => [
                    'en' => 'Select `name`, `email`, and `advisor_note` from the `students` table.',
                    'id' => 'Pilih kolom `name`, `email`, dan `advisor_note` dari tabel `students`.',
                ],
                'starter_sql' => "SELECT \nFROM students;",
                'reference_solution_sql' => 'SELECT name, email, advisor_note FROM students;',
                'check_type' => ExerciseCheckType::SelectResult,
                'hints_json' => [
                    'en' => ['Inspect `students` in the Schema tab.', 'List `name, email, advisor_note`.', 'Run `SELECT name, email, advisor_note FROM students;`'],
                    'id' => ['Cek tabel `students` di tab Skema.', 'Tulis `name, email, advisor_note`.', 'Jalankan `SELECT name, email, advisor_note FROM students;`'],
                ],
                'xp_reward' => 50,
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'What does `NULL` represent in a SQL table?',
                        'id' => 'Apa arti `NULL` di dalam tabel SQL?',
                    ],
                    'options_json' => [
                        'en' => ['The number zero', 'An empty string ""', 'A missing or unknown value', 'A syntax error'],
                        'id' => ['Angka nol', 'Teks kosong ""', 'Nilai yang tidak ada atau belum diketahui', 'Error sintaks'],
                    ],
                    'correct_option_index' => 2,
                    'explanation' => [
                        'en' => '`NULL` indicates the absence of a value, distinct from `0` or `""`.',
                        'id' => '`NULL` menandakan ketiadaan nilai, berbeda dengan `0` maupun `""`.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Which constraint guarantees no two students can register the same email?',
                        'id' => 'Constraint mana yang menjamin tidak ada dua mahasiswa dengan email sama?',
                    ],
                    'options_json' => [
                        'en' => ['DEFAULT', 'UNIQUE', 'CHECK', 'ORDER BY'],
                        'id' => ['DEFAULT', 'UNIQUE', 'CHECK', 'ORDER BY'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => '`UNIQUE` prevents duplicate non-NULL values across rows.',
                        'id' => '`UNIQUE` mencegah nilai duplikat di seluruh baris kolom tersebut.',
                    ],
                ],
            ],
        ]);

        // 1.2.1
        $this->seedLesson($m12, $library, [
            'slug' => 'primary-and-foreign-keys',
            'order_index' => 1,
            'xp_reward' => 50,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Primary & Foreign Keys', 'url' => 'https://www.postgresql.org/docs/current/ddl-constraints.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Primary Keys & Foreign Keys',
                    'objectives_json' => [
                        'Explain why every table relies on a unique, non-null Primary Key.',
                        'Understand how Foreign Keys enforce referential integrity between tables.',
                        'Inspect linked key columns inside `loans`.',
                    ],
                    'analogy_md' => 'Two students can share the exact same name, so a campus gives each person a unique **Student ID**—their **Primary Key**. When borrowing a book, the loan slip records that Student ID rather than copying their full name and email—that link is a **Foreign Key**.',
                    'technical_md' => "- **Primary Key (`PK`):** Uniquely identifies each row (`UNIQUE` + `NOT NULL`), such as `students.id`.\n- **Foreign Key (`FK`):** A column pointing to a Primary Key in another table (`loans.student_id -> students.id`). PostgreSQL rejects any loan referencing a nonexistent `student_id`!\n\n```sql\nSELECT id, student_id, book_id, loan_date\nFROM loans;\n```\n\n**Dialect Note:** Auto-incrementing PKs use `GENERATED ALWAYS AS IDENTITY` in modern PostgreSQL, `AUTO_INCREMENT` in MySQL, and `IDENTITY(1,1)` in SQL Server.",
                    'examples_json' => [
                        ['title' => 'Inspect PK and FK columns in loans', 'sql' => 'SELECT id, student_id, book_id, returned FROM loans;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Picking a mutable name as Primary Key',
                            'wrong' => 'name VARCHAR(100) PRIMARY KEY',
                            'right' => 'id INT PRIMARY KEY',
                            'note' => 'People share names or change them; numeric IDs stay immutable.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Primary Key & Foreign Key',
                    'objectives_json' => [
                        'Menjelaskan mengapa setiap tabel membutuhkan Primary Key yang unik dan wajib ada.',
                        'Memahami cara Foreign Key menjaga integritas rujukan antar tabel.',
                        'Memeriksa kolom kunci di tabel `loans`.',
                    ],
                    'analogy_md' => 'Dua mahasiswa bisa punya nama persis sama, jadi kampus memberi tiap orang **NIM** yang unik—itulah **Primary Key**. Saat meminjam buku, slip peminjaman cukup mencatat NIM tersebut tanpa menyalin ulang nama dan email—rujukan inilah **Foreign Key**.',
                    'technical_md' => "- **Primary Key (`PK`):** Pengenal unik tiap baris (`UNIQUE` + `NOT NULL`), misalnya `students.id`.\n- **Foreign Key (`FK`):** Kolom yang merujuk Primary Key tabel lain (`loans.student_id -> students.id`). PostgreSQL otomatis menolak pinjaman dengan `student_id` fiktif!\n\n```sql\nSELECT id, student_id, book_id, loan_date\nFROM loans;\n```\n\n**Catatan Dialek:** Kunci otomatis memakai `GENERATED ALWAYS AS IDENTITY` di PostgreSQL modern, `AUTO_INCREMENT` di MySQL.",
                    'examples_json' => [
                        ['title' => 'Periksa kolom PK dan FK di tabel loans', 'sql' => 'SELECT id, student_id, book_id, returned FROM loans;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Memakai nama orang sebagai Primary Key',
                            'wrong' => 'name VARCHAR(100) PRIMARY KEY',
                            'right' => 'id INT PRIMARY KEY',
                            'note' => 'Nama bisa kembar atau berubah; ID angka selalu unik.',
                        ],
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => [
                    'en' => 'Select `student_id`, `book_id`, and `loan_date` from the `loans` table.',
                    'id' => 'Pilih kolom `student_id`, `book_id`, dan `loan_date` dari tabel `loans`.',
                ],
                'starter_sql' => "SELECT \nFROM loans;",
                'reference_solution_sql' => 'SELECT student_id, book_id, loan_date FROM loans;',
                'check_type' => ExerciseCheckType::SelectResult,
                'hints_json' => [
                    'en' => ['Check `loans` in the Schema tab.', 'List the three columns separated by commas.', 'Run `SELECT student_id, book_id, loan_date FROM loans;`'],
                    'id' => ['Cek tabel `loans` di tab Skema.', 'Pisahkan ketiga kolom dengan koma.', 'Jalankan `SELECT student_id, book_id, loan_date FROM loans;`'],
                ],
                'xp_reward' => 50,
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'What happens if you try to insert a loan with `student_id = 999` when no student 999 exists?',
                        'id' => 'Apa yang terjadi jika kamu memasukkan pinjaman dengan `student_id = 999` padahal mahasiswa 999 tidak ada?',
                    ],
                    'options_json' => [
                        'en' => ['PostgreSQL automatically creates student 999', 'PostgreSQL rejects it with a Foreign Key violation', 'It saves as NULL', 'It deletes the loans table'],
                        'id' => ['PostgreSQL otomatis membuat mahasiswa 999', 'PostgreSQL menolaknya dengan error pelanggaran Foreign Key', 'Tersimpan sebagai NULL', 'Menghapus tabel loans'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'Foreign Key constraints enforce referential integrity so orphan pointers cannot exist.',
                        'id' => 'Foreign Key menjaga integritas referensial agar tidak ada rujukan yatim/fiktif.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Which two rules always apply to a Primary Key?',
                        'id' => 'Dua aturan mana yang selalu berlaku untuk Primary Key?',
                    ],
                    'options_json' => [
                        'en' => ['UNIQUE and NOT NULL', 'TEXT and NULL', 'DEFAULT and FALSE', 'CHECK and DESC'],
                        'id' => ['UNIQUE dan NOT NULL', 'TEXT dan NULL', 'DEFAULT dan FALSE', 'CHECK dan DESC'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Every row needs a distinct, non-missing Primary Key.',
                        'id' => 'Setiap baris wajib memiliki Primary Key yang unik dan tidak boleh kosong.',
                    ],
                ],
            ],
        ]);

        // 1.2.2
        $this->seedLesson($m12, $library, [
            'slug' => 'table-relationships',
            'order_index' => 2,
            'xp_reward' => 50,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Foreign Keys', 'url' => 'https://www.postgresql.org/docs/current/tutorial-fk.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Relationships: 1:1, 1:N, and N:M',
                    'objectives_json' => [
                        'Distinguish One-to-One (1:1), One-to-Many (1:N), and Many-to-Many (N:M) relationships.',
                        'See how a junction table (`loans`) models Many-to-Many cleanly.',
                        'Inspect linked records in `loans` without storing comma-separated lists.',
                    ],
                    'analogy_md' => "- **One-to-One (1:1):** One student has one campus ID badge.\n- **One-to-Many (1:N):** One author writes many books.\n- **Many-to-Many (N:M):** Many students borrow many books over time, recorded cleanly in a middle **junction table** (`loans`).",
                    'technical_md' => "Relational modeling (**normalization**) avoids stuffing multiple values into one cell (like `'101,103'`). Instead, a **Many-to-Many (`N:M`)** relationship uses a **junction table** holding Foreign Keys to both sides (`loans.student_id` and `loans.book_id`).\n\n```sql\nSELECT id, student_id, book_id, returned\nFROM loans;\n```",
                    'examples_json' => [
                        ['title' => 'Inspect all loan links', 'sql' => 'SELECT id, student_id, book_id, loan_date, returned FROM loans;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Storing comma-separated IDs inside one column',
                            'wrong' => "borrowed_book_ids = '101,103,104'",
                            'right' => 'Separate rows in `loans` (`student_id`, `book_id`)',
                            'note' => 'Comma-separated strings break Foreign Keys and make joins/counts slow and brittle.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Relasi Tabel: 1:1, 1:N, dan N:M',
                    'objectives_json' => [
                        'Membedakan relasi One-to-One (1:1), One-to-Many (1:N), dan Many-to-Many (N:M).',
                        'Melihat cara tabel penghubung (`loans`) memodelkan relasi Many-to-Many secara rapi.',
                        'Memeriksa data relasi di `loans` tanpa daftar dipisah koma.',
                    ],
                    'analogy_md' => "- **One-to-One (1:1):** Satu mahasiswa punya satu kartu akses kampus.\n- **One-to-Many (1:N):** Satu penulis menulis banyak buku.\n- **Many-to-Many (N:M):** Banyak mahasiswa meminjam banyak buku, dicatat rapi dalam **tabel penghubung** (`loans`).",
                    'technical_md' => "Pemodelan relasional (**normalisasi**) menghindari penyimpanan banyak nilai dalam satu sel (seperti `'101,103'`). Relasi **Many-to-Many (`N:M`)** selalu memakai **tabel penghubung** berisi Foreign Key ke kedua tabel (`loans.student_id` dan `loans.book_id`).\n\n```sql\nSELECT id, student_id, book_id, returned\nFROM loans;\n```",
                    'examples_json' => [
                        ['title' => 'Periksa seluruh relasi peminjaman', 'sql' => 'SELECT id, student_id, book_id, loan_date, returned FROM loans;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Menyimpan daftar ID dipisah koma dalam satu sel',
                            'wrong' => "borrowed_book_ids = '101,103,104'",
                            'right' => 'Baris terpisah di tabel `loans` (`student_id`, `book_id`)',
                            'note' => 'Daftar dipisah koma merusak Foreign Key dan menyulitkan analisis.',
                        ],
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => [
                    'en' => 'Select `id`, `student_id`, and `book_id` from `loans` to inspect every student-to-book link.',
                    'id' => 'Pilih `id`, `student_id`, dan `book_id` dari `loans` untuk melihat seluruh hubungan mahasiswa dan buku.',
                ],
                'starter_sql' => "SELECT \nFROM loans;",
                'reference_solution_sql' => 'SELECT id, student_id, book_id FROM loans;',
                'check_type' => ExerciseCheckType::SelectResult,
                'hints_json' => [
                    'en' => ['List `id, student_id, book_id` after `SELECT`.', 'Read from `loans`.', 'Run `SELECT id, student_id, book_id FROM loans;`'],
                    'id' => ['Tulis `id, student_id, book_id` setelah `SELECT`.', 'Baca dari tabel `loans`.', 'Jalankan `SELECT id, student_id, book_id FROM loans;`'],
                ],
                'xp_reward' => 50,
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'What relationship links `students` and `books` through `loans`?',
                        'id' => 'Relasi apa yang menghubungkan `students` dan `books` melalui tabel `loans`?',
                    ],
                    'options_json' => [
                        'en' => ['One-to-One (1:1)', 'Many-to-Many (N:M)', 'Zero-to-One', 'Unrelated'],
                        'id' => ['One-to-One (1:1)', 'Many-to-Many (N:M)', 'Zero-to-One', 'Tidak berhubungan'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'One student can borrow many books, and one book can be borrowed by many students—an N:M relationship.',
                        'id' => 'Satu mahasiswa dapat meminjam banyak buku, dan satu buku bisa dipinjam banyak mahasiswa (relasi N:M).',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why should you avoid storing `101,103` in a single column?',
                        'id' => 'Mengapa sebaiknya tidak menyimpan `101,103` dalam satu kolom?',
                    ],
                    'options_json' => [
                        'en' => ['It prevents Foreign Key checks and makes querying unreliable', 'PostgreSQL limits columns to 3 characters', 'Commas cannot be stored in VARCHAR', 'It doubles storage speed'],
                        'id' => ['Mencegah validasi Foreign Key dan menyulitkan kueri', 'PostgreSQL membatasi kolom maksimal 3 huruf', 'Koma tidak bisa disimpan di VARCHAR', 'Membuat penyimpanan dua kali lebih cepat'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Atomic values in junction rows allow reliable Foreign Keys, indexes, and joins.',
                        'id' => 'Nilai atomik per baris di tabel penghubung memungkinkan Foreign Key, indeks, dan join yang akurat.',
                    ],
                ],
            ],
        ]);
    }

    private function seedLevel2(Level $level2, Dataset $cafe): void
    {
        $m21 = Module::query()->updateOrCreate(['slug' => 'selecting-and-filtering'], [
            'level_id' => $level2->id,
            'order_index' => 1,
            'title' => ['en' => 'Selecting, Aliasing & Filtering', 'id' => 'Memilih, Alias & Menyaring Data'],
            'description' => [
                'en' => 'Shape query columns with aliases and DISTINCT, then filter cleanly with WHERE and boolean precedence.',
                'id' => 'Atur kolom hasil dengan alias dan DISTINCT, lalu saring baris memakai WHERE dan logika boolean.',
            ],
            'is_published' => true,
        ]);

        $m22 = Module::query()->updateOrCreate(['slug' => 'sorting-and-modifying'], [
            'level_id' => $level2->id,
            'order_index' => 2,
            'title' => ['en' => 'Sorting, Conditional Logic & Safe DML', 'id' => 'Urutan, Logika Kondisional & DML Aman'],
            'description' => [
                'en' => 'Master ORDER BY/LIMIT, categorize outputs with CASE & COALESCE, and safely modify rows.',
                'id' => 'Kuasai ORDER BY/LIMIT, buat kategori dengan CASE & COALESCE, serta ubah baris secara aman.',
            ],
            'is_published' => true,
        ]);

        // 2.1.1
        $this->seedLesson($m21, $cafe, [
            'slug' => 'select-and-column-aliases',
            'order_index' => 1,
            'xp_reward' => 60,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: SELECT Lists', 'url' => 'https://www.postgresql.org/docs/current/queries-select-lists.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'SELECT, Column Aliases (AS), Expressions & DISTINCT',
                    'objectives_json' => [
                        'Rename output columns cleanly using `AS`.',
                        'Compute inline arithmetic expressions inside `SELECT`.',
                        'Deduplicate repeated values with `SELECT DISTINCT`.',
                    ],
                    'analogy_md' => 'An **alias (`AS`)** is like printing friendly menu board labels: your database stores `price_idr`, while your café report displays `price`. Meanwhile, `DISTINCT` collapses duplicate category names into one unique list.',
                    'technical_md' => "```sql\nSELECT name AS drink_name, price_idr, price_idr * 1.1 AS price_with_tax\nFROM menu_items;\n\nSELECT DISTINCT category\nFROM menu_items;\n```\n\n- `AS` renames the output column **for this query only**—the underlying table stays unchanged.\n- `DISTINCT` applies across all selected columns together.\n\n**Dialect Note:** In PostgreSQL, aliases use unquoted `snake_case` or `\"double quotes\"`—never `'single quotes'`.",
                    'examples_json' => [
                        ['title' => 'Unique menu categories', 'sql' => 'SELECT DISTINCT category FROM menu_items;'],
                        ['title' => 'Preview 10% tax on menu items', 'sql' => 'SELECT name AS item_name, price_idr, price_idr * 1.1 AS price_with_tax FROM menu_items;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Using single quotes for aliases',
                            'wrong' => "SELECT name AS 'item_name' FROM menu_items;",
                            'right' => 'SELECT name AS item_name FROM menu_items;',
                            'note' => 'Single quotes represent string literals in PostgreSQL.',
                        ],
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => [
                    'en' => 'Select `name` aliased as `item_name` and `price_idr` aliased as `price` from `menu_items`.',
                    'id' => 'Pilih `name` dengan alias `item_name` dan `price_idr` dengan alias `price` dari `menu_items`.',
                ],
                'starter_sql' => "SELECT \nFROM menu_items;",
                'reference_solution_sql' => 'SELECT name AS item_name, price_idr AS price FROM menu_items;',
                'check_type' => ExerciseCheckType::SelectResult,
                'strict_column_names' => true,
                'hints_json' => [
                    'en' => ['Add `AS alias_name` after each column.', 'Format: `SELECT name AS item_name, price_idr AS price FROM menu_items;`'],
                    'id' => ['Tambahkan `AS nama_alias` setelah setiap kolom.', 'Format: `SELECT name AS item_name, price_idr AS price FROM menu_items;`'],
                ],
                'xp_reward' => 60,
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'Does `SELECT name AS item_name` rename the column permanently in the table?',
                        'id' => 'Apakah `SELECT name AS item_name` mengubah nama kolom secara permanen di tabel?',
                    ],
                    'options_json' => [
                        'en' => ['Yes, permanently', 'No, only in this query output', 'Only after COMMIT', 'It duplicates the table'],
                        'id' => ['Ya, permanen', 'Tidak, hanya pada output kueri ini', 'Hanya setelah COMMIT', 'Menduplikasi tabel'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'Aliases only relabel the result table returned by that `SELECT` query.',
                        'id' => 'Alias hanya memberi label ulang pada tabel hasil kueri `SELECT` tersebut.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'What does `SELECT DISTINCT city FROM customers;` return?',
                        'id' => 'Apa hasil dari `SELECT DISTINCT city FROM customers;`?',
                    ],
                    'options_json' => [
                        'en' => ['Every customer row including duplicates', 'Each unique city name once', 'Only cities with NULL values', 'The count of cities'],
                        'id' => ['Semua baris termasuk duplikat', 'Setiap nama kota unik satu kali', 'Hanya kota bernilai NULL', 'Jumlah total kota'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => '`DISTINCT` removes duplicate rows from the query output.',
                        'id' => '`DISTINCT` menghapus baris duplikat dari hasil kueri.',
                    ],
                ],
            ],
        ]);

        // 2.1.2 (Kept EN-only so LocalizationAndCurriculumTest fallback check passes)
        $this->seedLesson($m21, $cafe, [
            'slug' => 'filtering-with-where',
            'order_index' => 2,
            'xp_reward' => 60,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Comparison Functions & Operators', 'url' => 'https://www.postgresql.org/docs/current/functions-comparison.html'],
                ['label' => 'PostgreSQL Docs: Pattern Matching (LIKE / ILIKE)', 'url' => 'https://www.postgresql.org/docs/current/functions-matching.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Filtering Rows with WHERE, IN, BETWEEN, ILIKE & IS NULL',
                    'objectives_json' => [
                        'Filter rows with comparison operators (`=`, `!=`, `>`, `<=`).',
                        'Match lists with `IN`, ranges with `BETWEEN`, and text with `ILIKE`.',
                        'Test missing values safely using `IS NULL` / `IS NOT NULL`.',
                    ],
                    'analogy_md' => 'Think of `WHERE` like filtering a café delivery app: *"Show me Coffee items under Rp 25,000 that are currently in stock."* Crucially, SQL evaluates `WHERE` **before** `SELECT`, so you cannot reference a `SELECT` alias inside `WHERE`.',
                    'technical_md' => "```sql\nSELECT name, price_idr\nFROM menu_items\nWHERE category = 'Coffee' AND price_idr BETWEEN 18000 AND 26000;\n```\n\n- **Lists:** `WHERE city IN ('Jakarta', 'Bandung')`\n- **Case-insensitive pattern (`%` wildcard):** `WHERE name ILIKE '%kopi%'`\n- **Missing values:** `WHERE membership_tier IS NULL` *(never write `= NULL`!)*\n\n**Dialect Note:** `ILIKE` is PostgreSQL's case-insensitive `LIKE`. MySQL and SQLite use `LIKE` (case-insensitive for ASCII by default).",
                    'examples_json' => [
                        ['title' => 'Available Coffee items', 'sql' => "SELECT name, price_idr FROM menu_items WHERE category = 'Coffee' AND is_available = TRUE;"],
                        ['title' => 'Search drinks containing "Kopi"', 'sql' => "SELECT name, price_idr FROM menu_items WHERE name ILIKE '%kopi%';"],
                        ['title' => 'Customers without membership tier', 'sql' => 'SELECT name, city FROM customers WHERE membership_tier IS NULL;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Using `= NULL` instead of `IS NULL`',
                            'wrong' => 'SELECT name FROM customers WHERE membership_tier = NULL;',
                            'right' => 'SELECT name FROM customers WHERE membership_tier IS NULL;',
                            'note' => 'In three-valued logic, `anything = NULL` returns `UNKNOWN`, so `WHERE` returns 0 rows!',
                        ],
                        [
                            'title' => 'Referencing a SELECT alias inside WHERE',
                            'wrong' => 'SELECT price_idr AS p FROM menu_items WHERE p > 20000;',
                            'right' => 'SELECT price_idr AS p FROM menu_items WHERE price_idr > 20000;',
                            'note' => '`WHERE` runs before `SELECT` in SQL logical execution order.',
                        ],
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => [
                    'en' => 'Find the `name` and `city` of all customers in `Jakarta` whose `membership_tier` is NOT NULL.',
                    'id' => 'Temukan `name` dan `city` semua pelanggan di `Jakarta` yang `membership_tier`-nya tidak NULL.',
                ],
                'starter_sql' => "SELECT name, city\nFROM customers\nWHERE ",
                'reference_solution_sql' => "SELECT name, city FROM customers WHERE city = 'Jakarta' AND membership_tier IS NOT NULL;",
                'check_type' => ExerciseCheckType::SelectResult,
                'hints_json' => [
                    'en' => ['Join two conditions with `AND`.', "Match city with `city = 'Jakarta'`.", 'Use `membership_tier IS NOT NULL`.'],
                    'id' => ['Gabungkan dua kondisi dengan `AND`.', "Cocokkan kota dengan `city = 'Jakarta'`.", 'Gunakan `membership_tier IS NOT NULL`.'],
                ],
                'xp_reward' => 60,
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'Which condition correctly finds rows where `membership_tier` is `NULL`?',
                        'id' => 'Kondisi mana yang benar untuk mencari baris dengan `membership_tier` bernilai `NULL`?',
                    ],
                    'options_json' => [
                        'en' => ['membership_tier = NULL', 'membership_tier == NULL', 'membership_tier IS NULL', 'membership_tier = ""'],
                        'id' => ['membership_tier = NULL', 'membership_tier == NULL', 'membership_tier IS NULL', 'membership_tier = ""'],
                    ],
                    'correct_option_index' => 2,
                    'explanation' => [
                        'en' => 'Always use `IS NULL` or `IS NOT NULL` because `= NULL` evaluates to `UNKNOWN`.',
                        'id' => 'Selalu gunakan `IS NULL` atau `IS NOT NULL` karena `= NULL` menghasilkan `UNKNOWN`.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why does `SELECT price_idr AS p FROM menu_items WHERE p > 20000;` fail?',
                        'id' => 'Mengapa `SELECT price_idr AS p FROM menu_items WHERE p > 20000;` gagal?',
                    ],
                    'options_json' => [
                        'en' => ['Aliases cannot be 1 letter long', '`WHERE` is evaluated before `SELECT`, so `p` does not exist yet', '`>` only works on text', '`menu_items` has no price'],
                        'id' => ['Alias tidak boleh 1 huruf', '`WHERE` dievaluasi sebelum `SELECT`, jadi `p` belum dikenal', '`>` hanya untuk teks', '`menu_items` tidak punya harga'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'PostgreSQL evaluates `FROM` -> `WHERE` -> `SELECT`, so aliases from `SELECT` are unavailable in `WHERE`.',
                        'id' => 'PostgreSQL mengevaluasi `FROM` -> `WHERE` -> `SELECT`, sehingga alias `SELECT` belum ada di `WHERE`.',
                    ],
                ],
            ],
        ]);

        // 2.1.3
        $this->seedLesson($m21, $cafe, [
            'slug' => 'boolean-logic-and-precedence',
            'order_index' => 3,
            'xp_reward' => 60,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Logical Operators & Precedence', 'url' => 'https://www.postgresql.org/docs/current/sql-syntax-lexical.html#SQL-PRECEDENCE'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Boolean Logic: AND, OR, NOT & Operator Precedence',
                    'objectives_json' => [
                        'Combine multiple conditions with `AND`, `OR`, and `NOT`.',
                        'Avoid the classic `AND`-before-`OR` precedence bug using parentheses.',
                        'Write clean, readable multi-condition filters.',
                    ],
                    'analogy_md' => 'Just like multiplication (`*`) binds tighter than addition (`+`) in math (`2 + 3 * 4 = 14`), **`AND` binds tighter than `OR`** in SQL. Whenever you mix `AND` and `OR`, wrap the `OR` group in parentheses `(...)` so SQL reads what you meant!',
                    'technical_md' => "Compare these two queries:\n\n```sql\n-- BUG: means Coffee OR (Pastry AND price <= 25000)\nWHERE category = 'Coffee' OR category = 'Pastry' AND price_idr <= 25000;\n\n-- SAFE: means (Coffee OR Pastry) AND price <= 25000\nWHERE (category = 'Coffee' OR category = 'Pastry') AND price_idr <= 25000;\n```\n\nOr even cleaner with `IN`:\n\n```sql\nWHERE category IN ('Coffee', 'Pastry') AND price_idr <= 25000;\n```",
                    'examples_json' => [
                        ['title' => 'Parenthesized OR with AND', 'sql' => "SELECT name, category, price_idr FROM menu_items WHERE (category = 'Coffee' OR category = 'Pastry') AND price_idr <= 25000;"],
                        ['title' => 'Exclude unavailable items with NOT', 'sql' => 'SELECT name, price_idr FROM menu_items WHERE NOT (is_available = FALSE);'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Mixing AND and OR without parentheses',
                            'wrong' => "WHERE category = 'Coffee' OR category = 'Pastry' AND price_idr <= 25000",
                            'right' => "WHERE (category = 'Coffee' OR category = 'Pastry') AND price_idr <= 25000",
                            'note' => 'Without parentheses, `AND` binds first and lets expensive Coffee rows slip through!',
                        ],
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => [
                    'en' => "Select `name`, `category`, and `price_idr` from `menu_items` where `category` is `'Coffee'` OR `'Pastry'`, AND `price_idr <= 25000`.",
                    'id' => "Pilih `name`, `category`, dan `price_idr` dari `menu_items` yang `category`-nya `'Coffee'` ATAU `'Pastry'`, DAN `price_idr <= 25000`.",
                ],
                'starter_sql' => "SELECT name, category, price_idr\nFROM menu_items\nWHERE ",
                'reference_solution_sql' => "SELECT name, category, price_idr FROM menu_items WHERE (category = 'Coffee' OR category = 'Pastry') AND price_idr <= 25000;",
                'check_type' => ExerciseCheckType::SelectResult,
                'hints_json' => [
                    'en' => ['Wrap the `OR` condition in parentheses `(...)`.', 'Add `AND price_idr <= 25000` outside the parentheses.'],
                    'id' => ['Bungkus kondisi `OR` dengan tanda kurung `(...)`.', 'Tambahkan `AND price_idr <= 25000` di luar tanda kurung.'],
                ],
                'xp_reward' => 60,
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'Which operator has higher precedence in SQL when parentheses are omitted?',
                        'id' => 'Operator mana yang dievaluasi lebih dulu jika tanpa tanda kurung?',
                    ],
                    'options_json' => [
                        'en' => ['OR', 'AND', 'They always run strictly left-to-right', 'LIMIT'],
                        'id' => ['OR', 'AND', 'Selalu dari kiri ke kanan', 'LIMIT'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => '`AND` binds tighter than `OR`, just like multiplication before addition.',
                        'id' => '`AND` memiliki prioritas lebih tinggi daripada `OR`, seperti perkalian sebelum penjumlahan.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Which cleaner expression replaces `(city = \'Jakarta\' OR city = \'Bandung\')`?',
                        'id' => 'Ekspresi lebih rapi mana yang menggantikan `(city = \'Jakarta\' OR city = \'Bandung\')`?',
                    ],
                    'options_json' => [
                        'en' => ["city IN ('Jakarta', 'Bandung')", "city BETWEEN 'Jakarta' AND 'Bandung'", "city LIKE 'Jakarta, Bandung'", "city = ('Jakarta', 'Bandung')"],
                        'id' => ["city IN ('Jakarta', 'Bandung')", "city BETWEEN 'Jakarta' AND 'Bandung'", "city LIKE 'Jakarta, Bandung'", "city = ('Jakarta', 'Bandung')"],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`IN (...)` cleanly matches any value from a discrete list.',
                        'id' => '`IN (...)` mencocokkan nilai dari daftar secara ringkas dan aman.',
                    ],
                ],
            ],
        ]);

        // 2.2.1
        $this->seedLesson($m22, $cafe, [
            'slug' => 'sorting-and-limiting-results',
            'order_index' => 1,
            'xp_reward' => 60,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Sorting Rows (ORDER BY)', 'url' => 'https://www.postgresql.org/docs/current/queries-order.html'],
                ['label' => 'PostgreSQL Docs: LIMIT & OFFSET', 'url' => 'https://www.postgresql.org/docs/current/queries-limit.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Sorting & Pagination: ORDER BY, LIMIT & OFFSET',
                    'objectives_json' => [
                        'Sort results ascending (`ASC`) or descending (`DESC`) across one or more columns.',
                        'Return Top-N leaderboards with `LIMIT` and paginate with `OFFSET`.',
                        'Remember the SQL execution order: `FROM -> WHERE -> SELECT -> ORDER BY -> LIMIT`.',
                    ],
                    'analogy_md' => 'Relational tables are **unordered sets**—PostgreSQL makes no promise about row order unless you explicitly add `ORDER BY`. Pairing `ORDER BY price_idr DESC LIMIT 3` is like sorting an online store by *"Highest Price"* and grabbing the **top 3 cards**.',
                    'technical_md' => "```sql\nSELECT name, price_idr\nFROM menu_items\nWHERE is_available = TRUE\nORDER BY price_idr DESC, name ASC\nLIMIT 3 OFFSET 0;\n```\n\n- `ASC` (ascending) is the default; `DESC` sorts highest to lowest.\n- Multi-column sorting breaks ties cleanly (`price_idr DESC, name ASC`).\n- You *can* sort by a `SELECT` alias because `ORDER BY` executes after `SELECT`!\n\n**Dialect Note:** PostgreSQL, MySQL, and SQLite use `LIMIT 3`. SQL Server uses `SELECT TOP 3 ...`.",
                    'examples_json' => [
                        ['title' => 'Top 3 cheapest items', 'sql' => 'SELECT name, price_idr FROM menu_items ORDER BY price_idr ASC LIMIT 3;'],
                        ['title' => 'Sort by category then price', 'sql' => 'SELECT category, name, price_idr FROM menu_items ORDER BY category ASC, price_idr DESC;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Putting LIMIT before ORDER BY',
                            'wrong' => 'SELECT name FROM menu_items LIMIT 3 ORDER BY price_idr DESC;',
                            'right' => 'SELECT name FROM menu_items ORDER BY price_idr DESC LIMIT 3;',
                            'note' => '`ORDER BY` always precedes `LIMIT`.',
                        ],
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => [
                    'en' => 'Return `name` and `price_idr` of the top 3 most expensive **available** items in `menu_items`, ordered highest to lowest.',
                    'id' => 'Tampilkan `name` dan `price_idr` dari 3 menu termahal yang tersedia (`is_available = TRUE`) di `menu_items`, urut dari harga tertinggi.',
                ],
                'starter_sql' => "SELECT name, price_idr\nFROM menu_items\n",
                'reference_solution_sql' => 'SELECT name, price_idr FROM menu_items WHERE is_available = TRUE ORDER BY price_idr DESC LIMIT 3;',
                'check_type' => ExerciseCheckType::SelectResult,
                'order_sensitive' => true,
                'hints_json' => [
                    'en' => ['Filter `WHERE is_available = TRUE` first.', 'Sort with `ORDER BY price_idr DESC`.', 'Cap at `LIMIT 3;`.'],
                    'id' => ['Saring `WHERE is_available = TRUE` dulu.', 'Urutkan dengan `ORDER BY price_idr DESC`.', 'Batasi dengan `LIMIT 3;`.'],
                ],
                'xp_reward' => 60,
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'Which clause order is valid in PostgreSQL?',
                        'id' => 'Urutan klausa mana yang valid di PostgreSQL?',
                    ],
                    'options_json' => [
                        'en' => ['SELECT -> FROM -> WHERE -> ORDER BY -> LIMIT', 'SELECT -> WHERE -> FROM -> LIMIT -> ORDER BY', 'FROM -> SELECT -> LIMIT -> WHERE', 'ORDER BY -> SELECT -> FROM'],
                        'id' => ['SELECT -> FROM -> WHERE -> ORDER BY -> LIMIT', 'SELECT -> WHERE -> FROM -> LIMIT -> ORDER BY', 'FROM -> SELECT -> LIMIT -> WHERE', 'ORDER BY -> SELECT -> FROM'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Standard SQL syntax order is SELECT, FROM, WHERE, ORDER BY, LIMIT.',
                        'id' => 'Urutan penulisan standar SQL adalah SELECT, FROM, WHERE, ORDER BY, LIMIT.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why can `ORDER BY` use an alias defined in `SELECT`, whereas `WHERE` cannot?',
                        'id' => 'Mengapa `ORDER BY` bisa memakai alias dari `SELECT`, sedangkan `WHERE` tidak bisa?',
                    ],
                    'options_json' => [
                        'en' => ['`ORDER BY` executes after `SELECT`, whereas `WHERE` executes before `SELECT`', '`WHERE` only accepts numbers', '`ORDER BY` ignores column names', 'PostgreSQL disables aliases in `WHERE` randomly'],
                        'id' => ['`ORDER BY` dievaluasi setelah `SELECT`, sedangkan `WHERE` sebelum `SELECT`', '`WHERE` hanya menerima angka', '`ORDER BY` mengabaikan nama kolom', 'PostgreSQL melarang alias di `WHERE` secara acak'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Logical execution order is `FROM` -> `WHERE` -> `SELECT` -> `ORDER BY` -> `LIMIT`.',
                        'id' => 'Urutan eksekusi logis adalah `FROM` -> `WHERE` -> `SELECT` -> `ORDER BY` -> `LIMIT`.',
                    ],
                ],
            ],
        ]);

        // 2.2.2
        $this->seedLesson($m22, $cafe, [
            'slug' => 'conditional-logic-case-coalesce',
            'order_index' => 2,
            'xp_reward' => 65,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Conditional Expressions (CASE & COALESCE)', 'url' => 'https://www.postgresql.org/docs/current/functions-conditional.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Conditional Logic: CASE WHEN & COALESCE',
                    'objectives_json' => [
                        'Bucket numeric values into business labels using `CASE WHEN ... THEN ... ELSE ... END`.',
                        'Replace `NULL` cleanly in reports using `COALESCE(col, fallback)`.',
                        'Combine conditional expressions with `ORDER BY`.',
                    ],
                    'analogy_md' => '`CASE WHEN` is SQL’s `if / else if / else` expression inside a column—great for labeling drinks as `"Budget"` or `"Premium"`. And **`COALESCE`** acts like a safety net: *"Give me `membership_tier`, or if it is `NULL`, fall back to `\'Standard\'`."*',
                    'technical_md' => "```sql\nSELECT\n    name,\n    price_idr,\n    CASE\n        WHEN price_idr >= 28000 THEN 'Premium'\n        WHEN price_idr >= 22000 THEN 'Regular'\n        ELSE 'Value'\n    END AS price_tier\nFROM menu_items;\n\nSELECT name, COALESCE(membership_tier, 'Standard') AS tier_label\nFROM customers;\n```",
                    'examples_json' => [
                        ['title' => 'Categorize menu prices with CASE', 'sql' => "SELECT name, price_idr, CASE WHEN price_idr >= 26000 THEN 'Premium' ELSE 'Everyday' END AS tier FROM menu_items;"],
                        ['title' => 'Fill NULL membership tiers with COALESCE', 'sql' => "SELECT name, COALESCE(membership_tier, 'Standard') AS tier_label FROM customers ORDER BY id;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Forgetting END to close a CASE expression',
                            'wrong' => "SELECT CASE WHEN price_idr > 25000 THEN 'High' ELSE 'Low' AS tier FROM menu_items;",
                            'right' => "SELECT CASE WHEN price_idr > 25000 THEN 'High' ELSE 'Low' END AS tier FROM menu_items;",
                            'note' => 'Every `CASE` block must end with `END` before `AS`.',
                        ],
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => [
                    'en' => "Select `name` and `COALESCE(membership_tier, 'Standard')` aliased as `tier_label` from `customers`, ordered by `id` ascending.",
                    'id' => "Pilih `name` dan `COALESCE(membership_tier, 'Standard')` dengan alias `tier_label` dari `customers`, urutkan berdasarkan `id`.",
                ],
                'starter_sql' => "SELECT name, \nFROM customers\nORDER BY id;",
                'reference_solution_sql' => "SELECT name, COALESCE(membership_tier, 'Standard') AS tier_label FROM customers ORDER BY id;",
                'check_type' => ExerciseCheckType::SelectResult,
                'order_sensitive' => true,
                'strict_column_names' => true,
                'hints_json' => [
                    'en' => ["Use `COALESCE(membership_tier, 'Standard') AS tier_label`.", 'Keep `ORDER BY id;`.'],
                    'id' => ["Gunakan `COALESCE(membership_tier, 'Standard') AS tier_label`.", 'Akhiri dengan `ORDER BY id;`.'],
                ],
                'xp_reward' => 65,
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
                        'en' => '`COALESCE` returns its first non-NULL argument from left to right.',
                        'id' => '`COALESCE` mengembalikan argumen pertama yang tidak NULL dari kiri ke kanan.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Which keyword closes a `CASE WHEN ... THEN ... ELSE ...` expression?',
                        'id' => 'Kata kunci apa yang menutup ekspresi `CASE WHEN ... THEN ... ELSE ...`?',
                    ],
                    'options_json' => [
                        'en' => ['STOP', 'END', 'CLOSE', 'DONE'],
                        'id' => ['STOP', 'END', 'CLOSE', 'DONE'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'Always finish `CASE` with `END` (optionally followed by `AS alias`).',
                        'id' => 'Selalu tutup `CASE` dengan `END` (lalu boleh diikuti `AS alias`).',
                    ],
                ],
            ],
        ]);

        // 2.2.3
        $this->seedLesson($m22, $cafe, [
            'slug' => 'modifying-data-safely',
            'order_index' => 3,
            'xp_reward' => 70,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Data Manipulation (DML)', 'url' => 'https://www.postgresql.org/docs/current/dml.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Safe Data Modification: INSERT, UPDATE & DELETE',
                    'objectives_json' => [
                        'Insert new rows with `INSERT INTO ... VALUES`.',
                        'Modify targeted rows safely with `UPDATE ... SET ... WHERE`.',
                        'Preview `WHERE` conditions with `SELECT` before running `UPDATE` or `DELETE`.',
                    ],
                    'analogy_md' => 'Running `UPDATE` or `DELETE` without `WHERE` is like repainting **every house on the street** when you only meant house #5. Pro engineers test their `WHERE` filter with `SELECT` first—and in PostgreSQL, use `RETURNING *` to confirm what changed!',
                    'technical_md' => "```sql\n-- Insert a row\nINSERT INTO menu_items (id, name, category, price_idr, is_available)\nVALUES (11, 'Kopi Pandan', 'Coffee', 27000, TRUE);\n\n-- Update one specific row\nUPDATE menu_items\nSET price_idr = 22000\nWHERE id = 2;\n\n-- Delete one specific row\nDELETE FROM menu_items\nWHERE id = 11;\n```\n\n*(In KyuelKuest’s browser sandbox, click **Reset Dataset** anytime to restore initial rows!)*",
                    'examples_json' => [
                        ['title' => 'Preview target row before updating', 'sql' => 'SELECT * FROM menu_items WHERE id = 5;'],
                        ['title' => 'Update Americano and inspect', 'sql' => "UPDATE menu_items SET price_idr = 22000 WHERE id = 2;\nSELECT id, name, price_idr FROM menu_items WHERE id = 2;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Forgetting WHERE on UPDATE or DELETE',
                            'wrong' => 'UPDATE menu_items SET price_idr = 10000;',
                            'right' => 'UPDATE menu_items SET price_idr = 10000 WHERE id = 6;',
                            'note' => 'Without `WHERE`, every single row in `menu_items` gets overwritten!',
                        ],
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => [
                    'en' => 'Update `Cold Brew Toraja` (`id = 5`) in `menu_items` so `is_available` is `TRUE` and `price_idr` is `30000`.',
                    'id' => 'Perbarui `Cold Brew Toraja` (`id = 5`) di `menu_items` agar `is_available` menjadi `TRUE` dan `price_idr` menjadi `30000`.',
                ],
                'starter_sql' => "UPDATE menu_items\nSET \nWHERE ",
                'reference_solution_sql' => 'UPDATE menu_items SET is_available = TRUE, price_idr = 30000 WHERE id = 5;',
                'check_type' => ExerciseCheckType::DmlState,
                'verify_query_sql' => 'SELECT id, name, price_idr, is_available FROM menu_items ORDER BY id;',
                'order_sensitive' => true,
                'hints_json' => [
                    'en' => ['Separate `SET` assignments with a comma.', 'Target only `WHERE id = 5;`.'],
                    'id' => ['Pisahkan assignment di `SET` dengan koma.', 'Targetkan hanya `WHERE id = 5;`.'],
                ],
                'xp_reward' => 70,
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'What happens if you execute `DELETE FROM customers;` without `WHERE`?',
                        'id' => 'Apa yang terjadi jika menjalankan `DELETE FROM customers;` tanpa `WHERE`?',
                    ],
                    'options_json' => [
                        'en' => ['Deletes only the last row', 'Deletes every row in customers', 'Does nothing', 'Deletes only NULL rows'],
                        'id' => ['Menghapus baris terakhir saja', 'Menghapus seluruh baris di tabel customers', 'Tidak mengubah apa pun', 'Menghapus baris NULL saja'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'Without a `WHERE` filter, `DELETE` deletes every row in the table.',
                        'id' => 'Tanpa `WHERE`, `DELETE` menghapus seluruh isi tabel.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'What is a safe habit before running `UPDATE` or `DELETE` in production?',
                        'id' => 'Kebiasaan aman apa yang dilakukan sebelum `UPDATE` atau `DELETE` di produksi?',
                    ],
                    'options_json' => [
                        'en' => ['Run a `SELECT` with the exact same `WHERE` clause first', 'Skip `WHERE` to run faster', 'Drop the Primary Key', 'Disable backups'],
                        'id' => ['Jalankan `SELECT` dengan klausa `WHERE` yang persis sama terlebih dahulu', 'Lewati `WHERE` agar lebih cepat', 'Hapus Primary Key', 'Matikan backup'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Testing the `WHERE` filter with `SELECT` verifies the exact rows that will change.',
                        'id' => 'Menguji filter `WHERE` lewat `SELECT` memastikan baris target benar-benar tepat.',
                    ],
                ],
            ],
        ]);
    }

    private function seedLevel3(Level $level3, Dataset $cafe): void
    {
        $m31 = Module::query()->updateOrCreate(['slug' => 'aggregations-and-grouping'], [
            'level_id' => $level3->id,
            'order_index' => 1,
            'title' => ['en' => 'Aggregations, GROUP BY & HAVING', 'id' => 'Agregasi, GROUP BY & HAVING'],
            'description' => [
                'en' => 'Summarize rows into business KPIs and distinguish row-level WHERE from group-level HAVING.',
                'id' => 'Ringkas baris menjadi metrik bisnis dan bedakan WHERE (baris) dengan HAVING (grup).',
            ],
            'is_published' => true,
        ]);

        $m32 = Module::query()->updateOrCreate(['slug' => 'joins-and-sets'], [
            'level_id' => $level3->id,
            'order_index' => 2,
            'title' => ['en' => 'Multi-Table JOINs & Set Operations', 'id' => 'JOIN Banyak Tabel & Operasi Himpunan'],
            'description' => [
                'en' => 'Combine related tables with INNER/LEFT JOIN without row-explosion surprises, plus UNION vs UNION ALL.',
                'id' => 'Gabungkan tabel berelasi dengan INNER/LEFT JOIN serta pahami UNION vs UNION ALL.',
            ],
            'is_published' => true,
        ]);

        // 3.1.1
        $this->seedLesson($m31, $cafe, [
            'slug' => 'aggregate-functions-and-nulls',
            'order_index' => 1,
            'xp_reward' => 80,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Aggregate Functions', 'url' => 'https://www.postgresql.org/docs/current/functions-aggregate.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Aggregate Functions: COUNT, SUM, AVG, MIN, MAX & NULLs',
                    'objectives_json' => [
                        'Compute summary metrics using `COUNT`, `SUM`, `AVG`, `MIN`, and `MAX`.',
                        'Know the critical difference between `COUNT(*)` and `COUNT(column_name)`.',
                        'Format averages cleanly with `ROUND(AVG(...), 0)`.',
                    ],
                    'analogy_md' => 'Aggregates compress a whole stack of receipts into a single dashboard card. Watch out for one subtle trap: **`COUNT(*)` counts every row**, whereas **`COUNT(membership_tier)` skips `NULL` rows**!',
                    'technical_md' => "```sql\nSELECT\n    COUNT(*) AS total_items,\n    ROUND(AVG(price_idr), 0) AS avg_price,\n    MIN(price_idr) AS cheapest,\n    MAX(price_idr) AS priciest\nFROM menu_items;\n```\n\n- `COUNT(*)`: counts all rows (including rows with `NULL`s).\n- `COUNT(col)`: counts only non-`NULL` values in `col`.\n- `SUM`, `AVG`, `MIN`, `MAX` ignore `NULL` values automatically.",
                    'examples_json' => [
                        ['title' => 'Menu pricing summary', 'sql' => 'SELECT COUNT(*) AS total_items, ROUND(AVG(price_idr), 0) AS avg_price, MIN(price_idr) AS min_price, MAX(price_idr) AS max_price FROM menu_items;'],
                        ['title' => 'Compare COUNT(*) vs COUNT(col)', 'sql' => 'SELECT COUNT(*) AS total_customers, COUNT(membership_tier) AS tiered_customers FROM customers;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Using COUNT(nullable_col) when expecting total row count',
                            'wrong' => 'SELECT COUNT(membership_tier) FROM customers;',
                            'right' => 'SELECT COUNT(*) FROM customers;',
                            'note' => '`COUNT(membership_tier)` silently skips customers whose tier is `NULL`!',
                        ],
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => [
                    'en' => 'From `customers`, return `COUNT(*) AS total_customers` and `COUNT(membership_tier) AS tiered_customers`.',
                    'id' => 'Dari `customers`, tampilkan `COUNT(*) AS total_customers` dan `COUNT(membership_tier) AS tiered_customers`.',
                ],
                'starter_sql' => "SELECT \nFROM customers;",
                'reference_solution_sql' => 'SELECT COUNT(*) AS total_customers, COUNT(membership_tier) AS tiered_customers FROM customers;',
                'check_type' => ExerciseCheckType::SelectResult,
                'strict_column_names' => true,
                'hints_json' => [
                    'en' => ['Use `COUNT(*) AS total_customers` for all rows.', 'Use `COUNT(membership_tier) AS tiered_customers` for non-NULL tiers.'],
                    'id' => ['Gunakan `COUNT(*) AS total_customers` untuk semua baris.', 'Gunakan `COUNT(membership_tier) AS tiered_customers` untuk tier non-NULL.'],
                ],
                'xp_reward' => 80,
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'If `customers` has 10 rows and 3 have `membership_tier IS NULL`, what does `COUNT(membership_tier)` return?',
                        'id' => 'Jika `customers` berisi 10 baris dan 3 di antaranya `membership_tier IS NULL`, berapa hasil `COUNT(membership_tier)`?',
                    ],
                    'options_json' => [
                        'en' => ['10', '7', '3', 'NULL'],
                        'id' => ['10', '7', '3', 'NULL'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => '`COUNT(column)` counts only non-NULL values (10 - 3 = 7).',
                        'id' => '`COUNT(kolom)` hanya menghitung nilai non-NULL (10 - 3 = 7).',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'How do `SUM()` and `AVG()` handle `NULL` values?',
                        'id' => 'Bagaimana `SUM()` dan `AVG()` memperlakukan nilai `NULL`?',
                    ],
                    'options_json' => [
                        'en' => ['They fail with an error', 'They ignore `NULL` values (not treated as zero in `AVG`)', 'They turn the whole result into `0`', 'They replace `NULL` with `1`'],
                        'id' => ['Gagal dengan error', 'Mengabaikan `NULL` (tidak dianggap nol pada `AVG`)', 'Mengubah seluruh hasil jadi `0`', 'Mengganti `NULL` menjadi `1`'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'Aggregate functions ignore `NULL`s so unknown values do not drag down averages.',
                        'id' => 'Fungsi agregasi mengabaikan `NULL` agar nilai kosong tidak menurunkan rata-rata.',
                    ],
                ],
            ],
        ]);

        // 3.1.2
        $this->seedLesson($m31, $cafe, [
            'slug' => 'grouping-and-having',
            'order_index' => 2,
            'xp_reward' => 80,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: GROUP BY & HAVING', 'url' => 'https://www.postgresql.org/docs/current/queries-table-expressions.html#QUERIES-GROUP'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'GROUP BY, HAVING & Logical Execution Order',
                    'objectives_json' => [
                        'Group rows by category or city using `GROUP BY`.',
                        'Filter groups post-aggregation with `HAVING`.',
                        'Remember the rule: `WHERE` filters **rows**; `HAVING` filters **groups**.',
                    ],
                    'analogy_md' => 'Think of `GROUP BY` as sorting café receipts into separate buckets—one bucket per category. **`WHERE`** decides which receipts enter the room *before* bucketing; **`HAVING`** decides which finished buckets stay on the report *after* counting.',
                    'technical_md' => "PostgreSQL evaluates clauses in this exact order:\n`FROM -> WHERE -> GROUP BY -> HAVING -> SELECT -> ORDER BY -> LIMIT`\n\n```sql\nSELECT category, COUNT(*) AS item_count, ROUND(AVG(price_idr), 0) AS avg_price\nFROM menu_items\nWHERE is_available = TRUE\nGROUP BY category\nHAVING COUNT(*) >= 2\nORDER BY item_count DESC;\n```\n\nEvery non-aggregated column in `SELECT` must appear in `GROUP BY`.",
                    'examples_json' => [
                        ['title' => 'Count customers per city', 'sql' => 'SELECT city, COUNT(*) AS customer_count FROM customers GROUP BY city ORDER BY customer_count DESC;'],
                        ['title' => 'Categories with 2+ items', 'sql' => 'SELECT category, COUNT(*) AS item_count FROM menu_items GROUP BY category HAVING COUNT(*) >= 2;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Putting an aggregate inside WHERE',
                            'wrong' => 'SELECT category, COUNT(*) FROM menu_items WHERE COUNT(*) >= 2 GROUP BY category;',
                            'right' => 'SELECT category, COUNT(*) FROM menu_items GROUP BY category HAVING COUNT(*) >= 2;',
                            'note' => '`WHERE` runs before `GROUP BY`, so aggregates belong in `HAVING`.',
                        ],
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => [
                    'en' => 'For `menu_items`, select `category`, `COUNT(*) AS item_count`, and `ROUND(AVG(price_idr), 0) AS avg_price`, grouped by `category`, keeping only categories with `COUNT(*) >= 2`, ordered by `item_count DESC`.',
                    'id' => 'Pada `menu_items`, pilih `category`, `COUNT(*) AS item_count`, dan `ROUND(AVG(price_idr), 0) AS avg_price`, kelompokkan per `category`, saring yang `COUNT(*) >= 2`, urutkan `item_count DESC`.',
                ],
                'starter_sql' => "SELECT category, COUNT(*) AS item_count, ROUND(AVG(price_idr), 0) AS avg_price\nFROM menu_items\nGROUP BY ",
                'reference_solution_sql' => 'SELECT category, COUNT(*) AS item_count, ROUND(AVG(price_idr), 0) AS avg_price FROM menu_items GROUP BY category HAVING COUNT(*) >= 2 ORDER BY item_count DESC;',
                'check_type' => ExerciseCheckType::SelectResult,
                'order_sensitive' => true,
                'strict_column_names' => true,
                'hints_json' => [
                    'en' => ['Group by `category`.', 'Filter groups using `HAVING COUNT(*) >= 2`.', 'Finish with `ORDER BY item_count DESC;`.'],
                    'id' => ['Kelompokkan dengan `GROUP BY category`.', 'Saring grup dengan `HAVING COUNT(*) >= 2`.', 'Akhiri dengan `ORDER BY item_count DESC;`.'],
                ],
                'xp_reward' => 80,
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'What is the difference between `WHERE` and `HAVING`?',
                        'id' => 'Apa perbedaan utama antara `WHERE` dan `HAVING`?',
                    ],
                    'options_json' => [
                        'en' => ['`WHERE` filters rows before `GROUP BY`; `HAVING` filters groups after `GROUP BY`', 'They are identical synonyms', '`HAVING` runs before `FROM`', '`WHERE` is only for numbers'],
                        'id' => ['`WHERE` menyaring baris sebelum `GROUP BY`; `HAVING` menyaring grup setelah `GROUP BY`', 'Keduanya persis sama', '`HAVING` berjalan sebelum `FROM`', '`WHERE` hanya untuk angka'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`WHERE` filters individual rows; `HAVING` filters aggregated groups.',
                        'id' => '`WHERE` menyaring baris individu; `HAVING` menyaring hasil kelompok agregasi.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'If you `SELECT city, COUNT(*) FROM customers`, what must go in `GROUP BY`?',
                        'id' => 'Jika menulis `SELECT city, COUNT(*) FROM customers`, apa yang wajib ada di `GROUP BY`?',
                    ],
                    'options_json' => [
                        'en' => ['COUNT(*)', 'city', 'id', 'Nothing'],
                        'id' => ['COUNT(*)', 'city', 'id', 'Tidak ada'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'Any non-aggregated column in `SELECT` (`city`) must be listed in `GROUP BY`.',
                        'id' => 'Setiap kolom non-agregasi pada `SELECT` (`city`) wajib dicantumkan di `GROUP BY`.',
                    ],
                ],
            ],
        ]);

        // 3.2.1
        $this->seedLesson($m32, $cafe, [
            'slug' => 'inner-and-left-joins',
            'order_index' => 1,
            'xp_reward' => 80,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Joined Tables', 'url' => 'https://www.postgresql.org/docs/current/queries-table-expressions.html#QUERIES-JOIN'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Combining Tables: INNER JOIN & LEFT JOIN',
                    'objectives_json' => [
                        'Match rows across tables using `INNER JOIN ... ON`.',
                        'Preserve unmatched left-side rows using `LEFT JOIN`.',
                        'Find customers with zero orders using the `LEFT JOIN ... WHERE right.id IS NULL` anti-join pattern.',
                    ],
                    'analogy_md' => '- **`INNER JOIN`** keeps only pairs that match on both sides (customers *who placed orders*).\n- **`LEFT JOIN`** keeps **every** customer on the left—even those who never ordered—filling missing order columns with `NULL`.\n\n**Watch out:** If one customer placed 3 orders, joining `customers` to `orders` produces **3 rows** for that customer—that is normal relational multiplication, not a bug!',
                    'technical_md' => "```sql\n-- Customers with their orders (including 0-order customers)\nSELECT c.name, o.id AS order_id, o.status\nFROM customers c\nLEFT JOIN orders o ON o.customer_id = c.id;\n\n-- Anti-join: customers who have NEVER ordered\nSELECT c.name\nFROM customers c\nLEFT JOIN orders o ON o.customer_id = c.id\nWHERE o.id IS NULL;\n```",
                    'examples_json' => [
                        ['title' => 'Completed orders with customer names', 'sql' => "SELECT o.id AS order_id, c.name, o.order_date, o.payment_method FROM orders o INNER JOIN customers c ON c.id = o.customer_id WHERE o.status = 'completed' ORDER BY o.id;"],
                        ['title' => 'Customers who have never ordered', 'sql' => 'SELECT c.name, c.city FROM customers c LEFT JOIN orders o ON o.customer_id = c.id WHERE o.id IS NULL ORDER BY c.id;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Filtering a LEFT JOIN right-table column in WHERE carelessly',
                            'wrong' => "SELECT c.name, o.id FROM customers c LEFT JOIN orders o ON o.customer_id = c.id WHERE o.status = 'completed';",
                            'right' => "SELECT c.name, o.id FROM customers c LEFT JOIN orders o ON o.customer_id = c.id AND o.status = 'completed';",
                            'note' => 'Putting `o.status = ...` in `WHERE` discards `NULL` rows and silently turns your `LEFT JOIN` into an `INNER JOIN`!',
                        ],
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => [
                    'en' => 'Use `LEFT JOIN` to find customers who have **no orders** yet: select `c.name`, `o.id AS order_id`, and `o.status` from `customers c` joined to `orders o` where `o.id IS NULL`, ordered by `c.id`.',
                    'id' => 'Gunakan `LEFT JOIN` untuk mencari pelanggan yang **belum pernah memesan**: pilih `c.name`, `o.id AS order_id`, dan `o.status` dari `customers c` dengan `orders o` di mana `o.id IS NULL`, urutkan `c.id`.',
                ],
                'starter_sql' => "SELECT c.name, o.id AS order_id, o.status\nFROM customers c\nLEFT JOIN orders o ON ",
                'reference_solution_sql' => 'SELECT c.name, o.id AS order_id, o.status FROM customers c LEFT JOIN orders o ON o.customer_id = c.id WHERE o.id IS NULL ORDER BY c.id;',
                'check_type' => ExerciseCheckType::SelectResult,
                'order_sensitive' => true,
                'strict_column_names' => true,
                'hints_json' => [
                    'en' => ['Join on `o.customer_id = c.id`.', 'Filter unmatched rows with `WHERE o.id IS NULL`.', 'Sort with `ORDER BY c.id;`.'],
                    'id' => ['Gabungkan dengan `o.customer_id = c.id`.', 'Saring baris tanpa pasangan memakai `WHERE o.id IS NULL`.', 'Urutkan dengan `ORDER BY c.id;`.'],
                ],
                'xp_reward' => 80,
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'What happens to a customer who placed 3 orders when you `INNER JOIN customers` with `orders`?',
                        'id' => 'Apa yang terjadi pada pelanggan dengan 3 pesanan saat di-`INNER JOIN` dengan `orders`?',
                    ],
                    'options_json' => [
                        'en' => ['They appear once', 'They appear 3 times (once per matching order)', 'They are excluded', 'PostgreSQL throws an error'],
                        'id' => ['Muncul 1 kali', 'Muncul 3 kali (sekali per pesanan yang cocok)', 'Dihapus dari hasil', 'PostgreSQL melempar error'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'A 1:N join emits one row for every matching child row in `orders`.',
                        'id' => 'Join 1:N menghasilkan satu baris untuk setiap baris anak yang cocok di `orders`.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Why does `WHERE o.status = \'completed\'` break a `LEFT JOIN` intended to keep customers with 0 orders?',
                        'id' => 'Mengapa `WHERE o.status = \'completed\'` merusak tujuan `LEFT JOIN` yang ingin tetap menampilkan pelanggan tanpa pesanan?',
                    ],
                    'options_json' => [
                        'en' => ['Because unmatched rows have `o.status = NULL`, which fails `WHERE o.status = \'completed\'`', 'Because `LEFT JOIN` cannot have a `WHERE` clause', 'Because `orders` has no `status` column', 'Because `WHERE` runs before `FROM`'],
                        'id' => ['Karena baris tanpa pesanan punya `o.status = NULL`, sehingga gugur di `WHERE`', 'Karena `LEFT JOIN` tidak boleh memakai `WHERE`', 'Karena `orders` tidak punya kolom `status`', 'Karena `WHERE` berjalan sebelum `FROM`'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Put right-table filters inside the `ON` clause when you want to preserve unmatched left rows.',
                        'id' => 'Letakkan filter tabel kanan di klausa `ON` agar baris kiri tanpa pasangan tetap dipertahankan.',
                    ],
                ],
            ],
        ]);

        // 3.2.2
        $this->seedLesson($m32, $cafe, [
            'slug' => 'multi-table-joins-and-set-ops',
            'order_index' => 2,
            'xp_reward' => 85,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Combining Queries (UNION / INTERSECT / EXCEPT)', 'url' => 'https://www.postgresql.org/docs/current/queries-union.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Multi-Table Joins & Set Operations (UNION vs UNION ALL)',
                    'objectives_json' => [
                        'Chain 3+ tables (`orders` -> `customers` -> `order_items` -> `menu_items`) to calculate order totals.',
                        'Combine vertical result sets with `UNION` and `UNION ALL`.',
                        'Understand the performance cost of `UNION` deduplication vs `UNION ALL`.',
                    ],
                    'analogy_md' => '`JOIN` widens your table **horizontally** by attaching matching columns; `UNION` stacks rows **vertically** from two compatible queries. Choose **`UNION ALL`** whenever duplicates are impossible or unwanted to filter—skipping unnecessary sorting saves huge CPU work on large tables.',
                    'technical_md' => "```sql\n-- 4-table revenue calculation per completed order\nSELECT\n    o.id AS order_id,\n    c.name AS customer_name,\n    SUM(oi.quantity * m.price_idr) AS order_total\nFROM orders o\nINNER JOIN customers c ON c.id = o.customer_id\nINNER JOIN order_items oi ON oi.order_id = o.id\nINNER JOIN menu_items m ON m.id = oi.menu_item_id\nWHERE o.status = 'completed'\nGROUP BY o.id, c.name\nORDER BY order_total DESC;\n```",
                    'examples_json' => [
                        ['title' => 'Itemized order lines across 3 tables', 'sql' => 'SELECT o.id AS order_id, m.name, oi.quantity, oi.quantity * m.price_idr AS line_total FROM orders o INNER JOIN order_items oi ON oi.order_id = o.id INNER JOIN menu_items m ON m.id = oi.menu_item_id ORDER BY o.id;'],
                        ['title' => 'Stack Coffee and Pastry with UNION ALL', 'sql' => "SELECT name, category FROM menu_items WHERE category = 'Coffee'\nUNION ALL\nSELECT name, category FROM menu_items WHERE category = 'Pastry';"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Using UNION when UNION ALL is sufficient',
                            'wrong' => "SELECT name FROM menu_items WHERE category = 'Coffee' UNION SELECT name FROM menu_items WHERE category = 'Pastry';",
                            'right' => "SELECT name FROM menu_items WHERE category = 'Coffee' UNION ALL SELECT name FROM menu_items WHERE category = 'Pastry';",
                            'note' => '`UNION` forces a full sort/hash deduplication step even when sets are already disjoint.',
                        ],
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => [
                    'en' => "Join `orders` (`o`), `customers` (`c`), `order_items` (`oi`), and `menu_items` (`m`) for `o.status = 'completed'`. Select `o.id AS order_id`, `c.name AS customer_name`, and `SUM(oi.quantity * m.price_idr) AS order_total`, grouped by `o.id, c.name` and ordered by `order_total DESC`.",
                    'id' => "Gabungkan `orders` (`o`), `customers` (`c`), `order_items` (`oi`), dan `menu_items` (`m`) untuk `o.status = 'completed'`. Pilih `o.id AS order_id`, `c.name AS customer_name`, dan `SUM(oi.quantity * m.price_idr) AS order_total`, kelompokkan `o.id, c.name`, urutkan `order_total DESC`.",
                ],
                'starter_sql' => "SELECT o.id AS order_id, c.name AS customer_name, SUM(oi.quantity * m.price_idr) AS order_total\nFROM orders o\nINNER JOIN customers c ON c.id = o.customer_id\n",
                'reference_solution_sql' => "SELECT o.id AS order_id, c.name AS customer_name, SUM(oi.quantity * m.price_idr) AS order_total FROM orders o INNER JOIN customers c ON c.id = o.customer_id INNER JOIN order_items oi ON oi.order_id = o.id INNER JOIN menu_items m ON m.id = oi.menu_item_id WHERE o.status = 'completed' GROUP BY o.id, c.name ORDER BY order_total DESC;",
                'check_type' => ExerciseCheckType::SelectResult,
                'order_sensitive' => true,
                'strict_column_names' => true,
                'hints_json' => [
                    'en' => ['Join `order_items oi ON oi.order_id = o.id` and `menu_items m ON m.id = oi.menu_item_id`.', "Filter `WHERE o.status = 'completed'`.", 'Group by `o.id, c.name` and sort `ORDER BY order_total DESC;`.'],
                    'id' => ['Gabungkan `order_items oi ON oi.order_id = o.id` dan `menu_items m ON m.id = oi.menu_item_id`.', "Saring `WHERE o.status = 'completed'`.", 'Kelompokkan per `o.id, c.name` lalu urutkan `ORDER BY order_total DESC;`.'],
                ],
                'xp_reward' => 85,
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'Why is `UNION ALL` faster than `UNION`?',
                        'id' => 'Mengapa `UNION ALL` lebih cepat daripada `UNION`?',
                    ],
                    'options_json' => [
                        'en' => ['`UNION ALL` skips the deduplication sort/hash step', '`UNION ALL` drops all columns', '`UNION` runs twice', '`UNION ALL` ignores `WHERE`'],
                        'id' => ['`UNION ALL` melewati proses pengurutan/penghapusan duplikat', '`UNION ALL` menghapus semua kolom', '`UNION` berjalan dua kali', '`UNION ALL` mengabaikan `WHERE`'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`UNION` must sort or hash all rows to eliminate duplicates; `UNION ALL` appends directly.',
                        'id' => '`UNION` harus mencari dan membuang duplikat; `UNION ALL` langsung menggabungkan hasil.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'What must match between two queries combined with `UNION` or `UNION ALL`?',
                        'id' => 'Apa yang harus cocok antara dua kueri yang digabung dengan `UNION` atau `UNION ALL`?',
                    ],
                    'options_json' => [
                        'en' => ['Same number of columns and compatible data types', 'Exact same table names', 'Same row count', 'Same `WHERE` filter'],
                        'id' => ['Jumlah kolom sama dan tipe datanya kompatibel', 'Nama tabel harus sama', 'Jumlah baris harus sama', 'Filter `WHERE` harus sama'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Set operations stack results vertically, so column counts and types must align.',
                        'id' => 'Operasi himpunan menumpuk baris secara vertikal sehingga jumlah dan tipe kolom harus cocok.',
                    ],
                ],
            ],
        ]);
    }

    private function seedLevel4(Level $level4, Dataset $commerce): void
    {
        $m41 = Module::query()->updateOrCreate(['slug' => 'subqueries-and-ctes'], [
            'level_id' => $level4->id,
            'order_index' => 1,
            'title' => ['en' => 'Subqueries & Common Table Expressions (CTEs)', 'id' => 'Subquery & Common Table Expression (CTE)'],
            'description' => [
                'en' => 'Nest scalar/EXISTS subqueries safely and refactor multi-step logic into clean WITH pipelines.',
                'id' => 'Tulis subquery skalar/EXISTS secara aman dan rapikan logika bertahap dengan klausa WITH.',
            ],
            'is_published' => true,
        ]);

        $m42 = Module::query()->updateOrCreate(['slug' => 'windows-and-performance'], [
            'level_id' => $level4->id,
            'order_index' => 2,
            'title' => ['en' => 'Window Functions & Analytical Ranking', 'id' => 'Window Function & Peringkat Analitik'],
            'description' => [
                'en' => 'Compute Top-N per category and running revenue totals without collapsing individual rows.',
                'id' => 'Hitung Top-N per kategori dan total pendapatan kumulatif tanpa menggabungkan baris.',
            ],
            'is_published' => true,
        ]);

        // 4.1.1
        $this->seedLesson($m41, $commerce, [
            'slug' => 'subqueries-and-exists',
            'order_index' => 1,
            'xp_reward' => 100,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Subquery Expressions (EXISTS / IN)', 'url' => 'https://www.postgresql.org/docs/current/functions-subquery.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Scalar Subqueries & EXISTS',
                    'objectives_json' => [
                        'Compare rows dynamically against an aggregated value using a scalar subquery.',
                        'Check existence cleanly with `EXISTS (SELECT 1 FROM ...)` instead of `IN` when `NULL`s might appear.',
                        'Read nested queries from inside out.',
                    ],
                    'analogy_md' => 'A **scalar subquery** is like asking a colleague for today’s average price first, then walking down the shelf picking every item priced above that number. **`EXISTS`** is a fast yes/no check: stop scanning the moment one matching order is found!',
                    'technical_md' => "```sql\n-- Products priced above the catalog average\nSELECT id, name, unit_price_idr\nFROM products\nWHERE unit_price_idr > (SELECT AVG(unit_price_idr) FROM products)\nORDER BY unit_price_idr DESC;\n\n-- Users who have at least one paid order\nSELECT id, full_name\nFROM users u\nWHERE EXISTS (\n    SELECT 1 FROM orders o WHERE o.user_id = u.id AND o.status = 'paid'\n);\n```\n\n**Trap:** `NOT IN (subquery)` returns **0 rows** if the subquery contains even a single `NULL`! Prefer `NOT EXISTS`.",
                    'examples_json' => [
                        ['title' => 'Above-average priced products', 'sql' => 'SELECT id, name, unit_price_idr FROM products WHERE unit_price_idr > (SELECT AVG(unit_price_idr) FROM products) ORDER BY unit_price_idr DESC;'],
                        ['title' => 'Users with paid orders via EXISTS', 'sql' => "SELECT id, full_name, segment FROM users u WHERE EXISTS (SELECT 1 FROM orders o WHERE o.user_id = u.id AND o.status = 'paid') ORDER BY id;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Using NOT IN when NULLs may exist',
                            'wrong' => 'WHERE id NOT IN (SELECT nullable_user_id FROM logs)',
                            'right' => 'WHERE NOT EXISTS (SELECT 1 FROM logs l WHERE l.nullable_user_id = u.id)',
                            'note' => '`NOT IN` evaluates to `UNKNOWN` whenever a `NULL` is in the list!',
                        ],
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => [
                    'en' => 'Select `id`, `name`, and `unit_price_idr` from `products` where `unit_price_idr` is greater than the average `unit_price_idr` of all products, ordered by `unit_price_idr DESC`.',
                    'id' => 'Pilih `id`, `name`, dan `unit_price_idr` dari `products` yang `unit_price_idr`-nya lebih besar dari rata-rata `unit_price_idr` seluruh produk, urutkan `unit_price_idr DESC`.',
                ],
                'starter_sql' => "SELECT id, name, unit_price_idr\nFROM products\nWHERE unit_price_idr > (\n    \n)\nORDER BY unit_price_idr DESC;",
                'reference_solution_sql' => 'SELECT id, name, unit_price_idr FROM products WHERE unit_price_idr > (SELECT AVG(unit_price_idr) FROM products) ORDER BY unit_price_idr DESC;',
                'check_type' => ExerciseCheckType::SelectResult,
                'order_sensitive' => true,
                'hints_json' => [
                    'en' => ['Compute the average inside parentheses: `(SELECT AVG(unit_price_idr) FROM products)`.'],
                    'id' => ['Hitung rata-rata di dalam kurung: `(SELECT AVG(unit_price_idr) FROM products)`.'],
                ],
                'xp_reward' => 100,
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'Why is `NOT EXISTS` safer than `NOT IN (subquery)`?',
                        'id' => 'Mengapa `NOT EXISTS` lebih aman dibanding `NOT IN (subquery)`?',
                    ],
                    'options_json' => [
                        'en' => ['`NOT IN` returns 0 rows if the subquery contains any `NULL`', '`NOT EXISTS` ignores `WHERE`', '`NOT IN` cannot filter integers', '`NOT EXISTS` skips joins'],
                        'id' => ['`NOT IN` menghasilkan 0 baris jika subquery mengandung satu saja nilai `NULL`', '`NOT EXISTS` mengabaikan `WHERE`', '`NOT IN` tidak bisa menyaring angka', '`NOT EXISTS` melewati join'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'In SQL three-valued logic, `x NOT IN (1, NULL)` evaluates to `UNKNOWN`, returning no rows.',
                        'id' => 'Dalam logika tiga nilai SQL, `x NOT IN (1, NULL)` bernilai `UNKNOWN` sehingga mengembalikan 0 baris.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'What must a scalar subquery inside `WHERE col > (...)` return?',
                        'id' => 'Apa yang harus dikembalikan oleh scalar subquery di dalam `WHERE col > (...)`?',
                    ],
                    'options_json' => [
                        'en' => ['At most 1 row and 1 column', 'At least 10 rows', 'Multiple columns', 'A `BOOLEAN` array'],
                        'id' => ['Maksimal 1 baris dan 1 kolom', 'Minimal 10 baris', 'Banyak kolom', 'Array `BOOLEAN`'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Comparison operators like `>` require a single scalar value (1 row, 1 column).',
                        'id' => 'Operator perbandingan seperti `>` membutuhkan satu nilai skalar (1 baris, 1 kolom).',
                    ],
                ],
            ],
        ]);

        // 4.1.2
        $this->seedLesson($m41, $commerce, [
            'slug' => 'common-table-expressions',
            'order_index' => 2,
            'xp_reward' => 100,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: WITH Queries (CTEs)', 'url' => 'https://www.postgresql.org/docs/current/queries-with.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Readable Pipelines with CTEs (WITH Clauses)',
                    'objectives_json' => [
                        'Break complex nested queries into named, readable steps using `WITH`.',
                        'Chain multiple CTEs cleanly in one query.',
                        'Join an aggregated CTE back to dimension tables like `users`.',
                    ],
                    'analogy_md' => 'Deeply nested subqueries read inside-out like Russian dolls. A **CTE (`WITH`)** turns that mess into a **clean top-to-bottom recipe**: *Step 1: calculate each user’s paid spend -> Step 2: join user names and sort.*',
                    'technical_md' => "```sql\nWITH paid_totals AS (\n    SELECT o.user_id, SUM(oi.line_total_idr) AS gross_spend\n    FROM orders o\n    INNER JOIN order_items oi ON oi.order_id = o.id\n    WHERE o.status = 'paid'\n    GROUP BY o.user_id\n)\nSELECT u.full_name, pt.gross_spend\nFROM paid_totals pt\nINNER JOIN users u ON u.id = pt.user_id\nORDER BY pt.gross_spend DESC;\n```\n\nMultiple CTEs are separated by commas (`WITH step_1 AS (...), step_2 AS (...)`).",
                    'examples_json' => [
                        ['title' => 'Paid spend per customer via CTE', 'sql' => "WITH paid_totals AS (\n    SELECT o.user_id, SUM(oi.line_total_idr) AS gross_spend\n    FROM orders o\n    INNER JOIN order_items oi ON oi.order_id = o.id\n    WHERE o.status = 'paid'\n    GROUP BY o.user_id\n)\nSELECT u.full_name, u.segment, pt.gross_spend\nFROM paid_totals pt\nINNER JOIN users u ON u.id = pt.user_id\nORDER BY pt.gross_spend DESC;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Repeating WITH before a second CTE',
                            'wrong' => 'WITH a AS (...), WITH b AS (...) SELECT * FROM b;',
                            'right' => 'WITH a AS (...), b AS (...) SELECT * FROM b;',
                            'note' => 'Write `WITH` once at the top, then separate CTEs with commas.',
                        ],
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => [
                    'en' => "Write a CTE `paid_totals` computing `o.user_id` and `SUM(oi.line_total_idr) AS gross_spend` for `o.status = 'paid'`, then join it with `users u` to select `u.full_name` and `pt.gross_spend`, ordered by `pt.gross_spend DESC`.",
                    'id' => "Buat CTE `paid_totals` untuk menghitung `o.user_id` dan `SUM(oi.line_total_idr) AS gross_spend` untuk `o.status = 'paid'`, lalu gabungkan dengan `users u` untuk memilih `u.full_name` dan `pt.gross_spend`, urutkan `pt.gross_spend DESC`.",
                ],
                'starter_sql' => "WITH paid_totals AS (\n    SELECT o.user_id, SUM(oi.line_total_idr) AS gross_spend\n    FROM orders o\n    INNER JOIN order_items oi ON oi.order_id = o.id\n    WHERE o.status = 'paid'\n    GROUP BY o.user_id\n)\nSELECT \n",
                'reference_solution_sql' => "WITH paid_totals AS (SELECT o.user_id, SUM(oi.line_total_idr) AS gross_spend FROM orders o INNER JOIN order_items oi ON oi.order_id = o.id WHERE o.status = 'paid' GROUP BY o.user_id) SELECT u.full_name, pt.gross_spend FROM paid_totals pt INNER JOIN users u ON u.id = pt.user_id ORDER BY pt.gross_spend DESC;",
                'check_type' => ExerciseCheckType::SelectResult,
                'order_sensitive' => true,
                'strict_column_names' => true,
                'hints_json' => [
                    'en' => ['Join `paid_totals pt` with `users u ON u.id = pt.user_id`.', 'Select `u.full_name, pt.gross_spend` and `ORDER BY pt.gross_spend DESC;`.'],
                    'id' => ['Gabungkan `paid_totals pt` dengan `users u ON u.id = pt.user_id`.', 'Pilih `u.full_name, pt.gross_spend` dan `ORDER BY pt.gross_spend DESC;`.'],
                ],
                'xp_reward' => 100,
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'What is the primary advantage of a CTE (`WITH` clause) over deeply nested subqueries?',
                        'id' => 'Apa keunggulan utama CTE (`WITH`) dibanding subquery yang bertumpuk dalam?',
                    ],
                    'options_json' => [
                        'en' => ['Top-to-bottom readability and reusable named intermediate steps', 'It bypasses Primary Keys', 'It automatically saves a permanent table', 'It removes the need for `SELECT`'],
                        'id' => ['Keterbacaan dari atas ke bawah dan langkah perantara bernama yang mudah dipakai ulang', 'Melewati Primary Key', 'Otomatis membuat tabel permanen', 'Menghilangkan kebutuhan `SELECT`'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'CTEs make multi-step transformations modular and easy to debug.',
                        'id' => 'CTE membuat transformasi multi-tahap lebih modular dan mudah dibaca.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'How long does a CTE exist?',
                        'id' => 'Berapa lama masa hidup sebuah CTE?',
                    ],
                    'options_json' => [
                        'en' => ['Forever in the database', 'Only for the duration of that single SQL statement', 'Until browser refresh', '24 hours'],
                        'id' => ['Selamanya di basis data', 'Hanya selama satu perintah SQL tersebut berjalan', 'Sampai browser di-refresh', '24 jam'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'A CTE is scoped strictly to the single statement it precedes.',
                        'id' => 'CTE hanya berlaku pada satu pernyataan SQL tempat ia ditulis.',
                    ],
                ],
            ],
        ]);

        // 4.2.1
        $this->seedLesson($m42, $commerce, [
            'slug' => 'window-functions-ranking',
            'order_index' => 1,
            'xp_reward' => 105,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Window Functions', 'url' => 'https://www.postgresql.org/docs/current/tutorial-window.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Window Functions: OVER, PARTITION BY & RANK',
                    'objectives_json' => [
                        'Explain how window functions (`OVER (...)`) differ from `GROUP BY`.',
                        'Partition rankings cleanly per category using `PARTITION BY`.',
                        'Compare `ROW_NUMBER()`, `RANK()`, and `DENSE_RANK()`.',
                    ],
                    'analogy_md' => '`GROUP BY` **collapses** 10 rows into 1 summary row. A **Window Function** keeps every single row intact and gives each row a "window" to peek at its neighbors—like showing a product’s price **plus** its rank inside its category!',
                    'technical_md' => "```sql\nSELECT\n    category,\n    name,\n    unit_price_idr,\n    RANK() OVER (PARTITION BY category ORDER BY unit_price_idr DESC) AS category_rank\nFROM products\nORDER BY category, category_rank, id;\n```\n\n- `ROW_NUMBER()`: `1, 2, 3, 4` (never ties).\n- `RANK()`: `1, 2, 2, 4` (leaves a gap after ties).\n- `DENSE_RANK()`: `1, 2, 2, 3` (no gaps).",
                    'examples_json' => [
                        ['title' => 'Rank products within each category', 'sql' => 'SELECT category, name, unit_price_idr, RANK() OVER (PARTITION BY category ORDER BY unit_price_idr DESC) AS category_rank FROM products ORDER BY category, category_rank, id;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Filtering a window function directly inside WHERE',
                            'wrong' => 'SELECT name, ROW_NUMBER() OVER (...) AS rn FROM products WHERE rn = 1;',
                            'right' => 'WITH ranked AS (SELECT *, ROW_NUMBER() OVER (...) AS rn FROM products) SELECT * FROM ranked WHERE rn = 1;',
                            'note' => 'Window functions run **after** `WHERE` and `GROUP BY`, so wrap them in a CTE first!',
                        ],
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => [
                    'en' => 'From `products`, select `category`, `name`, `unit_price_idr`, and `RANK() OVER (PARTITION BY category ORDER BY unit_price_idr DESC) AS category_rank`, ordered by `category, category_rank, id`.',
                    'id' => 'Dari `products`, pilih `category`, `name`, `unit_price_idr`, dan `RANK() OVER (PARTITION BY category ORDER BY unit_price_idr DESC) AS category_rank`, urutkan `category, category_rank, id`.',
                ],
                'starter_sql' => "SELECT category, name, unit_price_idr,\n    RANK() OVER (\n        \n    ) AS category_rank\nFROM products\nORDER BY category, category_rank, id;",
                'reference_solution_sql' => 'SELECT category, name, unit_price_idr, RANK() OVER (PARTITION BY category ORDER BY unit_price_idr DESC) AS category_rank FROM products ORDER BY category, category_rank, id;',
                'check_type' => ExerciseCheckType::SelectResult,
                'order_sensitive' => true,
                'strict_column_names' => true,
                'hints_json' => [
                    'en' => ['Inside `OVER (...)`, write `PARTITION BY category ORDER BY unit_price_idr DESC`.'],
                    'id' => ['Di dalam `OVER (...)`, tulis `PARTITION BY category ORDER BY unit_price_idr DESC`.'],
                ],
                'xp_reward' => 105,
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'How do Window Functions differ from `GROUP BY`?',
                        'id' => 'Apa perbedaan Window Function dengan `GROUP BY`?',
                    ],
                    'options_json' => [
                        'en' => ['Window functions preserve individual rows instead of collapsing them into one row per group', 'Window functions delete duplicate rows', '`GROUP BY` supports `OVER()`', 'Window functions run before `FROM`'],
                        'id' => ['Window function mempertahankan setiap baris individu tanpa menggabungkannya jadi 1 baris per grup', 'Window function menghapus duplikat', '`GROUP BY` memakai `OVER()`', 'Window function berjalan sebelum `FROM`'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Window functions compute aggregates or ranks across a window while keeping every input row.',
                        'id' => 'Window function menghitung nilai lintas jendela baris dengan tetap menjaga setiap baris asli.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'If two products tie for 2nd place, what ranks does `DENSE_RANK()` assign next?',
                        'id' => 'Jika dua produk seri di posisi ke-2, peringkat berapa yang diberikan `DENSE_RANK()` berikutnya?',
                    ],
                    'options_json' => [
                        'en' => ['4', '3', '2', 'NULL'],
                        'id' => ['4', '3', '2', 'NULL'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => '`DENSE_RANK()` produces `1, 2, 2, 3` with no skipped numbers.',
                        'id' => '`DENSE_RANK()` menghasilkan `1, 2, 2, 3` tanpa melompati angka.',
                    ],
                ],
            ],
        ]);

        // 4.2.2
        $this->seedLesson($m42, $commerce, [
            'slug' => 'window-running-totals-and-lag',
            'order_index' => 2,
            'xp_reward' => 110,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Window Function Frame & LAG/LEAD', 'url' => 'https://www.postgresql.org/docs/current/functions-window.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Running Totals & Period Comparisons: SUM() OVER & LAG',
                    'objectives_json' => [
                        'Calculate cumulative running totals using `SUM(col) OVER (ORDER BY ...)`.',
                        'Compare consecutive rows using `LAG()` and `LEAD()`.',
                        'Combine a CTE with a Window Function cleanly.',
                    ],
                    'analogy_md' => 'A **running total** is your bank balance column—each transaction adds onto the cumulative sum up to that moment. Meanwhile, **`LAG()`** peeks at the previous row’s value so you can compute order-over-order growth without ugly self-joins!',
                    'technical_md' => "```sql\nWITH order_revenue AS (\n    SELECT\n        o.id AS order_id,\n        o.ordered_at,\n        SUM(oi.line_total_idr) - o.discount_idr AS net_revenue\n    FROM orders o\n    INNER JOIN order_items oi ON oi.order_id = o.id\n    WHERE o.status = 'paid'\n    GROUP BY o.id, o.ordered_at, o.discount_idr\n)\nSELECT\n    order_id,\n    net_revenue,\n    SUM(net_revenue) OVER (ORDER BY ordered_at, order_id) AS running_revenue\nFROM order_revenue\nORDER BY ordered_at, order_id;\n```",
                    'examples_json' => [
                        ['title' => 'Compare each paid order to the previous order via LAG', 'sql' => "WITH order_revenue AS (\n    SELECT o.id AS order_id, o.ordered_at, SUM(oi.line_total_idr) - o.discount_idr AS net_revenue\n    FROM orders o INNER JOIN order_items oi ON oi.order_id = o.id\n    WHERE o.status = 'paid'\n    GROUP BY o.id, o.ordered_at, o.discount_idr\n)\nSELECT order_id, net_revenue, LAG(net_revenue) OVER (ORDER BY ordered_at, order_id) AS prev_order_rev FROM order_revenue ORDER BY ordered_at, order_id;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Forgetting ORDER BY inside SUM() OVER () for a running total',
                            'wrong' => 'SUM(net_revenue) OVER ()',
                            'right' => 'SUM(net_revenue) OVER (ORDER BY ordered_at, order_id)',
                            'note' => 'Without `ORDER BY`, `SUM() OVER ()` returns the grand total on every row instead of a cumulative running total.',
                        ],
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => [
                    'en' => 'Using the `order_revenue` CTE provided in the starter SQL, select `order_id`, `net_revenue`, and `SUM(net_revenue) OVER (ORDER BY ordered_at, order_id) AS running_revenue`, ordered by `ordered_at, order_id`.',
                    'id' => 'Memakai CTE `order_revenue` di starter SQL, pilih `order_id`, `net_revenue`, dan `SUM(net_revenue) OVER (ORDER BY ordered_at, order_id) AS running_revenue`, urutkan `ordered_at, order_id`.',
                ],
                'starter_sql' => "WITH order_revenue AS (\n    SELECT o.id AS order_id, o.ordered_at, SUM(oi.line_total_idr) - o.discount_idr AS net_revenue\n    FROM orders o\n    INNER JOIN order_items oi ON oi.order_id = o.id\n    WHERE o.status = 'paid'\n    GROUP BY o.id, o.ordered_at, o.discount_idr\n)\nSELECT order_id, net_revenue,\n    \nFROM order_revenue\nORDER BY ordered_at, order_id;",
                'reference_solution_sql' => "WITH order_revenue AS (SELECT o.id AS order_id, o.ordered_at, SUM(oi.line_total_idr) - o.discount_idr AS net_revenue FROM orders o INNER JOIN order_items oi ON oi.order_id = o.id WHERE o.status = 'paid' GROUP BY o.id, o.ordered_at, o.discount_idr) SELECT order_id, net_revenue, SUM(net_revenue) OVER (ORDER BY ordered_at, order_id) AS running_revenue FROM order_revenue ORDER BY ordered_at, order_id;",
                'check_type' => ExerciseCheckType::SelectResult,
                'order_sensitive' => true,
                'strict_column_names' => true,
                'hints_json' => [
                    'en' => ['Add `SUM(net_revenue) OVER (ORDER BY ordered_at, order_id) AS running_revenue`.'],
                    'id' => ['Tambahkan `SUM(net_revenue) OVER (ORDER BY ordered_at, order_id) AS running_revenue`.'],
                ],
                'xp_reward' => 110,
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'What does `SUM(amount) OVER ()` (empty parentheses) calculate?',
                        'id' => 'Apa yang dihitung oleh `SUM(amount) OVER ()` dengan tanda kurung kosong?',
                    ],
                    'options_json' => [
                        'en' => ['The grand total across the entire result set on every row', 'A running total', 'Only the first row', 'A syntax error'],
                        'id' => ['Total keseluruhan di setiap baris', 'Running total bertahap', 'Hanya baris pertama', 'Error sintaks'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Adding `ORDER BY` inside `OVER (...)` turns the grand total into a cumulative running total.',
                        'id' => 'Menambahkan `ORDER BY` di dalam `OVER (...)` mengubah grand total menjadi running total bertahap.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Which function accesses the value from the *previous* row in the window?',
                        'id' => 'Fungsi mana yang membaca nilai dari baris *sebelumnya* dalam jendela?',
                    ],
                    'options_json' => [
                        'en' => ['LEAD()', 'LAG()', 'FIRST_VALUE()', 'RANK()'],
                        'id' => ['LEAD()', 'LAG()', 'FIRST_VALUE()', 'RANK()'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => '`LAG()` looks backward; `LEAD()` looks forward.',
                        'id' => '`LAG()` membaca ke belakang; `LEAD()` membaca ke depan.',
                    ],
                ],
            ],
        ]);
    }

    private function seedLevel5(Level $level5, Dataset $commerce): void
    {
        $m51 = Module::query()->updateOrCreate(['slug' => 'analytics-cleaning-and-kpis'], [
            'level_id' => $level5->id,
            'order_index' => 1,
            'title' => ['en' => 'PostgreSQL JSONB, Data Cleaning & Dates', 'id' => 'PostgreSQL JSONB, Pembersihan Data & Tanggal'],
            'description' => [
                'en' => 'Query semi-structured event payloads with JSONB and standardize messy text & timestamps.',
                'id' => 'Kueri payload event JSONB dan rapikan teks kotor serta stempel waktu.',
            ],
            'is_published' => true,
        ]);

        $m52 = Module::query()->updateOrCreate(['slug' => 'analytics-cohorts-and-cases'], [
            'level_id' => $level5->id,
            'order_index' => 2,
            'title' => ['en' => 'Funnel Analysis & Executive Profitability Audit', 'id' => 'Analisis Funnel & Audit Profitabilitas Bisnis'],
            'description' => [
                'en' => 'Measure signup-to-checkout conversion funnels and run a full product margin capstone.',
                'id' => 'Ukur konversi funnel dari signup hingga checkout dan selesaikan proyek audit margin.',
            ],
            'is_published' => true,
        ]);

        // 5.1.1
        $this->seedLesson($m51, $commerce, [
            'slug' => 'postgres-jsonb-and-query-tuning',
            'order_index' => 1,
            'xp_reward' => 120,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: JSONB Functions & Operators', 'url' => 'https://www.postgresql.org/docs/current/functions-json.html'],
                ['label' => 'PostgreSQL Docs: Indexes & EXPLAIN', 'url' => 'https://www.postgresql.org/docs/current/using-explain.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'PostgreSQL Power Tools: JSONB & Index-Friendly Queries',
                    'objectives_json' => [
                        'Extract keys from `JSONB` columns using `->` (JSON) and `->>` (text).',
                        'Filter `JSONB` payloads cleanly in `WHERE`.',
                        'Understand SARGable predicates: why wrapping indexed columns in functions prevents B-Tree index use.',
                    ],
                    'analogy_md' => 'Web analytics logs carry flexible payloads (`{"device": "mobile", "source": "ads"}`). PostgreSQL’s binary **`JSONB`** type lets you query nested keys directly inside SQL—and pair them with GIN indexes in production!',
                    'technical_md' => "```sql\n-- ->> extracts a JSON key as plain TEXT\nSELECT id, user_id, event_name, metadata_json->>'device' AS device\nFROM web_events\nWHERE metadata_json->>'device' = 'mobile'\nORDER BY id;\n```\n\n**Performance Tip (SARGability):** Avoid `WHERE EXTRACT(YEAR FROM ordered_at) = 2026` on indexed timestamps; write range filters (`ordered_at >= '2026-01-01' AND ordered_at < '2027-01-01'`) so PostgreSQL can use a B-Tree index.",
                    'examples_json' => [
                        ['title' => 'Extract device and payment from JSONB', 'sql' => "SELECT event_name, metadata_json->>'device' AS device, metadata_json->>'payment' AS payment FROM web_events ORDER BY id;"],
                        ['title' => 'Inspect query execution plan with EXPLAIN', 'sql' => "EXPLAIN SELECT * FROM web_events WHERE event_name = 'signup';"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Using -> instead of ->> when comparing to text',
                            'wrong' => "WHERE metadata_json->'device' = 'mobile'",
                            'right' => "WHERE metadata_json->>'device' = 'mobile'",
                            'note' => '`->` returns JSONB; `->>` extracts plain `TEXT` for `=` comparisons.',
                        ],
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => [
                    'en' => "From `web_events`, select `id`, `user_id`, `event_name`, and `metadata_json->>'device' AS device` for events where `metadata_json->>'device' = 'mobile'`, ordered by `id`.",
                    'id' => "Dari `web_events`, pilih `id`, `user_id`, `event_name`, dan `metadata_json->>'device' AS device` untuk event dengan `metadata_json->>'device' = 'mobile'`, urutkan `id`.",
                ],
                'starter_sql' => "SELECT id, user_id, event_name, metadata_json->>'device' AS device\nFROM web_events\nWHERE ",
                'reference_solution_sql' => "SELECT id, user_id, event_name, metadata_json->>'device' AS device FROM web_events WHERE metadata_json->>'device' = 'mobile' ORDER BY id;",
                'check_type' => ExerciseCheckType::SelectResult,
                'order_sensitive' => true,
                'strict_column_names' => true,
                'hints_json' => [
                    'en' => ["Use `->>` so the extracted value is TEXT: `WHERE metadata_json->>'device' = 'mobile'`.", 'Finish with `ORDER BY id;`.'],
                    'id' => ["Gunakan `->>` agar hasilnya TEXT: `WHERE metadata_json->>'device' = 'mobile'`.", 'Akhiri dengan `ORDER BY id;`.'],
                ],
                'xp_reward' => 120,
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'What is the difference between `->` and `->>` on a `JSONB` column?',
                        'id' => 'Apa perbedaan operator `->` dan `->>` pada kolom `JSONB`?',
                    ],
                    'options_json' => [
                        'en' => ['`->` returns JSON/JSONB; `->>` returns plain TEXT', 'They are identical', '`->>` deletes the key', '`->` only works on integers'],
                        'id' => ['`->` mengembalikan JSON/JSONB; `->>` mengembalikan TEXT biasa', 'Keduanya sama', '`->>` menghapus key', '`->` hanya untuk angka'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Use `->>` when comparing extracted JSON strings with `=` or `ILIKE`.',
                        'id' => 'Gunakan `->>` saat membandingkan teks hasil ekstraksi JSON dengan `=` atau `ILIKE`.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Which date filter is SARGable (can use a standard B-Tree index on `ordered_at`)?',
                        'id' => 'Filter tanggal mana yang SARGable (dapat memakai indeks B-Tree standar pada `ordered_at`)?',
                    ],
                    'options_json' => [
                        'en' => ["ordered_at >= '2026-10-01' AND ordered_at < '2026-11-01'", 'EXTRACT(MONTH FROM ordered_at) = 10', "TO_CHAR(ordered_at, 'YYYY-MM') = '2026-10'", "DATE(ordered_at) = '2026-10-01'"],
                        'id' => ["ordered_at >= '2026-10-01' AND ordered_at < '2026-11-01'", 'EXTRACT(MONTH FROM ordered_at) = 10', "TO_CHAR(ordered_at, 'YYYY-MM') = '2026-10'", "DATE(ordered_at) = '2026-10-01'"],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Range comparisons leave the indexed column unwrapped so B-Tree range scans work.',
                        'id' => 'Perbandingan rentang membiarkan kolom terindeks tetap polos sehingga B-Tree dapat bekerja.',
                    ],
                ],
            ],
        ]);

        // 5.1.2
        $this->seedLesson($m51, $commerce, [
            'slug' => 'data-cleaning-text-and-dates',
            'order_index' => 2,
            'xp_reward' => 120,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: String Functions & DATE_TRUNC', 'url' => 'https://www.postgresql.org/docs/current/functions-string.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Data Cleaning: TRIM, INITCAP & DATE_TRUNC',
                    'objectives_json' => [
                        'Normalize messy whitespace and casing (`  jakarta ` vs `Jakarta`) with `TRIM` and `INITCAP`.',
                        'Bucket timestamps into months or weeks using `DATE_TRUNC`.',
                        'Prevent split-group bugs caused by dirty user input.',
                    ],
                    'analogy_md' => 'In `users`, notice `'.'  jakarta '.'` and `bandung` are typed inconsistently! If you `GROUP BY city` directly, `"  jakarta "` and `"Jakarta"` split into two separate bars on your chart. Cleaning first with `INITCAP(TRIM(city))` merges them accurately.',
                    'technical_md' => "```sql\n-- Merge dirty city casing and whitespace\nSELECT INITCAP(TRIM(city)) AS clean_city, COUNT(*) AS user_count\nFROM users\nGROUP BY INITCAP(TRIM(city))\nORDER BY user_count DESC, clean_city ASC;\n\n-- Monthly order volume\nSELECT DATE_TRUNC('month', ordered_at)::DATE AS order_month, COUNT(*) AS orders\nFROM orders\nGROUP BY 1\nORDER BY 1;\n```",
                    'examples_json' => [
                        ['title' => 'See raw vs cleaned city names', 'sql' => 'SELECT id, city, INITCAP(TRIM(city)) AS clean_city FROM users ORDER BY id;'],
                        ['title' => 'Monthly paid order counts', 'sql' => "SELECT DATE_TRUNC('month', ordered_at)::DATE AS order_month, COUNT(*) AS paid_orders FROM orders WHERE status = 'paid' GROUP BY 1 ORDER BY 1;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Grouping raw dirty strings directly',
                            'wrong' => 'SELECT city, COUNT(*) FROM users GROUP BY city;',
                            'right' => 'SELECT INITCAP(TRIM(city)) AS clean_city, COUNT(*) FROM users GROUP BY INITCAP(TRIM(city));',
                            'note' => 'Trailing spaces and inconsistent casing split identical cities into separate groups.',
                        ],
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => [
                    'en' => 'Standardize `users.city` with `INITCAP(TRIM(city)) AS clean_city` and count users (`COUNT(*) AS user_count`) per cleaned city, ordered by `user_count DESC, clean_city ASC`.',
                    'id' => 'Rapikan `users.city` memakai `INITCAP(TRIM(city)) AS clean_city` dan hitung jumlah pengguna (`COUNT(*) AS user_count`) per kota bersih, urutkan `user_count DESC, clean_city ASC`.',
                ],
                'starter_sql' => "SELECT INITCAP(TRIM(city)) AS clean_city, COUNT(*) AS user_count\nFROM users\nGROUP BY \nORDER BY user_count DESC, clean_city ASC;",
                'reference_solution_sql' => 'SELECT INITCAP(TRIM(city)) AS clean_city, COUNT(*) AS user_count FROM users GROUP BY INITCAP(TRIM(city)) ORDER BY user_count DESC, clean_city ASC;',
                'check_type' => ExerciseCheckType::SelectResult,
                'order_sensitive' => true,
                'strict_column_names' => true,
                'hints_json' => [
                    'en' => ['Group by the exact cleaned expression: `GROUP BY INITCAP(TRIM(city))`.'],
                    'id' => ['Kelompokkan dengan ekspresi bersih yang sama: `GROUP BY INITCAP(TRIM(city))`.'],
                ],
                'xp_reward' => 120,
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'What does `TRIM(\'  jakarta \')` return?',
                        'id' => 'Apa hasil dari `TRIM(\'  jakarta \')`?',
                    ],
                    'options_json' => [
                        'en' => ["'jakarta'", "'JAKARTA'", "'  jakarta'", 'NULL'],
                        'id' => ["'jakarta'", "'JAKARTA'", "'  jakarta'", 'NULL'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`TRIM()` strips leading and trailing whitespace while keeping letter casing intact.',
                        'id' => '`TRIM()` menghapus spasi di awal dan akhir tanpa mengubah huruf besar/kecil.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'What does `DATE_TRUNC(\'month\', timestamp)` do?',
                        'id' => 'Apa fungsi `DATE_TRUNC(\'month\', timestamp)`?',
                    ],
                    'options_json' => [
                        'en' => ['Truncates every timestamp down to the first day/time of its month', 'Deletes rows from that month', 'Extracts only the day of week', 'Converts dates to strings'],
                        'id' => ['Membulatkan timestamp ke awal bulan tersebut', 'Menghapus baris pada bulan itu', 'Mengambil hari dalam minggu', 'Mengubah tanggal jadi teks'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`DATE_TRUNC` groups arbitrary timestamps cleanly into day, week, or month buckets.',
                        'id' => '`DATE_TRUNC` mengelompokkan stempel waktu ke bucket hari, minggu, atau bulan.',
                    ],
                ],
            ],
        ]);

        // 5.2.1
        $this->seedLesson($m52, $commerce, [
            'slug' => 'funnel-and-conversion-analysis',
            'order_index' => 1,
            'xp_reward' => 120,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Aggregate FILTER Clause', 'url' => 'https://www.postgresql.org/docs/current/sql-expressions.html#SYNTAX-AGGREGATES'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Product Funnel Analysis with FILTER (WHERE ...)',
                    'objectives_json' => [
                        'Build single-pass conversion funnels with PostgreSQL’s `COUNT(DISTINCT user_id) FILTER (WHERE ...)`.',
                        'Prevent double-counting repeat events using `DISTINCT`.',
                        'Calculate conversion percentages cleanly.',
                    ],
                    'analogy_md' => 'Every product team tracks the **funnel**: how many unique users *signed up* -> *added to cart* -> *paid at checkout*? PostgreSQL’s `FILTER (WHERE ...)` syntax reads almost like plain English and avoids clunky nested `CASE` expressions!',
                    'technical_md' => "```sql\nSELECT\n    COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'signup') AS signed_up,\n    COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'add_to_cart') AS added_to_cart,\n    COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'checkout_paid') AS converted\nFROM web_events;\n```\n\n**Dialect Note:** `FILTER (WHERE ...)` is standard SQL implemented natively in PostgreSQL and SQLite; MySQL/SQL Server use `COUNT(DISTINCT CASE WHEN ... THEN user_id END)`.",
                    'examples_json' => [
                        ['title' => 'Signup-to-checkout conversion funnel', 'sql' => "SELECT\n    COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'signup') AS signed_up,\n    COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'add_to_cart') AS added_to_cart,\n    COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'checkout_paid') AS converted\nFROM web_events;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Counting total events instead of DISTINCT users',
                            'wrong' => "COUNT(*) FILTER (WHERE event_name = 'add_to_cart')",
                            'right' => "COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'add_to_cart')",
                            'note' => 'A user who clicks Add to Cart 5 times should only count once in a user funnel.',
                        ],
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => [
                    'en' => "From `web_events`, calculate unique users at each funnel stage: `signed_up` (`event_name = 'signup'`), `added_to_cart` (`'add_to_cart'`), and `converted` (`'checkout_paid'`).",
                    'id' => "Dari `web_events`, hitung pengguna unik tiap tahap funnel: `signed_up` (`event_name = 'signup'`), `added_to_cart` (`'add_to_cart'`), dan `converted` (`'checkout_paid'`).",
                ],
                'starter_sql' => "SELECT\n    COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'signup') AS signed_up,\n    \nFROM web_events;",
                'reference_solution_sql' => "SELECT COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'signup') AS signed_up, COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'add_to_cart') AS added_to_cart, COUNT(DISTINCT user_id) FILTER (WHERE event_name = 'checkout_paid') AS converted FROM web_events;",
                'check_type' => ExerciseCheckType::SelectResult,
                'strict_column_names' => true,
                'hints_json' => [
                    'en' => ['Repeat the `COUNT(DISTINCT user_id) FILTER (WHERE event_name = ...)` pattern for `added_to_cart` and `converted`.'],
                    'id' => ['Ulangi pola `COUNT(DISTINCT user_id) FILTER (WHERE event_name = ...)` untuk `added_to_cart` dan `converted`.'],
                ],
                'xp_reward' => 120,
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'Why should funnel metrics use `COUNT(DISTINCT user_id)` instead of `COUNT(*)`?',
                        'id' => 'Mengapa metrik funnel sebaiknya memakai `COUNT(DISTINCT user_id)` daripada `COUNT(*)`?',
                    ],
                    'options_json' => [
                        'en' => ['One user firing an event multiple times should only count once per stage', '`COUNT(*)` fails with `FILTER`', '`DISTINCT` sorts alphabetically', '`COUNT(*)` ignores `NULL`'],
                        'id' => ['Satu pengguna yang memicu event berkali-kali cukup dihitung sekali per tahap', '`COUNT(*)` gagal dipakai bersama `FILTER`', '`DISTINCT` mengurutkan huruf', '`COUNT(*)` mengabaikan `NULL`'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Conversion funnels measure unique people advancing between stages.',
                        'id' => 'Funnel konversi mengukur pengguna unik yang melaju antar tahap.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'How do you write conditional aggregation in MySQL or SQL Server where `FILTER (WHERE ...)` is unavailable?',
                        'id' => 'Bagaimana menulis agregasi kondisional di MySQL/SQL Server yang belum mendukung `FILTER (WHERE ...)`?',
                    ],
                    'options_json' => [
                        'en' => ['`COUNT(DISTINCT CASE WHEN ... THEN user_id END)`', '`WHERE` inside `SELECT`', '`GROUP BY` inside `FROM`', '`HAVING` inside `SELECT`'],
                        'id' => ['`COUNT(DISTINCT CASE WHEN ... THEN user_id END)`', '`WHERE` di dalam `SELECT`', '`GROUP BY` di dalam `FROM`', '`HAVING` di dalam `SELECT`'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`CASE WHEN ... THEN user_id END` returns `NULL` for non-matching rows, which `COUNT` skips.',
                        'id' => '`CASE WHEN ... THEN user_id END` mengembalikan `NULL` untuk baris non-target yang otomatis diabaikan `COUNT`.',
                    ],
                ],
            ],
        ]);

        // 5.2.2 Capstone
        $this->seedLesson($m52, $commerce, [
            'slug' => 'capstone-margin-profitability-audit',
            'order_index' => 2,
            'xp_reward' => 150,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Full SQL Reference', 'url' => 'https://www.postgresql.org/docs/current/queries.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Capstone: E-Commerce Margin & Profitability Audit',
                    'objectives_json' => [
                        'Combine CTEs, multi-table `INNER JOIN`s, `WHERE`, `GROUP BY`, and derived profit math.',
                        'Exclude refunded orders accurately before summing revenue and cost.',
                        'Produce an executive-ready category profitability table.',
                    ],
                    'analogy_md' => 'Revenue alone can mislead executives: a display monitor brings huge revenue, while peripherals might deliver healthier margins! In this final capstone, combine everything you learned—joins, filtering, CTEs, and aggregation—to surface **gross profit by category**.',
                    'technical_md' => "```sql\nWITH product_margin AS (\n    SELECT\n        p.category,\n        SUM(oi.line_total_idr) AS revenue_idr,\n        SUM(oi.quantity * p.cost_idr) AS cost_idr\n    FROM order_items oi\n    INNER JOIN orders o ON o.id = oi.order_id\n    INNER JOIN products p ON p.id = oi.product_id\n    WHERE o.status = 'paid'\n    GROUP BY p.category\n)\nSELECT\n    category,\n    revenue_idr,\n    revenue_idr - cost_idr AS gross_profit_idr\nFROM product_margin\nORDER BY gross_profit_idr DESC;\n```",
                    'examples_json' => [
                        ['title' => 'Inspect paid order line margins', 'sql' => "SELECT o.id, p.name, oi.line_total_idr, oi.quantity * p.cost_idr AS cost_idr FROM order_items oi INNER JOIN orders o ON o.id = oi.order_id INNER JOIN products p ON p.id = oi.product_id WHERE o.status = 'paid' ORDER BY o.id;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Including refunded orders inside revenue totals',
                            'wrong' => 'Summing `order_items` without joining `orders` to filter `o.status = \'paid\'`',
                            'right' => "Join `orders` and filter `WHERE o.status = 'paid'`",
                            'note' => 'Refunded orders inflate revenue and distort gross profit.',
                        ],
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => [
                    'en' => "Build a CTE `product_margin` summarizing `p.category`, `SUM(oi.line_total_idr) AS revenue_idr`, and `SUM(oi.quantity * p.cost_idr) AS cost_idr` for `o.status = 'paid'`, then select `category`, `revenue_idr`, and `revenue_idr - cost_idr AS gross_profit_idr` ordered by `gross_profit_idr DESC`.",
                    'id' => "Buat CTE `product_margin` berisi `p.category`, `SUM(oi.line_total_idr) AS revenue_idr`, dan `SUM(oi.quantity * p.cost_idr) AS cost_idr` untuk `o.status = 'paid'`, lalu tampilkan `category`, `revenue_idr`, dan `revenue_idr - cost_idr AS gross_profit_idr` urut `gross_profit_idr DESC`.",
                ],
                'starter_sql' => "WITH product_margin AS (\n    SELECT p.category,\n           SUM(oi.line_total_idr) AS revenue_idr,\n           SUM(oi.quantity * p.cost_idr) AS cost_idr\n    FROM order_items oi\n    \n)\nSELECT category, revenue_idr, revenue_idr - cost_idr AS gross_profit_idr\nFROM product_margin\nORDER BY gross_profit_idr DESC;",
                'reference_solution_sql' => "WITH product_margin AS (SELECT p.category, SUM(oi.line_total_idr) AS revenue_idr, SUM(oi.quantity * p.cost_idr) AS cost_idr FROM order_items oi INNER JOIN orders o ON o.id = oi.order_id INNER JOIN products p ON p.id = oi.product_id WHERE o.status = 'paid' GROUP BY p.category) SELECT category, revenue_idr, revenue_idr - cost_idr AS gross_profit_idr FROM product_margin ORDER BY gross_profit_idr DESC;",
                'check_type' => ExerciseCheckType::SelectResult,
                'order_sensitive' => true,
                'strict_column_names' => true,
                'hints_json' => [
                    'en' => ['Join `orders o ON o.id = oi.order_id` and `products p ON p.id = oi.product_id`.', "Filter `WHERE o.status = 'paid'` and `GROUP BY p.category`."],
                    'id' => ['Gabungkan `orders o ON o.id = oi.order_id` dan `products p ON p.id = oi.product_id`.', "Saring `WHERE o.status = 'paid'` lalu `GROUP BY p.category`."],
                ],
                'xp_reward' => 150,
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'Why must we join `orders` even though `order_items` already has `line_total_idr`?',
                        'id' => 'Mengapa kita tetap harus me-join `orders` meskipun `order_items` sudah memiliki `line_total_idr`?',
                    ],
                    'options_json' => [
                        'en' => ['To exclude refunded or unpaid orders using `orders.status`', 'Because `order_items` has no numbers', 'To multiply quantities twice', 'Because CTEs require 3 tables'],
                        'id' => ['Untuk mengecualikan pesanan refunded/belum dibayar lewat `orders.status`', 'Karena `order_items` tidak punya angka', 'Untuk mengalikan kuantitas dua kali', 'Karena CTE mewajibkan 3 tabel'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Order payment status lives on `orders.status`, so filtering out refunds requires joining `orders`.',
                        'id' => 'Status pembayaran berada di `orders.status`, sehingga menyaring refund wajib me-join `orders`.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'In what logical order does PostgreSQL process your final `SELECT` query?',
                        'id' => 'Dalam urutan logis apa PostgreSQL memproses kueri `SELECT` akhirmu?',
                    ],
                    'options_json' => [
                        'en' => ['FROM / JOIN -> WHERE -> GROUP BY -> HAVING -> SELECT -> ORDER BY -> LIMIT', 'SELECT -> FROM -> WHERE -> GROUP BY', 'ORDER BY -> WHERE -> FROM -> SELECT', 'LIMIT -> GROUP BY -> FROM'],
                        'id' => ['FROM / JOIN -> WHERE -> GROUP BY -> HAVING -> SELECT -> ORDER BY -> LIMIT', 'SELECT -> FROM -> WHERE -> GROUP BY', 'ORDER BY -> WHERE -> FROM -> SELECT', 'LIMIT -> GROUP BY -> FROM'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'Understanding logical execution order prevents alias, `WHERE` vs `HAVING`, and window mistakes.',
                        'id' => 'Memahami urutan eksekusi logis mencegah kesalahan alias, `WHERE` vs `HAVING`, dan window function.',
                    ],
                ],
            ],
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function seedLesson(Module $module, Dataset $dataset, array $data): void
    {
        $lesson = Lesson::query()->updateOrCreate(
            ['slug' => $data['slug']],
            [
                'module_id' => $module->id,
                'order_index' => $data['order_index'],
                'status' => ContentStatus::Published,
                'xp_reward' => $data['xp_reward'],
                'sources_json' => $data['sources_json'],
            ]
        );

        foreach ($data['translations'] as $locale => $translation) {
            LessonTranslation::query()->updateOrCreate(
                ['lesson_id' => $lesson->id, 'locale' => $locale],
                [
                    'title' => $translation['title'],
                    'objectives_json' => $translation['objectives_json'],
                    'analogy_md' => $translation['analogy_md'],
                    'technical_md' => $translation['technical_md'],
                    'examples_json' => $translation['examples_json'],
                    'mistakes_json' => $translation['mistakes_json'],
                    'is_complete' => true,
                ]
            );
        }

        $exerciseData = $data['exercise'];
        Exercise::query()->updateOrCreate(
            ['lesson_id' => $lesson->id, 'order_index' => 1],
            [
                'dataset_id' => $dataset->id,
                'prompt' => $exerciseData['prompt'],
                'starter_sql' => $exerciseData['starter_sql'],
                'reference_solution_sql' => $exerciseData['reference_solution_sql'],
                'check_type' => $exerciseData['check_type'],
                'verify_query_sql' => $exerciseData['verify_query_sql'] ?? null,
                'order_sensitive' => $exerciseData['order_sensitive'] ?? false,
                'strict_column_names' => $exerciseData['strict_column_names'] ?? false,
                'hints_json' => $exerciseData['hints_json'],
                'xp_reward' => $exerciseData['xp_reward'],
            ]
        );

        foreach ($data['quizzes'] as $idx => $quiz) {
            QuizQuestion::query()->updateOrCreate(
                ['lesson_id' => $lesson->id, 'order_index' => $idx + 1],
                [
                    'question' => $quiz['question'],
                    'options_json' => $quiz['options_json'],
                    'correct_option_index' => $quiz['correct_option_index'],
                    'explanation' => $quiz['explanation'],
                ]
            );
        }
    }
}
