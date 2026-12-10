<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\ContentStatus;
use App\Models\Dataset;
use App\Models\Exercise;
use App\Models\Lesson;
use App\Models\LessonTranslation;
use App\Models\Level;
use App\Models\Module;
use App\Models\QuizQuestion;
use Database\Seeders\Levels\Level1FundamentalsCurriculum;
use Database\Seeders\Levels\Level2BasicSqlCurriculum;
use Database\Seeders\Levels\Level3AggregationCurriculum;
use Database\Seeders\Levels\Level4JoinsAndDmlCurriculum;
use Database\Seeders\Levels\Level5SubqueriesAndDesignCurriculum;
use Database\Seeders\Levels\Level6WindowFunctionsCurriculum;
use Database\Seeders\Levels\Level7DataAnalystDsCurriculum;
use Illuminate\Database\Seeder;

class CurriculumSeeder extends Seeder
{
    public function run(): void
    {
        $datasets = Dataset::query()->get()->keyBy('slug');

        $levelBlueprints = [
            [
                'slug' => 'database-fundamentals',
                'order_index' => 1,
                'title' => ['en' => 'Database Fundamentals', 'id' => 'Dasar-Dasar Basis Data'],
                'description' => [
                    'en' => 'Think relationally from day one: table anatomy, strict data types, NULL, DDL constraints, Primary/Foreign Keys, and junction modeling.',
                    'id' => 'Berpikir relasional sejak hari pertama: anatomi tabel, tipe data ketat, NULL, aturan DDL, Primary/Foreign Key, dan pemodelan relasi.',
                ],
                'default_dataset' => 'campus_library',
                'modules' => Level1FundamentalsCurriculum::modules(),
            ],
            [
                'slug' => 'basic-sql',
                'order_index' => 2,
                'title' => ['en' => 'Basic SQL Querying', 'id' => 'Dasar Kueri SQL'],
                'description' => [
                    'en' => 'Project columns with aliases and DISTINCT, filter precisely with WHERE, ILIKE, BETWEEN, and boolean precedence, and sort/paginate Top-N results.',
                    'id' => 'Pilih kolom dengan alias dan DISTINCT, saring data secara presisi memakai WHERE, ILIKE, BETWEEN, logika boolean, serta urutkan dan batasi hasil.',
                ],
                'default_dataset' => 'kopi_nusantara_shop',
                'modules' => Level2BasicSqlCurriculum::modules(),
            ],
            [
                'slug' => 'aggregation-and-grouping',
                'order_index' => 3,
                'title' => ['en' => 'Data Aggregation & Summarization', 'id' => 'Agregasi & Ringkasan Data'],
                'description' => [
                    'en' => 'Turn raw rows into KPIs using COUNT/SUM/AVG, CASE WHEN, COALESCE, FILTER scorecards, GROUP BY, HAVING, and ROLLUP subtotals.',
                    'id' => 'Ubah baris mentah menjadi metrik bisnis memakai COUNT/SUM/AVG, CASE WHEN, COALESCE, FILTER, GROUP BY, HAVING, serta subtotal ROLLUP.',
                ],
                'default_dataset' => 'kopi_nusantara_shop',
                'modules' => Level3AggregationCurriculum::modules(),
            ],
            [
                'slug' => 'joins-sets-and-dml',
                'order_index' => 4,
                'title' => ['en' => 'Relational Joins, Set Operations & Safe DML', 'id' => 'Join Relasional, Operasi Himpunan & DML Aman'],
                'description' => [
                    'en' => 'Master INNER, LEFT/RIGHT/FULL OUTER, and Self-JOINs without fan-out bugs, compare sets with INTERSECT/EXCEPT, and run safe ACID transactions.',
                    'id' => 'Kuasai INNER, LEFT/RIGHT/FULL OUTER, dan Self-JOIN tanpa bug fan-out, bandingkan himpunan INTERSECT/EXCEPT, serta jalankan transaksi ACID aman.',
                ],
                'default_dataset' => 'kopi_nusantara_shop',
                'modules' => Level4JoinsAndDmlCurriculum::modules(),
            ],
            [
                'slug' => 'subqueries-ctes-and-design',
                'order_index' => 5,
                'title' => ['en' => 'Subqueries, CTEs & Database Architecture', 'id' => 'Subquery, CTE & Arsitektur Basis Data'],
                'description' => [
                    'en' => 'Write scalar/EXISTS subqueries, multi-step and recursive CTEs, normalized 3NF schemas, reusable views, and index-friendly SARGable queries.',
                    'id' => 'Tulis subquery skalar/EXISTS, CTE bertahap dan rekursif, skema normalisasi 3NF, view siap pakai, serta kueri SARGable ramah indeks.',
                ],
                'default_dataset' => 'nusatech_commerce',
                'modules' => Level5SubqueriesAndDesignCurriculum::modules(),
            ],
            [
                'slug' => 'window-functions-mastery',
                'order_index' => 6,
                'title' => ['en' => 'Analytical Window Functions', 'id' => 'Window Function Analitik'],
                'description' => [
                    'en' => 'Compute shares of total, Top-N rankings (ROW_NUMBER, RANK, DENSE_RANK), NTILE quartiles, LAG/LEAD period deltas, and rolling averages.',
                    'id' => 'Hitung porsi kontribusi, peringkat Top-N (ROW_NUMBER, RANK, DENSE_RANK), kuartil NTILE, selisih periode LAG/LEAD, dan rata-rata bergerak.',
                ],
                'default_dataset' => 'finpay_wallet',
                'modules' => Level6WindowFunctionsCurriculum::modules(),
            ],
            [
                'slug' => 'data-analyst-ds-track',
                'order_index' => 7,
                'title' => ['en' => 'Data Analyst & Data Science Track', 'id' => 'Jalur Data Analyst & Data Science'],
                'description' => [
                    'en' => 'Clean messy strings, deduplicate telemetry, parse JSONB, fill date gaps with GENERATE_SERIES, and build funnels, cohorts, RFM, A/B tests, and ML features.',
                    'id' => 'Bersihkan teks kotor, deduplikasi log, olah JSONB, isi celah tanggal GENERATE_SERIES, serta bangun funnel, kohort, RFM, uji A/B, dan fitur ML.',
                ],
                'default_dataset' => 'nusatech_commerce',
                'modules' => Level7DataAnalystDsCurriculum::modules(),
            ],
        ];

        $keptLevelSlugs = [];
        $keptModuleSlugs = [];
        $keptLessonSlugs = [];

        foreach ($levelBlueprints as $levelData) {
            $keptLevelSlugs[] = $levelData['slug'];

            $level = Level::query()->updateOrCreate(
                ['slug' => $levelData['slug']],
                [
                    'order_index' => $levelData['order_index'],
                    'title' => $levelData['title'],
                    'description' => $levelData['description'],
                    'is_published' => true,
                ]
            );

            $defaultDataset = $datasets->get($levelData['default_dataset']);
            if (! $defaultDataset) {
                throw new \RuntimeException("Missing dataset [{$levelData['default_dataset']}] for level [{$levelData['slug']}].");
            }

            foreach ($levelData['modules'] as $moduleIndex => $moduleData) {
                $keptModuleSlugs[] = $moduleData['slug'];

                $module = Module::query()->updateOrCreate(
                    ['slug' => $moduleData['slug']],
                    [
                        'level_id' => $level->id,
                        'order_index' => $moduleData['order_index'] ?? ($moduleIndex + 1),
                        'title' => $moduleData['title'],
                        'description' => $moduleData['description'],
                        'is_published' => true,
                    ]
                );

                foreach ($moduleData['lessons'] as $lessonIndex => $lessonData) {
                    $keptLessonSlugs[] = $lessonData['slug'];
                    $datasetSlug = $lessonData['dataset'] ?? $levelData['default_dataset'];
                    $lessonDataset = $datasets->get($datasetSlug);

                    if (! $lessonDataset) {
                        throw new \RuntimeException("Missing dataset [{$datasetSlug}] for lesson [{$lessonData['slug']}].");
                    }

                    $lessonData['order_index'] ??= ($lessonIndex + 1);
                    $this->seedLesson($module, $lessonDataset, $lessonData);
                }
            }
        }

        // Remove obsolete curriculum rows cleanly so re-seeding keeps exact parity
        Lesson::query()->whereNotIn('slug', $keptLessonSlugs)->delete();
        Module::query()->whereNotIn('slug', $keptModuleSlugs)->delete();
        Level::query()->whereNotIn('slug', $keptLevelSlugs)->delete();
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

        $exercises = $data['exercises'] ?? [$data['exercise']];
        foreach ($exercises as $idx => $exerciseData) {
            $order = $idx + 1;
            Exercise::query()->updateOrCreate(
                ['lesson_id' => $lesson->id, 'order_index' => $order],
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
        }

        Exercise::query()
            ->where('lesson_id', $lesson->id)
            ->where('order_index', '>', count($exercises))
            ->delete();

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

        QuizQuestion::query()
            ->where('lesson_id', $lesson->id)
            ->where('order_index', '>', count($data['quizzes']))
            ->delete();
    }
}
