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
        $dataset = Dataset::query()->where('slug', 'coffee_fund_mystery')->firstOrFail();

        $case = GameCase::query()->updateOrCreate(
            ['slug' => 'missing-campus-coffee-fund'],
            [
                'level_id' => $level2?->id,
                'dataset_id' => $dataset->id,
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

        $steps = [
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

        foreach ($steps as $step) {
            GameStep::query()->updateOrCreate(
                ['game_case_id' => $case->id, 'step_order' => $step['step_order']],
                $step
            );
        }
    }
}
