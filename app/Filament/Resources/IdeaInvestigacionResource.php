<?php

namespace App\Filament\Resources;

use App\Filament\Resources\IdeaInvestigacionResource\Pages;
use App\Filament\Resources\IdeaInvestigacionResource\RelationManagers;
use App\Models\IdeaInvestigacion;
use App\Models\Autor;
use App\Models\Area;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class IdeaInvestigacionResource extends Resource
{
    protected static ?string $model = IdeaInvestigacion::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Ideas de Investigación';
    protected static ?string $modelLabel = 'Idea de Investigación';
    protected static ?string $pluralModelLabel = 'Ideas de Investigación';
    protected static ?string $navigationGroup = 'Producción Académica';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Información General')
                    ->schema([
                        Forms\Components\TextInput::make('titulo')
                            ->label('Título de la Idea')
                            ->required()
                            ->columnSpanFull(),

                        Forms\Components\Select::make('year_id')
                            ->label('Año Académico')
                            ->relationship('year', 'anioacademico')
                            ->searchable()
                            ->preload()
                            ->required(),
                            
                        Forms\Components\Select::make('area_id')
                            ->label('Área del Conocimiento (CINE)')
                            ->searchable()
                            ->placeholder('Seleccione una opción')
                            ->options(function () {
                                $areas = Area::with('cine')->get();
                                return $areas->mapWithKeys(function ($area) {
                                    return [$area->id => $area->name . ' (' . $area->cine->name . ')'];
                                })->toArray();
                            })
                            ->required(),

                        Forms\Components\Select::make('autores')
                            ->label('Autores / Docentes')
                            ->relationship('autores', 'nombres')
                            ->getOptionLabelFromRecordUsing(fn($record) => "{$record->nombres} {$record->apellidos}")
                            ->searchable(['nombres', 'apellidos'])
                            ->preload()
                            ->multiple()
                            ->required()
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('objetivo_tentativo')
                            ->label('Objetivo Tentativo')
                            ->rows(3)
                            ->columnSpanFull(),

                        Forms\Components\Textarea::make('descripcion')
                            ->label('Breve Descripción')
                            ->rows(4)
                            ->columnSpanFull(),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('titulo')
                    ->label('Título')
                    ->searchable()
                    ->wrap()
                    ->sortable()
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > $column->getCharacterLimit() ? $state : null;
                    })
                    ->extraHeaderAttributes(['style' => 'width: 25%'])
                    ->extraAttributes(['class' => 'max-w-md truncate']),

                Tables\Columns\TextColumn::make('autores.nombres')
                    ->label('Autores')
                    ->badge()
                    ->formatStateUsing(fn($record) => $record->autores->map(fn($a) => "{$a->nombres} {$a->apellidos}")->implode(', ')),
                    
                Tables\Columns\TextColumn::make('area.name')
                    ->label('Área de Conocimiento')
                    ->sortable()
                    ->searchable(),

                Tables\Columns\TextColumn::make('objetivo_tentativo')
                    ->label('Objetivo Tentativo')
                    ->searchable()
                    ->limit(150)
                    ->wrap()
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        return strlen($state) > $column->getCharacterLimit() ? $state : null;
                    })
                    ->toggleable()
                    ->extraHeaderAttributes(['style' => 'width: 20%']),

                Tables\Columns\TextColumn::make('descripcion')
                    ->label('Descripción')
                    ->limit(150)
                    ->wrap()
                    ->tooltip(fn($column) => strlen($column->getState()) > $column->getCharacterLimit() ? $column->getState() : null)
                    ->toggleable()
                    ->toggledHiddenByDefault(),

                Tables\Columns\TextColumn::make('year.anioacademico')
                    ->label('Año')
                    ->sortable()
                    ->alignCenter(),

            ])
            ->filters([
                Tables\Filters\SelectFilter::make('year_id')
                    ->label('Año Académico')
                    ->relationship('year', 'anioacademico'),
                Tables\Filters\SelectFilter::make('area_id')
                    ->label('Área del Conocimiento')
                    ->relationship('area', 'name'),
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

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListIdeaInvestigacions::route('/'),
            'create' => Pages\CreateIdeaInvestigacion::route('/create'),
            'edit' => Pages\EditIdeaInvestigacion::route('/{record}/edit'),
        ];
    }
}