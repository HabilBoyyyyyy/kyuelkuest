import { PGliteClient } from "./pglite-client";
import { createSqlEditor } from "./sql-editor";
import { translatePgError } from "./error-translator";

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

        destroy() {
            if (this.editor) this.editor.destroy();
            if (this.client) this.client.destroy();
        },
    });
}
