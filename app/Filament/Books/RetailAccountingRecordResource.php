<?php

namespace App\Filament\Books;

use App\Filament\Books\RetailAccountingRecordResource\Pages;
use App\Models\RetailAccountingRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RetailAccountingRecordResource extends Resource
{
    protected static ?string $model = RetailAccountingRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Retail Accounting';

    protected static ?string $modelLabel = 'Retail Accounting';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('counter_name')->label('Counter')->required()->maxLength(180),
                Forms\Components\TextInput::make('sku_code')->label('SKU')->required()->maxLength(180),
                Forms\Components\TextInput::make('aisle_code')->label('Aisle')->required()->maxLength(180),
                Forms\Components\DatePicker::make('sold_on')->label('Sold on'),
                Forms\Components\TextInput::make('location_name')->label('Location')->required()->maxLength(180),
                Forms\Components\TextInput::make('source_name')->label('Source')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('counter_name')->label('Counter')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('sku_code')->label('SKU')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('aisle_code')->label('Aisle')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('sold_on')->label('Sold on')->date()->sortable(),
                Tables\Columns\TextColumn::make('location_name')->label('Location')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('source_name')->label('Source')->searchable()->sortable(),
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
