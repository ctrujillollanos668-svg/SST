<?php

namespace Modules\SST\Entities;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActividadSST extends Model
{
    use HasFactory;

    protected $table = 'actividades_sst';

    protected $primaryKey = 'id_actividad';

    protected $fillable = [
        'tipo_actividad',
        'titulo',
        'descripcion',
        'actividad_a_realizar',
        'fecha',
        'hora_inicio',
        'hora_fin',
        'lugar',
        'instructor',
        'responsable',
        'ficha_programa',
        'participantes',
        'numero_asistentes',
        'observaciones',
        'estado',
    ];

    /**
     * Indica si la actividad está bloqueada para edición/eliminación
     * porque faltan 2 horas o menos para su hora de inicio (o ya pasó).
     */
    public function estaBloqueadaPorTiempo(): bool
    {
        if (empty($this->fecha)) {
            return false;
        }

        try {
            $fecha = Carbon::parse($this->fecha)->format('Y-m-d');
            $hora = trim((string) ($this->hora_inicio ?: '00:00:00'));
            if (strlen($hora) === 5) {
                $hora .= ':00';
            }
            $inicio = Carbon::parse("{$fecha} {$hora}", 'America/Bogota');

            return Carbon::now('America/Bogota')->greaterThanOrEqualTo($inicio->copy()->subHours(2));
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Indica si la actividad ya superó su fecha y horario asignado.
     */
    public function estaVencida(): bool
    {
        if (empty($this->fecha)) {
            return false;
        }

        try {
            $fecha = Carbon::parse($this->fecha)->format('Y-m-d');
            $hora = trim((string) ($this->hora_fin ?: $this->hora_inicio ?: '23:59:59'));
            if (strlen($hora) === 5) {
                $hora .= ':00';
            }
            $fin = Carbon::parse("{$fecha} {$hora}", 'America/Bogota');

            return Carbon::now('America/Bogota')->greaterThan($fin);
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * Marca automáticamente como 'Cancelada' las actividades Programadas sin asistentes
     * cuyo horario asignado ya pasó.
     */
    public static function cancelarVencidas(): int
    {
        $hoy = Carbon::now('America/Bogota')->format('Y-m-d');

        $candidatas = static::where(function ($q) {
            $q->whereNull('estado')->orWhere('estado', 'Programada');
        })
            ->where(function ($q) {
                $q->whereNull('numero_asistentes')->orWhere('numero_asistentes', '<=', 0);
            })
            ->whereNotNull('fecha')
            ->whereDate('fecha', '<=', $hoy)
            ->get();

        $canceladas = 0;
        foreach ($candidatas as $act) {
            if ($act->estaVencida()) {
                $act->estado = 'Cancelada';
                $act->save();
                $canceladas++;
            }
        }

        return $canceladas;
    }
}
