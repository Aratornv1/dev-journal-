<?php

namespace App\Http\Resources\Site;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A project as visitors see it.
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
            'repositoryUrl' => $project->repository_url,
            'demoUrl' => $project->demo_url,
        ];
    }
}
