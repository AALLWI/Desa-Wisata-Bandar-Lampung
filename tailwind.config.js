/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
        "./node_modules/flowbite/**/*.js",
    ],
    theme: {
        extend: {
            fontFamily: {
                body: ["var(--font-body)"],
                display: ["var(--font-display)"],
            },
            colors: {
                paper: "var(--color-paper)",
                "paper-2": "var(--color-paper-2)",
                "paper-3": "var(--color-paper-3)",
                ink: "var(--color-ink)",
                "ink-2": "var(--color-ink-2)",
                muted: "var(--color-muted)",
                rule: "var(--color-rule)",
                accent: "var(--color-accent)",
                "accent-soft": "var(--color-accent-soft)",
                "accent-soft-ink": "var(--color-accent-soft-ink)",
            },
        },
    },
    plugins: [require("flowbite/plugin"), require("@tailwindcss/line-clamp")],
};
