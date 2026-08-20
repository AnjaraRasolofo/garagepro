# Garage API professionnelle

API REST de gestion de garage automobile construite avec Symfony 8, Doctrine ORM, MySQL et JWT. Le projet suit le MCD professionnel décrit dans [`docs/MCD.md`](docs/MCD.md).

Cette version ajoute également une interface web Twig responsive inspirée uniquement du design visuel fourni dans `GaragePro-final.zip` : navigation sombre, cartes blanches, accent orange et tableaux adaptatifs. Aucun code backend NestJS/EJS n’a été réutilisé.

## Fonctionnalités

- clients, véhicules et historique des réparations ;
- rendez-vous, diagnostics, interventions et mécaniciens ;
- catalogue de prestations, devis et factures ;
- paiements partiels et moyens de paiement malgaches ;
- pièces, stock multi-magasin et mouvements ;
- fournisseurs, commandes et réceptions ;
- contrôle qualité et livraison ;
- garanties, réclamations et documents ;
- JWT, rôles, comptes désactivables et journal d’audit.
- recherche globale et filtres relationnels ;
- historiques complets par client, véhicule, employé et réparation ;
- statistiques financières, techniques, stock et productivité ;
- interface Twig sécurisée accessible sous `/app`.

## Prérequis

- PHP 8.4 ou supérieur ;
- Composer 2 ;
- MySQL 8 ou MariaDB compatible ;
- Symfony CLI facultatif.

Le projet fourni était déjà configuré pour Symfony 8. Pour rester compatible avec son `composer.lock`, cette version a été conservée.

## Installation sous Windows

```cmd
cd /d D:\www\garage-api-symfony
copy .env.local.example .env.local
composer install
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
php bin/console lexik:jwt:generate-keypair
symfony serve
```

Sans Symfony CLI :

```cmd
php -S 127.0.0.1:8000 -t public
```

Adaptez `DATABASE_URL` et `JWT_PASSPHRASE` dans `.env.local` avant la migration.

L’archive de livraison ne contient volontairement pas l’ancien `composer.lock`, car de nouvelles dépendances Twig ont été ajoutées. Le premier `composer install` créera automatiquement un verrou cohérent avec votre environnement PHP 8.4.

## Accès à l’interface

```text
http://127.0.0.1:8000/login
```

Après connexion, le tableau de bord se trouve sur `/app/dashboard`. L’API JSON reste disponible sous `/api` avec JWT.

## Recherche et historiques

```text
GET /api/intelligence/search?q=Toyota
GET /api/intelligence/customers/{id}/history
GET /api/intelligence/vehicles/{id}/history
GET /api/intelligence/employees/{id}/history
GET /api/intelligence/repairs/{id}/timeline
GET /api/intelligence/stock/history
GET /api/intelligence/dashboard
```

## Vérifications

```cmd
php bin/console lint:container
php bin/console debug:router
php bin/console doctrine:schema:validate
```

Documentation des nouveaux endpoints : [`docs/API.md`](docs/API.md).

## Sécurité

Les clés JWT privées, `.env.local`, caches, journaux et dépendances ne sont pas inclus dans l’archive de livraison. Ne les envoyez jamais dans Git.
