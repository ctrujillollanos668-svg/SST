<?php

namespace Modules\SST\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUpdateActividadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $routeName = (string) ($this->route()?->getName() ?? '');
        $esPausaActiva = str_contains($routeName, 'pausas_activas');
        $esCharlaOSensibilizacion = str_contains($routeName, 'charlas') || str_contains($routeName, 'sensibilizacion');
        $hoy = \Carbon\Carbon::now('America/Bogota')->format('Y-m-d');

        return [
            'titulo' => ['required', 'string', 'max:150', 'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u'],
            'descripcion' => 'nullable|string|max:500',
            'actividad_a_realizar' => 'nullable|string|max:500',
            'fecha' => array_values(array_filter([
                'required',
                'date',
                ($esPausaActiva || $esCharlaOSensibilizacion) ? "after_or_equal:{$hoy}" : null,
            ])),
            'hora_inicio' => array_values(array_filter([
                'required',
                $esPausaActiva ? function ($attribute, $value, $fail) {
                    $hora = substr((string) $value, 0, 5);
                    if ($hora < '08:00' || $hora > '15:00') {
                        $fail('La hora de inicio para Pausas Activas debe estar entre 8:00 AM y 3:00 PM.');
                    }
                } : null,
                $esCharlaOSensibilizacion ? function ($attribute, $value, $fail) {
                    $hora = substr((string) $value, 0, 5);
                    if ($hora < '07:30' || $hora > '15:00') {
                        $fail('La hora de inicio debe estar entre 7:30 AM y 3:00 PM.');
                    }
                } : null,
            ])),
            'hora_fin' => array_values(array_filter([
                'nullable',
                $esPausaActiva ? function ($attribute, $value, $fail) {
                    if (empty($value)) {
                        return;
                    }
                    $fin = substr((string) $value, 0, 5);
                    $inicio = substr((string) $this->input('hora_inicio', ''), 0, 5);
                    if ($fin > '15:30') {
                        $fail('La hora fin no puede superar las 3:30 PM.');
                        return;
                    }
                    if (preg_match('/^\d{2}:\d{2}$/', $inicio) && preg_match('/^\d{2}:\d{2}$/', $fin)) {
                        [$hi, $mi] = array_map('intval', explode(':', $inicio));
                        [$hf, $mf] = array_map('intval', explode(':', $fin));
                        $diff = ($hf * 60 + $mf) - ($hi * 60 + $mi);
                        if ($diff < 5) {
                            $fail('La pausa activa debe durar mínimo 5 minutos.');
                        } elseif ($diff > 30) {
                            $fail('La duración máxima de una pausa activa es de 30 minutos.');
                        }
                    }
                } : null,
            ])),
            'lugar' => 'required|string|max:150',
            'instructor' => ['nullable', 'string', 'max:150', 'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u'],
            'responsable' => ['nullable', 'string', 'max:150', 'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u'],
            'ficha_programa' => ['nullable', 'string', 'max:20', 'regex:/^[0-9]+$/'],
            'participantes' => 'nullable|string|max:255',
            'numero_asistentes' => 'nullable|integer|min:0|max:10000',
            'observaciones' => 'nullable|string|max:500',
            'estado' => ($this->isMethod('POST') ? 'nullable' : 'required').'|in:Programada,Realizada,Cancelada',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'titulo.required' => 'El título o dinámica es obligatorio.',
            'titulo.regex' => 'El título solo debe contener letras y espacios (sin números ni caracteres especiales).',
            'instructor.regex' => 'El campo Instructor o Instructora solo debe contener letras y espacios.',
            'responsable.regex' => 'El campo Responsable SST solo debe contener letras y espacios.',
            'ficha_programa.regex' => 'El campo Ficha o Programa solo debe contener números.',
            'fecha.required' => 'La fecha es obligatoria.',
            'fecha.after_or_equal' => 'La fecha debe ser de hoy en adelante.',
            'hora_inicio.required' => 'La hora de inicio es obligatoria.',
            'lugar.required' => 'Debe seleccionar un ambiente o unidad.',
            'estado.required' => 'Debe seleccionar un estado válido.',
            'numero_asistentes.min' => 'El número de asistentes no puede ser negativo.',
        ];
    }

    /**
     * Valida que si la actividad se programa para hoy, la hora de inicio no haya pasado ya.
     */
    public function withValidator($validator): void
    {
        $routeName = (string) ($this->route()?->getName() ?? '');
        if (! str_contains($routeName, 'pausas_activas')
            && ! str_contains($routeName, 'charlas')
            && ! str_contains($routeName, 'sensibilizacion')) {
            return;
        }

        $validator->after(function ($validator) {
            $fecha = trim((string) $this->input('fecha', ''));
            $horaInicio = substr(trim((string) $this->input('hora_inicio', '')), 0, 5);
            if ($fecha === '' || ! preg_match('/^\d{2}:\d{2}$/', $horaInicio)) {
                return;
            }

            try {
                $ahora = \Carbon\Carbon::now('America/Bogota');
                if ($fecha === $ahora->format('Y-m-d')) {
                    $inicio = \Carbon\Carbon::parse("{$fecha} {$horaInicio}:00", 'America/Bogota');
                    if ($inicio->lt($ahora)) {
                        $validator->errors()->add(
                            'hora_inicio',
                            'No puedes registrar o programar una actividad en una hora que ya pasó para el día de hoy.'
                        );
                    }
                }
            } catch (\Throwable $e) {
                // Ignorar si la fecha no es parseable; la regla 'date' la captura.
            }
        });
    }
}
