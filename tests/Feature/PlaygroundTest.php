<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\LicenseType;
use App\Livewire\Playground\SqlPlayground;
use App\Livewire\Playground\StandalonePlayground;
use App\Models\Dataset;
use App\Models\User;
use Database\Seeders\DatasetSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PDO;
use Tests\TestCase;

class PlaygroundTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_from_playground(): void
    {
        $this->get(route('playground'))->assertRedirect(route('login'));
    }

    public function test_seeded_playground_renders_svg_pipeline_erd_and_recipes_in_en_and_id(): void
    {
        $this->seed([DatasetSeeder::class]);

        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('playground'));
        $response->assertOk();
        $response->assertSee('SQL Playground');
        $response->assertSee('PostgreSQL Query Pipeline');
        $response->assertSee('Dataset Relationship Map');
        $response->assertSee('Starter SQL Recipes');
        $response->assertSee('Run Starter Query');
        $response->assertSee('PG17');
        $response->assertDontSee('SANDBOX / POSTGRESQL 17 (WASM)');

        $this->post(route('locale.switch', 'id'));
        $idResponse = $this->get(route('playground'));
        $idResponse->assertOk();
        $idResponse->assertSee('Alur Eksekusi Query PostgreSQL');
        $idResponse->assertSee('Peta Relasi Dataset');
        $idResponse->assertSee('Resep SQL Siap Pakai');
        $idResponse->assertSee('Jalankan Query Awal');
    }

    public function test_switching_dataset_updates_erd_recipes_and_dynamic_starter_sql(): void
    {
        $this->seed([DatasetSeeder::class]);

        $user = User::factory()->create();
        $this->actingAs($user);

        $kopiDataset = Dataset::query()->where('slug', 'kopi_nusantara_shop')->firstOrFail();

        Livewire::test(StandalonePlayground::class)
            ->assertSee('students')
            ->call('selectDataset', $kopiDataset->id)
            ->assertSet('selectedDatasetId', $kopiDataset->id)
            ->assertSee('menu_items')
            ->assertSee('order_items')
            ->assertSee('Join orders')
            ->assertSee('SELECT * FROM menu_items LIMIT 10;', false)
            ->assertDontSee('SELECT * FROM students LIMIT 10;', false);
    }

    public function test_all_starter_recipes_and_erd_join_queries_execute_cleanly_against_every_dataset(): void
    {
        $this->seed([DatasetSeeder::class]);

        $user = User::factory()->create();
        $this->actingAs($user);

        $datasets = Dataset::query()->orderBy('id')->get();
        $this->assertCount(11, $datasets);

        foreach ($datasets as $dataset) {
            $pdo = new PDO('sqlite::memory:');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->exec($dataset->setup_sql);

            $component = Livewire::test(StandalonePlayground::class)
                ->call('selectDataset', $dataset->id);

            /** @var array<int, array{title: string, badge: string, sql: string}> $recipes */
            $recipes = $component->viewData('recipes');
            /** @var array<int, array{joinSql: string}> $erdEdges */
            $erdEdges = $component->viewData('erdEdges');
            /** @var array<int, array{table: string}> $erdNodes */
            $erdNodes = $component->viewData('erdNodes');

            $this->assertCount(3, $recipes, "Dataset {$dataset->slug} should expose 3 recipes.");

            foreach ($recipes as $recipe) {
                $rows = $pdo->query($recipe['sql'])->fetchAll(PDO::FETCH_ASSOC);
                $this->assertNotEmpty($rows, "Recipe '{$recipe['title']}' failed or returned empty on {$dataset->slug}");
            }

            foreach ($erdEdges as $edge) {
                $rows = $pdo->query($edge['joinSql'])->fetchAll(PDO::FETCH_ASSOC);
                $this->assertNotEmpty($rows, "ERD join query returned empty on {$dataset->slug}");
            }

            foreach ($erdNodes as $node) {
                $rows = $pdo->query("SELECT * FROM {$node['table']} LIMIT 10;")->fetchAll(PDO::FETCH_ASSOC);
                $this->assertNotEmpty($rows, "Preview query for {$node['table']} returned empty on {$dataset->slug}");
            }
        }
    }

    public function test_new_dataset_and_modified_schema_automatically_adapt_erd_and_recipes(): void
    {
        $this->seed([DatasetSeeder::class]);

        $user = User::factory()->create();
        $this->actingAs($user);

        $customSql = <<<'SQL'
CREATE TABLE clinics (
    id INT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    city VARCHAR(60) NOT NULL
);

CREATE TABLE doctors (
    id INT PRIMARY KEY,
    clinic_id INT NOT NULL REFERENCES clinics(id),
    full_name VARCHAR(100) NOT NULL,
    specialty VARCHAR(60) NOT NULL
);

CREATE TABLE visits (
    id INT PRIMARY KEY,
    doctor_id INT NOT NULL,
    visit_type VARCHAR(40) NOT NULL,
    fee_idr INT NOT NULL,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id)
);

ALTER TABLE visits ADD COLUMN notes TEXT;

INSERT INTO clinics (id, name, city) VALUES (1, 'Klinik Sehat', 'Jakarta');
INSERT INTO doctors (id, clinic_id, full_name, specialty) VALUES (10, 1, 'Dr. Maya', 'General');
INSERT INTO visits (id, doctor_id, visit_type, fee_idr, notes) VALUES (100, 10, 'checkup', 150000, 'Follow-up');
SQL;

        $customDataset = Dataset::query()->create([
            'slug' => 'custom_clinic',
            'name' => 'Clinic Care',
            'license_type' => LicenseType::OriginalSynthetic,
            'source_url' => null,
            'attribution_text' => 'Custom schema test dataset.',
            'setup_sql' => $customSql,
            'schema_preview_json' => [],
        ]);

        $pdoCustom = new PDO('sqlite::memory:');
        $pdoCustom->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdoCustom->exec($customSql);

        $customComponent = Livewire::test(StandalonePlayground::class)
            ->call('selectDataset', $customDataset->id)
            ->assertSee('clinics')
            ->assertSee('doctors')
            ->assertSee('visits')
            ->assertSee('SELECT * FROM clinics LIMIT 10;', false);

        /** @var array<int, array{joinSql: string}> $customEdges */
        $customEdges = $customComponent->viewData('erdEdges');
        $this->assertCount(2, $customEdges);

        /** @var array<int, array{title: string, sql: string}> $customRecipes */
        $customRecipes = $customComponent->viewData('recipes');
        $this->assertCount(3, $customRecipes);
        foreach ($customRecipes as $recipe) {
            $rows = $pdoCustom->query($recipe['sql'])->fetchAll(PDO::FETCH_ASSOC);
            $this->assertNotEmpty($rows, "Custom recipe '{$recipe['title']}' returned empty.");
        }

        $library = Dataset::query()->where('slug', 'campus_library')->firstOrFail();
        $modifiedSql = str_replace(
            [
                'major VARCHAR(60)',
                'INSERT INTO students (id, name, email, major, enrollment_year, gpa, is_active, advisor_note)',
                'category VARCHAR(50)',
                'INSERT INTO books (id, author_id, isbn, title, author, category, published_year, available_copies)',
                'loan_date DATE',
                'INSERT INTO loans (id, student_id, book_id, loan_date, due_date, returned, fine_idr)',
            ],
            [
                'department VARCHAR(60)',
                'INSERT INTO students (id, name, email, department, enrollment_year, gpa, is_active, advisor_note)',
                'genre VARCHAR(50)',
                'INSERT INTO books (id, author_id, isbn, title, author, genre, published_year, available_copies)',
                'borrowed_on DATE',
                'INSERT INTO loans (id, student_id, book_id, borrowed_on, due_date, returned, fine_idr)',
            ],
            $library->setup_sql
        );
        $library->update(['setup_sql' => $modifiedSql]);

        $pdoModified = new PDO('sqlite::memory:');
        $pdoModified->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdoModified->exec($modifiedSql);

        $modifiedComponent = Livewire::test(StandalonePlayground::class)
            ->call('selectDataset', $library->id)
            ->assertSee('department');

        /** @var array<int, array{title: string, sql: string}> $modifiedRecipes */
        $modifiedRecipes = $modifiedComponent->viewData('recipes');
        foreach ($modifiedRecipes as $recipe) {
            $this->assertStringNotContainsString('major', $recipe['sql']);
            $this->assertStringNotContainsString('category', $recipe['sql']);
            $this->assertStringNotContainsString('loan_date', $recipe['sql']);
            $rows = $pdoModified->query($recipe['sql'])->fetchAll(PDO::FETCH_ASSOC);
            $this->assertNotEmpty($rows, "Modified schema recipe '{$recipe['title']}' failed.");
        }

        $workbenchComponent = Livewire::test(SqlPlayground::class, ['datasetId' => $library->id]);
        /** @var array<int, array{table: string, columns: array<int, array{name: string}>}> $workbenchTables */
        $workbenchTables = $workbenchComponent->viewData('schemaTables');

        $studentCols = array_column(collect($workbenchTables)->firstWhere('table', 'students')['columns'] ?? [], 'name');
        $bookCols = array_column(collect($workbenchTables)->firstWhere('table', 'books')['columns'] ?? [], 'name');
        $loanCols = array_column(collect($workbenchTables)->firstWhere('table', 'loans')['columns'] ?? [], 'name');

        $this->assertContains('department', $studentCols);
        $this->assertNotContains('major', $studentCols);
        $this->assertContains('genre', $bookCols);
        $this->assertNotContains('category', $bookCols);
        $this->assertContains('borrowed_on', $loanCols);
        $this->assertNotContains('loan_date', $loanCols);
    }
}
