<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('insumos', function (Blueprint $t) {
            $t->id(); $t->string('nombre')->unique(); $t->string('unidad', 20);
            $t->decimal('existencia', 12, 2)->default(0);
            $t->decimal('stock_minimo', 12, 2)->default(0); $t->timestamps();
        });
        Schema::create('recetas_producto', function (Blueprint $t) {
            $t->id(); $t->foreignId('producto_id')->constrained('productos');
            $t->foreignId('insumo_id')->constrained('insumos'); $t->decimal('cantidad', 12, 2);
        });
        Schema::create('movimientos_inventario', function (Blueprint $t) {
            $t->id(); $t->foreignId('insumo_id')->constrained('insumos');
            $t->string('tipo', 20); $t->decimal('cantidad', 12, 2);
            $t->string('motivo')->nullable(); $t->date('caducidad')->nullable();
            $t->foreignId('usuario_id'); $t->timestamp('created_at')->useCurrent();
        });
        Schema::create('facturas', function (Blueprint $t) {
            $t->id(); $t->string('consecutivo', 20)->nullable()->unique();
            $t->foreignId('pedido_id')->constrained('pedidos');
            $t->string('metodo_pago', 10); $t->string('referencia')->nullable();
            $t->decimal('subtotal', 12, 2); $t->decimal('impuesto', 12, 2); $t->decimal('total', 12, 2);
            $t->decimal('recibido', 12, 2)->nullable(); $t->decimal('vuelto', 12, 2)->default(0);
            $t->string('motivo_anulacion')->nullable(); $t->foreignId('anulada_por')->nullable();
            $t->timestamp('anulada_at')->nullable(); $t->timestamps();
        });
        Schema::create('cierres_ventas', function (Blueprint $t) {
            $t->id(); $t->date('fecha')->unique(); $t->unsignedInteger('cantidad');
            $t->decimal('total', 12, 2); $t->foreignId('usuario_id'); $t->timestamps();
        });
    }
    public function down(): void {
        foreach (['cierres_ventas','facturas','movimientos_inventario','recetas_producto','insumos'] as $t) Schema::dropIfExists($t);
    }
};
