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
        $this->seedCampusLibrary();
        $this->seedKopiNusantaraShop();
        $this->seedMedikaClinic();
        $this->seedNusatechCommerce();
        $this->seedFinpayWallet();

        // Mystery datasets for SQL Detective Agency (Cases #01 - #06)
        $this->seedCoffeeFundMystery();
        $this->seedWarehouseHeistMystery();
        $this->seedGiveawayFraudMystery();
        $this->seedClinicBillingMystery();
        $this->seedInsiderTradingMystery();
        $this->seedReferralBotnetMystery();
    }

    private function seedCampusLibrary(): void
    {
        Dataset::query()->updateOrCreate(
            ['slug' => 'campus_library'],
            [
                'name' => 'Campus Digital Library (Original Synthetic)',
                'license_type' => LicenseType::OriginalSynthetic,
                'source_url' => null,
                'attribution_text' => 'Original synthetic relational dataset created for KyuelKuest.',
                'setup_sql' => <<<'SQL'
CREATE TABLE students (
    id INT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) UNIQUE NOT NULL,
    major VARCHAR(60) NOT NULL,
    enrollment_year INT NOT NULL,
    gpa NUMERIC(3,2) NOT NULL CHECK (gpa >= 0.00 AND gpa <= 4.00),
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    advisor_note TEXT
);

CREATE TABLE authors (
    id INT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    country VARCHAR(60) NOT NULL,
    birth_year INT NOT NULL
);

CREATE TABLE books (
    id INT PRIMARY KEY,
    author_id INT NOT NULL REFERENCES authors(id),
    isbn VARCHAR(20) UNIQUE NOT NULL,
    title VARCHAR(150) NOT NULL,
    author VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    published_year INT NOT NULL,
    available_copies INT NOT NULL CHECK (available_copies >= 0)
);

CREATE TABLE loans (
    id INT PRIMARY KEY,
    student_id INT NOT NULL REFERENCES students(id),
    book_id INT NOT NULL REFERENCES books(id),
    loan_date DATE NOT NULL,
    due_date DATE NOT NULL,
    returned BOOLEAN NOT NULL DEFAULT FALSE,
    fine_idr INT NOT NULL DEFAULT 0 CHECK (fine_idr >= 0)
);

INSERT INTO students (id, name, email, major, enrollment_year, gpa, is_active, advisor_note) VALUES
(1, 'Maya Pratama', 'maya.pratama@campus.ac.id', 'Information Systems', 2024, 3.82, TRUE, 'Honors track'),
(2, 'Budi Santoso', 'budi.santoso@campus.ac.id', 'Computer Science', 2023, 3.45, TRUE, NULL),
(3, 'Rina Wijaya', 'rina.wijaya@campus.ac.id', 'Data Science', 2025, 3.91, TRUE, 'Exchange mentor'),
(4, 'Dika Nugroho', 'dika.nugroho@campus.ac.id', 'Business Analytics', 2024, 3.28, TRUE, NULL),
(5, 'Sari Lestari', 'sari.lestari@campus.ac.id', 'Computer Science', 2025, 3.74, TRUE, 'Database lab assistant'),
(6, 'Hendra Kusuma', 'hendra.kusuma@campus.ac.id', 'Data Science', 2023, 3.15, FALSE, 'On academic leave'),
(7, 'Nadia Putri', 'nadia.putri@campus.ac.id', 'Information Systems', 2024, 3.67, TRUE, 'Coding club secretary'),
(8, 'Bagas Pratama', 'bagas.pratama@campus.ac.id', 'Business Analytics', 2025, 3.39, TRUE, NULL),
(9, 'Tari Anggraini', 'tari.anggraini@campus.ac.id', 'Data Science', 2024, 3.88, TRUE, 'Research fellow'),
(10, 'Rafi Ramadhan', 'rafi.ramadhan@campus.ac.id', 'Computer Science', 2023, 2.95, TRUE, NULL),
(11, 'Intan Permata', 'intan.permata@campus.ac.id', 'Information Systems', 2025, 3.60, TRUE, 'Peer tutor'),
(12, 'Yoga Mahendra', 'yoga.mahendra@campus.ac.id', 'Business Analytics', 2024, 3.12, FALSE, NULL);

INSERT INTO authors (id, full_name, country, birth_year) VALUES
(1, 'Dr. A. Rahman', 'Indonesia', 1974),
(2, 'L. Tan', 'Singapore', 1981),
(3, 'M. Kusuma', 'Indonesia', 1985),
(4, 'R. Putri', 'Indonesia', 1988),
(5, 'D. Wijaya', 'Malaysia', 1979),
(6, 'S. Hartono', 'Indonesia', 1983),
(7, 'K. Halim', 'Singapore', 1977),
(8, 'E. Siregar', 'Indonesia', 1990);

INSERT INTO books (id, author_id, isbn, title, author, category, published_year, available_copies) VALUES
(101, 1, '978-602-001-01', 'Intro to Relational Data', 'Dr. A. Rahman', 'Databases', 2021, 3),
(102, 2, '978-602-001-02', 'Practical PostgreSQL', 'L. Tan', 'Databases', 2023, 2),
(103, 3, '978-602-001-03', 'Clean Data Habits', 'M. Kusuma', 'Analytics', 2022, 4),
(104, 4, '978-602-001-04', 'Everyday Algorithms', 'R. Putri', 'Computer Science', 2020, 1),
(105, 5, '978-602-001-05', 'SQL Query Tuning', 'D. Wijaya', 'Databases', 2024, 0),
(106, 6, '978-602-001-06', 'Storytelling with Metrics', 'S. Hartono', 'Analytics', 2023, 5),
(107, 1, '978-602-001-07', 'Data Modeling Patterns', 'Dr. A. Rahman', 'Databases', 2024, 2),
(108, 7, '978-602-001-08', 'Statistics for Analysts', 'K. Halim', 'Analytics', 2021, 3),
(109, 8, '978-602-001-09', 'Distributed Storage Basics', 'E. Siregar', 'Computer Science', 2025, 2),
(110, 2, '978-602-001-10', 'Indexing Internals', 'L. Tan', 'Databases', 2025, 1),
(111, 6, '978-602-001-11', 'Product Funnel Playbook', 'S. Hartono', 'Analytics', 2024, 3),
(112, 4, '978-602-001-12', 'Software Testing Craft', 'R. Putri', 'Software Engineering', 2022, 4);

INSERT INTO loans (id, student_id, book_id, loan_date, due_date, returned, fine_idr) VALUES
(1001, 1, 101, '2026-10-01', '2026-10-08', TRUE, 0),
(1002, 2, 102, '2026-10-03', '2026-10-10', FALSE, 10000),
(1003, 1, 103, '2026-10-05', '2026-10-12', FALSE, 5000),
(1004, 3, 101, '2026-10-06', '2026-10-13', TRUE, 0),
(1005, 4, 106, '2026-10-07', '2026-10-14', TRUE, 0),
(1006, 5, 104, '2026-10-08', '2026-10-15', FALSE, 15000),
(1007, 6, 105, '2026-10-09', '2026-10-16', FALSE, 20000),
(1008, 2, 107, '2026-10-10', '2026-10-17', TRUE, 0),
(1009, 7, 103, '2026-10-11', '2026-10-18', TRUE, 0),
(1010, 3, 108, '2026-10-12', '2026-10-19', FALSE, 5000),
(1011, 9, 110, '2026-10-14', '2026-10-21', TRUE, 0),
(1012, 10, 109, '2026-10-15', '2026-10-22', FALSE, 10000),
(1013, 11, 111, '2026-10-16', '2026-10-23', TRUE, 0),
(1014, 5, 102, '2026-10-18', '2026-10-25', TRUE, 0),
(1015, 9, 107, '2026-10-19', '2026-10-26', FALSE, 0),
(1016, 8, 112, '2026-10-20', '2026-10-27', TRUE, 0);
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
                            ['name' => 'gpa', 'type' => 'NUMERIC(3,2)'],
                            ['name' => 'is_active', 'type' => 'BOOLEAN'],
                            ['name' => 'advisor_note', 'type' => 'TEXT'],
                        ],
                    ],
                    [
                        'table' => 'authors',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'full_name', 'type' => 'VARCHAR(100)'],
                            ['name' => 'country', 'type' => 'VARCHAR(60)'],
                            ['name' => 'birth_year', 'type' => 'INT'],
                        ],
                    ],
                    [
                        'table' => 'books',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'author_id', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'isbn', 'type' => 'VARCHAR(20)'],
                            ['name' => 'title', 'type' => 'VARCHAR(150)'],
                            ['name' => 'author', 'type' => 'VARCHAR(100)'],
                            ['name' => 'category', 'type' => 'VARCHAR(50)'],
                            ['name' => 'published_year', 'type' => 'INT'],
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
                            ['name' => 'due_date', 'type' => 'DATE'],
                            ['name' => 'returned', 'type' => 'BOOLEAN'],
                            ['name' => 'fine_idr', 'type' => 'INT'],
                        ],
                    ],
                ],
            ]
        );
    }

    private function seedKopiNusantaraShop(): void
    {
        Dataset::query()->updateOrCreate(
            ['slug' => 'kopi_nusantara_shop'],
            [
                'name' => 'Kopi Nusantara Roastery & Cafe (Original Synthetic)',
                'license_type' => LicenseType::OriginalSynthetic,
                'source_url' => null,
                'attribution_text' => 'Original synthetic retail & cafe dataset created for KyuelKuest.',
                'setup_sql' => <<<'SQL'
CREATE TABLE menu_items (
    id INT PRIMARY KEY,
    sku VARCHAR(20) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(40) NOT NULL,
    price_idr INT NOT NULL,
    cost_idr INT NOT NULL,
    calories INT NOT NULL,
    is_seasonal BOOLEAN NOT NULL DEFAULT FALSE,
    is_available BOOLEAN NOT NULL
);

CREATE TABLE branches (
    id INT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    city VARCHAR(60) NOT NULL,
    district VARCHAR(60) NOT NULL,
    seating_capacity INT NOT NULL,
    opened_date DATE NOT NULL
);

CREATE TABLE customers (
    id INT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) UNIQUE NOT NULL,
    city VARCHAR(60) NOT NULL,
    membership_tier VARCHAR(30),
    loyalty_points INT NOT NULL DEFAULT 0,
    joined_date DATE NOT NULL
);

CREATE TABLE orders (
    id INT PRIMARY KEY,
    customer_id INT NOT NULL REFERENCES customers(id),
    branch_id INT NOT NULL REFERENCES branches(id),
    order_date DATE NOT NULL,
    status VARCHAR(20) NOT NULL,
    payment_method VARCHAR(20) NOT NULL,
    promo_discount_idr INT NOT NULL DEFAULT 0
);

CREATE TABLE order_items (
    id INT PRIMARY KEY,
    order_id INT NOT NULL REFERENCES orders(id),
    menu_item_id INT NOT NULL REFERENCES menu_items(id),
    quantity INT NOT NULL,
    unit_price_idr INT NOT NULL
);

INSERT INTO menu_items (id, sku, name, category, price_idr, cost_idr, calories, is_seasonal, is_available) VALUES
(1, 'KN-CF-01', 'Es Kopi Susu Gula Aren', 'Coffee', 24000, 9500, 190, FALSE, TRUE),
(2, 'KN-CF-02', 'Americano', 'Coffee', 20000, 6500, 15, FALSE, TRUE),
(3, 'KN-NC-01', 'Matcha Latte', 'Non-Coffee', 28000, 12000, 220, FALSE, TRUE),
(4, 'KN-PS-01', 'Croissant Butter', 'Pastry', 22000, 9000, 310, FALSE, TRUE),
(5, 'KN-CF-03', 'Cold Brew Toraja', 'Coffee', 32000, 13000, 10, TRUE, FALSE),
(6, 'KN-NC-02', 'Teh Tarik', 'Non-Coffee', 18000, 6000, 175, FALSE, TRUE),
(7, 'KN-CF-04', 'Cappuccino', 'Coffee', 26000, 10000, 140, FALSE, TRUE),
(8, 'KN-PS-02', 'Cinnamon Roll', 'Pastry', 25000, 10500, 360, FALSE, TRUE),
(9, 'KN-CF-05', 'Kopi Tubruk Gayo', 'Coffee', 16000, 5000, 10, FALSE, TRUE),
(10, 'KN-PS-03', 'Chocolate Tart', 'Pastry', 30000, 13500, 410, TRUE, FALSE),
(11, 'KN-NC-03', 'Kopi Klepon Latte', 'Non-Coffee', 29000, 12500, 260, TRUE, TRUE),
(12, 'KN-LM-01', 'Tuna Mayo Toast', 'Light Meal', 34000, 16000, 430, FALSE, TRUE),
(13, 'KN-LM-02', 'Smoked Beef Focaccia', 'Light Meal', 38000, 18500, 490, FALSE, TRUE),
(14, 'KN-PS-04', 'Banana Bread Slice', 'Pastry', 21000, 8500, 270, FALSE, TRUE);

INSERT INTO branches (id, name, city, district, seating_capacity, opened_date) VALUES
(1, 'Kopi Nusantara Menteng', 'Jakarta', 'Menteng', 48, '2023-03-15'),
(2, 'Kopi Nusantara Kemang', 'Jakarta', 'Kemang', 62, '2024-01-10'),
(3, 'Kopi Nusantara Dago', 'Bandung', 'Dago', 54, '2023-08-20'),
(4, 'Kopi Nusantara Braga', 'Bandung', 'Braga', 36, '2025-02-01'),
(5, 'Kopi Nusantara Gubeng', 'Surabaya', 'Gubeng', 44, '2024-06-12'),
(6, 'Kopi Nusantara Malioboro', 'Yogyakarta', 'Danurejan', 40, '2025-05-18');

INSERT INTO customers (id, name, email, city, membership_tier, loyalty_points, joined_date) VALUES
(1, 'Maya Pratama', 'maya@kopimail.id', 'Jakarta', 'Gold', 920, '2025-01-14'),
(2, 'Budi Santoso', 'budi@kopimail.id', 'Bandung', 'Silver', 480, '2025-03-22'),
(3, 'Rina Wijaya', 'rina@kopimail.id', 'Jakarta', NULL, 90, '2026-02-05'),
(4, 'Agus Salim', 'agus@kopimail.id', 'Surabaya', 'Gold', 810, '2025-04-11'),
(5, 'Nadia Putri', 'nadia@kopimail.id', 'Jakarta', 'Silver', 540, '2025-07-19'),
(6, 'Fajar Hidayat', 'fajar@kopimail.id', 'Yogyakarta', NULL, 40, '2026-04-02'),
(7, 'Citra Lestari', 'citra@kopimail.id', 'Bandung', 'Gold', 1050, '2024-11-30'),
(8, 'Eko Prasetyo', 'eko@kopimail.id', 'Surabaya', NULL, 60, '2026-05-15'),
(9, 'Dewi Anggraini', 'dewi@kopimail.id', 'Jakarta', 'Gold', 760, '2025-06-08'),
(10, 'Rafi Ramadhan', 'rafi@kopimail.id', 'Yogyakarta', 'Silver', 390, '2025-09-21'),
(11, 'Sinta Maharani', 'sinta@kopimail.id', 'Bandung', 'Bronze', 210, '2026-01-17'),
(12, 'Galih Nugraha', 'galih@kopimail.id', 'Jakarta', 'Bronze', 180, '2026-03-09'),
(13, 'Larasati Dewi', 'larasati@kopimail.id', 'Surabaya', 'Silver', 430, '2025-10-25'),
(14, 'Bagus Setiawan', 'bagus@kopimail.id', 'Yogyakarta', NULL, 25, '2026-08-12');

INSERT INTO orders (id, customer_id, branch_id, order_date, status, payment_method, promo_discount_idr) VALUES
(101, 1, 1, '2026-11-01', 'completed', 'QRIS', 5000),
(102, 2, 3, '2026-11-01', 'completed', 'Card', 0),
(103, 1, 2, '2026-11-02', 'completed', 'QRIS', 0),
(104, 3, 1, '2026-11-03', 'completed', 'Cash', 0),
(105, 4, 5, '2026-11-03', 'cancelled', 'QRIS', 0),
(106, 5, 1, '2026-11-04', 'completed', 'QRIS', 5000),
(107, 7, 3, '2026-11-05', 'completed', 'Card', 10000),
(108, 9, 2, '2026-11-05', 'completed', 'QRIS', 0),
(109, 1, 1, '2026-11-06', 'completed', 'Card', 0),
(110, 4, 5, '2026-11-07', 'completed', 'QRIS', 5000),
(111, 10, 6, '2026-11-08', 'completed', 'E-Wallet', 0),
(112, 11, 4, '2026-11-08', 'refunded', 'Card', 0),
(113, 12, 2, '2026-11-09', 'completed', 'QRIS', 0),
(114, 13, 5, '2026-11-09', 'completed', 'E-Wallet', 5000),
(115, 7, 4, '2026-11-10', 'completed', 'Card', 0),
(116, 2, 3, '2026-11-11', 'cancelled', 'Cash', 0),
(117, 5, 2, '2026-11-11', 'completed', 'QRIS', 0),
(118, 9, 1, '2026-11-12', 'completed', 'E-Wallet', 5000),
(119, 11, 3, '2026-11-13', 'completed', 'QRIS', 0),
(120, 1, 2, '2026-11-14', 'completed', 'Card', 10000);

INSERT INTO order_items (id, order_id, menu_item_id, quantity, unit_price_idr) VALUES
(1, 101, 1, 2, 24000),
(2, 101, 4, 1, 22000),
(3, 102, 2, 1, 20000),
(4, 102, 8, 2, 25000),
(5, 103, 7, 1, 26000),
(6, 104, 6, 2, 18000),
(7, 105, 3, 1, 28000),
(8, 106, 1, 1, 24000),
(9, 106, 3, 1, 28000),
(10, 107, 7, 2, 26000),
(11, 107, 4, 2, 22000),
(12, 108, 1, 3, 24000),
(13, 109, 9, 2, 16000),
(14, 110, 3, 2, 28000),
(15, 110, 12, 1, 34000),
(16, 111, 1, 2, 24000),
(17, 111, 14, 1, 21000),
(18, 112, 13, 1, 38000),
(19, 113, 2, 2, 20000),
(20, 113, 4, 1, 22000),
(21, 114, 11, 2, 29000),
(22, 114, 8, 1, 25000),
(23, 115, 13, 1, 38000),
(24, 115, 7, 1, 26000),
(25, 116, 6, 1, 18000),
(26, 117, 1, 2, 24000),
(27, 117, 12, 1, 34000),
(28, 118, 11, 1, 29000),
(29, 118, 14, 2, 21000),
(30, 119, 9, 2, 16000),
(31, 120, 13, 2, 38000),
(32, 120, 1, 2, 24000);
SQL,
                'schema_preview_json' => [
                    [
                        'table' => 'menu_items',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'sku', 'type' => 'VARCHAR(20)'],
                            ['name' => 'name', 'type' => 'VARCHAR(100)'],
                            ['name' => 'category', 'type' => 'VARCHAR(40)'],
                            ['name' => 'price_idr', 'type' => 'INT'],
                            ['name' => 'cost_idr', 'type' => 'INT'],
                            ['name' => 'calories', 'type' => 'INT'],
                            ['name' => 'is_seasonal', 'type' => 'BOOLEAN'],
                            ['name' => 'is_available', 'type' => 'BOOLEAN'],
                        ],
                    ],
                    [
                        'table' => 'branches',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'name', 'type' => 'VARCHAR(80)'],
                            ['name' => 'city', 'type' => 'VARCHAR(60)'],
                            ['name' => 'district', 'type' => 'VARCHAR(60)'],
                            ['name' => 'seating_capacity', 'type' => 'INT'],
                            ['name' => 'opened_date', 'type' => 'DATE'],
                        ],
                    ],
                    [
                        'table' => 'customers',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'name', 'type' => 'VARCHAR(100)'],
                            ['name' => 'email', 'type' => 'VARCHAR(120)'],
                            ['name' => 'city', 'type' => 'VARCHAR(60)'],
                            ['name' => 'membership_tier', 'type' => 'VARCHAR(30)'],
                            ['name' => 'loyalty_points', 'type' => 'INT'],
                            ['name' => 'joined_date', 'type' => 'DATE'],
                        ],
                    ],
                    [
                        'table' => 'orders',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'customer_id', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'branch_id', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'order_date', 'type' => 'DATE'],
                            ['name' => 'status', 'type' => 'VARCHAR(20)'],
                            ['name' => 'payment_method', 'type' => 'VARCHAR(20)'],
                            ['name' => 'promo_discount_idr', 'type' => 'INT'],
                        ],
                    ],
                    [
                        'table' => 'order_items',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'order_id', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'menu_item_id', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'quantity', 'type' => 'INT'],
                            ['name' => 'unit_price_idr', 'type' => 'INT'],
                        ],
                    ],
                ],
            ]
        );
    }

    private function seedMedikaClinic(): void
    {
        Dataset::query()->updateOrCreate(
            ['slug' => 'medika_clinic'],
            [
                'name' => 'Medika Nusantara Clinic Network (Original Synthetic)',
                'license_type' => LicenseType::OriginalSynthetic,
                'source_url' => null,
                'attribution_text' => 'Original synthetic healthcare operations dataset created for KyuelKuest.',
                'setup_sql' => <<<'SQL'
CREATE TABLE departments (
    id INT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    floor_number INT NOT NULL,
    budget_mio_idr INT NOT NULL
);

CREATE TABLE doctors (
    id INT PRIMARY KEY,
    department_id INT REFERENCES departments(id),
    mentor_id INT REFERENCES doctors(id),
    full_name VARCHAR(100) NOT NULL,
    specialty VARCHAR(60) NOT NULL,
    consultation_fee_idr INT NOT NULL,
    years_experience INT NOT NULL
);

CREATE TABLE patients (
    id INT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    city VARCHAR(60) NOT NULL,
    birth_year INT NOT NULL,
    blood_type VARCHAR(5) NOT NULL,
    insurance_provider VARCHAR(50)
);

CREATE TABLE appointments (
    id INT PRIMARY KEY,
    patient_id INT NOT NULL REFERENCES patients(id),
    doctor_id INT NOT NULL REFERENCES doctors(id),
    visit_date DATE NOT NULL,
    status VARCHAR(20) NOT NULL,
    diagnosis_category VARCHAR(60) NOT NULL,
    billed_idr INT NOT NULL CHECK (billed_idr >= 0)
);

CREATE TABLE pharmacy_stock (
    id INT PRIMARY KEY,
    department_id INT NOT NULL REFERENCES departments(id),
    medicine_code VARCHAR(20) UNIQUE NOT NULL,
    medicine_name VARCHAR(100) NOT NULL,
    category VARCHAR(40) NOT NULL,
    unit_price_idr INT NOT NULL,
    stock_qty INT NOT NULL CHECK (stock_qty >= 0)
);

INSERT INTO departments (id, name, floor_number, budget_mio_idr) VALUES
(1, 'General Practice', 1, 240),
(2, 'Cardiology', 3, 520),
(3, 'Pediatrics', 2, 310),
(4, 'Dermatology', 2, 260),
(5, 'Dental Care', 1, 290),
(6, 'Sports Medicine', 4, 340);

INSERT INTO doctors (id, department_id, mentor_id, full_name, specialty, consultation_fee_idr, years_experience) VALUES
(1, 1, NULL, 'Dr. Hendra Wijaya', 'Family Medicine', 150000, 15),
(2, 2, NULL, 'Dr. Ratna Sari', 'Cardiology', 350000, 18),
(3, 3, NULL, 'Dr. Antonius Halim', 'Pediatrics', 250000, 14),
(4, 1, 1, 'Dr. Maya Kusuma', 'General Practice', 135000, 6),
(5, 1, 1, 'Dr. Bagas Pratama', 'General Practice', 135000, 4),
(6, 2, 2, 'Dr. Nadia Tan', 'Interventional Cardiology', 320000, 8),
(7, 3, 3, 'Dr. Putri Lestari', 'Pediatric Nutrition', 230000, 5),
(8, 4, 1, 'Dr. Kevin Gunawan', 'Dermatology', 260000, 7),
(9, 5, 1, 'Dr. Siska Marlina', 'Orthodontics', 280000, 9),
(10, NULL, 2, 'Dr. Reza Mahendra', 'Visiting Consultant', 400000, 11);

INSERT INTO patients (id, full_name, city, birth_year, blood_type, insurance_provider) VALUES
(1, 'Adi Nugroho', 'Jakarta', 1991, 'O+', 'BPJS Kesehatan'),
(2, 'Bella Hartono', 'Jakarta', 1986, 'A+', 'Prudential'),
(3, 'Candra Putra', 'Bandung', 1995, 'B+', 'BPJS Kesehatan'),
(4, 'Dina Kartika', 'Jakarta', 2018, 'O+', NULL),
(5, 'Eka Saputra', 'Depok', 1978, 'AB+', 'Allianz'),
(6, 'Fitri Handayani', 'Tangerang', 1993, 'A-', 'BPJS Kesehatan'),
(7, 'Guntur Wibowo', 'Jakarta', 1982, 'B-', NULL),
(8, 'Hani Rahmawati', 'Bekasi', 2001, 'O-', 'Mandiri Inhealth'),
(9, 'Irfan Hakim', 'Jakarta', 1989, 'A+', 'Allianz'),
(10, 'Julia Permata', 'Bandung', 2016, 'B+', NULL),
(11, 'Kurnia Sari', 'Bogor', 1974, 'O+', 'BPJS Kesehatan'),
(12, 'Lutfi Rahman', 'Jakarta', 1998, 'A+', 'Prudential');

INSERT INTO appointments (id, patient_id, doctor_id, visit_date, status, diagnosis_category, billed_idr) VALUES
(301, 1, 4, '2026-10-03', 'completed', 'Routine Checkup', 165000),
(302, 2, 2, '2026-10-05', 'completed', 'Cardiac Screening', 480000),
(303, 3, 1, '2026-10-08', 'completed', 'Respiratory', 190000),
(304, 4, 3, '2026-10-10', 'completed', 'Pediatric Wellness', 275000),
(305, 5, 6, '2026-10-12', 'completed', 'Hypertension', 360000),
(306, 6, 8, '2026-10-15', 'cancelled', 'Skin Allergy', 0),
(307, 7, 9, '2026-10-18', 'completed', 'Dental Scaling', 310000),
(308, 8, 5, '2026-10-22', 'completed', 'Migraine', 160000),
(309, 1, 1, '2026-11-02', 'completed', 'Follow-up Lab', 210000),
(310, 2, 6, '2026-11-04', 'completed', 'ECG Review', 340000),
(311, 4, 7, '2026-11-05', 'completed', 'Nutrition Consult', 245000),
(312, 9, 2, '2026-11-07', 'completed', 'Cardiac Screening', 460000),
(313, 10, 3, '2026-11-09', 'no_show', 'Vaccination', 0),
(314, 11, 5, '2026-11-11', 'completed', 'Routine Checkup', 155000),
(315, 12, 8, '2026-11-12', 'completed', 'Dermatitis', 295000),
(316, 3, 9, '2026-11-14', 'completed', 'Dental Checkup', 280000),
(317, 6, 4, '2026-11-15', 'completed', 'Respiratory', 175000),
(318, 9, 4, '2026-11-17', 'cancelled', 'Routine Checkup', 0),
(319, 1, 8, '2026-11-19', 'completed', 'Skin Screening', 270000),
(320, 12, 5, '2026-11-20', 'completed', 'Travel Clearance', 145000);

INSERT INTO pharmacy_stock (id, department_id, medicine_code, medicine_name, category, unit_price_idr, stock_qty) VALUES
(1, 1, 'MED-PAR-500', 'Paracetamol 500mg Box', 'Analgesic', 18000, 120),
(2, 1, 'MED-VIT-C10', 'Vitamin C 1000mg Strip', 'Supplement', 25000, 85),
(3, 2, 'MED-ASP-081', 'Low-Dose Aspirin 81mg', 'Cardiovascular', 42000, 60),
(4, 2, 'MED-ATR-020', 'Atorvastatin 20mg', 'Cardiovascular', 78000, 40),
(5, 3, 'MED-SYR-PED', 'Pediatric Electrolyte Syrup', 'Pediatric', 34000, 55),
(6, 4, 'MED-CRM-015', 'Hydrocortisone Cream 1%', 'Topical', 38000, 45),
(7, 5, 'MED-RNS-CHX', 'Chlorhexidine Mouthwash', 'Dental', 48000, 70),
(8, 6, 'MED-GEL-SPR', 'Cooling Muscle Relief Gel', 'Topical', 52000, 30);
SQL,
                'schema_preview_json' => [
                    [
                        'table' => 'departments',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'name', 'type' => 'VARCHAR(80)'],
                            ['name' => 'floor_number', 'type' => 'INT'],
                            ['name' => 'budget_mio_idr', 'type' => 'INT'],
                        ],
                    ],
                    [
                        'table' => 'doctors',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'department_id', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'mentor_id', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'full_name', 'type' => 'VARCHAR(100)'],
                            ['name' => 'specialty', 'type' => 'VARCHAR(60)'],
                            ['name' => 'consultation_fee_idr', 'type' => 'INT'],
                            ['name' => 'years_experience', 'type' => 'INT'],
                        ],
                    ],
                    [
                        'table' => 'patients',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'full_name', 'type' => 'VARCHAR(100)'],
                            ['name' => 'city', 'type' => 'VARCHAR(60)'],
                            ['name' => 'birth_year', 'type' => 'INT'],
                            ['name' => 'blood_type', 'type' => 'VARCHAR(5)'],
                            ['name' => 'insurance_provider', 'type' => 'VARCHAR(50)'],
                        ],
                    ],
                    [
                        'table' => 'appointments',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'patient_id', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'doctor_id', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'visit_date', 'type' => 'DATE'],
                            ['name' => 'status', 'type' => 'VARCHAR(20)'],
                            ['name' => 'diagnosis_category', 'type' => 'VARCHAR(60)'],
                            ['name' => 'billed_idr', 'type' => 'INT'],
                        ],
                    ],
                    [
                        'table' => 'pharmacy_stock',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'department_id', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'medicine_code', 'type' => 'VARCHAR(20)'],
                            ['name' => 'medicine_name', 'type' => 'VARCHAR(100)'],
                            ['name' => 'category', 'type' => 'VARCHAR(40)'],
                            ['name' => 'unit_price_idr', 'type' => 'INT'],
                            ['name' => 'stock_qty', 'type' => 'INT'],
                        ],
                    ],
                ],
            ]
        );
    }

    private function seedNusatechCommerce(): void
    {
        Dataset::query()->updateOrCreate(
            ['slug' => 'nusatech_commerce'],
            [
                'name' => 'NusaTech Commerce & Telemetry Analytics (Original Synthetic)',
                'license_type' => LicenseType::OriginalSynthetic,
                'source_url' => null,
                'attribution_text' => 'Original synthetic e-commerce, product telemetry & A/B testing dataset created for KyuelKuest.',
                'setup_sql' => <<<'SQL'
CREATE TABLE users (
    id INT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(120) UNIQUE NOT NULL,
    city VARCHAR(60) NOT NULL,
    segment VARCHAR(30) NOT NULL,
    acquisition_channel VARCHAR(30) NOT NULL,
    signup_date DATE NOT NULL
);

CREATE TABLE products (
    id INT PRIMARY KEY,
    sku VARCHAR(30) UNIQUE NOT NULL,
    name VARCHAR(120) NOT NULL,
    category VARCHAR(40) NOT NULL,
    unit_price_idr INT NOT NULL,
    cost_idr INT NOT NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE
);

CREATE TABLE orders (
    id INT PRIMARY KEY,
    user_id INT NOT NULL REFERENCES users(id),
    ordered_at TIMESTAMP NOT NULL,
    status VARCHAR(20) NOT NULL,
    discount_idr INT NOT NULL DEFAULT 0,
    shipping_idr INT NOT NULL DEFAULT 0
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
    session_id VARCHAR(30) NOT NULL,
    event_name VARCHAR(40) NOT NULL,
    occurred_at TIMESTAMP NOT NULL,
    metadata_json JSONB NOT NULL
);

CREATE TABLE ab_experiments (
    id INT PRIMARY KEY,
    user_id INT NOT NULL REFERENCES users(id),
    experiment_name VARCHAR(60) NOT NULL,
    variant VARCHAR(20) NOT NULL,
    assigned_at TIMESTAMP NOT NULL,
    converted_7d BOOLEAN NOT NULL,
    spend_7d_idr INT
);

INSERT INTO users (id, full_name, email, city, segment, acquisition_channel, signup_date) VALUES
(1, 'Alya Kusuma', 'alya@nusatech.id', '  jakarta ', 'Enterprise', 'organic', '2026-08-05'),
(2, 'Bima Pratama', 'bima@studio.co.id', 'Bandung', 'Pro', 'referral', '2026-08-14'),
(3, 'Citra Dewi', 'citra@gmail.com', 'Surabaya', 'Starter', 'ads', '2026-09-02'),
(4, 'Dimas Saputra', 'dimas@nusatech.id', 'Jakarta', 'Pro', 'organic', '2026-09-10'),
(5, 'Eka Wijaya', 'eka@enterprise.id', 'Yogyakarta', 'Enterprise', 'partner', '2026-09-18'),
(6, 'Farah Nabila', 'farah@gmail.com', 'bandung', 'Starter', 'ads', '2026-10-03'),
(7, 'Gilang Ramadhan', 'gilang@studio.co.id', 'Jakarta', 'Pro', 'referral', '2026-10-12'),
(8, 'Hana Putri', 'hana@gmail.com', 'Medan', 'Starter', 'ads', '2026-10-20'),
(9, 'Indra Lesmana', 'indra@enterprise.id', 'SURABAYA ', 'Enterprise', 'partner', '2026-08-22'),
(10, 'Jihan Aulia', 'jihan@studio.co.id', '  Bandung', 'Pro', 'organic', '2026-09-25'),
(11, 'Kemas Hakim', 'kemas@gmail.com', 'Jakarta', 'Starter', 'ads', '2026-10-07'),
(12, 'Lia Permata', 'lia@nusatech.id', 'Yogyakarta', 'Pro', 'referral', '2026-10-29'),
(13, 'Miko Tanoto', 'miko@enterprise.id', 'Jakarta', 'Enterprise', 'organic', '2026-11-01'),
(14, 'Novi Anggraini', 'novi@gmail.com', 'Medan', 'Starter', 'ads', '2026-11-03'),
(15, 'Omar Syahputra', 'omar@studio.co.id', 'surabaya', 'Pro', 'referral', '2026-11-05'),
(16, 'Putri Amelia', 'putri@gmail.com', 'Jakarta', 'Starter', 'organic', '2026-11-07');

INSERT INTO products (id, sku, name, category, unit_price_idr, cost_idr, is_active) VALUES
(1, 'NT-KB-01', 'Mechanical Keyboard 75%', 'Peripherals', 950000, 580000, TRUE),
(2, 'NT-MS-02', 'Ergonomic Wireless Mouse', 'Peripherals', 450000, 240000, TRUE),
(3, 'NT-MN-03', '27-inch QHD Monitor', 'Displays', 3200000, 2250000, TRUE),
(4, 'NT-ST-04', 'Aluminum Laptop Stand', 'Accessories', 280000, 120000, TRUE),
(5, 'NT-HB-05', 'USB-C 8-in-1 Hub', 'Accessories', 520000, 290000, TRUE),
(6, 'NT-HD-06', 'Studio Monitor Headset', 'Audio', 780000, 440000, TRUE),
(7, 'NT-KB-07', 'Low-Profile Tactile Keyboard', 'Peripherals', 950000, 560000, TRUE),
(8, 'NT-MN-08', '34-inch Ultrawide Monitor', 'Displays', 5400000, 3950000, TRUE),
(9, 'NT-MC-09', 'Podcast USB Condenser Mic', 'Audio', 1150000, 650000, TRUE),
(10, 'NT-CB-10', 'Braided Thunderbolt Cable', 'Accessories', 280000, 110000, TRUE),
(11, 'NT-CAM-11', '4K Creator Webcam', 'Peripherals', 1250000, 740000, TRUE),
(12, 'NT-SP-12', 'Compact Desk Speakers', 'Audio', 640000, 360000, FALSE);

INSERT INTO orders (id, user_id, ordered_at, status, discount_idr, shipping_idr) VALUES
(501, 1, '2026-08-06 10:15:00', 'paid', 100000, 25000),
(502, 2, '2026-08-18 14:20:00', 'paid', 0, 20000),
(503, 9, '2026-08-25 11:05:00', 'paid', 200000, 0),
(504, 1, '2026-09-05 09:40:00', 'paid', 0, 20000),
(505, 3, '2026-09-08 16:05:00', 'refunded', 0, 15000),
(506, 4, '2026-09-15 11:30:00', 'paid', 50000, 20000),
(507, 5, '2026-09-22 13:10:00', 'paid', 150000, 0),
(508, 2, '2026-09-26 17:45:00', 'paid', 0, 20000),
(509, 10, '2026-09-28 10:20:00', 'paid', 0, 20000),
(510, 1, '2026-10-04 15:45:00', 'paid', 0, 20000),
(511, 2, '2026-10-09 19:20:00', 'paid', 0, 20000),
(512, 6, '2026-10-10 08:50:00', 'paid', 0, 15000),
(513, 11, '2026-10-12 12:30:00', 'cancelled', 0, 0),
(514, 7, '2026-10-18 20:15:00', 'paid', 50000, 20000),
(515, 9, '2026-10-21 09:10:00', 'paid', 100000, 0),
(516, 5, '2026-10-25 12:00:00', 'paid', 0, 25000),
(517, 10, '2026-10-28 16:40:00', 'paid', 50000, 20000),
(518, 12, '2026-10-30 14:15:00', 'paid', 0, 20000),
(519, 13, '2026-11-01 10:00:00', 'paid', 250000, 0),
(520, 4, '2026-11-01 18:25:00', 'paid', 0, 20000),
(521, 14, '2026-11-03 11:10:00', 'paid', 0, 15000),
(522, 15, '2026-11-05 13:50:00', 'paid', 50000, 20000),
(523, 6, '2026-11-05 19:05:00', 'paid', 0, 15000),
(524, 9, '2026-11-07 09:30:00', 'paid', 0, 20000),
(525, 13, '2026-11-07 15:15:00', 'paid', 0, 25000),
(526, 7, '2026-11-09 20:00:00', 'refunded', 0, 20000);

INSERT INTO order_items (id, order_id, product_id, quantity, line_total_idr) VALUES
(1, 501, 3, 1, 3200000),
(2, 501, 1, 1, 950000),
(3, 502, 1, 1, 950000),
(4, 502, 2, 1, 450000),
(5, 503, 8, 1, 5400000),
(6, 503, 9, 1, 1150000),
(7, 504, 6, 2, 1560000),
(8, 505, 4, 1, 280000),
(9, 506, 2, 1, 450000),
(10, 506, 5, 1, 520000),
(11, 507, 3, 2, 6400000),
(12, 508, 10, 2, 560000),
(13, 509, 11, 1, 1250000),
(14, 510, 5, 2, 1040000),
(15, 511, 6, 1, 780000),
(16, 512, 4, 2, 560000),
(17, 513, 2, 1, 450000),
(18, 514, 1, 1, 950000),
(19, 514, 10, 1, 280000),
(20, 515, 3, 1, 3200000),
(21, 515, 6, 1, 780000),
(22, 516, 2, 3, 1350000),
(23, 517, 9, 1, 1150000),
(24, 518, 7, 1, 950000),
(25, 518, 4, 1, 280000),
(26, 519, 8, 2, 10800000),
(27, 519, 11, 1, 1250000),
(28, 520, 6, 1, 780000),
(29, 521, 4, 1, 280000),
(30, 521, 10, 1, 280000),
(31, 522, 7, 1, 950000),
(32, 522, 5, 1, 520000),
(33, 523, 2, 1, 450000),
(34, 524, 9, 2, 2300000),
(35, 525, 1, 2, 1900000),
(36, 525, 5, 1, 520000),
(37, 526, 11, 1, 1250000),
(38, 510, 10, 1, 280000);

INSERT INTO web_events (id, user_id, session_id, event_name, occurred_at, metadata_json) VALUES
(1, 1, 's-101', 'signup', '2026-08-05 09:00:00', '{"device": "desktop", "source": "organic"}'),
(2, 1, 's-102', 'view_item', '2026-08-06 10:05:00', '{"device": "desktop", "sku": "NT-MN-03"}'),
(3, 1, 's-102', 'add_to_cart', '2026-08-06 10:10:00', '{"device": "desktop", "sku": "NT-MN-03"}'),
(4, 1, 's-102', 'add_to_cart', '2026-08-06 10:10:04', '{"device": "desktop", "sku": "NT-MN-03", "retry": true}'),
(5, 1, 's-102', 'begin_checkout', '2026-08-06 10:12:00', '{"device": "desktop"}'),
(6, 1, 's-102', 'checkout_paid', '2026-08-06 10:15:00', '{"device": "desktop", "payment": "va"}'),
(7, 2, 's-201', 'signup', '2026-08-14 11:00:00', '{"device": "mobile", "source": "referral"}'),
(8, 2, 's-202', 'view_item', '2026-08-18 14:05:00', '{"device": "desktop", "sku": "NT-KB-01"}'),
(9, 2, 's-202', 'add_to_cart', '2026-08-18 14:15:00', '{"device": "desktop", "sku": "NT-KB-01"}'),
(10, 2, 's-202', 'begin_checkout', '2026-08-18 14:17:00', '{"device": "desktop"}'),
(11, 2, 's-202', 'checkout_paid', '2026-08-18 14:20:00', '{"device": "desktop", "payment": "qris"}'),
(12, 3, 's-301', 'signup', '2026-09-02 10:00:00', '{"device": "mobile", "source": "ads"}'),
(13, 3, 's-302', 'view_item', '2026-09-08 15:55:00', '{"device": "mobile", "sku": "NT-ST-04"}'),
(14, 3, 's-302', 'add_to_cart', '2026-09-08 16:00:00', '{"device": "mobile", "sku": "NT-ST-04"}'),
(15, 4, 's-401', 'signup', '2026-09-10 08:30:00', '{"device": "desktop", "source": "organic"}'),
(16, 4, 's-402', 'view_item', '2026-09-15 11:20:00', '{"device": "desktop", "sku": "NT-MS-02"}'),
(17, 4, 's-402', 'add_to_cart', '2026-09-15 11:25:00', '{"device": "desktop", "sku": "NT-MS-02"}'),
(18, 4, 's-402', 'begin_checkout', '2026-09-15 11:27:00', '{"device": "desktop"}'),
(19, 4, 's-402', 'checkout_paid', '2026-09-15 11:30:00', '{"device": "desktop", "payment": "card"}'),
(20, 5, 's-501', 'signup', '2026-09-18 09:15:00', '{"device": "desktop", "source": "partner"}'),
(21, 5, 's-502', 'view_item', '2026-09-22 13:00:00', '{"device": "desktop", "sku": "NT-MN-03"}'),
(22, 5, 's-502', 'add_to_cart', '2026-09-22 13:04:00', '{"device": "desktop", "sku": "NT-MN-03"}'),
(23, 5, 's-502', 'begin_checkout', '2026-09-22 13:07:00', '{"device": "desktop"}'),
(24, 5, 's-502', 'checkout_paid', '2026-09-22 13:10:00', '{"device": "desktop", "payment": "va"}'),
(25, 6, 's-601', 'signup', '2026-10-03 10:00:00', '{"device": "mobile", "source": "ads"}'),
(26, 6, 's-602', 'view_item', '2026-10-10 08:40:00', '{"device": "mobile", "sku": "NT-ST-04"}'),
(27, 6, 's-602', 'add_to_cart', '2026-10-10 08:44:00', '{"device": "mobile", "sku": "NT-ST-04"}'),
(28, 6, 's-602', 'begin_checkout', '2026-10-10 08:47:00', '{"device": "mobile"}'),
(29, 6, 's-602', 'checkout_paid', '2026-10-10 08:50:00', '{"device": "mobile", "payment": "qris"}'),
(30, 6, 's-602', 'checkout_paid', '2026-10-10 08:50:03', '{"device": "mobile", "payment": "qris", "retry": true}'),
(31, 7, 's-701', 'signup', '2026-10-12 12:00:00', '{"device": "mobile", "source": "referral"}'),
(32, 7, 's-702', 'view_item', '2026-10-18 20:05:00', '{"device": "mobile", "sku": "NT-KB-01"}'),
(33, 7, 's-702', 'add_to_cart', '2026-10-18 20:10:00', '{"device": "mobile", "sku": "NT-KB-01"}'),
(34, 7, 's-702', 'begin_checkout', '2026-10-18 20:12:00', '{"device": "mobile"}'),
(35, 7, 's-702', 'checkout_paid', '2026-10-18 20:15:00', '{"device": "mobile", "payment": "qris"}'),
(36, 8, 's-801', 'signup', '2026-10-20 13:00:00', '{"device": "mobile", "source": "ads"}'),
(37, 8, 's-801', 'view_item', '2026-10-20 13:04:00', '{"device": "mobile", "sku": "NT-MS-02"}'),
(38, 11, 's-1101', 'signup', '2026-10-07 11:00:00', '{"device": "mobile", "source": "ads"}'),
(39, 11, 's-1101', 'view_item', '2026-10-07 11:05:00', '{"device": "mobile", "sku": "NT-MS-02"}'),
(40, 11, 's-1101', 'view_item', '2026-10-07 11:05:05', '{"device": "mobile", "sku": "NT-MS-02", "retry": true}');

INSERT INTO ab_experiments (id, user_id, experiment_name, variant, assigned_at, converted_7d, spend_7d_idr) VALUES
(1, 1, 'one_page_checkout', 'treatment', '2026-08-05 09:05:00', TRUE, 4050000),
(2, 2, 'one_page_checkout', 'control', '2026-08-14 11:05:00', TRUE, 1400000),
(3, 3, 'one_page_checkout', 'control', '2026-09-02 10:05:00', FALSE, NULL),
(4, 4, 'one_page_checkout', 'treatment', '2026-09-10 08:35:00', TRUE, 920000),
(5, 5, 'one_page_checkout', 'control', '2026-09-18 09:20:00', TRUE, 6250000),
(6, 6, 'one_page_checkout', 'treatment', '2026-10-03 10:05:00', TRUE, 560000),
(7, 7, 'one_page_checkout', 'treatment', '2026-10-12 12:05:00', TRUE, 1180000),
(8, 8, 'one_page_checkout', 'control', '2026-10-20 13:05:00', FALSE, NULL),
(9, 9, 'one_page_checkout', 'control', '2026-08-22 10:00:00', TRUE, 6350000),
(10, 10, 'one_page_checkout', 'treatment', '2026-09-25 09:00:00', TRUE, 1250000),
(11, 11, 'one_page_checkout', 'control', '2026-10-07 11:05:00', FALSE, NULL),
(12, 12, 'one_page_checkout', 'treatment', '2026-10-29 14:00:00', TRUE, 1230000),
(13, 13, 'one_page_checkout', 'treatment', '2026-11-01 09:30:00', TRUE, 11800000),
(14, 14, 'one_page_checkout', 'control', '2026-11-03 10:30:00', TRUE, 560000),
(15, 15, 'one_page_checkout', 'treatment', '2026-11-05 13:00:00', TRUE, 1420000),
(16, 16, 'one_page_checkout', 'control', '2026-11-07 16:00:00', FALSE, NULL);
SQL,
                'schema_preview_json' => [
                    [
                        'table' => 'users',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'full_name', 'type' => 'VARCHAR(100)'],
                            ['name' => 'email', 'type' => 'VARCHAR(120)'],
                            ['name' => 'city', 'type' => 'VARCHAR(60)'],
                            ['name' => 'segment', 'type' => 'VARCHAR(30)'],
                            ['name' => 'acquisition_channel', 'type' => 'VARCHAR(30)'],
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
                            ['name' => 'is_active', 'type' => 'BOOLEAN'],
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
                            ['name' => 'shipping_idr', 'type' => 'INT'],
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
                            ['name' => 'session_id', 'type' => 'VARCHAR(30)'],
                            ['name' => 'event_name', 'type' => 'VARCHAR(40)'],
                            ['name' => 'occurred_at', 'type' => 'TIMESTAMP'],
                            ['name' => 'metadata_json', 'type' => 'JSONB'],
                        ],
                    ],
                    [
                        'table' => 'ab_experiments',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'user_id', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'experiment_name', 'type' => 'VARCHAR(60)'],
                            ['name' => 'variant', 'type' => 'VARCHAR(20)'],
                            ['name' => 'assigned_at', 'type' => 'TIMESTAMP'],
                            ['name' => 'converted_7d', 'type' => 'BOOLEAN'],
                            ['name' => 'spend_7d_idr', 'type' => 'INT'],
                        ],
                    ],
                ],
            ]
        );
    }

    private function seedFinpayWallet(): void
    {
        Dataset::query()->updateOrCreate(
            ['slug' => 'finpay_wallet'],
            [
                'name' => 'FinPay Digital Wallet & Merchant Ledger (Original Synthetic)',
                'license_type' => LicenseType::OriginalSynthetic,
                'source_url' => null,
                'attribution_text' => 'Original synthetic fintech time-series & window analytics dataset created for KyuelKuest.',
                'setup_sql' => <<<'SQL'
CREATE TABLE wallets (
    id INT PRIMARY KEY,
    owner_name VARCHAR(100) NOT NULL,
    city VARCHAR(60) NOT NULL,
    kyc_tier VARCHAR(20) NOT NULL,
    opened_date DATE NOT NULL,
    balance_idr INT NOT NULL CHECK (balance_idr >= 0)
);

CREATE TABLE merchants (
    id INT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(40) NOT NULL,
    city VARCHAR(60) NOT NULL,
    fee_bps INT NOT NULL
);

CREATE TABLE wallet_transactions (
    id INT PRIMARY KEY,
    wallet_id INT NOT NULL REFERENCES wallets(id),
    merchant_id INT NOT NULL REFERENCES merchants(id),
    tx_type VARCHAR(20) NOT NULL,
    amount_idr INT NOT NULL,
    tx_at TIMESTAMP NOT NULL,
    status VARCHAR(20) NOT NULL
);

CREATE TABLE daily_kpi_snapshots (
    id INT PRIMARY KEY,
    snapshot_date DATE UNIQUE NOT NULL,
    top_merchant_id INT NOT NULL REFERENCES merchants(id),
    active_wallets INT NOT NULL,
    gross_volume_mio_idr NUMERIC(10,2) NOT NULL,
    refund_volume_mio_idr NUMERIC(10,2) NOT NULL
);

INSERT INTO wallets (id, owner_name, city, kyc_tier, opened_date, balance_idr) VALUES
(1, 'Andi Pratama', 'Jakarta', 'Premier', '2025-02-10', 4850000),
(2, 'Siti Rahma', 'Bandung', 'Premier', '2025-04-18', 3200000),
(3, 'Rudi Hartono', 'Surabaya', 'Verified', '2025-06-22', 1450000),
(4, 'Dewi Kartika', 'Jakarta', 'Verified', '2025-09-05', 2100000),
(5, 'Fajar Nugroho', 'Yogyakarta', 'Basic', '2026-01-12', 420000),
(6, 'Nisa Amanda', 'Jakarta', 'Premier', '2025-03-29', 5600000),
(7, 'Bimo Wijaya', 'Bandung', 'Verified', '2025-11-14', 1890000),
(8, 'Tania Putri', 'Medan', 'Basic', '2026-03-08', 310000),
(9, 'Reza Gunawan', 'Surabaya', 'Verified', '2026-05-19', 980000),
(10, 'Clara Halim', 'Jakarta', 'Premier', '2025-05-01', 6400000);

INSERT INTO merchants (id, name, category, city, fee_bps) VALUES
(1, 'Kopi Nusantara Express', 'Food & Beverage', 'Jakarta', 70),
(2, 'TransKota Commuter', 'Transport', 'Jakarta', 50),
(3, 'Listrik Pintar PLN-Pay', 'Utilities', 'National', 40),
(4, 'MartSegar Groceries', 'Retail', 'Bandung', 85),
(5, 'Bakmi Kenangan', 'Food & Beverage', 'Surabaya', 75),
(6, 'CepatGo Ride', 'Transport', 'Bandung', 60),
(7, 'AirBersih PDAM Hub', 'Utilities', 'Surabaya', 45),
(8, 'BukuKita Bookstore', 'Retail', 'Yogyakarta', 90),
(9, 'Warung Sehat Bowl', 'Food & Beverage', 'Jakarta', 70),
(10, 'Toko Elektronik Jaya', 'Retail', 'Jakarta', 110);

INSERT INTO wallet_transactions (id, wallet_id, merchant_id, tx_type, amount_idr, tx_at, status) VALUES
(1, 1, 1, 'payment', 65000, '2026-11-01 08:15:00', 'settled'),
(2, 1, 2, 'payment', 35000, '2026-11-02 09:20:00', 'settled'),
(3, 1, 3, 'bill_pay', 420000, '2026-11-05 11:00:00', 'settled'),
(4, 1, 10, 'payment', 950000, '2026-11-09 16:40:00', 'settled'),
(5, 2, 4, 'payment', 240000, '2026-11-01 13:10:00', 'settled'),
(6, 2, 6, 'payment', 48000, '2026-11-03 18:05:00', 'settled'),
(7, 2, 4, 'payment', 240000, '2026-11-07 14:25:00', 'settled'),
(8, 2, 3, 'bill_pay', 310000, '2026-11-11 10:15:00', 'settled'),
(9, 3, 5, 'payment', 92000, '2026-11-02 12:30:00', 'settled'),
(10, 3, 7, 'bill_pay', 185000, '2026-11-06 08:50:00', 'settled'),
(11, 3, 5, 'payment', 110000, '2026-11-10 19:15:00', 'reversed'),
(12, 4, 9, 'payment', 85000, '2026-11-01 12:15:00', 'settled'),
(13, 4, 1, 'payment', 65000, '2026-11-04 15:40:00', 'settled'),
(14, 4, 10, 'payment', 680000, '2026-11-08 17:20:00', 'settled'),
(15, 5, 8, 'payment', 120000, '2026-11-03 15:00:00', 'settled'),
(16, 5, 1, 'payment', 45000, '2026-11-06 09:45:00', 'settled'),
(17, 6, 10, 'payment', 1250000, '2026-11-02 14:10:00', 'settled'),
(18, 6, 3, 'bill_pay', 540000, '2026-11-05 10:30:00', 'settled'),
(19, 6, 9, 'payment', 135000, '2026-11-08 12:50:00', 'settled'),
(20, 6, 2, 'payment', 55000, '2026-11-12 08:15:00', 'settled'),
(21, 7, 4, 'payment', 310000, '2026-11-04 16:20:00', 'settled'),
(22, 7, 6, 'payment', 48000, '2026-11-09 18:35:00', 'settled'),
(23, 8, 8, 'payment', 95000, '2026-11-07 11:40:00', 'reversed'),
(24, 9, 5, 'payment', 75000, '2026-10-12 19:00:00', 'settled'),
(25, 10, 10, 'payment', 1250000, '2026-11-03 16:50:00', 'settled'),
(26, 10, 3, 'bill_pay', 620000, '2026-11-06 09:10:00', 'settled'),
(27, 10, 1, 'payment', 110000, '2026-11-10 10:05:00', 'settled'),
(28, 10, 9, 'payment', 145000, '2026-11-12 13:20:00', 'settled');

INSERT INTO daily_kpi_snapshots (id, snapshot_date, top_merchant_id, active_wallets, gross_volume_mio_idr, refund_volume_mio_idr) VALUES
(1, '2026-11-01', 4, 1820, 142.50, 2.10),
(2, '2026-11-02', 10, 1910, 158.00, 1.80),
(3, '2026-11-03', 10, 1985, 171.20, 2.40),
(4, '2026-11-04', 4, 1890, 149.60, 1.95),
(5, '2026-11-05', 3, 2140, 205.80, 1.50),
(6, '2026-11-06', 3, 2080, 194.40, 2.00),
(7, '2026-11-07', 4, 2210, 218.75, 3.10),
(8, '2026-11-08', 10, 2290, 234.10, 2.20),
(9, '2026-11-09', 10, 2150, 210.00, 1.75),
(10, '2026-11-10', 1, 2040, 188.60, 4.20),
(11, '2026-11-11', 3, 2350, 248.90, 1.90),
(12, '2026-11-12', 9, 2410, 262.30, 2.05);
SQL,
                'schema_preview_json' => [
                    [
                        'table' => 'wallets',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'owner_name', 'type' => 'VARCHAR(100)'],
                            ['name' => 'city', 'type' => 'VARCHAR(60)'],
                            ['name' => 'kyc_tier', 'type' => 'VARCHAR(20)'],
                            ['name' => 'opened_date', 'type' => 'DATE'],
                            ['name' => 'balance_idr', 'type' => 'INT'],
                        ],
                    ],
                    [
                        'table' => 'merchants',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'name', 'type' => 'VARCHAR(100)'],
                            ['name' => 'category', 'type' => 'VARCHAR(40)'],
                            ['name' => 'city', 'type' => 'VARCHAR(60)'],
                            ['name' => 'fee_bps', 'type' => 'INT'],
                        ],
                    ],
                    [
                        'table' => 'wallet_transactions',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'wallet_id', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'merchant_id', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'tx_type', 'type' => 'VARCHAR(20)'],
                            ['name' => 'amount_idr', 'type' => 'INT'],
                            ['name' => 'tx_at', 'type' => 'TIMESTAMP'],
                            ['name' => 'status', 'type' => 'VARCHAR(20)'],
                        ],
                    ],
                    [
                        'table' => 'daily_kpi_snapshots',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'snapshot_date', 'type' => 'DATE'],
                            ['name' => 'top_merchant_id', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'active_wallets', 'type' => 'INT'],
                            ['name' => 'gross_volume_mio_idr', 'type' => 'NUMERIC(10,2)'],
                            ['name' => 'refund_volume_mio_idr', 'type' => 'NUMERIC(10,2)'],
                        ],
                    ],
                ],
            ]
        );
    }

    private function seedCoffeeFundMystery(): void
    {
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
(6, 'Sinta Maharani', 'Member', FALSE),
(7, 'Bima Pratama', 'Barista Lead', TRUE),
(8, 'Nadia Putri', 'Secretary', FALSE);

INSERT INTO room_access_logs (id, member_id, room_name, entered_at) VALUES
(1, 1, 'Storage Room', '2026-11-20 14:10'),
(2, 2, 'Club Lounge', '2026-11-20 17:30'),
(3, 7, 'Storage Room', '2026-11-20 17:50'),
(4, 3, 'Club Lounge', '2026-11-20 18:05'),
(5, 4, 'Club Lounge', '2026-11-20 16:15'),
(6, 8, 'Club Lounge', '2026-11-20 18:40'),
(7, 2, 'Cashier Desk', '2026-11-20 19:15'),
(8, 7, 'Club Lounge', '2026-11-20 19:30'),
(9, 5, 'Storage Room', '2026-11-20 21:45'),
(10, 5, 'Cashier Desk', '2026-11-20 21:52'),
(11, 1, 'Club Lounge', '2026-11-20 19:55'),
(12, 3, 'Storage Room', '2026-11-20 15:20');

INSERT INTO fund_ledger (id, recorded_by, entry_type, amount_idr, note) VALUES
(1, 2, 'deposit', 500000, 'Weekly coffee ticket sales'),
(2, 2, 'expense', 120000, 'Arabica beans restock'),
(3, 5, 'withdrawal', 350000, 'Urgent supplies without receipt'),
(4, 1, 'expense', 30000, 'Paper cups'),
(5, 3, 'expense', 45000, 'Ice cubes and milk'),
(6, 7, 'expense', 65000, 'Palm sugar syrup'),
(7, 2, 'deposit', 240000, 'Afternoon booth sales'),
(8, 5, 'expense', 25000, 'Cleaning wipes'),
(9, 1, 'deposit', 150000, 'Alumni coffee sponsorship');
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

    private function seedWarehouseHeistMystery(): void
    {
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
(5, 'Bramantyo Adi', 'Logistics', 4),
(6, 'Hendra Gunawan', 'Operations', 2),
(7, 'Maya Sari', 'Security', 3),
(8, 'Yoga Pratama', 'Inventory', 3);

INSERT INTO badge_swipes (id, employee_id, zone, swiped_at) VALUES
(1, 1, 'Loading Bay', '2026-11-25 18:15:00'),
(2, 4, 'Loading Bay', '2026-11-25 19:00:00'),
(3, 6, 'Packing Floor', '2026-11-25 19:30:00'),
(4, 8, 'Vault A', '2026-11-25 20:10:00'),
(5, 7, 'Control Room', '2026-11-25 21:00:00'),
(6, 3, 'Vault B', '2026-11-25 22:05:00'),
(7, 5, 'Vault B', '2026-11-25 23:10:00'),
(8, 5, 'Loading Bay', '2026-11-25 23:25:00'),
(9, 5, 'Vault B', '2026-11-25 23:40:00'),
(10, 2, 'Control Room', '2026-11-25 23:50:00'),
(11, 5, 'Loading Bay', '2026-11-25 23:52:00'),
(12, 1, 'Control Room', '2026-11-25 17:45:00'),
(13, 8, 'Packing Floor', '2026-11-25 18:50:00'),
(14, 7, 'Loading Bay', '2026-11-25 21:25:00');

INSERT INTO shipments (id, approved_by, destination, item_count, dispatched_at) VALUES
(101, 1, 'Surabaya Hub', 40, '2026-11-25 18:30:00'),
(102, 4, 'Bandung Hub', 25, '2026-11-25 19:15:00'),
(103, 5, 'Unlisted Port', 120, '2026-11-25 23:30:00'),
(104, 5, 'Unlisted Port', 85, '2026-11-25 23:55:00'),
(105, 8, 'Semarang Hub', 30, '2026-11-25 20:20:00'),
(106, 1, 'Yogyakarta Hub', 18, '2026-11-25 17:55:00'),
(107, 4, 'Medan Hub', 50, '2026-11-25 19:40:00'),
(108, 2, 'Security Audit Transfer', 10, '2026-11-25 21:10:00'),
(109, 6, 'Makassar Hub', 22, '2026-11-25 19:45:00');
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

    private function seedGiveawayFraudMystery(): void
    {
        Dataset::query()->updateOrCreate(
            ['slug' => 'giveaway_fraud_mystery'],
            [
                'name' => 'Rigged Flash-Sale Giveaway Mystery (Original Synthetic)',
                'license_type' => LicenseType::OriginalSynthetic,
                'source_url' => null,
                'attribution_text' => 'Original synthetic aggregation mystery dataset created for KyuelKuest.',
                'setup_sql' => <<<'SQL'
CREATE TABLE entrants (
    id INT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    city VARCHAR(60) NOT NULL,
    account_tier VARCHAR(30) NOT NULL,
    created_date DATE NOT NULL
);

CREATE TABLE promo_redemptions (
    id INT PRIMARY KEY,
    entrant_id INT NOT NULL REFERENCES entrants(id),
    promo_code VARCHAR(30) NOT NULL,
    discount_idr INT NOT NULL,
    redeemed_at TIMESTAMP NOT NULL
);

CREATE TABLE raffle_entries (
    id INT PRIMARY KEY,
    entrant_id INT NOT NULL REFERENCES entrants(id),
    entry_source VARCHAR(30) NOT NULL,
    ticket_weight INT NOT NULL,
    status VARCHAR(20) NOT NULL
);

INSERT INTO entrants (id, name, city, account_tier, created_date) VALUES
(1, 'Nadia Kusuma', 'Jakarta', 'Gold', '2026-03-10'),
(2, 'Dimas Pratama', 'Bandung', 'Silver', '2026-05-14'),
(3, 'Raka Pradipta', 'Jakarta', 'Staff-Test', '2026-11-28'),
(4, 'Sari Wulandari', 'Surabaya', 'Gold', '2026-02-19'),
(5, 'Ilham Fauzi', 'Yogyakarta', 'Bronze', '2026-08-03'),
(6, 'Putri Maharani', 'Bandung', 'Silver', '2026-07-21'),
(7, 'Teguh Santoso', 'Medan', 'Bronze', '2026-09-12'),
(8, 'Celine Tan', 'Jakarta', 'Gold', '2026-04-05');

INSERT INTO promo_redemptions (id, entrant_id, promo_code, discount_idr, redeemed_at) VALUES
(1, 1, 'FLASH50', 50000, '2026-11-29 10:05:00'),
(2, 2, 'FLASH50', 50000, '2026-11-29 10:12:00'),
(3, 3, 'VIP-BYPASS', 250000, '2026-11-29 23:41:00'),
(4, 3, 'VIP-BYPASS', 250000, '2026-11-29 23:42:00'),
(5, 3, 'VIP-BYPASS', 250000, '2026-11-29 23:43:00'),
(6, 3, 'VIP-BYPASS', 250000, '2026-11-29 23:44:00'),
(7, 4, 'FLASH50', 50000, '2026-11-29 11:00:00'),
(8, 5, 'WELCOME20', 20000, '2026-11-29 12:15:00'),
(9, 6, 'FLASH50', 50000, '2026-11-29 12:40:00'),
(10, 7, 'WELCOME20', 20000, '2026-11-29 13:10:00'),
(11, 8, 'FLASH50', 50000, '2026-11-29 14:20:00'),
(12, 1, 'LOYAL30', 30000, '2026-11-29 15:00:00'),
(13, 4, 'LOYAL30', 30000, '2026-11-29 16:05:00'),
(14, 3, 'FLASH50', 50000, '2026-11-29 23:45:00');

INSERT INTO raffle_entries (id, entrant_id, entry_source, ticket_weight, status) VALUES
(1, 1, 'checkout', 2, 'valid'),
(2, 2, 'checkout', 1, 'valid'),
(3, 3, 'manual_override', 25, 'flagged'),
(4, 3, 'manual_override', 25, 'flagged'),
(5, 3, 'manual_override', 25, 'flagged'),
(6, 4, 'checkout', 3, 'valid'),
(7, 5, 'referral', 1, 'valid'),
(8, 6, 'checkout', 2, 'valid'),
(9, 7, 'referral', 1, 'valid'),
(10, 8, 'checkout', 2, 'valid'),
(11, 1, 'referral', 1, 'valid'),
(12, 4, 'referral', 2, 'valid'),
(13, 2, 'referral', 1, 'valid'),
(14, 8, 'manual_override', 5, 'valid');
SQL,
                'schema_preview_json' => [
                    [
                        'table' => 'entrants',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'name', 'type' => 'VARCHAR(100)'],
                            ['name' => 'city', 'type' => 'VARCHAR(60)'],
                            ['name' => 'account_tier', 'type' => 'VARCHAR(30)'],
                            ['name' => 'created_date', 'type' => 'DATE'],
                        ],
                    ],
                    [
                        'table' => 'promo_redemptions',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'entrant_id', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'promo_code', 'type' => 'VARCHAR(30)'],
                            ['name' => 'discount_idr', 'type' => 'INT'],
                            ['name' => 'redeemed_at', 'type' => 'TIMESTAMP'],
                        ],
                    ],
                    [
                        'table' => 'raffle_entries',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'entrant_id', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'entry_source', 'type' => 'VARCHAR(30)'],
                            ['name' => 'ticket_weight', 'type' => 'INT'],
                            ['name' => 'status', 'type' => 'VARCHAR(20)'],
                        ],
                    ],
                ],
            ]
        );
    }

    private function seedClinicBillingMystery(): void
    {
        Dataset::query()->updateOrCreate(
            ['slug' => 'clinic_billing_mystery'],
            [
                'name' => 'Ghost Clinic Billing Mystery (Original Synthetic)',
                'license_type' => LicenseType::OriginalSynthetic,
                'source_url' => null,
                'attribution_text' => 'Original synthetic subquery & anti-join mystery dataset created for KyuelKuest.',
                'setup_sql' => <<<'SQL'
CREATE TABLE employees (
    id INT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    department VARCHAR(50) NOT NULL,
    role_level VARCHAR(30) NOT NULL
);

CREATE TABLE patient_checkins (
    id INT PRIMARY KEY,
    patient_code VARCHAR(20) NOT NULL,
    handled_by INT NOT NULL REFERENCES employees(id),
    checkin_date DATE NOT NULL,
    visit_status VARCHAR(20) NOT NULL
);

CREATE TABLE insurance_claims (
    id INT PRIMARY KEY,
    submitted_by INT NOT NULL REFERENCES employees(id),
    checkin_id INT,
    claim_amount_idr INT NOT NULL,
    payout_bank_tag VARCHAR(40) NOT NULL,
    submitted_date DATE NOT NULL
);

INSERT INTO employees (id, name, department, role_level) VALUES
(1, 'Dr. Hendra Wijaya', 'General Practice', 'Senior'),
(2, 'Rina Kartika', 'Billing Desk', 'Specialist'),
(3, 'Siska Permata', 'Billing Desk', 'Senior'),
(4, 'Budi Santoso', 'Front Desk', 'Staff'),
(5, 'Dr. Ratna Sari', 'Cardiology', 'Senior'),
(6, 'Taufik Hidayat', 'Insurance Ops', 'Specialist'),
(7, 'Maya Lestari', 'Front Desk', 'Staff'),
(8, 'Andri Gunawan', 'Pharmacy', 'Staff');

INSERT INTO patient_checkins (id, patient_code, handled_by, checkin_date, visit_status) VALUES
(101, 'PT-001', 4, '2026-11-10', 'completed'),
(102, 'PT-002', 7, '2026-11-10', 'completed'),
(103, 'PT-003', 4, '2026-11-11', 'cancelled'),
(104, 'PT-004', 7, '2026-11-11', 'completed'),
(105, 'PT-005', 4, '2026-11-12', 'completed'),
(106, 'PT-006', 7, '2026-11-12', 'completed'),
(107, 'PT-007', 4, '2026-11-13', 'cancelled'),
(108, 'PT-008', 7, '2026-11-13', 'completed'),
(109, 'PT-009', 4, '2026-11-14', 'completed'),
(110, 'PT-010', 7, '2026-11-14', 'completed'),
(111, 'PT-011', 1, '2026-11-15', 'completed'),
(112, 'PT-012', 5, '2026-11-15', 'completed');

INSERT INTO insurance_claims (id, submitted_by, checkin_id, claim_amount_idr, payout_bank_tag, submitted_date) VALUES
(901, 2, 101, 350000, 'CLINIC-MAIN', '2026-11-10'),
(902, 2, 102, 420000, 'CLINIC-MAIN', '2026-11-10'),
(903, 6, 104, 280000, 'CLINIC-MAIN', '2026-11-11'),
(904, 3, 103, 1850000, 'EXT-VAULT-77', '2026-11-11'),
(905, 3, 107, 2100000, 'EXT-VAULT-77', '2026-11-13'),
(906, 3, NULL, 2400000, 'EXT-VAULT-77', '2026-11-14'),
(907, 6, 105, 310000, 'CLINIC-MAIN', '2026-11-12'),
(908, 2, 106, 490000, 'CLINIC-MAIN', '2026-11-12'),
(909, 6, 108, 390000, 'CLINIC-MAIN', '2026-11-13'),
(910, 2, 109, 410000, 'CLINIC-MAIN', '2026-11-14'),
(911, 3, 110, 320000, 'CLINIC-MAIN', '2026-11-14'),
(912, 6, 111, 510000, 'CLINIC-MAIN', '2026-11-15'),
(913, 2, 112, 620000, 'CLINIC-MAIN', '2026-11-15'),
(914, 3, NULL, 1950000, 'EXT-VAULT-77', '2026-11-15');
SQL,
                'schema_preview_json' => [
                    [
                        'table' => 'employees',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'name', 'type' => 'VARCHAR(100)'],
                            ['name' => 'department', 'type' => 'VARCHAR(50)'],
                            ['name' => 'role_level', 'type' => 'VARCHAR(30)'],
                        ],
                    ],
                    [
                        'table' => 'patient_checkins',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'patient_code', 'type' => 'VARCHAR(20)'],
                            ['name' => 'handled_by', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'checkin_date', 'type' => 'DATE'],
                            ['name' => 'visit_status', 'type' => 'VARCHAR(20)'],
                        ],
                    ],
                    [
                        'table' => 'insurance_claims',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'submitted_by', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'checkin_id', 'type' => 'INT'],
                            ['name' => 'claim_amount_idr', 'type' => 'INT'],
                            ['name' => 'payout_bank_tag', 'type' => 'VARCHAR(40)'],
                            ['name' => 'submitted_date', 'type' => 'DATE'],
                        ],
                    ],
                ],
            ]
        );
    }

    private function seedInsiderTradingMystery(): void
    {
        Dataset::query()->updateOrCreate(
            ['slug' => 'insider_trading_mystery'],
            [
                'name' => 'Midnight Wallet Insider Leak (Original Synthetic)',
                'license_type' => LicenseType::OriginalSynthetic,
                'source_url' => null,
                'attribution_text' => 'Original synthetic window-function mystery dataset created for KyuelKuest.',
                'setup_sql' => <<<'SQL'
CREATE TABLE employees (
    id INT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    department VARCHAR(50) NOT NULL,
    clearance_tier INT NOT NULL
);

CREATE TABLE policy_announcements (
    id INT PRIMARY KEY,
    author_id INT NOT NULL REFERENCES employees(id),
    announcement_code VARCHAR(30) NOT NULL,
    published_at TIMESTAMP NOT NULL
);

CREATE TABLE desk_trades (
    id INT PRIMARY KEY,
    employee_id INT NOT NULL REFERENCES employees(id),
    asset_pair VARCHAR(20) NOT NULL,
    side VARCHAR(10) NOT NULL,
    volume_mio_idr INT NOT NULL,
    executed_at TIMESTAMP NOT NULL
);

INSERT INTO employees (id, name, department, clearance_tier) VALUES
(1, 'Arif Wijaya', 'Treasury', 3),
(2, 'Larasati Putri', 'Risk & Policy', 4),
(3, 'Bagus Santoso', 'Treasury', 2),
(4, 'Dewi Anggraini', 'Compliance', 4),
(5, 'Kevin Tanoto', 'FX Desk', 3),
(6, 'Nadia Halim', 'FX Desk', 2),
(7, 'Rizky Pratama', 'Operations', 2),
(8, 'Sari Kusuma', 'Risk & Policy', 3);

INSERT INTO policy_announcements (id, author_id, announcement_code, published_at) VALUES
(1, 2, 'RATE-HIKE-Q4', '2026-11-18 09:00:00'),
(2, 4, 'FEE-CUT-NOV', '2026-11-19 14:00:00'),
(3, 2, 'LIQUIDITY-CAP', '2026-11-20 11:00:00'),
(4, 8, 'FX-BAND-ADJ', '2026-11-21 16:00:00'),
(5, 4, 'RESERVE-SYNC', '2026-11-22 10:00:00');

INSERT INTO desk_trades (id, employee_id, asset_pair, side, volume_mio_idr, executed_at) VALUES
(1, 1, 'IDR/USD', 'BUY', 120, '2026-11-18 10:15:00'),
(2, 2, 'IDR/USD', 'BUY', 850, '2026-11-18 08:52:00'),
(3, 3, 'IDR/SGD', 'SELL', 95, '2026-11-18 11:20:00'),
(4, 5, 'IDR/USD', 'BUY', 140, '2026-11-19 11:30:00'),
(5, 2, 'IDR/SGD', 'BUY', 920, '2026-11-19 13:51:00'),
(6, 6, 'IDR/USD', 'SELL', 110, '2026-11-19 15:10:00'),
(7, 1, 'IDR/SGD', 'BUY', 130, '2026-11-20 09:40:00'),
(8, 2, 'IDR/USD', 'SELL', 1100, '2026-11-20 10:54:00'),
(9, 5, 'IDR/SGD', 'BUY', 155, '2026-11-20 12:30:00'),
(10, 7, 'IDR/USD', 'BUY', 80, '2026-11-21 14:20:00'),
(11, 2, 'IDR/USD', 'BUY', 980, '2026-11-21 15:50:00'),
(12, 8, 'IDR/SGD', 'SELL', 125, '2026-11-21 17:05:00'),
(13, 3, 'IDR/USD', 'BUY', 105, '2026-11-22 08:30:00'),
(14, 6, 'IDR/SGD', 'BUY', 115, '2026-11-22 11:45:00'),
(15, 1, 'IDR/USD', 'SELL', 160, '2026-11-22 13:15:00'),
(16, 5, 'IDR/USD', 'BUY', 145, '2026-11-22 14:40:00');
SQL,
                'schema_preview_json' => [
                    [
                        'table' => 'employees',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'name', 'type' => 'VARCHAR(100)'],
                            ['name' => 'department', 'type' => 'VARCHAR(50)'],
                            ['name' => 'clearance_tier', 'type' => 'INT'],
                        ],
                    ],
                    [
                        'table' => 'policy_announcements',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'author_id', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'announcement_code', 'type' => 'VARCHAR(30)'],
                            ['name' => 'published_at', 'type' => 'TIMESTAMP'],
                        ],
                    ],
                    [
                        'table' => 'desk_trades',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'employee_id', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'asset_pair', 'type' => 'VARCHAR(20)'],
                            ['name' => 'side', 'type' => 'VARCHAR(10)'],
                            ['name' => 'volume_mio_idr', 'type' => 'INT'],
                            ['name' => 'executed_at', 'type' => 'TIMESTAMP'],
                        ],
                    ],
                ],
            ]
        );
    }

    private function seedReferralBotnetMystery(): void
    {
        Dataset::query()->updateOrCreate(
            ['slug' => 'referral_botnet_mystery'],
            [
                'name' => 'Operation Shadow Referral Botnet (Original Synthetic)',
                'license_type' => LicenseType::OriginalSynthetic,
                'source_url' => null,
                'attribution_text' => 'Original synthetic data science & funnel forensics mystery dataset created for KyuelKuest.',
                'setup_sql' => <<<'SQL'
CREATE TABLE users (
    id INT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    city VARCHAR(60) NOT NULL,
    segment VARCHAR(30) NOT NULL,
    joined_date DATE NOT NULL
);

CREATE TABLE referral_signups (
    id INT PRIMARY KEY,
    affiliate_id INT NOT NULL REFERENCES users(id),
    referred_handle VARCHAR(40) NOT NULL,
    signup_ip_prefix VARCHAR(20) NOT NULL,
    funnel_stage VARCHAR(30) NOT NULL,
    seconds_to_convert INT NOT NULL
);

CREATE TABLE affiliate_payouts (
    id INT PRIMARY KEY,
    affiliate_id INT NOT NULL REFERENCES users(id),
    batch_month VARCHAR(10) NOT NULL,
    payout_idr INT NOT NULL,
    audit_flag VARCHAR(20) NOT NULL
);

INSERT INTO users (id, full_name, city, segment, joined_date) VALUES
(1, 'Alya Kusuma', 'Jakarta', 'Creator', '2026-04-10'),
(2, 'Bima Pratama', 'Bandung', 'Creator', '2026-05-12'),
(3, 'Citra Lestari', 'Surabaya', 'Campus-Lead', '2026-06-01'),
(4, 'Galih Prakoso', 'Jakarta', 'Growth-Partner', '2026-10-15'),
(5, 'Hana Putri', 'Yogyakarta', 'Campus-Lead', '2026-07-18'),
(6, 'Dika Nugroho', 'Medan', 'Creator', '2026-08-22'),
(7, 'Rina Wijaya', 'Bandung', 'Creator', '2026-09-03'),
(8, 'Eko Prasetyo', 'Jakarta', 'Growth-Partner', '2026-06-28');

INSERT INTO referral_signups (id, affiliate_id, referred_handle, signup_ip_prefix, funnel_stage, seconds_to_convert) VALUES
(1, 1, 'usr_maya88', '103.28.14', 'retained_30d', 1420),
(2, 1, 'usr_budi19', '114.79.22', 'retained_30d', 1890),
(3, 2, 'usr_sari04', '182.1.44', 'paid', 960),
(4, 2, 'usr_andi71', '36.71.10', 'retained_30d', 1540),
(5, 3, 'usr_dina23', '103.45.90', 'retained_30d', 1210),
(6, 4, 'bot_x901', '198.51.100', 'paid_churned', 3),
(7, 4, 'bot_x902', '198.51.100', 'paid_churned', 2),
(8, 4, 'bot_x903', '198.51.100', 'paid_churned', 4),
(9, 4, 'bot_x904', '198.51.100', 'paid_churned', 2),
(10, 4, 'bot_x905', '198.51.100', 'paid_churned', 3),
(11, 4, 'bot_x906', '198.51.100', 'paid_churned', 3),
(12, 4, 'bot_x907', '198.51.100', 'paid_churned', 2),
(13, 4, 'bot_x908', '198.51.100', 'paid_churned', 4),
(14, 5, 'usr_rafi55', '118.96.12', 'retained_30d', 1650),
(15, 6, 'usr_tari66', '180.244.8', 'paid', 1120),
(16, 7, 'usr_fajar9', '36.82.55', 'retained_30d', 1380),
(17, 8, 'usr_nova12', '103.10.66', 'retained_30d', 1750),
(18, 8, 'usr_reza31', '114.122.9', 'paid', 1290),
(19, 1, 'usr_lina42', '103.28.19', 'paid', 980),
(20, 3, 'usr_yoga07', '110.137.4', 'paid', 1100);

INSERT INTO affiliate_payouts (id, affiliate_id, batch_month, payout_idr, audit_flag) VALUES
(1, 1, '2026-11', 450000, 'clean'),
(2, 2, '2026-11', 300000, 'clean'),
(3, 3, '2026-11', 300000, 'clean'),
(4, 4, '2026-11', 2400000, 'anomaly'),
(5, 4, '2026-10', 1800000, 'anomaly'),
(6, 5, '2026-11', 150000, 'clean'),
(7, 6, '2026-11', 150000, 'clean'),
(8, 7, '2026-11', 150000, 'clean'),
(9, 8, '2026-11', 300000, 'clean'),
(10, 1, '2026-10', 300000, 'clean'),
(11, 2, '2026-10', 150000, 'clean'),
(12, 8, '2026-10', 150000, 'clean');
SQL,
                'schema_preview_json' => [
                    [
                        'table' => 'users',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'full_name', 'type' => 'VARCHAR(100)'],
                            ['name' => 'city', 'type' => 'VARCHAR(60)'],
                            ['name' => 'segment', 'type' => 'VARCHAR(30)'],
                            ['name' => 'joined_date', 'type' => 'DATE'],
                        ],
                    ],
                    [
                        'table' => 'referral_signups',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'affiliate_id', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'referred_handle', 'type' => 'VARCHAR(40)'],
                            ['name' => 'signup_ip_prefix', 'type' => 'VARCHAR(20)'],
                            ['name' => 'funnel_stage', 'type' => 'VARCHAR(30)'],
                            ['name' => 'seconds_to_convert', 'type' => 'INT'],
                        ],
                    ],
                    [
                        'table' => 'affiliate_payouts',
                        'columns' => [
                            ['name' => 'id', 'type' => 'INT', 'key' => 'PK'],
                            ['name' => 'affiliate_id', 'type' => 'INT', 'key' => 'FK'],
                            ['name' => 'batch_month', 'type' => 'VARCHAR(10)'],
                            ['name' => 'payout_idr', 'type' => 'INT'],
                            ['name' => 'audit_flag', 'type' => 'VARCHAR(20)'],
                        ],
                    ],
                ],
            ]
        );
    }
}
