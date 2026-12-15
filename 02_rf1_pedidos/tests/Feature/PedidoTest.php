<?php

namespace Tests\Feature;

use App\Events\PedidoCancelado;
use App\Events\PedidoConfirmado;
use App\Models\EstadoPedido;
use App\Models\Pedido;
use App\Models\Usuario;
use App\Services\PedidoService;
use App\Models\Base;
use App\Models\Producto;
use App\Models\Tamano;
use App\Models\Topping;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class PedidoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite(); // las pruebas no necesitan los recursos compilados
        $this->seed();
    }

    private function como(string $usuario): static
    {
        return $this->actingAs(Usuario::where('usuario', $usuario)->firstOrFail());
    }

    private function datosPedido(array $cambios = []): array
    {
        return array_replace_recursive([
            'lineas' => [[
                'producto_id' => 1, 'tamano_id' => 2, 'base_id' => 4, 'nivel_azucar_id' => 3,
                'cantidad' => 2, 'toppings' => [1, 2],
            ]],
        ], $cambios);
    }

    public function test_un_invitado_no_ve_los_pedidos(): void
    {
        $this->get('/pedidos')->assertRedirect('/login');
    }

    public function test_calcula_el_precio_unitario(): void
    {
        // Té de taro 2300 + Mediano 300 + leche de avena 400 + perlas 500 + jalea 400 = 3900
        $precio = app(PedidoService::class)->calcularPrecioUnitario(
            Producto::find(1), Tamano::find(2), Base::find(4), Topping::whereIn('id', [1, 2])->get(),
        );

        $this->assertSame(3900.0, $precio);
    }

    public function test_caja_registra_un_pedido_y_se_guardan_los_totales(): void
    {
        Event::fake([PedidoConfirmado::class]);

        $this->como('caja')->post('/pedidos', $this->datosPedido())->assertRedirect();

        $pedido = Pedido::with('lineas.toppings')->firstOrFail();
        $this->assertSame(1, $pedido->numero_orden);
        $this->assertSame(EstadoPedido::RECIBIDO, $pedido->estado_pedido_id);
        $this->assertEquals(7800, $pedido->total); // 3900 x 2
        $this->assertCount(2, $pedido->lineas->first()->toppings);
        Event::assertDispatched(PedidoConfirmado::class);
    }

    public function test_el_numero_de_orden_es_consecutivo(): void
    {
        $this->como('caja')->post('/pedidos', $this->datosPedido());
        $this->como('caja')->post('/pedidos', $this->datosPedido());

        $this->assertSame([1, 2], Pedido::orderBy('id')->pluck('numero_orden')->all());
    }

    public function test_rechaza_un_pedido_sin_datos_obligatorios(): void
    {
        $this->como('caja')->from('/pedidos/nuevo')
            ->post('/pedidos', ['lineas' => [['producto_id' => '', 'cantidad' => 0]]])
            ->assertSessionHasErrors([
                'lineas.0.producto_id', 'lineas.0.tamano_id', 'lineas.0.base_id',
                'lineas.0.nivel_azucar_id', 'lineas.0.cantidad',
            ]);

        $this->assertSame(0, Pedido::count());
    }

    public function test_preparacion_no_puede_registrar_pedidos(): void
    {
        $this->como('preparacion')->get('/pedidos/nuevo')->assertForbidden();
        $this->como('preparacion')->post('/pedidos', $this->datosPedido())->assertForbidden();
    }

    public function test_pantallas_de_pedidos_cargan_para_cada_rol(): void
    {
        $this->como('caja')->post('/pedidos', $this->datosPedido());
        $pedido = Pedido::firstOrFail();

        foreach (['admin', 'caja', 'preparacion'] as $rol) {
            $this->como($rol)->get('/pedidos')->assertOk()->assertSee('Pedidos');
            $this->como($rol)->get("/pedidos/{$pedido->id}")->assertOk()->assertSee('Té de taro');
        }

        $this->como('caja')->get('/pedidos/nuevo')->assertOk()->assertSee('Registrar pedido');
        $this->como('caja')->get("/pedidos/{$pedido->id}/editar")->assertOk()->assertSee('Guardar cambios');
    }

    public function test_el_pedido_avanza_por_los_estados_y_luego_no_cambia(): void
    {
        $this->como('caja')->post('/pedidos', $this->datosPedido());
        $pedido = Pedido::firstOrFail();

        foreach ([EstadoPedido::EN_PREPARACION, EstadoPedido::LISTO, EstadoPedido::ENTREGADO] as $esperado) {
            $this->como('preparacion')->post("/pedidos/{$pedido->id}/avanzar")->assertRedirect();
            $this->assertSame($esperado, $pedido->fresh()->estado_pedido_id);
        }

        $this->como('preparacion')->post("/pedidos/{$pedido->id}/avanzar")->assertSessionHasErrors('estado');
        $this->assertSame(EstadoPedido::ENTREGADO, $pedido->fresh()->estado_pedido_id);
    }

    public function test_caja_no_puede_avanzar_el_estado(): void
    {
        $this->como('caja')->post('/pedidos', $this->datosPedido());
        $pedido = Pedido::firstOrFail();

        $this->como('caja')->post("/pedidos/{$pedido->id}/avanzar")->assertForbidden();
    }

    public function test_se_puede_modificar_antes_de_la_preparacion(): void
    {
        $this->como('caja')->post('/pedidos', $this->datosPedido());
        $pedido = Pedido::firstOrFail();

        $sinToppings = ['lineas' => [[
            'producto_id' => 1, 'tamano_id' => 2, 'base_id' => 4, 'nivel_azucar_id' => 3, 'cantidad' => 1,
        ]]];

        $this->como('caja')->put("/pedidos/{$pedido->id}", $sinToppings)->assertRedirect("/pedidos/{$pedido->id}");

        $pedido->refresh();
        $this->assertEquals(3400, $pedido->total); // 2300 + 300 + 400, sin toppings
        $this->assertSame(1, $pedido->lineas()->count());
    }

    public function test_no_se_puede_modificar_ni_cancelar_despues_de_empezar_la_preparacion(): void
    {
        $this->como('caja')->post('/pedidos', $this->datosPedido());
        $pedido = Pedido::firstOrFail();
        $this->como('preparacion')->post("/pedidos/{$pedido->id}/avanzar");

        $this->como('caja')->get("/pedidos/{$pedido->id}/editar")->assertRedirect("/pedidos/{$pedido->id}");
        $this->como('caja')->put("/pedidos/{$pedido->id}", $this->datosPedido())->assertSessionHasErrors('estado');
        $this->como('caja')->post("/pedidos/{$pedido->id}/cancelar")->assertSessionHasErrors('estado');

        $this->assertSame(EstadoPedido::EN_PREPARACION, $pedido->fresh()->estado_pedido_id);
    }

    public function test_se_puede_cancelar_antes_de_la_preparacion(): void
    {
        Event::fake([PedidoCancelado::class]);
        $this->como('caja')->post('/pedidos', $this->datosPedido());
        $pedido = Pedido::firstOrFail();

        $this->como('caja')->post("/pedidos/{$pedido->id}/cancelar")->assertRedirect("/pedidos/{$pedido->id}");

        $this->assertSame(EstadoPedido::CANCELADO, $pedido->fresh()->estado_pedido_id);
        Event::assertDispatched(PedidoCancelado::class);
    }

    public function test_el_menu_muestra_solo_lo_que_corresponde_al_rol(): void
    {
        $this->como('preparacion')->get('/pedidos')->assertSee('Pedidos')->assertSee('Inventario')
            ->assertDontSee('Facturación')->assertDontSee('Usuarios');

        $this->como('admin')->get('/pedidos')->assertSee('Pedidos')->assertSee('Facturación')->assertSee('Usuarios');
    }
}
