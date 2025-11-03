<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('wine_packs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wine_id')->constrained()->onDelete('cascade');
            $table->unsignedInteger('pack_size'); // 3, 6 ou autre
            $table->decimal('price_per_bottle', 8, 2);
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wine_packs');
    }
};
