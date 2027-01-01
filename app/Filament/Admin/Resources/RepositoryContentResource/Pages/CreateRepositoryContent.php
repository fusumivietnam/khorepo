<?php

namespace App\Filament\Admin\Resources\RepositoryContentResource\Pages;

use App\Filament\Admin\Resources\RepositoryContentResource;
use Filament\Resources\Pages\CreateRecord;

class CreateRepositoryContent extends CreateRecord
{
    protected static string $resource = RepositoryContentResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (! auth()->user()?->isAdmin()) {
            $data['review_status'] = 'draft';
        }

        $data['revision'] = 1;
        $data['editor_id'] = auth()->id();

        return $data;
    }
}
