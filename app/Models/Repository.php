<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Repository extends Model
{
    protected $fillable = [
        'source_provider', 'github_id', 'owner', 'name', 'full_name',
        'slug', 'canonical_url', 'publication_status',
    ];

    protected function casts(): array
    {
        return ['github_id' => 'integer'];
    }

    public function contents(): HasMany
    {
        return $this->hasMany(RepositoryContent::class);
    }

    public function sourceMetadata(): HasMany
    {
        return $this->hasMany(RepositorySourceMetadata::class);
    }

    public function syncStates(): HasMany
    {
        return $this->hasMany(IntegrationSyncState::class);
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }
}
