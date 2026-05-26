<?php

namespace Database\Seeders;

use App\Http\Controllers\Offre;
use App\Models\Categorie;
use App\Models\Competence;
use App\Models\Localite;
use App\Models\OffreEmploi;
use Illuminate\Support\Facades\DB;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
             UserSeeder::class,
             RoleSeeder::class,
             PermissionSeeder::class,
             PermissionUserSeeder::class,
             RoleUserSeeder::class,
             RolePermissionSeeder::class,
             RegionSeeder::class,
             LocaliteSeeder::class,
            CategorieSeeder::class,
            SousCategorieSeeder::class,
             CompetenceSeeder::class,
        ]);
       }
}
