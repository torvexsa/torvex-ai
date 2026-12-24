<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Service extends Model
{
    protected $fillable = [
        'name', 'slug', 'category', 'criticality', 'status',
        'uptime_pct', 'team_id', 'environment_id', 'owner_user_id',
        'description', 'dependency_notes', 'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
        'uptime_pct' => 'float',
    ];

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function environment(): BelongsTo
    {
        return $this->belongsTo(Environment::class);
    }

    public function incidents(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Incident::class);
    }
}
