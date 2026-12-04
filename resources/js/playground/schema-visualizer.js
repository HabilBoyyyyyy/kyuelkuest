const RESERVED_ALIASES = new Set([
    "as",
    "at",
    "by",
    "do",
    "if",
    "in",
    "is",
    "of",
    "on",
    "or",
    "to",
]);

function pairAliases(fromTable, toTable) {
    const makeAlias = (table) => {
        const parts = String(table || "")
            .toLowerCase()
            .split("_")
            .filter(Boolean);
        return parts.map((p) => p[0]).join("") || "t";
    };

    const fromAlias = makeAlias(fromTable);
    const toAlias = makeAlias(toTable);

    if (
        fromAlias === toAlias ||
        RESERVED_ALIASES.has(fromAlias) ||
        RESERVED_ALIASES.has(toAlias)
    ) {
        return ["t1", "t2"];
    }

    return [fromAlias, toAlias];
}

function findPrimaryKey(table) {
    const cols = Array.isArray(table?.columns) ? table.columns : [];
    const pk = cols.find((c) => c?.key === "PK");
    return pk?.name || cols[0]?.name || "id";
}

function findLabelColumn(table) {
    const cols = Array.isArray(table?.columns) ? table.columns : [];
    const named = cols.find((c) =>
        /^(full_name|name|title|label|room_name|destination|sku)$/i.test(
            c?.name || "",
        ),
    );
    if (named) return named.name;

    const textCol = cols.find(
        (c) =>
            c?.key !== "PK" &&
            c?.key !== "FK" &&
            /VARCHAR|TEXT|CHAR/i.test(c?.type || ""),
    );
    if (textCol) return textCol.name;

    return findPrimaryKey(table);
}

function findDetailColumns(table, limit = 2) {
    const cols = Array.isArray(table?.columns) ? table.columns : [];
    return cols
        .filter(
            (c) =>
                c?.key !== "PK" &&
                c?.key !== "FK" &&
                !/JSON/i.test(c?.type || ""),
        )
        .slice(0, limit)
        .map((c) => c.name);
}

function findNumericColumn(table) {
    const cols = Array.isArray(table?.columns) ? table.columns : [];
    const num = cols.find(
        (c) =>
            c?.key !== "PK" &&
            c?.key !== "FK" &&
            /\b(INT|INTEGER|BIGINT|SMALLINT|NUMERIC|DECIMAL|REAL|DOUBLE|FLOAT)\b/i.test(
                c?.type || "",
            ),
    );
    return num ? num.name : null;
}

function findBestGroupColumn(tables) {
    let best = null;
    let bestScore = -1;

    for (const tbl of tables) {
        const tableName = tbl?.table || "";
        const cols = Array.isArray(tbl?.columns) ? tbl.columns : [];
        const hasNum = findNumericColumn(tbl) !== null;

        for (const col of cols) {
            const name = col?.name || "";
            const type = String(col?.type || "").toUpperCase();
            if (col?.key === "PK" || col?.key === "FK") continue;
            if (!/VARCHAR|TEXT|CHAR|BOOLEAN/i.test(type)) continue;
            if (/email|sku|note|password|token/i.test(name)) continue;

            let score = 1;
            if (
                /category|major|status|tier|type|department|zone|city|segment|role|event_name|payment_method|room_name|genre/i.test(
                    name,
                )
            ) {
                score += 10;
            }
            if (hasNum) score += 3;
            if (/VARCHAR|TEXT|CHAR/i.test(type)) score += 2;

            if (score > bestScore) {
                bestScore = score;
                best = { table: tableName, column: name };
            }
        }
    }

    return best;
}

export function buildErdLayout(tables, relationships) {
    const validTables = (tables || []).filter(
        (t) => typeof t?.table === "string" && t.table !== "",
    );
    if (validTables.length === 0) {
        return { nodes: [], edges: [], width: 560, height: 250 };
    }

    const depths = new Map();
    for (const tbl of validTables) {
        depths.set(tbl.table, 0);
    }

    const maxPasses = validTables.length;
    for (let pass = 0; pass < maxPasses; pass++) {
        let changed = false;
        for (const rel of relationships || []) {
            if (
                !depths.has(rel.fromTable) ||
                !depths.has(rel.toTable) ||
                rel.fromTable === rel.toTable
            ) {
                continue;
            }
            const candidate = Math.min(maxPasses - 1, depths.get(rel.toTable) + 1);
            if (candidate > depths.get(rel.fromTable)) {
                depths.set(rel.fromTable, candidate);
                changed = true;
            }
        }
        if (!changed) break;
    }

    const bucketMap = new Map();
    for (const tbl of validTables) {
        const d = depths.get(tbl.table) ?? 0;
        if (!bucketMap.has(d)) bucketMap.set(d, []);
        bucketMap.get(d).push(tbl);
    }

    let buckets = [...bucketMap.keys()]
        .sort((a, b) => a - b)
        .map((k) => bucketMap.get(k));

    if (buckets.length === 1 && validTables.length >= 4) {
        const half = Math.ceil(validTables.length / 2);
        buckets = [validTables.slice(0, half), validTables.slice(half)];
    }

    const visualRows = [];
    for (const bucket of buckets) {
        for (let i = 0; i < bucket.length; i += 4) {
            visualRows.push(bucket.slice(i, i + 4));
        }
    }

    const canvasW = 560;
    const nodeW = 148;
    const nodeH = 56;
    const topPad = 24;
    const rowPitch = 138;
    const canvasH = Math.max(
        250,
        topPad * 2 + Math.max(0, visualRows.length - 1) * rowPitch + nodeH,
    );

    const nodes = [];
    const nodeByTable = new Map();

    visualRows.forEach((row, rowIdx) => {
        const count = row.length;
        const y = topPad + rowIdx * rowPitch;
        const actualW =
            count > 2
                ? Math.min(
                      nodeW,
                      Math.floor((canvasW - 24 - (count - 1) * 14) / count),
                  )
                : nodeW;
        const gap =
            count > 1
                ? Math.min(
                      28,
                      Math.max(
                          12,
                          Math.floor((canvasW - 24 - count * actualW) / (count - 1)),
                      ),
                  )
                : 0;
        const totalW = count * actualW + Math.max(0, count - 1) * gap;
        const startX = Math.floor((canvasW - totalW) / 2);

        row.forEach((tbl, idx) => {
            const x = startX + idx * (actualW + gap);
            const cols = Array.isArray(tbl.columns) ? tbl.columns : [];
            const previewCols = cols
                .slice(0, 3)
                .map((c) => c?.name || "")
                .filter(Boolean);
            const node = {
                table: tbl.table,
                x,
                y,
                w: actualW,
                h: nodeH,
                cx: x + Math.floor(actualW / 2),
                cy: y + Math.floor(nodeH / 2),
                colCount: cols.length,
                previewCols,
            };
            nodes.push(node);
            nodeByTable.set(node.table, node);
        });
    });

    const edges = [];
    (relationships || []).forEach((rel, idx) => {
        const from = nodeByTable.get(rel.fromTable);
        const to = nodeByTable.get(rel.toTable);
        if (!from || !to) return;

        let path;
        let midX;
        let midY;

        if (from.y === to.y) {
            const x1 = to.cx;
            const y1 = to.y;
            const x2 = from.cx;
            const y2 = from.y;
            const arcY = Math.max(6, y1 - 32);
            path = `M ${x1} ${y1} C ${x1} ${arcY}, ${x2} ${arcY}, ${x2} ${y2}`;
            midX = Math.round((x1 + x2) / 2);
            midY = Math.round(arcY + 8);
        } else {
            const fromBelow = from.y > to.y;
            const x1 = to.cx;
            const y1 = fromBelow ? to.y + to.h : to.y;
            const x2 = from.cx;
            const y2 = fromBelow ? from.y : from.y + from.h;
            const cy1 = Math.round(y1 + (y2 - y1) * 0.45);
            const cy2 = Math.round(y1 + (y2 - y1) * 0.55);
            path = `M ${x1} ${y1} C ${x1} ${cy1}, ${x2} ${cy2}, ${x2} ${y2}`;
            midX = Math.round((x1 + x2) / 2);
            midY = Math.round((y1 + y2) / 2);
        }

        const [fromAlias, toAlias] = pairAliases(rel.fromTable, rel.toTable);
        const joinSql = `SELECT ${fromAlias}.*, ${toAlias}.*\nFROM ${rel.fromTable} AS ${fromAlias}\nJOIN ${rel.toTable} AS ${toAlias} ON ${fromAlias}.${rel.fromCol} = ${toAlias}.${rel.toCol}\nLIMIT 12;\n`;

        edges.push({
            id: `edge-${idx}-${rel.fromTable}-${rel.toTable}`,
            fromTable: rel.fromTable,
            fromCol: rel.fromCol,
            toTable: rel.toTable,
            toCol: rel.toCol,
            path,
            midX,
            midY,
            joinSql,
        });
    });

    return { nodes, edges, width: canvasW, height: canvasH };
}

export function buildRecipes(tables, relationships, locale = "en") {
    if (!Array.isArray(tables) || tables.length === 0) return [];

    const isId = locale === "id";
    const tableMap = new Map(
        tables.filter((t) => t?.table).map((t) => [t.table, t]),
    );
    const validRels = (relationships || []).filter(
        (r) => tableMap.has(r.fromTable) && tableMap.has(r.toTable),
    );
    const recipes = [];
    const firstTable = tables[0].table || "students";

    if (validRels.length > 0) {
        const rel = validRels[0];
        const childTbl = tableMap.get(rel.fromTable);
        const parentTbl = tableMap.get(rel.toTable);
        const [cAlias, pAlias] = pairAliases(rel.fromTable, rel.toTable);
        const cPk = findPrimaryKey(childTbl);
        const cDetails = findDetailColumns(childTbl, 2);
        const pLabel = findLabelColumn(parentTbl);

        const pExpr =
            pLabel === cPk || cDetails.includes(pLabel)
                ? `${pAlias}.${pLabel} AS ${rel.toTable}_${pLabel}`
                : `${pAlias}.${pLabel}`;
        const selectExprs = [
            `${cAlias}.${cPk}`,
            pExpr,
            ...cDetails.map((c) => `${cAlias}.${c}`),
        ];

        recipes.push({
            title: isId
                ? `Gabung ${rel.fromTable} & ${rel.toTable}`
                : `Join ${rel.fromTable} & ${rel.toTable}`,
            badge: "JOIN",
            sql: `SELECT ${selectExprs.join(", ")}\nFROM ${rel.fromTable} AS ${cAlias}\nJOIN ${rel.toTable} AS ${pAlias} ON ${cAlias}.${rel.fromCol} = ${pAlias}.${rel.toCol}\nLIMIT 12;\n`,
        });
    } else {
        const numCol = findNumericColumn(tables[0]);
        recipes.push({
            title: isId ? `Pratinjau ${firstTable}` : `Preview ${firstTable}`,
            badge: numCol ? "ORDER BY" : "SELECT",
            sql: numCol
                ? `SELECT *\nFROM ${firstTable}\nORDER BY ${numCol} DESC\nLIMIT 10;\n`
                : `SELECT *\nFROM ${firstTable}\nLIMIT 10;\n`,
        });
    }

    const groupCandidate = findBestGroupColumn(tables);
    if (groupCandidate) {
        const { table: gTable, column: gCol } = groupCandidate;
        const numCol = findNumericColumn(tableMap.get(gTable));
        if (numCol) {
            const isSumMetric = /amount|total|quantity|count|qty|item_count/i.test(
                numCol,
            );
            const aggExpr = isSumMetric
                ? `SUM(${numCol}) AS total_${numCol}`
                : `ROUND(AVG(${numCol})) AS avg_${numCol}`;
            recipes.push({
                title: isId ? `Ringkasan per ${gCol}` : `Summary by ${gCol}`,
                badge: "GROUP BY",
                sql: `SELECT ${gCol}, COUNT(*) AS total_rows, ${aggExpr}\nFROM ${gTable}\nGROUP BY ${gCol}\nORDER BY total_rows DESC;\n`,
            });
        } else {
            recipes.push({
                title: isId ? `Ringkasan per ${gCol}` : `Summary by ${gCol}`,
                badge: "GROUP BY",
                sql: `SELECT ${gCol}, COUNT(*) AS total_rows\nFROM ${gTable}\nGROUP BY ${gCol}\nORDER BY total_rows DESC;\n`,
            });
        }
    } else {
        recipes.push({
            title: isId
                ? `Hitung baris ${firstTable}`
                : `Count rows in ${firstTable}`,
            badge: "COUNT",
            sql: `SELECT COUNT(*) AS total_rows\nFROM ${firstTable};\n`,
        });
    }

    if (validRels.length > 0) {
        const rel = validRels.length > 1 ? validRels[1] : validRels[0];
        const parentTbl = tableMap.get(rel.toTable);
        const childTbl = tableMap.get(rel.fromTable);
        const [cAlias, pAlias] = pairAliases(rel.fromTable, rel.toTable);
        const pPk = findPrimaryKey(parentTbl);
        const pLabel = findLabelColumn(parentTbl);
        const cPk = findPrimaryKey(childTbl);
        const groupCols =
            pPk === pLabel
                ? `${pAlias}.${pLabel}`
                : `${pAlias}.${pPk}, ${pAlias}.${pLabel}`;

        recipes.push({
            title: isId
                ? `Jumlah ${rel.fromTable} per ${rel.toTable}`
                : `Count ${rel.fromTable} per ${rel.toTable}`,
            badge: "COUNT",
            sql: `SELECT ${pAlias}.${pLabel}, COUNT(${cAlias}.${cPk}) AS total_${rel.fromTable}\nFROM ${rel.toTable} AS ${pAlias}\nLEFT JOIN ${rel.fromTable} AS ${cAlias} ON ${cAlias}.${rel.fromCol} = ${pAlias}.${rel.toCol}\nGROUP BY ${groupCols}\nORDER BY total_${rel.fromTable} DESC\nLIMIT 10;\n`,
        });
    } else {
        recipes.push({
            title: isId ? "Daftar tabel aktif" : "List dataset tables",
            badge: "PG",
            sql: "SELECT table_name\nFROM information_schema.tables\nWHERE table_schema = 'public'\nORDER BY table_name;\n",
        });
    }

    return recipes;
}

export function registerPlaygroundCompanion() {
    const escAttr = (str) =>
        String(str ?? "")
            .replace(/&/g, "&amp;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#39;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;");

    window.kyuelkuestPlaygroundCompanion = (config) => ({
        locale: config.locale || "en",
        erdNodes: config.erdNodes || [],
        erdEdges: config.erdEdges || [],
        erdHeight: config.erdHeight || 250,
        recipes: config.recipes || [],
        tablesCountLabel: config.tablesCountLabel || ":count tables",
        activeTables: [],
        activeClauses: {},
        pipelineState: "idle",
        erdExpanded: false,
        schemaDirty: false,

        handleSqlContext(detail) {
            this.activeTables = detail?.tables || [];
            this.activeClauses = detail?.clauses || {};
            this.pipelineState = detail?.pipelineState || "idle";
        },

        handleSchemaUpdated(detail) {
            const tables = detail?.tables || [];
            const relationships = detail?.relationships || [];
            const layout = buildErdLayout(tables, relationships);
            this.erdNodes = layout.nodes;
            this.erdEdges = layout.edges;
            this.erdHeight = layout.height;
            this.recipes = buildRecipes(tables, relationships, this.locale);
            this.schemaDirty = true;
        },

        shortTable(name) {
            const str = String(name || "");
            return str.length > 15 ? `${str.slice(0, 12)}...` : str;
        },

        firstLine(sql) {
            return String(sql || "").split("\n")[0] || "";
        },

        handleErdAction(event) {
            const target = event.target?.closest?.("[data-sql]");
            if (!target) return;
            const sql = target.getAttribute("data-sql");
            if (sql) {
                window.dispatchEvent(
                    new CustomEvent("load-and-run-sql", { detail: { sql } }),
                );
            }
        },

        renderErdSvg(variant = "rail") {
            const arrowId = `erd-fk-arrow-dyn-${variant}`;
            const arrowActiveId = `erd-fk-arrow-dyn-${variant}-active`;
            const activeSet = new Set(this.activeTables || []);
            const maxHClass = variant === "wide" ? "max-h-[340px]" : "h-auto";

            const edgesMarkup = (this.erdEdges || [])
                .map((edge) => {
                    const isActive =
                        activeSet.has(edge.fromTable) ||
                        activeSet.has(edge.toTable);
                    const strokeColor = isActive
                        ? "var(--color-secondary)"
                        : "var(--color-border)";
                    const textFill = isActive
                        ? "var(--color-secondary)"
                        : "var(--color-text-muted)";
                    const marker = isActive
                        ? `url(#${arrowActiveId})`
                        : `url(#${arrowId})`;
                    const flowClass = isActive ? "svg-pipe-flow-slow" : "";

                    return `
                        <g class="svg-erd-edge cursor-pointer" role="button" tabindex="0" data-sql="${escAttr(edge.joinSql)}">
                            <path d="${escAttr(edge.path)}" fill="none" stroke-width="2" stroke="${strokeColor}" marker-end="${marker}" class="${flowClass}" />
                            <rect x="${edge.midX - 20}" y="${edge.midY - 10}" width="40" height="20" rx="6" fill="var(--color-surface)" stroke="${strokeColor}" stroke-width="1.2" />
                            <text x="${edge.midX}" y="${edge.midY + 3.5}" text-anchor="middle" font-size="9.5" font-weight="700" font-family="ui-monospace, SFMono-Regular, monospace" fill="${textFill}" translate="no">JOIN</text>
                        </g>
                    `;
                })
                .join("");

            const nodesMarkup = (this.erdNodes || [])
                .map((node) => {
                    const isActive = activeSet.has(node.table);
                    const fill = isActive
                        ? "color-mix(in srgb, var(--color-primary) 10%, var(--color-bg))"
                        : "var(--color-bg)";
                    const stroke = isActive
                        ? "var(--color-primary)"
                        : "var(--color-border)";
                    const strokeWidth = isActive ? "2.2" : "1.4";
                    const titleFill = isActive
                        ? "var(--color-primary)"
                        : "var(--color-text)";
                    const subtext =
                        variant === "wide"
                            ? (node.previewCols || []).slice(0, 2).join(", ")
                            : `${node.colCount || 0} cols`;
                    const previewSql = `SELECT * FROM ${node.table} LIMIT 10;\n`;

                    return `
                        <g class="svg-erd-node cursor-pointer" role="button" tabindex="0" data-sql="${escAttr(previewSql)}">
                            <rect x="${node.x}" y="${node.y}" width="${node.w}" height="${node.h}" rx="12" fill="${fill}" stroke="${stroke}" stroke-width="${strokeWidth}" />
                            <text x="${node.cx}" y="${node.y + 22}" text-anchor="middle" font-size="11.5" font-weight="800" font-family="ui-monospace, SFMono-Regular, monospace" fill="${titleFill}" translate="no">${escAttr(this.shortTable(node.table))}</text>
                            <text x="${node.cx}" y="${node.y + 40}" text-anchor="middle" font-size="9.5" fill="var(--color-text-muted)" translate="no">${escAttr(subtext)}</text>
                        </g>
                    `;
                })
                .join("");

            return `
                <svg viewBox="0 0 560 ${this.erdHeight}" class="w-full ${maxHClass} select-none" role="img">
                    <defs>
                        <marker id="${arrowId}" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse">
                            <path d="M 0 1 L 10 5 L 0 9 z" fill="var(--color-border)" />
                        </marker>
                        <marker id="${arrowActiveId}" viewBox="0 0 10 10" refX="8" refY="5" markerWidth="6" markerHeight="6" orient="auto-start-reverse">
                            <path d="M 0 1 L 10 5 L 0 9 z" fill="var(--color-secondary)" />
                        </marker>
                    </defs>
                    ${edgesMarkup}
                    ${nodesMarkup}
                </svg>
            `;
        },
    });
}
