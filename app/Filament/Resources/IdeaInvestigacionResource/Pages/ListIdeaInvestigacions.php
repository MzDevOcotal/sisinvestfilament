<?php

namespace App\Filament\Resources\IdeaInvestigacionResource\Pages;

use App\Filament\Resources\IdeaInvestigacionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListIdeaInvestigacions extends ListRecords
{
    protected static string $resource = IdeaInvestigacionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
            ->label('Nueva Idea de Investigación'),
        ];
    }
}
