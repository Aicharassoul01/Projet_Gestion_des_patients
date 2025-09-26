<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder

{
    
    use Illuminate\Support\Facades\DB;

public function run()
{
    DB::table('roles')->insert([
        ['name' => 'medecin'],
        ['name' => 'secretaire'],
        ['name' => 'comptable'],
    ]);
}

    
}
