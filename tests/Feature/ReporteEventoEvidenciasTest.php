<?php

namespace Tests\Feature;

use Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Modules\SST\Services\ReporteEventoService;
use Tests\TestCase;

class ReporteEventoEvidenciasTest extends TestCase
{
    private string $publicDirectory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->publicDirectory = storage_path('framework/testing/event-evidence-'.uniqid());
        mkdir($this->publicDirectory.'/'.ReporteEventoService::UPLOAD_DIR, 0755, true);
        $this->app->usePublicPath($this->publicDirectory);
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->publicDirectory);

        parent::tearDown();
    }

    public function test_removing_the_last_photo_clears_evidence_after_empty_string_middleware(): void
    {
        $request = Request::create('/', 'POST', ['fotos_conservadas' => '']);
        (new ConvertEmptyStringsToNull)->handle($request, fn ($request) => response('OK'));

        $this->assertNull($request->input('fotos_conservadas'));
        $this->assertSame([], ReporteEventoService::procesarEvidencias($request, [$this->photoUrl('old.png')], true));
    }

    public function test_replacing_the_last_photo_returns_only_the_new_upload(): void
    {
        $oldUrl = $this->photoUrl('old.png');
        $request = Request::create('/', 'POST', ['fotos_conservadas' => null], [], [
            'evidencias' => [UploadedFile::fake()->create('new.png', 1, 'image/png')],
        ]);

        $urls = ReporteEventoService::procesarEvidencias($request, [$oldUrl], true);

        $this->assertCount(1, $urls);
        $this->assertNotContains($oldUrl, $urls);
        $this->assertFileExists(public_path(ReporteEventoService::UPLOAD_DIR.'/'.basename($urls[0])));
    }

    public function test_omitting_the_photo_selection_preserves_existing_evidence(): void
    {
        $existing = [$this->photoUrl('old.png')];

        $this->assertSame($existing, ReporteEventoService::procesarEvidencias(Request::create('/', 'POST'), $existing, true));
    }

    public function test_only_selected_photos_belonging_to_the_report_are_kept(): void
    {
        $first = $this->photoUrl('first.png');
        $second = $this->photoUrl('second.png');
        $request = Request::create('/', 'POST', ['fotos_conservadas' => [$second, $this->photoUrl('other.png')]]);

        $this->assertSame([$second], ReporteEventoService::procesarEvidencias($request, [$first, $second], true));
    }

    public function test_cleanup_removes_only_retired_photos_and_preserves_files_outside_uploads(): void
    {
        $old = public_path(ReporteEventoService::UPLOAD_DIR.'/old.png');
        $kept = public_path(ReporteEventoService::UPLOAD_DIR.'/kept.png');
        $outside = public_path('outside.png');
        file_put_contents($old, 'old');
        file_put_contents($kept, 'kept');
        file_put_contents($outside, 'outside');

        ReporteEventoService::eliminarArchivosEvidencias([
            $this->photoUrl('old.png'),
            asset('outside.png'),
            $this->photoUrl('../outside.png'),
        ]);

        $this->assertFileDoesNotExist($old);
        $this->assertFileExists($kept);
        $this->assertFileExists($outside);
    }

    private function photoUrl(string $filename): string
    {
        return asset(ReporteEventoService::UPLOAD_DIR.'/'.$filename);
    }
}
