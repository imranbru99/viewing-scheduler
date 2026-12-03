<?php

namespace App\Filament\Books;

use App\Filament\Books\ViewingSchedulerPartyResource\Pages;
use App\Models\ViewingSchedulerParty;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ViewingSchedulerPartyResource extends Resource
{
    protected static ?string $model = ViewingSchedulerParty::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Accounts · Viewing Scheduler';

    protected static ?string $modelLabel = 'Accounts · Viewing Scheduler';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('account_name')->label('Account')->required()->maxLength(180),
                Forms\Components\TextInput::make('contact_name')->label('Contact')->required()->maxLength(180),
                Forms\Components\DatePicker::make('since_on')->label('Customer since'),
                Forms\Components\DatePicker::make('due_on')->label('Due'),
                Forms\Components\TextInput::make('tax_amount')->label('Tax')->numeric(),
                Forms\Components\Textarea::make('condition_note')->label('Condition')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('account_name')->label('Account')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('contact_name')->label('Contact')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('since_on')->label('Customer since')->date()->sortable(),
                Tables\Columns\TextColumn::make('due_on')->label('Due')->date()->sortable(),
                Tables\Columns\TextColumn::make('tax_amount')->label('Tax')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('condition_note')->label('Condition')->limit(40)->toggleable(),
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
