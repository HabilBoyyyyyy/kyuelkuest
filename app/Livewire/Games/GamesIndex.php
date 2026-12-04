<?php

declare(strict_types=1);

namespace App\Livewire\Games;

use App\Enums\GameType;
use App\Models\GameCase;
use App\Services\LocalizationService;
use App\Services\SqlSchemaIntrospector;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.kyuelkuest')]
class GamesIndex extends Component
{
    public function render(LocalizationService $loc, SqlSchemaIntrospector $introspector): View
    {
        $user = auth()->user();
        $locale = app()->getLocale();

        $cases = GameCase::query()
            ->with(['level', 'dataset'])
            ->withCount('steps')
            ->where('is_published', true)
            ->where('game_type', GameType::Detective)
            ->orderBy('id')
            ->get();

        $progressByCase = $user->gameProgress()
            ->get()
            ->keyBy('game_case_id');

        $solvedCount = 0;
        $crackedClues = 0;
        $totalClues = 0;
        $totalCaseXp = 0;

        $detectiveCards = $cases->map(function (GameCase $case) use (
            $progressByCase,
            $loc,
            $introspector,
            $locale,
            &$solvedCount,
            &$crackedClues,
            &$totalClues,
            &$totalCaseXp
        ): array {
            $progress = $progressByCase->get($case->id);
            $status = $progress?->status ?? 'not_started';
            $totalSteps = max(1, (int) $case->steps_count);
            $currentStep = min((int) ($progress?->current_step_order ?? 1), $totalSteps);
            $solvedChapters = $status === 'completed' ? $totalSteps : max(0, $currentStep - 1);

            $totalClues += $totalSteps;
            $crackedClues += $solvedChapters;
            if ($status === 'completed') {
                $solvedCount++;
                $totalCaseXp += (int) ($progress?->xp_awarded ?: $case->xp_reward);
            }

            $parsedSchema = $case->dataset
                ? $introspector->parseSchema($case->dataset->setup_sql, $case->dataset->schema_preview_json)
                : ['tables' => [], 'relationships' => []];

            $bestSeconds = $progress?->best_time_seconds !== null ? (int) $progress->best_time_seconds : null;

            return [
                'id' => $case->id,
                'slug' => $case->slug,
                'title' => $loc->pick($case->title, $locale),
                'story_intro_html' => $this->formatInlineCode($loc->pick($case->story_intro, $locale)),
                'level_title' => $case->level ? $loc->pick($case->level->title, $locale) : null,
                'xp_reward' => (int) $case->xp_reward,
                'total_steps' => $totalSteps,
                'current_step' => $currentStep,
                'solved_chapters' => $solvedChapters,
                'status' => $status,
                'best_time_label' => $bestSeconds !== null ? $this->formatSeconds($bestSeconds) : null,
                'tables_count' => count($parsedSchema['tables']),
                'mini_graph' => $this->buildMiniGraph($parsedSchema['tables'], $parsedSchema['relationships']),
            ];
        })->all();

        $totalCases = count($detectiveCards);
        $rankKey = match (true) {
            $totalCases > 0 && $solvedCount >= $totalCases => 'games.rank_master',
            $solvedCount >= 2 => 'games.rank_investigator',
            $solvedCount >= 1 => 'games.rank_analyst',
            default => 'games.rank_rookie',
        };

        return view('livewire.games.games-index', [
            'detectiveCards' => $detectiveCards,
            'agencyStats' => [
                'solvedCount' => $solvedCount,
                'totalCases' => $totalCases,
                'crackedClues' => $crackedClues,
                'totalClues' => $totalClues,
                'totalCaseXp' => $totalCaseXp,
                'rankLabel' => __($rankKey),
            ],
        ])->title(__('games.hub_title'));
    }

    private function formatInlineCode(string $text): string
    {
        $escaped = e($text);

        return preg_replace(
            '/`([^`]+)`/',
            '<code class="rounded border border-border bg-bg px-1.5 py-0.5 font-mono text-xs font-semibold text-game" translate="no">$1</code>',
            $escaped
        ) ?? $escaped;
    }

    private function formatSeconds(int $seconds): string
    {
        return sprintf('%02d:%02d', intdiv($seconds, 60), $seconds % 60);
    }

    /**
     * Build a compact horizontal node+edge diagram inside a 280x58 viewBox for case cards.
     *
     * @param  array<int, array<string, mixed>>  $tables
     * @param  array<int, array{fromTable: string, fromCol: string, toTable: string, toCol: string}>  $relationships
     * @return array{nodes: array<int, array<string, mixed>>, edges: array<int, string>}
     */
    private function buildMiniGraph(array $tables, array $relationships): array
    {
        $displayTables = array_slice($tables, 0, 4);
        $count = count($displayTables);
        if ($count === 0) {
            return ['nodes' => [], 'edges' => []];
        }

        $canvasW = 280;
        $nodeW = $count >= 4 ? 62 : 76;
        $gap = $count > 1 ? max(8, (int) floor(($canvasW - 12 - ($count * $nodeW)) / ($count - 1))) : 0;
        $totalW = ($count * $nodeW) + (max(0, $count - 1) * min($gap, 20));
        $startX = (int) floor(($canvasW - $totalW) / 2);

        $nodes = [];
        $byTable = [];
        foreach ($displayTables as $idx => $tbl) {
            $name = (string) ($tbl['table'] ?? '');
            $x = $startX + ($idx * ($nodeW + min($gap, 20)));
            $node = [
                'table' => $name,
                'label' => Str::limit($name, $count >= 4 ? 9 : 11, '..'),
                'x' => $x,
                'y' => 24,
                'w' => $nodeW,
                'h' => 26,
                'cx' => $x + (int) floor($nodeW / 2),
            ];
            $nodes[] = $node;
            $byTable[$name] = $node;
        }

        $edges = [];
        foreach ($relationships as $rel) {
            $from = $byTable[$rel['fromTable']] ?? null;
            $to = $byTable[$rel['toTable']] ?? null;
            if (! $from || ! $to) {
                continue;
            }
            $x1 = $from['cx'];
            $x2 = $to['cx'];
            $midX = (int) round(($x1 + $x2) / 2);
            $edges[] = "M {$x1} 24 Q {$midX} 4 {$x2} 24";
        }

        return [
            'nodes' => $nodes,
            'edges' => $edges,
        ];
    }
}
