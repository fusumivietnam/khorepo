<?php

namespace App\Filament\Admin\Resources\RepositoryResource\Pages;

use App\Filament\Admin\Resources\RepositoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRepositories extends ListRecords
{
    protected static string $resource = RepositoryResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
