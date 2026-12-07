# MIMPI Bijoux – Application e-commerce

Application web de vente de bijoux développée avec **Symfony** dans le cadre de ma formation de Développeur web et web mobile (AFPA).


## Fonctionnalités

- Catalogue de produits [avec catégories / recherche : à confirmer]
- Panier (ajout, modification, suppression d'articles)
- Processus de commande
- Inscription et connexion des utilisateurs
- Gestion des rôles (utilisateur / administrateur)
- Paiement avec **Stripe** (en environnement de test)
- E-mail de vérification à l'inscription avec un lien de confirmation
- [Autres fonctionnalités : gestion des produits côté admin, etc.]

## Technologies utilisées

- **Back-end** : PHP, Symfony, Doctrine ORM
- **Front-end** : Twig, HTML/CSS, [Bootstrap / JavaScript : à confirmer]
- **Base de données** : MySQL
- **Paiement** : Stripe (mode test)
- **Outils** : Git, GitHub, [Docker : si utilisé]

## Installation

Prérequis : PHP [version], Composer, MySQL, [Symfony CLI]

```bash
# 1. Cloner le projet
git clone https://github.com/OutBloodHound/Projet-mimpi-2.0.git
cd Projet-mimpi-2.0

# 2. Installer les dépendances
composer install

# 3. Configurer l'environnement
cp .env .env.local
# Renseigner dans .env.local : DATABASE_URL et les clés Stripe de test

# 4. Créer la base de données et les tables
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate

# 5. [Charger les données de démonstration, si tu as des fixtures]
php bin/console doctrine:fixtures:load

# 6. Lancer le serveur
symfony server:start
```

L'application est ensuite accessible sur `http://localhost:8000`.

## Comptes de test

| Rôle | Email | Mot de passe |
|------|-------|--------------|
| Administrateur | [à compléter] | [à compléter] |
| Utilisateur | [à compléter] | [à compléter] |

Pour tester le paiement Stripe, utiliser la carte de test `4242 4242 4242 4242` (date future et CVC au choix).

## Ce que ce projet m'a appris

- Concevoir une base de données relationnelle et l'exploiter avec Doctrine
- Structurer une application avec le modèle MVC de Symfony
- Gérer l'authentification et les rôles
- Intégrer une API de paiement externe
- Travailler avec Git sur la durée d'un projet

## Pistes d'amélioration

- [Ex. : tests automatisés, mise en ligne, gestion des stocks, etc.]

## Auteur

**Hugo Burette** – Développeur web junior
[GitHub](https://github.com/OutBloodHound) · hugoburette@yahoo.fr
