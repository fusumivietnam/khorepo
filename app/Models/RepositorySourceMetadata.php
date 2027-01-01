<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RepositorySourceMetadata extends Model
{
    protected $table = 'repository_source_metadata';

    protected $fillable = [
        'repository_id', 'provider', 'description', 'stars', 'forks',
        'license_key', 'primary_language', 'pushed_at', 'retrieved_at', 'etag', 'raw_json',
    ];

    protected function casts(): array
    {
        return [
            'stars' => 'integer',
            'forks' => 'integer',
            'pushed_at' => 'datetime',
            'retrieved_at' => 'datetime',
            'raw_json' => 'array',
        ];
    }

    public function repository(): BelongsTo
    {
        return $this->belongsTo(Repository::class);
    }
}
