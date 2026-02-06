<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Pengaduan;
use App\Models\Siswa;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
{
    return [
        Stat::make('Aspirasi Masuk', Pengaduan::count())
            ->description('Total laporan')
            ->descriptionIcon('heroicon-m-chat-bubble-left')
            ->color('info'), // Warna Biru Pastel
        Stat::make('Belum Ditanggapi', Pengaduan::where('status', '0')->count())
            ->description('Perlu respon')
            ->descriptionIcon('heroicon-m-clock')
            ->color('warning'), // Warna Amber/Kuning Pastel
        Stat::make('Selesai', Pengaduan::where('status', 'selesai')->count())
            ->description('Tuntas dikerjakan')
            ->descriptionIcon('heroicon-m-check-badge')
            ->color('success'), // Warna Hijau Pastel
    ];
}
}
