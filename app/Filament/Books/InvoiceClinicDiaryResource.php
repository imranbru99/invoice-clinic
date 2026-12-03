<?php

namespace App\Filament\Books;

use App\Filament\Books\InvoiceClinicDiaryResource\Pages;
use App\Models\InvoiceClinicDiary;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class InvoiceClinicDiaryResource extends Resource
{
    protected static ?string $model = InvoiceClinicDiary::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Diary · Silverandco';

    protected static ?string $modelLabel = 'Diary · Silverandco';

    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('attachment_ref')->label('File reference')->required()->maxLength(180),
                Forms\Components\TextInput::make('minutes_spent')->label('Minutes')->numeric(),
                Forms\Components\Toggle::make('public_flag')->label('Visible to the team'),
                Forms\Components\DateTimePicker::make('happened_at')->label('Time'),
                Forms\Components\Toggle::make('closed_flag')->label('Closed'),
                Forms\Components\Select::make('severity')->label('Severity')->options(['info' => 'Info', 'watch' => 'Watch', 'act' => 'Act', 'stop' => 'Stop'])->required(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('attachment_ref')->label('File reference')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('minutes_spent')->label('Minutes')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('public_flag')->label('Visible to the team')->boolean(),
                Tables\Columns\TextColumn::make('happened_at')->label('Time')->date()->sortable(),
                Tables\Columns\IconColumn::make('closed_flag')->label('Closed')->boolean(),
                Tables\Columns\TextColumn::make('severity')->label('Severity')->badge()->searchable(),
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
