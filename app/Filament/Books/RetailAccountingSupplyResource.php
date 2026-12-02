<?php

namespace App\Filament\Books;

use App\Filament\Books\RetailAccountingSupplyResource\Pages;
use App\Models\RetailAccountingSupply;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RetailAccountingSupplyResource extends Resource
{
    protected static ?string $model = RetailAccountingSupply::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    protected static ?string $navigationLabel = 'Suppliers · Retail Accounting';

    protected static ?string $modelLabel = 'Suppliers · Retail Accounting';

    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('supplier_name')->label('Supplier')->required()->maxLength(180),
                Forms\Components\TextInput::make('sku_code')->label('Supplier SKU')->required()->maxLength(180),
                Forms\Components\TextInput::make('pack_qty')->label('Pack quantity')->numeric(),
                Forms\Components\DatePicker::make('contract_until')->label('Contract until'),
                Forms\Components\Toggle::make('quality_ok')->label('Quality ok'),
                Forms\Components\TextInput::make('currency_code')->label('Currency')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('supplier_name')->label('Supplier')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('sku_code')->label('Supplier SKU')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('pack_qty')->label('Pack quantity')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('contract_until')->label('Contract until')->date()->sortable(),
                Tables\Columns\IconColumn::make('quality_ok')->label('Quality ok')->boolean(),
                Tables\Columns\TextColumn::make('currency_code')->label('Currency')->searchable()->sortable(),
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
