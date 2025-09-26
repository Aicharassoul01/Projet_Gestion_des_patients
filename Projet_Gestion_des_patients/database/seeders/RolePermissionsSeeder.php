<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Création des rôles
        $medecin = Role::create(['name' => 'medecin']);
        $secretaire = Role::create(['name' => 'secretaire']);
        $comptable = Role::create(['name' => 'comptable']);

        // Création des permissions
        $permissions = [
            'voir patients', 'gérer patients',
            'voir rendez-vous', 'gérer rendez-vous',
            'voir ordonnances', 'gérer ordonnances',
            'voir dossiers', 'gérer dossiers',
            'voir factures', 'gérer factures'
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Attribution des permissions selon le rôle
        $medecin->givePermissionTo(['voir patients','voir rendez-vous','voir ordonnances','gérer ordonnances','voir dossiers','gérer dossiers']);
        $secretaire->givePermissionTo(['gérer patients','gérer rendez-vous','voir ordonnances']);
        $comptable->givePermissionTo(['voir patients','gérer factures']);
    }
    
}
