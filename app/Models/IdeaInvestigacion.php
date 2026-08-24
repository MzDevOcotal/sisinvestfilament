<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class IdeaInvestigacion extends Model
{
    use HasFactory;

    protected $table = 'idea_investigacions';

    protected $fillable = [
        'titulo',
        'descripcion',
        'area_id',
        'objetivo_tentativo',
        'year_id',
    ];

    public function year(): BelongsTo
    {
        return $this->belongsTo(Year::class, 'year_id');
    }

    public function autores(): BelongsToMany
    {
        return $this->belongsToMany(Autor::class, 'autor_idea_investigacion', 'idea_investigacion_id', 'autor_id');
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }
}
