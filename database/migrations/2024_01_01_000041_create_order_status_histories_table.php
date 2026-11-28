<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_status_history', function (Blueprint $table) {
            $table->id('history_id');
            $table->foreignId('order_id')
                  ->constrained('orders', 'order_id')
                  ->cascadeOnDelete();
            $table->foreignId('status_id')
                  ->constrained('order_statuses', 'status_id')
                  ->restrictOnDelete();
            $table->timestamp('changed_at')->useCurrent();
            $table->foreignId('changed_by')
                  ->constrained('users', 'user_id')
                  ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_status_history');
    }
};
