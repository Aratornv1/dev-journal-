// Text the toolbar puts into the editor; "selected" is what the author had marked
export const snippets: Record<string, (selected: string) => string> = {
    Bold: (selected) => `**${selected || 'bold text'}**`,
    Heading: (selected) => `\n## ${selected || 'Heading'}\n`,
    List: (selected) => `\n- ${selected || 'first item'}\n- second item\n`,
    Quote: (selected) => `\n> ${selected || 'An important thought'}\n`,
    Code: (selected) => `\n\`\`\`php\n${selected || 'echo 1;'}\n\`\`\`\n`,
    Table: () => '\n| Column | Column |\n| --- | --- |\n| value | value |\n',
    Chart: () => '\n```chart\n{"type": "bar", "title": "Title", "labels": ["A", "B", "C"], "datasets": [{"label": "Series", "data": [3, 7, 5]}]}\n```\n',
    Diagram: () => '\n```mermaid\nflowchart TD\n    Browser --> nginx --> PHP-FPM --> Laravel\n```\n',
};
