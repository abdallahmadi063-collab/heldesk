# Helpdesk - Jour 4

## Description

Projet PHP orienté objet réalisé dans le cadre du TP Helpdesk.

Cette version met en place la persistance en base de données relationnelle (MySQL / `InnoDB` via PDO), l'authentification par session et la sécurisation des formulaires et des accès selon une architecture en couches :

- Database
- Entities
- Repositories
- Services
- Controllers
- Security

## Fonctionnalités

- Authentification utilisateur (`UserRepository`, `AuthService`, `AuthController`) et vérification des mots de passe avec `password_verify()`
- Régénération de l'identifiant de session après connexion (`session_regenerate_id(true)`), protection des pages privées et déconnexion complète
- Requêtes SQL préparées (`prepare()` / `execute()`) et intégrité référentielle (`InnoDB` et clé étrangère `tickets.user_id`)
- Validation des données côté serveur et restriction des méthodes HTTP (`POST` pour les actions modifiant l'état)
- Protection CSRF des formulaires (`random_bytes(32)` / `bin2hex()` et `hash_equals()`, rejet `403` si invalide)
- Échappement des données affichées en HTML avec `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` contre les failles XSS
- Contrôle des droits d'accès sur les tickets (connexion obligatoire, existence du ticket, propriétaire ou rôle autorisé)
```[cite: 1, 2, 3, 4]

On passe à la **Partie 3/7 : les prérequis techniques** dès que tu me dis c'est bon.

## Prérequis techniques

- PHP 8.x avec extensions `pdo`, `pdo_mysql`, `session` et `mbstring`
- MySQL / MariaDB (moteur `InnoDB`)
- Serveur web ou serveur intégré PHP
- Fichier `.env` configuré à la racine du projet

## Étapes d'installation

1. Cloner le dépôt et se placer à la racine du projet :

```bash
git clone <url-du-depot>
cd <nom-du-dossier-projet>

## Configuration de la base de données

1. Créer la base de données et les tables `users` et `tickets` avec le moteur `InnoDB` et une clé étrangère sur `tickets.user_id` référençant `users.id` :

```sql
CREATE DATABASE IF NOT EXISTS helpdesk CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE helpdesk;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(100) NOT NULL,
    lastname VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tickets (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'open',
    priority VARCHAR(50) NOT NULL DEFAULT 'normal',
    user_id INT UNSIGNED NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_tickets_user FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

2. Générer un hash de mot de passe avec `password_hash()` et insérer un utilisateur de test :

```bash
php -r 'echo password_hash("MotDePasseTest123!", PASSWORD_DEFAULT) . PHP_EOL;'
```

```sql
INSERT INTO users (firstname, lastname, email, password, role)
VALUES ('Alice', 'Martin', 'alice@example.com', '<HASH_GENERE>', 'user');
```

## Lancer le projet

Depuis la racine du projet :

```bash
php -S 127.0.0.1:8000 -t public

## Informations utiles pour tester l'application

### Authentification et session
- Connexion avec un e-mail et un mot de passe valides
- Connexion avec un e-mail inconnu
- Connexion avec un mauvais mot de passe
- Accès à une page privée sans session (redirection vers `/login.php`)
- Accès à une page privée après connexion
- Déconnexion puis nouvelle tentative d'accès à une page privée
- Vérification des données stockées dans `$_SESSION['user']` (`id`, `firstname`, `lastname`, `email`, `role`)

### Sécurité des formulaires, SQL, XSS et droits
- Envoyer une valeur contenant une apostrophe dans un titre
- Tenter d'injecter une expression SQL dans un champ
- Soumettre un formulaire sans jeton CSRF (rejet `403`)
- Soumettre un formulaire avec un jeton CSRF incorrect (rejet `403`)
- Afficher un titre contenant des balises HTML (échappement XSS via `htmlspecialchars`)
- Tenter d'accéder au ticket d'un autre utilisateur sans autorisation
- Tenter une modification sans être connecté