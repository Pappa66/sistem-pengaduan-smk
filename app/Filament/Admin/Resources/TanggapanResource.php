<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\TanggapanResource\Pages;
use App\Filament\Admin\Resources\TanggapanResource\RelationManagers;
use App\Models\Tanggapan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;


class TanggapanResource extends Resource
{
    protected static ?string $model = Tanggapan::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
{
    return $form->schema([
        Select::make('id_pengaduan')
            ->relationship('pengaduan', 'isi_laporan') // Pilih laporan mana yang ditanggapi
            ->required(),
        DatePicker::make('tgl_tanggapan')
            ->default(now())
            ->required(),
        Textarea::make('tanggapan')->required(),
        // Otomatis mengambil ID petugas yang sedang login
        Forms\Components\Hidden::make('id_petugas')
            ->default(auth()->id()), 
    ]);
}

    public static function table(Table $table): Table
{
    return $table
        ->columns([
            // Mengisi Kolom agar Teks Tidak Kosong
            Tables\Columns\TextColumn::make('pengaduan.isi_laporan')
                ->label('Laporan Aspirasi')
                ->limit(30)
                ->searchable(),
            Tables\Columns\TextColumn::make('tgl_tanggapan')
                ->label('Tanggal Balas')
                ->date(),
            Tables\Columns\TextColumn::make('tanggapan')
                ->label('Isi Tanggapan')
                ->limit(50),
            Tables\Columns\TextColumn::make('petugas.nama_petugas')
                ->label('Oleh Petugas'),
        ])
        ->actions([
            // 1. Edit Action dengan Icon & Modal (Popup)
            Tables\Actions\EditAction::make()
                ->icon('heroicon-m-pencil-square') // Gunakan Icon
                ->label('') // Hilangkan teks agar hanya icon yang muncul
                ->modal(), // MEMBUAT EDIT JADI POPUP
            
            // 2. Delete Action dengan Alert Konfirmasi
            Tables\Actions\DeleteAction::make()
                ->icon('heroicon-m-trash')
                ->label('')
                ->requiresConfirmation() // ALERT KONFIRMASI
                ->modalHeading('Hapus Tanggapan')
                ->modalDescription('Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak bisa dibatalkan.'),
        ]);
}

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTanggapans::route('/'),
            'create' => Pages\CreateTanggapan::route('/create'),
            'edit' => Pages\EditTanggapan::route('/{record}/edit'),
        ];
    }
}
