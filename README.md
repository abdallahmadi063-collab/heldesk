# Helpdesk - Jour 4

## Description

Projet PHP orienté objet réalisé dans le cadre du TP Helpdesk.

Cette version met en place la persistance en base de données relationnelle (MySQL / InnoDB via PDO), l'authentification par session et la sécurisation des formulaires et des accès selon une architecture en couches :

- Database
- Entities
- Repositories
- Services
- Controllers
- Security

---

## Fonctionnalités

- Authentification utilisateur (`UserRepository`, `AuthService`, `AuthController`)
- Vérification des mots de passe avec `password_verify()`
- Régénération de l'identifiant de session après connexion (`session_regenerate_id(true)`)
- Protection des pages privées et déconnexion complète
- Requêtes SQL préparées (`prepare()` / `execute()`)
- Intégrité référentielle avec MySQL InnoDB et clé étrangère
- Validation des données côté serveur
- Restriction des méthodes HTTP (`POST` pour les actions sensibles)
- Protection CSRF (`random_bytes()`, `bin2hex()`, `hash_equals()`)
- Protection XSS via `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`
- Contrôle des autorisations utilisateurs sur les tickets

---

## Prérequis techniques

- PHP 8.x
- Extension PDO
- Extension PDO MySQL
- Extension Session
- Extension mbstring
- MySQL / MariaDB (InnoDB)
- Serveur web ou serveur intégré PHP
- Fichier `.env` correctement configuré

---

## Étapes d'installation

### 1. Cloner le projet

```bash
git clone <url-du-depot>
cd <nom-du-dossier-projet>
```

### 2. Configuration de la base de données

Créer la base de données :

```sql
CREATE DATABASE IF NOT EXISTS helpdesk
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

Sélectionner la base :

```sql
USE helpdesk;
```

Créer la table utilisateurs :

```sql
CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    firstname VARCHAR(100) NOT NULL,
    lastname VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;
```

Créer la table tickets :

```sql
CREATE TABLE IF NOT EXISTS tickets (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    status VARCHAR(50) NOT NULL DEFAULT 'open',
    priority VARCHAR(50) NOT NULL DEFAULT 'normal',
    user_id INT UNSIGNED NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_tickets_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
) ENGINE=InnoDB
DEFAULT CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;
```

### 3. Insérer un utilisateur de test

Générer un mot de passe hashé :

```bash
php -r "echo password_hash('MotDePasseTest123!', PASSWORD_DEFAULT) . PHP_EOL;"
```

Insérer un utilisateur :

```sql
INSERT INTO users (
    firstname,
    lastname,
    email,
    password,
    role
)
VALUES (
    'Alice',
    'Martin',
    'alice@example.com',
    '<HASH_GENERE>',
    'user'
);
```

---

## Lancer le projet

Depuis la racine du projet :

```bash
php -S 127.0.0.1:8000 -t public
```

Puis ouvrir :

```text
http://127.0.0.1:8000
```

---

## Tests réalisés

### Authentification

- Connexion avec des identifiants valides
- Connexion avec un e-mail inexistant
- Connexion avec un mot de passe incorrect
- Vérification du contenu de `$_SESSION`

### Sécurité

- Vérification des requêtes préparées SQL
- Test de protection CSRF
- Test de protection XSS
- Vérification du contrôle d'accès aux tickets
- Refus des modifications sans authentification

### Base de données

- Création des tables `users` et `tickets`
- Vérification des clés primaires
- Vérification de l'unicité des e-mails
- Vérification de la relation entre `tickets.user_id` et `users.id`

---

## Auteur

Abdallah Madi