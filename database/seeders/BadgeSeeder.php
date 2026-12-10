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
                    'en' => 'Solved your very first database exercise cleanly.',
                    'id' => 'Berhasil menyelesaikan latihan basis data pertamamu.',
                ],
                'icon_key' => 'terminal',
                'criteria_type' => 'exercises_completed',
                'criteria_value' => 1,
            ],
            [
                'slug' => 'table-explorer',
                'name' => ['en' => 'Schema Explorer', 'id' => 'Penjelajah Skema'],
                'description' => [
                    'en' => 'Mastered 5 relational fundamentals and schema exercises.',
                    'id' => 'Menguasai 5 latihan fundamental relasional dan skema.',
                ],
                'icon_key' => 'table-2',
                'criteria_type' => 'exercises_completed',
                'criteria_value' => 5,
            ],
            [
                'slug' => 'filter-specialist',
                'name' => ['en' => 'Filter Specialist', 'id' => 'Spesialis Penyaringan'],
                'description' => [
                    'en' => 'Completed 15 SQL querying and filtering challenges.',
                    'id' => 'Menyelesaikan 15 tantangan kueri dan penyaringan SQL.',
                ],
                'icon_key' => 'filter',
                'criteria_type' => 'exercises_completed',
                'criteria_value' => 15,
            ],
            [
                'slug' => 'join-navigator',
                'name' => ['en' => 'Join Navigator', 'id' => 'Navigator Relasi'],
                'description' => [
                    'en' => 'Completed 30 exercises spanning grouping and multi-table JOINs.',
                    'id' => 'Menyelesaikan 30 latihan mulai agregasi hingga JOIN banyak tabel.',
                ],
                'icon_key' => 'git-merge',
                'criteria_type' => 'exercises_completed',
                'criteria_value' => 30,
            ],
            [
                'slug' => 'pipeline-architect',
                'name' => ['en' => 'Pipeline Architect', 'id' => 'Arsitek Pipeline SQL'],
                'description' => [
                    'en' => 'Completed 50 exercises mastering CTEs, schemas, and query tuning.',
                    'id' => 'Menyelesaikan 50 latihan menguasai CTE, skema, dan optimasi kueri.',
                ],
                'icon_key' => 'layers',
                'criteria_type' => 'exercises_completed',
                'criteria_value' => 50,
            ],
            [
                'slug' => 'window-virtuoso',
                'name' => ['en' => 'Window Virtuoso', 'id' => 'Ahli Window Function'],
                'description' => [
                    'en' => 'Completed 70 exercises including analytical ranking and sliding frames.',
                    'id' => 'Menyelesaikan 70 latihan termasuk pemeringkatan analitik dan frame geser.',
                ],
                'icon_key' => 'activity',
                'criteria_type' => 'exercises_completed',
                'criteria_value' => 70,
            ],
            [
                'slug' => 'sql-grandmaster',
                'name' => ['en' => 'SQL & Analytics Grandmaster', 'id' => 'Grandmaster SQL & Analitik'],
                'description' => [
                    'en' => 'Solved 90 curriculum missions through the Data Science track.',
                    'id' => 'Menuntaskan 90 misi kurikulum hingga jalur Data Science.',
                ],
                'icon_key' => 'crown',
                'criteria_type' => 'exercises_completed',
                'criteria_value' => 90,
            ],
            [
                'slug' => 'bug-squasher',
                'name' => ['en' => 'Syntax Debugger', 'id' => 'Penakluk Galat SQL'],
                'description' => [
                    'en' => 'Recovered from a failed query attempt and turned it into a clean pass.',
                    'id' => 'Bangkit dari kueri gagal dan memperbaikinya hingga lolos sempurna.',
                ],
                'icon_key' => 'bug',
                'criteria_type' => 'recovered_attempt',
                'criteria_value' => 1,
            ],
            [
                'slug' => 'streak-3-days',
                'name' => ['en' => '3-Day Streak', 'id' => 'Beruntun 3 Hari'],
                'description' => [
                    'en' => 'Practiced SQL consistently for 3 days in a row.',
                    'id' => 'Berlatih SQL secara konsisten selama 3 hari berturut-turut.',
                ],
                'icon_key' => 'flame',
                'criteria_type' => 'streak_days',
                'criteria_value' => 3,
            ],
            [
                'slug' => 'streak-7-days',
                'name' => ['en' => '7-Day Habit', 'id' => 'Kebiasaan 7 Hari'],
                'description' => [
                    'en' => 'Maintained a full 7-day SQL learning streak.',
                    'id' => 'Menjaga rutinitas belajar SQL penuh selama 7 hari beruntun.',
                ],
                'icon_key' => 'flame',
                'criteria_type' => 'streak_days',
                'criteria_value' => 7,
            ],
            [
                'slug' => 'streak-14-days',
                'name' => ['en' => 'Fortnight Analyst', 'id' => 'Analis 14 Hari'],
                'description' => [
                    'en' => 'Kept coding queries daily for 14 consecutive days.',
                    'id' => 'Terus menulis kueri setiap hari selama 14 hari berturut-turut.',
                ],
                'icon_key' => 'flame',
                'criteria_type' => 'streak_days',
                'criteria_value' => 14,
            ],
            [
                'slug' => 'streak-28-days',
                'name' => ['en' => '28-Day Ironclad', 'id' => 'Tekad Baja 28 Hari'],
                'description' => [
                    'en' => 'Sustained a 28-day unbroken SQL & Data Science practice streak.',
                    'id' => 'Mempertahankan rentetan latihan SQL & Data Science selama 28 hari penuh.',
                ],
                'icon_key' => 'compass',
                'criteria_type' => 'streak_days',
                'criteria_value' => 28,
            ],
            [
                'slug' => 'junior-detective',
                'name' => ['en' => 'Junior SQL Detective', 'id' => 'Detektif SQL Pemula'],
                'description' => [
                    'en' => 'Cracked your first SQL Detective mystery case.',
                    'id' => 'Memecahkan kasus misteri SQL Detective pertamamu.',
                ],
                'icon_key' => 'search',
                'criteria_type' => 'games_completed',
                'criteria_value' => 1,
            ],
            [
                'slug' => 'senior-detective',
                'name' => ['en' => 'Lead Data Investigator', 'id' => 'Kepala Investigator Data'],
                'description' => [
                    'en' => 'Solved 3 SQL Detective forensic investigations.',
                    'id' => 'Menuntaskan 3 investigasi forensik SQL Detective.',
                ],
                'icon_key' => 'shield-check',
                'criteria_type' => 'games_completed',
                'criteria_value' => 3,
            ],
            [
                'slug' => 'chief-sql-sleuth',
                'name' => ['en' => 'Chief Forensic Sleuth', 'id' => 'Kepala Detektif Forensik'],
                'description' => [
                    'en' => 'Closed all 6 SQL Detective cases across every track.',
                    'id' => 'Menuntaskan seluruh 6 kasus SQL Detective di semua tingkat.',
                ],
                'icon_key' => 'trophy',
                'criteria_type' => 'games_completed',
                'criteria_value' => 6,
            ],
            [
                'slug' => 'level-1-graduate',
                'name' => ['en' => 'Foundations Graduate', 'id' => 'Lulusan Dasar Basis Data'],
                'description' => [
                    'en' => 'Completed all Level 1 Database Fundamentals lessons.',
                    'id' => 'Menuntaskan semua pelajaran Level 1 Dasar Basis Data.',
                ],
                'icon_key' => 'database',
                'criteria_type' => 'level_completed',
                'criteria_value' => 1,
            ],
            [
                'slug' => 'level-2-graduate',
                'name' => ['en' => 'Querying Graduate', 'id' => 'Lulusan Dasar SQL'],
                'description' => [
                    'en' => 'Completed all Level 2 Basic SQL Querying lessons.',
                    'id' => 'Menuntaskan semua pelajaran Level 2 Dasar Kueri SQL.',
                ],
                'icon_key' => 'filter',
                'criteria_type' => 'level_completed',
                'criteria_value' => 2,
            ],
            [
                'slug' => 'level-3-graduate',
                'name' => ['en' => 'Aggregation Graduate', 'id' => 'Lulusan Agregasi Data'],
                'description' => [
                    'en' => 'Completed all Level 3 Data Aggregation & Summarization lessons.',
                    'id' => 'Menuntaskan semua pelajaran Level 3 Agregasi & Ringkasan Data.',
                ],
                'icon_key' => 'bar-chart',
                'criteria_type' => 'level_completed',
                'criteria_value' => 3,
            ],
            [
                'slug' => 'level-4-graduate',
                'name' => ['en' => 'Relational Joins Graduate', 'id' => 'Lulusan Join & Transaksi'],
                'description' => [
                    'en' => 'Completed all Level 4 Relational Joins, Sets & DML lessons.',
                    'id' => 'Menuntaskan semua pelajaran Level 4 Join Relasional & DML.',
                ],
                'icon_key' => 'git-merge',
                'criteria_type' => 'level_completed',
                'criteria_value' => 4,
            ],
            [
                'slug' => 'level-5-graduate',
                'name' => ['en' => 'Architecture Graduate', 'id' => 'Lulusan Arsitektur SQL'],
                'description' => [
                    'en' => 'Completed all Level 5 Subqueries, CTEs & Design lessons.',
                    'id' => 'Menuntaskan semua pelajaran Level 5 Subquery, CTE & Desain.',
                ],
                'icon_key' => 'layers',
                'criteria_type' => 'level_completed',
                'criteria_value' => 5,
            ],
            [
                'slug' => 'level-6-graduate',
                'name' => ['en' => 'Window Analytics Graduate', 'id' => 'Lulusan Analitik Window'],
                'description' => [
                    'en' => 'Completed all Level 6 Analytical Window Functions lessons.',
                    'id' => 'Menuntaskan semua pelajaran Level 6 Window Function Analitik.',
                ],
                'icon_key' => 'activity',
                'criteria_type' => 'level_completed',
                'criteria_value' => 6,
            ],
            [
                'slug' => 'level-7-graduate',
                'name' => ['en' => 'Data Science Track Graduate', 'id' => 'Lulusan Jalur Data Science'],
                'description' => [
                    'en' => 'Graduated Level 7 Data Analyst & Data Science Track in full.',
                    'id' => 'Lulus penuh dari Level 7 Jalur Data Analyst & Data Science.',
                ],
                'icon_key' => 'award',
                'criteria_type' => 'level_completed',
                'criteria_value' => 7,
            ],
        ];

        $slugs = [];

        foreach ($badges as $badge) {
            $slugs[] = $badge['slug'];

            Badge::query()->updateOrCreate(
                ['slug' => $badge['slug']],
                $badge
            );
        }

        Badge::query()
            ->whereNotIn('slug', $slugs)
            ->delete();
    }
}
