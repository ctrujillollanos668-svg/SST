<?php

namespace Modules\SST\Http\Controllers\Admin\Informacion_basica;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\SST\Entities\ContactoEmergencia;

class ContactoEmergenciaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscar = $request->input('buscar');

        $contactos = ContactoEmergencia::when($buscar, function ($query, $buscar) {
            $query->where(function ($q) use ($buscar) {
                $q->where('nombre', 'like', "%{$buscar}%")
                    ->orWhere('telefono', 'like', "%{$buscar}%")
                    ->orWhere('descripcion', 'like', "%{$buscar}%");
            });
        })
            ->orderBy('id_contacto', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('sst::admin.informacion_basica.Contacto_emergencia', compact('contactos', 'buscar'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:100', 'regex:/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s\.\-\,\/]+$/u'],
            'telefono' => ['required', 'string', 'max:20', 'regex:/^[0-9]+$/'],
            'descripcion' => 'nullable|string|max:500',
            'estado' => 'nullable|in:activo,inactivo',
        ], [
            'nombre.required' => 'El nombre de la entidad o persona es obligatorio.',
            'nombre.regex' => 'El nombre contiene caracteres no permitidos. Puede usar letras, números, puntos y guiones.',
            'nombre.max' => 'El nombre no debe superar los 100 caracteres.',
            'telefono.required' => 'El teléfono es obligatorio.',
            'telefono.regex' => 'El teléfono solo debe contener números.',
            'telefono.max' => 'El teléfono no debe superar los 20 dígitos.',
            'descripcion.max' => 'La descripción no debe superar los 500 caracteres.',
            'estado.in' => 'El estado seleccionado no es válido.',
        ]);

        $validated['estado'] = $validated['estado'] ?? 'activo';

        ContactoEmergencia::create($validated);

        return redirect()->route('SST.admin.informacion_basica.contacto_emergencia.index')
            ->with('success', 'Contacto de Emergencia registrado correctamente.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $contacto = ContactoEmergencia::findOrFail($id);

        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:100', 'regex:/^[a-zA-Z0-9áéíóúÁÉÍÓÚñÑüÜ\s\.\-\,\/]+$/u'],
            'telefono' => ['required', 'string', 'max:20', 'regex:/^[0-9]+$/'],
            'descripcion' => 'nullable|string|max:500',
            'estado' => 'nullable|in:activo,inactivo',
        ], [
            'nombre.required' => 'El nombre de la entidad o persona es obligatorio.',
            'nombre.regex' => 'El nombre contiene caracteres no permitidos. Puede usar letras, números, puntos y guiones.',
            'nombre.max' => 'El nombre no debe superar los 100 caracteres.',
            'telefono.required' => 'El teléfono es obligatorio.',
            'telefono.regex' => 'El teléfono solo debe contener números.',
            'telefono.max' => 'El teléfono no debe superar los 20 dígitos.',
            'descripcion.max' => 'La descripción no debe superar los 500 caracteres.',
            'estado.in' => 'El estado seleccionado no es válido.',
        ]);

        $contacto->update($validated);

        return redirect()->route('SST.admin.informacion_basica.contacto_emergencia.index')
            ->with('success', 'Contacto de Emergencia actualizado correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $contacto = ContactoEmergencia::findOrFail($id);
        $contacto->delete();

        return redirect()->route('SST.admin.informacion_basica.contacto_emergencia.index')
            ->with('success', 'Contacto de Emergencia eliminado correctamente.');
    }
}
