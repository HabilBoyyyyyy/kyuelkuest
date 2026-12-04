<?php

declare(strict_types=1);

namespace App\Services;

class SqlSchemaIntrospector
{
    /**
     * Reserved two/three-letter SQL keywords avoided as automatic table aliases.
     *
     * @var array<int, string>
     */
    private const RESERVED_ALIASES = ['as', 'at', 'by', 'do', 'if', 'in', 'is', 'of', 'on', 'or', 'to'];

    /**
     * Parse CREATE TABLE and ALTER TABLE statements into normalized tables and FK relationships.
     *
     * @param  array<int, array<string, mixed>>|null  $fallbackTables
     * @return array{
     *     tables: array<int, array{table: string, columns: array<int, array<string, string>>}>,
     *     relationships: array<int, array{fromTable: string, fromCol: string, toTable: string, toCol: string}>
     * }
     */
    public function parseSchema(string $setupSql, ?array $fallbackTables = null): array
    {
        $cleanSql = $this->stripComments($setupSql);
        $tablesByName = [];
        $tableOrder = [];
        $relationships = [];
        $relationshipKeys = [];

        $addRelationship = static function (string $fromTable, string $fromCol, string $toTable, string $toCol) use (&$relationships, &$relationshipKeys): void {
            $key = strtolower("{$fromTable}.{$fromCol}->{$toTable}.{$toCol}");
            if (isset($relationshipKeys[$key])) {
                return;
            }
            $relationshipKeys[$key] = true;
            $relationships[] = [
                'fromTable' => $fromTable,
                'fromCol' => $fromCol,
                'toTable' => $toTable,
                'toCol' => $toCol,
            ];
        };

        $markColumnKey = static function (array &$tableEntry, string $colName, string $key): void {
            foreach ($tableEntry['columns'] as &$col) {
                if (strcasecmp($col['name'], $colName) === 0) {
                    if (($col['key'] ?? null) !== 'PK' || $key === 'PK') {
                        $col['key'] = $key;
                    }
                    break;
                }
            }
            unset($col);
        };

        foreach ($this->splitStatements($cleanSql) as $statement) {
            if (preg_match('/^\s*CREATE\s+TABLE\s+(?:IF\s+NOT\s+EXISTS\s+)?(?:[a-zA-Z0-9_]+\.)?"?([a-zA-Z0-9_]+)"?\s*\(/i', $statement, $m, PREG_OFFSET_CAPTURE)) {
                $tableName = $m[1][0];
                $openParenPos = strpos($statement, '(', (int) $m[0][1]);
                if ($openParenPos === false) {
                    continue;
                }

                $body = $this->extractBalancedBody($statement, $openParenPos);
                if ($body === null) {
                    continue;
                }

                if (! isset($tablesByName[$tableName])) {
                    $tablesByName[$tableName] = [
                        'table' => $tableName,
                        'columns' => [],
                    ];
                    $tableOrder[] = $tableName;
                }

                foreach ($this->splitTopLevelItems($body) as $item) {
                    $item = trim($item);
                    if ($item === '') {
                        continue;
                    }

                    if (preg_match('/^(?:CONSTRAINT\s+"?[a-zA-Z0-9_]+"?\s+)?PRIMARY\s+KEY\s*\(([^)]+)\)/i', $item, $pkMatch)) {
                        $pkCols = array_map(
                            static fn (string $c): string => trim($c, " \t\n\r\0\x0B\""),
                            explode(',', $pkMatch[1])
                        );
                        foreach ($pkCols as $pkCol) {
                            if ($pkCol !== '') {
                                $markColumnKey($tablesByName[$tableName], $pkCol, 'PK');
                            }
                        }

                        continue;
                    }

                    if (preg_match('/^(?:CONSTRAINT\s+"?[a-zA-Z0-9_]+"?\s+)?FOREIGN\s+KEY\s*\(\s*"?([a-zA-Z0-9_]+)"?\s*\)\s+REFERENCES\s+(?:[a-zA-Z0-9_]+\.)?"?([a-zA-Z0-9_]+)"?\s*\(\s*"?([a-zA-Z0-9_]+)"?\s*\)/i', $item, $fkMatch)) {
                        $markColumnKey($tablesByName[$tableName], $fkMatch[1], 'FK');
                        $addRelationship($tableName, $fkMatch[1], $fkMatch[2], $fkMatch[3]);

                        continue;
                    }

                    if (preg_match('/^(?:CONSTRAINT\s+|CHECK\s*\(|UNIQUE\b|EXCLUDE\b|LIKE\b)/i', $item)) {
                        continue;
                    }

                    if (preg_match('/^"?([a-zA-Z0-9_]+)"?\s+([a-zA-Z0-9_]+(?:\s*\([^)]+\))?(?:\s+(?:PRECISION|VARYING))?)(.*)$/is', $item, $colMatch)) {
                        $colName = $colMatch[1];
                        $colType = strtoupper(preg_replace('/\s+/', ' ', trim($colMatch[2])) ?? $colMatch[2]);
                        $rest = $colMatch[3];

                        $colEntry = [
                            'name' => $colName,
                            'type' => $colType,
                        ];

                        if (preg_match('/\bPRIMARY\s+KEY\b/i', $rest)) {
                            $colEntry['key'] = 'PK';
                        }

                        if (preg_match('/\bREFERENCES\s+(?:[a-zA-Z0-9_]+\.)?"?([a-zA-Z0-9_]+)"?\s*\(\s*"?([a-zA-Z0-9_]+)"?\s*\)/i', $rest, $refMatch)) {
                            if (! isset($colEntry['key'])) {
                                $colEntry['key'] = 'FK';
                            }
                            $addRelationship($tableName, $colName, $refMatch[1], $refMatch[2]);
                        }

                        $tablesByName[$tableName]['columns'][] = $colEntry;
                    }
                }

                continue;
            }

            if (preg_match('/^\s*ALTER\s+TABLE\s+(?:ONLY\s+)?(?:[a-zA-Z0-9_]+\.)?"?([a-zA-Z0-9_]+)"?\s+ADD\s+(.+)$/is', $statement, $altMatch)) {
                $tableName = $altMatch[1];
                $clause = trim($altMatch[2]);

                if (! isset($tablesByName[$tableName])) {
                    continue;
                }

                if (preg_match('/^(?:CONSTRAINT\s+"?[a-zA-Z0-9_]+"?\s+)?FOREIGN\s+KEY\s*\(\s*"?([a-zA-Z0-9_]+)"?\s*\)\s+REFERENCES\s+(?:[a-zA-Z0-9_]+\.)?"?([a-zA-Z0-9_]+)"?\s*\(\s*"?([a-zA-Z0-9_]+)"?\s*\)/i', $clause, $fkMatch)) {
                    $markColumnKey($tablesByName[$tableName], $fkMatch[1], 'FK');
                    $addRelationship($tableName, $fkMatch[1], $fkMatch[2], $fkMatch[3]);

                    continue;
                }

                if (preg_match('/^(?:COLUMN\s+)?(?:IF\s+NOT\s+EXISTS\s+)?"?([a-zA-Z0-9_]+)"?\s+([a-zA-Z0-9_]+(?:\s*\([^)]+\))?(?:\s+(?:PRECISION|VARYING))?)(.*)$/is', $clause, $colMatch)) {
                    $colName = $colMatch[1];
                    $colType = strtoupper(preg_replace('/\s+/', ' ', trim($colMatch[2])) ?? $colMatch[2]);
                    $rest = $colMatch[3];

                    $colEntry = [
                        'name' => $colName,
                        'type' => $colType,
                    ];

                    if (preg_match('/\bPRIMARY\s+KEY\b/i', $rest)) {
                        $colEntry['key'] = 'PK';
                    }

                    if (preg_match('/\bREFERENCES\s+(?:[a-zA-Z0-9_]+\.)?"?([a-zA-Z0-9_]+)"?\s*\(\s*"?([a-zA-Z0-9_]+)"?\s*\)/i', $rest, $refMatch)) {
                        if (! isset($colEntry['key'])) {
                            $colEntry['key'] = 'FK';
                        }
                        $addRelationship($tableName, $colName, $refMatch[1], $refMatch[2]);
                    }

                    $exists = false;
                    foreach ($tablesByName[$tableName]['columns'] as $existing) {
                        if (strcasecmp($existing['name'], $colName) === 0) {
                            $exists = true;
                            break;
                        }
                    }
                    if (! $exists) {
                        $tablesByName[$tableName]['columns'][] = $colEntry;
                    }
                }
            }
        }

        $tables = [];
        foreach ($tableOrder as $tblName) {
            $tables[] = $tablesByName[$tblName];
        }

        if ($tables === [] && is_array($fallbackTables)) {
            $tables = $fallbackTables;
        }

        return [
            'tables' => $tables,
            'relationships' => $relationships,
        ];
    }

    /**
     * Build dynamic multi-row SVG ERD node and edge layout coordinates.
     *
     * @param  array<int, array<string, mixed>>  $tables
     * @param  array<int, array{fromTable: string, fromCol: string, toTable: string, toCol: string}>  $relationships
     * @return array{
     *     nodes: array<int, array<string, mixed>>,
     *     edges: array<int, array<string, mixed>>,
     *     width: int,
     *     height: int
     * }
     */
    public function buildErdLayout(array $tables, array $relationships): array
    {
        $validTables = array_values(array_filter(
            $tables,
            static fn (array $t): bool => is_string($t['table'] ?? null) && $t['table'] !== ''
        ));

        if ($validTables === []) {
            return [
                'nodes' => [],
                'edges' => [],
                'width' => 560,
                'height' => 250,
            ];
        }

        $depths = [];
        foreach ($validTables as $tbl) {
            $depths[$tbl['table']] = 0;
        }

        $maxPasses = count($validTables);
        for ($pass = 0; $pass < $maxPasses; $pass++) {
            $changed = false;
            foreach ($relationships as $rel) {
                $from = $rel['fromTable'];
                $to = $rel['toTable'];
                if (! isset($depths[$from], $depths[$to]) || $from === $to) {
                    continue;
                }

                $candidate = min($maxPasses - 1, $depths[$to] + 1);
                if ($candidate > $depths[$from]) {
                    $depths[$from] = $candidate;
                    $changed = true;
                }
            }
            if (! $changed) {
                break;
            }
        }

        $buckets = [];
        foreach ($validTables as $tbl) {
            $d = $depths[$tbl['table']] ?? 0;
            $buckets[$d][] = $tbl;
        }
        ksort($buckets);

        if (count($buckets) === 1 && count($validTables) >= 4) {
            $half = (int) ceil(count($validTables) / 2);
            $buckets = [
                0 => array_slice($validTables, 0, $half),
                1 => array_slice($validTables, $half),
            ];
        }

        $visualRows = [];
        foreach ($buckets as $bucketTables) {
            foreach (array_chunk($bucketTables, 4) as $chunk) {
                $visualRows[] = $chunk;
            }
        }

        $canvasW = 560;
        $nodeW = 148;
        $nodeH = 56;
        $topPad = 24;
        $rowPitch = 138;
        $rowCount = count($visualRows);
        $canvasH = max(250, ($topPad * 2) + (max(0, $rowCount - 1) * $rowPitch) + $nodeH);

        $nodes = [];
        $nodeByTable = [];

        foreach ($visualRows as $rowIdx => $row) {
            $count = count($row);
            $y = $topPad + ($rowIdx * $rowPitch);
            $actualW = $count > 2
                ? min($nodeW, (int) floor(($canvasW - 24 - (($count - 1) * 14)) / $count))
                : $nodeW;
            $gap = $count > 1
                ? min(28, max(12, (int) floor(($canvasW - 24 - ($count * $actualW)) / ($count - 1))))
                : 0;
            $totalW = ($count * $actualW) + (max(0, $count - 1) * $gap);
            $startX = (int) floor(($canvasW - $totalW) / 2);

            foreach ($row as $idx => $tbl) {
                $x = $startX + ($idx * ($actualW + $gap));
                $cols = is_array($tbl['columns'] ?? null) ? $tbl['columns'] : [];
                $colNames = array_map(
                    static fn (array $c): string => (string) ($c['name'] ?? ''),
                    array_slice($cols, 0, 3)
                );

                $node = [
                    'table' => (string) $tbl['table'],
                    'x' => $x,
                    'y' => $y,
                    'w' => $actualW,
                    'h' => $nodeH,
                    'cx' => $x + (int) floor($actualW / 2),
                    'cy' => $y + (int) floor($nodeH / 2),
                    'colCount' => count($cols),
                    'previewCols' => array_values(array_filter($colNames)),
                ];
                $nodes[] = $node;
                $nodeByTable[$node['table']] = $node;
            }
        }

        $edges = [];
        foreach ($relationships as $idx => $rel) {
            $from = $nodeByTable[$rel['fromTable']] ?? null;
            $to = $nodeByTable[$rel['toTable']] ?? null;
            if (! $from || ! $to) {
                continue;
            }

            if ($from['y'] === $to['y']) {
                $x1 = $to['cx'];
                $y1 = $to['y'];
                $x2 = $from['cx'];
                $y2 = $from['y'];
                $arcY = max(6, $y1 - 32);
                $path = "M {$x1} {$y1} C {$x1} {$arcY}, {$x2} {$arcY}, {$x2} {$y2}";
                $midX = (int) round(($x1 + $x2) / 2);
                $midY = (int) round($arcY + 8);
            } else {
                $fromBelow = $from['y'] > $to['y'];
                $x1 = $to['cx'];
                $y1 = $fromBelow ? $to['y'] + $to['h'] : $to['y'];
                $x2 = $from['cx'];
                $y2 = $fromBelow ? $from['y'] : $from['y'] + $from['h'];
                $cy1 = (int) round($y1 + (($y2 - $y1) * 0.45));
                $cy2 = (int) round($y1 + (($y2 - $y1) * 0.55));
                $path = "M {$x1} {$y1} C {$x1} {$cy1}, {$x2} {$cy2}, {$x2} {$y2}";
                $midX = (int) round(($x1 + $x2) / 2);
                $midY = (int) round(($y1 + $y2) / 2);
            }

            [$fromAlias, $toAlias] = $this->pairAliases($rel['fromTable'], $rel['toTable']);
            $joinSql = "SELECT {$fromAlias}.*, {$toAlias}.*\nFROM {$rel['fromTable']} AS {$fromAlias}\nJOIN {$rel['toTable']} AS {$toAlias} ON {$fromAlias}.{$rel['fromCol']} = {$toAlias}.{$rel['toCol']}\nLIMIT 12;\n";

            $edges[] = [
                'id' => "edge-{$idx}-{$rel['fromTable']}-{$rel['toTable']}",
                'fromTable' => $rel['fromTable'],
                'fromCol' => $rel['fromCol'],
                'toTable' => $rel['toTable'],
                'toCol' => $rel['toCol'],
                'path' => $path,
                'midX' => $midX,
                'midY' => $midY,
                'joinSql' => $joinSql,
            ];
        }

        return [
            'nodes' => $nodes,
            'edges' => $edges,
            'width' => $canvasW,
            'height' => $canvasH,
        ];
    }

    /**
     * Automatically synthesize up to 3 guaranteed-valid bilingual SQL starter recipes
     * directly from table definitions and FK relationships.
     *
     * @param  array<int, array<string, mixed>>  $tables
     * @param  array<int, array{fromTable: string, fromCol: string, toTable: string, toCol: string}>  $relationships
     * @return array<int, array{title: string, badge: string, sql: string}>
     */
    public function buildRecipes(array $tables, array $relationships, string $locale): array
    {
        if ($tables === []) {
            return [];
        }

        $isId = $locale === 'id';
        $tableMap = [];
        foreach ($tables as $tbl) {
            if (! empty($tbl['table'])) {
                $tableMap[(string) $tbl['table']] = $tbl;
            }
        }

        $validRels = array_values(array_filter(
            $relationships,
            static fn (array $r): bool => isset($tableMap[$r['fromTable']], $tableMap[$r['toTable']])
        ));

        $recipes = [];
        $firstTable = (string) ($tables[0]['table'] ?? 'students');

        // Recipe 1: Human-readable FK JOIN (or ranked preview when no FKs exist)
        if ($validRels !== []) {
            $rel = $validRels[0];
            $childTbl = $tableMap[$rel['fromTable']];
            $parentTbl = $tableMap[$rel['toTable']];
            [$cAlias, $pAlias] = $this->pairAliases($rel['fromTable'], $rel['toTable']);

            $cPk = $this->findPrimaryKey($childTbl);
            $cDetails = $this->findDetailColumns($childTbl, 2);
            $pLabel = $this->findLabelColumn($parentTbl);

            $selectedNames = [$cPk];
            $selectExprs = ["{$cAlias}.{$cPk}"];

            $pColExpr = in_array($pLabel, $selectedNames, true) || in_array($pLabel, $cDetails, true)
                ? "{$pAlias}.{$pLabel} AS {$rel['toTable']}_{$pLabel}"
                : "{$pAlias}.{$pLabel}";
            $selectExprs[] = $pColExpr;

            foreach ($cDetails as $colName) {
                $selectExprs[] = "{$cAlias}.{$colName}";
            }

            $recipes[] = [
                'title' => $isId
                    ? "Gabung {$rel['fromTable']} & {$rel['toTable']}"
                    : "Join {$rel['fromTable']} & {$rel['toTable']}",
                'badge' => 'JOIN',
                'sql' => 'SELECT '.implode(', ', $selectExprs)."\nFROM {$rel['fromTable']} AS {$cAlias}\nJOIN {$rel['toTable']} AS {$pAlias} ON {$cAlias}.{$rel['fromCol']} = {$pAlias}.{$rel['toCol']}\nLIMIT 12;\n",
            ];
        } else {
            $firstTbl = $tables[0];
            $numCol = $this->findNumericColumn($firstTbl);
            $sql = $numCol
                ? "SELECT *\nFROM {$firstTable}\nORDER BY {$numCol} DESC\nLIMIT 10;\n"
                : "SELECT *\nFROM {$firstTable}\nLIMIT 10;\n";

            $recipes[] = [
                'title' => $isId ? "Pratinjau {$firstTable}" : "Preview {$firstTable}",
                'badge' => $numCol ? 'ORDER BY' : 'SELECT',
                'sql' => $sql,
            ];
        }

        // Recipe 2: Type-safe GROUP BY summary across best categorical column
        $groupCandidate = $this->findBestGroupColumn($tables);
        if ($groupCandidate !== null) {
            $gTable = $groupCandidate['table'];
            $gCol = $groupCandidate['column'];
            $numCol = $this->findNumericColumn($tableMap[$gTable]);

            if ($numCol !== null) {
                $isSumMetric = (bool) preg_match('/amount|total|quantity|count|qty|item_count/i', $numCol);
                $aggExpr = $isSumMetric
                    ? "SUM({$numCol}) AS total_{$numCol}"
                    : "ROUND(AVG({$numCol})) AS avg_{$numCol}";
                $recipes[] = [
                    'title' => $isId ? "Ringkasan per {$gCol}" : "Summary by {$gCol}",
                    'badge' => 'GROUP BY',
                    'sql' => "SELECT {$gCol}, COUNT(*) AS total_rows, {$aggExpr}\nFROM {$gTable}\nGROUP BY {$gCol}\nORDER BY total_rows DESC;\n",
                ];
            } else {
                $recipes[] = [
                    'title' => $isId ? "Ringkasan per {$gCol}" : "Summary by {$gCol}",
                    'badge' => 'GROUP BY',
                    'sql' => "SELECT {$gCol}, COUNT(*) AS total_rows\nFROM {$gTable}\nGROUP BY {$gCol}\nORDER BY total_rows DESC;\n",
                ];
            }
        } else {
            $recipes[] = [
                'title' => $isId ? "Hitung baris {$firstTable}" : "Count rows in {$firstTable}",
                'badge' => 'COUNT',
                'sql' => "SELECT COUNT(*) AS total_rows\nFROM {$firstTable};\n",
            ];
        }

        // Recipe 3: Parent-side LEFT JOIN aggregation (or table listing fallback)
        if ($validRels !== []) {
            $rel = count($validRels) > 1 ? $validRels[1] : $validRels[0];
            $parentTbl = $tableMap[$rel['toTable']];
            $childTbl = $tableMap[$rel['fromTable']];
            [$cAlias, $pAlias] = $this->pairAliases($rel['fromTable'], $rel['toTable']);

            $pPk = $this->findPrimaryKey($parentTbl);
            $pLabel = $this->findLabelColumn($parentTbl);
            $cPk = $this->findPrimaryKey($childTbl);

            $selectGroupCols = $pPk === $pLabel
                ? "{$pAlias}.{$pLabel}"
                : "{$pAlias}.{$pPk}, {$pAlias}.{$pLabel}";

            $recipes[] = [
                'title' => $isId
                    ? "Jumlah {$rel['fromTable']} per {$rel['toTable']}"
                    : "Count {$rel['fromTable']} per {$rel['toTable']}",
                'badge' => 'COUNT',
                'sql' => "SELECT {$pAlias}.{$pLabel}, COUNT({$cAlias}.{$cPk}) AS total_{$rel['fromTable']}\nFROM {$rel['toTable']} AS {$pAlias}\nLEFT JOIN {$rel['fromTable']} AS {$cAlias} ON {$cAlias}.{$rel['fromCol']} = {$pAlias}.{$rel['toCol']}\nGROUP BY {$selectGroupCols}\nORDER BY total_{$rel['fromTable']} DESC\nLIMIT 10;\n",
            ];
        } else {
            $recipes[] = [
                'title' => $isId ? 'Daftar tabel aktif' : 'List dataset tables',
                'badge' => 'PG',
                'sql' => "SELECT table_name\nFROM information_schema.tables\nWHERE table_schema = 'public'\nORDER BY table_name;\n",
            ];
        }

        return $recipes;
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function pairAliases(string $fromTable, string $toTable): array
    {
        $makeAlias = static function (string $table): string {
            $parts = array_values(array_filter(explode('_', strtolower($table))));
            $initials = implode('', array_map(static fn (string $part): string => $part[0], $parts));

            return $initials !== '' ? $initials : 't';
        };

        $fromAlias = $makeAlias($fromTable);
        $toAlias = $makeAlias($toTable);

        if (
            $fromAlias === $toAlias
            || in_array($fromAlias, self::RESERVED_ALIASES, true)
            || in_array($toAlias, self::RESERVED_ALIASES, true)
        ) {
            return ['t1', 't2'];
        }

        return [$fromAlias, $toAlias];
    }

    /**
     * @param  array<string, mixed>  $table
     */
    private function findPrimaryKey(array $table): string
    {
        $cols = is_array($table['columns'] ?? null) ? $table['columns'] : [];
        foreach ($cols as $col) {
            if (($col['key'] ?? null) === 'PK') {
                return (string) $col['name'];
            }
        }

        return (string) ($cols[0]['name'] ?? 'id');
    }

    /**
     * @param  array<string, mixed>  $table
     */
    private function findLabelColumn(array $table): string
    {
        $cols = is_array($table['columns'] ?? null) ? $table['columns'] : [];
        foreach ($cols as $col) {
            $name = (string) ($col['name'] ?? '');
            if (preg_match('/^(full_name|name|title|label|room_name|destination|sku)$/i', $name)) {
                return $name;
            }
        }

        foreach ($cols as $col) {
            $key = $col['key'] ?? null;
            $type = strtoupper((string) ($col['type'] ?? ''));
            if ($key !== 'PK' && $key !== 'FK' && preg_match('/VARCHAR|TEXT|CHAR/i', $type)) {
                return (string) $col['name'];
            }
        }

        return $this->findPrimaryKey($table);
    }

    /**
     * @param  array<string, mixed>  $table
     * @return array<int, string>
     */
    private function findDetailColumns(array $table, int $limit = 2): array
    {
        $cols = is_array($table['columns'] ?? null) ? $table['columns'] : [];
        $picked = [];

        foreach ($cols as $col) {
            $key = $col['key'] ?? null;
            $type = strtoupper((string) ($col['type'] ?? ''));
            if ($key === 'PK' || $key === 'FK' || str_contains($type, 'JSON')) {
                continue;
            }
            $picked[] = (string) $col['name'];
            if (count($picked) >= $limit) {
                break;
            }
        }

        return $picked;
    }

    /**
     * @param  array<string, mixed>  $table
     */
    private function findNumericColumn(array $table): ?string
    {
        $cols = is_array($table['columns'] ?? null) ? $table['columns'] : [];
        foreach ($cols as $col) {
            $key = $col['key'] ?? null;
            $type = strtoupper((string) ($col['type'] ?? ''));
            if ($key === 'PK' || $key === 'FK') {
                continue;
            }
            if (preg_match('/\b(INT|INTEGER|BIGINT|SMALLINT|NUMERIC|DECIMAL|REAL|DOUBLE|FLOAT)\b/i', $type)) {
                return (string) $col['name'];
            }
        }

        return null;
    }

    /**
     * @param  array<int, array<string, mixed>>  $tables
     * @return array{table: string, column: string}|null
     */
    private function findBestGroupColumn(array $tables): ?array
    {
        $best = null;
        $bestScore = -1;

        foreach ($tables as $tbl) {
            $tableName = (string) ($tbl['table'] ?? '');
            $cols = is_array($tbl['columns'] ?? null) ? $tbl['columns'] : [];
            $hasNum = $this->findNumericColumn($tbl) !== null;

            foreach ($cols as $col) {
                $key = $col['key'] ?? null;
                $name = (string) ($col['name'] ?? '');
                $type = strtoupper((string) ($col['type'] ?? ''));

                if ($key === 'PK' || $key === 'FK') {
                    continue;
                }
                if (! preg_match('/VARCHAR|TEXT|CHAR|BOOLEAN/i', $type)) {
                    continue;
                }
                if (preg_match('/email|sku|note|password|token/i', $name)) {
                    continue;
                }

                $score = 1;
                if (preg_match('/category|major|status|tier|type|department|zone|city|segment|role|event_name|payment_method|room_name|genre/i', $name)) {
                    $score += 10;
                }
                if ($hasNum) {
                    $score += 3;
                }
                if (preg_match('/VARCHAR|TEXT|CHAR/i', $type)) {
                    $score += 2;
                }

                if ($score > $bestScore) {
                    $bestScore = $score;
                    $best = [
                        'table' => $tableName,
                        'column' => $name,
                    ];
                }
            }
        }

        return $best;
    }

    private function stripComments(string $sql): string
    {
        $len = strlen($sql);
        $out = '';
        $inSingle = false;
        $inDouble = false;

        for ($i = 0; $i < $len; $i++) {
            $ch = $sql[$i];
            $next = $i + 1 < $len ? $sql[$i + 1] : '';

            if (! $inDouble && $ch === "'") {
                $out .= $ch;
                if ($inSingle && $next === "'") {
                    $out .= $next;
                    $i++;
                } else {
                    $inSingle = ! $inSingle;
                }

                continue;
            }

            if (! $inSingle && $ch === '"') {
                $out .= $ch;
                $inDouble = ! $inDouble;

                continue;
            }

            if (! $inSingle && ! $inDouble) {
                if ($ch === '-' && $next === '-') {
                    while ($i < $len && $sql[$i] !== "\n") {
                        $i++;
                    }
                    $out .= "\n";

                    continue;
                }

                if ($ch === '/' && $next === '*') {
                    $i += 2;
                    while ($i < $len - 1 && ! ($sql[$i] === '*' && $sql[$i + 1] === '/')) {
                        $i++;
                    }
                    $i++;

                    continue;
                }
            }

            $out .= $ch;
        }

        return $out;
    }

    /**
     * @return array<int, string>
     */
    private function splitStatements(string $sql): array
    {
        $statements = [];
        $buf = '';
        $len = strlen($sql);
        $inSingle = false;
        $inDouble = false;

        for ($i = 0; $i < $len; $i++) {
            $ch = $sql[$i];
            $next = $i + 1 < $len ? $sql[$i + 1] : '';

            if (! $inDouble && $ch === "'") {
                $buf .= $ch;
                if ($inSingle && $next === "'") {
                    $buf .= $next;
                    $i++;
                } else {
                    $inSingle = ! $inSingle;
                }

                continue;
            }

            if (! $inSingle && $ch === '"') {
                $buf .= $ch;
                $inDouble = ! $inDouble;

                continue;
            }

            if (! $inSingle && ! $inDouble && $ch === ';') {
                $trimmed = trim($buf);
                if ($trimmed !== '') {
                    $statements[] = $trimmed;
                }
                $buf = '';

                continue;
            }

            $buf .= $ch;
        }

        $tail = trim($buf);
        if ($tail !== '') {
            $statements[] = $tail;
        }

        return $statements;
    }

    private function extractBalancedBody(string $sql, int $openParenPos): ?string
    {
        $len = strlen($sql);
        $depth = 0;
        $inSingle = false;
        $inDouble = false;

        for ($i = $openParenPos; $i < $len; $i++) {
            $ch = $sql[$i];
            $next = $i + 1 < $len ? $sql[$i + 1] : '';

            if (! $inDouble && $ch === "'") {
                if ($inSingle && $next === "'") {
                    $i++;
                } else {
                    $inSingle = ! $inSingle;
                }

                continue;
            }

            if (! $inSingle && $ch === '"') {
                $inDouble = ! $inDouble;

                continue;
            }

            if ($inSingle || $inDouble) {
                continue;
            }

            if ($ch === '(') {
                $depth++;
            } elseif ($ch === ')') {
                $depth--;
                if ($depth === 0) {
                    return substr($sql, $openParenPos + 1, $i - $openParenPos - 1);
                }
            }
        }

        return null;
    }

    /**
     * @return array<int, string>
     */
    private function splitTopLevelItems(string $body): array
    {
        $items = [];
        $buf = '';
        $len = strlen($body);
        $depth = 0;
        $inSingle = false;
        $inDouble = false;

        for ($i = 0; $i < $len; $i++) {
            $ch = $body[$i];
            $next = $i + 1 < $len ? $body[$i + 1] : '';

            if (! $inDouble && $ch === "'") {
                $buf .= $ch;
                if ($inSingle && $next === "'") {
                    $buf .= $next;
                    $i++;
                } else {
                    $inSingle = ! $inSingle;
                }

                continue;
            }

            if (! $inSingle && $ch === '"') {
                $buf .= $ch;
                $inDouble = ! $inDouble;

                continue;
            }

            if (! $inSingle && ! $inDouble) {
                if ($ch === '(') {
                    $depth++;
                } elseif ($ch === ')') {
                    $depth = max(0, $depth - 1);
                } elseif ($ch === ',' && $depth === 0) {
                    $items[] = $buf;
                    $buf = '';

                    continue;
                }
            }

            $buf .= $ch;
        }

        if (trim($buf) !== '') {
            $items[] = $buf;
        }

        return $items;
    }
}
