<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\PengaduanResource\Pages;
use App\Filament\Admin\Resources\PengaduanResource\RelationManagers;
use App\Models\Pengaduan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\ImageColumn; 
use Filament\Tables\Filters\SelectFilter; 
use Filament\Tables\Filters\Filter; 


class PengaduanResource extends Resource
{
    protected static ?string $model = Pengaduan::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';


public static function form(Form $form): Form
{
    return $form->schema([
        DatePicker::make('tgl_pengaduan')
            ->default(now()) // Otomatis isi tanggal hari ini
            ->required(),
        Select::make('nis')
            ->relationship('siswa', 'nama') // Pilih siswa pelapor
            ->required(),
        Select::make('id_kategori')
            ->relationship('kategori', 'nama_kategori')
            ->required(),
        TextInput::make('lokasi')->required(),
        Textarea::make('isi_laporan')->required(),
        Select::make('status')
            ->options([
                '0' => 'Menunggu',
                'proses' => 'Proses',
                'selesai' => 'Selesai',
            ])->default('0'),
        FileUpload::make('foto')
            ->image() // Hanya menerima file gambar
            ->directory('pengaduan-foto') // Folder penyimpanan
            ->visibility('public'),
    ]);
}



    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // Menampilkan Tanggal Laporan
                Tables\Columns\TextColumn::make('tgl_pengaduan')
                    ->label('Tanggal')
                    ->date()
                    ->sortable(),

                // Menampilkan Nama Siswa (Relasi)
                Tables\Columns\TextColumn::make('siswa.nama')
                    ->label('Pelapor')
                    ->searchable()
                    ->sortable(),

                // Menampilkan Foto Bukti (Evidence)
                Tables\Columns\ImageColumn::make('foto')
                    ->label('Bukti Fisik')
                    ->circular(),

                // Status dengan Badge Warna Pastel
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        '0' => 'danger',
                        'proses' => 'warning',
                        'selesai' => 'success',
                    }),
            ])
            ->filters([
                // FILTER 1: Per Siswa (Sesuai Syarat Paket 3)
                Tables\Filters\SelectFilter::make('nis')
                    ->relationship('siswa', 'nama')
                    ->label('Filter Siswa'),

                // FILTER 2: Per Kategori (Sesuai Syarat Paket 3)
                Tables\Filters\SelectFilter::make('id_kategori')
                    ->relationship('kategori', 'nama_kategori')
                    ->label('Filter Kategori'),

                // FILTER 3: Per Tanggal (Sesuai Syarat Paket 3)
                Tables\Filters\Filter::make('tgl_pengaduan')
                    ->form([
                        Forms\Components\DatePicker::make('dari'),
                        Forms\Components\DatePicker::make('sampai'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['dari'], fn($q) => $q->whereDate('tgl_pengaduan', '>=', $data['dari']))
                            ->when($data['sampai'], fn($q) => $q->whereDate('tgl_pengaduan', '<=', $data['sampai']));
                    })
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
            'index' => Pages\ListPengaduans::route('/'),
            'create' => Pages\CreatePengaduan::route('/create'),
            'edit' => Pages\EditPengaduan::route('/{record}/edit'),
        ];
    }
}
