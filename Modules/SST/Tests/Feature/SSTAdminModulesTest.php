<?php

namespace Modules\SST\Tests\Feature;

require_once __DIR__.'/SstTestSetup.php';

use Modules\SST\Entities\ActividadSST;
use Modules\SST\Entities\ContactoEmergencia;
use Modules\SST\Entities\InspeccionSST;
use Modules\SST\Entities\TipoEvento;
use Tests\TestCase;

class SSTAdminModulesTest extends TestCase
{
    use SstTestSetup;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpSstDatabase();
        $this->actingAs($this->adminUser);
    }

    public function test_admin_tipos_eventos_crud_and_duplicate_validation(): void
    {
        $this->post('/Sst/admin/tipos-eventos/accidentes', [
            'nombre' => '',
        ])->assertSessionHasErrors('nombre');

        $this->post('/Sst/admin/tipos-eventos/accidentes', [
            'nombre' => 'Caida123!',
        ])->assertSessionHasErrors('nombre');

        $this->post('/Sst/admin/tipos-eventos/accidentes', [
            'nombre' => 'Caída en altura',
            'descripcion' => 'Descripción válida',
            'notificaciones' => 'on',
            'estado' => 'activo',
        ])->assertRedirect(route('SST.admin.tipos_eventos.accidentes.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('tipos_eventos', [
            'nombre' => 'Caída en altura',
            'tipo_categoria' => 'accidente',
            'notificaciones' => 1,
        ]);

        // Rechaza duplicado en misma categoría
        $this->post('/Sst/admin/tipos-eventos/accidentes', [
            'nombre' => 'Caída en altura',
            'estado' => 'activo',
        ])->assertSessionHasErrors('nombre');

        $evento = TipoEvento::first();
        $this->put("/Sst/admin/tipos-eventos/accidentes/{$evento->id_tipo_evento}", [
            'nombre' => 'Caída controlada',
            'estado' => 'inactivo',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('tipos_eventos', [
            'id_tipo_evento' => $evento->id_tipo_evento,
            'nombre' => 'Caída controlada',
            'estado' => 'inactivo',
        ]);

        $this->delete("/Sst/admin/tipos-eventos/accidentes/{$evento->id_tipo_evento}")
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('tipos_eventos', ['id_tipo_evento' => $evento->id_tipo_evento]);
    }

    public function test_admin_contacto_emergencia_crud_and_long_fields(): void
    {
        $this->post('/Sst/admin/informacion-basica/contacto-emergencia', [
            'nombre' => 'Bomberos 123',
            'telefono' => '12',
        ])->assertSessionHasErrors(['nombre', 'telefono']);

        $this->post('/Sst/admin/informacion-basica/contacto-emergencia', [
            'nombre' => 'Cruz Roja Colombiana',
            'telefono' => '31589012345',
        ])->assertSessionHasErrors(['telefono']);

        $this->post('/Sst/admin/informacion-basica/contacto-emergencia', [
            'nombre' => 'Cruz Roja Colombiana - Seccional Huila Campoalegre',
            'telefono' => '3158901234',
            'descripcion' => 'Atención 24 horas',
            'estado' => 'activo',
        ])->assertSessionHas('success');

        $this->get('/Sst/admin/informacion-basica/contacto-emergencia?buscar=Cruz Roja')
            ->assertStatus(200)
            ->assertSee('Campoalegre');

        $contacto = ContactoEmergencia::first();
        $this->put("/Sst/admin/informacion-basica/contacto-emergencia/{$contacto->id_contacto}", [
            'nombre' => 'Bomberos Neiva',
            'telefono' => '119',
            'estado' => 'inactivo',
        ])->assertSessionHas('success');

        $this->delete("/Sst/admin/informacion-basica/contacto-emergencia/{$contacto->id_contacto}")
            ->assertSessionHas('success');
    }

    public function test_admin_calendario_store_normalizes_enum_and_validates(): void
    {
        $futureDate = now()->addDays(2)->format('Y-m-d');

        $resp = $this->postJson('/Sst/admin/cronograma/calendario', [
            'nombre' => 'Simulacro General',
            'fecha' => $futureDate,
            'hora' => '09:30',
            'responsable' => 'Olga Patricia',
            'tipo_actividad' => 'Pausa Activa',
            'id_lugar' => $this->environmentId,
            'estado' => 'En Ejecución',
        ]);

        $resp->assertStatus(200)->assertJson(['success' => true]);
        $this->assertDatabaseHas('actividades_sst', [
            'titulo' => 'Simulacro General',
            'estado' => 'Programada',
        ]);

        $act = ActividadSST::first();
        $this->putJson("/Sst/admin/cronograma/calendario/{$act->id_actividad}", [
            'nombre' => 'Simulacro Actualizado',
            'estado' => 'EstadoInvalido',
        ])->assertStatus(422);

        $this->deleteJson("/Sst/admin/cronograma/calendario/{$act->id_actividad}")
            ->assertStatus(200)
            ->assertJson(['success' => true]);
    }

    public function test_admin_pausas_activas_rejects_negative_attendees(): void
    {
        $this->post('/Sst/admin/pausas-activas/programadas', [
            'titulo' => 'Estiramiento matutino',
            'fecha' => now()->addDay()->format('Y-m-d'),
            'hora_inicio' => '08:00',
            'lugar' => 'Taller Mecánica',
            'numero_asistentes' => -5,
            'estado' => 'Programada',
        ])->assertSessionHasErrors('numero_asistentes');
    }

    public function test_admin_historial_atender_creates_hallazgo_safely_without_prior_row(): void
    {
        $inspeccion = InspeccionSST::create([
            'lugar_id' => $this->environmentId,
            'user_id' => $this->aprendizA->id,
            'tipo_inspeccion' => 'Condición Insegura',
            'fecha_inspeccion' => now()->format('Y-m-d'),
            'hora_inspeccion' => '10:00:00',
            'estado' => 'pendiente',
            'observaciones' => json_encode(['responsable' => 'Aprendiz Uno', 'descripcion' => 'Cable suelto']),
        ]);

        $this->post("/Sst/admin/inspecciones/historial/{$inspeccion->id_inspeccion}/atender", [
            'estado' => 'completada',
            'observacion_admin' => 'Cable asegurado correctamente.',
        ])->assertRedirect(route('SST.admin.inspecciones.historial'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('hallazgos_inspecciones', [
            'id_inspeccion' => $inspeccion->id_inspeccion,
            'estado' => 'cerrado',
            'accion_correctiva' => 'Cable asegurado correctamente.',
        ]);
    }

    public function test_admin_actividades_blocks_edit_and_delete_within_two_hours(): void
    {
        \Carbon\Carbon::setTestNow(\Carbon\Carbon::create(2026, 12, 12, 9, 0, 0, 'America/Bogota'));

        try {
            $dentroDeUnaHora = now('America/Bogota')->addHour();
            $bloqueada = ActividadSST::create([
                'tipo_actividad' => 'Sensibilización',
                'titulo' => 'Jornada Próxima',
                'actividad_a_realizar' => 'Jornada Próxima',
                'fecha' => $dentroDeUnaHora->format('Y-m-d'),
                'hora_inicio' => $dentroDeUnaHora->format('H:i:s'),
                'estado' => 'Programada',
                'numero_asistentes' => 0,
            ]);

            // Dentro de las 2 horas previas: NO debe permitir editar ni eliminar
            $this->put(route('SST.admin.sensibilizacion.update', $bloqueada->id_actividad), [
                'titulo' => 'Intento Editado',
                'fecha' => $dentroDeUnaHora->format('Y-m-d'),
                'hora_inicio' => $dentroDeUnaHora->format('H:i'),
                'lugar' => 'Ambiente 6',
                'estado' => 'Programada',
            ])->assertSessionHas('error');

            $this->delete(route('SST.admin.sensibilizacion.destroy', $bloqueada->id_actividad))
                ->assertSessionHas('error');

            $this->assertDatabaseHas('actividades_sst', [
                'id_actividad' => $bloqueada->id_actividad,
                'titulo' => 'Jornada Próxima',
            ]);

            // Más de 2 horas antes (4 horas): SÍ debe permitir editar y eliminar
            $enCuatroHoras = now('America/Bogota')->addHours(4);
            $editable = ActividadSST::create([
                'tipo_actividad' => 'Charla',
                'titulo' => 'Charla Futura',
                'actividad_a_realizar' => 'Charla Futura',
                'fecha' => $enCuatroHoras->format('Y-m-d'),
                'hora_inicio' => $enCuatroHoras->format('H:i:s'),
                'lugar' => 'Ambiente 6',
                'estado' => 'Programada',
                'numero_asistentes' => 0,
            ]);

            $this->put(route('SST.admin.charlas.update', $editable->id_actividad), [
                'titulo' => 'Charla Actualizada',
                'fecha' => $enCuatroHoras->format('Y-m-d'),
                'hora_inicio' => $enCuatroHoras->format('H:i'),
                'lugar' => 'Ambiente 6',
                'estado' => 'Programada',
            ])->assertSessionHas('success');

            $this->delete(route('SST.admin.charlas.destroy', $editable->id_actividad))
                ->assertSessionHas('success');

            $this->assertDatabaseMissing('actividades_sst', [
                'id_actividad' => $editable->id_actividad,
            ]);
        } finally {
            \Carbon\Carbon::setTestNow();
        }
    }
}
