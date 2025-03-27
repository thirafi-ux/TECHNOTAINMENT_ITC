<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Team extends Model
{
    /** @use HasFactory<\Database\Factories\TeamFactory> */
    use HasFactory;

    public function members(): HasMany
    {
        return $this->hasMany(MemberTeam::class);
    }

    public function works(): HasMany
    {
        return $this->hasMany(Work::class);
    }
}
