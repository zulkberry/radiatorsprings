<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Exports\AjukanPelatihanExporter;
use App\Filament\Admin\Resources\AjukanPelatihanResource\Pages;
use App\Models\AjukanPelatihan;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use Filament\Tables\Actions\ExportAction;
use Filament\Tables\Filters\SelectFilter;

class AjukanPelatihanResource extends Resource
{
    protected static ?string $model = AjukanPelatihan::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationGroup = 'Formulir Pendaftaran';
    protected static ?string $navigationLabel = 'Pelatihan & Sertifikasi';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nama_lengkap')->required(),
            Forms\Components\TextInput::make('asal_institusi')->required(),
            Forms\Components\TextInput::make('program_studi'),
            Forms\Components\TextInput::make('jenis_pelatihan')->required(),
            Forms\Components\TextInput::make('jenis_sertifikasi')->required(),
            Forms\Components\TextInput::make('skema_pelatihan')->required(),
            Forms\Components\Textarea::make('alasan')->rows(3),
            Forms\Components\TextInput::make('whatsapp')->required(),
            Forms\Components\TextInput::make('email')->email()->required(),
            Forms\Components\FileUpload::make('cv_path')
                ->label('Upload CV')
                ->directory('lampiran_pelatihan')
                ->required(),
            Forms\Components\FileUpload::make('surat_pengantar_path')
                ->label('Upload Surat Pengantar')
                ->directory('lampiran_pelatihan'),
        ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_lengkap')->searchable(),
                Tables\Columns\TextColumn::make('asal_institusi'),
                Tables\Columns\TextColumn::make('program_studi'),
                Tables\Columns\TextColumn::make('jenis_pelatihan'),
                Tables\Columns\TextColumn::make('jenis_sertifikasi'),
                Tables\Columns\TextColumn::make('skema_pelatihan'),
                Tables\Columns\TextColumn::make('whatsapp'),
                Tables\Columns\TextColumn::make('email'),
                Tables\Columns\TextColumn::make('created_at')->dateTime('d M Y H:i'),
            ])
            ->filters([
                SelectFilter::make('jenis_pelatihan')
                    ->label('Filter Jenis Pelatihan')
                    ->options(
                        AjukanPelatihan::pluck('jenis_pelatihan', 'jenis_pelatihan')->unique()
                    )
                    ->searchable(),
            ])
            ->headerActions([
                ExportAction::make()
                    ->label('Export XLSX')
                    ->exporter(AjukanPelatihanExporter::class)
                    ->fileName('Data_Pelatihan_' . now()->format('Ymd_His')),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAjukanPelatihans::route('/'),
            'create' => Pages\CreateAjukanPelatihan::route('/create'),
            'edit' => Pages\EditAjukanPelatihan::route('/{record}/edit'),
        ];
    }
}
