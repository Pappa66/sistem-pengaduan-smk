<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\PetugasResource\Pages;
use App\Filament\Admin\Resources\PetugasResource\RelationManagers;
use App\Models\Petugas;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Illuminate\Support\Facades\Hash;

class PetugasResource extends Resource
{
    protected static ?string $model = Petugas::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
{
    return $form->schema([
        TextInput::make('nama_petugas')->required(),
        TextInput::make('username')->required()->unique(ignoreRecord: true),
        TextInput::make('password')
            ->password()
            ->dehydrateStateUsing(fn ($state) => Hash::make($state))
            ->required(fn (string $context): bool => $context === 'create'),
        TextInput::make('telp')->tel(),
        Select::make('level')
            ->options([
                'admin' => 'Admin',
                'petugas' => 'Petugas',
            ])->required(),
    ]);
}

        public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('nama_petugas')->sortable(),
            Tables\Columns\TextColumn::make('username'),
            Tables\Columns\TextColumn::make('telp'),
            Tables\Columns\BadgeColumn::make('level')
                ->colors([
                    'primary' => 'admin',
                    'success' => 'petugas',
                ]),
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
            'index' => Pages\ListPetugas::route('/'),
            'create' => Pages\CreatePetugas::route('/create'),
            'edit' => Pages\EditPetugas::route('/{record}/edit'),
        ];
    }
}
