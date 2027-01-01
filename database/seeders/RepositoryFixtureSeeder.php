<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\IntegrationSyncState;
use App\Models\Repository;
use App\Models\RepositoryContent;
use App\Models\RepositorySourceMetadata;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class RepositoryFixtureSeeder extends Seeder
{
    /**
     * Synthetic fixtures only. Never imported from a real GitHub account.
     * Run explicitly: php artisan db:seed --class=RepositoryFixtureSeeder
     */
    public function run(): void
    {
        $repository = Repository::firstOrCreate(
            ['source_provider' => 'github', 'github_id' => 900000000001],
            [
                'owner' => 'example',
                'name' => 'sample-project',
                'full_name' => 'example/sample-project',
                'slug' => 'sample-project-fixture',
                'canonical_url' => 'https://github.com/example/sample-project',
                'publication_status' => 'draft',
            ],
        );

        RepositoryContent::firstOrCreate(
            ['repository_id' => $repository->id, 'locale' => 'vi'],
            ['summary' => 'Dữ liệu mẫu phục vụ kiểm thử.', 'review_status' => 'draft'],
        );

        RepositorySourceMetadata::firstOrCreate(
            ['repository_id' => $repository->id, 'provider' => 'github'],
            ['description' => 'Synthetic metadata snapshot', 'stars' => 0, 'raw_json' => ['fixture' => true]],
        );

        IntegrationSyncState::firstOrCreate(
            ['repository_id' => $repository->id, 'provider' => 'github', 'sync_type' => 'metadata'],
            ['status' => 'pending'],
        );

        $category = Category::firstOrCreate(['slug' => 'tools-fixture'], ['name' => 'Công cụ (mẫu)']);
        $tag = Tag::firstOrCreate(['slug' => 'php-fixture'], ['name' => 'PHP (mẫu)']);
        $repository->categories()->syncWithoutDetaching([$category->id]);
        $repository->tags()->syncWithoutDetaching([$tag->id]);
    }
}
