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

        // 5-Level Roadmap (Levels 1-2 live in MVP; Levels 3-5 visible as Coming Soon)
        $level1 = Level::query()->updateOrCreate(['slug' => 'database-fundamentals'], [
            'order_index' => 1,
            'title' => ['en' => 'Database Fundamentals', 'id' => 'Dasar-Dasar Basis Data'],
            'description' => [
                'en' => 'Understand tables, rows, columns, keys, and relationships with zero prior tech background.',
                'id' => 'Pahami tabel, baris, kolom, kunci, dan relasi tanpa perlu latar belakang teknis sebelumnya.',
            ],
            'is_published' => true,
        ]);

        $level2 = Level::query()->updateOrCreate(['slug' => 'basic-sql'], [
            'order_index' => 2,
            'title' => ['en' => 'Basic SQL', 'id' => 'Dasar SQL'],
            'description' => [
                'en' => 'Retrieve, filter, sort, and safely modify real data with core PostgreSQL statements.',
                'id' => 'Ambil, saring, urutkan, dan ubah data secara aman dengan perintah inti PostgreSQL.',
            ],
            'is_published' => true,
        ]);

        Level::query()->updateOrCreate(['slug' => 'intermediate-sql'], [
            'order_index' => 3,
            'title' => ['en' => 'Intermediate SQL', 'id' => 'SQL Menengah'],
            'description' => [
                'en' => 'Aggregations, GROUP BY, JOINs, subqueries, and clean database normalization.',
                'id' => 'Agregasi, GROUP BY, JOIN, subquery, dan normalisasi basis data yang rapi.',
            ],
            'is_published' => false,
        ]);

        Level::query()->updateOrCreate(['slug' => 'advanced-sql'], [
            'order_index' => 4,
            'title' => ['en' => 'Advanced SQL', 'id' => 'SQL Lanjutan'],
            'description' => [
                'en' => 'CTEs, window functions, B-Tree indexes, ACID transactions, EXPLAIN, and views.',
                'id' => 'CTE, window function, indeks B-Tree, transaksi ACID, EXPLAIN, dan view.',
            ],
            'is_published' => false,
        ]);

        Level::query()->updateOrCreate(['slug' => 'data-analyst-ds-track'], [
            'order_index' => 5,
            'title' => ['en' => 'Data Analyst & Data Science Track', 'id' => 'Jalur Data Analyst & Data Science'],
            'description' => [
                'en' => 'Data cleaning, date/text functions, cohort & funnel analysis, and real business case studies.',
                'id' => 'Pembersihan data, fungsi tanggal/teks, analisis kohort & funnel, dan studi kasus bisnis nyata.',
            ],
            'is_published' => false,
        ]);

        // Modules for Level 1 & Level 2
        $m11 = Module::query()->updateOrCreate(['slug' => 'intro-to-tables'], [
            'level_id' => $level1->id,
            'order_index' => 1,
            'title' => ['en' => 'Data, Tables & Columns', 'id' => 'Data, Tabel & Kolom'],
            'description' => [
                'en' => 'See how everyday information is organized inside relational tables.',
                'id' => 'Lihat bagaimana informasi sehari-hari ditata dalam tabel relasional.',
            ],
            'is_published' => true,
        ]);

        $m12 = Module::query()->updateOrCreate(['slug' => 'keys-and-relationships'], [
            'level_id' => $level1->id,
            'order_index' => 2,
            'title' => ['en' => 'Keys & Relationships', 'id' => 'Kunci & Relasi'],
            'description' => [
                'en' => 'Learn how Primary Keys and Foreign Keys connect tables cleanly.',
                'id' => 'Pelajari cara Primary Key dan Foreign Key menghubungkan antar tabel secara rapi.',
            ],
            'is_published' => true,
        ]);

        $m21 = Module::query()->updateOrCreate(['slug' => 'selecting-and-filtering'], [
            'level_id' => $level2->id,
            'order_index' => 1,
            'title' => ['en' => 'Selecting & Filtering Data', 'id' => 'Memilih & Menyaring Data'],
            'description' => [
                'en' => 'Pick exact columns, rename outputs with aliases, and filter rows with WHERE.',
                'id' => 'Pilih kolom tertentu, beri alias, dan saring baris dengan WHERE.',
            ],
            'is_published' => true,
        ]);

        $m22 = Module::query()->updateOrCreate(['slug' => 'sorting-and-modifying'], [
            'level_id' => $level2->id,
            'order_index' => 2,
            'title' => ['en' => 'Sorting, Limiting & Modifying Rows', 'id' => 'Mengurutkan, Membatasi & Mengubah Baris'],
            'description' => [
                'en' => 'Rank results with ORDER BY & LIMIT and safely run INSERT, UPDATE, and DELETE.',
                'id' => 'Urutkan hasil dengan ORDER BY & LIMIT serta jalankan INSERT, UPDATE, dan DELETE secara aman.',
            ],
            'is_published' => true,
        ]);

        // --- LEVEL 1 LESSONS (Full EN + ID) ---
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
                        'Explain what a relational database is in plain language.',
                        'Distinguish between a spreadsheet and a database.',
                        'Run your very first PostgreSQL SELECT query.',
                    ],
                    'analogy_md' => 'Think of a **database** like a well-organized campus library catalog. Instead of flipping through random notebooks, every book, student, and loan sits on a labeled shelf so anyone can find an exact answer in milliseconds—even when thousands of people ask at the same time.',
                    'technical_md' => "A **Relational Database Management System (RDBMS)** such as **PostgreSQL** stores structured data in tables and lets you ask questions using **SQL** (*Structured Query Language*).\n\n```sql\nSELECT * FROM students;\n```\n\n- `SELECT *` means \"show all columns\".\n- `FROM students` tells PostgreSQL which table to read.\n- Every statement ends with a semicolon `;`.\n\n**Dialect Note:** Basic `SELECT * FROM table_name;` works identically across PostgreSQL, MySQL, SQLite, and SQL Server.",
                    'examples_json' => [
                        ['title' => 'View all students', 'sql' => 'SELECT * FROM students;'],
                        ['title' => 'View all library books', 'sql' => 'SELECT * FROM books;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Misspelling the table name',
                            'wrong' => 'SELECT * FROM student;',
                            'right' => 'SELECT * FROM students;',
                            'note' => 'Table names must match the schema exactly (plural `students`).',
                        ],
                        [
                            'title' => 'Forgetting FROM',
                            'wrong' => 'SELECT * students;',
                            'right' => 'SELECT * FROM students;',
                            'note' => 'Always include `FROM` before the table name.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Apa Itu Data & Mengapa Basis Data Ada',
                    'objectives_json' => [
                        'Menjelaskan apa itu basis data relasional dengan bahasa sederhana.',
                        'Membedakan spreadsheet biasa dengan basis data.',
                        'Menjalankan kueri SELECT PostgreSQL pertamamu.',
                    ],
                    'analogy_md' => 'Bayangkan **basis data** seperti katalog perpustakaan kampus yang super rapi. Alih-alih membuka buku catatan acak, setiap data mahasiswa, buku, dan peminjaman tersimpan di rak berlabel sehingga jawaban bisa ditemukan dalam hitungan milidetik—bahkan saat ribuan orang mencari bersamaan.',
                    'technical_md' => "**Relational Database Management System (RDBMS)** seperti **PostgreSQL** menyimpan data terstruktur dalam bentuk tabel dan memungkinkanmu bertanya menggunakan **SQL** (*Structured Query Language*).\n\n```sql\nSELECT * FROM students;\n```\n\n- `SELECT *` artinya \"tampilkan semua kolom\".\n- `FROM students` memberi tahu PostgreSQL tabel mana yang dibaca.\n- Akhiri perintah SQL dengan titik koma `;`.\n\n**Catatan Dialek:** Perintah dasar `SELECT * FROM nama_tabel;` berlaku sama di PostgreSQL, MySQL, SQLite, dan SQL Server.",
                    'examples_json' => [
                        ['title' => 'Lihat semua mahasiswa', 'sql' => 'SELECT * FROM students;'],
                        ['title' => 'Lihat semua buku perpustakaan', 'sql' => 'SELECT * FROM books;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Salah ketik nama tabel',
                            'wrong' => 'SELECT * FROM student;',
                            'right' => 'SELECT * FROM students;',
                            'note' => 'Nama tabel harus persis sama dengan skema (`students`, pakai huruf s).',
                        ],
                        [
                            'title' => 'Lupa kata kunci FROM',
                            'wrong' => 'SELECT * students;',
                            'right' => 'SELECT * FROM students;',
                            'note' => 'Selalu tulis `FROM` sebelum nama tabel.',
                        ],
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => [
                    'en' => 'Retrieve all columns and rows from the `books` table.',
                    'id' => 'Tampilkan semua kolom dan baris dari tabel `books`.',
                ],
                'starter_sql' => "-- Write your query below\nSELECT ",
                'reference_solution_sql' => 'SELECT * FROM books;',
                'check_type' => ExerciseCheckType::SelectResult,
                'order_sensitive' => false,
                'hints_json' => [
                    'en' => [
                        'You want to display every column using the asterisk symbol `*`.',
                        'Use the structure: `SELECT * FROM table_name;`',
                        'Replace `table_name` with `books`: `SELECT * FROM books;`',
                    ],
                    'id' => [
                        'Kamu ingin menampilkan semua kolom menggunakan tanda bintang `*`.',
                        'Gunakan struktur: `SELECT * FROM nama_tabel;`',
                        'Ganti `nama_tabel` dengan `books`: `SELECT * FROM books;`',
                    ],
                ],
                'xp_reward' => 50,
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'What does the `*` symbol mean in `SELECT * FROM books;`?',
                        'id' => 'Apa arti simbol `*` pada `SELECT * FROM books;`?',
                    ],
                    'options_json' => [
                        'en' => ['Only the first row', 'All columns in the table', 'Multiply every number', 'Delete the table'],
                        'id' => ['Hanya baris pertama', 'Semua kolom di dalam tabel', 'Mengalikan semua angka', 'Menghapus tabel'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => '`*` is a wildcard that selects every column in the target table.',
                        'id' => '`*` adalah wildcard untuk memilih seluruh kolom pada tabel tujuan.',
                    ],
                ],
                [
                    'question' => [
                        'en' => 'Which SQL dialect is the primary dialect taught in KyuelKuest?',
                        'id' => 'Dialek SQL mana yang menjadi dialek utama di KyuelKuest?',
                    ],
                    'options_json' => [
                        'en' => ['PostgreSQL', 'Excel Formula', 'HTML', 'MongoDB'],
                        'id' => ['PostgreSQL', 'Rumus Excel', 'HTML', 'MongoDB'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => 'KyuelKuest teaches PostgreSQL and notes key differences with MySQL, SQLite, and SQL Server.',
                        'id' => 'KyuelKuest mengajarkan PostgreSQL beserta catatan perbedaan dengan MySQL, SQLite, dan SQL Server.',
                    ],
                ],
            ],
        ]);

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
                        'Identify tables, rows (records), and columns (fields).',
                        'Recognize common PostgreSQL data types: INT, VARCHAR, DATE, BOOLEAN.',
                        'Select specific columns instead of using `*`.',
                    ],
                    'analogy_md' => "Picture a class attendance sheet: the whole sheet is a **table**, each student line is a **row**, and each vertical header (Name, Major, Year) is a **column**. **Data types** act like form rules—you can't type \"Banana\" into a Graduation Year box that expects a whole number.",
                    'technical_md' => "PostgreSQL enforces **strict static typing** on every column:\n\n- `INT` — whole numbers (e.g., `2024`, `3`)\n- `VARCHAR(n)` / `TEXT` — text strings (e.g., `'Maya Pratama'`)\n- `DATE` — calendar dates (`'2026-10-01'`)\n- `BOOLEAN` — `TRUE` or `FALSE`\n\nTo read only specific columns, list them separated by commas:\n\n```sql\nSELECT name, major FROM students;\n```\n\n**Dialect Note:** PostgreSQL uses native `BOOLEAN` (`TRUE`/`FALSE`), whereas SQLite stores booleans as `1`/`0` and SQL Server uses `BIT`.",
                    'examples_json' => [
                        ['title' => 'Pick student names and majors', 'sql' => 'SELECT name, major FROM students;'],
                        ['title' => 'Pick book titles and copy counts', 'sql' => 'SELECT title, available_copies FROM books;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Missing comma between columns',
                            'wrong' => 'SELECT name major FROM students;',
                            'right' => 'SELECT name, major FROM students;',
                            'note' => 'Without a comma, SQL thinks `major` is a nickname (alias) for `name`!',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Tabel, Baris, Kolom & Tipe Data',
                    'objectives_json' => [
                        'Mengenali tabel, baris (record), dan kolom (field).',
                        'Memahami tipe data umum PostgreSQL: INT, VARCHAR, DATE, BOOLEAN.',
                        'Memilih kolom tertentu daripada selalu memakai `*`.',
                    ],
                    'analogy_md' => 'Bayangkan daftar hadir kelas: seluruh lembar adalah **tabel**, setiap baris mahasiswa adalah **baris**, dan setiap judul vertikal (Nama, Jurusan, Tahun) adalah **kolom**. **Tipe data** adalah aturan pengisian—kamu tidak boleh menulis "Pisang" di kolom Tahun Masuk yang meminta angka bulat.',
                    'technical_md' => "PostgreSQL menerapkan **tipe data ketat** di setiap kolom:\n\n- `INT` — bilangan bulat (contoh: `2024`, `3`)\n- `VARCHAR(n)` / `TEXT` — teks (contoh: `'Maya Pratama'`)\n- `DATE` — tanggal kalender (`'2026-10-01'`)\n- `BOOLEAN` — `TRUE` atau `FALSE`\n\nUntuk membaca kolom tertentu saja, pisahkan dengan koma:\n\n```sql\nSELECT name, major FROM students;\n```\n\n**Catatan Dialek:** PostgreSQL memiliki tipe `BOOLEAN` asli (`TRUE`/`FALSE`), sedangkan SQLite menyimpannya sebagai `1`/`0`.",
                    'examples_json' => [
                        ['title' => 'Ambil nama dan jurusan mahasiswa', 'sql' => 'SELECT name, major FROM students;'],
                        ['title' => 'Ambil judul buku dan jumlah stok', 'sql' => 'SELECT title, available_copies FROM books;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Lupa tanda koma antar kolom',
                            'wrong' => 'SELECT name major FROM students;',
                            'right' => 'SELECT name, major FROM students;',
                            'note' => 'Tanpa koma, SQL mengira `major` adalah nama alias untuk kolom `name`!',
                        ],
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => [
                    'en' => 'Select only the `title` and `author` columns from the `books` table.',
                    'id' => 'Pilih hanya kolom `title` dan `author` dari tabel `books`.',
                ],
                'starter_sql' => "SELECT \nFROM books;",
                'reference_solution_sql' => 'SELECT title, author FROM books;',
                'check_type' => ExerciseCheckType::SelectResult,
                'order_sensitive' => false,
                'hints_json' => [
                    'en' => [
                        'List the exact column names after `SELECT`.',
                        'Separate multiple column names with a comma `,`.',
                        'Try: `SELECT title, author FROM books;`',
                    ],
                    'id' => [
                        'Tuliskan nama kolom yang diminta setelah `SELECT`.',
                        'Pisahkan nama kolom dengan tanda koma `,`.',
                        'Coba: `SELECT title, author FROM books;`',
                    ],
                ],
                'xp_reward' => 50,
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'Which data type is best for storing whether a library book has been returned (`TRUE` or `FALSE`)?',
                        'id' => 'Tipe data apa yang paling tepat untuk menyimpan status apakah buku sudah dikembalikan (`TRUE` atau `FALSE`)?',
                    ],
                    'options_json' => [
                        'en' => ['BOOLEAN', 'DATE', 'INT', 'VARCHAR(50)'],
                        'id' => ['BOOLEAN', 'DATE', 'INT', 'VARCHAR(50)'],
                    ],
                    'correct_option_index' => 0,
                    'explanation' => [
                        'en' => '`BOOLEAN` stores exact truth values (`TRUE` or `FALSE`) natively in PostgreSQL.',
                        'id' => '`BOOLEAN` menyimpan nilai benar/salah (`TRUE` atau `FALSE`) secara bawaan di PostgreSQL.',
                    ],
                ],
            ],
        ]);

        $this->seedLesson($m12, $library, [
            'slug' => 'primary-and-foreign-keys',
            'order_index' => 1,
            'xp_reward' => 50,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Constraints (Primary & Foreign Keys)', 'url' => 'https://www.postgresql.org/docs/current/ddl-constraints.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Primary Keys & Foreign Keys',
                    'objectives_json' => [
                        'Explain why every table needs a unique Primary Key.',
                        'Understand how a Foreign Key references another table safely.',
                        'Inspect key columns in a real linked table (`loans`).',
                    ],
                    'analogy_md' => 'Two students can share the exact same name, so a university gives every student a unique **Student ID**—that is a **Primary Key**. When a student borrows a book, the library writes their Student ID on the loan slip instead of rewriting their full name and address—that reference is a **Foreign Key**.',
                    'technical_md' => "- **Primary Key (`PK`):** Uniquely identifies each row (`NOT NULL` and `UNIQUE`), like `students.id`.\n- **Foreign Key (`FK`):** A column in one table that points to a Primary Key in another table, like `loans.student_id -> students.id`.\n\n```sql\nSELECT id, student_id, book_id FROM loans;\n```\n\n**Dialect Note:** Auto-incrementing primary keys use `GENERATED ALWAYS AS IDENTITY` or `SERIAL` in PostgreSQL, `AUTO_INCREMENT` in MySQL, and `IDENTITY(1,1)` in SQL Server.",
                    'examples_json' => [
                        ['title' => 'Inspect foreign keys in loans', 'sql' => 'SELECT id, student_id, book_id, returned FROM loans;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Using a person\'s name as a Primary Key',
                            'wrong' => 'name VARCHAR(100) PRIMARY KEY',
                            'right' => 'id INT PRIMARY KEY',
                            'note' => 'Names can repeat or change; numeric IDs stay unique forever.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Primary Key & Foreign Key',
                    'objectives_json' => [
                        'Menjelaskan mengapa setiap tabel membutuhkan Primary Key yang unik.',
                        'Memahami cara Foreign Key merujuk tabel lain secara aman.',
                        'Memeriksa kolom kunci di tabel relasi (`loans`).',
                    ],
                    'analogy_md' => 'Dua mahasiswa bisa punya nama persis sama, jadi kampus memberi setiap mahasiswa **NIM (Nomor Induk)** yang unik—itulah **Primary Key**. Saat meminjam buku, perpustakaan cukup mencatat NIM di slip peminjaman tanpa menulis ulang nama dan alamat—rujukan itulah **Foreign Key**.',
                    'technical_md' => "- **Primary Key (`PK`):** Pengenal unik tiap baris (tidak boleh kosong/`NULL` dan tidak boleh kembar), seperti `students.id`.\n- **Foreign Key (`FK`):** Kolom yang merujuk ke Primary Key tabel lain, seperti `loans.student_id -> students.id`.\n\n```sql\nSELECT id, student_id, book_id FROM loans;\n```\n\n**Catatan Dialek:** Kunci otomatis bertambah memakai `GENERATED ALWAYS AS IDENTITY`/`SERIAL` di PostgreSQL, sedangkan MySQL memakai `AUTO_INCREMENT`.",
                    'examples_json' => [
                        ['title' => 'Periksa foreign key di tabel loans', 'sql' => 'SELECT id, student_id, book_id, returned FROM loans;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Memakai nama orang sebagai Primary Key',
                            'wrong' => 'name VARCHAR(100) PRIMARY KEY',
                            'right' => 'id INT PRIMARY KEY',
                            'note' => 'Nama orang bisa kembar atau berubah; ID angka selalu unik.',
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
                'order_sensitive' => false,
                'hints_json' => [
                    'en' => [
                        'Check the Schema tab to verify exact column names in `loans`.',
                        'List all three columns separated by commas.',
                        'Try: `SELECT student_id, book_id, loan_date FROM loans;`',
                    ],
                    'id' => [
                        'Cek tab Skema untuk memastikan ejaan kolom di tabel `loans`.',
                        'Tulis ketiga kolom dipisahkan tanda koma.',
                        'Coba: `SELECT student_id, book_id, loan_date FROM loans;`',
                    ],
                ],
                'xp_reward' => 50,
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'Can two rows in the same table have the same Primary Key value?',
                        'id' => 'Apakah dua baris di tabel yang sama boleh punya nilai Primary Key yang sama?',
                    ],
                    'options_json' => [
                        'en' => ['Yes, if their names differ', 'No, Primary Keys must be unique', 'Only on Mondays', 'Yes, if it is NULL'],
                        'id' => ['Boleh, asal namanya berbeda', 'Tidak, Primary Key harus unik', 'Hanya jika kolomnya angka', 'Boleh jika nilainya NULL'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'A Primary Key enforces both uniqueness and NOT NULL.',
                        'id' => 'Primary Key selalu menjamin nilai unik dan tidak boleh NULL.',
                    ],
                ],
            ],
        ]);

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
                        'Tell apart One-to-One, One-to-Many, and Many-to-Many relationships.',
                        'Recognize how a junction table (`loans`) connects students and books.',
                        'Query a relationship table for active records.',
                    ],
                    'analogy_md' => "- **One-to-One (1:1):** One student has one campus ID card.\n- **One-to-Many (1:N):** One author writes many books.\n- **Many-to-Many (N:M):** Many students can borrow many books over time—tracked by a middle table (`loans`).",
                    'technical_md' => "In relational databases, **Many-to-Many (`N:M`)** relationships are represented using a **junction table** that holds Foreign Keys to both sides (`loans.student_id` and `loans.book_id`).\n\n```sql\nSELECT student_id, book_id FROM loans WHERE returned = FALSE;\n```",
                    'examples_json' => [
                        ['title' => 'See loans not yet returned', 'sql' => 'SELECT id, student_id, book_id FROM loans WHERE returned = FALSE;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Storing a comma-separated list of book IDs in one column',
                            'wrong' => "borrowed_books = '101,103,104'",
                            'right' => 'Separate rows in a `loans` table',
                            'note' => 'Comma-separated lists break Foreign Keys and make querying painful.',
                        ],
                    ],
                ],
                'id' => [
                    'title' => 'Relasi Tabel: 1:1, 1:N, dan N:M',
                    'objectives_json' => [
                        'Membedakan relasi One-to-One, One-to-Many, dan Many-to-Many.',
                        'Memahami peran tabel penghubung (`loans`) antara mahasiswa dan buku.',
                        'Mengambil data peminjaman yang masih aktif.',
                    ],
                    'analogy_md' => "- **One-to-One (1:1):** Satu mahasiswa punya satu Kartu Tanda Mahasiswa.\n- **One-to-Many (1:N):** Satu penulis menulis banyak buku.\n- **Many-to-Many (N:M):** Banyak mahasiswa bisa meminjam banyak buku—dicatat lewat tabel perantara (`loans`).",
                    'technical_md' => "Dalam basis data relasional, relasi **Many-to-Many (`N:M`)** diwujudkan memakai **tabel penghubung (junction table)** yang menyimpan Foreign Key ke kedua sisi (`loans.student_id` dan `loans.book_id`).\n\n```sql\nSELECT student_id, book_id FROM loans WHERE returned = FALSE;\n```",
                    'examples_json' => [
                        ['title' => 'Lihat peminjaman yang belum kembali', 'sql' => 'SELECT id, student_id, book_id FROM loans WHERE returned = FALSE;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Menyimpan daftar ID buku dipisah koma dalam satu sel',
                            'wrong' => "borrowed_books = '101,103,104'",
                            'right' => 'Baris terpisah di tabel `loans`',
                            'note' => 'Daftar dipisah koma merusak Foreign Key dan menyulitkan kueri.',
                        ],
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => [
                    'en' => 'Select `id` and `book_id` from `loans` where `returned` is `TRUE`.',
                    'id' => 'Pilih `id` dan `book_id` dari tabel `loans` yang nilai `returned`-nya adalah `TRUE`.',
                ],
                'starter_sql' => "SELECT id, book_id\nFROM loans\nWHERE ",
                'reference_solution_sql' => 'SELECT id, book_id FROM loans WHERE returned = TRUE;',
                'check_type' => ExerciseCheckType::SelectResult,
                'order_sensitive' => false,
                'hints_json' => [
                    'en' => [
                        'Filter rows using the `WHERE` clause.',
                        'Compare the boolean column directly: `returned = TRUE` (no quotes around TRUE).',
                        'Try: `SELECT id, book_id FROM loans WHERE returned = TRUE;`',
                    ],
                    'id' => [
                        'Saring baris memakai klausa `WHERE`.',
                        'Bandingkan kolom boolean langsung: `returned = TRUE` (tanpa tanda kutip).',
                        'Coba: `SELECT id, book_id FROM loans WHERE returned = TRUE;`',
                    ],
                ],
                'xp_reward' => 50,
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'What kind of relationship exists between `students` and `books` through `loans`?',
                        'id' => 'Jenis relasi apa yang menghubungkan `students` dan `books` melalui tabel `loans`?',
                    ],
                    'options_json' => [
                        'en' => ['One-to-One (1:1)', 'Many-to-Many (N:M)', 'Zero-to-Zero', 'No relationship'],
                        'id' => ['One-to-One (1:1)', 'Many-to-Many (N:M)', 'Zero-to-Zero', 'Tidak ada relasi'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'One student can borrow many books, and one book can be borrowed by many students—a classic N:M relationship.',
                        'id' => 'Satu mahasiswa bisa meminjam banyak buku, dan satu buku bisa dipinjam banyak mahasiswa (relasi N:M).',
                    ],
                ],
            ],
        ]);

        // --- LEVEL 2 LESSONS (Complete EN; triggers ID->EN fallback banner in Indonesian per PRD) ---
        $this->seedLesson($m21, $cafe, [
            'slug' => 'select-and-column-aliases',
            'order_index' => 1,
            'xp_reward' => 60,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: SELECT List & Column Labels', 'url' => 'https://www.postgresql.org/docs/current/queries-select-lists.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'SELECT & Column Aliases (AS)',
                    'objectives_json' => [
                        'Rename output columns cleanly using `AS`.',
                        'Perform simple arithmetic expressions inside `SELECT`.',
                        'Use `DISTINCT` to remove duplicate values.',
                    ],
                    'analogy_md' => 'An **alias (`AS`)** is like writing a friendly display label on a café menu board: the database column might be called `price_idr`, but your report looks much clearer when labeled `menu_price`.',
                    'technical_md' => "Use `AS` to give any column or calculation a clear name in your output table:\n\n```sql\nSELECT name AS drink_name, price_idr AS price\nFROM menu_items;\n```\n\nTo list unique values without duplicates, add `DISTINCT` right after `SELECT`:\n\n```sql\nSELECT DISTINCT category FROM menu_items;\n```",
                    'examples_json' => [
                        ['title' => 'List unique menu categories', 'sql' => 'SELECT DISTINCT category FROM menu_items;'],
                        ['title' => 'Show menu prices with a 10% tax preview', 'sql' => 'SELECT name, price_idr, price_idr * 1.1 AS price_with_tax FROM menu_items;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Using single quotes for column aliases',
                            'wrong' => "SELECT name AS 'item_name' FROM menu_items;",
                            'right' => 'SELECT name AS item_name FROM menu_items;',
                            'note' => 'In PostgreSQL, single quotes are for text values; use unquoted snake_case or double quotes for identifiers.',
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
                'order_sensitive' => false,
                'strict_column_names' => true,
                'hints_json' => [
                    'en' => [
                        'Use the `AS` keyword after each column name.',
                        'Format: `SELECT col1 AS alias1, col2 AS alias2 FROM menu_items;`',
                        'Try: `SELECT name AS item_name, price_idr AS price FROM menu_items;`',
                    ],
                    'id' => [
                        'Gunakan kata kunci `AS` setelah setiap nama kolom.',
                        'Format: `SELECT col1 AS alias1, col2 AS alias2 FROM menu_items;`',
                        'Coba: `SELECT name AS item_name, price_idr AS price FROM menu_items;`',
                    ],
                ],
                'xp_reward' => 60,
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'Does using `AS` permanently rename the column inside the database table?',
                        'id' => 'Apakah penggunaan `AS` mengubah nama kolom secara permanen di tabel basis data?',
                    ],
                    'options_json' => [
                        'en' => ['Yes, permanently', 'No, only in the query output', 'Only if you are Admin', 'It deletes the old column'],
                        'id' => ['Ya, permanen', 'Tidak, hanya pada hasil tampilan kueri', 'Hanya jika kamu Admin', 'Menghapus kolom lama'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'Aliases only affect the output of that single SELECT query.',
                        'id' => 'Alias hanya berlaku pada hasil kueri SELECT tersebut saja.',
                    ],
                ],
            ],
        ]);

        $this->seedLesson($m21, $cafe, [
            'slug' => 'filtering-with-where',
            'order_index' => 2,
            'xp_reward' => 60,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: WHERE Clause & Comparison Operators', 'url' => 'https://www.postgresql.org/docs/current/functions-comparison.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Filtering Rows with WHERE, IN, LIKE & IS NULL',
                    'objectives_json' => [
                        'Filter rows with `=`, `>`, `<`, `AND`, and `OR`.',
                        'Match lists with `IN`, ranges with `BETWEEN`, and text patterns with `ILIKE`.',
                        'Check missing values properly using `IS NULL` / `IS NOT NULL`.',
                    ],
                    'analogy_md' => 'Using `WHERE` is like applying filters on an online food app: show me **Coffee** items **under Rp 25,000** that are **currently available**.',
                    'technical_md' => "PostgreSQL evaluates `WHERE` before returning columns:\n\n```sql\nSELECT name, price_idr\nFROM menu_items\nWHERE category = 'Coffee' AND price_idr <= 25000;\n```\n\n- **Lists:** `WHERE city IN ('Jakarta', 'Bandung')`\n- **Case-insensitive pattern:** `WHERE name ILIKE '%kopi%'`\n- **Missing values:** `WHERE membership_tier IS NULL` *(never use `= NULL`!)*\n\n**Dialect Note:** `ILIKE` is PostgreSQL's case-insensitive `LIKE`. MySQL and SQLite use `LIKE` (which is case-insensitive by default for ASCII).",
                    'examples_json' => [
                        ['title' => 'Find available Coffee items', 'sql' => "SELECT name, price_idr FROM menu_items WHERE category = 'Coffee' AND is_available = TRUE;"],
                        ['title' => 'Find customers without a membership tier', 'sql' => 'SELECT name, city FROM customers WHERE membership_tier IS NULL;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Writing `= NULL` instead of `IS NULL`',
                            'wrong' => 'SELECT name FROM customers WHERE membership_tier = NULL;',
                            'right' => 'SELECT name FROM customers WHERE membership_tier IS NULL;',
                            'note' => '`NULL` means unknown, so `= NULL` always evaluates to unknown (0 rows)!',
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
                'order_sensitive' => false,
                'hints_json' => [
                    'en' => [
                        'You need two conditions joined by `AND`.',
                        'Text strings use single quotes: `city = \'Jakarta\'`.',
                        'Combine with `IS NOT NULL`: `WHERE city = \'Jakarta\' AND membership_tier IS NOT NULL;`',
                    ],
                    'id' => [
                        'Kamu butuh dua kondisi yang digabung dengan `AND`.',
                        'Teks memakai tanda kutip tunggal: `city = \'Jakarta\'`.',
                        'Gabungkan dengan `IS NOT NULL`: `WHERE city = \'Jakarta\' AND membership_tier IS NOT NULL;`',
                    ],
                ],
                'xp_reward' => 60,
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'Which condition correctly finds rows where `membership_tier` is empty (`NULL`)?',
                        'id' => 'Kondisi mana yang benar untuk mencari baris dengan `membership_tier` kosong (`NULL`)?',
                    ],
                    'options_json' => [
                        'en' => ['membership_tier = NULL', 'membership_tier == NULL', 'membership_tier IS NULL', 'membership_tier = ""'],
                        'id' => ['membership_tier = NULL', 'membership_tier == NULL', 'membership_tier IS NULL', 'membership_tier = ""'],
                    ],
                    'correct_option_index' => 2,
                    'explanation' => [
                        'en' => 'In SQL, always test for NULL with `IS NULL` or `IS NOT NULL`.',
                        'id' => 'Dalam SQL, selalu uji NULL menggunakan `IS NULL` atau `IS NOT NULL`.',
                    ],
                ],
            ],
        ]);

        $this->seedLesson($m22, $cafe, [
            'slug' => 'sorting-and-limiting-results',
            'order_index' => 1,
            'xp_reward' => 60,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Sorting Rows (ORDER BY)', 'url' => 'https://www.postgresql.org/docs/current/queries-order.html'],
                ['label' => 'PostgreSQL Docs: LIMIT and OFFSET', 'url' => 'https://www.postgresql.org/docs/current/queries-limit.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Sorting with ORDER BY & LIMIT',
                    'objectives_json' => [
                        'Sort results ascending (`ASC`) or descending (`DESC`).',
                        'Return Top-N results cleanly with `LIMIT` and `OFFSET`.',
                        'Understand why row order is only guaranteed when `ORDER BY` is present.',
                    ],
                    'analogy_md' => 'Sorting with `ORDER BY price_idr DESC LIMIT 3` is just like tapping **"Sort by Highest Price"** and looking at the **top 3 items** on the page.',
                    'technical_md' => "```sql\nSELECT name, price_idr\nFROM menu_items\nWHERE is_available = TRUE\nORDER BY price_idr DESC\nLIMIT 3;\n```\n\n- `ASC` is the default (lowest to highest); `DESC` sorts highest to lowest.\n- `LIMIT n` caps how many rows come back.\n\n**Dialect Note:** PostgreSQL, MySQL, and SQLite use `LIMIT 3`. SQL Server uses `SELECT TOP 3 ...`.",
                    'examples_json' => [
                        ['title' => 'Cheapest 3 menu items', 'sql' => 'SELECT name, price_idr FROM menu_items ORDER BY price_idr ASC LIMIT 3;'],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Putting LIMIT before ORDER BY',
                            'wrong' => 'SELECT name FROM menu_items LIMIT 3 ORDER BY price_idr DESC;',
                            'right' => 'SELECT name FROM menu_items ORDER BY price_idr DESC LIMIT 3;',
                            'note' => '`ORDER BY` always comes before `LIMIT`.',
                        ],
                    ],
                ],
            ],
            'exercise' => [
                'prompt' => [
                    'en' => 'Return the `name` and `price_idr` of the top 3 most expensive **available** items in `menu_items`, ordered from highest to lowest price.',
                    'id' => 'Tampilkan `name` dan `price_idr` dari 3 menu termahal yang tersedia (`is_available = TRUE`) di `menu_items`, urut dari harga tertinggi.',
                ],
                'starter_sql' => "SELECT name, price_idr\nFROM menu_items\n",
                'reference_solution_sql' => 'SELECT name, price_idr FROM menu_items WHERE is_available = TRUE ORDER BY price_idr DESC LIMIT 3;',
                'check_type' => ExerciseCheckType::SelectResult,
                'order_sensitive' => true,
                'hints_json' => [
                    'en' => [
                        'First filter with `WHERE is_available = TRUE`.',
                        'Then sort descending: `ORDER BY price_idr DESC`.',
                        'Finish with `LIMIT 3;`.',
                    ],
                    'id' => [
                        'Saring dulu dengan `WHERE is_available = TRUE`.',
                        'Urutkan menurun: `ORDER BY price_idr DESC`.',
                        'Akhiri dengan `LIMIT 3;`.',
                    ],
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
                        'en' => 'Standard SQL clause order is SELECT, FROM, WHERE, ORDER BY, LIMIT.',
                        'id' => 'Urutan standar klausa SQL adalah SELECT, FROM, WHERE, ORDER BY, LIMIT.',
                    ],
                ],
            ],
        ]);

        $this->seedLesson($m22, $cafe, [
            'slug' => 'modifying-data-safely',
            'order_index' => 2,
            'xp_reward' => 70,
            'sources_json' => [
                ['label' => 'PostgreSQL Docs: Data Manipulation (INSERT, UPDATE, DELETE)', 'url' => 'https://www.postgresql.org/docs/current/dml.html'],
            ],
            'translations' => [
                'en' => [
                    'title' => 'Modifying Data Safely (INSERT, UPDATE, DELETE)',
                    'objectives_json' => [
                        'Add a new row with `INSERT INTO`.',
                        'Update specific rows safely with `UPDATE ... SET ... WHERE`.',
                        'Avoid the #1 rookie mistake: forgetting `WHERE` on `UPDATE` or `DELETE`.',
                    ],
                    'analogy_md' => 'Running `UPDATE` without `WHERE` is like changing the price tag on **every single drink in the entire café** when you only meant to discount the Americano. Always preview your `WHERE` filter first!',
                    'technical_md' => "```sql\n-- Add a row\nINSERT INTO menu_items (id, name, category, price_idr, is_available)\nVALUES (7, 'Cappuccino', 'Coffee', 26000, TRUE);\n\n-- Update one row safely\nUPDATE menu_items\nSET price_idr = 22000\nWHERE name = 'Americano';\n\n-- Delete one row safely\nDELETE FROM menu_items\nWHERE id = 5;\n```\n\n*(Because KyuelKuest runs in your browser sandbox, you can practice DML freely and click **Reset** anytime!)*",
                    'examples_json' => [
                        ['title' => 'Update Americano price and inspect', 'sql' => "UPDATE menu_items SET price_idr = 22000 WHERE name = 'Americano';\nSELECT * FROM menu_items ORDER BY id;"],
                    ],
                    'mistakes_json' => [
                        [
                            'title' => 'Forgetting WHERE in UPDATE or DELETE',
                            'wrong' => 'UPDATE menu_items SET price_idr = 10000;',
                            'right' => 'UPDATE menu_items SET price_idr = 10000 WHERE id = 6;',
                            'note' => 'Without `WHERE`, every single row in the table gets overwritten!',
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
                    'en' => [
                        'Separate multiple column assignments in `SET` with a comma.',
                        'Make sure you include `WHERE id = 5` so only Cold Brew Toraja changes.',
                        'Try: `UPDATE menu_items SET is_available = TRUE, price_idr = 30000 WHERE id = 5;`',
                    ],
                    'id' => [
                        'Pisahkan beberapa kolom di dalam `SET` dengan koma.',
                        'Pastikan kamu menulis `WHERE id = 5` agar hanya Cold Brew Toraja yang berubah.',
                        'Coba: `UPDATE menu_items SET is_available = TRUE, price_idr = 30000 WHERE id = 5;`',
                    ],
                ],
                'xp_reward' => 70,
            ],
            'quizzes' => [
                [
                    'question' => [
                        'en' => 'What happens if you run `DELETE FROM customers;` with no `WHERE` clause?',
                        'id' => 'Apa yang terjadi jika kamu menjalankan `DELETE FROM customers;` tanpa klausa `WHERE`?',
                    ],
                    'options_json' => [
                        'en' => ['Only the last row is deleted', 'Every row in the customers table is deleted', 'Nothing happens', 'Only NULL rows are deleted'],
                        'id' => ['Hanya baris terakhir yang terhapus', 'Semua baris di tabel customers akan terhapus', 'Tidak terjadi apa-apa', 'Hanya baris NULL yang terhapus'],
                    ],
                    'correct_option_index' => 1,
                    'explanation' => [
                        'en' => 'Without a `WHERE` filter, `DELETE` removes every row in the table.',
                        'id' => 'Tanpa `WHERE`, `DELETE` menghapus seluruh isi tabel.',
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
