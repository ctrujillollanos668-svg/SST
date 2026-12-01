<?php

namespace Modules\SST\Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Modules\SICA\Entities\Role;

trait SstTestSetup
{
    protected User $adminUser;

    protected User $aprendizA;

    protected User $aprendizB;

    protected User $sinRolUser;

    protected Role $sstAdminRole;

    protected Role $sstAprendizRole;

    protected Role $superAdminRole;

    protected int $environmentId;

    protected function setUpSstDatabase(): void
    {
        Config::set('database.default', 'sqlite');
        Config::set('database.connections.sqlite.database', ':memory:');
        DB::purge('sqlite');
        DB::reconnect('sqlite');

        Mail::fake();

        $this->createExternalBaseTables();
        $this->createSstTables();
        $this->seedSstUsersAndRoles();
    }

    private function createExternalBaseTables(): void
    {
        Schema::create('people', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('document_number')->nullable();
            $table->string('document_type')->nullable();
            $table->string('first_name')->nullable();
            $table->string('first_last_name')->nullable();
            $table->string('second_last_name')->nullable();
            $table->string('email')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('nickname')->nullable();
            $table->unsignedBigInteger('person_id')->nullable();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('description')->nullable();
            $table->string('description_english')->nullable();
            $table->string('full_access')->default('No');
            $table->unsignedBigInteger('app_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('role_user', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('role_id');
            $table->unsignedBigInteger('user_id');
            $table->timestamps();
        });

        Schema::create('environments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('status')->default('Disponible');
            $table->timestamps();
        });

        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->unsignedBigInteger('program_id')->nullable();
            $table->string('status')->default('Activo');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('apprentices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('person_id');
            $table->unsignedBigInteger('course_id');
            $table->string('apprentice_status')->default('En formación');
            $table->timestamps();
        });
    }

    private function createSstTables(): void
    {
        $migrations = [
            '2026_09_14_180001_create_tipos_eventos_table.php',
            '2026_09_14_180005_create_contactos_emergencia_table.php',
            '2026_09_14_180009_create_respuesta_eventos_table.php',
            '2026_09_14_180013_create_tipos_actividades_sst_table.php',
            '2026_09_14_180016_create_inspecciones_sst_table.php',
            '2026_09_14_180017_create_hallazgos_inspecciones_table.php',
            '2026_09_14_180018_create_indicadores_sst_table.php',
            '2026_10_14_231500_create_actividades_sst_table.php',
        ];

        foreach ($migrations as $file) {
            $migration = require base_path("Modules/SST/Database/Migrations/{$file}");
            $migration->up();
        }
    }

    private function seedSstUsersAndRoles(): void
    {
        $this->sstAdminRole = Role::create([
            'name' => 'Administrador SST',
            'slug' => 'sst.admin',
            'full_access' => 'No',
            'app_id' => 30,
        ]);

        $this->sstAprendizRole = Role::create([
            'name' => 'Aprendiz SST',
            'slug' => 'sst.aprendiz',
            'full_access' => 'No',
            'app_id' => 30,
        ]);

        $this->superAdminRole = Role::create([
            'name' => 'Super Administrador',
            'slug' => 'superadmin',
            'full_access' => 'Si',
            'app_id' => 1,
        ]);

        $this->adminUser = User::create([
            'name' => 'Admin SST',
            'nickname' => 'admin_sst',
            'email' => 'admin.sst@example.com',
            'password' => Hash::make('Secret123!'),
        ]);
        $this->adminUser->roles()->attach($this->sstAdminRole->id);

        $this->aprendizA = User::create([
            'name' => 'Aprendiz Uno',
            'nickname' => 'aprendiz_a',
            'email' => 'aprendiz.a@example.com',
            'password' => Hash::make('Secret123!'),
        ]);
        $this->aprendizA->roles()->attach($this->sstAprendizRole->id);

        $this->aprendizB = User::create([
            'name' => 'Aprendiz Dos',
            'nickname' => 'aprendiz_b',
            'email' => 'aprendiz.b@example.com',
            'password' => Hash::make('Secret123!'),
        ]);
        $this->aprendizB->roles()->attach($this->sstAprendizRole->id);

        $this->sinRolUser = User::create([
            'name' => 'Sin Rol',
            'nickname' => 'sin_rol',
            'email' => 'sinrol@example.com',
            'password' => Hash::make('Secret123!'),
        ]);

        $this->environmentId = DB::table('environments')->insertGetId([
            'name' => 'Taller Mecánica',
            'description' => 'Ambiente de prueba',
            'status' => 'Disponible',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
