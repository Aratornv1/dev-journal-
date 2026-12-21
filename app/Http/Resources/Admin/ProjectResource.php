<?php

namespace App\Http\Resources\Admin;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * The values of the project form.
 *
 * @property Project $resource
 */
class ProjectResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $project = $this->resource;

        return [
            'id' => $project->id,
            'name' => $project->name,
            'description' => $project->description,
            'repository_url' => $project->repository_url,
            'demo_url' => $project->demo_url,
            'position' => $project->position,
            'is_published' => $project->is_published,
        ];
    }
}
