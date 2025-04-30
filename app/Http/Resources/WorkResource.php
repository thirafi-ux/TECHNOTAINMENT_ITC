<?php

namespace App\Http\Resources;

use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WorkResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'token' => $this->token,
            'work_title' => $this->work_title,
            'work' => $this->work,
            'work_abstract' => $this->work_abstract,
            'team_id' => $this->team_id,
            'team' => new TeamResource($this->team),
        ];
    }
}
