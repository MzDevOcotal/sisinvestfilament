<?php

namespace App\Filament\Resources\InvestigacionResource\Pages;

use App\Filament\Resources\InvestigacionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInvestigacion extends EditRecord
{
    protected static string $resource = InvestigacionResource::class;


    // 1. AQUÍ AGREGAS LA NUEVA FUNCIÓN (Se ejecuta al abrir la página)
    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Llenamos el formulario con los datos actuales de la base de datos
        $data['autores_autores'] = $this->record->autores()->wherePivot('rol', 'Autor')->pluck('autor_id')->toArray();
        $data['autores_asesores'] = $this->record->autores()->wherePivot('rol', 'Asesor')->pluck('autor_id')->toArray();

        return $data;
    }

    protected function afterSave(): void
    {
        $autoresIds = $this->data['autores_autores'] ?? [];
        $asesoresIds = $this->data['autores_asesores'] ?? [];

        // 1. Preparamos los autores y lo convertimos a arreglo (toArray)
        $autoresPivot = collect($autoresIds)
            ->filter()
            ->mapWithKeys(fn($id) => [$id => ['rol' => 'Autor']])
            ->toArray();

        // 2. Preparamos los asesores y lo convertimos a arreglo (toArray)
        $asesoresPivot = collect($asesoresIds)
            ->filter()
            ->mapWithKeys(fn($id) => [$id => ['rol' => 'Asesor']])
            ->toArray();

        // 3. LA CLAVE: Unimos los arreglos con el símbolo "+" en lugar de usar ->merge()
        $pivotData = $autoresPivot + $asesoresPivot;

        // 4. Sincronizamos con la base de datos
        $this->record->autores()->sync($pivotData);
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
