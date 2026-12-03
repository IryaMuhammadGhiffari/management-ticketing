<?php

namespace App\Filament\Resources\Tickets\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TicketInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Ringkasan tiket')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('nomor_tiket')
                            ->label('Nomor tiket')
                            ->weight('bold'),
                        TextEntry::make('status')
                            ->badge(),
                        TextEntry::make('prioritas')
                            ->label('Prioritas')
                            ->badge()
                            ->placeholder('-'),
                        TextEntry::make('waktu_laporan')
                            ->label('Waktu laporan')
                            ->dateTime('d M Y H:i'),
                        TextEntry::make('waktu_input')
                            ->label('Waktu input')
                            ->dateTime('d M Y H:i'),
                        TextEntry::make('sumber')
                            ->label('Sumber')
                            ->formatStateUsing(fn (?string $state): string => match ($state) {
                                'whatsapp_manual' => 'WhatsApp (manual)',
                                default => (string) $state,
                            }),
                        TextEntry::make('pelapor_nama')
                            ->label('Pelapor'),
                        TextEntry::make('pelapor_kontak')
                            ->label('Kontak pelapor')
                            ->placeholder('-'),
                        TextEntry::make('jalur')
                            ->label('Jalur pencatatan')
                            ->formatStateUsing(fn (?string $state): string => match ($state) {
                                'lengkap' => 'Lengkap',
                                'cepat' => 'Cepat',
                                default => (string) $state,
                            }),
                        TextEntry::make('deskripsi')
                            ->label('Deskripsi masalah')
                            ->columnSpanFull(),
                    ]),
                Section::make('Perangkat dan lokasi')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('unit.serial_number')
                            ->label('Nomor seri unit'),
                        TextEntry::make('unit.type')
                            ->label('Tipe perangkat'),
                        TextEntry::make('unit.app_version')
                            ->label('Versi aplikasi')
                            ->placeholder('-'),
                        TextEntry::make('unit.location.name')
                            ->label('Lokasi'),
                        TextEntry::make('unit.location.client.name')
                            ->label('Klien'),
                        TextEntry::make('unit.service_status')
                            ->label('Status layanan unit')
                            ->badge(),
                    ]),
                Section::make('Klasifikasi dan penanganan')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('category.name')
                            ->label('Kategori')
                            ->placeholder('-'),
                        TextEntry::make('category.subcategory')
                            ->label('Subkategori')
                            ->placeholder('-'),
                        TextEntry::make('status_penanganan')
                            ->label('Jenis penanganan')
                            ->badge()
                            ->placeholder('-'),
                        TextEntry::make('penyebab')
                            ->label('Penyebab')
                            ->placeholder('-'),
                        TextEntry::make('pihak_penyebab')
                            ->label('Pihak penyebab')
                            ->badge()
                            ->placeholder('-'),
                        TextEntry::make('assignee.name')
                            ->label('Penanggung jawab')
                            ->placeholder('Belum ditugaskan'),
                    ]),
                Section::make('Jejak waktu dan SLA')
                    ->columns(3)
                    ->schema([
                        IconEntry::make('dalam_masa_layanan')
                            ->label('Dalam masa layanan')
                            ->boolean(),
                        IconEntry::make('dihitung_sla')
                            ->label('Dihitung SLA')
                            ->boolean(),
                        TextEntry::make('jumlah_reopen')
                            ->label('Jumlah dibuka kembali')
                            ->numeric(),
                        TextEntry::make('waktu_pesan_status_terkirim')
                            ->label('Pesan status terkirim')
                            ->dateTime('d M Y H:i')
                            ->placeholder('-'),
                        TextEntry::make('waktu_respons_awal')
                            ->label('Respons awal')
                            ->dateTime('d M Y H:i')
                            ->placeholder('-'),
                        TextEntry::make('waktu_selesai')
                            ->label('Selesai dikerjakan')
                            ->dateTime('d M Y H:i')
                            ->placeholder('-'),
                        TextEntry::make('waktu_ditutup')
                            ->label('Ditutup')
                            ->dateTime('d M Y H:i')
                            ->placeholder('-'),
                        TextEntry::make('alasan_pembatalan')
                            ->label('Alasan pembatalan')
                            ->placeholder('-')
                            ->columnSpan(2),
                    ]),
            ]);
    }
}
