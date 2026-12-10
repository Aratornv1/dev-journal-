<?php

namespace App\Http\Requests;

use App\Models\Project;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

class UpdateProjectRequest extends StoreProjectRequest
{
    /**
     * When updating, the project's own slug is ignored in the unique check.
     */
    protected function uniqueSlugRule(): Unique
    {
        /** @var Project $project */
        $project = $this->route('project');

        return Rule::unique('projects', 'slug')->ignore($project->id);
    }
}
