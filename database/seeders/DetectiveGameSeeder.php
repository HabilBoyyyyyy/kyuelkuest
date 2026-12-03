<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\GameType;
use App\Models\Dataset;
use App\Models\GameCase;
use App\Models\GameStep;
use App\Models\Level;
use Illuminate\Database\Seeder;

class DetectiveGameSeeder extends Seeder
{
    public function run(): void
    {
        $level2 = Level::query()->where('slug', 'basic-sql')->first();
        $level3 = Level::query()->where('slug', 'intermediate-sql')->first();

        $coffeeDataset = Dataset::query()->where('slug', 'coffee_fund_mystery')->firstOrFail();
        $warehouseDataset = Dataset::query()->where('slug', 'warehouse_heist_mystery')->first();

        // Case #01: Basic SQL (WHERE, comparison operators)
        $case1 = GameCase::query()->updateOrCreate(
            ['slug' => 'missing-campus-coffee-fund'],
            [
                'level_id' => $level2?->id,
                'dataset_id' => $coffeeDataset->id,
                'game_type' => GameType::Detective,
                'title' => [
                    'en' => 'Case #01: The Missing Campus Coffee Fund',
                    'id' => 'Kasus #01: Dana Kopi Kampus yang Hilang',
                ],
                'story_intro' => [
                    'en' => 'Rp 350,000 vanished from the Coding Club coffee fund on November 20! Use SQL to inspect keycard holders, late-night room logs, and the club ledger to identify the culprit.',
                    'id' => 'Rp 350.000 raib dari kas kopi Coding Club pada 20 November! Gunakan SQL untuk memeriksa pemegang kartu akses, log ruangan malam hari, dan buku kas untuk menemukan pelakunya.',
                ],
                'time_limit_seconds' => null,
                'xp_reward' => 150,
                'is_published' => true,
            ]
        );

        $case1Steps = [
            [
                'step_order' => 1,
                'narrative' => [
                    'en' => 'First, narrow down our suspects. Only members with a physical keycard could enter the locked Storage Room or Cashier Desk.',
                    'id' => 'Pertama, persempit daftar tersangka. Hanya anggota yang punya kartu akses yang bisa masuk ke Storage Room atau Cashier Desk.',
                ],
                'prompt' => [
                    'en' => 'Select `id`, `name`, and `role` from `club_members` where `has_keycard` is `TRUE`.',
                    'id' => 'Pilih `id`, `name`, dan `role` dari `club_members` yang `has_keycard`-nya `TRUE`.',
                ],
                'reference_solution_sql' => 'SELECT id, name, role FROM club_members WHERE has_keycard = TRUE;',
                'order_sensitive' => false,
                'expected_answer_text' => null,
                'hints_json' => [
                    'en' => ['Query the `club_members` table.', 'Filter with `WHERE has_keycard = TRUE`.'],
                    'id' => ['Ambil dari tabel `club_members`.', 'Saring dengan `WHERE has_keycard = TRUE`.'],
                ],
            ],
            [
                'step_order' => 2,
                'narrative' => [
                    'en' => 'The cash box went missing after 20:00 (8 PM) on November 20. Check who accessed any room late that evening.',
                    'id' => 'Kotak kas hilang setelah pukul 20:00 pada 20 November. Cek siapa saja yang masuk ruangan malam itu.',
                ],
                'prompt' => [
                    'en' => 'Select `member_id`, `room_name`, and `entered_at` from `room_access_logs` where `entered_at` is greater than `\'2026-11-20 20:00\'`.',
                    'id' => 'Pilih `member_id`, `room_name`, dan `entered_at` dari `room_access_logs` dengan `entered_at` lebih besar dari `\'2026-11-20 20:00\'`.',
                ],
                'reference_solution_sql' => "SELECT member_id, room_name, entered_at FROM room_access_logs WHERE entered_at > '2026-11-20 20:00';",
                'order_sensitive' => false,
                'expected_answer_text' => null,
                'hints_json' => [
                    'en' => ['Use `room_access_logs`.', "Compare `entered_at > '2026-11-20 20:00'`."],
                    'id' => ['Gunakan tabel `room_access_logs`.', "Bandingkan `entered_at > '2026-11-20 20:00'`."],
                ],
            ],
            [
                'step_order' => 3,
                'narrative' => [
                    'en' => 'Member ID 5 entered both the Storage Room and the Cashier Desk after 21:45! Now inspect `fund_ledger` for any suspicious withdrawals.',
                    'id' => 'Anggota dengan ID 5 masuk Storage Room dan Cashier Desk lewat pukul 21:45! Sekarang cek `fund_ledger` untuk penarikan mencurigakan.',
                ],
                'prompt' => [
                    'en' => "Select `recorded_by`, `amount_idr`, and `note` from `fund_ledger` where `entry_type` is `'withdrawal'`.",
                    'id' => "Pilih `recorded_by`, `amount_idr`, dan `note` dari `fund_ledger` yang `entry_type`-nya `'withdrawal'`.",
                ],
                'reference_solution_sql' => "SELECT recorded_by, amount_idr, note FROM fund_ledger WHERE entry_type = 'withdrawal';",
                'order_sensitive' => false,
                'expected_answer_text' => null,
                'hints_json' => [
                    'en' => ['Check the `fund_ledger` table.', "Use `WHERE entry_type = 'withdrawal'`."],
                    'id' => ['Cek tabel `fund_ledger`.', "Gunakan `WHERE entry_type = 'withdrawal'`."],
                ],
            ],
            [
                'step_order' => 4,
                'narrative' => [
                    'en' => 'All clues point to `member_id = 5`! Look up their full name and submit your final verdict.',
                    'id' => 'Semua petunjuk mengarah ke `member_id = 5`! Cari nama lengkapnya dan kirimkan kesimpulan akhirmu.',
                ],
                'prompt' => [
                    'en' => 'Select the `name` of the culprit (`id = 5`) from `club_members` and enter their full name below.',
                    'id' => 'Pilih `name` pelaku (`id = 5`) dari `club_members` lalu masukkan nama lengkapnya di bawah.',
                ],
                'reference_solution_sql' => 'SELECT name FROM club_members WHERE id = 5;',
                'order_sensitive' => false,
                'expected_answer_text' => 'Kevin Halim',
                'hints_json' => [
                    'en' => ['Run `SELECT name FROM club_members WHERE id = 5;`.'],
                    'id' => ['Jalankan `SELECT name FROM club_members WHERE id = 5;`.'],
                ],
            ],
        ];

        foreach ($case1Steps as $step) {
            GameStep::query()->updateOrCreate(
                ['game_case_id' => $case1->id, 'step_order' => $step['step_order']],
                $step
            );
        }

        // Case #02: Intermediate SQL (INNER JOIN, GROUP BY, HAVING)
        if ($warehouseDataset) {
            $case2 = GameCase::query()->updateOrCreate(
                ['slug' => 'midnight-warehouse-heist'],
                [
                    'level_id' => $level3?->id,
                    'dataset_id' => $warehouseDataset->id,
                    'game_type' => GameType::Detective,
                    'title' => [
                        'en' => 'Case #02: The Midnight Warehouse Heist',
                        'id' => 'Kasus #02: Pencurian Gudang Tengah Malam',
                    ],
                    'story_intro' => [
                        'en' => 'Over 200 high-value hardware units vanished from Vault B after 22:00 on November 25! Combine `employees`, `badge_swipes`, and `shipments` using `JOIN`, `GROUP BY`, and `HAVING` to expose the inside accomplice.',
                        'id' => 'Lebih dari 200 unit perangkat keras hilang dari Vault B setelah pukul 22:00 pada 25 November! Gabungkan `employees`, `badge_swipes`, dan `shipments` memakai `JOIN`, `GROUP BY`, dan `HAVING` untuk membongkar pelaku dalam.',
                    ],
                    'time_limit_seconds' => null,
                    'xp_reward' => 200,
                    'is_published' => true,
                ]
            );

            $case2Steps = [
                [
                    'step_order' => 1,
                    'narrative' => [
                        'en' => 'Start by joining `badge_swipes` with `employees` to see who swiped into `Vault B` after `2026-11-25 22:00:00`.',
                        'id' => 'Mulai dengan menggabungkan `badge_swipes` dan `employees` untuk melihat siapa yang masuk ke `Vault B` setelah `2026-11-25 22:00:00`.',
                    ],
                    'prompt' => [
                        'en' => "Join `employees` (`e`) and `badge_swipes` (`b`) to select `e.name`, `e.department`, and `b.swiped_at` where `b.zone = 'Vault B'` and `b.swiped_at > '2026-11-25 22:00:00'`.",
                        'id' => "Gabungkan `employees` (`e`) dan `badge_swipes` (`b`) untuk memilih `e.name`, `e.department`, dan `b.swiped_at` dengan `b.zone = 'Vault B'` dan `b.swiped_at > '2026-11-25 22:00:00'`.",
                    ],
                    'reference_solution_sql' => "SELECT e.name, e.department, b.swiped_at FROM employees e INNER JOIN badge_swipes b ON b.employee_id = e.id WHERE b.zone = 'Vault B' AND b.swiped_at > '2026-11-25 22:00:00';",
                    'order_sensitive' => false,
                    'expected_answer_text' => null,
                    'hints_json' => [
                        'en' => ['Join on `b.employee_id = e.id`.', "Filter `b.zone = 'Vault B' AND b.swiped_at > '2026-11-25 22:00:00'`."],
                        'id' => ['Gabungkan dengan `b.employee_id = e.id`.', "Saring `b.zone = 'Vault B' AND b.swiped_at > '2026-11-25 22:00:00'`."],
                    ],
                ],
                [
                    'step_order' => 2,
                    'narrative' => [
                        'en' => 'Two employees entered Vault B late at night. Count late-night swipes per employee across all zones to spot abnormal activity.',
                        'id' => 'Dua karyawan masuk ke Vault B larut malam. Hitung jumlah swipe malam hari per karyawan di semua zona untuk melihat aktivitas janggal.',
                    ],
                    'prompt' => [
                        'en' => "Select `e.name` and `COUNT(*) AS swipe_count` by joining `employees` and `badge_swipes` for swipes after `'2026-11-25 22:00:00'`, grouped by `e.name`, keeping only employees with `COUNT(*) >= 2`.",
                        'id' => "Pilih `e.name` dan `COUNT(*) AS swipe_count` dengan menggabungkan `employees` dan `badge_swipes` untuk swipe setelah `'2026-11-25 22:00:00'`, kelompokkan per `e.name`, dan saring hanya yang `COUNT(*) >= 2`.",
                    ],
                    'reference_solution_sql' => "SELECT e.name, COUNT(*) AS swipe_count FROM employees e INNER JOIN badge_swipes b ON b.employee_id = e.id WHERE b.swiped_at > '2026-11-25 22:00:00' GROUP BY e.name HAVING COUNT(*) >= 2;",
                    'order_sensitive' => false,
                    'expected_answer_text' => null,
                    'hints_json' => [
                        'en' => ['Use `WHERE b.swiped_at > ...` before `GROUP BY e.name`.', 'Use `HAVING COUNT(*) >= 2` after `GROUP BY`.'],
                        'id' => ['Gunakan `WHERE b.swiped_at > ...` sebelum `GROUP BY e.name`.', 'Gunakan `HAVING COUNT(*) >= 2` setelah `GROUP BY`.'],
                    ],
                ],
                [
                    'step_order' => 3,
                    'narrative' => [
                        'en' => 'One person swiped 3 times between Vault B and the Loading Bay! Now check `shipments` to see total `item_count` approved by each employee to `Unlisted Port`.',
                        'id' => 'Satu orang melakukan swipe 3 kali antara Vault B dan Loading Bay! Sekarang cek `shipments` untuk melihat total `item_count` yang disetujui ke `Unlisted Port`.',
                    ],
                    'prompt' => [
                        'en' => "Join `employees` (`e`) and `shipments` (`s`) on `s.approved_by = e.id` where `s.destination = 'Unlisted Port'`, selecting `e.name` and `SUM(s.item_count) AS total_items` grouped by `e.name`.",
                        'id' => "Gabungkan `employees` (`e`) dan `shipments` (`s`) pada `s.approved_by = e.id` untuk `s.destination = 'Unlisted Port'`, pilih `e.name` dan `SUM(s.item_count) AS total_items` dikelompokkan per `e.name`.",
                    ],
                    'reference_solution_sql' => "SELECT e.name, SUM(s.item_count) AS total_items FROM employees e INNER JOIN shipments s ON s.approved_by = e.id WHERE s.destination = 'Unlisted Port' GROUP BY e.name;",
                    'order_sensitive' => false,
                    'expected_answer_text' => null,
                    'hints_json' => [
                        'en' => ['Join `shipments s` on `s.approved_by = e.id`.', "Filter `s.destination = 'Unlisted Port'` and sum `s.item_count`."],
                        'id' => ['Gabungkan `shipments s` dengan `s.approved_by = e.id`.', "Saring `s.destination = 'Unlisted Port'` lalu jumlahkan `s.item_count`."],
                    ],
                ],
                [
                    'step_order' => 4,
                    'narrative' => [
                        'en' => 'Verify the culprit’s department and clearance level, then submit their full name to close the investigation.',
                        'id' => 'Verifikasi departemen dan level akses pelaku, lalu kirimkan nama lengkapnya untuk menutup penyelidikan.',
                    ],
                    'prompt' => [
                        'en' => "Select `name`, `department`, and `clearance_level` from `employees` where `id = 5`, and enter the culprit's full name below.",
                        'id' => 'Pilih `name`, `department`, dan `clearance_level` dari `employees` dengan `id = 5`, lalu masukkan nama lengkap pelaku di bawah.',
                    ],
                    'reference_solution_sql' => 'SELECT name, department, clearance_level FROM employees WHERE id = 5;',
                    'order_sensitive' => false,
                    'expected_answer_text' => 'Bramantyo Adi',
                    'hints_json' => [
                        'en' => ['Run `SELECT name, department, clearance_level FROM employees WHERE id = 5;`.'],
                        'id' => ['Jalankan `SELECT name, department, clearance_level FROM employees WHERE id = 5;`.'],
                    ],
                ],
            ];

            foreach ($case2Steps as $step) {
                GameStep::query()->updateOrCreate(
                    ['game_case_id' => $case2->id, 'step_order' => $step['step_order']],
                    $step
                );
            }
        }
    }
}
