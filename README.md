# Perfume Atelier

**Proposition de site e-commerce dédié à l'univers des parfums Christian Dior** — vitrine et boutique en ligne mettant en valeur la marque et sa gamme de fragrances.

---

## À propos du projet

Perfume Atelier est une maquette fonctionnelle de site web pour une boutique de parfums inspirée de l’univers **Christian Dior** : identité visuelle soignée, mise en avant des produits et expérience utilisateur adaptée au luxe et à la parfumerie.

---

## Points forts

- **Design premium** : charte graphique et thème visuel inspirés de l’univers Dior (couleurs, typographie, mise en page)
- **Expérience fluide** : navigation intuitive, pages dédiées (boutique, blog, à propos, contact) et tunnel de commande
- **Stack moderne** : Laravel + Vue.js + Inertia.js pour des pages réactives sans rechargement complet
- **Responsive** : interface adaptée desktop, tablette et mobile
- **Performance** : build avec Vite, assets optimisés
- **Code maintenable** : structure Laravel claire, composants Vue réutilisables, séparation des responsabilités

---

## Technologies utilisées

| Domaine        | Technologies |
|----------------|--------------|
| **Backend**    | PHP 8.2+, [Laravel](https://laravel.com) |
| **Frontend**   | [Vue.js](https://vuejs.org), [Inertia.js](https://inertiajs.com) |
| **Build & assets** | [Vite](https://vitejs.dev), npm |
| **Styles**     | CSS (thème Dior personnalisé) |
| **Outils**     | Composer, Artisan |

---

## Fonctionnalités

- **Accueil** : hero, mise en avant des produits phares
- **Boutique** : catalogue parfums, fiches produit détaillées
- **Blog** : liste d’articles, page détail d’article
- **À propos** : histoire de la marque, vidéo
- **Contact** : formulaire de contact
- **Checkout** : tunnel de commande
- **Pages légales** : mentions légales, politique de confidentialité, CGV

---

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

3. **Configurer l'environnement**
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

---

## Structure du projet

- `app/Http/Controllers/` — Contrôleurs (Home, Shop, Blog, Contact, Checkout, etc.)
- `resources/js/Pages/` — Pages Vue (Inertia)
- `resources/js/components/` — Composants Vue réutilisables
- `resources/css/` — Feuilles de style (dont thème Dior)
- `routes/web.php` — Routes de l’application

---

## Licence

Ce projet est sous licence [MIT](https://opensource.org/licenses/MIT).
