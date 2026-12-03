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
                'slug' => 'query-architect',
                'name' => ['en' => 'Query Architect', 'id' => 'Arsitek Kueri'],
                'description' => [
                    'en' => 'Completed 12 interactive SQL exercises across intermediate topics.',
                    'id' => 'Menyelesaikan 12 latihan SQL interaktif hingga topik menengah.',
                ],
                'icon_key' => 'layers',
                'criteria_type' => 'exercises_completed',
                'criteria_value' => 12,
            ],
            [
                'slug' => 'sql-master',
                'name' => ['en' => 'SQL Master', 'id' => 'Master SQL'],
                'description' => [
                    'en' => 'Completed 20 interactive SQL exercises from basics to analytics.',
                    'id' => 'Menyelesaikan 20 latihan SQL interaktif dari dasar hingga analitik.',
                ],
                'icon_key' => 'crown',
                'criteria_type' => 'exercises_completed',
                'criteria_value' => 20,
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
                'slug' => 'streak-7-days',
                'name' => ['en' => '7-Day Streak', 'id' => 'Streak 7 Hari'],
                'description' => [
                    'en' => 'Practiced SQL for 7 consecutive days.',
                    'id' => 'Berlatih SQL selama 7 hari berturut-turut.',
                ],
                'icon_key' => 'flame',
                'criteria_type' => 'streak_days',
                'criteria_value' => 7,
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
                'slug' => 'senior-detective',
                'name' => ['en' => 'Senior Detective', 'id' => 'Detektif Senior'],
                'description' => [
                    'en' => 'Solved 2 SQL Detective mystery cases using joins and aggregations.',
                    'id' => 'Memecahkan 2 kasus misteri SQL Detective dengan join dan agregasi.',
                ],
                'icon_key' => 'shield-check',
                'criteria_type' => 'games_completed',
                'criteria_value' => 2,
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
            [
                'slug' => 'level-3-graduate',
                'name' => ['en' => 'Level 3 Graduate', 'id' => 'Lulusan Level 3'],
                'description' => [
                    'en' => 'Completed every lesson in Intermediate SQL.',
                    'id' => 'Menyelesaikan seluruh pelajaran SQL Menengah.',
                ],
                'icon_key' => 'trophy',
                'criteria_type' => 'level_completed',
                'criteria_value' => 3,
            ],
            [
                'slug' => 'level-4-graduate',
                'name' => ['en' => 'Level 4 Graduate', 'id' => 'Lulusan Level 4'],
                'description' => [
                    'en' => 'Completed every lesson in Advanced SQL.',
                    'id' => 'Menyelesaikan seluruh pelajaran SQL Lanjutan.',
                ],
                'icon_key' => 'trophy',
                'criteria_type' => 'level_completed',
                'criteria_value' => 4,
            ],
            [
                'slug' => 'level-5-graduate',
                'name' => ['en' => 'Level 5 Graduate', 'id' => 'Lulusan Level 5'],
                'description' => [
                    'en' => 'Completed every lesson in the Data Analyst & Data Science Track.',
                    'id' => 'Menyelesaikan seluruh pelajaran Jalur Data Analyst & Data Science.',
                ],
                'icon_key' => 'sparkles',
                'criteria_type' => 'level_completed',
                'criteria_value' => 5,
            ],
        ];

        foreach ($badges as $badge) {
            Badge::query()->updateOrCreate(['slug' => $badge['slug']], $badge);
        }
    }
}
