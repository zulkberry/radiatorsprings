<?php

namespace App\Filament\Admin\Exports;

use App\Models\AjukanPelatihan;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Models\Export;

class AjukanPelatihanExporter extends Exporter
{
    protected static ?string $model = AjukanPelatihan::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('nama_lengkap')->label('Nama Lengkap'),
            ExportColumn::make('asal_institusi')->label('Asal Institusi'),
            ExportColumn::make('program_studi')->label('Program Studi'),
            ExportColumn::make('jenis_pelatihan')->label('Jenis Pelatihan'),
            ExportColumn::make('jenis_sertifikasi')->label('Jenis Sertifikasi'),
            ExportColumn::make('skema_pelatihan')->label('Skema Pelatihan'),
            ExportColumn::make('whatsapp')->label('WhatsApp'),
            ExportColumn::make('email')->label('Email'),
            ExportColumn::make('created_at')->label('Tanggal Daftar'),
        ];
    }

    // ✔ NON STATIC + ADA PARAMETER Export → 100% sesuai parent
    public function getFileName(Export $export): string
    {
        return 'data_pelatihan_' . now()->format('Ymd_His');
    }

    // ✔ STATIC + ADA PARAMETER → 100% sesuai parent
    public static function getCompletedNotificationBody(Export $export): string
    {
        return 'Export data Pelatihan & Sertifikasi berhasil dibuat dan siap diunduh.';
    }
}
