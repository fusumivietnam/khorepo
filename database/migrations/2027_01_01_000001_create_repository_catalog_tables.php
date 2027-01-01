<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('repositories', function (Blueprint $table) {
            $table->id();
            $table->string('source_provider', 32)->default('github');
            // The immutable GitHub numeric repository ID survives owner/name transfers.
            // Nullable for manually curated sources; MySQL/MariaDB permit multiple NULLs.
            $table->unsignedBigInteger('github_id')->nullable();
            $table->string('owner', 191);
            $table->string('name', 191);
            $table->string('full_name', 383);
            $table->string('slug', 191)->unique();
            $table->string('canonical_url', 2048);
            $table->string('publication_status', 24)->default('draft')->index();
            $table->timestamps();
            $table->unique(['source_provider', 'github_id'], 'repositories_provider_github_unique');
        });

        Schema::create('repository_source_metadata', function (Blueprint $table) {
            $table->id();
            $table->foreignId('repository_id')->constrained('repositories')->cascadeOnDelete();
            $table->string('provider', 32)->default('github');
            $table->text('description')->nullable();
            $table->unsignedBigInteger('stars')->default(0);
            $table->unsignedBigInteger('forks')->default(0);
            $table->string('license_key', 128)->nullable();
            $table->string('primary_language', 128)->nullable();
            $table->timestamp('pushed_at')->nullable();
            $table->timestamp('retrieved_at')->nullable();
            $table->string('etag', 255)->nullable();
            $table->json('raw_json')->nullable();
            $table->timestamps();
            $table->unique(['repository_id', 'provider'], 'repository_metadata_identity_unique');
        });

        Schema::create('repository_contents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('repository_id')->constrained('repositories')->cascadeOnDelete();
            $table->string('locale', 12)->default('vi');
            $table->text('summary')->nullable();
            $table->longText('body')->nullable();
            $table->unsignedInteger('revision')->default(1);
            $table->string('review_status', 24)->default('draft')->index();
            $table->foreignId('editor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['repository_id', 'locale'], 'repository_content_locale_unique');
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 191);
            $table->string('slug', 191)->unique();
            $table->timestamps();
        });

        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('name', 191);
            $table->string('slug', 191)->unique();
            $table->timestamps();
        });

        Schema::create('category_repository', function (Blueprint $table) {
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->foreignId('repository_id')->constrained('repositories')->cascadeOnDelete();
            $table->primary(['category_id', 'repository_id']);
        });

        Schema::create('repository_tag', function (Blueprint $table) {
            $table->foreignId('repository_id')->constrained('repositories')->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained('tags')->cascadeOnDelete();
            $table->primary(['repository_id', 'tag_id']);
        });

        Schema::create('integration_sync_states', function (Blueprint $table) {
            $table->id();
            $table->foreignId('repository_id')->constrained('repositories')->cascadeOnDelete();
            $table->string('provider', 32);
            $table->string('sync_type', 48)->default('metadata');
            $table->string('status', 24)->default('pending')->index();
            $table->timestamp('next_run_at')->nullable()->index();
            $table->timestamp('last_success_at')->nullable();
            $table->string('last_error_code', 100)->nullable();
            $table->unsignedInteger('retry_count')->default(0);
            $table->string('etag', 255)->nullable();
            $table->timestamps();
            $table->unique(['repository_id', 'provider', 'sync_type'], 'repository_sync_identity_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('integration_sync_states');
        Schema::dropIfExists('repository_tag');
        Schema::dropIfExists('category_repository');
        Schema::dropIfExists('tags');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('repository_contents');
        Schema::dropIfExists('repository_source_metadata');
        Schema::dropIfExists('repositories');
    }
};
