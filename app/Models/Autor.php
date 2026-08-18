<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Autor extends Model
{
    use HasFactory;

    protected $fillable = [
        'imagen',
        'tituloacadautor',
        'nombres',
        'apellidos',
        'cedula',
        'celular',
        'direccion',
        'correo',
        'orcid',
        'sede_id',
        'country_id',
        'state_id',
        'city_id',
        'Estado',
    ];

    public function investigaciones(): BelongsToMany
    {
        return $this->belongsToMany(Investigacion::class, 'investigacion_autor', 'autor_id', 'investigacion_id')
            ->withPivot('rol')
            ->withTimestamps();
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function sede()
    {
        return $this->belongsTo(Sede::class);
    }

    public function ideasInvestigacion(): BelongsToMany
    {
        return $this->belongsToMany(IdeaInvestigacion::class, 'autor_idea_investigacion', 'autor_id', 'idea_investigacion_id');
    }

    protected function nombreCompleto(): Attribute
    {
        return Attribute::make(
            get: fn() => "{$this->nombres} {$this->apellidos}", // Reemplaza apellinvest por tu columna de apellido si difiere
        );
    }
}
