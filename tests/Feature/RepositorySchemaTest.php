<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\IntegrationSyncState;
use App\Models\Repository;
use App\Models\RepositoryContent;
use App\Models\RepositorySourceMetadata;
use App\Models\Tag;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class RepositorySchemaTest extends TestCase
{
    use RefreshDatabase;

    private function makeRepository(array $attributes = []): Repository
    {
        return Repository::create(array_merge([
            'source_provider' => 'github',
            'github_id' => 123456789,
            'owner' => 'example',
            'name' => 'project',
            'full_name' => 'example/project',
            'slug' => 'example-project',
            'canonical_url' => 'https://github.com/example/project',
        ], $attributes));
    }

    public function test_catalog_tables_and_mariadb_json_are_available(): void
    {
        $this->assertSame('mariadb', DB::getDefaultConnection());

        foreach ([
            'repositories', 'repository_source_metadata', 'repository_contents',
            'categories', 'tags', 'category_repository', 'repository_tag',
            'integration_sync_states',
        ] as $table) {
            $this->assertTrue(Schema::hasTable($table), $table);
        }

        $repo = $this->makeRepository();
        RepositorySourceMetadata::create([
            'repository_id' => $repo->id,
            'provider' => 'github',
            'raw_json' => ['id' => 123456789, 'topics' => ['php', 'laravel']],
        ]);
        $this->assertSame('laravel', $repo->sourceMetadata()->first()->raw_json['topics'][1]);
    }

    public function test_duplicate_github_id_for_same_provider_is_rejected(): void
    {
        $this->makeRepository();
        $this->expectException(QueryException::class);
        $this->makeRepository([
            'owner' => 'transferred', 'name' => 'renamed',
            'full_name' => 'transferred/renamed', 'slug' => 'transferred-renamed',
        ]);
    }

    public function test_github_id_is_stable_across_rename_and_nullable_for_manual_entries(): void
    {
        $repo = $this->makeRepository();
        $id = $repo->id;
        $repo->update([
            'owner' => 'new-owner',
            'name' => 'new-name',
            'full_name' => 'new-owner/new-name',
            'canonical_url' => 'https://github.com/new-owner/new-name',
        ]);

        $this->assertSame($id, $repo->fresh()->id);
        $this->assertSame(123456789, $repo->fresh()->github_id);
        $this->assertSame('new-owner/new-name', $repo->fresh()->full_name);

        $this->makeRepository(['source_provider' => 'manual', 'github_id' => null, 'slug' => 'manual-a']);
        $this->makeRepository(['source_provider' => 'manual', 'github_id' => null, 'slug' => 'manual-b']);
        $this->assertSame(3, Repository::count());
    }

    public function test_sync_failure_does_not_change_publication_or_editorial_text(): void
    {
        $repo = $this->makeRepository(['publication_status' => 'published']);
        RepositoryContent::create([
            'repository_id' => $repo->id,
            'locale' => 'vi',
            'summary' => 'Mô tả tiếng Việt được biên tập',
            'body' => 'Nội dung do biên tập viên sở hữu.',
            'review_status' => 'approved',
        ]);
        RepositorySourceMetadata::create([
            'repository_id' => $repo->id,
            'provider' => 'github',
            'description' => 'Updated remote description',
            'stars' => 100,
            'raw_json' => ['description' => 'Updated remote description'],
        ]);
        IntegrationSyncState::create([
            'repository_id' => $repo->id,
            'provider' => 'github',
            'sync_type' => 'metadata',
            'status' => 'failed',
            'last_error_code' => 'rate_limited',
            'retry_count' => 1,
        ]);

        $this->assertSame('published', $repo->fresh()->publication_status);
        $this->assertSame('Mô tả tiếng Việt được biên tập', $repo->contents()->first()->summary);
        $this->assertSame('Updated remote description', $repo->sourceMetadata()->first()->description);
        $this->assertSame('failed', $repo->syncStates()->first()->status);

        $repo->sourceMetadata()->first()->update(['stars' => 200, 'description' => 'Fresh upstream']);
        $this->assertSame('Mô tả tiếng Việt được biên tập', $repo->contents()->first()->summary);
    }

    public function test_synthetic_fixture_seeder_is_idempotent(): void
    {
        $this->seed(\Database\Seeders\RepositoryFixtureSeeder::class);
        $this->seed(\Database\Seeders\RepositoryFixtureSeeder::class);

        $this->assertSame(1, Repository::where('github_id', 900000000001)->count());
        $this->assertSame(1, RepositoryContent::count());
        $this->assertSame(1, RepositorySourceMetadata::count());
        $this->assertSame(1, IntegrationSyncState::count());
        $this->assertSame(1, DB::table('category_repository')->count());
        $this->assertSame(1, DB::table('repository_tag')->count());
    }

    public function test_taxonomy_pivots_cannot_duplicate_memberships(): void
    {
        $repo = $this->makeRepository();
        $category = Category::create(['name' => 'Backend', 'slug' => 'backend']);
        $tag = Tag::create(['name' => 'Laravel', 'slug' => 'laravel']);
        $repo->categories()->attach($category);
        $repo->tags()->attach($tag);

        $this->assertCount(1, $repo->categories);
        $this->assertCount(1, $repo->tags);
        $this->expectException(QueryException::class);
        $repo->tags()->attach($tag);
    }
}
