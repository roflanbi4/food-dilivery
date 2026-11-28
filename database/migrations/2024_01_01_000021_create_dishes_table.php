<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dishes', function (Blueprint $table) {
            $table->id('dish_id');
            $table->foreignId('category_id')
                  ->constrained('categories', 'category_id')
                  ->restrictOnDelete();
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->integer('weight_g');
            $table->string('image_url', 255)->nullable();
            $table->boolean('is_available')->default(true);
        });

        DB::statement('ALTER TABLE dishes ADD CONSTRAINT chk_dishes_price CHECK (price >= 0)');
        DB::statement('ALTER TABLE dishes ADD CONSTRAINT chk_dishes_weight CHECK (weight_g > 0)');
    }

    public function down(): void
    {
        Schema::dropIfExists('dishes');
    }
};
