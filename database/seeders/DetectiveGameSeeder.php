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
        $levels = Level::query()->get()->keyBy('slug');
        $datasets = Dataset::query()->get()->keyBy('slug');

        foreach ($this->caseBlueprints() as $blueprint) {
            $level = $levels->get($blueprint['level_slug']) ?? $this->resolveOrCreateLevel($blueprint['level_slug']);
            $levels->put($blueprint['level_slug'], $level);
            $dataset = $datasets->get($blueprint['dataset_slug']);

            if ($dataset === null) {
                continue;
            }

            $case = GameCase::query()->updateOrCreate(
                ['slug' => $blueprint['slug']],
                [
                    'level_id' => $level->id,
                    'dataset_id' => $dataset->id,
                    'game_type' => GameType::Detective,
                    'title' => $blueprint['title'],
                    'story_intro' => $blueprint['story_intro'],
                    'time_limit_seconds' => $blueprint['time_limit_seconds'],
                    'xp_reward' => $blueprint['xp_reward'],
                    'is_published' => true,
                ]
            );

            $stepOrders = [];

            foreach ($blueprint['steps'] as $index => $stepData) {
                $stepOrder = $index + 1;
                $stepOrders[] = $stepOrder;

                GameStep::query()->updateOrCreate(
                    [
                        'game_case_id' => $case->id,
                        'step_order' => $stepOrder,
                    ],
                    [
                        'narrative' => $stepData['narrative'],
                        'prompt' => $stepData['prompt'],
                        'reference_solution_sql' => $stepData['reference_solution_sql'],
                        'verify_query_sql' => null,
                        'order_sensitive' => $stepData['order_sensitive'],
                        'expected_answer_text' => $stepData['expected_answer_text'],
                        'hints_json' => $stepData['hints_json'],
                    ]
                );
            }

            GameStep::query()
                ->where('game_case_id', $case->id)
                ->whereNotIn('step_order', $stepOrders)
                ->delete();
        }
    }

    private function resolveOrCreateLevel(string $slug): Level
    {
        $catalog = [
            'database-fundamentals' => ['order_index' => 1, 'title' => ['en' => 'Database Fundamentals', 'id' => 'Dasar-Dasar Basis Data']],
            'basic-sql' => ['order_index' => 2, 'title' => ['en' => 'Basic SQL Querying', 'id' => 'Dasar Kueri SQL']],
            'aggregation-and-grouping' => ['order_index' => 3, 'title' => ['en' => 'Data Aggregation & Summarization', 'id' => 'Agregasi & Ringkasan Data']],
            'joins-sets-and-dml' => ['order_index' => 4, 'title' => ['en' => 'Relational Joins, Set Operations & Safe DML', 'id' => 'Join Relasional, Operasi Himpunan & DML Aman']],
            'subqueries-ctes-and-design' => ['order_index' => 5, 'title' => ['en' => 'Subqueries, CTEs & Database Architecture', 'id' => 'Subquery, CTE & Arsitektur Basis Data']],
            'window-functions-mastery' => ['order_index' => 6, 'title' => ['en' => 'Analytical Window Functions', 'id' => 'Window Function Analitik']],
            'data-analyst-ds-track' => ['order_index' => 7, 'title' => ['en' => 'Data Analyst & Data Science Track', 'id' => 'Jalur Data Analyst & Data Science']],
        ];

        $meta = $catalog[$slug] ?? ['order_index' => 99, 'title' => ['en' => ucwords(str_replace('-', ' ', $slug)), 'id' => ucwords(str_replace('-', ' ', $slug))]];

        return Level::query()->firstOrCreate(
            ['slug' => $slug],
            [
                'order_index' => $meta['order_index'],
                'title' => $meta['title'],
                'description' => $meta['title'],
                'is_published' => true,
            ]
        );
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function caseBlueprints(): array
    {
        return [
            $this->case01MissingCampusCoffeeFund(),
            $this->case02MidnightWarehouseHeist(),
            $this->case03RiggedCreatorGiveaway(),
            $this->case04GhostClinicPrescriptions(),
            $this->case05InsiderFlashCrash(),
            $this->case06ShadowBotnetFunnel(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function case01MissingCampusCoffeeFund(): array
    {
        return [
            'slug' => 'missing-campus-coffee-fund',
            'level_slug' => 'basic-sql',
            'dataset_slug' => 'coffee_fund_mystery',
            'title' => [
                'en' => 'Case #01: The Missing Campus Coffee Fund',
                'id' => 'Kasus #01: Misteri Hilangnya Kas Kopi Kampus',
            ],
            'story_intro' => [
                'en' => 'Rp 350,000 vanished from the Campus Coffee Club cashbox after closing on November 20! Three tables hold the truth: `club_members`, `room_access_logs`, and `fund_ledger`. Use SQL filtering and joins across 4 chapters to pinpoint the culprit.',
                'id' => 'Rp 350.000 lenyap dari kotak kas Klub Kopi Kampus setelah jam tutup 20 November! Tiga tabel menyimpan jejaknya: `club_members`, `room_access_logs`, dan `fund_ledger`. Gunakan filter SQL dan join dalam 4 bab untuk menangkap pelakunya.',
            ],
            'time_limit_seconds' => 600,
            'xp_reward' => 150,
            'steps' => [
                [
                    'narrative' => [
                        'en' => 'Chapter 1 — Check the Keyholders: Only members issued a physical keycard can enter locked rooms after evening events.',
                        'id' => 'Bab 1 — Cek Pemegang Kartu Akses: Hanya anggota yang memegang keycard fisik yang bisa masuk ruangan terkunci pada malam hari.',
                    ],
                    'prompt' => [
                        'en' => 'Query `club_members` for `id`, `name`, and `role` where `has_keycard = TRUE`, ordered by `id ASC`.',
                        'id' => 'Tampilkan `id`, `name`, dan `role` dari `club_members` yang `has_keycard = TRUE`, urutkan `id ASC`.',
                    ],
                    'reference_solution_sql' => 'SELECT id, name, role FROM club_members WHERE has_keycard = TRUE ORDER BY id ASC;',
                    'order_sensitive' => true,
                    'expected_answer_text' => null,
                    'hints_json' => [
                        'en' => ['Filter `WHERE has_keycard = TRUE`.', 'Select `id, name, role` and add `ORDER BY id ASC`.'],
                        'id' => ['Saring memakai `WHERE has_keycard = TRUE`.', 'Pilih `id, name, role` lalu tambahkan `ORDER BY id ASC`.'],
                    ],
                ],
                [
                    'narrative' => [
                        'en' => 'Chapter 2 — Late-Night Room Entry: The barista locked the booth at 20:00, yet someone returned to the `Cashier Desk` during the `21:` hour.',
                        'id' => 'Bab 2 — Akses Larut Malam: Barista mengunci stan pukul 20:00, namun seseorang kembali ke `Cashier Desk` pada rentang jam `21:`.',
                    ],
                    'prompt' => [
                        'en' => "Filter `room_access_logs` for `member_id`, `room_name`, and `entered_at` where `entered_at LIKE '2026-11-20 21:%'`, ordered by `entered_at ASC`.",
                        'id' => "Saring `room_access_logs` untuk `member_id`, `room_name`, dan `entered_at` yang `entered_at LIKE '2026-11-20 21:%'`, urutkan `entered_at ASC`.",
                    ],
                    'reference_solution_sql' => "SELECT member_id, room_name, entered_at FROM room_access_logs WHERE entered_at LIKE '2026-11-20 21:%' ORDER BY entered_at ASC;",
                    'order_sensitive' => true,
                    'expected_answer_text' => null,
                    'hints_json' => [
                        'en' => ["Use `LIKE '2026-11-20 21:%'` on `entered_at`.", 'Order rows chronologically by `entered_at ASC`.'],
                        'id' => ["Gunakan `LIKE '2026-11-20 21:%'` pada `entered_at`.", 'Urutkan secara kronologis `entered_at ASC`.'],
                    ],
                ],
                [
                    'narrative' => [
                        'en' => 'Chapter 3 — Audit the Cash Ledger: Normal expenses never exceed Rp 120,000, but an unapproved `withdrawal` slipped onto the books.',
                        'id' => 'Bab 3 — Audit Buku Kas: Pengeluaran normal tidak pernah melewati Rp 120.000, tetapi satu `withdrawal` mencurigakan tercatat.',
                    ],
                    'prompt' => [
                        'en' => "Find suspicious entries in `fund_ledger` (`id`, `recorded_by`, `entry_type`, `amount_idr`, `note`) where `entry_type = 'withdrawal'` AND `amount_idr >= 300000`.",
                        'id' => "Cari catatan mencurigakan di `fund_ledger` (`id`, `recorded_by`, `entry_type`, `amount_idr`, `note`) di mana `entry_type = 'withdrawal'` DAN `amount_idr >= 300000`.",
                    ],
                    'reference_solution_sql' => "SELECT id, recorded_by, entry_type, amount_idr, note FROM fund_ledger WHERE entry_type = 'withdrawal' AND amount_idr >= 300000 ORDER BY id ASC;",
                    'order_sensitive' => true,
                    'expected_answer_text' => null,
                    'hints_json' => [
                        'en' => ["Combine `entry_type = 'withdrawal'` and `amount_idr >= 300000` with `AND`."],
                        'id' => ["Gabungkan `entry_type = 'withdrawal'` dan `amount_idr >= 300000` memakai `AND`."],
                    ],
                ],
                [
                    'narrative' => [
                        'en' => 'Chapter 4 — Expose the Culprit: Cross-reference `club_members` with the flagged `withdrawal` record and reveal the person behind the missing funds.',
                        'id' => 'Bab 4 — Ungkap Pelakunya: Silangkan data `club_members` dengan catatan `withdrawal` mencurigakan tersebut untuk membuka identitas pelaku.',
                    ],
                    'prompt' => [
                        'en' => "Join `club_members cm` with `fund_ledger fl ON fl.recorded_by = cm.id` where `cm.has_keycard = TRUE`, `fl.entry_type = 'withdrawal'`, and `fl.amount_idr >= 300000` to reveal `cm.id`, `cm.name`, `cm.role`, `fl.amount_idr`, and `fl.note`. Then submit the suspect's full name as your verdict.",
                        'id' => "Gabungkan `club_members cm` dengan `fund_ledger fl ON fl.recorded_by = cm.id` di mana `cm.has_keycard = TRUE`, `fl.entry_type = 'withdrawal'`, dan `fl.amount_idr >= 300000` untuk menampilkan `cm.id`, `cm.name`, `cm.role`, `fl.amount_idr`, dan `fl.note`. Lalu kirimkan nama lengkap pelaku sebagai putusan akhir.",
                    ],
                    'reference_solution_sql' => "SELECT cm.id, cm.name, cm.role, fl.amount_idr, fl.note FROM club_members cm INNER JOIN fund_ledger fl ON fl.recorded_by = cm.id WHERE cm.has_keycard = TRUE AND fl.entry_type = 'withdrawal' AND fl.amount_idr >= 300000 ORDER BY cm.id ASC;",
                    'order_sensitive' => false,
                    'expected_answer_text' => 'Kevin Halim',
                    'hints_json' => [
                        'en' => ['Join `club_members cm` with `fund_ledger fl ON fl.recorded_by = cm.id`.', 'Check the single returned `name` column and type it into the Final Culprit box.'],
                        'id' => ['Gabungkan `club_members cm` dengan `fund_ledger fl ON fl.recorded_by = cm.id`.', 'Baca nama pada kolom `name` yang keluar lalu masukkan ke kotak Tersangka Akhir.'],
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function case02MidnightWarehouseHeist(): array
    {
        return [
            'slug' => 'midnight-warehouse-heist',
            'level_slug' => 'joins-sets-and-dml',
            'dataset_slug' => 'warehouse_heist_mystery',
            'title' => [
                'en' => 'Case #02: The Midnight Warehouse Heist',
                'id' => 'Kasus #02: Pencurian Gudang Tengah Malam',
            ],
            'story_intro' => [
                'en' => 'Over 200 electronics crates disappeared from Vault B late on November 25 while most shifts had already clocked out. Trace `employees`, `badge_swipes`, and `shipments` using relational JOINs and GROUP BY aggregation.',
                'id' => 'Lebih dari 200 peti elektronik raib dari Vault B pada larut malam 25 November ketika mayoritas staf sudah pulang. Lacak `employees`, `badge_swipes`, dan `shipments` memakai JOIN relasional dan agregasi GROUP BY.',
            ],
            'time_limit_seconds' => 900,
            'xp_reward' => 220,
            'steps' => [
                [
                    'narrative' => [
                        'en' => 'Chapter 1 — High-Clearance Roster: Vault B doors and midnight manifests require `clearance_level >= 4`. Who holds top clearance?',
                        'id' => 'Bab 1 — Daftar Akses Tingkat Tinggi: Pintu Vault B dan manifes tengah malam menuntut `clearance_level >= 4`. Siapa saja pemegangnya?',
                    ],
                    'prompt' => [
                        'en' => 'Select `id`, `name`, `department`, and `clearance_level` from `employees` where `clearance_level >= 4`, ordered by `id ASC`.',
                        'id' => 'Pilih `id`, `name`, `department`, dan `clearance_level` dari `employees` dengan `clearance_level >= 4`, urutkan `id ASC`.',
                    ],
                    'reference_solution_sql' => 'SELECT id, name, department, clearance_level FROM employees WHERE clearance_level >= 4 ORDER BY id ASC;',
                    'order_sensitive' => true,
                    'expected_answer_text' => null,
                    'hints_json' => [
                        'en' => ['Filter `WHERE clearance_level >= 4` on `employees`.'],
                        'id' => ['Saring `WHERE clearance_level >= 4` pada tabel `employees`.'],
                    ],
                ],
                [
                    'narrative' => [
                        'en' => 'Chapter 2 — Vault B After 23:00: Security sensors recorded suspicious badge swipes inside `Vault B` starting at `2026-11-25 23:00:00`.',
                        'id' => 'Bab 2 — Akses Vault B Lewat Pukul 23:00: Sensor mencatat ketukan kartu mencurigakan di `Vault B` mulai `2026-11-25 23:00:00`.',
                    ],
                    'prompt' => [
                        'en' => "Query `badge_swipes` for `id`, `employee_id`, `zone`, and `swiped_at` where `zone = 'Vault B'` AND `swiped_at >= '2026-11-25 23:00:00'`, ordered by `swiped_at ASC`.",
                        'id' => "Kueri `badge_swipes` untuk `id`, `employee_id`, `zone`, dan `swiped_at` di mana `zone = 'Vault B'` DAN `swiped_at >= '2026-11-25 23:00:00'`, urutkan `swiped_at ASC`.",
                    ],
                    'reference_solution_sql' => "SELECT id, employee_id, zone, swiped_at FROM badge_swipes WHERE zone = 'Vault B' AND swiped_at >= '2026-11-25 23:00:00' ORDER BY swiped_at ASC;",
                    'order_sensitive' => true,
                    'expected_answer_text' => null,
                    'hints_json' => [
                        'en' => ["Match `zone = 'Vault B'` and `swiped_at >= '2026-11-25 23:00:00'`."],
                        'id' => ["Cocokkan `zone = 'Vault B'` dan `swiped_at >= '2026-11-25 23:00:00'`."],
                    ],
                ],
                [
                    'narrative' => [
                        'en' => 'Chapter 3 — Ghost Cargo Manifests: Inspect `shipments` bound for destinations outside our official hub list (`Unlisted Port`).',
                        'id' => 'Bab 3 — Manifes Kargo Gelap: Periksa `shipments` menuju tujuan di luar daftar hub resmi (`Unlisted Port`).',
                    ],
                    'prompt' => [
                        'en' => "Select `id`, `approved_by`, `destination`, `item_count`, and `dispatched_at` from `shipments` where `destination = 'Unlisted Port'`, ordered by `id ASC`.",
                        'id' => "Pilih `id`, `approved_by`, `destination`, `item_count`, dan `dispatched_at` dari `shipments` dengan `destination = 'Unlisted Port'`, urutkan `id ASC`.",
                    ],
                    'reference_solution_sql' => "SELECT id, approved_by, destination, item_count, dispatched_at FROM shipments WHERE destination = 'Unlisted Port' ORDER BY id ASC;",
                    'order_sensitive' => true,
                    'expected_answer_text' => null,
                    'hints_json' => [
                        'en' => ["Filter `WHERE destination = 'Unlisted Port'`."],
                        'id' => ["Saring `WHERE destination = 'Unlisted Port'`."],
                    ],
                ],
                [
                    'narrative' => [
                        'en' => 'Chapter 4 — Follow the Loading Bay Trail: Compare late-night `badge_swipes` per employee after 23:00.',
                        'id' => 'Bab 4 — Telusuri Jejak Dermaga Muat: Gabungkan pegawai dengan jumlah `badge_swipes` malam mereka setelah pukul 23:00.',
                    ],
                    'prompt' => [
                        'en' => "Join `employees e` with `badge_swipes bs ON bs.employee_id = e.id` where `bs.swiped_at >= '2026-11-25 23:00:00'`, grouping by `e.id, e.name, e.department` to output `e.id`, `e.name`, `e.department`, and `COUNT(bs.id) AS late_swipes`, ordered by `late_swipes DESC`.",
                        'id' => "Gabungkan `employees e` dengan `badge_swipes bs ON bs.employee_id = e.id` untuk `bs.swiped_at >= '2026-11-25 23:00:00'`, kelompokkan `e.id, e.name, e.department` lalu tampilkan `e.id`, `e.name`, `e.department`, dan `COUNT(bs.id) AS late_swipes`, urutkan `late_swipes DESC`.",
                    ],
                    'reference_solution_sql' => "SELECT e.id, e.name, e.department, COUNT(bs.id) AS late_swipes FROM employees e INNER JOIN badge_swipes bs ON bs.employee_id = e.id WHERE bs.swiped_at >= '2026-11-25 23:00:00' GROUP BY e.id, e.name, e.department ORDER BY late_swipes DESC;",
                    'order_sensitive' => true,
                    'expected_answer_text' => null,
                    'hints_json' => [
                        'en' => ['Join `employees` and `badge_swipes` and count swipes after `23:00:00`.'],
                        'id' => ['Gabungkan `employees` dan `badge_swipes` lalu hitung ketukan setelah `23:00:00`.'],
                    ],
                ],
                [
                    'narrative' => [
                        'en' => 'Chapter 5 — Seal the Indictment: Join `employees` to the unauthorized `Unlisted Port` shipments and reveal the mastermind.',
                        'id' => 'Bab 5 — Tetapkan Tersangka: Gabungkan `employees` dengan pengiriman gelap `Unlisted Port` untuk mengungkap dalang pencurian.',
                    ],
                    'prompt' => [
                        'en' => "Join `employees e` with `shipments s ON s.approved_by = e.id` where `s.destination = 'Unlisted Port'` AND `s.dispatched_at >= '2026-11-25 23:00:00'`, grouping by `e.id, e.name, e.department` to return `e.id`, `e.name`, `e.department`, `COUNT(s.id) AS illicit_shipments`, and `SUM(s.item_count) AS stolen_items`. Submit the culprit's full name.",
                        'id' => "Gabungkan `employees e` dengan `shipments s ON s.approved_by = e.id` di mana `s.destination = 'Unlisted Port'` DAN `s.dispatched_at >= '2026-11-25 23:00:00'`, kelompokkan `e.id, e.name, e.department` untuk menampilkan `e.id`, `e.name`, `e.department`, `COUNT(s.id) AS illicit_shipments`, dan `SUM(s.item_count) AS stolen_items`. Kirimkan nama lengkap pelakunya.",
                    ],
                    'reference_solution_sql' => "SELECT e.id, e.name, e.department, COUNT(s.id) AS illicit_shipments, SUM(s.item_count) AS stolen_items FROM employees e INNER JOIN shipments s ON s.approved_by = e.id WHERE s.destination = 'Unlisted Port' AND s.dispatched_at >= '2026-11-25 23:00:00' GROUP BY e.id, e.name, e.department ORDER BY stolen_items DESC;",
                    'order_sensitive' => false,
                    'expected_answer_text' => 'Bramantyo Adi',
                    'hints_json' => [
                        'en' => ['Join `employees e` to `shipments s ON s.approved_by = e.id` and aggregate `SUM(s.item_count)`.'],
                        'id' => ['Gabungkan `employees e` dengan `shipments s ON s.approved_by = e.id` lalu jumlahkan `SUM(s.item_count)`.'],
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function case03RiggedCreatorGiveaway(): array
    {
        return [
            'slug' => 'rigged-creator-giveaway',
            'level_slug' => 'aggregation-and-grouping',
            'dataset_slug' => 'giveaway_fraud_mystery',
            'title' => [
                'en' => 'Case #03: The Rigged Flash-Sale Giveaway',
                'id' => 'Kasus #03: Skandal Undian Flash-Sale Palsu',
            ],
            'story_intro' => [
                'en' => 'A viral Kopi Nusantara flash-sale giveaway ended with one unknown account holding 75 raffle tickets in under five minutes! Investigate `entrants`, `promo_redemptions`, and `raffle_entries` with `GROUP BY`, `HAVING`, and `CASE WHEN`.',
                'id' => 'Undian flash-sale viral Kopi Nusantara berakhir janggal: satu akun misterius mengantongi 75 kupon undian dalam lima menit! Investigasi `entrants`, `promo_redemptions`, dan `raffle_entries` memakai `GROUP BY`, `HAVING`, dan `CASE WHEN`.',
            ],
            'time_limit_seconds' => 900,
            'xp_reward' => 200,
            'steps' => [
                [
                    'narrative' => [
                        'en' => 'Chapter 1 — Inspect Brand-New Accounts: Check entrants created on or after `2026-11-01` right before the raffle closed.',
                        'id' => 'Bab 1 — Periksa Akun Baru Mencurigakan: Cek peserta yang akunnya baru dibuat sejak `2026-11-01` menjelang penutupan undian.',
                    ],
                    'prompt' => [
                        'en' => "Select `id`, `name`, `account_tier`, and `created_date` from `entrants` where `created_date >= '2026-11-01'`, ordered by `id ASC`.",
                        'id' => "Pilih `id`, `name`, `account_tier`, dan `created_date` dari `entrants` dengan `created_date >= '2026-11-01'`, urutkan `id ASC`.",
                    ],
                    'reference_solution_sql' => "SELECT id, name, account_tier, created_date FROM entrants WHERE created_date >= '2026-11-01' ORDER BY id ASC;",
                    'order_sensitive' => true,
                    'expected_answer_text' => null,
                    'hints_json' => [
                        'en' => ["Filter `entrants` by `created_date >= '2026-11-01'`."],
                        'id' => ["Saring `entrants` dengan `created_date >= '2026-11-01'`."],
                    ],
                ],
                [
                    'narrative' => [
                        'en' => 'Chapter 2 — Promo Code Abuse: Normal members redeem 1–2 small vouchers, yet someone burned over Rp 300,000 in discounts.',
                        'id' => 'Bab 2 — Penyalahgunaan Kode Promo: Peserta normal hanya menukar 1–2 kupon kecil, namun ada yang menyedot diskon di atas Rp 300.000.',
                    ],
                    'prompt' => [
                        'en' => 'Group `promo_redemptions` by `entrant_id` to find `entrant_id`, `COUNT(*) AS promo_uses`, and `SUM(discount_idr) AS total_discount_idr` with `HAVING SUM(discount_idr) > 300000`, ordered by `total_discount_idr DESC`.',
                        'id' => 'Kelompokkan `promo_redemptions` per `entrant_id` untuk mencari `entrant_id`, `COUNT(*) AS promo_uses`, dan `SUM(discount_idr) AS total_discount_idr` dengan `HAVING SUM(discount_idr) > 300000`, urutkan `total_discount_idr DESC`.',
                    ],
                    'reference_solution_sql' => 'SELECT entrant_id, COUNT(*) AS promo_uses, SUM(discount_idr) AS total_discount_idr FROM promo_redemptions GROUP BY entrant_id HAVING SUM(discount_idr) > 300000 ORDER BY total_discount_idr DESC;',
                    'order_sensitive' => true,
                    'expected_answer_text' => null,
                    'hints_json' => [
                        'en' => ['Group by `entrant_id` and filter post-aggregation totals using `HAVING SUM(discount_idr) > 300000`.'],
                        'id' => ['Kelompokkan menurut `entrant_id` lalu saring total memakai `HAVING SUM(discount_idr) > 300000`.'],
                    ],
                ],
                [
                    'narrative' => [
                        'en' => 'Chapter 3 — Stuffed Ballot Box: Check `raffle_entries` for entrants whose cumulative `ticket_weight` reaches 20 or higher.',
                        'id' => 'Bab 3 — Penggelembungan Kupon Undian: Periksa `raffle_entries` untuk peserta dengan total `ticket_weight >= 20`.',
                    ],
                    'prompt' => [
                        'en' => 'Aggregate `raffle_entries` per `entrant_id`: select `entrant_id`, `COUNT(*) AS entry_count`, and `SUM(ticket_weight) AS total_weight`, keeping `HAVING SUM(ticket_weight) >= 20`, ordered by `total_weight DESC`.',
                        'id' => 'Agregasi `raffle_entries` per `entrant_id`: pilih `entrant_id`, `COUNT(*) AS entry_count`, dan `SUM(ticket_weight) AS total_weight`, pertahankan `HAVING SUM(ticket_weight) >= 20`, urutkan `total_weight DESC`.',
                    ],
                    'reference_solution_sql' => 'SELECT entrant_id, COUNT(*) AS entry_count, SUM(ticket_weight) AS total_weight FROM raffle_entries GROUP BY entrant_id HAVING SUM(ticket_weight) >= 20 ORDER BY total_weight DESC;',
                    'order_sensitive' => true,
                    'expected_answer_text' => null,
                    'hints_json' => [
                        'en' => ['Use `GROUP BY entrant_id` and `HAVING SUM(ticket_weight) >= 20`.'],
                        'id' => ['Gunakan `GROUP BY entrant_id` dan `HAVING SUM(ticket_weight) >= 20`.'],
                    ],
                ],
                [
                    'narrative' => [
                        'en' => "Chapter 4 — Trace `'VIP-BYPASS'` Codes: Inspect which entrant used the unreleased `'VIP-BYPASS'` promo code.",
                        'id' => "Bab 4 — Lacak Kode `'VIP-BYPASS'`: Temukan siapa yang menukar kode rahasia `'VIP-BYPASS'`.",
                    ],
                    'prompt' => [
                        'en' => "Join `entrants e` with `promo_redemptions pr ON pr.entrant_id = e.id` filtered by `pr.promo_code = 'VIP-BYPASS'`, grouped by `e.id, e.name` to show `e.id`, `e.name`, `COUNT(*) AS bypass_uses`, and `SUM(pr.discount_idr) AS bypass_discount_idr`.",
                        'id' => "Gabungkan `entrants e` dengan `promo_redemptions pr ON pr.entrant_id = e.id` khusus `pr.promo_code = 'VIP-BYPASS'`, kelompokkan `e.id, e.name` untuk menampilkan `e.id`, `e.name`, `COUNT(*) AS bypass_uses`, dan `SUM(pr.discount_idr) AS bypass_discount_idr`.",
                    ],
                    'reference_solution_sql' => "SELECT e.id, e.name, COUNT(*) AS bypass_uses, SUM(pr.discount_idr) AS bypass_discount_idr FROM entrants e INNER JOIN promo_redemptions pr ON pr.entrant_id = e.id WHERE pr.promo_code = 'VIP-BYPASS' GROUP BY e.id, e.name ORDER BY bypass_uses DESC;",
                    'order_sensitive' => false,
                    'expected_answer_text' => null,
                    'hints_json' => [
                        'en' => ["Filter `WHERE pr.promo_code = 'VIP-BYPASS'` after joining `entrants`."],
                        'id' => ["Saring `WHERE pr.promo_code = 'VIP-BYPASS'` setelah menggabungkan `entrants`."],
                    ],
                ],
                [
                    'narrative' => [
                        'en' => 'Chapter 5 — Unmask the Fraudster: Confirm the suspect holding `flagged` manual override tickets with total flagged weight >= 50.',
                        'id' => 'Bab 5 — Ungkap Pelaku Kecurangan: Pastikan identitas pemilik kupon `flagged` dengan bobot >= 50.',
                    ],
                    'prompt' => [
                        'en' => "Join `entrants e` with `raffle_entries re ON re.entrant_id = e.id` where `re.status = 'flagged'`, grouped by `e.id, e.name, e.account_tier` with `HAVING SUM(re.ticket_weight) >= 50` to return `e.id`, `e.name`, `e.account_tier`, and `SUM(re.ticket_weight) AS flagged_weight`. Enter the culprit's full name.",
                        'id' => "Gabungkan `entrants e` dengan `raffle_entries re ON re.entrant_id = e.id` di mana `re.status = 'flagged'`, kelompokkan `e.id, e.name, e.account_tier` dengan `HAVING SUM(re.ticket_weight) >= 50` untuk menampilkan `e.id`, `e.name`, `e.account_tier`, dan `SUM(re.ticket_weight) AS flagged_weight`. Masukkan nama lengkap pelakunya.",
                    ],
                    'reference_solution_sql' => "SELECT e.id, e.name, e.account_tier, SUM(re.ticket_weight) AS flagged_weight FROM entrants e INNER JOIN raffle_entries re ON re.entrant_id = e.id WHERE re.status = 'flagged' GROUP BY e.id, e.name, e.account_tier HAVING SUM(re.ticket_weight) >= 50 ORDER BY flagged_weight DESC;",
                    'order_sensitive' => false,
                    'expected_answer_text' => 'Raka Pradipta',
                    'hints_json' => [
                        'en' => ["Join `entrants e` and `raffle_entries re`, filter `re.status = 'flagged'`, and apply `HAVING SUM(re.ticket_weight) >= 50`."],
                        'id' => ["Gabungkan `entrants e` dengan `raffle_entries re`, saring `re.status = 'flagged'`, dan terapkan `HAVING SUM(re.ticket_weight) >= 50`."],
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function case04GhostClinicPrescriptions(): array
    {
        return [
            'slug' => 'ghost-clinic-prescriptions',
            'level_slug' => 'subqueries-ctes-and-design',
            'dataset_slug' => 'clinic_billing_mystery',
            'title' => [
                'en' => 'Case #04: Ghost Clinic Billing & External Payouts',
                'id' => 'Kasus #04: Klaim Pasien Hantu & Transfer Eksternal Klinik',
            ],
            'story_intro' => [
                'en' => 'External insurance auditors caught over Rp 8 million in claims tied to cancelled visits, missing check-in IDs, and an unapproved bank tag. Audit `employees`, `patient_checkins`, and `insurance_claims` with subqueries and CTEs.',
                'id' => 'Auditor asuransi menemukan lebih dari Rp 8 juta klaim janggal yang terhubung ke kunjungan batal, ID check-in kosong, dan rekening tujuan liar. Audit `employees`, `patient_checkins`, dan `insurance_claims` memakai subquery serta CTE.',
            ],
            'time_limit_seconds' => 1020,
            'xp_reward' => 260,
            'steps' => [
                [
                    'narrative' => [
                        'en' => 'Chapter 1 — Orphan Claims Without Check-Ins: Every genuine insurance claim must link to a `patient_checkins` ID. Find orphan claims where `checkin_id IS NULL`.',
                        'id' => 'Bab 1 — Klaim Yatim Tanpa Check-In: Setiap klaim resmi wajib tertaut ke `patient_checkins`. Temukan klaim yang `checkin_id IS NULL`.',
                    ],
                    'prompt' => [
                        'en' => 'Select `id`, `submitted_by`, `claim_amount_idr`, `payout_bank_tag`, and `submitted_date` from `insurance_claims` where `checkin_id IS NULL`, ordered by `id ASC`.',
                        'id' => 'Pilih `id`, `submitted_by`, `claim_amount_idr`, `payout_bank_tag`, dan `submitted_date` dari `insurance_claims` dengan `checkin_id IS NULL`, urutkan `id ASC`.',
                    ],
                    'reference_solution_sql' => 'SELECT id, submitted_by, claim_amount_idr, payout_bank_tag, submitted_date FROM insurance_claims WHERE checkin_id IS NULL ORDER BY id ASC;',
                    'order_sensitive' => true,
                    'expected_answer_text' => null,
                    'hints_json' => [
                        'en' => ['Check `NULL` values using `WHERE checkin_id IS NULL`.'],
                        'id' => ['Periksa nilai kosong memakai `WHERE checkin_id IS NULL`.'],
                    ],
                ],
                [
                    'narrative' => [
                        'en' => 'Chapter 2 — Claims Billed on Cancelled Visits: Some claims DO carry a `checkin_id`, but the patient visit was marked `'."'cancelled'".'`!',
                        'id' => 'Bab 2 — Klaim atas Kunjungan Batal: Beberapa klaim memiliki `checkin_id`, namun status kunjungannya justru `'."'cancelled'".'`!',
                    ],
                    'prompt' => [
                        'en' => "Join `insurance_claims ic` with `patient_checkins pc ON pc.id = ic.checkin_id` where `pc.visit_status = 'cancelled'`, returning `ic.id AS claim_id`, `ic.submitted_by`, `pc.patient_code`, `pc.visit_status`, and `ic.claim_amount_idr`, ordered by `ic.id ASC`.",
                        'id' => "Gabungkan `insurance_claims ic` dengan `patient_checkins pc ON pc.id = ic.checkin_id` untuk `pc.visit_status = 'cancelled'`, tampilkan `ic.id AS claim_id`, `ic.submitted_by`, `pc.patient_code`, `pc.visit_status`, dan `ic.claim_amount_idr`, urutkan `ic.id ASC`.",
                    ],
                    'reference_solution_sql' => "SELECT ic.id AS claim_id, ic.submitted_by, pc.patient_code, pc.visit_status, ic.claim_amount_idr FROM insurance_claims ic INNER JOIN patient_checkins pc ON pc.id = ic.checkin_id WHERE pc.visit_status = 'cancelled' ORDER BY ic.id ASC;",
                    'order_sensitive' => true,
                    'expected_answer_text' => null,
                    'hints_json' => [
                        'en' => ["Join `patient_checkins` and filter `pc.visit_status = 'cancelled'`."],
                        'id' => ["Gabungkan `patient_checkins` lalu saring `pc.visit_status = 'cancelled'`."],
                    ],
                ],
                [
                    'narrative' => [
                        'en' => 'Chapter 3 — Above-Average Claim Outliers: Use a scalar subquery to isolate claims higher than the overall average claim.',
                        'id' => 'Bab 3 — Outlier Klaim Di Atas Rata-Rata: Gunakan scalar subquery untuk menyaring klaim di atas rata-rata keseluruhan.',
                    ],
                    'prompt' => [
                        'en' => 'Select `id`, `submitted_by`, `checkin_id`, `claim_amount_idr`, and `payout_bank_tag` from `insurance_claims` where `claim_amount_idr > (SELECT AVG(claim_amount_idr) FROM insurance_claims)`, ordered by `claim_amount_idr DESC`.',
                        'id' => 'Pilih `id`, `submitted_by`, `checkin_id`, `claim_amount_idr`, dan `payout_bank_tag` dari `insurance_claims` di mana `claim_amount_idr > (SELECT AVG(claim_amount_idr) FROM insurance_claims)`, urutkan `claim_amount_idr DESC`.',
                    ],
                    'reference_solution_sql' => 'SELECT id, submitted_by, checkin_id, claim_amount_idr, payout_bank_tag FROM insurance_claims WHERE claim_amount_idr > (SELECT AVG(claim_amount_idr) FROM insurance_claims) ORDER BY claim_amount_idr DESC;',
                    'order_sensitive' => true,
                    'expected_answer_text' => null,
                    'hints_json' => [
                        'en' => ['Compare `claim_amount_idr` against `(SELECT AVG(claim_amount_idr) FROM insurance_claims)`.'],
                        'id' => ['Bandingkan `claim_amount_idr` terhadap `(SELECT AVG(claim_amount_idr) FROM insurance_claims)`.'],
                    ],
                ],
                [
                    'narrative' => [
                        'en' => "Chapter 4 — Follow the External Bank Tag: Legitimate claims pay into `'CLINIC-MAIN'`. Group claims routed elsewhere (`<> 'CLINIC-MAIN'`).",
                        'id' => "Bab 4 — Telusuri Rekening Eksternal: Klaim sah masuk ke `'CLINIC-MAIN'`. Kelompokkan klaim yang dialihkan (`<> 'CLINIC-MAIN'`).",
                    ],
                    'prompt' => [
                        'en' => "Group `insurance_claims` where `payout_bank_tag <> 'CLINIC-MAIN'` by `submitted_by` to show `submitted_by`, `COUNT(*) AS diverted_count`, and `SUM(claim_amount_idr) AS diverted_idr`, ordered by `diverted_idr DESC`.",
                        'id' => "Kelompokkan `insurance_claims` dengan `payout_bank_tag <> 'CLINIC-MAIN'` menurut `submitted_by` untuk menampilkan `submitted_by`, `COUNT(*) AS diverted_count`, dan `SUM(claim_amount_idr) AS diverted_idr`, urutkan `diverted_idr DESC`.",
                    ],
                    'reference_solution_sql' => "SELECT submitted_by, COUNT(*) AS diverted_count, SUM(claim_amount_idr) AS diverted_idr FROM insurance_claims WHERE payout_bank_tag <> 'CLINIC-MAIN' GROUP BY submitted_by ORDER BY diverted_idr DESC;",
                    'order_sensitive' => true,
                    'expected_answer_text' => null,
                    'hints_json' => [
                        'en' => ["Filter `WHERE payout_bank_tag <> 'CLINIC-MAIN'` and `GROUP BY submitted_by`."],
                        'id' => ["Saring `WHERE payout_bank_tag <> 'CLINIC-MAIN'` lalu `GROUP BY submitted_by`."],
                    ],
                ],
                [
                    'narrative' => [
                        'en' => 'Chapter 5 — Name the Billing Insider: Combine `employees` with suspicious ghost claims (`checkin_id IS NULL` or `'."'cancelled'".'` visit routed outside `'."'CLINIC-MAIN'".'`) using a CTE.',
                        'id' => 'Bab 5 — Ungkap Pelaku Penagihan Fiktif: Gabungkan `employees` dengan klaim hantu (`checkin_id IS NULL` atau kunjungan `'."'cancelled'".'` ke luar `'."'CLINIC-MAIN'".'`) memakai CTE.',
                    ],
                    'prompt' => [
                        'en' => "Write a CTE `ghost_claims` joining `insurance_claims ic` with `LEFT JOIN patient_checkins pc ON pc.id = ic.checkin_id` where `(ic.checkin_id IS NULL OR pc.visit_status = 'cancelled') AND ic.payout_bank_tag <> 'CLINIC-MAIN'`. Join `employees e` to reveal `e.id`, `e.name`, `e.department`, `COUNT(gc.id) AS fake_claims`, and `SUM(gc.claim_amount_idr) AS stolen_idr`. Submit the culprit's full name.",
                        'id' => "Tulis CTE `ghost_claims` yang menggabungkan `insurance_claims ic` dengan `LEFT JOIN patient_checkins pc ON pc.id = ic.checkin_id` di mana `(ic.checkin_id IS NULL OR pc.visit_status = 'cancelled') AND ic.payout_bank_tag <> 'CLINIC-MAIN'`. Gabungkan `employees e` untuk menampilkan `e.id`, `e.name`, `e.department`, `COUNT(gc.id) AS fake_claims`, dan `SUM(gc.claim_amount_idr) AS stolen_idr`. Kirimkan nama lengkap pelakunya.",
                    ],
                    'reference_solution_sql' => "WITH ghost_claims AS (SELECT ic.id, ic.submitted_by, ic.claim_amount_idr FROM insurance_claims ic LEFT JOIN patient_checkins pc ON pc.id = ic.checkin_id WHERE (ic.checkin_id IS NULL OR pc.visit_status = 'cancelled') AND ic.payout_bank_tag <> 'CLINIC-MAIN') SELECT e.id, e.name, e.department, COUNT(gc.id) AS fake_claims, SUM(gc.claim_amount_idr) AS stolen_idr FROM employees e INNER JOIN ghost_claims gc ON gc.submitted_by = e.id GROUP BY e.id, e.name, e.department ORDER BY stolen_idr DESC;",
                    'order_sensitive' => false,
                    'expected_answer_text' => 'Siska Permata',
                    'hints_json' => [
                        'en' => ["Keep the `OR` condition inside parentheses `(ic.checkin_id IS NULL OR pc.visit_status = 'cancelled')` before joining `employees e`."],
                        'id' => ["Kurung syarat `OR` menjadi `(ic.checkin_id IS NULL OR pc.visit_status = 'cancelled')` sebelum digabung ke `employees e`."],
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function case05InsiderFlashCrash(): array
    {
        return [
            'slug' => 'insider-flash-crash',
            'level_slug' => 'window-functions-mastery',
            'dataset_slug' => 'insider_trading_mystery',
            'title' => [
                'en' => 'Case #05: FinPay Treasury Insider Leak',
                'id' => 'Kasus #05: Kebocoran Insider Trading FinPay',
            ],
            'story_intro' => [
                'en' => 'Right before major treasury policy announcements went public between November 18 and November 22, someone front-ran the FX desk with massive 850M+ IDR trades! Apply window functions (`AVG() OVER`, `RANK() OVER`, `LAG() OVER`) on `employees`, `policy_announcements`, and `desk_trades`.',
                'id' => 'Tepat sebelum pengumuman kebijakan besar FinPay dirilis pada 18–22 November, seseorang memasang transaksi raksasa 850M+ IDR! Gunakan window function (`AVG() OVER`, `RANK() OVER`, `LAG() OVER`) pada `employees`, `policy_announcements`, dan `desk_trades`.',
            ],
            'time_limit_seconds' => 1200,
            'xp_reward' => 320,
            'steps' => [
                [
                    'narrative' => [
                        'en' => 'Chapter 1 — Announcement Authors: First list all confidential treasury policy announcements and who authored them.',
                        'id' => 'Bab 1 — Penulis Pengumuman Kebijakan: Cek daftar seluruh pengumuman kebijakan rahasia beserta penulisnya.',
                    ],
                    'prompt' => [
                        'en' => 'Join `policy_announcements pa` with `employees e ON e.id = pa.author_id` to select `pa.id`, `pa.announcement_code`, `pa.published_at`, and `e.name AS author_name`, ordered by `pa.published_at ASC`.',
                        'id' => 'Gabungkan `policy_announcements pa` dengan `employees e ON e.id = pa.author_id` untuk memilih `pa.id`, `pa.announcement_code`, `pa.published_at`, dan `e.name AS author_name`, urutkan `pa.published_at ASC`.',
                    ],
                    'reference_solution_sql' => 'SELECT pa.id, pa.announcement_code, pa.published_at, e.name AS author_name FROM policy_announcements pa INNER JOIN employees e ON e.id = pa.author_id ORDER BY pa.published_at ASC;',
                    'order_sensitive' => true,
                    'expected_answer_text' => null,
                    'hints_json' => [
                        'en' => ['Join `policy_announcements pa` to `employees e ON e.id = pa.author_id`.'],
                        'id' => ['Gabungkan `policy_announcements pa` dengan `employees e ON e.id = pa.author_id`.'],
                    ],
                ],
                [
                    'narrative' => [
                        'en' => 'Chapter 2 — Window Outlier Detection: Use a window average per `asset_pair` to catch trades exceeding double their pair average.',
                        'id' => 'Bab 2 — Deteksi Outlier Window: Pakai rata-rata window per `asset_pair` untuk menjaring transaksi di atas dua kali rata-rata pasangannya.',
                    ],
                    'prompt' => [
                        'en' => 'Using a subquery with `AVG(volume_mio_idr) OVER (PARTITION BY asset_pair) AS pair_avg` on `desk_trades`, return `id`, `employee_id`, `asset_pair`, `volume_mio_idr`, and `executed_at` where `volume_mio_idr > pair_avg * 2`, ordered by `volume_mio_idr DESC`.',
                        'id' => 'Memakai subquery berisi `AVG(volume_mio_idr) OVER (PARTITION BY asset_pair) AS pair_avg` pada `desk_trades`, tampilkan `id`, `employee_id`, `asset_pair`, `volume_mio_idr`, dan `executed_at` dengan `volume_mio_idr > pair_avg * 2`, urutkan `volume_mio_idr DESC`.',
                    ],
                    'reference_solution_sql' => 'SELECT id, employee_id, asset_pair, volume_mio_idr, executed_at FROM (SELECT id, employee_id, asset_pair, volume_mio_idr, executed_at, AVG(volume_mio_idr) OVER (PARTITION BY asset_pair) AS pair_avg FROM desk_trades) t WHERE volume_mio_idr > pair_avg * 2 ORDER BY volume_mio_idr DESC;',
                    'order_sensitive' => true,
                    'expected_answer_text' => null,
                    'hints_json' => [
                        'en' => ['Compute `AVG(volume_mio_idr) OVER (PARTITION BY asset_pair)` inside a subquery `t`, then filter `WHERE volume_mio_idr > pair_avg * 2`.'],
                        'id' => ['Hitung `AVG(volume_mio_idr) OVER (PARTITION BY asset_pair)` dalam subquery `t`, lalu saring `WHERE volume_mio_idr > pair_avg * 2`.'],
                    ],
                ],
                [
                    'narrative' => [
                        'en' => 'Chapter 3 — Rank Trader Exposure: Rank all employees by their total traded `volume_mio_idr`.',
                        'id' => 'Bab 3 — Peringkat Eksposur Trader: Beri peringkat seluruh pegawai berdasarkan total `volume_mio_idr`.',
                    ],
                    'prompt' => [
                        'en' => 'Join `employees e` and `desk_trades dt ON dt.employee_id = e.id`, group by `e.id, e.name`, and select `e.id`, `e.name`, `SUM(dt.volume_mio_idr) AS total_volume_mio`, and `RANK() OVER (ORDER BY SUM(dt.volume_mio_idr) DESC) AS vol_rank`, ordered by `vol_rank ASC`.',
                        'id' => 'Gabungkan `employees e` dan `desk_trades dt ON dt.employee_id = e.id`, kelompokkan `e.id, e.name`, lalu pilih `e.id`, `e.name`, `SUM(dt.volume_mio_idr) AS total_volume_mio`, serta `RANK() OVER (ORDER BY SUM(dt.volume_mio_idr) DESC) AS vol_rank`, urutkan `vol_rank ASC`.',
                    ],
                    'reference_solution_sql' => 'SELECT e.id, e.name, SUM(dt.volume_mio_idr) AS total_volume_mio, RANK() OVER (ORDER BY SUM(dt.volume_mio_idr) DESC) AS vol_rank FROM employees e INNER JOIN desk_trades dt ON dt.employee_id = e.id GROUP BY e.id, e.name ORDER BY vol_rank ASC;',
                    'order_sensitive' => true,
                    'expected_answer_text' => null,
                    'hints_json' => [
                        'en' => ['Use `RANK() OVER (ORDER BY SUM(dt.volume_mio_idr) DESC) AS vol_rank`.'],
                        'id' => ['Pakai `RANK() OVER (ORDER BY SUM(dt.volume_mio_idr) DESC) AS vol_rank`.'],
                    ],
                ],
                [
                    'narrative' => [
                        'en' => 'Chapter 4 — Chronological Volume Spikes: Inspect chronological trade sequence spikes with `LAG()` across high-volume tickets (`>= 800` mio).',
                        'id' => 'Bab 4 — Lonjakan Volume Kronologis: Lacak lonjakan berurutan memakai `LAG()` pada transaksi besar (`>= 800` mio).',
                    ],
                    'prompt' => [
                        'en' => 'Using a CTE `seq` that computes `LAG(volume_mio_idr, 1, 0) OVER (ORDER BY executed_at ASC) AS prev_trade_mio` across all `desk_trades`, filter `WHERE volume_mio_idr >= 800` to output `id`, `employee_id`, `volume_mio_idr`, `prev_trade_mio`, and `executed_at`, ordered by `executed_at ASC`.',
                        'id' => 'Memakai CTE `seq` yang menghitung `LAG(volume_mio_idr, 1, 0) OVER (ORDER BY executed_at ASC) AS prev_trade_mio` pada seluruh `desk_trades`, saring `WHERE volume_mio_idr >= 800` untuk menampilkan `id`, `employee_id`, `volume_mio_idr`, `prev_trade_mio`, dan `executed_at`, urutkan `executed_at ASC`.',
                    ],
                    'reference_solution_sql' => 'WITH seq AS (SELECT id, employee_id, volume_mio_idr, executed_at, LAG(volume_mio_idr, 1, 0) OVER (ORDER BY executed_at ASC) AS prev_trade_mio FROM desk_trades) SELECT id, employee_id, volume_mio_idr, prev_trade_mio, executed_at FROM seq WHERE volume_mio_idr >= 800 ORDER BY executed_at ASC;',
                    'order_sensitive' => true,
                    'expected_answer_text' => null,
                    'hints_json' => [
                        'en' => ['Compute `LAG(volume_mio_idr, 1, 0) OVER (ORDER BY executed_at ASC)` inside the CTE before filtering `volume_mio_idr >= 800`.'],
                        'id' => ['Hitung `LAG(volume_mio_idr, 1, 0) OVER (ORDER BY executed_at ASC)` di dalam CTE sebelum menyaring `volume_mio_idr >= 800`.'],
                    ],
                ],
                [
                    'narrative' => [
                        'en' => 'Chapter 5 — Convict the Insider Author: Pinpoint the employee who BOTH authored sensitive policy announcements AND ranked #1 in oversized desk trades (`>= 500` mio).',
                        'id' => 'Bab 5 — Ungkap Penulis Insider: Temukan pegawai yang sekaligus menjadi penulis pengumuman kebijakan rahasia DAN peringkat #1 transaksi raksasa (`>= 500` mio).',
                    ],
                    'prompt' => [
                        'en' => "Build a CTE `insider_scores` joining `employees e` with `desk_trades dt ON dt.employee_id = e.id` where `dt.volume_mio_idr >= 500` AND `e.id IN (SELECT author_id FROM policy_announcements)`, ranking by `SUM(dt.volume_mio_idr) DESC` via `RANK() OVER (...) AS rnk`. Select `id`, `name`, `department`, `massive_trades`, and `total_mio` where `rnk = 1`. Submit the culprit's full name.",
                        'id' => 'Bangun CTE `insider_scores` yang menggabungkan `employees e` dengan `desk_trades dt ON dt.employee_id = e.id` di mana `dt.volume_mio_idr >= 500` DAN `e.id IN (SELECT author_id FROM policy_announcements)`, lalu beri peringkat memakai `RANK() OVER (ORDER BY SUM(dt.volume_mio_idr) DESC) AS rnk`. Pilih `id`, `name`, `department`, `massive_trades`, dan `total_mio` saat `rnk = 1`. Kirimkan nama lengkap pelakunya.',
                    ],
                    'reference_solution_sql' => 'WITH insider_scores AS (SELECT e.id, e.name, e.department, COUNT(dt.id) AS massive_trades, SUM(dt.volume_mio_idr) AS total_mio, RANK() OVER (ORDER BY SUM(dt.volume_mio_idr) DESC) AS rnk FROM employees e INNER JOIN desk_trades dt ON dt.employee_id = e.id WHERE dt.volume_mio_idr >= 500 AND e.id IN (SELECT author_id FROM policy_announcements) GROUP BY e.id, e.name, e.department) SELECT id, name, department, massive_trades, total_mio FROM insider_scores WHERE rnk = 1;',
                    'order_sensitive' => false,
                    'expected_answer_text' => 'Larasati Putri',
                    'hints_json' => [
                        'en' => ["Check `e.id IN (SELECT author_id FROM policy_announcements)` so you don't multiply rows per announcement."],
                        'id' => ['Pakai `e.id IN (SELECT author_id FROM policy_announcements)` agar jumlah baris tidak tergandakan oleh jumlah pengumuman.'],
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function case06ShadowBotnetFunnel(): array
    {
        return [
            'slug' => 'shadow-botnet-funnel',
            'level_slug' => 'data-analyst-ds-track',
            'dataset_slug' => 'referral_botnet_mystery',
            'title' => [
                'en' => 'Case #06: Operation Shadow Referral Botnet',
                'id' => 'Kasus #06: Operasi Botnet Referral Bayangan',
            ],
            'story_intro' => [
                'en' => 'Marketing spent millions on affiliate commissions, yet one Growth-Partner’s signups convert in 2–4 seconds from the exact same `/24` IP subnet and churn immediately! Use Data Science funnel forensics on `users`, `referral_signups`, and `affiliate_payouts`.',
                'id' => 'Tim Marketing menghabiskan jutaan rupiah untuk komisi afiliasi, namun rujukan satu mitra justru konversi dalam 2–4 detik dari blok IP sama persis lalu langsung churn! Gunakan forensik funnel Data Science pada `users`, `referral_signups`, dan `affiliate_payouts`.',
            ],
            'time_limit_seconds' => 1200,
            'xp_reward' => 400,
            'steps' => [
                [
                    'narrative' => [
                        'en' => 'Chapter 1 — Subnet Cluster Detection: Organic referrals come from diverse consumer IPs, whereas click-farms cluster on one IP prefix.',
                        'id' => 'Bab 1 — Deteksi Klaster Subnet IP: Referral organik datang dari beragam IP, sedangkan click-farm menumpuk di satu prefiks IP.',
                    ],
                    'prompt' => [
                        'en' => 'Group `referral_signups` by `affiliate_id, signup_ip_prefix` with `HAVING COUNT(*) >= 3` to return `affiliate_id`, `signup_ip_prefix`, and `COUNT(*) AS signup_count`, ordered by `signup_count DESC`.',
                        'id' => 'Kelompokkan `referral_signups` menurut `affiliate_id, signup_ip_prefix` dengan `HAVING COUNT(*) >= 3` untuk menampilkan `affiliate_id`, `signup_ip_prefix`, dan `COUNT(*) AS signup_count`, urutkan `signup_count DESC`.',
                    ],
                    'reference_solution_sql' => 'SELECT affiliate_id, signup_ip_prefix, COUNT(*) AS signup_count FROM referral_signups GROUP BY affiliate_id, signup_ip_prefix HAVING COUNT(*) >= 3 ORDER BY signup_count DESC;',
                    'order_sensitive' => true,
                    'expected_answer_text' => null,
                    'hints_json' => [
                        'en' => ['Group by `(affiliate_id, signup_ip_prefix)` and filter `HAVING COUNT(*) >= 3`.'],
                        'id' => ['Kelompokkan menurut `(affiliate_id, signup_ip_prefix)` lalu saring `HAVING COUNT(*) >= 3`.'],
                    ],
                ],
                [
                    'narrative' => [
                        'en' => 'Chapter 2 — Superhuman Speed Anomaly: Real humans take ~1,000+ seconds to sign up and pay; scripts finish in `< 10` seconds.',
                        'id' => 'Bab 2 — Anomali Kecepatan Super: Manusia butuh ~1.000+ detik untuk daftar dan bayar; skrip bot selesai dalam `< 10` detik.',
                    ],
                    'prompt' => [
                        'en' => 'Filter `referral_signups` where `seconds_to_convert < 10`, grouped by `affiliate_id` to return `affiliate_id`, `COUNT(*) AS instant_signups`, `MIN(seconds_to_convert) AS fastest_sec`, and `MAX(seconds_to_convert) AS slowest_sec`, ordered by `instant_signups DESC`.',
                        'id' => 'Saring `referral_signups` di mana `seconds_to_convert < 10`, kelompokkan `affiliate_id` untuk menampilkan `affiliate_id`, `COUNT(*) AS instant_signups`, `MIN(seconds_to_convert) AS fastest_sec`, dan `MAX(seconds_to_convert) AS slowest_sec`, urutkan `instant_signups DESC`.',
                    ],
                    'reference_solution_sql' => 'SELECT affiliate_id, COUNT(*) AS instant_signups, MIN(seconds_to_convert) AS fastest_sec, MAX(seconds_to_convert) AS slowest_sec FROM referral_signups WHERE seconds_to_convert < 10 GROUP BY affiliate_id ORDER BY instant_signups DESC;',
                    'order_sensitive' => true,
                    'expected_answer_text' => null,
                    'hints_json' => [
                        'en' => ['Filter `WHERE seconds_to_convert < 10` before `GROUP BY affiliate_id`.'],
                        'id' => ['Saring `WHERE seconds_to_convert < 10` sebelum `GROUP BY affiliate_id`.'],
                    ],
                ],
                [
                    'narrative' => [
                        'en' => "Chapter 3 — Funnel Retention Audit: Measure zero-retention churn (`funnel_stage = 'paid_churned'`) across all affiliates.",
                        'id' => "Bab 3 — Audit Retensi Funnel: Hitung jumlah pengguna langsung churn (`funnel_stage = 'paid_churned'`) per afiliasi.",
                    ],
                    'prompt' => [
                        'en' => "Group `referral_signups` by `affiliate_id` to return `affiliate_id`, `COUNT(*) AS total_referrals`, and `SUM(CASE WHEN funnel_stage = 'paid_churned' THEN 1 ELSE 0 END) AS churned_count`, keeping `HAVING SUM(CASE WHEN funnel_stage = 'paid_churned' THEN 1 ELSE 0 END) > 0`, ordered by `churned_count DESC`.",
                        'id' => "Kelompokkan `referral_signups` per `affiliate_id` untuk menampilkan `affiliate_id`, `COUNT(*) AS total_referrals`, dan `SUM(CASE WHEN funnel_stage = 'paid_churned' THEN 1 ELSE 0 END) AS churned_count`, pertahankan `HAVING SUM(CASE WHEN funnel_stage = 'paid_churned' THEN 1 ELSE 0 END) > 0`, urutkan `churned_count DESC`.",
                    ],
                    'reference_solution_sql' => "SELECT affiliate_id, COUNT(*) AS total_referrals, SUM(CASE WHEN funnel_stage = 'paid_churned' THEN 1 ELSE 0 END) AS churned_count FROM referral_signups GROUP BY affiliate_id HAVING SUM(CASE WHEN funnel_stage = 'paid_churned' THEN 1 ELSE 0 END) > 0 ORDER BY churned_count DESC;",
                    'order_sensitive' => true,
                    'expected_answer_text' => null,
                    'hints_json' => [
                        'en' => ["Use `SUM(CASE WHEN funnel_stage = 'paid_churned' THEN 1 ELSE 0 END)` in both `SELECT` and `HAVING`."],
                        'id' => ["Pakai `SUM(CASE WHEN funnel_stage = 'paid_churned' THEN 1 ELSE 0 END)` di `SELECT` dan `HAVING`."],
                    ],
                ],
                [
                    'narrative' => [
                        'en' => 'Chapter 4 — Payout Outlier Benchmark: Compare every affiliate’s total payout against the platform peer average using a window function.',
                        'id' => 'Bab 4 — Tolok Ukur Anomali Pembayaran: Bandingkan total komisi tiap afiliasi terhadap rata-rata keseluruhan memakai window function.',
                    ],
                    'prompt' => [
                        'en' => 'Using a CTE `payout_totals` summing `payout_idr` per `affiliate_id` from `affiliate_payouts`, select `affiliate_id`, `total_payout_idr`, and `ROUND(AVG(total_payout_idr) OVER (), 0) AS avg_affiliate_payout` where `total_payout_idr > 1000000`, ordered by `total_payout_idr DESC`.',
                        'id' => 'Memakai CTE `payout_totals` yang menjumlahkan `payout_idr` per `affiliate_id` dari `affiliate_payouts`, pilih `affiliate_id`, `total_payout_idr`, dan `ROUND(AVG(total_payout_idr) OVER (), 0) AS avg_affiliate_payout` di mana `total_payout_idr > 1000000`, urutkan `total_payout_idr DESC`.',
                    ],
                    'reference_solution_sql' => 'WITH payout_totals AS (SELECT affiliate_id, SUM(payout_idr) AS total_payout_idr FROM affiliate_payouts GROUP BY affiliate_id) SELECT affiliate_id, total_payout_idr, ROUND(AVG(total_payout_idr) OVER (), 0) AS avg_affiliate_payout FROM payout_totals WHERE total_payout_idr > 1000000 ORDER BY total_payout_idr DESC;',
                    'order_sensitive' => true,
                    'expected_answer_text' => null,
                    'hints_json' => [
                        'en' => ['Aggregate `SUM(payout_idr) AS total_payout_idr` in `payout_totals` first, then run `AVG(total_payout_idr) OVER ()` outside.'],
                        'id' => ['Agregasi `SUM(payout_idr) AS total_payout_idr` di dalam `payout_totals` dulu, baru jalankan `AVG(total_payout_idr) OVER ()` di luar.'],
                    ],
                ],
                [
                    'narrative' => [
                        'en' => 'Chapter 5 — Halt the Botnet Payout: Join `users` with anomalous payout batches and bot-speed churn metrics to expose the Growth-Partner.',
                        'id' => 'Bab 5 — Hentikan Komisi Botnet: Gabungkan `users` dengan batch pembayaran anomali dan metrik bot berkecepatan < 10 detik untuk mengungkap pelakunya.',
                    ],
                    'prompt' => [
                        'en' => "Join `users u` with a CTE `bot_affiliates` (`referral_signups` having `seconds_to_convert < 10` and `funnel_stage = 'paid_churned'`, `HAVING COUNT(*) >= 5`) and `affiliate_payouts ap ON ap.affiliate_id = u.id` where `ap.audit_flag = 'anomaly'` to return `u.id`, `u.full_name`, `u.segment`, `ba.bot_signups`, and `SUM(ap.payout_idr) AS blocked_payout_idr`. Submit the culprit's full name.",
                        'id' => "Gabungkan `users u` dengan CTE `bot_affiliates` (`referral_signups` berdurasi `seconds_to_convert < 10` dan `funnel_stage = 'paid_churned'`, `HAVING COUNT(*) >= 5`) serta `affiliate_payouts ap ON ap.affiliate_id = u.id` dengan `ap.audit_flag = 'anomaly'` untuk menampilkan `u.id`, `u.full_name`, `u.segment`, `ba.bot_signups`, dan `SUM(ap.payout_idr) AS blocked_payout_idr`. Kirimkan nama lengkap pelakunya.",
                    ],
                    'reference_solution_sql' => "WITH bot_affiliates AS (SELECT affiliate_id, COUNT(*) AS bot_signups FROM referral_signups WHERE seconds_to_convert < 10 AND funnel_stage = 'paid_churned' GROUP BY affiliate_id HAVING COUNT(*) >= 5) SELECT u.id, u.full_name, u.segment, ba.bot_signups, SUM(ap.payout_idr) AS blocked_payout_idr FROM users u INNER JOIN bot_affiliates ba ON ba.affiliate_id = u.id INNER JOIN affiliate_payouts ap ON ap.affiliate_id = u.id WHERE ap.audit_flag = 'anomaly' GROUP BY u.id, u.full_name, u.segment, ba.bot_signups ORDER BY blocked_payout_idr DESC;",
                    'order_sensitive' => false,
                    'expected_answer_text' => 'Galih Prakoso',
                    'hints_json' => [
                        'en' => ["Check `seconds_to_convert < 10 AND funnel_stage = 'paid_churned'` in the CTE before joining `users` and `affiliate_payouts`."],
                        'id' => ["Saring `seconds_to_convert < 10 AND funnel_stage = 'paid_churned'` di CTE sebelum menggabung `users` dan `affiliate_payouts`."],
                    ],
                ],
            ],
        ];
    }
}
