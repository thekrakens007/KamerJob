<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SousCategorieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        DB::table('sous_categories')->insertOrIgnore([

			[
				'nom'                => 'Gestion administrative ',
				'description'        => 'gestion des employers',
                'categorie_id'   => 1
			],
			[
				'nom'                => 'Bureautique',
				'description'        => 'travail sur poste',
                'categorie_id'   => 1
			],
            [
				'nom'                => 'Secrétariat exécutif',
				'description'        => 'secretariat exclusif',
                'categorie_id'   => 1
			],
            [
				'nom'                => 'Gestion des opérations',
				'description'        => 'Gestion des opérations',
                'categorie_id'   => 1
			],
			[
				'nom'                => 'Représentant commercial',
				'description'        => 'Représentant commercial',
                'categorie_id'   => 2
			],
            [
				'nom'                => 'Responsable des ventes ',
				'description'        => 'Responsable des ventes ',
                'categorie_id'   => 2
			],
    
			[
				'nom'                => 'Ventes techniques',
				'description'        => 'Ventes techniques',
                'categorie_id'   => 2
			],
            [
				'nom'                => 'Développeur de logiciels ',
				'description'        => 'Developpement',
                'categorie_id'   => 3
			],
			[
				'nom'                => 'Ingénieur DevOps ',
				'description'        => 'Ingénieur DevOps',
                'categorie_id'   => 3
			],
			[
				'nom'                => 'Spécialiste en sécurité informatique ',
				'description'        => 'Spécialiste en sécurité informatique',
                'categorie_id'   => 3
			],
			[
				'nom'                => 'Analyste de données',
				'description'        => 'Analyste de données',
                'categorie_id'   => 3
			],
			[
				'nom'                => 'Contrôleur financier',
				'description'        => 'Contrôleur financier',
                'categorie_id'   => 4
			],
			[
				'nom'                => 'Analyste de crédit ',
				'description'        => 'Analyste financier ',
                'categorie_id'   => 4
			],
			[
				'nom'                => 'Spécialiste des impôts',
				'description'        => 'Spécialiste des impôts',
                'categorie_id'   => 4
			],
			[
				'nom'                => 'Responsable du recrutement',
				'description'        => 'Responsable du recrutement',
                'categorie_id'   => 5
			],
			[
				'nom'                => 'Généraliste en ressources humaines',
				'description'        => 'SGénéraliste en ressources humaines',
                'categorie_id'   => 5
			],
			[
				'nom'                => 'Ingénieur en génie civil ',
				'description'        => 'Ingénieur en génie civil ',
                'categorie_id'   => 6
			],
			[
				'nom'                => 'Ingénieur en génie mécanique ',
				'description'        => 'Ingénieur en génie mécanique',
                'categorie_id'   => 6
			],
			[
				'nom'                => 'Infirmier(ère)',
				'description'        => 'Infirmier(ère)',
                'categorie_id'   => 7
			],
			[
				'nom'                => 'Technicien(ne) de laboratoire médical ',
				'description'        => 'Technicien(ne) de laboratoire médical ',
                'categorie_id'   => 7
			],
			[
				'nom'                => 'Thérapeute physique ',
				'description'        => 'Thérapeute physique ',
                'categorie_id'   => 7
			],
			[
				'nom'                => 'Enseignant(e)',
				'description'        => 'Enseignant(e) ',
                'categorie_id'   => 8
			],
			[
				'nom'                => 'Formateur(trice) ',
				'description'        => 'Formateur(trice) ',
                'categorie_id'   => 8
			],
			[
				'nom'                => 'Chargé de la communication interne',
				'description'        => 'Chargé de la communication interne',
                'categorie_id'   => 9
			],
			[
				'nom'                => 'Responsable marketing',
				'description'        => 'Responsable marketing',
                'categorie_id'   => 9
			],
		
			[
				'nom'                => 'Coordinateur(trice) des transports ',
				'description'        => 'Coordinateur(trice) des transports ',
                'categorie_id'   => 10
			],
			[
				'nom'                => 'Responsable logistique ',
				'description'        => 'Responsable logistique',
                'categorie_id'   => 10
			],
			[
				'nom'                => 'Chauffeur',
				'description'        => 'Chauffeur',
                'categorie_id'   => 10
			],
			[
				'nom'                => 'Agriculteur',
				'description'        => 'agriculteur',
                'categorie_id'   => 11
			],
			[
				'nom'                => 'Technicien agricole',
				'description'        => 'Technicien agricole',
                'categorie_id'   => 11
			],
			[
				'nom'                => 'Éleveur',
				'description'        => 'Éleveur',
                'categorie_id'   => 11
			],
			[
				'nom'                => 'Chef de chantier',
				'description'        => 'Chef de chantier',
                'categorie_id'   => 12
			],
			[
				'nom'                => 'Ingénieur en génie civil ',
				'description'        => 'Ingénieur en génie civil ',
                'categorie_id'   => 12
			],
			[
				'nom'                => 'Chef d\'équipe de construction',
				'description'        => 'Chef d\'équipe de construction ',
                'categorie_id'   => 12
			],


		]);
    }
}
