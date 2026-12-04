/**
 * Normalize a single cell value so equivalent PostgreSQL outputs match
 * (e.g. "10.00" vs 10, trimmed strings, consistent NULL marker).
 */
function normalizeCell(value) {
    if (value === null || value === undefined) {
        return "__NULL__";
    }
    if (typeof value === "boolean") {
        return value ? "true" : "false";
    }
    if (typeof value === "number") {
        return Number.isFinite(value) ? String(value) : String(value);
    }

    const str = String(value).trim();

    // Normalize pure numeric strings (e.g., "10.00" -> "10")
    if (
        str !== "" &&
        !Number.isNaN(Number(str)) &&
        /^-?\d+(\.\d+)?$/.test(str)
    ) {
        return String(Number(str));
    }

    return str;
}

function normalizeRows(rows, orderSensitive) {
    const normalized = rows.map((row) => row.map(normalizeCell));

    if (!orderSensitive) {
        normalized.sort((a, b) =>
            JSON.stringify(a).localeCompare(JSON.stringify(b)),
        );
    }

    return normalized;
}

/**
 * Run both the learner's query and the reference solution against fresh dataset snapshots,
 * then compare the resulting tables/states rather than exact SQL text.
 */
export async function gradeExercise({
    client,
    setupSql,
    learnerSql,
    referenceSql,
    checkType = "select_result",
    verifyQuerySql = null,
    orderSensitive = false,
    strictColumnNames = false,
    locale = "en",
}) {
    const isId = locale === "id";

    // 1. Fresh snapshot -> run learner SQL
    await client.reset(setupSql);
    let learnerResult = await client.exec(learnerSql);

    if (checkType === "dml_state" && verifyQuerySql) {
        learnerResult = await client.exec(verifyQuerySql);
    }

    // 2. Fresh snapshot -> run reference solution
    await client.reset(setupSql);
    let expectedResult = await client.exec(referenceSql);

    if (checkType === "dml_state" && verifyQuerySql) {
        expectedResult = await client.exec(verifyQuerySql);
    }

    const buildDiff = () => ({
        columnCountMatch:
            learnerResult.columns.length === expectedResult.columns.length,
        rowCountMatch: learnerResult.rows.length === expectedResult.rows.length,
        expectedColsCount: expectedResult.columns.length,
        gotColsCount: learnerResult.columns.length,
        expectedRowsCount: expectedResult.rows.length,
        gotRowsCount: learnerResult.rows.length,
    });

    // 3. Compare column counts
    if (learnerResult.columns.length !== expectedResult.columns.length) {
        return {
            passed: false,
            learnerResult,
            expectedResult,
            diff: buildDiff(),
            message: isId
                ? `Diharapkan ${expectedResult.columns.length} kolom, tetapi kuerimu menghasilkan ${learnerResult.columns.length} kolom.`
                : `Expected ${expectedResult.columns.length} column(s), but your query returned ${learnerResult.columns.length}.`,
        };
    }

    // 4. Compare exact column names only when required (e.g., Alias lessons)
    if (strictColumnNames) {
        const gotCols = learnerResult.columns.map((c) => c.toLowerCase());
        const expCols = expectedResult.columns.map((c) => c.toLowerCase());
        if (JSON.stringify(gotCols) !== JSON.stringify(expCols)) {
            return {
                passed: false,
                learnerResult,
                expectedResult,
                diff: buildDiff(),
                message: isId
                    ? `Nama kolom diharapkan (${expCols.join(", ")}), tetapi hasilmu (${gotCols.join(", ")}).`
                    : `Expected column names (${expCols.join(", ")}), but got (${gotCols.join(", ")}).`,
            };
        }
    }

    // 5. Compare row counts
    if (learnerResult.rows.length !== expectedResult.rows.length) {
        return {
            passed: false,
            learnerResult,
            expectedResult,
            diff: buildDiff(),
            message: isId
                ? `Diharapkan ${expectedResult.rows.length} baris, tetapi kuerimu menghasilkan ${learnerResult.rows.length} baris.`
                : `Expected ${expectedResult.rows.length} row(s), but your query returned ${learnerResult.rows.length}.`,
        };
    }

    // 6. Compare normalized cell values (order-insensitive unless orderSensitive = true)
    const gotRows = normalizeRows(learnerResult.rows, orderSensitive);
    const expRows = normalizeRows(expectedResult.rows, orderSensitive);

    if (JSON.stringify(gotRows) !== JSON.stringify(expRows)) {
        return {
            passed: false,
            learnerResult,
            expectedResult,
            diff: buildDiff(),
            message: orderSensitive
                ? isId
                    ? "Jumlah baris sudah benar, tetapi nilai atau urutan baris (ORDER BY) belum sesuai."
                    : "Row count matches, but the values or row order (ORDER BY) do not match the expected output."
                : isId
                  ? "Jumlah baris sudah benar, tetapi nilai datanya belum sesuai dengan hasil yang diharapkan."
                  : "Row count matches, but the cell values do not match the expected output.",
        };
    }

    return {
        passed: true,
        learnerResult,
        expectedResult,
        diff: buildDiff(),
        message: isId
            ? "Hasil cocok! Solusi SQL-mu diterima."
            : "Output matches! Your SQL solution is accepted.",
    };
}
