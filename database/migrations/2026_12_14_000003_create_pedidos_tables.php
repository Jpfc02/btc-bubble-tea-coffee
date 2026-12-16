<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Pedidos (DN01, módulo Pedidos). Llaves foráneas con ON DELETE RESTRICT: no se borran pedidos.
 * `cliente_id` queda sin llave foránea hasta que el módulo de clientes (RF3) cree la tabla `clientes`.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estados_pedido', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50);
        });

        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cliente_id')->nullable(); // cliente invitado si va vacío
            $table->foreignId('usuario_id')->constrained('usuarios')->restrictOnDelete();
            $table->foreignId('estado_pedido_id')->constrained('estados_pedido')->restrictOnDelete();
            $table->unsignedInteger('numero_orden')->unique();
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('descuento', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);
            $table->timestamps();

            $table->index(['estado_pedido_id', 'created_at']);
        });

        Schema::create('detalle_pedido', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pedido_id')->constrained('pedidos')->restrictOnDelete();
            $table->foreignId('producto_id')->constrained('productos')->restrictOnDelete();
            $table->foreignId('tamano_id')->constrained('tamanos')->restrictOnDelete();
            $table->foreignId('base_id')->constrained('bases')->restrictOnDelete();
            $table->foreignId('nivel_azucar_id')->constrained('niveles_azucar')->restrictOnDelete();
            $table->unsignedSmallInteger('cantidad');
            $table->decimal('precio_unitario', 10, 2); // se guarda para conservar el histórico
        });

        Schema::create('detalle_pedido_topping', function (Blueprint $table) {
            $table->foreignId('detalle_pedido_id')->constrained('detalle_pedido')->restrictOnDelete();
            $table->foreignId('topping_id')->constrained('toppings')->restrictOnDelete();
            $table->decimal('precio', 10, 2);

            $table->primary(['detalle_pedido_id', 'topping_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalle_pedido_topping');
        Schema::dropIfExists('detalle_pedido');
        Schema::dropIfExists('pedidos');
        Schema::dropIfExists('estados_pedido');
    }
};
