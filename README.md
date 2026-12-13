# Helpdesk

## Présentation

Projet de gestion de tickets d'assistance développé en PHP orienté objet.

L'application permet à un utilisateur authentifié de consulter les tickets enregistrés dans une base de données MySQL tout en appliquant plusieurs mécanismes de sécurité (authentification, sessions, CSRF, XSS et requêtes préparées).

## Fonctionnalités disponibles

- Authentification utilisateur
- Déconnexion sécurisée
- Consultation de la liste des tickets
- Gestion des sessions
- Protection CSRF
- Protection XSS
- Vérification des droits d'accès
- Accès aux données via PDO et requêtes préparées

## Technologies

- PHP 8
- MySQL / MariaDB
- PDO
- HTML5
- Bootstrap 5

## Prérequis

- PHP 8.x
- Extension PDO MySQL
- Serveur MySQL ou MariaDB
- WampServer (ou équivalent)

## Installation

Cloner le dépôt :

```bash
git clone <url-du-depot>
```

Se placer dans le projet :

```bash
cd helpdesk
```

## Configuration de la base de données

Créer la base de données puis importer :

```text
database/schema.sql
```

Créer un fichier `.env` à partir du modèle fourni :

```env
DB_HOST=127.0.0.1
DB_PORT=3306
DB_NAME=helpdesk
DB_USER=root
DB_PASSWORD=
```

## Lancement

Depuis la racine du projet :

```bash
php -S localhost:8000 -t public
```

Puis ouvrir dans le navigateur :

```text
http://127.0.0.1:8000
```

## Comptes de démonstration (fictifs uniquement)

Email :

```text
abdallah@test.fr
```

Mot de passe :

```text
motdepasse
```

## Tests et recette

Consulter :

- `docs/recette-j5.md`
- `docs/anomalies-j5.md`
- `docs/revue-securite-j5.md`

Captures disponibles dans :

```text
docs/captures/
```

## Limites connues

- Interface volontairement simple
- Gestion des rôles limitée aux besoins du TP
- Application destinée à un environnement pédagogique

## Auteur et contexte pédagogique

Abdallah Madi

Projet réalisé dans le cadre d'un TP PHP orienté objet consacré à la mise en place d'une architecture en couches, d'une base de données relationnelle et des mécanismes de sécurité Web.