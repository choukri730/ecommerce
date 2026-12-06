# ZC Beauty : boutique e-commerce de maquillage

Application web e-commerce développée avec **Laravel** : catalogue de produits de maquillage, panier, validation de commande et espace d'administration.

> Projet réalisé par **[Votre nom]** dans le cadre de **[nom du module / de la formation]**, encadré par **[nom du professeur]**.

## Fonctionnalités

### Côté client
- Page d'accueil avec bannière, catégories et nouveautés
- Catalogue de produits avec photos, prix en dirhams (MAD) et catégories
- Page détail d'un produit
- Inscription, connexion et déconnexion
- Panier personnel (ajout, modification de quantité, suppression, vidage)
- Validation de commande avec adresse de livraison (paiement à la livraison)
- Historique « Mes commandes » avec le statut de chaque commande

### Côté administrateur
- Ajout, modification et suppression de produits (avec envoi de photo)
- Ajout de catégories
- Liste de toutes les commandes clients et changement de statut
  (en attente, en préparation, expédiée, livrée, annulée)
- Accès protégé : un client ne peut pas accéder aux pages d'administration (erreur 403)

## Technologies

| Domaine | Outils |
|---|---|
| Back-end | PHP 8.4, Laravel 13 |
| Base de données | MySQL |
| Front-end | Blade, Tailwind CSS 4, Vite |
| Versionnement | Git et GitHub |

## Installation

Prérequis : PHP 8.4, Composer, Node.js, MySQL.

```bash
# 1. Récupérer le projet
git clone https://github.com/choukri730/ecommerce.git
cd ecommerce

# 2. Installer les dépendances
composer install
npm install

# 3. Configurer l'environnement
cp .env.example .env
php artisan key:generate
```

Dans le fichier `.env`, renseigner la base de données MySQL (créer d'abord une base vide) :

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=shoppingDB
DB_USERNAME=root
DB_PASSWORD=
```

```bash
# 4. Créer les tables et charger les données de démonstration
php artisan migrate
php artisan db:seed --class=MakeupSeeder
php artisan db:seed --class=AdminSeeder

# 5. Lancer l'application (deux terminaux)
php artisan serve
npm run dev
```

L'application est alors disponible sur http://localhost:8000.

## Compte de démonstration

| Rôle | Email | Mot de passe |
|---|---|---|
| Administrateur | `admin@zcbeauty.test` | `admin1234` |

Les clients peuvent créer leur propre compte depuis la page « Créer un compte ».
Ces identifiants servent uniquement à la démonstration.

## Structure du projet

```
app/Http/Controllers/   AuthController, ProductController, CategoryController,
                        CartController, OrderController
app/Http/Middleware/    EnsureIsAdmin (protection des pages d'administration)
app/Models/             User, Product, Category, Cart, CartItem, Order, OrderItem
database/migrations/    structure de la base de données
database/seeders/       MakeupSeeder (catalogue), AdminSeeder (compte admin)
resources/views/        pages Blade (layouts, partials, products, cart, orders, admin)
routes/web.php          toutes les routes de l'application
public/images/          photos des produits et des catégories
```

## Captures d'écran

| Accueil | Produits |
|---|---|
| ![Accueil](docs/screenshots/accueil.png) | ![Produits](docs/screenshots/produits.png) |

| Catégories | Panier |
|---|---|
| ![Catégories](docs/screenshots/categories.png) | ![Panier](docs/screenshots/panier.png) |

| Validation de la commande | Gestion des commandes (admin) |
|---|---|
| ![Commande](docs/screenshots/commande.png) | ![Admin](docs/screenshots/admin-commandes.png) |

## Évolution de l'interface

Le projet est parti d'une API Laravel avec des pages HTML sans mise en forme (tableaux simples, aucune navigation commune).
Il a ensuite été repris étape par étape :

1. Création d'un layout commun (barre de navigation et pied de page)
2. Refonte des pages produits, catégories et panier avec Tailwind CSS
3. Création de la page d'accueil et de l'identité visuelle de la boutique
4. Ajout des photos des produits et de l'envoi de photo dans les formulaires
5. Authentification et rôle administrateur
6. Panier par utilisateur, validation de commande et suivi des commandes

L'historique des modifications est visible dans les commits du dépôt.
