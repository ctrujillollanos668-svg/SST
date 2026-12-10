<?php

namespace Modules\SST\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUpdateTipoEventoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Normaliza checkboxes HTML ("on", "1", true) a booleano real
        $this->merge([
            'notificaciones' => $this->boolean('notificaciones'),
        ]);
    }

    public function categoriaDesdeRuta(): string
    {
        $routeName = (string) ($this->route()?->getName() ?? '');

        $map = [
            'accidentes' => 'accidente',
            'incidentes' => 'incidente',
            'riesgos' => 'riesgo',
            'actos_inseguros' => 'acto_inseguro',
            'condiciones_inseguras' => 'condicion_insegura',
            'lesiones' => 'lesion',
            'tipos_emergencias' => 'tipo_emergencia',
        ];

        foreach ($map as $segment => $categoria) {
            if (str_contains($routeName, ".{$segment}.")) {
                return $categoria;
            }
        }

        return 'accidente';
    }

    public function categoriaResuelta(): string
    {
        if ($this->filled('tipo_categoria')) {
            return (string) $this->input('tipo_categoria');
        }

        return $this->categoriaDesdeRuta();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $categoria = $this->categoriaResuelta();
        $id = collect($this->route()?->parameters() ?? [])->first();
        $esRutaUnificada = str_starts_with((string) ($this->route()?->getName() ?? ''), 'SST.admin.tipos_eventos.')
            && in_array($this->route()?->getName(), [
                'SST.admin.tipos_eventos.store',
                'SST.admin.tipos_eventos.update',
            ], true);

        return [
            'tipo_categoria' => [
                $esRutaUnificada ? 'required' : 'nullable',
                'string',
                Rule::in(['accidente', 'incidente', 'riesgo', 'acto_inseguro', 'condicion_insegura', 'lesion', 'tipo_emergencia']),
            ],
            'nombre' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-zA-ZáéíóúÁÉÍÓÚñÑüÜ\s]+$/u',
                Rule::unique('tipos_eventos', 'nombre')
                    ->where(fn ($query) => $query->where('tipo_categoria', $categoria))
                    ->ignore($id, 'id_tipo_evento'),
            ],
            'descripcion' => 'nullable|string|max:500',
            'modulo_pertenece' => 'nullable|string|max:150',
            'notificaciones' => 'nullable|boolean',
            'estado' => 'nullable|in:activo,inactivo',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'tipo_categoria.required' => 'Debe seleccionar un tipo de evento.',
            'tipo_categoria.in' => 'El tipo de evento seleccionado no es válido.',
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.regex' => 'El nombre solo debe contener letras y espacios.',
            'nombre.unique' => 'Ya existe un registro con ese nombre en esta categoría.',
            'nombre.max' => 'El nombre no debe superar los 100 caracteres.',
            'descripcion.max' => 'La descripción no debe superar los 500 caracteres.',
        ];
    }
}
