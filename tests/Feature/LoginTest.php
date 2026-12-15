<?php

namespace Tests\Feature;

use App\Models\Usuario;
use Database\Seeders\UsuarioSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed();
    }

    public function test_muestra_la_pantalla_de_ingreso(): void
    {
        $this->get('/login')->assertOk()->assertSee('Usuario')->assertSee('Contraseña');
    }

    public function test_un_invitado_es_enviado_al_ingreso(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_ingresa_con_usuario_y_contrasena_correctos(): void
    {
        $this->post('/login', ['usuario' => 'caja', 'password' => UsuarioSeeder::CLAVE_DEMO])
            ->assertRedirect('/');

        $this->assertAuthenticated();
        $this->get('/')->assertOk()->assertSee('Cajero de prueba');
    }

    public function test_el_mensaje_de_error_no_revela_cual_dato_fallo(): void
    {
        $malaClave = $this->from('/login')->post('/login', ['usuario' => 'caja', 'password' => 'incorrecta']);
        $malUsuario = $this->from('/login')->post('/login', ['usuario' => 'noexiste', 'password' => 'incorrecta']);

        $malaClave->assertSessionHasErrors(['usuario' => 'Usuario o contraseña incorrectos.']);
        $malUsuario->assertSessionHasErrors(['usuario' => 'Usuario o contraseña incorrectos.']);
        $this->assertGuest();
    }

    public function test_una_cuenta_desactivada_no_inicia_sesion(): void
    {
        Usuario::where('usuario', 'caja')->update(['activo' => false]);

        $this->from('/login')->post('/login', ['usuario' => 'caja', 'password' => UsuarioSeeder::CLAVE_DEMO])
            ->assertSessionHasErrors(['usuario' => 'Usuario o contraseña incorrectos.']);

        $this->assertGuest();
    }

    public function test_limita_los_intentos_fallidos(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->from('/login')->post('/login', ['usuario' => 'caja', 'password' => 'mala']);
        }

        $this->from('/login')->post('/login', ['usuario' => 'caja', 'password' => UsuarioSeeder::CLAVE_DEMO])
            ->assertSessionHasErrors('usuario');

        $this->assertGuest();
    }

    public function test_cierra_la_sesion(): void
    {
        $this->actingAs(Usuario::where('usuario', 'caja')->first())
            ->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();
    }
}
