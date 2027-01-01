<?php

namespace App\Filament\Admin\Resources\RepositoryContentResource\Pages;

use App\Filament\Admin\Resources\RepositoryContentResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditRepositoryContent extends EditRecord
{
    protected static string $resource = RepositoryContentResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        if (! auth()->user()?->isAdmin()) {
            $data['review_status'] = $this->record->review_status === 'approved'
                ? 'in_review'
                : $this->record->review_status;
        }

        $data['revision'] = $this->record->revision + 1;
        $data['editor_id'] = auth()->id();

        return $data;
    }
}
