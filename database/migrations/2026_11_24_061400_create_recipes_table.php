<?php

use App\Enums\RecipeDifficult;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('description');
            $table->integer('cooking_time');
            $table->enum('difficulty', RecipeDifficult::cases());
            $table->decimal('price')->nullable();
            $table->unsignedBigInteger('category_id');
            $table->timestamps();

            $table->softDeletes();
            $table->foreign('category_id', 'recipe_category_fk')->on('categories')->references('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recipes');
    }
};
