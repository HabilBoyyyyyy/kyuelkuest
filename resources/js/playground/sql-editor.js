import { basicSetup, EditorView } from "codemirror";
import { EditorState, Prec } from "@codemirror/state";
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

export function createSqlEditor({ parent, initialDoc = "", onRun, onChange }) {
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

    const state = EditorState.create({
        doc: initialDoc,
        extensions: [
            basicSetup,
            sql({ dialect: PostgreSQL }),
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
        destroy: () => view.destroy(),
    };
}
