<?php

namespace App\Filament\Admin\Exports;

use App\Models\TesPsikologi;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Models\Export;

class TesPsikologiExporter extends Exporter
{
    protected static ?string $model = TesPsikologi::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('nama_lengkap')->label('Nama Lengkap'),
            ExportColumn::make('jenis_kelamin')->label('Jenis Kelamin'),
            ExportColumn::make('tanggal_lahir')->label('Tanggal Lahir'),
            ExportColumn::make('asal_sekolah')->label('Asal Sekolah'),
            ExportColumn::make('program_studi')->label('Program Studi'),
            ExportColumn::make('nomor_whatsapp')->label('Nomor WhatsApp'),
            ExportColumn::make('email')->label('Email'),
            ExportColumn::make('jenis_tes')->label('Jenis Tes'),
            ExportColumn::make('skema_tes')->label('Skema Tes'),
            ExportColumn::make('tujuan')->label('Tujuan'),
            ExportColumn::make('created_at')
                ->label('Tanggal Diajukan')
                ->formatStateUsing(fn ($state) => $state->format('d-m-Y H:i')),
        ];
    }

    public static function getCompletedNotificationTitle(Export $export): string
    {
        return 'Export Data Tes Psikologi Selesai';
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        return 'File Excel sudah siap diunduh.';
    }
}
