<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Exemple : Trigger pour mettre à jour "updated_at" automatiquement
        DB::unprepared("
            CREATE TRIGGER update_timestamp
            BEFORE UPDATE ON patients
            FOR EACH ROW
            SET NEW.updated_at = NOW();
        ");
    }

    public function down(): void
    {
        // Supprimer le trigger si on rollback
        DB::unprepared("DROP TRIGGER IF EXISTS update_timestamp;");
    }
};
