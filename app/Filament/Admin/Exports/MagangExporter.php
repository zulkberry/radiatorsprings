<?php

namespace App\Filament\Admin\Exports;

use App\Models\Magang;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Models\Export;

class MagangExporter extends Exporter
{
    protected static ?string $model = Magang::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('nama_peserta')->label('Nama Peserta'),
            ExportColumn::make('nama_sekolah')->label('Nama Sekolah'),
            ExportColumn::make('jenis_program')->label('Jenis Program'),
            ExportColumn::make('lama_magang')->label('Lama Magang'),
            ExportColumn::make('divisi')->label('Divisi'),
            ExportColumn::make('email')->label('Email'),
            ExportColumn::make('whatsapp')->label('WhatsApp'),
            ExportColumn::make('motivasi')->label('Motivasi'),
            ExportColumn::make('created_at')
                ->label('Tanggal Daftar')
                ->formatStateUsing(fn ($state) => $state->format('d-m-Y H:i')),
        ];
    }

    // Cocokkan signature dengan parent: static, parameter Export, return string
    public static function getCompletedNotificationTitle(Export $export): string
    {
        return 'Export Data Magang Selesai';
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        return 'File export Data Magang sudah siap diunduh.';
    }
}
