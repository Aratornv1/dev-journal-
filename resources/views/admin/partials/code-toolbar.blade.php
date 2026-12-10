{{-- Adds a code block to the textarea whose id is in $target (public/js/admin-editor.js). --}}
<div class="editor-toolbar">
    <select id="code-language" aria-label="Code language">
        <option value="php">PHP</option>
        <option value="blade">Blade</option>
        <option value="js">JavaScript</option>
        <option value="html">HTML</option>
        <option value="css">CSS</option>
        <option value="sql">SQL</option>
        <option value="bash">Bash</option>
        <option value="yaml">YAML</option>
        <option value="json">JSON</option>
        <option value="txt">Plain text</option>
    </select>
    <button class="btn btn-outline" type="button" data-insert-code="{{ $target }}">Insert code block</button>
</div>
