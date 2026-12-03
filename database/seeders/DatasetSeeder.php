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
    email VARCHAR(120) UNIQUE NOT NULL,
    major VARCHAR(60) NOT NULL,
    enrollment_year INT NOT NULL,
    advisor_note TEXT
);

CREATE TABLE books (
    id INT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    author VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    available_copies INT NOT NULL CHECK (available_copies >= 0)
);

CREATE TABLE loans (
    id INT PRIMARY KEY,
    student_id INT NOT NULL REFERENCES students(id),
    book_id INT NOT NULL REFERENCES books(id),
    loan_date DATE NOT NULL,
    returned BOOLEAN NOT NULL DEFAULT FALSE
);

INSERT INTO students (id, name, email, major, enrollment_year, advisor_note) VALUES
(1, 'Maya Pratama', 'maya.pratama@campus.ac.id', 'Information Systems', 2024, 'Honors track'),
(2, 'Budi Santoso', 'budi.santoso@campus.ac.id', 'Computer Science', 2023, NULL),
(3, 'Rina Wijaya', 'rina.wijaya@campus.ac.id', 'Data Science', 2025, 'Exchange mentor'),
(4, 'Dika Nugroho', 'dika.nugroho@campus.ac.id', 'Business Analytics', 2024, NULL),
(5, 'Sari Lestari', 'sari.lestari@campus.ac.id', 'Computer Science', 2025, 'Lab assistant'),
(6, 'Hendra Kusuma', 'hendra.kusuma@campus.ac.id', 'Data Science', 2023, NULL),
(7, 'Nadia Putri', 'nadia.putri@campus.ac.id', 'Information Systems', 2024, 'Club secretary'),
(8, 'Bagas Pratama', 'bagas.pratama@campus.ac.id', 'Business Analytics', 2025, NULL);

INSERT INTO books (id, title, author, category, available_copies) VALUES
(101, 'Intro to Relational Data', 'Dr. A. Rahman', 'Databases', 3),
(102, 'Practical PostgreSQL', 'L. Tan', 'Databases', 2),
(103, 'Clean Data Habits', 'M. Kusuma', 'Analytics', 4),
(104, 'Everyday Algorithms', 'R. Putri', 'Computer Science', 1),
(105, 'SQL Query Tuning', 'D. Wijaya', 'Databases', 0),
(106, 'Storytelling with Metrics', 'S. Hartono', 'Analytics', 5),
(107, 'Data Modeling Patterns', 'Dr. A. Rahman', 'Databases', 2),
(108, 'Statistics for Analysts', 'K. Halim', 'Analytics', 3);

INSERT INTO loans (id, student_id, book_id, loan_date, returned) VALUES
(1001, 1, 101, '2026-10-01', TRUE),
(1002, 2, 102, '2026-10-03', FALSE),
(1003, 1, 103, '2026-10-05', FALSE),
(1004, 3, 101, '2026-10-06', TRUE),
(1005, 4, 106, '2026-10-07', TRUE),
(1006, 5, 104, '2026-10-08', FALSE),
(1007, 6, 105, '2026-10-09', FALSE),
(1008, 2, 107, '2026-10-10', TRUE),
(1009, 7, 103, '2026-10-11', TRUE),
(1010, 3, 108, '2026-10-12', FALSE);
SQL,
                'schema_preview_json' => [
                    [
                        'table' => 'students',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'name', 'type' => 'VARCHAR(100)'],
                            ['name' => 'email', 'type' => 'VARCHAR(120)'],
                            ['name' => 'major', 'type' => 'VARCHAR(60)'],
                            ['name' => 'enrollment_year', 'type' => 'INT'],
                            ['name' => 'advisor_note', 'type' => 'TEXT'],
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

CREATE TABLE orders (
    id INT PRIMARY KEY,
    customer_id INT NOT NULL REFERENCES customers(id),
    order_date DATE NOT NULL,
    status VARCHAR(20) NOT NULL,
    payment_method VARCHAR(20) NOT NULL
);

CREATE TABLE order_items (
    id INT PRIMARY KEY,
    order_id INT NOT NULL REFERENCES orders(id),
    menu_item_id INT NOT NULL REFERENCES menu_items(id),
    quantity INT NOT NULL
);

INSERT INTO menu_items (id, name, category, price_idr, is_available) VALUES
(1, 'Es Kopi Susu Gula Aren', 'Coffee', 24000, TRUE),
(2, 'Americano', 'Coffee', 20000, TRUE),
(3, 'Matcha Latte', 'Non-Coffee', 28000, TRUE),
(4, 'Croissant Butter', 'Pastry', 22000, TRUE),
(5, 'Cold Brew Toraja', 'Coffee', 32000, FALSE),
(6, 'Teh Tarik', 'Non-Coffee', 18000, TRUE),
(7, 'Cappuccino', 'Coffee', 26000, TRUE),
(8, 'Cinnamon Roll', 'Pastry', 25000, TRUE),
(9, 'Kopi Tubruk Gayo', 'Coffee', 16000, TRUE),
(10, 'Chocolate Tart', 'Pastry', 30000, FALSE);

INSERT INTO customers (id, name, city, membership_tier) VALUES
(1, 'Maya Pratama', 'Jakarta', 'Gold'),
(2, 'Budi Santoso', 'Bandung', 'Silver'),
(3, 'Rina Wijaya', 'Jakarta', NULL),
(4, 'Agus Salim', 'Surabaya', 'Gold'),
(5, 'Nadia Putri', 'Jakarta', 'Silver'),
(6, 'Fajar Hidayat', 'Yogyakarta', NULL),
(7, 'Citra Lestari', 'Bandung', 'Gold'),
(8, 'Eko Prasetyo', 'Surabaya', NULL),
(9, 'Dewi Anggraini', 'Jakarta', 'Gold'),
(10, 'Rafi Ramadhan', 'Yogyakarta', 'Silver');

INSERT INTO orders (id, customer_id, order_date, status, payment_method) VALUES
(101, 1, '2026-11-01', 'completed', 'QRIS'),
(102, 2, '2026-11-01', 'completed', 'Card'),
(103, 1, '2026-11-02', 'completed', 'QRIS'),
(104, 3, '2026-11-03', 'completed', 'Cash'),
(105, 4, '2026-11-03', 'cancelled', 'QRIS'),
(106, 5, '2026-11-04', 'completed', 'QRIS'),
(107, 7, '2026-11-05', 'completed', 'Card'),
(108, 9, '2026-11-05', 'completed', 'QRIS'),
(109, 1, '2026-11-06', 'completed', 'Card'),
(110, 4, '2026-11-07', 'completed', 'QRIS');

INSERT INTO order_items (id, order_id, menu_item_id, quantity) VALUES
(1, 101, 1, 2),
(2, 101, 4, 1),
(3, 102, 2, 1),
(4, 102, 8, 2),
(5, 103, 7, 1),
(6, 104, 6, 2),
(7, 105, 3, 1),
(8, 106, 1, 1),
(9, 106, 3, 1),
(10, 107, 7, 2),
(11, 107, 4, 2),
(12, 108, 1, 3),
(13, 109, 9, 2),
(14, 110, 3, 2);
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
                    [
                        'table' => 'orders',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'customer_id', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'order_date', 'type' => 'DATE'],
                            ['name' => 'status', 'type' => 'VARCHAR(20)'],
                            ['name' => 'payment_method', 'type' => 'VARCHAR(20)'],
                        ],
                    ],
                    [
                        'table' => 'order_items',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'order_id', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'menu_item_id', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'quantity', 'type' => 'INT'],
                        ],
                    ],
                ],
            ]
        );

        Dataset::query()->updateOrCreate(
            ['slug' => 'nusatech_commerce'],
            [
                'name' => 'NusaTech Commerce Analytics (Original Synthetic)',
                'license_type' => LicenseType::OriginalSynthetic,
                'source_url' => null,
                'attribution_text' => 'Original synthetic analytics dataset created for KyuelKuest.',
                'setup_sql' => <<<'SQL'
CREATE TABLE users (
    id INT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    city VARCHAR(60) NOT NULL,
    segment VARCHAR(30) NOT NULL,
    signup_date DATE NOT NULL
);

CREATE TABLE products (
    id INT PRIMARY KEY,
    sku VARCHAR(30) UNIQUE NOT NULL,
    name VARCHAR(120) NOT NULL,
    category VARCHAR(40) NOT NULL,
    unit_price_idr INT NOT NULL,
    cost_idr INT NOT NULL
);

CREATE TABLE orders (
    id INT PRIMARY KEY,
    user_id INT NOT NULL REFERENCES users(id),
    ordered_at TIMESTAMP NOT NULL,
    status VARCHAR(20) NOT NULL,
    discount_idr INT NOT NULL DEFAULT 0
);

CREATE TABLE order_items (
    id INT PRIMARY KEY,
    order_id INT NOT NULL REFERENCES orders(id),
    product_id INT NOT NULL REFERENCES products(id),
    quantity INT NOT NULL,
    line_total_idr INT NOT NULL
);

CREATE TABLE web_events (
    id INT PRIMARY KEY,
    user_id INT NOT NULL REFERENCES users(id),
    event_name VARCHAR(40) NOT NULL,
    occurred_at TIMESTAMP NOT NULL,
    metadata_json JSONB NOT NULL
);

INSERT INTO users (id, full_name, city, segment, signup_date) VALUES
(1, 'Alya Kusuma', '  jakarta ', 'Enterprise', '2026-08-05'),
(2, 'Bima Pratama', 'Bandung', 'Pro', '2026-08-14'),
(3, 'Citra Dewi', 'Surabaya', 'Starter', '2026-09-02'),
(4, 'Dimas Saputra', 'Jakarta', 'Pro', '2026-09-10'),
(5, 'Eka Wijaya', 'Yogyakarta', 'Enterprise', '2026-09-18'),
(6, 'Farah Nabila', 'bandung', 'Starter', '2026-10-03'),
(7, 'Gilang Ramadhan', 'Jakarta', 'Pro', '2026-10-12'),
(8, 'Hana Putri', 'Medan', 'Starter', '2026-10-20');

INSERT INTO products (id, sku, name, category, unit_price_idr, cost_idr) VALUES
(1, 'NT-KB-01', 'Mechanical Keyboard 75%', 'Peripherals', 950000, 580000),
(2, 'NT-MS-02', 'Ergonomic Wireless Mouse', 'Peripherals', 450000, 240000),
(3, 'NT-MN-03', '27-inch QHD Monitor', 'Displays', 3200000, 2250000),
(4, 'NT-ST-04', 'Aluminum Laptop Stand', 'Accessories', 280000, 120000),
(5, 'NT-HB-05', 'USB-C 8-in-1 Hub', 'Accessories', 520000, 290000),
(6, 'NT-HD-06', 'Studio Monitor Headset', 'Audio', 780000, 440000);

INSERT INTO orders (id, user_id, ordered_at, status, discount_idr) VALUES
(501, 1, '2026-08-06 10:15:00', 'paid', 100000),
(502, 2, '2026-08-18 14:20:00', 'paid', 0),
(503, 1, '2026-09-05 09:40:00', 'paid', 0),
(504, 3, '2026-09-08 16:05:00', 'refunded', 0),
(505, 4, '2026-09-15 11:30:00', 'paid', 50000),
(506, 5, '2026-09-22 13:10:00', 'paid', 150000),
(507, 1, '2026-10-04 15:45:00', 'paid', 0),
(508, 2, '2026-10-09 19:20:00', 'paid', 0),
(509, 6, '2026-10-10 08:50:00', 'paid', 0),
(510, 7, '2026-10-18 20:15:00', 'paid', 50000),
(511, 5, '2026-10-25 12:00:00', 'paid', 0);

INSERT INTO order_items (id, order_id, product_id, quantity, line_total_idr) VALUES
(1, 501, 3, 1, 3200000),
(2, 501, 1, 1, 950000),
(3, 502, 1, 1, 950000),
(4, 502, 2, 1, 450000),
(5, 503, 6, 2, 1560000),
(6, 504, 4, 1, 280000),
(7, 505, 2, 1, 450000),
(8, 505, 5, 1, 520000),
(9, 506, 3, 2, 6400000),
(10, 507, 5, 2, 1040000),
(11, 508, 6, 1, 780000),
(12, 509, 4, 2, 560000),
(13, 510, 1, 1, 950000),
(14, 511, 2, 3, 1350000);

INSERT INTO web_events (id, user_id, event_name, occurred_at, metadata_json) VALUES
(1, 1, 'signup', '2026-08-05 09:00:00', '{"device": "desktop", "source": "organic"}'),
(2, 1, 'add_to_cart', '2026-08-06 10:10:00', '{"device": "desktop", "sku": "NT-MN-03"}'),
(3, 1, 'checkout_paid', '2026-08-06 10:15:00', '{"device": "desktop", "payment": "va"}'),
(4, 2, 'signup', '2026-08-14 11:00:00', '{"device": "mobile", "source": "referral"}'),
(5, 2, 'add_to_cart', '2026-08-18 14:15:00', '{"device": "desktop", "sku": "NT-KB-01"}'),
(6, 2, 'checkout_paid', '2026-08-18 14:20:00', '{"device": "desktop", "payment": "qris"}'),
(7, 3, 'signup', '2026-09-02 10:00:00', '{"device": "mobile", "source": "ads"}'),
(8, 3, 'add_to_cart', '2026-09-08 16:00:00', '{"device": "mobile", "sku": "NT-ST-04"}'),
(9, 4, 'signup', '2026-09-10 08:30:00', '{"device": "desktop", "source": "organic"}'),
(10, 4, 'add_to_cart', '2026-09-15 11:25:00', '{"device": "desktop", "sku": "NT-MS-02"}'),
(11, 4, 'checkout_paid', '2026-09-15 11:30:00', '{"device": "desktop", "payment": "card"}'),
(12, 8, 'signup', '2026-10-20 13:00:00', '{"device": "mobile", "source": "ads"}');
SQL,
                'schema_preview_json' => [
                    [
                        'table' => 'users',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'full_name', 'type' => 'VARCHAR(100)'],
                            ['name' => 'city', 'type' => 'VARCHAR(60)'],
                            ['name' => 'segment', 'type' => 'VARCHAR(30)'],
                            ['name' => 'signup_date', 'type' => 'DATE'],
                        ],
                    ],
                    [
                        'table' => 'products',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'sku', 'type' => 'VARCHAR(30)'],
                            ['name' => 'name', 'type' => 'VARCHAR(120)'],
                            ['name' => 'category', 'type' => 'VARCHAR(40)'],
                            ['name' => 'unit_price_idr', 'type' => 'INT'],
                            ['name' => 'cost_idr', 'type' => 'INT'],
                        ],
                    ],
                    [
                        'table' => 'orders',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'user_id', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'ordered_at', 'type' => 'TIMESTAMP'],
                            ['name' => 'status', 'type' => 'VARCHAR(20)'],
                            ['name' => 'discount_idr', 'type' => 'INT'],
                        ],
                    ],
                    [
                        'table' => 'order_items',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'order_id', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'product_id', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'quantity', 'type' => 'INT'],
                            ['name' => 'line_total_idr', 'type' => 'INT'],
                        ],
                    ],
                    [
                        'table' => 'web_events',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'user_id', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'event_name', 'type' => 'VARCHAR(40)'],
                            ['name' => 'occurred_at', 'type' => 'TIMESTAMP'],
                            ['name' => 'metadata_json', 'type' => 'JSONB'],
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
(5, 'Kevin Halim', 'Logistics', TRUE),
(6, 'Sinta Maharani', 'Member', FALSE);

INSERT INTO room_access_logs (id, member_id, room_name, entered_at) VALUES
(1, 1, 'Storage Room', '2026-11-20 14:10'),
(2, 2, 'Club Lounge', '2026-11-20 17:30'),
(3, 5, 'Storage Room', '2026-11-20 21:45'),
(4, 3, 'Club Lounge', '2026-11-20 18:05'),
(5, 5, 'Cashier Desk', '2026-11-20 21:52'),
(6, 4, 'Club Lounge', '2026-11-20 16:15');

INSERT INTO fund_ledger (id, recorded_by, entry_type, amount_idr, note) VALUES
(1, 2, 'deposit', 500000, 'Weekly coffee ticket sales'),
(2, 2, 'expense', 120000, 'Arabica beans restock'),
(3, 5, 'withdrawal', 350000, 'Urgent supplies (no receipt)'),
(4, 1, 'expense', 30000, 'Paper cups'),
(5, 3, 'expense', 45000, 'Ice cubes and milk');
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

        Dataset::query()->updateOrCreate(
            ['slug' => 'warehouse_heist_mystery'],
            [
                'name' => 'Midnight Warehouse Heist (Original Synthetic)',
                'license_type' => LicenseType::OriginalSynthetic,
                'source_url' => null,
                'attribution_text' => 'Original synthetic intermediate SQL mystery dataset created for KyuelKuest.',
                'setup_sql' => <<<'SQL'
CREATE TABLE employees (
    id INT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    department VARCHAR(50) NOT NULL,
    clearance_level INT NOT NULL
);

CREATE TABLE badge_swipes (
    id INT PRIMARY KEY,
    employee_id INT NOT NULL REFERENCES employees(id),
    zone VARCHAR(50) NOT NULL,
    swiped_at TIMESTAMP NOT NULL
);

CREATE TABLE shipments (
    id INT PRIMARY KEY,
    approved_by INT NOT NULL REFERENCES employees(id),
    destination VARCHAR(80) NOT NULL,
    item_count INT NOT NULL,
    dispatched_at TIMESTAMP NOT NULL
);

INSERT INTO employees (id, name, department, clearance_level) VALUES
(1, 'Rama Putra', 'Operations', 3),
(2, 'Lina Marlina', 'Security', 4),
(3, 'Dedi Kurniawan', 'Inventory', 2),
(4, 'Tari Susanti', 'Logistics', 3),
(5, 'Bramantyo Adi', 'Logistics', 4);

INSERT INTO badge_swipes (id, employee_id, zone, swiped_at) VALUES
(1, 1, 'Loading Bay', '2026-11-25 18:15:00'),
(2, 3, 'Vault B', '2026-11-25 22:05:00'),
(3, 5, 'Vault B', '2026-11-25 23:10:00'),
(4, 5, 'Loading Bay', '2026-11-25 23:25:00'),
(5, 5, 'Vault B', '2026-11-25 23:40:00'),
(6, 4, 'Loading Bay', '2026-11-25 19:00:00'),
(7, 2, 'Control Room', '2026-11-25 23:50:00');

INSERT INTO shipments (id, approved_by, destination, item_count, dispatched_at) VALUES
(101, 1, 'Surabaya Hub', 40, '2026-11-25 18:30:00'),
(102, 4, 'Bandung Hub', 25, '2026-11-25 19:15:00'),
(103, 5, 'Unlisted Port', 120, '2026-11-25 23:30:00'),
(104, 5, 'Unlisted Port', 85, '2026-11-25 23:55:00');
SQL,
                'schema_preview_json' => [
                    [
                        'table' => 'employees',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'name', 'type' => 'VARCHAR(100)'],
                            ['name' => 'department', 'type' => 'VARCHAR(50)'],
                            ['name' => 'clearance_level', 'type' => 'INT'],
                        ],
                    ],
                    [
                        'table' => 'badge_swipes',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'employee_id', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'zone', 'type' => 'VARCHAR(50)'],
                            ['name' => 'swiped_at', 'type' => 'TIMESTAMP'],
                        ],
                    ],
                    [
                        'table' => 'shipments',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'approved_by', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'destination', 'type' => 'VARCHAR(80)'],
                            ['name' => 'item_count', 'type' => 'INT'],
                            ['name' => 'dispatched_at', 'type' => 'TIMESTAMP'],
                        ],
                    ],
                ],
            ]
        );
    }
}
