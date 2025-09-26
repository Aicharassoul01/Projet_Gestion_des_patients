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
        Schema::create('facturations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('patient_id');   // Lien avec le patient
            $table->decimal('montant', 10, 2);          // Montant de la facture
            $table->date('date_facture');               // Date de la facture
            $table->string('description')->nullable();  // Description facultative
            $table->string('statut', 50);               // Statut de la facture
            $table->timestamps();

            // Clé étrangère pour relier au patient (si table patients existe)
            $table->foreign('patient_id')->references('id')->on('patients')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facturations');
    }
};
