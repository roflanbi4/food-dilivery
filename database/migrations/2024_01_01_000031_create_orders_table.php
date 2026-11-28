<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id('order_id');
            $table->foreignId('user_id')
                  ->constrained('users', 'user_id')
                  ->restrictOnDelete();
            $table->foreignId('address_id')
                  ->constrained('addresses', 'address_id')
                  ->restrictOnDelete();
            $table->foreignId('courier_id')
                  ->nullable()
                  ->constrained('users', 'user_id')
                  ->nullOnDelete();
            $table->foreignId('status_id')
                  ->constrained('order_statuses', 'status_id')
                  ->restrictOnDelete();
            $table->timestamp('created_at')->useCurrent();
            $table->decimal('delivery_price', 10, 2)->default(0);
            $table->string('payment_method', 30);
            $table->text('comment')->nullable();
        });

        DB::statement('ALTER TABLE orders ADD CONSTRAINT chk_orders_delivery_price CHECK (delivery_price >= 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
