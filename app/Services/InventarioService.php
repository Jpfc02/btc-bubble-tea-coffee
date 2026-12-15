<?php
namespace App\Services;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventarioService {
    // $cantidad con signo: positiva suma, negativa resta.
    public function mover(int $id, float $cantidad, string $tipo, ?string $motivo = null, ?string $caducidad = null): void {
        DB::transaction(function () use ($id, $cantidad, $tipo, $motivo, $caducidad) {
            $i = DB::table('insumos')->lockForUpdate()->find($id);
            $nueva = round($i->existencia + $cantidad, 2);
            if ($nueva < 0) throw ValidationException::withMessages(['cantidad' => "Existencia insuficiente de {$i->nombre}."]);
            DB::table('insumos')->where('id', $id)->update(['existencia' => $nueva, 'updated_at' => now()]);
            DB::table('movimientos_inventario')->insert(['insumo_id' => $id, 'tipo' => $tipo, 'cantidad' => $cantidad,
                'motivo' => $motivo, 'caducidad' => $caducidad, 'usuario_id' => auth()->id()]);
        });
    }
    // Para el módulo de pedidos: $signo -1 al confirmar, 1 al cancelar.
    public function aplicarPedido(int $pedidoId, int $signo = -1): void {
        DB::transaction(function () use ($pedidoId, $signo) {
            $usos = DB::table('detalle_pedido as d')->join('recetas_producto as r', 'r.producto_id', '=', 'd.producto_id')
                ->where('d.pedido_id', $pedidoId)->selectRaw('r.insumo_id, SUM(r.cantidad * d.cantidad) as q')
                ->groupBy('r.insumo_id')->get();
            foreach ($usos as $u) $this->mover($u->insumo_id, $signo * $u->q, $signo < 0 ? 'salida' : 'reversion', "Pedido $pedidoId");
        });
    }
}
