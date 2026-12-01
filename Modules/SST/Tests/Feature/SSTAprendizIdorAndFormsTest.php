<?php

namespace Modules\SST\Tests\Feature;

require_once __DIR__.'/SstTestSetup.php';

use Modules\SST\Entities\ActividadSST;
use Modules\SST\Entities\InspeccionSST;
use Modules\SST\Entities\RespuestaEvento;
use Modules\SST\Entities\TipoEvento;
use Tests\TestCase;

class SSTAprendizIdorAndFormsTest extends TestCase
{
    use SstTestSetup;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpSstDatabase();
    }

    public function test_aprendiz_evento_store_update_preserves_seguimientos_and_blocks_idor(): void
    {
        TipoEvento::create([
            'tipo_categoria' => 'accidente',
            'nombre' => 'Golpe leve',
            'notificaciones' => true,
            'estado' => 'activo',
        ]);

        // Aprendiz A crea un reporte de accidente
        $this->actingAs($this->aprendizA);
        $this->post('/Sst/aprendiz/tipos-eventos/accidentes', [
            'tipo_accidente' => 'Golpe leve',
            'fecha_hora' => now()->format('Y-m-d H:i'),
            'lugar_formacion' => 'Taller Mecánica',
            'gravedad' => 'Leve',
            'persona_afectada' => 'Juan Perez',
            'descripcion' => 'Golpe con herramienta.',
        ])->assertSessionHas('success');

        $evento = RespuestaEvento::first();
        $this->assertNotNull($evento);

        // Simular que el Admin añadió un seguimiento en proceso
        $data = json_decode($evento->descripcion, true);
        $data['seguimientos'] = [['id' => 1, 'proceso' => 'Valoración enfermería']];
        $data['estado_caso'] = 'en_proceso';
        $evento->update(['descripcion' => json_encode($data)]);

        // Aprendiz A actualiza: debe conservar seguimientos y estado_caso
        $this->put("/Sst/aprendiz/tipos-eventos/accidentes/{$evento->id_respuesta}", [
            'tipo_accidente' => 'Golpe leve',
            'fecha_hora' => now()->format('Y-m-d H:i'),
            'lugar_formacion' => 'Taller Mecánica',
            'gravedad' => 'Moderado',
            'persona_afectada' => 'Juan Perez',
            'descripcion' => 'Descripción ampliada.',
        ])->assertSessionHas('success');

        $updatedData = json_decode($evento->fresh()->descripcion, true);
        $this->assertSame('en_proceso', $updatedData['estado_caso']);
        $this->assertCount(1, $updatedData['seguimientos']);

        // IDOR: Aprendiz B NO puede ver, editar ni eliminar el reporte de Aprendiz A
        $this->actingAs($this->aprendizB);
        $this->get('/Sst/aprendiz/tipos-eventos/accidentes')
            ->assertStatus(200)
            ->assertDontSee('Descripción ampliada.');

        $this->put("/Sst/aprendiz/tipos-eventos/accidentes/{$evento->id_respuesta}", [
            'tipo_accidente' => 'Golpe leve',
            'persona_afectada' => 'Atacante',
        ])->assertStatus(403);

        $this->delete("/Sst/aprendiz/tipos-eventos/accidentes/{$evento->id_respuesta}")
            ->assertStatus(403);

        // Aprendiz B tampoco puede borrarlo por otro controlador (ej. incidentes)
        $this->delete("/Sst/aprendiz/tipos-eventos/incidentes/{$evento->id_respuesta}")
            ->assertStatus(404);

        // Si el Admin finaliza el caso, Aprendiz A ya no puede eliminarlo
        $updatedData['estado_caso'] = 'atendido';
        $evento->update(['descripcion' => json_encode($updatedData)]);

        $this->actingAs($this->aprendizA);
        $this->delete("/Sst/aprendiz/tipos-eventos/accidentes/{$evento->id_respuesta}")
            ->assertStatus(403);
    }

    public function test_aprendiz_inspecciones_idor_and_base64_validation(): void
    {
        // Aprendiz A registra inspección con base64 malicioso NO imagen -> debe ignorarse sin fallar
        $this->actingAs($this->aprendizA);
        $this->post('/Sst/aprendiz/inspecciones/registrar', [
            'lugar_id' => $this->environmentId,
            'responsable' => 'Aprendiz Uno',
            'descripcion' => 'Piso húmedo en pasillo',
            'seguimiento' => '1',
            'fotos_base64' => json_encode(['data:image/svg+xml;base64,'.base64_encode('<svg onload=alert(1)>')]),
        ])->assertSessionHas('success');

        $inspeccion = InspeccionSST::first();
        $meta = json_decode($inspeccion->observaciones, true);
        $this->assertEmpty($meta['evidencias']);

        // Aprendiz B NO ve la inspección de Aprendiz A en seguimiento ni puede editarla/eliminarla
        $this->actingAs($this->aprendizB);
        $this->get('/Sst/aprendiz/inspecciones/seguimiento')
            ->assertStatus(200)
            ->assertDontSee('Piso húmedo en pasillo');

        $this->put("/Sst/aprendiz/inspecciones/actualizar/{$inspeccion->id_inspeccion}", [
            'lugar_id' => $this->environmentId,
            'responsable' => 'Intruso',
        ])->assertStatus(403);

        $this->delete("/Sst/aprendiz/inspecciones/eliminar/{$inspeccion->id_inspeccion}")
            ->assertStatus(403);
    }

    public function test_aprendiz_actividades_asistencia_validation_and_submission(): void
    {
        $actividad = ActividadSST::create([
            'tipo_actividad' => 'Charla',
            'titulo' => 'Uso de EPP',
            'fecha' => now()->format('Y-m-d'),
            'hora_inicio' => '09:00:00',
            'lugar' => 'Taller Mecánica',
            'estado' => 'Programada',
        ]);

        $this->actingAs($this->aprendizA);

        $this->post("/Sst/aprendiz/actividades-sst/{$actividad->id_actividad}/asistencia", [
            'ficha_programa' => 'ABC',
            'numero_asistentes' => -2,
            'estado' => 'Realizada',
        ])->assertSessionHasErrors(['ficha_programa', 'numero_asistentes']);

        $this->post("/Sst/aprendiz/actividades-sst/{$actividad->id_actividad}/asistencia", [
            'ficha_programa' => '2847386',
            'instructor' => 'Carlos Ruiz',
            'responsable' => 'Aprendiz Uno',
            'numero_asistentes' => 15,
            'estado' => 'Realizada',
        ])->assertRedirect(route('SST.aprendiz.actividades_sst.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('actividades_sst', [
            'id_actividad' => $actividad->id_actividad,
            'numero_asistentes' => 15,
            'estado' => 'Realizada',
        ]);
    }
}
