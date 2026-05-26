<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('permissions')->insertOrIgnore([
			[
				'permission'       => 'add_admin',
				'description'        => 'Ajouter un administrateur',
			],
			[
				'permission'       => 'del_admin',
				'description'        => 'Enlever le role d\'admin a un utilisateur',
			],
			[
				'permission'       => 'add_role',
				'description'        => 'Ajouter des role au systeme',
			],
            [
				'permission'       => 'del_role',
				'description'        => 'supprimer un role',
			],
			[
				'permission'       => 'add_permission',
				'description'        => 'Ajout ds permissions',
			],
            [
				'permission'       => 'del_permission',
				'description'        => 'suppression des permissions',
			],

            [
				'permission'       => 'suspend_user',
				'description'        => 'role conducteur',
			],
            [
				'permission'       => 'activate_user',
				'description'        => 'Activer un user',
			],

            [
				'permission'       => 'manage_user',
				'description'        => 'gerer les users',
			],
            [
				'permission'       => 'manage_vehicle',
				'description'        => 'Gerer les ehicules',
			],


            [
				'permission'       => 'manage_roles',
				'description'        => 'reserver un vehicules',
			],
            [
				'permission'       => 'manage_admin',
				'description'        => 'gerer les reservation',
			],
		]);
    }
}
