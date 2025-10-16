<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->id();                        // PK
            $table->string('producto');
            $table->unsignedInteger('cantidad');
            $table->decimal('total', 10, 2);     // $ total del pedido
            $table->foreignId('id_usuario')      // FK -> usuarios.id
                  ->constrained('usuarios')
                  ->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('pedidos');
    }
};
