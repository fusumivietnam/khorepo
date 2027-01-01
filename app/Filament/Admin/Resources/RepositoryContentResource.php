<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\RepositoryContentResource\Pages;
use App\Models\RepositoryContent;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class RepositoryContentResource extends Resource
{
    protected static ?string $model = RepositoryContent::class;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('repository_id')
                ->relationship('repository', 'full_name')
                ->searchable()->preload()->required(),
            TextInput::make('locale')->default('vi')->required()->maxLength(12),
            Textarea::make('summary')->maxLength(10000)->columnSpanFull(),
            Textarea::make('body')->columnSpanFull(),
            Select::make('review_status')
                ->options([
                    'draft' => 'Draft',
                    'in_review' => 'In review',
                    'approved' => 'Approved',
                    'rejected' => 'Rejected',
                ])
                ->default('draft')->required()
                ->visible(fn (): bool => auth()->user()?->isAdmin() ?? false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('repository.full_name')->searchable(),
                TextColumn::make('locale')->badge(),
                TextColumn::make('review_status')->badge(),
                TextColumn::make('revision')->sortable(),
                TextColumn::make('updated_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('review_status')->options([
                    'draft' => 'Draft',
                    'in_review' => 'In review',
                    'approved' => 'Approved',
                    'rejected' => 'Rejected',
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
            'index' => Pages\ListRepositoryContents::route('/'),
            'create' => Pages\CreateRepositoryContent::route('/create'),
            'edit' => Pages\EditRepositoryContent::route('/{record}/edit'),
        ];
    }
}
