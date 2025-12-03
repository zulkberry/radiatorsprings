<?php

namespace App\Filament\Admin\Exports;

use App\Models\AjukanPelatihan;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;

class AjukanPelatihanExporter extends Exporter
{
    protected static ?string $model = AjukanPelatihan::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')->label('ID'),
            ExportColumn::make('nama_lengkap')->label('Nama Lengkap'),
            ExportColumn::make('asal_sekolah')->label('Asal Sekolah'),
            ExportColumn::make('jurusan')->label('Jurusan'),
            ExportColumn::make('jenis_pelatihan')->label('Jenis Pelatihan'),
            ExportColumn::make('jenis_sertifikasi')->label('Jenis Sertifikasi'),
            ExportColumn::make('skema_pelatihan')->label('Skema Pelatihan'),
            ExportColumn::make('whatsapp')->label('WhatsApp'),
            ExportColumn::make('email')->label('Email'),
            ExportColumn::make('alasan')->label('Alasan'),
            ExportColumn::make('created_at')->label('Tanggal Pengajuan'),
        ];
    }

    public static function getCompletedNotificationMessage(): ?string
    {
        return 'Export data pengajuan pelatihan berhasil!';
    }
}
