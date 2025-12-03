<?php

namespace App\Filament\Admin\Resources;

use App\Models\TesPsikologi;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Tables\Actions\ExportAction;
use Filament\Tables\Filters\SelectFilter;
use App\Filament\Admin\Exports\TesPsikologiExporter;
use App\Filament\Admin\Resources\TesPsikologiResource\Pages;

class TesPsikologiResource extends Resource
{
    protected static ?string $model = TesPsikologi::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';
    protected static ?string $navigationGroup = 'Formulir Pendaftaran';
    protected static ?string $navigationLabel = 'Data Tes Psikologi';
    protected static ?string $pluralModelLabel = 'Tes Psikologi';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nama_lengkap')->required(),
            Forms\Components\Select::make('jenis_kelamin')
                ->options([
                    'Laki-laki' => 'Laki-laki',
                    'Perempuan' => 'Perempuan',
                ])->required(),
            Forms\Components\DatePicker::make('tanggal_lahir')->required(),
            Forms\Components\TextInput::make('asal_sekolah')->required(),
            Forms\Components\TextInput::make('program_studi')->required(),
            Forms\Components\TextInput::make('nomor_whatsapp')->required(),
            Forms\Components\TextInput::make('email')->email()->required(),
            Forms\Components\Select::make('jenis_tes')
                ->options([
                    'Tes Minat & Bakat' => 'Tes Minat & Bakat',
                    'Tes Kesiapan Kerja' => 'Tes Kesiapan Kerja',
                    'Tes Lainnya' => 'Tes Lainnya',
                ])->required(),
            Forms\Components\Radio::make('skema_tes')
                ->options([
                    'Online (CBT)' => 'Online (CBT)',
                    'Offline' => 'Offline',
                ])->required(),
            Forms\Components\Textarea::make('tujuan')->rows(4),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_lengkap')->searchable(),
                Tables\Columns\TextColumn::make('jenis_kelamin'),
                Tables\Columns\TextColumn::make('tanggal_lahir')->date(),
                Tables\Columns\TextColumn::make('asal_sekolah'),
                Tables\Columns\TextColumn::make('program_studi'),
                Tables\Columns\TextColumn::make('nomor_whatsapp'),
                Tables\Columns\TextColumn::make('email'),
                Tables\Columns\TextColumn::make('jenis_tes'),
                Tables\Columns\TextColumn::make('skema_tes'),
                Tables\Columns\TextColumn::make('tujuan')->limit(30),
                Tables\Columns\TextColumn::make('created_at')->label('Diajukan')->since(),
            ])
            ->filters([
                SelectFilter::make('jenis_tes')
                    ->label('Filter Jenis Tes')
                    ->options(TesPsikologi::pluck('jenis_tes', 'jenis_tes')->unique())
                    ->searchable(),
            ])
            ->headerActions([
                ExportAction::make()
                    ->label('Export XLSX')
                    ->exporter(TesPsikologiExporter::class)
                    ->fileName('Data_TesPsikologi_' . now()->format('Ymd_His')),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTesPsikologis::route('/'),
            'create' => Pages\CreateTesPsikologi::route('/create'),
            'edit' => Pages\EditTesPsikologi::route('/{record}/edit'),
        ];
    }
}
