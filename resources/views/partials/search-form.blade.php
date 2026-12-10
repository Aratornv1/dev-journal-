<form class="search-form" method="GET" action="{{ route('search') }}" role="search">
    <label for="q">Search posts by title</label>
    <input id="q" name="q" type="search" value="{{ $query }}" maxlength="100" placeholder="For example: routing" required>
    <button class="btn" type="submit">Search</button>
</form>
