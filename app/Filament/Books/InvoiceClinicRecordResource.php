<?php

namespace App\Filament\Books;

use App\Filament\Books\InvoiceClinicRecordResource\Pages;
use App\Models\InvoiceClinicRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class InvoiceClinicRecordResource extends Resource
{
    protected static ?string $model = InvoiceClinicRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Invoice Clinic';

    protected static ?string $modelLabel = 'Invoice Clinic';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('invoice_no')->label('Invoice number')->required()->maxLength(180),
                Forms\Components\TextInput::make('bill_to')->label('Bill to')->required()->maxLength(180),
                Forms\Components\DatePicker::make('due_on')->label('Due'),
                Forms\Components\Toggle::make('paid_in_full')->label('Paid'),
                Forms\Components\Toggle::make('consent_on_file')->label('Consent'),
                Forms\Components\TextInput::make('source_name')->label('Source')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('invoice_no')->label('Invoice number')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('bill_to')->label('Bill to')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('due_on')->label('Due')->date()->sortable(),
                Tables\Columns\IconColumn::make('paid_in_full')->label('Paid')->boolean(),
                Tables\Columns\IconColumn::make('consent_on_file')->label('Consent')->boolean(),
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
