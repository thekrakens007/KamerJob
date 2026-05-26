<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use App\Models\Categorie;

class CategorieSeeder extends Seeder
{
	/**
	 * Run the database seeds.
	 *
	 * @return void
	 */
	public function run()
	{

		$categories = [

			['nom' => 'Administration et secrétariat', 'description' => 'Postes liés à la gestion administrative, à l\'organisation des tâches de bureau et à l\'assistance aux équipes.', 'image' => '/assets/img/images/assistante-de-direction.jpg',],
            ['nom' => 'Vente et commerce', 'description' => 'Emplois axés sur la vente de produits ou services, le développement des relations clients et l\'atteinte des objectifs commerciaux.', 'image' => '/assets/img/images/supermarche.jpg',],
            ['nom' => 'Informatique et nouvelles technologies', 'description' => 'Offres d\'emploi dans les domaines de l\'informatique, du développement de logiciels, de la gestion des réseaux et de la cybersécurité.','image' => '/assets/img/images/gettyimages-808157766.jpg',],
            ['nom' => 'Finance et comptabilité', 'description' => 'Postes liés à la gestion financière, à l\'analyse des données financières, à la comptabilité et au contrôle de gestion.','image' 			 => '/assets/img/images/financejpg',],
            ['nom' => 'Ressources humaines', 'description' => 'Emplois concernant la gestion des ressources humaines, le recrutement, la formation, la gestion des performances et les relations sociales.','image' => '/assets/img/images/resource.avif',],
            ['nom' => 'Ingénierie et technique', 'description' => 'Offres d\'emploi pour les ingénieurs et les professionnels techniques dans les domaines tels que la construction, l\'électricité, la mécanique, etc.','image' => '/assets/img/images/istockphoto-523542509-612x612.jpg',],
            ['nom' => 'Santé et soins', 'description' => 'Emplois dans le secteur de la santé, y compris les médecins, les infirmières, les pharmaciens et les professionnels de la santé.','image' => '/assets/img/images/images (2).jpeg',],
            ['nom' => 'Éducation et formation', 'description' => 'Postes liés à l\'enseignement, à la formation, à la conception de programmes pédagogiques et au soutien scolaire.','image' => '/assets/img/images/Sans titre 3_1.jpg',],
            ['nom' => 'Marketing et communication', 'description' => 'Emplois axés sur la promotion de produits, la gestion des campagnes publicitaires, les relations publiques et la communication d\'entreprise.','image' => '/assets/img/images/marketing.avif',],
            ['nom' => 'Transport et logistique', 'description' => 'Offres d\'emploi liées à la logistique, à la gestion de la chaîne d\'approvisionnement, au transport de marchandises et à la coordination des opérations de transport.','image' => '/assets/img/images/transport.avif',],
			['nom' => 'Agriculture', 'description' => 'Explorez les opportunités dans le domaine de l\'agriculture et découvrez des postes dans la production végétale, l\'élevage, l\'agroalimentaire, l\'agroécologie et bien d\'autres domaines passionnants de l\'agriculture.','image' => '/assets/img/images/agriculture.jpg',],
			['nom' => 'Construction','description' => 'Découvrez les opportunités professionnelles dans le domaine de la construction et explorez les spécialités telles que la construction résidentielle, commerciale, industrielle, les travaux publics, la rénovation et bien plus encore','image' => '/assets/img/images/construction.jpg',],
		];

		foreach ($categories as $categorie) {
			Categorie::create($categorie);
		}
		
	}
}

