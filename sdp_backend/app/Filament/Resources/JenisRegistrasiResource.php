<?php

namespace App\Filament\Resources;

use App\Filament\Resources\JenisRegistrasiResource\Pages;
use App\Models\JenisRegistrasi;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class JenisRegistrasiResource extends Resource
{
    protected static ?string $model = JenisRegistrasi::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Hidden::make('user_id')
                    ->default(fn() => Auth::id())
                    ->required(),

                Forms\Components\TextInput::make('id_jenis_registrasi')
                    ->label('ID Registrasi (Unique)')
                    ->disabled(fn(string $context): bool => $context === 'edit')
                    ->required(),

                Forms\Components\TextInput::make('jenis_registrasi')
                    ->label('Nama Jenis Registrasi')
                    ->required(),

                Forms\Components\TextInput::make('urutan_tampil')
                    ->label('Urutan Tampil (Angka)')
                    ->numeric()
                    ->required(),

                Forms\Components\Textarea::make('keterangan')
                    ->label('Keterangan')
                    ->rows(3),

                Forms\Components\Radio::make('keperluan_peradilan')
                    ->label('Keperluan Peradilan')
                    ->options([
                        'Ya' => 'Ya',
                        'Tidak' => 'Tidak',
                    ])
                    ->default('Tidak')
                    ->inline()
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // BAGIAN INI YANG DIGANTI:
                Tables\Columns\TextColumn::make('id_jenis_registrasi')
                    ->label('ID Registrasi')
                    ->state(fn($record) => $record['id_jenis_registrasi']) // <--- Pakai tanda kurung siku [] seperti ini, bukan tanda panah ->
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('jenis_registrasi')
                    ->label('Nama Jenis Registrasi')
                    ->searchable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('urutan_tampil')
                    ->label('Urutan')
                    ->sortable(),

                Tables\Columns\TextColumn::make('keperluan_peradilan')
                    ->label('Peradilan'),

                Tables\Columns\TextColumn::make('keterangan')
                    ->label('Keterangan')
                    ->limit(30)
                    ->placeholder('-'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->color('warning'),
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
        return [
            //
        ];
    }

    public static function canEdit(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return Auth::user()?->role === 'Admin';
    }

    public static function canDelete(\Illuminate\Database\Eloquent\Model $record): bool
    {
        return Auth::user()?->role === 'Admin';
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListJenisRegistrasis::route('/'),
            'create' => Pages\CreateJenisRegistrasi::route('/create'),
            'edit' => Pages\EditJenisRegistrasi::route('/{record}/edit'),
        ];
    }
}
