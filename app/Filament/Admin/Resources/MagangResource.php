<?php

namespace App\Filament\Admin\Resources;

use App\Models\Magang;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use App\Filament\Admin\Exports\MagangExporter;

class MagangResource extends Resource
{
    protected static ?string $model = Magang::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document';
    protected static ?string $navigationLabel = 'Data Magang';
    protected static ?string $navigationGroup = 'Formulir Pendaftaran';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            TextInput::make('nama_sekolah')->disabled(),
            TextInput::make('nama_peserta')->disabled(),
            TextInput::make('jurusan')->disabled(),
            TextInput::make('email')->disabled(),
            TextInput::make('whatsapp')->disabled(),
            TextInput::make('motivasi')->disabled(),
            FileUpload::make('cv')->disk('public')->directory('magang/cv')->disabled(),
            FileUpload::make('surat_rekomendasi')->disk('public')->directory('magang/rekomendasi')->disabled(),
            FileUpload::make('transkrip')->disk('public')->directory('magang/transkrip')->disabled(),
            FileUpload::make('portofolio')->disk('public')->directory('magang/portofolio')->disabled(),
        ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->headerActions([
                Tables\Actions\ExportAction::make()
                    ->exporter(MagangExporter::class)
            ])
            ->columns([
                TextColumn::make('nama_peserta')->searchable(),
                TextColumn::make('nama_sekolah')->searchable(),
                TextColumn::make('jenis_program'),
                TextColumn::make('lama_magang'),
                TextColumn::make('divisi'),
                TextColumn::make('created_at')->dateTime(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => MagangResource\Pages\ListMagangs::route('/'),
        ];
    }
}
