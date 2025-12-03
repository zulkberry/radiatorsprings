<?php

namespace App\Filament\Admin\Exports;

use App\Models\AjukanTeachingFactory;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Models\Export;

class TeachingFactoryExporter extends Exporter
{
    protected static ?string $model = AjukanTeachingFactory::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('nama_instansi')
                ->label('Nama Instansi'),

            ExportColumn::make('nama_penanggung_jawab')
                ->label('Penanggung Jawab'),

            ExportColumn::make('jabatan_penanggung_jawab')
                ->label('Jabatan'),

            ExportColumn::make('email')
                ->label('Email'),

            ExportColumn::make('whatsapp')
                ->label('WhatsApp'),

            ExportColumn::make('alamat_instansi')
                ->label('Alamat Instansi'),

            ExportColumn::make('jumlah_peserta')
                ->label('Jumlah Peserta'),

            ExportColumn::make('deskripsi_kolaborasi')
                ->label('Rencana Kolaborasi'),

            ExportColumn::make('created_at')
                ->label('Tanggal Diajukan')
                ->formatStateUsing(fn ($state) => $state->format('d-m-Y H:i')),
        ];
    }

    /**
     * NOTE:
     * Make these static and match the parent's signature (Export $export) and return type.
     * Some Filament versions require non-nullable string; use string to be compatible.
     */
    public static function getCompletedNotificationTitle(Export $export): string
    {
        return 'Export Teaching Factory Selesai';
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        return 'File export Teaching Factory sudah siap diunduh.';
    }
}
