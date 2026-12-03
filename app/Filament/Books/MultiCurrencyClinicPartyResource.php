<?php

namespace App\Filament\Books;

use App\Filament\Books\MultiCurrencyClinicPartyResource\Pages;
use App\Models\MultiCurrencyClinicParty;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MultiCurrencyClinicPartyResource extends Resource
{
    protected static ?string $model = MultiCurrencyClinicParty::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Accounts · Multi Currency Clinic';

    protected static ?string $modelLabel = 'Accounts · Multi Currency Clinic';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('patient_name')->label('Patient')->required()->maxLength(180),
                Forms\Components\TextInput::make('chart_no')->label('Chart')->required()->maxLength(180),
                Forms\Components\TextInput::make('visit_count')->label('Visits')->numeric(),
                Forms\Components\Toggle::make('consent_on_file')->label('Consent'),
                Forms\Components\Textarea::make('patient_note')->label('Patient note')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('source_name')->label('Source')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('patient_name')->label('Patient')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('chart_no')->label('Chart')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('visit_count')->label('Visits')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('consent_on_file')->label('Consent')->boolean(),
                Tables\Columns\TextColumn::make('patient_note')->label('Patient note')->limit(40)->toggleable(),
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
