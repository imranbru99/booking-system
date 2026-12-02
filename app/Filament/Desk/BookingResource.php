<?php

namespace App\Filament\Desk;

use App\Filament\Desk\BookingResource\Pages;
use App\Models\Booking;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar';

    protected static ?string $navigationLabel = 'Bookings';

    protected static ?string $modelLabel = 'Booking System';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('who')->label('Who')->required()->maxLength(180),
                Forms\Components\DateTimePicker::make('when_at')->label('When'),
                Forms\Components\TextInput::make('service')->label('Service')->required()->maxLength(180),
                Forms\Components\Toggle::make('confirmed')->label('Confirmed'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('who')->label('Who')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('when_at')->label('When')->date()->sortable(),
                Tables\Columns\TextColumn::make('service')->label('Service')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('confirmed')->label('Confirmed')->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
