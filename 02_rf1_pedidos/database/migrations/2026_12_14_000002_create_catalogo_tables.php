<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Catálogo de venta (DN01, módulo Catálogo). Los montos usan DECIMAL(10,2): nunca punto flotante.
 * `insumo_id` de bases y toppings queda sin llave foránea hasta que el módulo de inventario
 * (RF2) cree la tabla `insumos`; entonces se agrega con una migración nueva.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categorias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
        });

        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('categoria_id')->constrained('categorias')->restrictOnDelete();
            $table->string('codigo_barras', 50)->nullable()->unique();
            $table->string('nombre', 100);
            $table->decimal('precio_base', 10, 2);
            $table->boolean('activo')->default(true);
        });

        Schema::create('tamanos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50);
            $table->decimal('recargo', 10, 2)->default(0);
            $table->boolean('activo')->default(true);
        });

        Schema::create('bases', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('insumo_id')->nullable();
            $table->string('nombre', 100);
            $table->decimal('recargo', 10, 2)->default(0);
            $table->boolean('activo')->default(true);
        });

        Schema::create('toppings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('insumo_id')->nullable();
            $table->string('nombre', 100);
            $table->decimal('precio', 10, 2)->default(0);
            $table->boolean('activo')->default(true);
        });

        Schema::create('niveles_azucar', function (Blueprint $table) {
            $table->id();
            $table->string('descripcion', 50);
            $table->unsignedTinyInteger('porcentaje');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('niveles_azucar');
        Schema::dropIfExists('toppings');
        Schema::dropIfExists('bases');
        Schema::dropIfExists('tamanos');
        Schema::dropIfExists('productos');
        Schema::dropIfExists('categorias');
    }
};
