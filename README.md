# Helpdesk - Jour 2

## Description

Projet PHP orienté objet permettant de gérer des tickets d'assistance.

Cette version introduit les relations entre objets afin de représenter les différents acteurs du système Helpdesk.

## Fonctionnalités

- Création d'utilisateurs.
- Création de tickets.
- Association d'un créateur à un ticket.
- Affectation d'un technicien à un ticket.
- Ajout de commentaires sur un ticket.
- Consultation des informations d'un ticket.

## Relations entre objets

- Un ticket possède un créateur (`User`).
- Un ticket peut être affecté à un technicien.
- Un ticket peut contenir plusieurs commentaires (`Comment`).

## Structure

```text
src/
├── Entity/
│   ├── Ticket.php
│   ├── User.php
│   └── Comment.php

tests/
└── TicketTest.php

examples/
└── demo_relations.php
```

## Exemple d'exécution

- Création d'un utilisateur.
- Création d'un ticket.
- Affectation d'un technicien.
- Ajout de plusieurs commentaires.
- Affichage des informations du ticket.

## Notions étudiées

- Classes et objets.
- Encapsulation.
- Getters.
- Relations entre objets.
- Composition.
- Collections d'objets.
- Tableaux d'objets.
- Boucles `foreach`.
