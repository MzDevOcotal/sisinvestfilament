<?php

namespace App\Filament\Resources\IdeaInvestigacionResource\Pages;

use App\Filament\Resources\IdeaInvestigacionResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

use Filament\Actions\Action;

class CreateIdeaInvestigacion extends CreateRecord
{
    protected static string $resource = IdeaInvestigacionResource::class;
    protected static ?string $title = 'Registrar Idea de Investigación';

    protected function getCreateFormAction(): Action
    {
        return parent::getCreateFormAction()
            ->label('Guardar Idea');
    }

    protected function getCreateAnotherFormAction(): Action
    {
        return parent::getCreateAnotherFormAction()
            ->label('Guardar y crear otra');
    }

    protected function getCancelFormAction(): Action
    {
        return parent::getCancelFormAction()
            ->label('Cancelar');
    }
}
