/**
 * Map raw PostgreSQL errors into beginner-friendly EN / ID hints.
 */
export function translatePgError(rawError, locale = "en") {
    const msg = String(rawError || "");
    const isId = locale === "id";

    if (msg === "QUERY_TIMEOUT") {
        return isId
            ? "Kueri dihentikan otomatis karena berjalan lebih dari 5 detik. Periksa apakah ada loop tak terbatas atau cross join besar."
            : "Query was stopped after 5 seconds to keep your browser responsive. Check for an infinite loop or accidental cross join.";
    }

    if (/relation "([^"]+)" does not exist/i.test(msg)) {
        const table =
            msg.match(/relation "([^"]+)" does not exist/i)?.[1] ?? "";
        return isId
            ? `Tabel "${table}" tidak ditemukan. Cek tab Skema untuk melihat ejaan nama tabel yang tepat (termasuk huruf jamak/s).`
            : `Table "${table}" was not found. Check the Schema tab for the exact table name (watch for plural names like "students").`;
    }

    if (/column "([^"]+)" does not exist/i.test(msg)) {
        const col = msg.match(/column "([^"]+)" does not exist/i)?.[1] ?? "";
        return isId
            ? `Kolom "${col}" tidak ada di tabel tersebut. Jika maksudmu teks biasa, gunakan tanda kutip tunggal seperti '${col}'.`
            : `Column "${col}" does not exist on that table. If you meant a text value, wrap it in single quotes like '${col}'.`;
    }

    if (/syntax error at or near/i.test(msg)) {
        return isId
            ? "Ada kesalahan tata bahasa SQL. Periksa koma antar kolom, ejaan kata kunci (SELECT, FROM, WHERE), atau tanda kutip yang belum ditutup."
            : "There is a SQL syntax typo. Check for missing commas between columns, misspelled keywords (SELECT, FROM, WHERE), or unclosed quotes.";
    }

    if (/unterminated quoted string/i.test(msg)) {
        return isId
            ? "Tanda kutip tunggal (') belum ditutup. Pastikan setiap teks diawali dan diakhiri tanda kutip tunggal."
            : "A text string is missing its closing single quote ('). Make sure every string starts and ends with '.";
    }

    if (/division by zero/i.test(msg)) {
        return isId
            ? "Terjadi pembagian dengan angka nol. Periksa rumus pembagianmu."
            : "Your query tried to divide by zero. Check the denominator in your expression.";
    }

    return isId
        ? "PostgreSQL melaporkan error di atas. Cek kembali nama tabel, nama kolom, dan urutan klausa SQL-mu."
        : "PostgreSQL reported the error above. Double-check your table names, column names, and SQL clause order.";
}
