<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courriers', function (Blueprint $table) {
            $table->id();
            $table->string('direction', 10)->index(); // 'depart' | 'arrivee'
            $table->string('numero_courrier', 50);
            $table->string('numero_arrivee', 50)->nullable();
            $table->date('date_courrier')->index();
            $table->foreignId('type_courrier_id')->nullable()->constrained('type_courriers')->nullOnDelete();
            $table->foreignId('division_id')->nullable()->constrained('divisions')->nullOnDelete();
            $table->string('correspondant');
            $table->string('objet');
            $table->text('observation')->nullable();
            $table->string('fichier_path')->nullable();
            $table->string('fichier_nom_original')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['direction', 'numero_courrier']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courriers');
    }
};
