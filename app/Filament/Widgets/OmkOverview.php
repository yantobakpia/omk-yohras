<?php

namespace App\Filament\Widgets;

use App\Models\Evaluation;
use App\Models\Event;
use App\Models\Member;
use App\Models\Neighborhood;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OmkOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $activeMembers = Member::query()->where('status', 'active')->count();
        $upcomingEvents = Event::query()->upcoming(now())->where('start_at', '>=', now())->count();
        $newEvaluations = Evaluation::query()->new()->count();
        $birthdays = Member::query()->birthdayInMonth(now()->month)->count();

        return [
            Stat::make('Anggota aktif', (string) $activeMembers)
                ->description(Member::query()->count().' anggota tercatat')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success'),
            Stat::make('Lingkungan', (string) Neighborhood::query()->where('is_active', true)->count())
                ->description('Lingkungan aktif')
                ->descriptionIcon('heroicon-m-map-pin')
                ->color('primary'),
            Stat::make('Agenda mendatang', (string) $upcomingEvents)
                ->description('Kegiatan belum terlaksana')
                ->descriptionIcon('heroicon-m-calendar-days')
                ->color('info'),
            Stat::make('Masukan baru', (string) $newEvaluations)
                ->description('Belum ditinjau pengurus')
                ->descriptionIcon('heroicon-m-inbox')
                ->color($newEvaluations > 0 ? 'danger' : 'gray'),
            Stat::make('Ulang tahun bulan ini', (string) $birthdays)
                ->description(now()->translatedFormat('F Y'))
                ->descriptionIcon('heroicon-m-cake')
                ->color('warning'),
        ];
    }
}
