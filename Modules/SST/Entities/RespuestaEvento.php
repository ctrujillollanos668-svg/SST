<?php

namespace Modules\SST\Entities;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RespuestaEvento extends Model
{
    use HasFactory;

    protected $table = 'respuesta_eventos';

    protected $primaryKey = 'id_respuesta';

    protected $fillable = [
        'user_id',
        'id_tipo_evento',
        'lugar_id',
        'nombre',
        'descripcion',
        'estado',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tipoEvento()
    {
        return $this->belongsTo(TipoEvento::class, 'id_tipo_evento', 'id_tipo_evento');
    }

    public function lugar()
    {
        return $this->belongsTo(LugarFormacion::class, 'lugar_id', 'id');
    }
}
