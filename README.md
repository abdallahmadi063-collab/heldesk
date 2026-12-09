# Helpdesk - Jour 3

## Description

Projet PHP orienté objet réalisé dans le cadre du TP Helpdesk.

Cette version met en place une architecture en couches :

- Entities
- Repositories
- Services
- Controllers

Le stockage des tickets est réalisé en mémoire à l'aide d'un repository.

## Architecture

```text
src/
├── Entities/
├── Repositories/
├── Services/
├── Controllers/
└── Exceptions/

public/
└── index.php
```

## Fonctionnalités

- Création de tickets
- Consultation d'un ticket
- Consultation de la liste des tickets
- Fermeture d'un ticket
- Gestion des erreurs métier
- Utilisation d'un repository en mémoire

## Lancer le projet

Depuis la racine du projet :

```bash
php public/index.php
```

## Notions utilisées

- POO (Programmation Orientée Objet)
- Namespaces
- Interfaces
- Injection de dépendances
- Architecture en couches
- Repository Pattern
- Services métier
- Contrôleurs

