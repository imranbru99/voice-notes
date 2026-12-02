<?php

namespace App\Filament\DeskWidgets;

use App\Models\VoiceNote;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Voice', (string) VoiceNote::query()->count())
                ->description('Voicecatch records')
                ->color('primary'),
        ];
    }
}
