<?php

namespace App\Filament\Desk;

use App\Filament\Desk\VoiceNoteResource\Pages;
use App\Models\VoiceNote;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class VoiceNoteResource extends Resource
{
    protected static ?string $model = VoiceNote::class;

    protected static ?string $navigationIcon = 'heroicon-o-microphone';

    protected static ?string $navigationLabel = 'Voice';

    protected static ?string $modelLabel = 'Voice Notes';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\Textarea::make('transcript')->label('Transcript')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('seconds')->label('Seconds')->numeric(),
                Forms\Components\Toggle::make('typed_up')->label('Typed up'),
                Forms\Components\TextInput::make('place')->label('Place')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('transcript')->label('Transcript')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('seconds')->label('Seconds')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('typed_up')->label('Typed up')->boolean(),
                Tables\Columns\TextColumn::make('place')->label('Place')->searchable()->sortable(),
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
