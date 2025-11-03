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
            $table->decimal('alcohol_volume', 4, 1)->nullable(); // 14.5%
            $table->string('aging')->nullable(); // 9 mois en barrique
            $table->string('viticulture')->nullable();
            $table->string('drinkable_until')->nullable(); // Jusqu'en 2028
            $table->string('grape_varieties')->nullable(); // 100% Tinta de Toro
            $table->text('pairings')->nullable(); // Accompagnements recommandés
            $table->string('serving_temp')->nullable(); // Chambré 15-17°C
            $table->string('color')->nullable(); // Rouge, blanc, rosé
            $table->string('year')->nullable(); // Millésime
            $table->decimal('price', 8, 2)->nullable(); // Prix par défaut si besoin
            $table->string('image')->nullable(); // Nom ou chemin de l'image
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
