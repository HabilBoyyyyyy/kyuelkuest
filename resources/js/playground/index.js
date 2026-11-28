import { PGliteClient } from "./pglite-client";
import { createSqlEditor } from "./sql-editor";
import { translatePgError } from "./error-translator";
import { gradeExercise } from "./auto-grader";

export function registerSqlPlayground() {
    window.kyuelkuestPlayground = (config) => ({
        locale: config.locale || "en",
        setupSql: config.setupSql || "",
        starterSql: config.starterSql || "",
        sqlText: config.starterSql || "",
        ready: false,
        running: false,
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
        expectedColumns: [],
        expectedRows: [],
        xpNotice: null,
        badgeNotice: null,
        editor: null,
        client: null,

        async init() {
            this.editor = createSqlEditor({
                parent: this.$refs.editorHost,
                initialDoc: this.starterSql,
                onRun: () => this.runQuery(),
                onChange: (val) => {
                    this.sqlText = val;
                },
            });

            this.client = new PGliteClient(this.setupSql);

            try {
                await this.client.init(this.setupSql);
                this.ready = true;
            } catch (err) {
                this.errorRaw = err.message;
                this.errorHint = translatePgError(err.message, this.locale);
            }
        },

        loadExample(exampleSql) {
            if (!this.editor) return;
            this.editor.setValue(exampleSql);
            this.sqlText = exampleSql;
            this.errorRaw = null;
            this.errorHint = null;
        },

        async runQuery() {
            if (!this.ready || this.running) return;

            const query = this.editor
                ? this.editor.getValue().trim()
                : this.sqlText.trim();
            if (!query) return;

            this.running = true;
            this.errorRaw = null;
            this.errorHint = null;
            this.statusBanner = null;
            this.activeTab = "output";

            try {
                const res = await this.client.exec(query);
                this.columns = res.columns;
                this.rows = res.rows;
                this.affectedRows = res.affectedRows;
                this.durationMs = res.durationMs;
            } catch (err) {
                this.columns = [];
                this.rows = [];
                this.durationMs = null;
                this.errorRaw = err.message;
                this.errorHint = translatePgError(err.message, this.locale);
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
                this.statusBanner =
                    config.labels?.resetDone || "Database reset.";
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
            this.attemptsCount++;
            this.errorRaw = null;
            this.errorHint = null;
            this.graderPassed = null;
            this.graderMessage = null;
            this.xpNotice = null;
            this.badgeNotice = null;
            this.activeTab = "output";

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
