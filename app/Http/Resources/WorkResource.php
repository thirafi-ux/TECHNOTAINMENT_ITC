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
            'token' => fake()->sentence(),
            'work_title' => fake()->sentence(),
            'work' => fake()->sentence(),
            'work_abstract' => fake()->sentence(),
            'team_id' => Team::factory(),
        ];
    }
}
