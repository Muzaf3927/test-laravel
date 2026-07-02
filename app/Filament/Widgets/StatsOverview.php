<?php

namespace App\Filament\Widgets;

use App\Models\Click;
use App\Models\Link;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $userId = Auth::id();

        $linksCount = Link::where('user_id', $userId)->count();

        $clicksCount = Click::whereHas('link', fn ($q) => $q->where('user_id', $userId))->count();

        return [
            Stat::make('Всего ссылок', $linksCount)
                ->description('Созданные вами короткие ссылки')
                ->descriptionIcon('heroicon-m-link')
                ->color('primary'),

            Stat::make('Всего переходов', $clicksCount)
                ->description('Суммарно по всем ссылкам')
                ->descriptionIcon('heroicon-m-cursor-arrow-ripple')
                ->color('success'),
        ];
    }
}
