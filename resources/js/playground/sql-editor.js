import { basicSetup, EditorView } from "codemirror";
import { Compartment, EditorState, Prec } from "@codemirror/state";
import { keymap } from "@codemirror/view";
import { PostgreSQL, sql } from "@codemirror/lang-sql";
import { HighlightStyle, syntaxHighlighting } from "@codemirror/language";
import { tags } from "@lezer/highlight";

const kyuelkuestHighlight = HighlightStyle.define([
    { tag: tags.keyword, color: "var(--color-primary)", fontWeight: "700" },
    { tag: tags.string, color: "var(--color-success)" },
    { tag: tags.number, color: "var(--color-secondary)" },
    {
        tag: [tags.function(tags.variableName), tags.standard(tags.name)],
        color: "var(--color-game)",
    },
    {
        tag: tags.comment,
        color: "var(--color-text-muted)",
        fontStyle: "italic",
    },
    {
        tag: [tags.null, tags.bool],
        color: "var(--color-xp)",
        fontWeight: "700",
    },
]);

const kyuelkuestTheme = EditorView.theme({
    "&": {
        backgroundColor: "var(--color-bg)",
        color: "var(--color-text)",
        fontFamily: "var(--font-mono)",
        fontSize: "13.5px",
        lineHeight: "1.65",
        minHeight: "184px",
    },
    ".cm-scroller": {
        overflow: "auto",
        maxHeight: "340px",
    },
    ".cm-content": {
        padding: "12px 6px",
        caretColor: "var(--color-primary)",
    },
    ".cm-gutters": {
        backgroundColor: "var(--color-surface)",
        color: "var(--color-text-muted)",
        borderRight: "1px solid var(--color-border)",
        minWidth: "40px",
        fontVariantNumeric: "tabular-nums",
    },
    ".cm-activeLine": {
        backgroundColor:
            "color-mix(in srgb, var(--color-primary) 7%, transparent)",
    },
    ".cm-activeLineGutter": {
        backgroundColor: "var(--color-surface-elevated)",
        color: "var(--color-text)",
        fontWeight: "600",
    },
    ".cm-selectionBackground, ::selection": {
        backgroundColor:
            "color-mix(in srgb, var(--color-primary) 20%, transparent) !important",
    },
    "&.cm-focused": {
        outline: "none",
    },
});

const SQL_KEYWORDS_RE =
    /\b(select|distinct|from|where|and|or|not|in|between|ilike|like|is|null|true|false|as|order\s+by|group\s+by|having|limit|offset|inner\s+join|left\s+join|right\s+join|full\s+join|cross\s+join|join|using|on|union\s+all|union|case|when|then|else|end|with|over|partition\s+by|asc|desc|insert\s+into|values|update|set|delete\s+from|returning)\b/gi;

const CLAUSE_BREAK_RE =
    /\s+\b(FROM|WHERE|INNER JOIN|LEFT JOIN|RIGHT JOIN|FULL JOIN|CROSS JOIN|JOIN|GROUP BY|HAVING|ORDER BY|LIMIT|OFFSET|UNION ALL|UNION|VALUES|SET)\b/g;

/**
 * Lightweight SQL formatter that uppercases keywords outside quoted strings
 * and breaks major clauses onto clean lines without external dependencies.
 */
export function formatSqlText(raw) {
    if (!raw || !raw.trim()) return "";

    const parts = raw.trim().split(/('(?:''|[^'])*')/g);
    const normalized = parts
        .map((segment, idx) => {
            if (idx % 2 === 1) return segment;
            return segment
                .replace(/\s+/g, " ")
                .replace(SQL_KEYWORDS_RE, (m) => m.replace(/\s+/g, " ").toUpperCase())
                .replace(CLAUSE_BREAK_RE, "\n$1");
        })
        .join("");

    return normalized
        .split("\n")
        .map((line) => line.trim())
        .filter(Boolean)
        .join("\n");
}

export function createSqlEditor({
    parent,
    initialDoc = "",
    schema = undefined,
    onRun,
    onChange,
}) {
    const runShortcut = Prec.highest(
        keymap.of([
            {
                key: "Mod-Enter",
                run: () => {
                    if (onRun) onRun();
                    return true;
                },
            },
        ]),
    );

    const sqlCompartment = new Compartment();
    const buildSqlExtension = (nextSchema) =>
        nextSchema && Object.keys(nextSchema).length > 0
            ? sql({
                  dialect: PostgreSQL,
                  schema: nextSchema,
                  upperCaseKeywords: true,
              })
            : sql({ dialect: PostgreSQL, upperCaseKeywords: true });

    const state = EditorState.create({
        doc: initialDoc,
        extensions: [
            basicSetup,
            sqlCompartment.of(buildSqlExtension(schema)),
            syntaxHighlighting(kyuelkuestHighlight),
            kyuelkuestTheme,
            EditorView.contentAttributes.of({
                "aria-label": "PostgreSQL query editor",
                spellcheck: "false",
                autocapitalize: "off",
                autocomplete: "off",
            }),
            runShortcut,
            EditorView.updateListener.of((update) => {
                if (update.docChanged && onChange) {
                    onChange(update.state.doc.toString());
                }
            }),
        ],
    });

    const view = new EditorView({ state, parent });

    return {
        view,
        getValue: () => view.state.doc.toString(),
        setValue: (nextSql) => {
            view.dispatch({
                changes: {
                    from: 0,
                    to: view.state.doc.length,
                    insert: nextSql,
                },
            });
            view.focus();
        },
        insertAtCursor: (text) => {
            const { from, to } = view.state.selection.main;
            view.dispatch({
                changes: { from, to, insert: text },
                selection: { anchor: from + text.length },
            });
            view.focus();
        },
        updateSchema: (nextSchema) => {
            view.dispatch({
                effects: sqlCompartment.reconfigure(
                    buildSqlExtension(nextSchema),
                ),
            });
        },
        destroy: () => view.destroy(),
    };
}
