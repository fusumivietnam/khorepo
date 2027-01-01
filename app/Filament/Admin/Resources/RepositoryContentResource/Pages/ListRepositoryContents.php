<?php

namespace App\Filament\Admin\Resources\RepositoryContentResource\Pages;

use App\Filament\Admin\Resources\RepositoryContentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListRepositoryContents extends ListRecords
{
    protected static string $resource = RepositoryContentResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
