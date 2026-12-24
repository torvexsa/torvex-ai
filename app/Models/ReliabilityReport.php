<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReliabilityReport extends Model
{
    protected $fillable = ['title', 'report_period', 'generated_by', 'metrics_snapshot', 'file_path'];

    protected $casts = [
        'metrics_snapshot' => 'array',
    ];

    public function generator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generated_by');
    }
}
