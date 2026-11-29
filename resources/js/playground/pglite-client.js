import workerUrl from "./pglite-worker.js?worker&url";

const MAX_QUERY_MS = 5000;

export class PGliteClient {
    constructor(setupSql = "") {
        this.setupSql = setupSql;
        this.worker = null;
        this.requestId = 0;
        this.pending = new Map();
        this.spawnWorker();
    }

    spawnWorker() {
        if (this.worker) {
            this.worker.terminate();
        }

        const resolvedUrl = new URL(workerUrl, window.location.origin);

        if (resolvedUrl.origin !== window.location.origin) {
            // In local Vite dev mode (http://[::1]:5173), wrap in a same-origin Blob worker
            const blob = new Blob(
                [`import ${JSON.stringify(resolvedUrl.href)};`],
                {
                    type: "application/javascript",
                },
            );
            this.worker = new Worker(URL.createObjectURL(blob), {
                type: "module",
            });
        } else {
            this.worker = new Worker(resolvedUrl, { type: "module" });
        }

        this.worker.onmessage = (event) => {
            const { id, ...payload } = event.data;
            const entry = this.pending.get(id);
            if (!entry) return;

            clearTimeout(entry.timer);
            this.pending.delete(id);

            if (payload.ok) {
                entry.resolve(payload);
            } else {
                entry.reject(
                    new Error(payload.error || "SQL execution failed."),
                );
            }
        };

        this.worker.onerror = (event) => {
            for (const [, entry] of this.pending) {
                clearTimeout(entry.timer);
                entry.reject(
                    new Error(event.message || "Sandbox worker crashed."),
                );
            }
            this.pending.clear();
        };
    }

    send(message, timeoutMs = MAX_QUERY_MS) {
        return new Promise((resolve, reject) => {
            const id = ++this.requestId;
            const timer = setTimeout(() => {
                this.pending.delete(id);
                // Kill runaway query (e.g. infinite recursive CTE) and respawn cleanly
                this.spawnWorker();
                reject(new Error("QUERY_TIMEOUT"));
            }, timeoutMs);

            this.pending.set(id, { resolve, reject, timer });
            this.worker.postMessage({ id, ...message });
        });
    }

    async init(setupSql = this.setupSql) {
        this.setupSql = setupSql;
        // Allow extra time on first WASM boot
        return this.send({ type: "init", setupSql: this.setupSql }, 20000);
    }

    async reset(setupSql = this.setupSql) {
        this.setupSql = setupSql;
        return this.send({ type: "reset", setupSql: this.setupSql }, 15000);
    }

    async exec(sql) {
        return this.send(
            { type: "exec", sql, setupSql: this.setupSql },
            MAX_QUERY_MS,
        );
    }

    destroy() {
        for (const [, entry] of this.pending) {
            clearTimeout(entry.timer);
        }
        this.pending.clear();
        if (this.worker) {
            this.worker.terminate();
            this.worker = null;
        }
    }
}
