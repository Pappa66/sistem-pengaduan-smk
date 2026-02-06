<?php

namespace App\Filament\Admin\Resources\TanggapanResource\Pages;

use App\Filament\Admin\Resources\TanggapanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTanggapans extends ListRecords
{
    protected static string $resource = TanggapanResource::class;

    protected function getHeaderActions(): array
    {
        return [
        Actions\CreateAction::make()
            ->label('Tambah Tanggapan Baru')
            ->modal(), 
    ];
    }
}
