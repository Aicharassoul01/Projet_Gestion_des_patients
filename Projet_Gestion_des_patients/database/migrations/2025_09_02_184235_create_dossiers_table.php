<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    if (!Schema::hasTable('dossiers')) {
        Schema::create('dossiers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->string('diagnostic');
            $table->text('traitement')->nullable();
            $table->text('notes')->nullable();
            $table->date('date_ouverture');
            $table->timestamps();
        });
    }
}
public function down(): void
    {
        Schema::dropIfExists('patients');
        $table->foreign('patient_id')->references('id')->on('patients')->onDelete('cascade');

    }
};
