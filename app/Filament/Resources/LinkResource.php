<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LinkResource\Pages;
use App\Filament\Resources\LinkResource\RelationManagers\ClicksRelationManager;
use App\Models\Link;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class LinkResource extends Resource
{
    protected static ?string $model = Link::class;

    protected static ?string $navigationIcon = 'heroicon-o-link';

    protected static ?string $navigationLabel = 'Мои ссылки';

    protected static ?string $modelLabel = 'ссылка';

    protected static ?string $pluralModelLabel = 'Ссылки';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('original_url')
                    ->label('Оригинальный URL')
                    ->placeholder('https://example.com/very/long/page')
                    ->url()
                    ->required()
                    ->maxLength(2048)
                    ->columnSpanFull(),

                Forms\Components\TextInput::make('short_code')
                    ->label('Короткий код')
                    ->helperText('Необязательно. Оставьте пустым для автогенерации. Ровно 6 символов: a–z, 0–9.')
                    ->minLength(6)
                    ->maxLength(6)
                    ->regex('/^[a-z0-9]{6}$/')
                    ->unique(ignoreRecord: true)
                    ->dehydrateStateUsing(fn (?string $state) => $state ?: null)
                    ->disabled(fn (string $operation) => $operation === 'edit'),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\Section::make('Ссылка')
                    ->columns(3)
                    ->schema([
                        Infolists\Components\TextEntry::make('short_url')
                            ->label('Короткая ссылка')
                            ->state(fn (Link $record) => $record->short_url)
                            ->copyable()
                            ->copyMessage('Скопировано!')
                            ->icon('heroicon-m-link'),

                        Infolists\Components\TextEntry::make('clicks_count')
                            ->label('Всего переходов')
                            ->state(fn (Link $record) => $record->clicks()->count())
                            ->badge()
                            ->color('success'),

                        Infolists\Components\TextEntry::make('created_at')
                            ->label('Создана')
                            ->dateTime('d.m.Y H:i'),

                        Infolists\Components\TextEntry::make('original_url')
                            ->label('Оригинальный URL')
                            ->url(fn (Link $record) => $record->original_url, shouldOpenInNewTab: true)
                            ->color('primary')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('short_code')
                    ->label('Короткая ссылка')
                    ->formatStateUsing(fn (Link $record) => $record->short_url)
                    ->copyable()
                    ->copyableState(fn (Link $record) => $record->short_url)
                    ->copyMessage('Скопировано!')
                    ->icon('heroicon-m-link')
                    ->searchable(),

                Tables\Columns\TextColumn::make('original_url')
                    ->label('Оригинальный URL')
                    ->limit(50)
                    ->tooltip(fn (Link $record) => $record->original_url)
                    ->url(fn (Link $record) => $record->original_url, shouldOpenInNewTab: true)
                    ->color('primary')
                    ->searchable(),

                Tables\Columns\TextColumn::make('clicks_count')
                    ->label('Переходы')
                    ->counts('clicks')
                    ->badge()
                    ->color('success')
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Создана')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([
                Tables\Actions\Action::make('open')
                    ->label('Перейти')
                    ->icon('heroicon-m-arrow-top-right-on-square')
                    ->url(fn (Link $record) => $record->short_url, shouldOpenInNewTab: true),
                Tables\Actions\ViewAction::make()
                    ->label('Статистика'),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Ссылок пока нет')
            ->emptyStateDescription('Создайте первую короткую ссылку.');
    }

    public static function getRelations(): array
    {
        return [
            ClicksRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLinks::route('/'),
            'create' => Pages\CreateLink::route('/create'),
            'view' => Pages\ViewLink::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('user_id', Auth::id());
    }
}
