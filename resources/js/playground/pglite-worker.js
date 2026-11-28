import { PGlite } from "@electric-sql/pglite";

let db = null;

function serializeValue(value) {
    if (value === null || value === undefined) {
        return null;
    }
    if (typeof value === "bigint") {
        return value.toString();
    }
    if (value instanceof Date) {
        return value.toISOString().slice(0, 10);
    }
    if (typeof value === "object") {
        return JSON.stringify(value);
    }
    return value;
}

async function initDatabase(setupSql) {
    if (db) {
        try {
            await db.close();
        } catch {
            // Ignore close errors when resetting
        }
    }

    db = new PGlite();

    if (setupSql && setupSql.trim() !== "") {
        await db.exec(setupSql);
    }
}

self.onmessage = async (event) => {
    const { id, type, sql, setupSql } = event.data;

    try {
        if (type === "init" || type === "reset") {
            await initDatabase(setupSql);
            self.postMessage({ id, ok: true });
            return;
        }

        if (type === "exec") {
            if (!db) {
                await initDatabase(setupSql);
            }

            const started = performance.now();
            const results = await db.exec(sql);
            const durationMs = Math.max(
                1,
                Math.round(performance.now() - started),
            );

            // Pick the last statement that returned columns, or fall back to the last statement
            const withFields = [...results]
                .reverse()
                .find((r) => r.fields && r.fields.length > 0);
            const finalResult = withFields ??
                results[results.length - 1] ?? {
                    fields: [],
                    rows: [],
                    affectedRows: 0,
                };

            const columns = (finalResult.fields ?? []).map((f) => f.name);
            const rows = (finalResult.rows ?? []).map((row) =>
                columns.map((col) => serializeValue(row[col])),
            );

            self.postMessage({
                id,
                ok: true,
                columns,
                rows,
                affectedRows: finalResult.affectedRows ?? 0,
                durationMs,
            });
            return;
        }

        self.postMessage({
            id,
            ok: false,
            error: `Unknown worker message type: ${type}`,
        });
    } catch (err) {
        self.postMessage({
            id,
            ok: false,
            error: err instanceof Error ? err.message : String(err),
        });
    }
};
