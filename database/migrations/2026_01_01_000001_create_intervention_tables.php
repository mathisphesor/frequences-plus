<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('demandes', function (Blueprint $table) {
            $table->id();
            $table->string('nom_client');
            $table->date('date_demande');
        });
        Schema::create('prestations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('demande_id')->constrained('demandes')->cascadeOnDelete();
            $table->string('libelle');
            $table->decimal('prix', 9, 2);
        });
        Schema::create('competences', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('libelle');
        });
        Schema::create('competence_prestation', function (Blueprint $table) {
            $table->foreignId('competence_id')->constrained('competences');
            $table->foreignId('prestation_id')->constrained('prestations')->cascadeOnDelete();
            $table->primary(['competence_id', 'prestation_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('competence_prestation');
        Schema::dropIfExists('competences');
        Schema::dropIfExists('prestations');
        Schema::dropIfExists('demandes');
    }
};
