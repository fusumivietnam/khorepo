<?php

namespace App\Filament\Admin\Resources\RepositoryResource\Pages;

use App\Filament\Admin\Resources\RepositoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateRepository extends CreateRecord
{
    protected static string $resource = RepositoryResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Hidden or crafted Livewire payloads may not elevate an editor to publisher.
        if (! auth()->user()?->isAdmin()) {
            $data['publication_status'] = 'draft';
        }

        return $data;
    }
}
