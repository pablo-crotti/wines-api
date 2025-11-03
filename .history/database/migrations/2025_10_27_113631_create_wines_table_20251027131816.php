<?php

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
        Schema::create('wines', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('country')->nullable();
            $table->string('producer')->nullable();
            $table->decimal('alcohol_volume', 4, 1)->nullable();
            $table->string('aging')->nullable();
            $table->string('viticulture')->nullable();
            $table->string('drinkable_until')->nullable();
            $table->string('grape_varieties')->nullable();
            $table->string('grape_varieties')->nullable();


            $table->text('pairings')->nullable();
            $table->string('serving_temp')->nullable();
            $table->string('color')->nullable();
            $table->string('year')->nullable();
            $table->decimal('price', 8, 2)->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wines');
    }
};
