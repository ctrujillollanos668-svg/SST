<?php

namespace Modules\SST\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAsistenciaActividadRequest extends FormRequest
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
            'ficha_programa' => ['nullable', 'string', 'max:20', 'regex:/^[0-9]+$/'],
            'instructor' => ['nullable', 'string', 'max:150', 'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u'],
            'responsable' => ['nullable', 'string', 'max:150', 'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u'],
            'numero_asistentes' => 'nullable|integer|min:0|max:10000',
            'participantes' => 'nullable|string|max:2000',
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
            'ficha_programa.regex' => 'El código de la ficha solo debe contener números sin espacios ni caracteres especiales.',
            'instructor.regex' => 'El nombre del instructor o instructora solo debe contener letras y espacios.',
            'responsable.regex' => 'El nombre del responsable de SST solo debe contener letras y espacios.',
            'numero_asistentes.min' => 'El número de asistentes no puede ser negativo.',
        ];
    }
}
