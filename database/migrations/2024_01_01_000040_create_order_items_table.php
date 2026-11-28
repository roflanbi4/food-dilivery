<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id('order_item_id');
            $table->foreignId('order_id')
                  ->constrained('orders', 'order_id')
                  ->cascadeOnDelete();
            $table->foreignId('dish_id')
                  ->constrained('dishes', 'dish_id')
                  ->restrictOnDelete();
            $table->integer('quantity');
            $table->decimal('price_at_order', 10, 2);
        });

        DB::statement('ALTER TABLE order_items ADD CONSTRAINT chk_order_items_qty CHECK (quantity > 0)');
        DB::statement('ALTER TABLE order_items ADD CONSTRAINT chk_order_items_price CHECK (price_at_order >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
