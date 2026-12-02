<?php

namespace App\Filament\Desk;

use App\Filament\Desk\SiftTodoResource\Pages;
use App\Models\SiftTodo;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SiftTodoResource extends Resource
{
    protected static ?string $model = SiftTodo::class;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    protected static ?string $navigationLabel = 'Sift';

    protected static ?string $modelLabel = 'Smart To-Do';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('task')->label('Task')->required()->maxLength(180),
                Forms\Components\Textarea::make('why_now')->label('Why now')->rows(4)->columnSpanFull(),
                Forms\Components\Toggle::make('reversible')->label('Easy to undo'),
                Forms\Components\Select::make('confidence')->label('Confidence')->options(['low' => 'Low', 'medium' => 'Medium', 'high' => 'High'])->required(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('task')->label('Task')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('why_now')->label('Why now')->limit(40)->toggleable(),
                Tables\Columns\IconColumn::make('reversible')->label('Easy to undo')->boolean(),
                Tables\Columns\TextColumn::make('confidence')->label('Confidence')->badge()->searchable(),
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
