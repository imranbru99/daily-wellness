<?php

namespace App\Filament\Desk;

use App\Filament\Desk\WellCheckResource\Pages;
use App\Models\WellCheck;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class WellCheckResource extends Resource
{
    protected static ?string $model = WellCheck::class;

    protected static ?string $navigationIcon = 'heroicon-o-heart';

    protected static ?string $navigationLabel = 'Wellness';

    protected static ?string $modelLabel = 'Daily Wellness';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\DatePicker::make('for_date')->label('Date'),
                Forms\Components\Toggle::make('slept_ok')->label('Slept enough'),
                Forms\Components\Toggle::make('moved')->label('Moved'),
                Forms\Components\TextInput::make('kind_act')->label('Kind act')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('for_date')->label('Date')->date()->sortable(),
                Tables\Columns\IconColumn::make('slept_ok')->label('Slept enough')->boolean(),
                Tables\Columns\IconColumn::make('moved')->label('Moved')->boolean(),
                Tables\Columns\TextColumn::make('kind_act')->label('Kind act')->searchable()->sortable(),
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
