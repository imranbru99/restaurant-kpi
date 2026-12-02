<?php

namespace App\Filament\Books;

use App\Filament\Books\RestaurantKpiCrewResource\Pages;
use App\Models\RestaurantKpiCrew;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RestaurantKpiCrewResource extends Resource
{
    protected static ?string $model = RestaurantKpiCrew::class;

    protected static ?string $navigationIcon = 'heroicon-o-identification';

    protected static ?string $navigationLabel = 'Crew · Kathmandu';

    protected static ?string $modelLabel = 'Crew · Kathmandu';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('crew_name')->label('Person')->required()->maxLength(180),
                Forms\Components\TextInput::make('hours_week')->label('Hours this week')->numeric(),
                Forms\Components\Toggle::make('active_crew')->label('Active'),
                Forms\Components\DatePicker::make('review_on')->label('Review'),
                Forms\Components\Toggle::make('overtime_ok')->label('Overtime ok'),
                Forms\Components\TextInput::make('language_name')->label('Language')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('crew_name')->label('Person')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('hours_week')->label('Hours this week')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('active_crew')->label('Active')->boolean(),
                Tables\Columns\TextColumn::make('review_on')->label('Review')->date()->sortable(),
                Tables\Columns\IconColumn::make('overtime_ok')->label('Overtime ok')->boolean(),
                Tables\Columns\TextColumn::make('language_name')->label('Language')->searchable()->sortable(),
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
