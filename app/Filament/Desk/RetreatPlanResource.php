<?php

namespace App\Filament\Desk;

use App\Filament\Desk\RetreatPlanResource\Pages;
use App\Models\RetreatPlan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RetreatPlanResource extends Resource
{
    protected static ?string $model = RetreatPlan::class;

    protected static ?string $navigationIcon = 'heroicon-o-flag';

    protected static ?string $navigationLabel = 'Retreats';

    protected static ?string $modelLabel = 'Retreat Planner';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('retreat_name')->label('Retreat')->required()->maxLength(180),
                Forms\Components\DatePicker::make('starts_on')->label('Starts'),
                Forms\Components\DatePicker::make('ends_on')->label('Ends'),
                Forms\Components\TextInput::make('center_name')->label('Center')->required()->maxLength(180),
                Forms\Components\TextInput::make('teacher_name')->label('Teacher')->required()->maxLength(180),
                Forms\Components\Toggle::make('silent')->label('Silent'),
                Forms\Components\TextInput::make('seats_open')->label('Seats open')->numeric(),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('retreat_name')->label('Retreat')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('starts_on')->label('Starts')->date()->sortable(),
                Tables\Columns\TextColumn::make('ends_on')->label('Ends')->date()->sortable(),
                Tables\Columns\TextColumn::make('center_name')->label('Center')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('teacher_name')->label('Teacher')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('silent')->label('Silent')->boolean(),
                Tables\Columns\TextColumn::make('seats_open')->label('Seats open')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
