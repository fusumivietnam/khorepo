<?php

namespace Tests\Feature;

use App\Filament\Admin\Resources\CategoryResource;
use App\Filament\Admin\Resources\RepositoryContentResource\Pages\CreateRepositoryContent;
use App\Filament\Admin\Resources\RepositoryContentResource\Pages\EditRepositoryContent;
use App\Models\RepositoryContent;
use App\Filament\Admin\Resources\RepositoryResource;
use App\Filament\Admin\Resources\RepositoryResource\Pages\CreateRepository;
use App\Filament\Admin\Resources\RepositoryResource\Pages\EditRepository;
use App\Filament\Admin\Resources\TagResource;
use App\Models\Category;
use App\Models\Repository;
use App\Models\Tag;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Livewire\Livewire;
use Tests\TestCase;

class FilamentAdministrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => $role])->save();

        return $user;
    }

    private function repositoryAttributes(): array
    {
        return [
            'source_provider' => 'github',
            'github_id' => 987654321,
            'owner' => 'sample',
            'name' => 'demo',
            'full_name' => 'sample/demo',
            'slug' => 'sample-demo',
            'canonical_url' => 'https://github.com/sample/demo',
        ];
    }

    public function test_panel_denies_contributor_and_allows_admin_and_editor(): void
    {
        $contributor = $this->userWithRole('contributor');
        $editor = $this->userWithRole('editor');
        $admin = $this->userWithRole('admin');

        $panel = Filament::getPanel('admin');
        $this->assertFalse($contributor->canAccessPanel($panel));
        $this->assertTrue($editor->canAccessPanel($panel));
        $this->assertTrue($admin->canAccessPanel($panel));

        $this->actingAs($contributor)->get(RepositoryResource::getUrl('index'))->assertForbidden();
        $this->actingAs($editor)->get(RepositoryResource::getUrl('index'))->assertOk();
    }

    public function test_model_policies_prevent_contributors_from_crud_and_editors_from_deletion(): void
    {
        $contributor = $this->userWithRole('contributor');
        $editor = $this->userWithRole('editor');
        $admin = $this->userWithRole('admin');
        $repo = Repository::create($this->repositoryAttributes());

        $this->assertFalse(Gate::forUser($contributor)->allows('create', Repository::class));
        $this->assertFalse(Gate::forUser($contributor)->allows('update', $repo));
        $this->assertTrue(Gate::forUser($editor)->allows('create', Repository::class));
        $this->assertTrue(Gate::forUser($editor)->allows('update', $repo));
        $this->assertFalse(Gate::forUser($editor)->allows('delete', $repo));
        $this->assertTrue(Gate::forUser($admin)->allows('delete', $repo));

        $this->assertFalse(Gate::forUser($editor)->allows('create', Category::class));
        $this->assertFalse(Gate::forUser($editor)->allows('create', Tag::class));
        $this->assertTrue(Gate::forUser($admin)->allows('create', Category::class));
        $this->assertTrue(Gate::forUser($admin)->allows('create', Tag::class));
    }

    public function test_editor_cannot_access_taxonomy_create_pages(): void
    {
        $editor = $this->userWithRole('editor');

        $this->actingAs($editor)->get(CategoryResource::getUrl('create'))->assertForbidden();
        $this->actingAs($editor)->get(TagResource::getUrl('create'))->assertForbidden();
    }

    public function test_editor_creates_repository_as_draft_and_cannot_publish_existing_record(): void
    {
        $editor = $this->userWithRole('editor');

        Livewire::actingAs($editor)
            ->test(CreateRepository::class)
            ->fillForm($this->repositoryAttributes())
            ->call('create')
            ->assertHasNoFormErrors();

        $repo = Repository::where('github_id', 987654321)->firstOrFail();
        $this->assertSame('draft', $repo->publication_status);

        Livewire::actingAs($editor)
            ->test(EditRepository::class, ['record' => $repo->getRouteKey()])
            ->fillForm(['name' => 'changed-name', 'full_name' => 'sample/changed-name'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('draft', $repo->fresh()->publication_status);
        $this->assertSame('changed-name', $repo->fresh()->name);
    }

    public function test_admin_can_publish_repository(): void
    {
        $admin = $this->userWithRole('admin');
        $repo = Repository::create($this->repositoryAttributes());

        Livewire::actingAs($admin)
            ->test(EditRepository::class, ['record' => $repo->getRouteKey()])
            ->fillForm(['publication_status' => 'published'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('published', $repo->fresh()->publication_status);
    }

    public function test_editor_can_draft_content_but_only_admin_can_approve(): void
    {
        $editor = $this->userWithRole('editor');
        $admin = $this->userWithRole('admin');
        $repo = Repository::create($this->repositoryAttributes());

        Livewire::actingAs($editor)
            ->test(CreateRepositoryContent::class)
            ->fillForm([
                'repository_id' => $repo->id,
                'locale' => 'vi',
                'summary' => 'Tóm tắt bằng tiếng Việt',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $content = RepositoryContent::where('repository_id', $repo->id)->firstOrFail();
        $this->assertSame('draft', $content->review_status);
        $this->assertSame(1, $content->revision);

        Livewire::actingAs($editor)
            ->test(EditRepositoryContent::class, ['record' => $content->id])
            ->fillForm(['summary' => 'Đã bổ sung nội dung'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('draft', $content->fresh()->review_status);
        $this->assertSame(2, $content->fresh()->revision);

        Livewire::actingAs($admin)
            ->test(EditRepositoryContent::class, ['record' => $content->id])
            ->fillForm(['review_status' => 'approved'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('approved', $content->fresh()->review_status);
    }

    public function test_editor_updates_to_published_records_require_new_review(): void
    {
        $editor = $this->userWithRole('editor');
        $repo = Repository::create(array_merge($this->repositoryAttributes(), [
            'publication_status' => 'published',
        ]));
        $content = RepositoryContent::create([
            'repository_id' => $repo->id,
            'locale' => 'vi',
            'summary' => 'Đã phê duyệt',
            'review_status' => 'approved',
        ]);

        Livewire::actingAs($editor)
            ->test(EditRepository::class, ['record' => $repo->id])
            ->fillForm(['name' => 'review-needed', 'full_name' => 'sample/review-needed'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('in_review', $repo->fresh()->publication_status);

        Livewire::actingAs($editor)
            ->test(EditRepositoryContent::class, ['record' => $content->id])
            ->fillForm(['summary' => 'Đã sửa, chờ duyệt'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('in_review', $content->fresh()->review_status);
    }

    public function test_invalid_slug_and_duplicate_repository_are_rejected_by_form(): void
    {
        $admin = $this->userWithRole('admin');

        Livewire::actingAs($admin)
            ->test(CreateRepository::class)
            ->fillForm(array_merge($this->repositoryAttributes(), ['slug' => 'not valid slug']))
            ->call('create')
            ->assertHasFormErrors(['slug']);

        Repository::create($this->repositoryAttributes());

        Livewire::actingAs($admin)
            ->test(CreateRepository::class)
            ->fillForm(array_merge($this->repositoryAttributes(), [
                'github_id' => 987654322,
            ]))
            ->call('create')
            ->assertHasFormErrors(['slug' => 'unique']);
    }
}
