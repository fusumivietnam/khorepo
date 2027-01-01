<?php

namespace App\Filament\Admin\Resources\RepositoryResource\Pages;

use App\Filament\Admin\Resources\RepositoryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRepository extends EditRecord
{
    protected static string $resource = RepositoryResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Preserve publication state even if an editor crafts the submitted payload.
        if (! auth()->user()?->isAdmin()) {
            $data['publication_status'] = $this->record->publication_status === 'published'
                ? 'in_review'
                : $this->record->publication_status;
        }

        return $data;
    }
}
