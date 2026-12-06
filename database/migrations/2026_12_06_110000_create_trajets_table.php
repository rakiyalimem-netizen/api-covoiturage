<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trajets', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ville_depart_id')->constrained('ville_departs')->cascadeOnDelete();
            $table->string('titre');
            $table->string('destination');
            $table->text('description')->nullable();
            $table->dateTime('date_depart');
            $table->unsignedInteger('places_disponibles');
            $table->decimal('prix_par_place', 8, 2);
            $table->boolean('est_actif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trajets');
    }
};
