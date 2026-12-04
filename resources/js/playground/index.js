import { PGliteClient } from "./pglite-client";
import { createSqlEditor, formatSqlText } from "./sql-editor";
import { translatePgError } from "./error-translator";
import { gradeExercise } from "./auto-grader";

const collator = new Intl.Collator(undefined, { numeric: true, sensitivity: "base" });

export function registerSqlPlayground() {
    window.kyuelkuestPlayground = (config) => ({
        locale: config.locale || "en",
        setupSql: config.setupSql || "",
        starterSql: config.starterSql || "",
        sqlText: config.starterSql || "",
        schemaTables: config.schemaTables || [],
        ready: false,
        running: false,
        isBeaming: false,
        resultRev: 0,
        columns: [],
        rows: [],
        affectedRows: 0,
        durationMs: null,
        errorRaw: null,
        errorHint: null,
        activeTab: "output",
        statusBanner: null,
        exercise: config.exercise || null,
        hints: config.hints || [],
        revealedHints: 0,
        attemptsCount: 0,
        checking: false,
        graderPassed: null,
        graderMessage: null,
        graderDiff: null,
        expectedColumns: [],
        expectedRows: [],
        showCompare: false,
        xpNotice: null,
        badgeNotice: null,
        showClauses: false,
        showHistory: false,
        queryHistory: [],
        sortCol: null,
        sortDir: null,
        resultFilter: "",
        copiedSql: false,
        copiedCellKey: null,
        insertedNotice: null,
        pipelineState: "idle",
        pipelineStageTip: null,
        editor: null,
        client: null,

        get activeClauses() {
            const upper = (this.sqlText || "").toUpperCase();
            return {
                from: /\bFROM\b/.test(upper) || /\b(INSERT|UPDATE|DELETE)\b/.test(upper),
                join: /\bJOIN\b/.test(upper),
                where: /\bWHERE\b/.test(upper),
                group: /\bGROUP\s+BY\b|\bHAVING\b/.test(upper),
                select: /\bSELECT\b|\bRETURNING\b/.test(upper),
                output:
                    this.pipelineState === "success" ||
                    /\b(ORDER\s+BY|LIMIT)\b/.test(upper),
            };
        },

        get referencedTables() {
            const raw = (this.sqlText || "").toLowerCase();
            return this.schemaTables
                .map((t) => t?.table)
                .filter((name) => {
                    if (!name) return false;
                    const escaped = String(name).replace(
                        /[.*+?^${}()|[\]\\]/g,
                        "\\$&",
                    );
                    return new RegExp(`\\b${escaped}\\b`, "i").test(raw);
                });
        },

        emitSqlContext() {
            window.dispatchEvent(
                new CustomEvent("playground-sql-context", {
                    detail: {
                        tables: this.referencedTables,
                        clauses: this.activeClauses,
                        pipelineState: this.pipelineState,
                    },
                }),
            );
        },

        selectPipelineStage(stage) {
            this.pipelineStageTip =
                this.pipelineStageTip === stage ? null : stage;
        },

        async syncLiveSchema() {
            if (!this.client) return;
            try {
                const colsRes = await this.client.exec(`
                    SELECT c.table_name, c.column_name, UPPER(c.data_type) AS data_type
                    FROM information_schema.columns c
                    JOIN information_schema.tables t
                      ON c.table_schema = t.table_schema AND c.table_name = t.table_name
                    WHERE c.table_schema = 'public' AND t.table_type = 'BASE TABLE'
                    ORDER BY c.table_name, c.ordinal_position;
                `);
                const pkRes = await this.client.exec(`
                    SELECT kcu.table_name, kcu.column_name
                    FROM information_schema.table_constraints tc
                    JOIN information_schema.key_column_usage kcu
                      ON tc.constraint_name = kcu.constraint_name AND tc.table_schema = kcu.table_schema
                    WHERE tc.table_schema = 'public' AND tc.constraint_type = 'PRIMARY KEY';
                `);
                const fkRes = await this.client.exec(`
                    SELECT
                        kcu.table_name AS from_table,
                        kcu.column_name AS from_col,
                        ccu.table_name AS to_table,
                        ccu.column_name AS to_col
                    FROM information_schema.table_constraints tc
                    JOIN information_schema.key_column_usage kcu
                      ON tc.constraint_name = kcu.constraint_name AND tc.table_schema = kcu.table_schema
                    JOIN information_schema.constraint_column_usage ccu
                      ON tc.constraint_name = ccu.constraint_name AND tc.table_schema = ccu.table_schema
                    WHERE tc.table_schema = 'public' AND tc.constraint_type = 'FOREIGN KEY';
                `);

                const pkSet = new Set(
                    pkRes.rows.map((r) => `${r[0]}.${r[1]}`),
                );
                const fkSet = new Set(
                    fkRes.rows.map((r) => `${r[0]}.${r[1]}`),
                );

                const tableMap = new Map();
                for (const row of colsRes.rows) {
                    const [tableName, colName, dataType] = row;
                    if (!tableMap.has(tableName)) {
                        tableMap.set(tableName, {
                            table: tableName,
                            columns: [],
                        });
                    }
                    const keyId = `${tableName}.${colName}`;
                    const colObj = { name: colName, type: dataType };
                    if (pkSet.has(keyId)) colObj.key = "PK";
                    else if (fkSet.has(keyId)) colObj.key = "FK";
                    tableMap.get(tableName).columns.push(colObj);
                }

                const tables = [...tableMap.values()];
                const relationships = fkRes.rows.map((r) => ({
                    fromTable: r[0],
                    fromCol: r[1],
                    toTable: r[2],
                    toCol: r[3],
                }));

                this.schemaTables = tables;
                const editorSchema = {};
                for (const t of tables) {
                    editorSchema[t.table] = t.columns.map((c) => c.name);
                }
                if (this.editor?.updateSchema) {
                    this.editor.updateSchema(editorSchema);
                }

                this.emitSqlContext();
                window.dispatchEvent(
                    new CustomEvent("playground-schema-updated", {
                        detail: { tables, relationships },
                    }),
                );
            } catch {
                // Keep previous schema if introspection cannot run mid-error
            }
        },

        async init() {
            const schemaMap = {};
            for (const table of this.schemaTables) {
                if (table?.table && Array.isArray(table.columns)) {
                    schemaMap[table.table] = table.columns.map((c) => c.name);
                }
            }

            this.editor = createSqlEditor({
                parent: this.$refs.editorHost,
                initialDoc: this.starterSql,
                schema: Object.keys(schemaMap).length > 0 ? schemaMap : undefined,
                onRun: () => this.runQuery(),
                onChange: (val) => {
                    this.sqlText = val;
                    this.emitSqlContext();
                },
            });

            this.emitSqlContext();
            this.client = new PGliteClient(this.setupSql);

            try {
                await this.client.init(this.setupSql);
                this.ready = true;
            } catch (err) {
                this.errorRaw = err.message;
                this.errorHint = translatePgError(err.message, this.locale);
            }
        },

        triggerBeam() {
            this.isBeaming = false;
            requestAnimationFrame(() => {
                this.isBeaming = true;
            });
        },

        recordHistory(query) {
            if (!query || this.queryHistory[0] === query) return;
            this.queryHistory = [query, ...this.queryHistory].slice(0, 8);
        },

        loadExample(exampleSql) {
            if (!this.editor) return;
            this.editor.setValue(exampleSql);
            this.sqlText = exampleSql;
            this.errorRaw = null;
            this.errorHint = null;
            this.pipelineState = "idle";
            this.emitSqlContext();
        },

        switchExercise(detail) {
            this.exercise = detail?.exercise ?? null;
            this.hints = Array.isArray(detail?.hints) ? detail.hints : [];
            this.revealedHints = 0;
            this.attemptsCount = 0;
            this.checking = false;
            this.graderPassed = null;
            this.graderMessage = null;
            this.graderDiff = null;
            this.expectedColumns = [];
            this.expectedRows = [];
            this.showCompare = false;
            this.errorRaw = null;
            this.errorHint = null;
            this.statusBanner = null;
            this.pipelineState = "idle";
            this.pipelineStageTip = null;
            if (detail?.starterSql && this.editor) {
                this.editor.setValue(detail.starterSql);
                this.sqlText = detail.starterSql;
            }
            this.emitSqlContext();
        },

        async loadAndRun(exampleSql) {
            this.loadExample(exampleSql);
            await this.runQuery();
        },

        restoreStarterSql() {
            this.loadExample(this.starterSql);
        },

        formatSql() {
            if (!this.editor) return;
            const current = this.editor.getValue();
            const formatted = formatSqlText(current);
            if (formatted !== "" && formatted !== current) {
                this.editor.setValue(formatted);
                this.sqlText = formatted;
                this.emitSqlContext();
            }
        },

        insertSnippet(text, label = null) {
            if (!this.editor) return;
            this.editor.insertAtCursor(text);
            this.sqlText = this.editor.getValue();
            this.emitSqlContext();
            if (label) {
                this.insertedNotice = (
                    config.labels?.insertedToast || "Inserted :token"
                ).replace(":token", label);
                setTimeout(() => {
                    this.insertedNotice = null;
                }, 1600);
            }
        },

        async copySql() {
            const text = this.editor ? this.editor.getValue() : this.sqlText;
            if (!text || !navigator.clipboard) return;
            try {
                await navigator.clipboard.writeText(text);
                this.copiedSql = true;
                setTimeout(() => {
                    this.copiedSql = false;
                }, 1600);
            } catch {
                // Ignore clipboard denial in restricted contexts
            }
        },

        async copyCell(value, key) {
            if (!navigator.clipboard) return;
            const text = value === null ? "NULL" : String(value);
            try {
                await navigator.clipboard.writeText(text);
                this.copiedCellKey = key;
                setTimeout(() => {
                    if (this.copiedCellKey === key) this.copiedCellKey = null;
                }, 1200);
            } catch {
                // Ignore clipboard denial in restricted contexts
            }
        },

        useHistoryQuery(query) {
            this.showHistory = false;
            this.loadExample(query);
        },

        toggleSort(colIdx) {
            if (this.sortCol !== colIdx) {
                this.sortCol = colIdx;
                this.sortDir = "asc";
            } else if (this.sortDir === "asc") {
                this.sortDir = "desc";
            } else {
                this.sortCol = null;
                this.sortDir = null;
            }
        },

        getAriaSort(colIdx) {
            if (this.sortCol !== colIdx) return null;
            return this.sortDir === "asc" ? "ascending" : "descending";
        },

        get displayedRows() {
            const q = this.resultFilter.trim().toLowerCase();
            let indexed = this.rows.map((cells, idx) => ({ _idx: idx, cells }));

            if (q !== "") {
                indexed = indexed.filter((r) =>
                    r.cells.some((cell) =>
                        String(cell === null ? "NULL" : cell)
                            .toLowerCase()
                            .includes(q),
                    ),
                );
            }

            if (this.sortCol !== null && this.sortDir !== null) {
                const col = this.sortCol;
                const factor = this.sortDir === "asc" ? 1 : -1;
                indexed = [...indexed].sort((a, b) => {
                    const va = a.cells[col];
                    const vb = b.cells[col];
                    if (va === null && vb === null) return 0;
                    if (va === null) return 1;
                    if (vb === null) return -1;

                    const na = Number(va);
                    const nb = Number(vb);
                    if (
                        va !== "" &&
                        vb !== "" &&
                        Number.isFinite(na) &&
                        Number.isFinite(nb)
                    ) {
                        return factor * (na - nb);
                    }

                    return factor * collator.compare(String(va), String(vb));
                });
            }

            return indexed;
        },

        async runQuery() {
            if (!this.ready || this.running) return;

            const query = this.editor
                ? this.editor.getValue().trim()
                : this.sqlText.trim();
            if (!query) return;

            this.running = true;
            this.pipelineState = "running";
            this.errorRaw = null;
            this.errorHint = null;
            this.statusBanner = null;
            this.activeTab = "output";
            this.sortCol = null;
            this.sortDir = null;
            this.resultFilter = "";
            this.triggerBeam();
            this.recordHistory(query);
            this.emitSqlContext();

            try {
                const res = await this.client.exec(query);
                this.columns = res.columns;
                this.rows = res.rows;
                this.affectedRows = res.affectedRows;
                this.durationMs = res.durationMs;
                this.resultRev++;
                this.pipelineState = "success";
                if (/\b(CREATE|ALTER|DROP)\s+TABLE\b/i.test(query)) {
                    await this.syncLiveSchema();
                }
                this.emitSqlContext();
                window.dispatchEvent(new CustomEvent("playground-ran"));
            } catch (err) {
                this.columns = [];
                this.rows = [];
                this.durationMs = null;
                this.errorRaw = err.message;
                this.errorHint = translatePgError(err.message, this.locale);
                this.pipelineState = "error";
                this.emitSqlContext();
            } finally {
                this.running = false;
            }
        },

        async resetDatabase() {
            if (!this.client || this.running) return;
            this.running = true;
            this.errorRaw = null;
            this.errorHint = null;

            try {
                await this.client.reset(this.setupSql);
                this.columns = [];
                this.rows = [];
                this.durationMs = null;
                this.sortCol = null;
                this.sortDir = null;
                this.resultFilter = "";
                this.statusBanner =
                    config.labels?.resetDone || "Database reset.";
                this.pipelineState = "idle";
                await this.syncLiveSchema();
                this.emitSqlContext();
            } catch (err) {
                this.errorRaw = err.message;
                this.errorHint = translatePgError(err.message, this.locale);
            } finally {
                this.running = false;
            }
        },

        revealNextHint() {
            if (this.revealedHints < this.hints.length) {
                this.revealedHints++;
            }
        },

        async checkAnswer() {
            if (!this.ready || this.running || this.checking || !this.exercise)
                return;

            const query = this.editor
                ? this.editor.getValue().trim()
                : this.sqlText.trim();
            if (!query) return;

            this.checking = true;
            this.pipelineState = "running";
            this.attemptsCount++;
            this.emitSqlContext();
            this.errorRaw = null;
            this.errorHint = null;
            this.graderPassed = null;
            this.graderMessage = null;
            this.graderDiff = null;
            this.showCompare = false;
            this.xpNotice = null;
            this.badgeNotice = null;
            this.sortCol = null;
            this.sortDir = null;
            this.resultFilter = "";
            this.activeTab = "output";
            this.triggerBeam();
            this.recordHistory(query);

            try {
                const verdict = await gradeExercise({
                    client: this.client,
                    setupSql: this.setupSql,
                    learnerSql: query,
                    referenceSql: this.exercise.referenceSql,
                    checkType: this.exercise.checkType,
                    verifyQuerySql: this.exercise.verifyQuerySql,
                    orderSensitive: this.exercise.orderSensitive,
                    strictColumnNames: this.exercise.strictColumnNames,
                    locale: this.locale,
                });

                this.columns = verdict.learnerResult.columns;
                this.rows = verdict.learnerResult.rows;
                this.durationMs = verdict.learnerResult.durationMs;
                this.expectedColumns = verdict.expectedResult.columns;
                this.expectedRows = verdict.expectedResult.rows;
                this.graderPassed = verdict.passed;
                this.graderMessage = verdict.message;
                this.graderDiff = verdict.diff || null;
                this.resultRev++;
                this.pipelineState = verdict.passed ? "success" : "idle";
                this.emitSqlContext();

                if (verdict.passed) {
                    window.dispatchEvent(new CustomEvent("playground-passed"));
                }

                if (verdict.passed && this.$wire) {
                    if (config.onPassWireMethod) {
                        await this.$wire[config.onPassWireMethod]();
                    } else {
                        const saved = await this.$wire.recordExercisePass(
                            query,
                            this.attemptsCount,
                            this.revealedHints,
                        );

                        if (saved?.guest) {
                            this.xpNotice = config.labels?.guestPassNote || "";
                        } else if (saved?.xp_awarded > 0) {
                            this.xpNotice = (
                                config.labels?.xpEarned || "+:xp XP!"
                            ).replace(":xp", saved.xp_awarded);
                        } else if (saved?.already_completed) {
                            this.xpNotice = config.labels?.alreadySolved || "";
                        }

                        if (saved?.new_badges?.length > 0) {
                            this.badgeNotice = (
                                config.labels?.badgeUnlocked ||
                                "Badges: :badges"
                            ).replace(":badges", saved.new_badges.join(", "));
                        }
                    }
                }
            } catch (err) {
                this.columns = [];
                this.rows = [];
                this.graderPassed = false;
                this.errorRaw = err.message;
                this.errorHint = translatePgError(err.message, this.locale);
                this.pipelineState = "error";
                this.emitSqlContext();
            } finally {
                this.checking = false;
            }
        },

        destroy() {
            if (this.editor) this.editor.destroy();
            if (this.client) this.client.destroy();
        },
    });
}
