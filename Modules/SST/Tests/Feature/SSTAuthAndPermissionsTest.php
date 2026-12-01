<?php

namespace Modules\SST\Tests\Feature;

require_once __DIR__.'/SstTestSetup.php';

use Tests\TestCase;

class SSTAuthAndPermissionsTest extends TestCase
{
    use SstTestSetup;

    protected function setUp(): void
    {
        parent::setUp();
        $this->setUpSstDatabase();
    }

    public function test_public_welcome_is_accessible_for_guests(): void
    {
        $this->get('/Sst')->assertStatus(200);
    }

    public function test_guest_is_redirected_to_login_on_protected_routes(): void
    {
        $this->get('/Sst/dashboard')->assertRedirectContains('/login');
        $this->get('/Sst/admin/dashboard')->assertRedirectContains('/login');
        $this->get('/Sst/aprendiz/dashboard')->assertRedirectContains('/login');
    }

    public function test_login_and_logout_flow_works_with_sst_dashboard(): void
    {
        $this->post('/login', [
            'email' => 'admin.sst@example.com',
            'password' => 'Secret123!',
        ])->assertRedirect();

        $this->assertAuthenticatedAs($this->adminUser);
        $this->get('/Sst/dashboard')->assertRedirect(route('SST.admin.dashboard'));

        $this->post('/logout')->assertRedirect();
        $this->assertGuest();
    }

    public function test_user_without_sst_role_gets_403_everywhere(): void
    {
        $this->actingAs($this->sinRolUser);

        $this->get('/Sst/dashboard')->assertStatus(403);
        $this->get('/Sst/admin/dashboard')->assertStatus(403);
        $this->get('/Sst/aprendiz/dashboard')->assertStatus(403);
    }

    public function test_aprendiz_cannot_access_any_admin_routes(): void
    {
        $this->actingAs($this->aprendizA);

        $this->get('/Sst/admin/dashboard')->assertStatus(403);
        $this->get('/Sst/admin/usuarios/registrar-usuario')->assertStatus(403);
        $this->get('/Sst/admin/informacion-basica/contacto-emergencia')->assertStatus(403);
        $this->get('/Sst/admin/cronograma/calendario')->assertStatus(403);
        $this->get('/Sst/admin/tipos-eventos/accidentes')->assertStatus(403);
        $this->post('/Sst/admin/usuarios/assign-role', [
            'user_id' => $this->aprendizA->id,
            'role_id' => $this->sstAdminRole->id,
        ])->assertStatus(403);
    }

    public function test_user_with_both_roles_is_redirected_to_admin_dashboard(): void
    {
        $this->adminUser->roles()->attach($this->sstAprendizRole->id);
        $this->actingAs($this->adminUser->fresh('roles'));

        $this->get('/Sst/dashboard')->assertRedirect(route('SST.admin.dashboard'));
    }

    public function test_sst_admin_cannot_escalate_privileges_with_superadmin_role(): void
    {
        $this->actingAs($this->adminUser);

        $this->post('/Sst/admin/usuarios/assign-role', [
            'user_id' => $this->aprendizA->id,
            'role_id' => $this->superAdminRole->id,
        ])->assertStatus(403);

        // Asignar un rol válido del módulo SST sí está permitido
        $this->post('/Sst/admin/usuarios/assign-role', [
            'user_id' => $this->sinRolUser->id,
            'role_id' => $this->sstAprendizRole->id,
        ])->assertRedirect(route('SST.admin.usuarios.index'));

        $this->assertTrue($this->sinRolUser->fresh('roles')->roles->contains('slug', 'sst.aprendiz'));
    }

    public function test_aprendiz_can_change_own_password_with_valid_current_password(): void
    {
        $this->actingAs($this->aprendizA);

        $this->put('/Sst/aprendiz/cambiar-clave', [
            'current_password' => 'WrongPass',
            'new_password' => 'NewSecret123!',
            'new_password_confirmation' => 'NewSecret123!',
        ])->assertSessionHasErrors('current_password');

        $this->put('/Sst/aprendiz/cambiar-clave', [
            'current_password' => 'Secret123!',
            'new_password' => 'NewSecret123!',
            'new_password_confirmation' => 'NewSecret123!',
        ])->assertSessionHas('success');
    }
}
