<?php

namespace Modules\SST\Entities;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactoEmergencia extends Model
{
    use HasFactory;

    protected $table = 'contactos_emergencia';

    protected $primaryKey = 'id_contacto';

    protected $fillable = [
        'id_aprendiz',
        'nombre',
        'telefono',
        'descripcion',
        'estado',
    ];
}
