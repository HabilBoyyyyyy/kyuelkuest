<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Badge;
use Illuminate\Database\Seeder;

class BadgeSeeder extends Seeder
{
    public function run(): void
    {
        $badges = [
            [
                'slug' => 'first-query',
                'name' => ['en' => 'First Query', 'id' => 'Kueri Pertama'],
                'description' => [
                    'en' => 'Solved your very first interactive SQL exercise.',
                    'id' => 'Menyelesaikan latihan SQL interaktif pertamamu.',
                ],
                'icon_key' => 'terminal',
                'criteria_type' => 'exercises_completed',
                'criteria_value' => 1,
            ],
            [
                'slug' => 'table-explorer',
                'name' => ['en' => 'Table Explorer', 'id' => 'Penjelajah Tabel'],
                'description' => [
                    'en' => 'Completed 3 interactive SQL exercises.',
                    'id' => 'Menyelesaikan 3 latihan SQL interaktif.',
                ],
                'icon_key' => 'table-2',
                'criteria_type' => 'exercises_completed',
                'criteria_value' => 3,
            ],
            [
                'slug' => 'filter-master',
                'name' => ['en' => 'Filter Master', 'id' => 'Master Penyaringan'],
                'description' => [
                    'en' => 'Completed 6 interactive SQL exercises.',
                    'id' => 'Menyelesaikan 6 latihan SQL interaktif.',
                ],
                'icon_key' => 'filter',
                'criteria_type' => 'exercises_completed',
                'criteria_value' => 6,
            ],
            [
                'slug' => 'bug-squasher',
                'name' => ['en' => 'Bug Squasher', 'id' => 'Penakluk Error'],
                'description' => [
                    'en' => 'Solved an exercise after recovering from an earlier attempt.',
                    'id' => 'Berhasil menyelesaikan latihan setelah memperbaiki percobaan sebelumnya.',
                ],
                'icon_key' => 'bug',
                'criteria_type' => 'recovered_attempt',
                'criteria_value' => 1,
            ],
            [
                'slug' => 'streak-3-days',
                'name' => ['en' => '3-Day Streak', 'id' => 'Streak 3 Hari'],
                'description' => [
                    'en' => 'Practiced SQL for 3 consecutive days.',
                    'id' => 'Berlatih SQL selama 3 hari berturut-turut.',
                ],
                'icon_key' => 'flame',
                'criteria_type' => 'streak_days',
                'criteria_value' => 3,
            ],
            [
                'slug' => 'junior-detective',
                'name' => ['en' => 'Junior Detective', 'id' => 'Detektif Junior'],
                'description' => [
                    'en' => 'Solved your first SQL Detective mystery case.',
                    'id' => 'Memecahkan kasus misteri SQL Detective pertamamu.',
                ],
                'icon_key' => 'search',
                'criteria_type' => 'games_completed',
                'criteria_value' => 1,
            ],
            [
                'slug' => 'level-1-graduate',
                'name' => ['en' => 'Level 1 Graduate', 'id' => 'Lulusan Level 1'],
                'description' => [
                    'en' => 'Completed every lesson in Database Fundamentals.',
                    'id' => 'Menyelesaikan seluruh pelajaran Dasar-Dasar Basis Data.',
                ],
                'icon_key' => 'award',
                'criteria_type' => 'level_completed',
                'criteria_value' => 1,
            ],
            [
                'slug' => 'level-2-graduate',
                'name' => ['en' => 'Level 2 Graduate', 'id' => 'Lulusan Level 2'],
                'description' => [
                    'en' => 'Completed every lesson in Basic SQL.',
                    'id' => 'Menyelesaikan seluruh pelajaran Dasar SQL.',
                ],
                'icon_key' => 'trophy',
                'criteria_type' => 'level_completed',
                'criteria_value' => 2,
            ],
        ];

        foreach ($badges as $badge) {
            Badge::query()->updateOrCreate(['slug' => $badge['slug']], $badge);
        }
    }
}
