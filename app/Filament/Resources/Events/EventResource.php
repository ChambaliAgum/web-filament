<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EventResource\Pages;
use App\Filament\Resources\EventResource\Forms\EventForm;
use App\Models\Event;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;

class EventResource extends Resource
{
    protected static ?string $model = Event::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar';

    protected static ?string $navigationLabel = 'Event';

    protected static ?string $recordTitleAttribute = 'judul';

    /**
     * FORM (CREATE & EDIT)
     */
    public static function form(Form $form): Form
    {
        return $form
            ->schema(EventForm::schema());
    }

    /**
     * TABLE (LIST)
     */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('judul')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('tanggal_mulai')
                    ->dateTime()
                    ->sortable(),

                Tables\Columns\TextColumn::make('lokasi')
                    ->searchable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    /**
     * FILTER DATA BERDASARKAN KOMUNITAS USER
     */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('komunitas_id', auth()->user()->komunitas->id);
    }

    /**
     * SET komunitas_id SAAT CREATE
     */
    public static function mutateFormDataBeforeCreate(array $data): array
    {
        $data['komunitas_id'] = auth()->user()->komunitas->id;
        return $data;
    }

    /**
     * PAGES
     */
    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListEvents::route('/'),
            'create' => Pages\CreateEvent::route('/create'),
            'edit'   => Pages\EditEvent::route('/{record}/edit'),
        ];
    }
}
