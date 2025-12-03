<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\NomorResource\Pages;
use App\Filament\Admin\Resources\NomorResource\RelationManagers;
use App\Models\Nomor;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class NomorResource extends Resource
{
    protected static ?string $model = Nomor::class;

    protected static ?string $navigationIcon = 'heroicon-o-phone';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('phone_number')
                    ->label('Nomor WhatsApp')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('phone_number')
                    ->label('Nomor WA')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListNomors::route('/'),
            'create' => Pages\CreateNomor::route('/create'),
            'edit' => Pages\EditNomor::route('/{record}/edit'),
        ];
    }
}
