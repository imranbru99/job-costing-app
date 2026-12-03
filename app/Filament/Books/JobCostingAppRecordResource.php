<?php

namespace App\Filament\Books;

use App\Filament\Books\JobCostingAppRecordResource\Pages;
use App\Models\JobCostingAppRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class JobCostingAppRecordResource extends Resource
{
    protected static ?string $model = JobCostingAppRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Job Costing App';

    protected static ?string $modelLabel = 'Job Costing App';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('job_code')->label('Job code')->required()->maxLength(180),
                Forms\Components\TextInput::make('site_name')->label('Site')->required()->maxLength(180),
                Forms\Components\TextInput::make('percent_done')->label('Percent done')->numeric(),
                Forms\Components\DatePicker::make('due_on')->label('Due'),
                Forms\Components\TextInput::make('external_ref')->label('External reference')->required()->maxLength(180),
                Forms\Components\TextInput::make('sequence_no')->label('Sequence')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('job_code')->label('Job code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('site_name')->label('Site')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('percent_done')->label('Percent done')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('due_on')->label('Due')->date()->sortable(),
                Tables\Columns\TextColumn::make('external_ref')->label('External reference')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('sequence_no')->label('Sequence')->searchable()->sortable(),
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
