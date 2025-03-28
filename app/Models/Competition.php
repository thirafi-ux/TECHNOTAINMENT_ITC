<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Competition extends Model
{
    /** @use HasFactory<\Database\Factories\CompetitionFactory> */
    use HasFactory;

    protected $table = 'competitions';
    protected $primaryKey = 'competition_id';

    protected $fillable = [
        'competition_name',
        'competition_logo',
        'competition_type',
        'slug',
        'competition_description',
        'competition_information',
        'competition_status',
        'event_id',
    ];

    protected $with = ['event', 'achievements', 'timelines'];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id', 'event_id');
    }

    public function achievements(): HasMany
    {
        return $this->hasMany(Achievement::class, 'competition_id', 'competition_id');
    }

    public function timelines(): HasMany
    {
        return $this->hasMany(Timeline::class, 'competition_id', 'competition_id');
    }
}
