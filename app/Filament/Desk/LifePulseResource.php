<?php

namespace App\Filament\Desk;

use App\Filament\Desk\LifePulseResource\Pages;
use App\Models\LifePulse;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LifePulseResource extends Resource
{
    protected static ?string $model = LifePulse::class;

    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';

    protected static ?string $navigationLabel = 'Pulse';

    protected static ?string $modelLabel = 'Life Dashboard';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\DatePicker::make('week_of')->label('Week'),
                Forms\Components\TextInput::make('work')->label('Work')->required()->maxLength(180),
                Forms\Components\TextInput::make('body')->label('Body')->required()->maxLength(180),
                Forms\Components\TextInput::make('people')->label('People')->required()->maxLength(180),
                Forms\Components\TextInput::make('money')->label('Money')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('week_of')->label('Week')->date()->sortable(),
                Tables\Columns\TextColumn::make('work')->label('Work')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('body')->label('Body')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('people')->label('People')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('money')->label('Money')->searchable()->sortable(),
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
