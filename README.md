# KamerJob 🇨🇲

**Plateforme de mise en relation emploi au Cameroun**

KamerJob est une application web fullstack permettant de connecter les chercheurs d'emploi et les recruteurs au Cameroun, avec un système de matching basé sur les compétences.

---

## ✨ Fonctionnalités

- 🔐 **Authentification complète** — inscription, connexion, vérification email, réinitialisation mot de passe
- 👤 **Profils utilisateurs** — gestion du profil, expériences, compétences
- 📋 **Offres d'emploi** — création, recherche, filtrage par catégorie, sous-catégorie, région et localité
- 📨 **Candidatures** — postuler aux offres, suivre l'état de ses candidatures
- 💬 **Messagerie** — échanges entre candidats et recruteurs
- 🔔 **Notifications** — alertes en temps réel
- 🛡️ **Gestion des rôles & permissions** — Admin, Recruteur, Candidat
- 📊 **Dashboard Admin** — supervision de la plateforme

---

## 🛠️ Stack technique

| Côté | Technologie |
|------|------------|
| Backend | Laravel (PHP) |
| Frontend | Vue.js + Vite |
| Base de données | MySQL |
| Auth | Laravel Breeze |
| Styles | CSS / Blade |

---

## 🚀 Installation & lancement

### Prérequis
- PHP >= 8.1
- Composer
- Node.js >= 16
- MySQL

### Étapes

```bash
# 1. Cloner le projet
git clone https://github.com/votre-username/KamerJob.git
cd KamerJob

# 2. Installer les dépendances PHP
composer install

# 3. Installer les dépendances JS
npm install
npm install --save-dev vite laravel-vite-plugin
npm install --save-dev @vitejs/plugin-vue

# 4. Configurer l'environnement
cp .env.example .env
php artisan key:generate

# 5. Configurer la base de données dans .env
# DB_DATABASE=kamerjob
# DB_USERNAME=root
# DB_PASSWORD=

# 6. Migrer et seeder la base de données
php artisan migrate
php artisan db:seed

# 7. Compiler les assets
npm run build

# 8. Lancer le serveur
php artisan serve
```

L'application sera accessible sur `http://localhost:8000`

---

## 📁 Structure du projet

```
app/
├── Http/Controllers/     # Contrôleurs (Offres, Candidatures, Messages...)
├── Models/               # Modèles Eloquent
│   ├── OffreEmploi.php
│   ├── Candidature.php
│   ├── Competence.php
│   ├── Message.php
│   └── ...
database/
├── migrations/           # Migrations de la base de données
└── seeders/              # Données initiales
resources/
└── views/                # Vues Blade + composants Vue.js
```

---

## 👨‍💻 Auteur

**Tsakeng Tsafack Pavel Junior**
- Email : tsakengjr@gmail.com
- Tél : +237 691 08 54 47

---

## 📄 Licence

Ce projet est développé dans un cadre académique — Université de Dschang.
