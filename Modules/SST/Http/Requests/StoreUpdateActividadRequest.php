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
        return [
            'titulo' => ['required', 'string', 'max:150', 'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u'],
            'descripcion' => 'nullable|string|max:500',
            'actividad_a_realizar' => 'nullable|string|max:500',
            'fecha' => 'required|date',
            'hora_inicio' => 'required',
            'hora_fin' => 'nullable',
            'lugar' => 'required|string|max:150',
            'instructor' => ['nullable', 'string', 'max:150', 'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u'],
            'responsable' => ['nullable', 'string', 'max:150', 'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u'],
            'ficha_programa' => ['nullable', 'string', 'max:20', 'regex:/^[0-9]+$/'],
            'participantes' => 'nullable|string|max:255',
            'numero_asistentes' => 'nullable|integer|min:0|max:10000',
            'observaciones' => 'nullable|string|max:500',
            'estado' => 'required|in:Programada,Realizada,Cancelada',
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
            'hora_inicio.required' => 'La hora de inicio es obligatoria.',
            'lugar.required' => 'Debe seleccionar un ambiente o unidad.',
            'estado.required' => 'Debe seleccionar un estado válido.',
            'numero_asistentes.min' => 'El número de asistentes no puede ser negativo.',
        ];
    }
}
