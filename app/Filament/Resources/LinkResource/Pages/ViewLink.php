<?php

namespace App\Filament\Resources\LinkResource\Pages;

use App\Filament\Resources\LinkResource;
use App\Models\Link;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewLink extends ViewRecord
{
    protected static string $resource = LinkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('open')
                ->label('Перейти по ссылке')
                ->icon('heroicon-m-arrow-top-right-on-square')
                ->url(fn (Link $record) => $record->short_url, shouldOpenInNewTab: true),
            Actions\DeleteAction::make(),
        ];
    }
}
