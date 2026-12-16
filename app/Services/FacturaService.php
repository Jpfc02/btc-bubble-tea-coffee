<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class FacturaService
{
    public function facturar(int $pedidoId, array $pago): int
    {
        return DB::transaction(function () use ($pedidoId, $pago) {
            $fallo = fn ($m) => throw ValidationException::withMessages(['pago' => $m]);

            abort_unless(DB::table('pedidos')->lockForUpdate()->find($pedidoId), 404);

            // Corregido: la tabla pedidos usa estado_pedido_id (no estado_id)
            if (DB::table('pedidos as p')->join('estados_pedido as e', 'e.id', '=', 'p.estado_pedido_id')
                ->where('p.id', $pedidoId)->where('e.nombre', 'cancelado')->exists()) {
                $fallo('El pedido está cancelado.');
            }

            if (DB::table('facturas')->where('pedido_id', $pedidoId)->whereNull('anulada_at')->exists()) {
                $fallo('El pedido ya fue facturado.');
            }

            $total = round(DB::table('detalle_pedido')->where('pedido_id', $pedidoId)->sum(DB::raw('cantidad * precio_unitario')), 2);
            if ($total <= 0) {
                $fallo('El pedido no tiene productos.');
            }

            $efectivo = $pago['metodo_pago'] === 'efectivo';
            $recibido = $efectivo ? (float) ($pago['recibido'] ?? 0) : null;
            if ($efectivo && $recibido < $total) {
                $fallo('Faltan ₡' . number_format($total - $recibido, 2));
            }

            $subtotal = round($total / 1.13, 2); // supuesto: precios con IVA 13 % incluido
            $id = DB::table('facturas')->insertGetId([
                'pedido_id' => $pedidoId,
                'metodo_pago' => $pago['metodo_pago'],
                'referencia' => $pago['referencia'] ?? null,
                'subtotal' => $subtotal,
                'impuesto' => $total - $subtotal,
                'total' => $total,
                'recibido' => $recibido,
                'vuelto' => $efectivo ? $recibido - $total : 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('facturas')->where('id', $id)->update(['consecutivo' => sprintf('F-%08d', $id)]);

            return $id;
        });
    }
}