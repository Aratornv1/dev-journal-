// The "Insert code block" button of the admin forms: adds a Markdown code block
// at the cursor. Selected text becomes the code inside the block.
const insertButton = document.querySelector('[data-insert-code]');

insertButton.addEventListener('click', () => {
    // The attribute holds the id of the textarea to write into.
    const body = document.getElementById(insertButton.dataset.insertCode);
    const language = document.getElementById('code-language').value;
    const start = body.selectionStart;
    const end = body.selectionEnd;
    const code = body.value.slice(start, end).replace(/\n+$/, '');
    const before = body.value.slice(0, start);
    const after = body.value.slice(end);

    // Keep an empty line between the block and the text around it.
    let lead = '';
    if (before !== '' && !before.endsWith('\n\n')) {
        lead = before.endsWith('\n') ? '\n' : '\n\n';
    }

    let tail = '\n\n';
    if (after.startsWith('\n\n')) {
        tail = '';
    } else if (after === '' || after.startsWith('\n')) {
        tail = '\n';
    }

    const opening = lead + '```' + language + '\n';
    body.setRangeText(opening + code + '\n```' + tail, start, end);

    // Leave the cursor inside the block, ready for pasting.
    const cursor = start + opening.length + code.length;
    body.focus();
    body.setSelectionRange(cursor, cursor);
});
