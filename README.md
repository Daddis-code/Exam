# Application Symfony - Gestion des Commandes

## Fonctionnalités
- Faire une commande (avec ajout dynamique de produits)
- Lister les commandes

## Installation

```bash
# 1. Créer le projet Symfony
composer create-project symfony/skeleton commandes-app
cd commandes-app

# 2. Installer les dépendances
composer require symfony/orm-pack twig symfony/form symfony/validator \
  symfony/maker-bundle --dev doctrine/doctrine-fixtures-bundle --dev \
  symfony/webpack-encore-bundle

# 3. Configurer la base de données dans .env
DATABASE_URL="mysql://root:password@127.0.0.1:3306/commandes_db?serverVersion=8.0"

# 4. Créer la base de données
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate

# 5. Charger les fixtures
php bin/console doctrine:fixtures:load

# 6. Démarrer le serveur
symfony server:start
```

## Structure du projet

```
src/
├── Entity/
│   ├── Categorie.php
│   ├── Produit.php
│   ├── Commande.php
│   └── Achat.php
├── Repository/
│   ├── CategorieRepository.php
│   ├── ProduitRepository.php
│   ├── CommandeRepository.php
│   └── AchatRepository.php
├── Controller/
│   └── CommandeController.php
├── Form/
│   ├── CommandeType.php
│   └── AchatType.php
└── DataFixtures/
    └── AppFixtures.php
templates/
└── commande/
    ├── index.html.twig
    ├── new.html.twig
    └── show.html.twig
```
# Gest_Stock
