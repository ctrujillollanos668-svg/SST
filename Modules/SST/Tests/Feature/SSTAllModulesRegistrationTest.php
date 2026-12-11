<?php

namespace Modules\SST\Tests\Feature;

require_once __DIR__.'/SstTestSetup.php';

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Modules\SST\Entities\ActividadSST;
use Modules\SST\Entities\InspeccionSST;
use Tests\TestCase;

class SSTAllModulesRegistrationTest extends TestCase
{
    use SstTestSetup;

    protected function setUp(): void
    {
        parent::setUp();
        Config::set('app.url', 'http://localhost');
        URL::forceRootUrl('http://localhost');
        $this->setUpSstDatabase();
        Schema::table('apprentices', function (Blueprint $table) {
            $table->softDeletes();
        });
        Schema::table('programs', function (Blueprint $table) {
            $table->softDeletes();
        });
        $this->actingAs($this->adminUser);
    }

    public function test_admin_can_register_in_tipos_eventos(): void
    {
        $response = $this->post(route('SST.admin.tipos_eventos.store'), [
            'tipo_categoria' => 'accidente',
            'nombre' => 'Caída al mismo nivel',
            'descripcion' => 'Prueba de registro en Tipos de Eventos',
            'notificaciones' => '1',
            'estado' => 'activo',
        ]);

        $response->assertRedirect(route('SST.admin.tipos_eventos.index', ['categoria' => 'accidente']))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('tipos_eventos', [
            'nombre' => 'Caída al mismo nivel',
            'tipo_categoria' => 'accidente',
            'estado' => 'activo',
        ]);
    }

    public function test_admin_can_register_in_contacto_emergencia(): void
    {
        $response = $this->post(route('SST.admin.informacion_basica.contacto_emergencia.store'), [
            'nombre' => 'Brigada de Emergencias SENA',
            'telefono' => '3104567890',
            'tipo' => 'Brigada Interna',
            'estado' => 'activo',
        ]);

        $response->assertRedirect(route('SST.admin.informacion_basica.contacto_emergencia.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('contactos_emergencia', [
            'nombre' => 'Brigada de Emergencias SENA',
            'telefono' => '3104567890',
        ]);
    }

    public function test_admin_can_register_and_attend_respuesta_eventos(): void
    {
        $response = $this->post(route('SST.admin.informacion_basica.respuesta_eventos.store'), [
            'nombre' => 'Accidente Caída en taller',
            'categoria_evento' => 'accidente',
            'tipo_suceso' => 'Accidente',
            'tipo_evento_especifico' => 'Caída',
            'gravedad' => 'Leve',
            'lugar' => 'Taller Mecánica',
            'fecha_evento' => now()->format('Y-m-d'),
            'hora_evento' => '10:30',
            'afectados' => 'Aprendiz Prueba',
            'descripcion' => 'Registro de prueba desde módulo Respuesta a Eventos',
        ]);

        $response->assertRedirect(route('SST.admin.informacion_basica.respuesta_eventos.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('respuesta_eventos', [
            'nombre' => 'Accidente Caída en taller',
        ]);
    }

    public function test_admin_can_register_attend_and_delete_inspeccion(): void
    {
        $response = $this->post(route('SST.admin.inspecciones.store'), [
            'lugar_id' => $this->environmentId,
            'responsable' => 'Olga Patricia',
            'lider_unidad' => 'Coordinación SST',
            'fecha_inspeccion' => now()->format('Y-m-d'),
            'check_condiciones' => '1',
            'seguimiento' => '1',
            'fecha_seguimiento' => now()->addDays(3)->format('Y-m-d'),
            'descripcion' => 'Cableado expuesto en taller de mecánica',
        ]);

        $response->assertRedirect(route('SST.admin.inspecciones.historial'))
            ->assertSessionHas('success');

        $inspeccion = InspeccionSST::latest('id_inspeccion')->first();
        $this->assertNotNull($inspeccion);
        $this->assertDatabaseHas('hallazgos_inspecciones', [
            'id_inspeccion' => $inspeccion->id_inspeccion,
            'estado' => 'abierto',
        ]);

        $this->post(route('SST.admin.inspecciones.atender', $inspeccion->id_inspeccion), [
            'estado' => 'completada',
            'observacion_admin' => 'Cableado canalizado y asegurado.',
        ])->assertRedirect(route('SST.admin.inspecciones.historial'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('inspecciones_sst', [
            'id_inspeccion' => $inspeccion->id_inspeccion,
            'estado' => 'completada',
        ]);

        $this->delete(route('SST.admin.inspecciones.destroy', $inspeccion->id_inspeccion))
            ->assertRedirect(route('SST.admin.inspecciones.historial'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('inspecciones_sst', [
            'id_inspeccion' => $inspeccion->id_inspeccion,
        ]);
    }

    public function test_admin_can_register_in_actividades_sst_submodules(): void
    {
        $fecha = now()->addDays(2)->format('Y-m-d');

        $this->post(route('SST.admin.pausas_activas.store'), [
            'titulo' => 'Pausa Activa Ergonómica',
            'fecha' => $fecha,
            'hora_inicio' => '09:00',
            'lugar' => 'Taller Mecánica',
            'responsable' => 'Olga Patricia',
            'numero_asistentes' => 15,
            'estado' => 'Programada',
        ])->assertSessionHas('success');

        $this->post(route('SST.admin.charlas.store'), [
            'titulo' => 'Charla Uso de EPP',
            'fecha' => $fecha,
            'hora_inicio' => '10:30',
            'lugar' => 'Ambiente 10',
            'responsable' => 'Olga Patricia',
            'numero_asistentes' => 20,
            'estado' => 'Programada',
        ])->assertSessionHas('success');

        $this->post(route('SST.admin.sensibilizacion.store'), [
            'titulo' => 'Sensibilización Riesgo Eléctrico',
            'fecha' => $fecha,
            'hora_inicio' => '14:00',
            'lugar' => 'Auditorio',
            'responsable' => 'Olga Patricia',
            'numero_asistentes' => 25,
            'estado' => 'Programada',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('actividades_sst', ['titulo' => 'Pausa Activa Ergonómica', 'tipo_actividad' => 'Pausa Activa']);
        $this->assertDatabaseHas('actividades_sst', ['titulo' => 'Charla Uso de EPP', 'tipo_actividad' => 'Charla']);
        $this->assertDatabaseHas('actividades_sst', ['titulo' => 'Sensibilización Riesgo Eléctrico', 'tipo_actividad' => 'Sensibilización']);
    }

    public function test_admin_can_register_calendar_activity_and_take_attendance(): void
    {
        $fecha = now()->addDay()->format('Y-m-d');

        $this->postJson(route('SST.admin.cronograma.calendario.tipo_actividad.store'), [
            'nombre' => 'Simulacro Evacuación',
            'icono' => 'fa-shield-halved',
            'color' => 'emerald',
        ])->assertStatus(200)->assertJson(['success' => true]);

        $this->postJson(route('SST.admin.cronograma.calendario.store'), [
            'nombre' => 'Jornada Preventiva SST',
            'fecha' => $fecha,
            'hora' => '08:30',
            'responsable' => 'Olga Patricia',
            'tipo_actividad' => 'Charla',
            'id_lugar' => $this->environmentId,
            'estado' => 'Programada',
        ])->assertStatus(200)->assertJson(['success' => true]);

        $actividad = ActividadSST::where('titulo', 'Jornada Preventiva SST')->firstOrFail();

        // Crear curso y aprendiz en SICA en memoria para probar getAprendicesPorFicha
        $programId = DB::table('programs')->insertGetId([
            'name' => 'Tecnólogo en SST',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $courseId = DB::table('courses')->insertGetId([
            'code' => '2711894',
            'program_id' => $programId,
            'status' => 'Activo',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $personId = DB::table('people')->insertGetId([
            'document_number' => 1075123456,
            'first_name' => 'Juan',
            'first_last_name' => 'Pérez',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('apprentices')->insert([
            'person_id' => $personId,
            'course_id' => $courseId,
            'apprentice_status' => 'En formación',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->getJson(route('SST.admin.cronograma.calendario.aprendices_por_ficha', ['ficha' => '2711894']))
            ->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->post(route('SST.admin.cronograma.calendario.asistencia', $actividad->id_actividad), [
            'ficha_programa' => '2711894',
            'instructor' => 'Olga Patricia',
            'responsable' => 'Olga Patricia',
            'numero_asistentes' => 1,
            'estado' => 'Realizada',
            'participantes' => 'Juan Pérez (CC 1075123456)',
            'observaciones' => 'Asistencia tomada desde el calendario administrativo',
        ])->assertRedirect(route('SST.admin.cronograma.calendario'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('actividades_sst', [
            'id_actividad' => $actividad->id_actividad,
            'ficha_programa' => '2711894',
            'numero_asistentes' => 1,
            'estado' => 'Realizada',
        ]);
    }
}
