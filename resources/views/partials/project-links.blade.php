<p class="project-links">
    @if ($project->repo_url)
        <a href="{{ $project->repo_url }}" rel="noopener">Repository</a>
    @endif
    @if ($project->live_url)
        <a href="{{ $project->live_url }}" rel="noopener">Live site</a>
    @endif
</p>
