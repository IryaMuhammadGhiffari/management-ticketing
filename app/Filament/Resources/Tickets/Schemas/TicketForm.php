<?php

namespace App\Filament\Resources\Tickets\Schemas;

use App\Enums\HandlingType;
use App\Enums\Priority;
use App\Enums\ResponsibleParty;
use App\Enums\TicketStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TicketForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('nomor_tiket')
                    ->required(),
                Select::make('unit_id')
                    ->relationship('unit', 'id')
                    ->required(),
                TextInput::make('parent_ticket_id')
                    ->numeric(),
                Textarea::make('deskripsi')
                    ->required()
                    ->columnSpanFull(),
                DateTimePicker::make('waktu_laporan')
                    ->required(),
                DateTimePicker::make('waktu_input')
                    ->required(),
                TextInput::make('pelapor_nama')
                    ->required(),
                TextInput::make('pelapor_kontak'),
                TextInput::make('jalur')
                    ->required()
                    ->default('lengkap'),
                TextInput::make('kategori_id')
                    ->numeric(),
                TextInput::make('penyebab'),
                Select::make('pihak_penyebab')
                    ->options(ResponsibleParty::class),
                Select::make('prioritas')
                    ->options(Priority::class),
                Select::make('status')
                    ->options(TicketStatus::class)
                    ->default('baru')
                    ->required(),
                Select::make('status_penanganan')
                    ->options(HandlingType::class),
                TextInput::make('penanggung_jawab_id')
                    ->numeric(),
                TextInput::make('sumber')
                    ->required()
                    ->default('whatsapp_manual'),
                Toggle::make('dalam_masa_layanan')
                    ->required(),
                Toggle::make('dihitung_sla')
                    ->required(),
                DateTimePicker::make('waktu_pesan_status_terkirim'),
                DateTimePicker::make('waktu_respons_awal'),
                DateTimePicker::make('waktu_selesai'),
                DateTimePicker::make('waktu_ditutup'),
                TextInput::make('jumlah_reopen')
                    ->required()
                    ->numeric()
                    ->default(0),
                TextInput::make('alasan_pembatalan'),
            ]);
    }
}
