
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            $table->foreignId('pedido_id')
                ->nullable()
                ->unique()
                ->constrained('pedidos')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            $table->dropForeign(['pedido_id']);
            $table->dropUnique('ventas_pedido_id_unique');
            $table->dropColumn('pedido_id');
        });
    }
};
