# Perfume Atelier

Site e-commerce / vitrine pour une boutique de parfums, réalisé avec Laravel, Inertia.js et Vue.js.

## Fonctionnalités

- **Accueil** : page d’accueil avec mise en avant des produits
- **Boutique** : catalogue produits avec détail (fiche produit)
- **Blog** : liste d’articles et page détail d’un article
- **À propos** : présentation de la marque / histoire
- **Contact** : formulaire de contact
- **Checkout** : tunnel de commande
- **Pages légales** : mentions légales, politique de confidentialité, CGV

## Stack technique

- **Backend** : [Laravel](https://laravel.com)
- **Frontend** : [Vue.js](https://vuejs.org) + [Inertia.js](https://inertiajs.com)
- **Build** : [Vite](https://vitejs.dev)

## Prérequis

- PHP 8.2+
- Composer
- Node.js 18+ et npm
- Base de données (MySQL, PostgreSQL ou SQLite)

## Installation

1. **Cloner le dépôt**
   ```bash
   git clone https://github.com/mouna-toumi/perfume_atelier_project.git
   cd perfume_atelier_project
   ```

2. **Installer les dépendances PHP**
   ```bash
   composer install
   ```

3. **Configurer l’environnement**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Puis éditer `.env` (base de données, etc.).

4. **Lancer les migrations**
   ```bash
   php artisan migrate
   ```

5. **Installer les dépendances front**
   ```bash
   npm install
   ```

6. **Compiler les assets**
   ```bash
   npm run build
   ```
   En développement : `npm run dev`

7. **Démarrer le serveur**
   ```bash
   php artisan serve
   ```
   Ouvrir [http://localhost:8000](http://localhost:8000).

## Structure du projet

- `app/Http/Controllers/` — Contrôleurs (Home, Shop, Blog, Contact, Checkout, etc.)
- `resources/js/Pages/` — Pages Vue (Inertia)
- `resources/js/components/` — Composants Vue réutilisables
- `resources/css/` — Feuilles de style
- `routes/web.php` — Routes de l’application

## Licence

Ce projet est sous licence [MIT](https://opensource.org/licenses/MIT).
