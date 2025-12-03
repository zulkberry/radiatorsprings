<?php

namespace App\Filament\Admin\Resources;

use App\Models\AjukanTeachingFactory;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Tables\Actions\ExportAction;
use Filament\Tables\Filters\SelectFilter;
use App\Filament\Admin\Exports\TeachingFactoryExporter;
use App\Filament\Admin\Resources\AjukanTeachingFactoryResource\Pages;

class AjukanTeachingFactoryResource extends Resource
{
    protected static ?string $model = AjukanTeachingFactory::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';
    protected static ?string $navigationGroup = 'Formulir Pendaftaran';
    protected static ?string $navigationLabel = 'Data Teaching Factory';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nama_instansi')
                ->label('Nama Sekolah / Universitas')
                ->required(),
            Forms\Components\TextInput::make('nama_penanggung_jawab')
                ->label('Nama Penanggung Jawab')
                ->required(),
            Forms\Components\TextInput::make('jabatan_penanggung_jawab')
                ->label('Jabatan')
                ->required(),
            Forms\Components\TextInput::make('email')
                ->label('Email')
                ->email()
                ->required(),
            Forms\Components\TextInput::make('whatsapp')
                ->label('Nomor WhatsApp')
                ->required(),
            Forms\Components\Textarea::make('alamat_instansi')
                ->label('Alamat Instansi')
                ->required(),
            Forms\Components\TextInput::make('jumlah_peserta')
                ->label('Jumlah Peserta')
                ->numeric()
                ->required(),
            Forms\Components\Textarea::make('deskripsi_kolaborasi')
                ->label('Rencana Kolaborasi'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_instansi')
                    ->label('Sekolah/Universitas')
                    ->searchable(),
                Tables\Columns\TextColumn::make('nama_penanggung_jawab')
                    ->label('Penanggung Jawab'),
                Tables\Columns\TextColumn::make('jabatan_penanggung_jawab')
                    ->label('Jabatan'),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email'),
                Tables\Columns\TextColumn::make('whatsapp')
                    ->label('WhatsApp'),
                Tables\Columns\TextColumn::make('alamat_instansi')
                    ->label('Alamat')
                    ->limit(30),
                Tables\Columns\TextColumn::make('jumlah_peserta')
                    ->label('Jumlah'),
                Tables\Columns\TextColumn::make('deskripsi_kolaborasi')
                    ->label('Rencana Kolaborasi')
                    ->limit(30),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Diajukan pada')
                    ->dateTime('d M Y H:i'),
            ])
            ->filters([
                SelectFilter::make('nama_instansi')
                    ->label('Filter Instansi')
                    ->options(
                        AjukanTeachingFactory::pluck('nama_instansi', 'nama_instansi')->unique()
                    )
                    ->searchable(),
            ])
            ->headerActions([
                ExportAction::make()
                    ->label('Export XLSX')
                    ->exporter(TeachingFactoryExporter::class), // ⬅️ INI YANG BENAR
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAjukanTeachingFactories::route('/'),
            'create' => Pages\CreateAjukanTeachingFactory::route('/create'),
            'edit' => Pages\EditAjukanTeachingFactory::route('/{record}/edit'),
        ];
    }
}
