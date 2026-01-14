# Biblios - Application de gestion de livres

Application Symfony 7.0 pour la gestion d'une bibliothèque de livres, auteurs et éditeurs.

## Prérequis

- PHP 8.2 ou supérieur
- Composer
- Extension PHP SQLite (pdo_sqlite et sqlite3)

## Installation

### 1. Cloner le dépôt

```bash
git clone https://github.com/PPaillard/biblios
cd biblios
```

### 2. Installer les dépendances

```bash
composer install
```

### 3. Configurer la base de données

Le projet est configuré par défaut pour utiliser SQLite. Les fichiers `.env.local` et `.env.test.local` sont déjà configurés.

Si vous souhaitez utiliser MySQL ou PostgreSQL, modifiez le fichier `.env.local` :

```env
# Pour MySQL
DATABASE_URL="mysql://user:password@127.0.0.1:3306/biblios?serverVersion=8.0.32&charset=utf8mb4"

# Pour PostgreSQL
DATABASE_URL="postgresql://user:password@127.0.0.1:5432/biblios?serverVersion=16&charset=utf8"
```

### 4. Créer la base de données et le schéma

```bash
# Créer le schéma de la base de données
php bin/console doctrine:schema:create

# Ou si vous utilisez les migrations
php bin/console doctrine:migrations:migrate
```

### 5. Charger les fixtures

```bash
php bin/console doctrine:fixtures:load
```

Les fixtures créeront :
- 20 éditeurs
- 50 auteurs
- 5 utilisateurs (avec différents rôles)
- 100 livres

### 6. Lancer le serveur de développement

```bash
symfony serve
# ou
php -S localhost:8000 -t public/
```

L'application sera accessible à l'adresse : http://localhost:8000

## Tests

### Lancer tous les tests

```bash
php bin/phpunit
```

### Lancer uniquement les tests unitaires

```bash
php bin/phpunit tests/Unit
```

### Lancer uniquement les tests fonctionnels

```bash
php bin/phpunit tests/Functional
```

### Tests couverts

#### Tests unitaires (15 tests)

**Entity Book (5 tests)** :
- Getters et setters
- Collection d'auteurs
- Association avec éditeur
- Collection de commentaires
- Association avec utilisateur créateur

**Entity Author (5 tests)** :
- Getters et setters
- Date de décès nullable
- Collection de livres initialisée
- Ajout/Suppression de livres
- Nationalité nullable

**Entity Editor (5 tests)** :
- Getters et setters
- Collection de livres initialisée
- Ajout de livre
- Suppression de livre
- Pas de doublons dans la collection

#### Tests fonctionnels (8 tests)

**Accès public** :
- La page de liste des livres retourne un code 200

**Sécurité** :
- L'accès à /admin sans authentification redirige vers /login
- L'accès à /admin avec un utilisateur admin est autorisé
- La page de création de livre nécessite l'authentification

**Données** :
- Vérification de la présence de livres en base
- Vérification de la présence d'auteurs en base
- Vérification de la présence d'éditeurs en base
- Accès à la page de détail d'un livre

## Structure du projet

```
biblios/
├── config/             # Configuration Symfony
├── migrations/         # Migrations de base de données
├── public/             # Point d'entrée web
├── src/
│   ├── Controller/     # Contrôleurs
│   ├── Entity/         # Entités Doctrine
│   ├── Factory/        # Factories pour les fixtures (Foundry)
│   ├── Repository/     # Repositories Doctrine
│   └── ...
├── templates/          # Templates Twig
├── tests/
│   ├── Unit/           # Tests unitaires
│   │   └── Entity/     # Tests des entités
│   └── Functional/     # Tests fonctionnels
└── var/                # Cache, logs, base SQLite
```

## Fonctionnalités

- Gestion des livres (CRUD)
- Gestion des auteurs (CRUD)
- Gestion des éditeurs (CRUD)
- Authentification et autorisation
- Interface publique de consultation
- Interface d'administration sécurisée
- Relations entre entités :
  - Un livre a un éditeur (ManyToOne)
  - Un livre peut avoir plusieurs auteurs (ManyToMany)
  - Un auteur peut avoir plusieurs livres (ManyToMany)

## Comptes utilisateurs (via fixtures)

Les fixtures créent automatiquement 5 utilisateurs avec différents rôles.

Mot de passe par défaut pour tous : `abcd1234!`

Les rôles disponibles :
- `ROLE_USER` : Accès de base
- `ROLE_AJOUT_DE_LIVRE` : Peut ajouter des livres
- `ROLE_EDITION_DE_LIVRE` : Peut éditer des livres
- `ROLE_ADMIN` : Accès complet à l'administration

## Technologies utilisées

- Symfony 7.0
- Doctrine ORM 3.0
- Twig
- PHPUnit 9.5
- Zenstruck Foundry (fixtures)
- Pagerfanta (pagination)
- SQLite (par défaut)

## Notes

- Les tests utilisent une base de données SQLite séparée (`var/test.db`)
- La configuration de test est dans `.env.test.local`
- Les tests fonctionnels utilisent Zenstruck Foundry pour créer des données de test

## Dépannage

### Extension SQLite manquante

Si vous rencontrez une erreur concernant SQLite, activez l'extension dans php.ini :

```ini
extension=pdo_sqlite
extension=sqlite3
```

### Problème de cache

Si vous rencontrez des problèmes de cache :

```bash
php bin/console cache:clear
```

### Problème de permissions (Linux/Mac)

```bash
chmod -R 777 var/
```

## Licence

Projet propriétaire pour formation ECF.
