<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\RepositoryResource\Pages;
use App\Models\Repository;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class RepositoryResource extends Resource
{
    protected static ?string $model = Repository::class;

    protected static ?string $recordTitleAttribute = 'full_name';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('source_provider')
                ->options(['github' => 'GitHub', 'manual' => 'Manual'])
                ->default('github')->required(),
            TextInput::make('github_id')->numeric()->integer()->minValue(1)->nullable(),
            TextInput::make('owner')->required()->maxLength(191),
            TextInput::make('name')->required()->maxLength(191),
            TextInput::make('full_name')->required()->maxLength(383),
            TextInput::make('slug')->required()->alphaDash()->maxLength(191)
                ->unique(ignoreRecord: true),
            TextInput::make('canonical_url')->url()->required()->maxLength(2048),
            Select::make('publication_status')
                ->label('Publication')
                ->options([
                    'draft' => 'Draft',
                    'in_review' => 'In review',
                    'published' => 'Published',
                    'archived' => 'Archived',
                ])
                ->default('draft')->required()
                ->visible(fn (): bool => auth()->user()?->isAdmin() ?? false),
            Select::make('categories')->multiple()->relationship('categories', 'name')->preload(),
            Select::make('tags')->multiple()->relationship('tags', 'name')->preload(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('full_name')->searchable()->sortable(),
                TextColumn::make('source_provider')->badge(),
                TextColumn::make('github_id')->searchable(),
                TextColumn::make('publication_status')->badge()->sortable(),
                TextColumn::make('updated_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('publication_status')->options([
                    'draft' => 'Draft',
                    'in_review' => 'In review',
                    'published' => 'Published',
                    'archived' => 'Archived',
                ]),
                SelectFilter::make('source_provider')->options([
                    'github' => 'GitHub',
                    'manual' => 'Manual',
                ]),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()->visible(fn (): bool => auth()->user()?->isAdmin() ?? false),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRepositories::route('/'),
            'create' => Pages\CreateRepository::route('/create'),
            'edit' => Pages\EditRepository::route('/{record}/edit'),
        ];
    }
}
