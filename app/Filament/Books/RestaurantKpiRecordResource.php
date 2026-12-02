<?php

namespace App\Filament\Books;

use App\Filament\Books\RestaurantKpiRecordResource\Pages;
use App\Models\RestaurantKpiRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RestaurantKpiRecordResource extends Resource
{
    protected static ?string $model = RestaurantKpiRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Restaurant KPI';

    protected static ?string $modelLabel = 'Restaurant KPI';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('ticket_no')->label('Ticket')->required()->maxLength(180),
                Forms\Components\TextInput::make('table_code')->label('Table')->required()->maxLength(180),
                Forms\Components\TextInput::make('course_name')->label('Course')->required()->maxLength(180),
                Forms\Components\TextInput::make('bill_total')->label('Bill')->numeric(),
                Forms\Components\TextInput::make('owner_name')->label('Owner')->required()->maxLength(180),
                Forms\Components\DatePicker::make('renewal_on')->label('Renewal'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('ticket_no')->label('Ticket')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('table_code')->label('Table')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('course_name')->label('Course')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('bill_total')->label('Bill')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('owner_name')->label('Owner')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('renewal_on')->label('Renewal')->date()->sortable(),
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
