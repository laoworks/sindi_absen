<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AbsensiResource\Pages;
use App\Models\Absensi;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists;
use Filament\Infolists\Infolist;

class AbsensiResource extends Resource
{
    protected static ?string $model = Absensi::class;
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Absensi';
    protected static ?string $pluralLabel = 'Data Absensi';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->label('Guru')
                    ->options(User::where('role', 'guru')->pluck('name', 'id'))
                    ->required()
                    ->searchable(),
                Forms\Components\DatePicker::make('tanggal')
                    ->required(),
                Forms\Components\TimePicker::make('waktu_masuk')
                    ->label('Waktu Masuk'),
                Forms\Components\TimePicker::make('waktu_pulang')
                    ->label('Waktu Pulang'),
                Forms\Components\Select::make('status_masuk')
                    ->options([
                        'tepat_waktu' => 'Tepat Waktu',
                        'terlambat' => 'Terlambat',
                    ]),
                Forms\Components\Select::make('status_pulang')
                    ->options([
                        'tepat_waktu' => 'Tepat Waktu',
                        'lebih_awal' => 'Lebih Awal',
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Guru')
                    ->searchable(),
                Tables\Columns\TextColumn::make('tanggal')
                    ->date('d/m/Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('waktu_masuk')
                    ->time('H:i:s')
                    ->label('Jam Masuk'),
                Tables\Columns\TextColumn::make('waktu_pulang')
                    ->time('H:i:s')
                    ->label('Jam Pulang'),
                Tables\Columns\BadgeColumn::make('status_masuk')
                    ->label('Status Masuk')
                    ->colors([
                        'success' => 'tepat_waktu',
                        'danger' => 'terlambat',
                    ]),
                Tables\Columns\ImageColumn::make('foto_masuk')
                    ->label('Foto Masuk')
                    ->circular(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('user_id')
                    ->label('Guru')
                    ->options(User::where('role', 'guru')->pluck('name', 'id')),
                Tables\Filters\Filter::make('tanggal')
                    ->form([
                        Forms\Components\DatePicker::make('dari_tanggal'),
                        Forms\Components\DatePicker::make('sampai_tanggal'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['dari_tanggal'], fn($q) => $q->whereDate('tanggal', '>=', $data['dari_tanggal']))
                            ->when($data['sampai_tanggal'], fn($q) => $q->whereDate('tanggal', '<=', $data['sampai_tanggal']));
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAbsensis::route('/'),
            'create' => Pages\CreateAbsensi::route('/create'),
            'edit' => Pages\EditAbsensi::route('/{record}/edit'),
        ];
    }
}
