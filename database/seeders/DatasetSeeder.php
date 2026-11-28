<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\LicenseType;
use App\Models\Dataset;
use Illuminate\Database\Seeder;

class DatasetSeeder extends Seeder
{
    public function run(): void
    {
        Dataset::query()->updateOrCreate(
            ['slug' => 'campus_library'],
            [
                'name' => 'Campus Library (Original Synthetic)',
                'license_type' => LicenseType::OriginalSynthetic,
                'source_url' => null,
                'attribution_text' => 'Original synthetic dataset created for KyuelKuest.',
                'setup_sql' => <<<'SQL'
CREATE TABLE students (
    id INT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    major VARCHAR(60) NOT NULL,
    enrollment_year INT NOT NULL
);

CREATE TABLE books (
    id INT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    author VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    available_copies INT NOT NULL
);

CREATE TABLE loans (
    id INT PRIMARY KEY,
    student_id INT NOT NULL REFERENCES students(id),
    book_id INT NOT NULL REFERENCES books(id),
    loan_date DATE NOT NULL,
    returned BOOLEAN NOT NULL
);

INSERT INTO students (id, name, major, enrollment_year) VALUES
(1, 'Maya Pratama', 'Information Systems', 2024),
(2, 'Budi Santoso', 'Computer Science', 2023),
(3, 'Rina Wijaya', 'Data Science', 2025),
(4, 'Dika Nugroho', 'Business Analytics', 2024),
(5, 'Sari Lestari', 'Computer Science', 2025);

INSERT INTO books (id, title, author, category, available_copies) VALUES
(101, 'Intro to Relational Data', 'Dr. A. Rahman', 'Databases', 3),
(102, 'Practical PostgreSQL', 'L. Tan', 'Databases', 2),
(103, 'Clean Data Habits', 'M. Kusuma', 'Analytics', 4),
(104, 'Everyday Algorithms', 'R. Putri', 'Computer Science', 1);

INSERT INTO loans (id, student_id, book_id, loan_date, returned) VALUES
(1001, 1, 101, '2026-10-01', TRUE),
(1002, 2, 102, '2026-10-03', FALSE),
(1003, 1, 103, '2026-10-05', FALSE),
(1004, 3, 101, '2026-10-06', TRUE);
SQL,
                'schema_preview_json' => [
                    [
                        'table' => 'students',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'name', 'type' => 'VARCHAR(100)'],
                            ['name' => 'major', 'type' => 'VARCHAR(60)'],
                            ['name' => 'enrollment_year', 'type' => 'INT'],
                        ],
                    ],
                    [
                        'table' => 'books',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'title', 'type' => 'VARCHAR(150)'],
                            ['name' => 'author', 'type' => 'VARCHAR(100)'],
                            ['name' => 'category', 'type' => 'VARCHAR(50)'],
                            ['name' => 'available_copies', 'type' => 'INT'],
                        ],
                    ],
                    [
                        'table' => 'loans',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'student_id', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'book_id', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'loan_date', 'type' => 'DATE'],
                            ['name' => 'returned', 'type' => 'BOOLEAN'],
                        ],
                    ],
                ],
            ]
        );

        Dataset::query()->updateOrCreate(
            ['slug' => 'kopi_nusantara_shop'],
            [
                'name' => 'Kopi Nusantara Cafe (Original Synthetic)',
                'license_type' => LicenseType::OriginalSynthetic,
                'source_url' => null,
                'attribution_text' => 'Original synthetic dataset created for KyuelKuest.',
                'setup_sql' => <<<'SQL'
CREATE TABLE menu_items (
    id INT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(40) NOT NULL,
    price_idr INT NOT NULL,
    is_available BOOLEAN NOT NULL
);

CREATE TABLE customers (
    id INT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    city VARCHAR(60) NOT NULL,
    membership_tier VARCHAR(30)
);

INSERT INTO menu_items (id, name, category, price_idr, is_available) VALUES
(1, 'Es Kopi Susu Gula Aren', 'Coffee', 24000, TRUE),
(2, 'Americano', 'Coffee', 20000, TRUE),
(3, 'Matcha Latte', 'Non-Coffee', 28000, TRUE),
(4, 'Croissant Butter', 'Pastry', 22000, TRUE),
(5, 'Cold Brew Toraja', 'Coffee', 32000, FALSE),
(6, 'Teh Tarik', 'Non-Coffee', 18000, TRUE);

INSERT INTO customers (id, name, city, membership_tier) VALUES
(1, 'Maya Pratama', 'Jakarta', 'Gold'),
(2, 'Budi Santoso', 'Bandung', 'Silver'),
(3, 'Rina Wijaya', 'Jakarta', NULL),
(4, 'Agus Salim', 'Surabaya', 'Gold'),
(5, 'Nadia Putri', 'Jakarta', 'Silver'),
(6, 'Fajar Hidayat', 'Yogyakarta', NULL);
SQL,
                'schema_preview_json' => [
                    [
                        'table' => 'menu_items',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'name', 'type' => 'VARCHAR(100)'],
                            ['name' => 'category', 'type' => 'VARCHAR(40)'],
                            ['name' => 'price_idr', 'type' => 'INT'],
                            ['name' => 'is_available', 'type' => 'BOOLEAN'],
                        ],
                    ],
                    [
                        'table' => 'customers',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'name', 'type' => 'VARCHAR(100)'],
                            ['name' => 'city', 'type' => 'VARCHAR(60)'],
                            ['name' => 'membership_tier', 'type' => 'VARCHAR(30)'],
                        ],
                    ],
                ],
            ]
        );

        Dataset::query()->updateOrCreate(
            ['slug' => 'coffee_fund_mystery'],
            [
                'name' => 'Campus Coffee Fund Mystery (Original Synthetic)',
                'license_type' => LicenseType::OriginalSynthetic,
                'source_url' => null,
                'attribution_text' => 'Original synthetic mystery dataset created for KyuelKuest.',
                'setup_sql' => <<<'SQL'
CREATE TABLE club_members (
    id INT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    role VARCHAR(50) NOT NULL,
    has_keycard BOOLEAN NOT NULL
);

CREATE TABLE room_access_logs (
    id INT PRIMARY KEY,
    member_id INT NOT NULL REFERENCES club_members(id),
    room_name VARCHAR(60) NOT NULL,
    entered_at VARCHAR(20) NOT NULL
);

CREATE TABLE fund_ledger (
    id INT PRIMARY KEY,
    recorded_by INT NOT NULL REFERENCES club_members(id),
    entry_type VARCHAR(20) NOT NULL,
    amount_idr INT NOT NULL,
    note VARCHAR(150) NOT NULL
);

INSERT INTO club_members (id, name, role, has_keycard) VALUES
(1, 'Alya Kusuma', 'President', TRUE),
(2, 'Reza Mahendra', 'Treasurer', TRUE),
(3, 'Tania Wibowo', 'Events Lead', TRUE),
(4, 'Dimas Saputra', 'Member', FALSE),
(5, 'Kevin Halim', 'Logistics', TRUE);

INSERT INTO room_access_logs (id, member_id, room_name, entered_at) VALUES
(1, 1, 'Storage Room', '2026-11-20 14:10'),
(2, 2, 'Club Lounge', '2026-11-20 17:30'),
(3, 5, 'Storage Room', '2026-11-20 21:45'),
(4, 3, 'Club Lounge', '2026-11-20 18:05'),
(5, 5, 'Cashier Desk', '2026-11-20 21:52');

INSERT INTO fund_ledger (id, recorded_by, entry_type, amount_idr, note) VALUES
(1, 2, 'deposit', 500000, 'Weekly coffee ticket sales'),
(2, 2, 'expense', 120000, 'Arabica beans restock'),
(3, 5, 'withdrawal', 350000, 'Urgent supplies (no receipt)'),
(4, 1, 'expense', 30000, 'Paper cups');
SQL,
                'schema_preview_json' => [
                    [
                        'table' => 'club_members',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'name', 'type' => 'VARCHAR(100)'],
                            ['name' => 'role', 'type' => 'VARCHAR(50)'],
                            ['name' => 'has_keycard', 'type' => 'BOOLEAN'],
                        ],
                    ],
                    [
                        'table' => 'room_access_logs',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'member_id', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'room_name', 'type' => 'VARCHAR(60)'],
                            ['name' => 'entered_at', 'type' => 'VARCHAR(20)'],
                        ],
                    ],
                    [
                        'table' => 'fund_ledger',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'recorded_by', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'entry_type', 'type' => 'VARCHAR(20)'],
                            ['name' => 'amount_idr', 'type' => 'INT'],
                            ['name' => 'note', 'type' => 'VARCHAR(150)'],
                        ],
                    ],
                ],
            ]
        );
    }
}
