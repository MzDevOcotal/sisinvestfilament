<?php

namespace App\Filament\Resources\IdeaInvestigacionResource\Pages;

use App\Filament\Resources\IdeaInvestigacionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditIdeaInvestigacion extends EditRecord
{
    protected static string $resource = IdeaInvestigacionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
