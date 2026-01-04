<?php

namespace App\Filament\Resources\EventResource\Forms;

use Filament\Forms;

class EventForm
{
    public static function schema(): array
    {
        return [
            Forms\Components\TextInput::make('judul')
                ->required()
                ->maxLength(255),

            Forms\Components\Textarea::make('deskripsi')
                ->required()
                ->columnSpanFull(),

            Forms\Components\DateTimePicker::make('tanggal_mulai')
                ->required(),

            Forms\Components\DateTimePicker::make('tanggal_selesai'),

            Forms\Components\TextInput::make('lokasi')
                ->required()
                ->maxLength(255),
        ];
    }
}
