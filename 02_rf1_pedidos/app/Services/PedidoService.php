<?php

namespace App\Services;

use App\Events\PedidoCancelado;
use App\Events\PedidoConfirmado;
use App\Events\PedidoModificado;
use App\Models\Base;
use App\Models\DetallePedido;
use App\Models\EstadoPedido;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\Tamano;
use App\Models\Topping;
use App\Models\Usuario;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Reglas de negocio de los pedidos (capa 3 del DN01).
 *
 * precio unitario = precio base del producto + recargo del tamaño + recargo de la base
 *                   + precio de cada topping
 */
class PedidoService
{
    /** @param Collection<int, Topping> $toppings */
    public function calcularPrecioUnitario(Producto $producto, Tamano $tamano, Base $base, Collection $toppings): float
    {
        $precio = (float) $producto->precio_base
            + (float) $tamano->recargo
            + (float) $base->recargo
            + $toppings->sum(fn (Topping $topping) => (float) $topping->precio);

        return round($precio, 2);
    }

    /**
     * Guarda un pedido nuevo en estado «recibido». Todo ocurre en una sola transacción.
     *
     * @param array{lineas: array<int, array<string, mixed>>, cliente_id?: int|null} $datos
     */
    public function crear(array $datos, Usuario $usuario): Pedido
    {
        $pedido = DB::transaction(function () use ($datos, $usuario) {
            $ultimo = (int) DB::table('pedidos')->lockForUpdate()->max('numero_orden');

            $pedido = Pedido::create([
                'cliente_id' => $datos['cliente_id'] ?? null,
                'usuario_id' => $usuario->id,
                'estado_pedido_id' => EstadoPedido::RECIBIDO,
                'numero_orden' => $ultimo + 1,
                'subtotal' => 0,
                'descuento' => 0,
                'total' => 0,
            ]);

            $this->guardarLineas($pedido, $datos['lineas']);

            return $pedido;
        });

        PedidoConfirmado::dispatch($pedido->load('lineas.toppings'));

        return $pedido;
    }

    /** Reemplaza las líneas de un pedido que todavía está «recibido». */
    public function actualizar(Pedido $pedido, array $datos): Pedido
    {
        $pedido = DB::transaction(function () use ($pedido, $datos) {
            $pedido = Pedido::whereKey($pedido->id)->lockForUpdate()->firstOrFail();
            $this->exigirEditable($pedido, 'modificar');

            $ids = $pedido->lineas()->pluck('id');
            DB::table('detalle_pedido_topping')->whereIn('detalle_pedido_id', $ids)->delete();
            $pedido->lineas()->delete();

            $this->guardarLineas($pedido, $datos['lineas']);

            return $pedido;
        });

        PedidoModificado::dispatch($pedido->load('lineas.toppings'));

        return $pedido;
    }

    public function cancelar(Pedido $pedido): Pedido
    {
        $pedido = DB::transaction(function () use ($pedido) {
            $pedido = Pedido::whereKey($pedido->id)->lockForUpdate()->firstOrFail();
            $this->exigirEditable($pedido, 'cancelar');

            $pedido->update(['estado_pedido_id' => EstadoPedido::CANCELADO]);

            return $pedido;
        });

        PedidoCancelado::dispatch($pedido->load('lineas.toppings'));

        return $pedido;
    }

    /** Pasa el pedido al siguiente estado: recibido → en preparación → listo → entregado. */
    public function avanzar(Pedido $pedido): Pedido
    {
        return DB::transaction(function () use ($pedido) {
            $pedido = Pedido::whereKey($pedido->id)->lockForUpdate()->firstOrFail();
            $siguiente = $pedido->siguienteEstadoId();

            if ($siguiente === null) {
                throw ValidationException::withMessages([
                    'estado' => 'Este pedido ya no puede cambiar de estado.',
                ]);
            }

            $pedido->update(['estado_pedido_id' => $siguiente]);

            return $pedido;
        });
    }

    private function exigirEditable(Pedido $pedido, string $accion): void
    {
        if (! $pedido->esEditable()) {
            throw ValidationException::withMessages([
                'estado' => "Solo se puede {$accion} un pedido antes de que empiece su preparación.",
            ]);
        }
    }

    /** Crea las líneas, calcula el precio de cada una (se guarda para conservar el histórico) y los totales. */
    private function guardarLineas(Pedido $pedido, array $lineas): void
    {
        $productos = Producto::whereIn('id', collect($lineas)->pluck('producto_id'))->get()->keyBy('id');
        $tamanos = Tamano::whereIn('id', collect($lineas)->pluck('tamano_id'))->get()->keyBy('id');
        $bases = Base::whereIn('id', collect($lineas)->pluck('base_id'))->get()->keyBy('id');
        $toppings = Topping::whereIn('id', collect($lineas)->pluck('toppings')->flatten()->filter())->get()->keyBy('id');

        $subtotal = 0.0;

        foreach ($lineas as $linea) {
            $elegidos = collect($linea['toppings'] ?? [])->unique()->map(fn ($id) => $toppings[$id]);
            $precio = $this->calcularPrecioUnitario(
                $productos[$linea['producto_id']],
                $tamanos[$linea['tamano_id']],
                $bases[$linea['base_id']],
                $elegidos,
            );

            $detalle = DetallePedido::create([
                'pedido_id' => $pedido->id,
                'producto_id' => $linea['producto_id'],
                'tamano_id' => $linea['tamano_id'],
                'base_id' => $linea['base_id'],
                'nivel_azucar_id' => $linea['nivel_azucar_id'],
                'cantidad' => $linea['cantidad'],
                'precio_unitario' => $precio,
            ]);

            foreach ($elegidos as $topping) {
                $detalle->toppings()->attach($topping->id, ['precio' => $topping->precio]);
            }

            $subtotal += $precio * (int) $linea['cantidad'];
        }

        $pedido->update([
            'subtotal' => round($subtotal, 2),
            'descuento' => 0,
            'total' => round($subtotal, 2),
        ]);
    }
}
