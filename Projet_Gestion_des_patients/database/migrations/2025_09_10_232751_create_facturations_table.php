<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facturations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('patient_id');
            $table->decimal('montant', 10, 2);
            $table->date('date_facture');
            $table->string('description')->nullable();
            $table->string('statut', 50)->default('en_attente');
            $table->timestamps();

            // Clé étrangère vers la table patients
            $table->foreign('patient_id')->references('id')->on('patients')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facturations');
    }
};
