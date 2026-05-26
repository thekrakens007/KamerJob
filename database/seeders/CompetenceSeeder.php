<?php

namespace Database\Seeders;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use App\Models\Competence;

class CompetenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $competences = [
			[
                'nom' => 'Gestion des dossiers administratifs',
                'description' => 'Capacité à organiser, classer et gérer les dossiers administratifs de manière efficace.',
                'souscategorie_id' => 1,
            ],
            [
                'nom' => 'Gestion du courrier',
                'description' => 'Compétence dans la réception, la distribution et l\'organisation du courrier entrant et sortant.',
                'souscategorie_id' => 1,
            ],
            [
                'nom' => 'Gestion des agendas',
                'description' => 'Capacité à planifier et organiser les rendez-vous, les réunions et les événements dans un agenda.',
                'souscategorie_id' => 1,
            ],
            [
                'nom' => 'Traitement des demandes des clients',
                'description' => 'Compétence à répondre aux demandes des clients de manière professionnelle et efficace.',
                'souscategorie_id' => 1,
            ],
            [
                'nom' => 'Gestion des fournitures de bureau',
                'description' => 'Capacité à gérer les stocks, à commander et à distribuer les fournitures de bureau nécessaires.',
                'souscategorie_id' => 1,
            ],
			[
                'nom' => 'Maîtrise de Microsoft Office (Word, Excel, PowerPoint)',
                'description' => 'Compétence dans l\'utilisation avancée des logiciels Microsoft Office pour la création de documents, les calculs et les présentations.',
                'souscategorie_id' => 2,
            ],
            [
                'nom' => 'Gestion des e-mails et de la correspondance électronique',
                'description' => 'Capacité à gérer les e-mails, à organiser la correspondance électronique et à communiquer de manière professionnelle.',
                'souscategorie_id' => 2,
            ],
            [
                'nom' => 'Saisie rapide et précise',
                'description' => 'Compétence en saisie rapide et précise des données pour une productivité accrue.',
                'souscategorie_id' => 2,
            ],
            [
                'nom' => 'Création de tableaux et de graphiques',
                'description' => 'Capacité à créer des tableaux et des graphiques attrayants pour représenter des données de manière claire et concise.',
                'souscategorie_id' => 2,
            ],
            [
                'nom' => 'Gestion de fichiers et dossiers',
                'description' => 'Compétence dans l\'organisation, le classement et la gestion des fichiers et dossiers numériques.',
                'souscategorie_id' => 2,
            ],
			[
                'nom' => 'Gestion des agendas et planification des réunions',
                'description' => 'Compétence à gérer les agendas, à organiser les réunions et à coordonner les horaires.',
                'souscategorie_id' => 3,
            ],
            [
                'nom' => 'Rédaction de correspondance professionnelle',
                'description' => 'Capacité à rédiger des courriers, des e-mails et des documents professionnels avec précision et clarté.',
                'souscategorie_id' => 3,
            ],
            [
                'nom' => 'Gestion des appels téléphoniques',
                'description' => 'Compétence à répondre aux appels téléphoniques de manière professionnelle, à filtrer les appels et à prendre des messages.',
                'souscategorie_id' => 3,
            ],
            [
                'nom' => 'Organisation des voyages d\'affaires',
                'description' => 'Capacité à organiser les déplacements professionnels, y compris la réservation des vols, des hôtels et la gestion des formalités administratives.',
                'souscategorie_id' => 3,
            ],
            [
                'nom' => 'Confidentialité et gestion des informations sensibles',
                'description' => 'Compétence à traiter les informations confidentielles de manière sécurisée et à respecter la confidentialité des données.',
                'souscategorie_id' => 3,
            ],
			[
                'nom' => 'Gestion des processus opérationnels',
                'description' => 'Capacité à analyser, optimiser et gérer les processus opérationnels pour améliorer l\'efficacité et la productivité.',
                'souscategorie_id' => 4,
            ],
            [
                'nom' => 'Gestion des stocks et des approvisionnements',
                'description' => 'Compétence à gérer les stocks, à effectuer des prévisions, à passer des commandes et à optimiser les niveaux d\'inventaire.',
                'souscategorie_id' => 4,
            ],
            [
                'nom' => 'Gestion de la qualité',
                'description' => 'Capacité à mettre en place des normes de qualité, à surveiller les performances, à effectuer des audits et à assurer l\'amélioration continue.',
                'souscategorie_id' => 4,
            ],
            [
                'nom' => 'Gestion des ressources humaines',
                'description' => 'Compétence à coordonner les ressources humaines, à gérer les horaires, à superviser les équipes et à résoudre les problèmes de personnel.',
                'souscategorie_id' => 4,
            ],
            [
                'nom' => 'Gestion des fournisseurs et des partenaires',
                'description' => 'Capacité à établir et à maintenir des relations avec les fournisseurs et les partenaires, à négocier des contrats et à évaluer les performances.',
                'souscategorie_id' => 4,
            ],
			[
                'nom' => 'Prospection commerciale',
                'description' => 'Capacité à identifier et à cibler de nouveaux clients potentiels, à établir des contacts et à développer un réseau professionnel.',
                'souscategorie_id' => 5,
            ],
            [
                'nom' => 'Négociation et vente',
                'description' => 'Compétence en techniques de négociation et de vente pour convaincre les clients, conclure des contrats et atteindre les objectifs de vente.',
                'souscategorie_id' => 5,
            ],
            [
                'nom' => 'Service client et fidélisation',
                'description' => 'Capacité à offrir un service client de qualité, à entretenir des relations avec les clients existants et à favoriser leur fidélité.',
                'souscategorie_id' => 5,
            ],
			[
                'nom' => 'Développement des affaires',
                'description' => 'Développement stratégique et croissance des revenus de l\'entreprise.',
                'souscategorie_id' => 6,
            ],
            [
                'nom' => 'Gestion des équipes de vente',
                'description' => 'Gestion et encadrement des équipes de vente pour atteindre les objectifs.',
                'souscategorie_id' => 6,
            ],
            [
                'nom' => 'Négociation et closing',
                'description' => 'Compétence en négociation et en conclusion des ventes.',
                'souscategorie_id' => 6,
            ],
            [
                'nom' => 'Stratégie de tarification',
                'description' => 'Définition et mise en œuvre de stratégies tarifaires compétitives.',
                'souscategorie_id' => 6,
            ],
            [
                'nom' => 'Gestion de comptes clés',
                'description' => 'Gestion et développement de relations avec les clients clés.',
                'souscategorie_id' => 6,
            ],
            [
                'nom' => 'Analyse de marché',
                'description' => 'Analyse des tendances du marché pour identifier des opportunités de vente.',
                'souscategorie_id' => 6,
            ],
            [
                'nom' => 'Présentation et persuasion',
                'description' => 'Compétence en présentation et en persuasion pour influencer les clients.',
                'souscategorie_id' => 6,
            ],
            [
                'nom' => 'Gestion des prévisions de ventes',
                'description' => 'Élaboration et suivi des prévisions de ventes de l\'entreprise.',
                'souscategorie_id' => 6,
            ],
			[
                'nom' => 'Connaissance approfondie des produits techniques',
                'description' => 'Expertise dans la compréhension et la démonstration des produits techniques.',
                'souscategorie_id' => 7,
            ],
            [
                'nom' => 'Identification des besoins des clients',
                'description' => 'Capacité à analyser les besoins des clients et à proposer des solutions adaptées.',
                'souscategorie_id' => 7,
            ],
            [
                'nom' => 'Négociation commerciale technique',
                'description' => 'Compétence en négociation de contrats techniques et en conclusion des ventes.',
                'souscategorie_id' => 7,
            ],
			[
                'nom' => 'Maîtrise des langages de programmation',
                'description' => 'Compétence en programmation avec des langages tels que Java, Python, C#, etc.',
                'souscategorie_id' => 8,
            ],
            [
                'nom' => 'Conception et développement de bases de données',
                'description' => 'Capacité à concevoir et à développer des bases de données relationnelles ou non relationnelles.',
                'souscategorie_id' => 8,
            ],
            [
                'nom' => 'Résolution de problèmes techniques',
                'description' => 'Compétence en analyse et résolution de problèmes techniques liés au développement logiciel.',
                'souscategorie_id' => 8,
            ],
			[
                'nom' => 'Automatisation des déploiements',
                'description' => 'Compétence en automatisation des déploiements de logiciels à l\'aide d\'outils tels que Docker, Kubernetes, etc.',
                'souscategorie_id' => 9,
            ],
            [
                'nom' => 'Gestion des infrastructures cloud',
                'description' => 'Capacité à gérer et à provisionner des infrastructures cloud avec des outils tels que AWS, Azure, Google Cloud, etc.',
                'souscategorie_id' => 9,
            ],
            [
                'nom' => 'Configuration et gestion des outils de CI/CD',
                'description' => 'Compétence en configuration et gestion des outils de CI/CD tels que Jenkins, GitLab CI/CD, etc.',
                'souscategorie_id' => 9,
            ],
			[
                'nom' => 'Gestion des vulnérabilités',
                'description' => 'Compétence en identification, évaluation et gestion des vulnérabilités de sécurité informatique.',
                'souscategorie_id' => 10,
            ],
            [
                'nom' => 'Mise en place de mesures de sécurité',
                'description' => 'Capacité à mettre en place des mesures de sécurité telles que pare-feu, systèmes de détection d\'intrusion, etc.',
                'souscategorie_id' => 10,
            ],
            [
                'nom' => 'Analyse des incidents de sécurité',
                'description' => 'Compétence en analyse et résolution des incidents de sécurité informatique.',
                'souscategorie_id' => 10,
            ],
			[
                'nom' => 'Extraction et transformation de données',
                'description' => 'Capacité à extraire, nettoyer et transformer les données provenant de différentes sources.',
                'souscategorie_id' => 11,
            ],
            [
                'nom' => 'Analyse statistique',
                'description' => 'Compétence en analyse statistique des données pour identifier des tendances, des modèles et des insights.',
                'souscategorie_id' => 11,
            ],
            [
                'nom' => 'Visualisation des données',
                'description' => 'Capacité à créer des visualisations graphiques attrayantes pour représenter les données de manière claire et compréhensible.',
                'souscategorie_id' => 11,
            ],
			[
                'nom' => 'Analyse financière',
                'description' => 'Compétence en analyse des états financiers et évaluation des performances financières.',
                'souscategorie_id' => 12,
            ],
            [
                'nom' => 'Prévisions budgétaires',
                'description' => 'Capacité à élaborer et à gérer les prévisions budgétaires de l\'entreprise.',
                'souscategorie_id' => 12,
            ],
            [
                'nom' => 'Contrôle des coûts',
                'description' => 'Compétence en contrôle des coûts et optimisation des dépenses de l\'entreprise.',
                'souscategorie_id' => 12,
            ],
			[
                'nom' => 'Évaluation des risques de crédit',
                'description' => 'Capacité à évaluer les risques liés aux demandes de crédit des clients.',
                'souscategorie_id' => 13,
            ],
            [
                'nom' => 'Analyse des états financiers',
                'description' => 'Compétence en analyse des états financiers pour évaluer la solvabilité des emprunteurs.',
                'souscategorie_id' => 13,
            ],
            [
                'nom' => 'Élaboration de rapports d\'analyse',
                'description' => 'Capacité à préparer des rapports détaillés sur l\'analyse de crédit et les recommandations.',
                'souscategorie_id' => 13,
            ],
			[
                'nom' => 'Connaissance approfondie de la législation fiscale',
                'description' => 'Expertise dans la compréhension et l\'application des lois fiscales en vigueur.',
                'souscategorie_id' => 14,
            ],
            [
                'nom' => 'Préparation et soumission des déclarations fiscales',
                'description' => 'Capacité à préparer avec précision les déclarations fiscales et à les soumettre dans les délais impartis.',
                'souscategorie_id' => 14,
            ],
            [
                'nom' => 'Optimisation fiscale',
                'description' => 'Compétence en optimisation fiscale pour réduire légalement la charge fiscale.',
                'souscategorie_id' => 14,
            ],
			[
                'nom' => 'Planification du recrutement',
                'description' => 'Capacité à planifier et à coordonner les processus de recrutement.',
                'souscategorie_id' => 15,
            ],
            [
                'nom' => 'Sourcing et recherche de talents',
                'description' => 'Compétence en sourcing actif et passif pour trouver des candidats qualifiés.',
                'souscategorie_id' => 15,
            ],
            [
                'nom' => 'Évaluation des candidats',
                'description' => 'Capacité à évaluer les compétences et l\'adéquation culturelle des candidats.',
                'souscategorie_id' => 15,
            ],
			[
                'nom' => 'Recrutement et sélection',
                'description' => 'Capacité à mener des processus de recrutement et de sélection de personnel.',
                'souscategorie_id' => 16,
            ],
            [
                'nom' => 'Gestion des performances',
                'description' => 'Compétence en évaluation des performances et en gestion du développement professionnel.',
                'souscategorie_id' => 16,
            ],
            [
                'nom' => 'Gestion du personnel',
                'description' => 'Capacité à gérer les dossiers du personnel, les contrats, les congés, etc.',
                'souscategorie_id' => 16,
            ],
			[
                'nom' => 'Conception et planification de projets',
                'description' => 'Compétence en conception, planification et gestion de projets de génie civil.',
                'souscategorie_id' => 17,
            ],
            [
                'nom' => 'Calculs de structures',
                'description' => 'Capacité à effectuer des calculs structuraux pour assurer la stabilité des constructions.',
                'souscategorie_id' => 17,
            ],
            [
                'nom' => 'Gestion des ressources et des coûts',
                'description' => 'Compétence en gestion efficace des ressources et des coûts des projets de génie civil.',
                'souscategorie_id' => 17,
            ],
			[
                'nom' => 'Conception et calcul des structures',
                'description' => 'Capacité à concevoir et à calculer des structures solides et résistantes.',
                'souscategorie_id' => 18,
            ],
            [
                'nom' => 'Gestion de projets de construction',
                'description' => 'Compétence en gestion de projets de construction, y compris la planification, la coordination et le suivi.',
                'souscategorie_id' => 18,
            ],
            [
                'nom' => 'Analyse des sols et des fondations',
                'description' => 'Capacité à analyser les caractéristiques des sols et à concevoir des fondations adaptées.',
                'souscategorie_id' => 18,
            ],
			[
                'nom' => 'Conception et modélisation 3D',
                'description' => 'Compétence en conception et modélisation de pièces et d\'assemblages en 3D.',
                'souscategorie_id' => 19,
            ],
            [
                'nom' => 'Analyse des contraintes et des performances',
                'description' => 'Capacité à analyser les contraintes et les performances des structures mécaniques.',
                'souscategorie_id' => 19,
            ],
            [
                'nom' => 'Gestion de projets mécaniques',
                'description' => 'Compétence en gestion de projets de développement de produits mécaniques.',
                'souscategorie_id' => 19,
            ],
			[
                'nom' => 'Soins infirmiers généraux',
                'description' => 'Compétence en fourniture de soins infirmiers généraux aux patients.',
                'souscategorie_id' => 20,
            ],
            [
                'nom' => 'Administration des médicaments',
                'description' => 'Capacité à administrer correctement les médicaments et à en assurer le suivi.',
                'souscategorie_id' => 20,
            ],
            [
                'nom' => 'Gestion des dossiers de santé',
                'description' => 'Compétence en gestion des dossiers de santé des patients et en maintien de la confidentialité.',
                'souscategorie_id' => 20,
            ],
			[
                'nom' => 'Prélèvement et manipulation d\'échantillons',
                'description' => 'Compétence en prélèvement et manipulation d\'échantillons biologiques.',
                'souscategorie_id' => 21,
            ],
            [
                'nom' => 'Analyse et interprétation des résultats',
                'description' => 'Capacité à effectuer des analyses de laboratoire et à interpréter les résultats obtenus.',
                'souscategorie_id' => 21,
            ],
            [
                'nom' => 'Maintenance des équipements de laboratoire',
                'description' => 'Compétence en maintenance et en calibrage des équipements de laboratoire.',
                'souscategorie_id' => 21,
            ],
			[
                'nom' => 'Évaluation et diagnostic',
                'description' => 'Capacité à évaluer les besoins et les conditions physiques des patients.',
                'souscategorie_id' => 22,
            ],
            [
                'nom' => 'Conception et mise en œuvre de plans de traitement',
                'description' => 'Compétence en élaboration et en mise en œuvre de plans de traitement personnalisés.',
                'souscategorie_id' => 22,
            ],
            [
                'nom' => 'Thérapie et rééducation',
                'description' => 'Capacité à fournir des thérapies et des exercices de rééducation aux patients.',
                'souscategorie_id' => 22,
            ],
			[
                'nom' => 'Planification des cours',
                'description' => 'Compétence en planification et en organisation des cours.',
                'souscategorie_id' => 23,
            ],
            [
                'nom' => 'Transfert des connaissances',
                'description' => 'Capacité à transmettre efficacement les connaissances aux étudiants.',
                'souscategorie_id' => 23,
            ],
            [
                'nom' => 'Évaluation des apprentissages',
                'description' => 'Compétence en évaluation des apprentissages des étudiants.',
                'souscategorie_id' => 23,
            ],
			[
                'nom' => 'Conception de programmes de formation',
                'description' => 'Compétence en conception de programmes de formation adaptés aux besoins des apprenants.',
                'souscategorie_id' => 24,
            ],
            [
                'nom' => 'Animation de formations',
                'description' => 'Capacité à animer des sessions de formation de manière interactive et engageante.',
                'souscategorie_id' => 24,
            ],
            [
                'nom' => 'Évaluation des compétences',
                'description' => 'Compétence en évaluation des compétences acquises par les apprenants.',
                'souscategorie_id' => 24,
            ],
			[
                'nom' => 'Développement de stratégies de communication',
                'description' => 'Compétence en élaboration de stratégies de communication interne.',
                'souscategorie_id' => 25,
            ],
            [
                'nom' => 'Rédaction de contenus internes',
                'description' => 'Capacité à rédiger des contenus clairs et percutants pour la communication interne.',
                'souscategorie_id' => 25,
            ],
            [
                'nom' => 'Coordination d\'événements internes',
                'description' => 'Compétence en organisation et coordination d\'événements internes pour favoriser la communication.',
                'souscategorie_id' => 25,
            ],
			[
                'nom' => 'Élaboration de stratégies marketing',
                'description' => 'Compétence en planification et en élaboration de stratégies marketing efficaces.',
                'souscategorie_id' => 26,
            ],
            [
                'nom' => 'Gestion des campagnes publicitaires',
                'description' => 'Capacité à gérer et à coordonner des campagnes publicitaires pour promouvoir la marque.',
                'souscategorie_id' => 26,
            ],
            [
                'nom' => 'Analyse des données marketing',
                'description' => 'Compétence en analyse des données marketing pour évaluer l\'efficacité des initiatives.',
                'souscategorie_id' => 26,
            ],
			[
                'nom' => 'Planification des itinéraires',
                'description' => 'Compétence en planification des itinéraires de transport pour optimiser l\'efficacité.',
                'souscategorie_id' => 27,
            ],
            [
                'nom' => 'Coordination des opérations logistiques',
                'description' => 'Capacité à coordonner les opérations logistiques liées au transport des marchandises.',
                'souscategorie_id' => 27,
            ],
            [
                'nom' => 'Gestion des fournisseurs de transport',
                'description' => 'Compétence en sélection et en gestion des fournisseurs de services de transport.',
                'souscategorie_id' => 27,
            ],
			[
                'nom' => 'Gestion des stocks',
                'description' => 'Compétence en gestion des stocks pour assurer un approvisionnement efficace.',
                'souscategorie_id' => 28,
            ],
            [
                'nom' => 'Optimisation des flux de marchandises',
                'description' => 'Capacité à optimiser les flux de marchandises et à réduire les coûts logistiques.',
                'souscategorie_id' => 28,
            ],
            [
                'nom' => 'Coordination des opérations de transport',
                'description' => 'Compétence en coordination des opérations de transport pour assurer la livraison des marchandises.',
                'souscategorie_id' => 28,
            ],
			[
                'nom' => 'Conduite sécuritaire',
                'description' => 'Compétence en conduite sécuritaire des véhicules de transport.',
                'souscategorie_id' => 29,
            ],
            [
                'nom' => 'Connaissance des itinéraires',
                'description' => 'Capacité à connaître les itinéraires et à utiliser efficacement les systèmes de navigation.',
                'souscategorie_id' => 29,
            ],
            [
                'nom' => 'Maintenance de base des véhicules',
                'description' => 'Compétence en effectuant des tâches de maintenance de base sur les véhicules.',
                'souscategorie_id' => 29,
            ],
			[
                'nom' => 'Préparation des sols',
                'description' => 'Compétence en préparation des sols pour la plantation de cultures.',
                'souscategorie_id' => 30,
            ],
            [
                'nom' => 'Culture des plantes',
                'description' => 'Capacité à cultiver et à entretenir différentes variétés de plantes.',
                'souscategorie_id' => 30,
            ],
            [
                'nom' => 'Gestion de l\'élevage',
                'description' => 'Compétence en gestion d\'élevage d\'animaux pour la production agricole.',
                'souscategorie_id' => 30,
            ],
			[
                'nom' => 'Diagnostic des cultures',
                'description' => 'Capacité à diagnostiquer les problèmes et les maladies des cultures.',
                'souscategorie_id' => 31,
            ],
            [
                'nom' => 'Application de techniques agricoles',
                'description' => 'Compétence en application des différentes techniques agricoles pour optimiser les rendements.',
                'souscategorie_id' => 31,
            ],
            [
                'nom' => 'Utilisation d\'équipements agricoles',
                'description' => 'Capacité à utiliser et à entretenir les équipements agricoles de manière efficace.',
                'souscategorie_id' => 31,
            ],
			[
                'nom' => 'Soins aux animaux',
                'description' => 'Compétence en fourniture de soins appropriés aux animaux d\'élevage.',
                'souscategorie_id' => 32,
            ],
            [
                'nom' => 'Gestion de l\'alimentation animale',
                'description' => 'Capacité à gérer l\'alimentation des animaux d\'élevage pour assurer leur santé et leur croissance.',
                'souscategorie_id' => 32,
            ],
            [
                'nom' => 'Reproduction animale',
                'description' => 'Compétence en gestion de la reproduction des animaux d\'élevage.',
                'souscategorie_id' => 32,
            ],
			// [
            //     'nom' => 'Planification et organisation des chantiers',
            //     'description' => 'Compétence en planification et en organisation des chantiers de construction.',
            //     'souscategorie_id' => 33,
            // ],
            [
                'nom' => 'Supervision des travaux',
                'description' => 'Capacité à superviser et à coordonner les travaux sur le chantier.',
                'souscategorie_id' => 33,
            ],
            [
                'nom' => 'Gestion de l\'équipe',
                'description' => 'Compétence en gestion de l\'équipe de travail sur le chantier.',
                'souscategorie_id' => 33,
            ],
			[
                'nom' => 'Conception et planification des projets',
                'description' => 'Compétence en conception et en planification des projets de génie civil.',
                'souscategorie_id' => 34,
            ],
            [
                'nom' => 'Calculs et analyses techniques',
                'description' => 'Capacité à effectuer des calculs et des analyses techniques pour les structures et les systèmes de génie civil.',
                'souscategorie_id' => 34,
            ],
            [
                'nom' => 'Gestion de chantier',
                'description' => 'Compétence en gestion de chantier et en supervision des travaux de construction.',
                'souscategorie_id' => 34,
            ],
			[
                'nom' => 'Coordination des équipes',
                'description' => 'Capacité à coordonner les membres de l\'équipe de construction.',
                'souscategorie_id' => 35,
            ],
            [
                'nom' => 'Gestion des ressources',
                'description' => 'Compétence en gestion des ressources matérielles et humaines sur le chantier.',
                'souscategorie_id' => 35,
            ],
            [
                'nom' => 'Suivi des travaux',
                'description' => 'Capacité à suivre l\'avancement des travaux et à assurer le respect des délais.',
                'souscategorie_id' => 35,
            ],
		];
		foreach ($competences as $competence) {
				Competence::create($competence);
			}
    }
}
