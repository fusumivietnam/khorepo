<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IntegrationSyncState extends Model
{
    protected $fillable = [
        'repository_id', 'provider', 'sync_type', 'status',
        'next_run_at', 'last_success_at', 'last_error_code', 'retry_count', 'etag',
    ];

    protected function casts(): array
    {
        return [
            'next_run_at' => 'datetime',
            'last_success_at' => 'datetime',
            'retry_count' => 'integer',
        ];
    }

    public function repository(): BelongsTo
    {
        return $this->belongsTo(Repository::class);
    }
}
