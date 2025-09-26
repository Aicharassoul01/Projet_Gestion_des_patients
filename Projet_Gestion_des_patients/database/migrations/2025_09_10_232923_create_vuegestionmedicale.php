<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared("
            CREATE OR REPLACE VIEW vuegestionmedicale AS
            SELECT 
                d.id AS dossier_id,
                d.patient_id,
                p.nom AS patient_nom,
                d.diagnostic,
                d.traitement,
                f.montant,
                f.date_facture
            FROM dossiers d
            JOIN patients p ON d.patient_id = p.id
            LEFT JOIN facturations f ON d.patient_id = f.patient_id
        ");
    }

    public function down(): void
    {
        DB::unprepared("DROP VIEW IF EXISTS vuegestionmedicale");
    }
};
