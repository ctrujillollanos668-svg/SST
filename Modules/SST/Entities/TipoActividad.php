<?php

namespace Modules\SST\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TipoActividad extends Model
{
    use HasFactory;

    protected $table = 'tipos_actividades_sst';

    protected $primaryKey = 'id_tipo_actividad';

    protected $fillable = [
        'nombre',
        'icono',
        'color',
        'estado',
    ];
}
