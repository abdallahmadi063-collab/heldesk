# Bilan - Projet Helpdesk

## 1. Les classes et les objets

Une classe est un modèle permettant de créer des objets.

Exemple :

```php
class Ticket
{
}
```

Puis :

```php
$ticket = new Ticket(...);
```

`Ticket` est la classe et `$ticket` est un objet créé à partir de cette classe.

---

## 2. Les propriétés

Les propriétés permettent de stocker les informations d'un objet.

Exemple :

```php
private int $id;
private string $title;
private string $priority;
```

Chaque ticket possède ses propres valeurs.

---

## 3. Le constructeur

Le constructeur initialise un objet lors de sa création.

```php
public function __construct(...)
{
}
```

Il est appelé automatiquement lors de :

```php
new Ticket(...)
```

---

## 4. Le mot-clé `$this`

`$this` représente l'objet en cours.

Exemple :

```php
$this->title = $title;
```

signifie :

> mettre la valeur reçue dans la propriété de l'objet.

---

## 5. Les méthodes

Une méthode est une fonction appartenant à une classe.

Exemples :

```php
display()
changeTitle()
changePriority()
close()
```

Elles permettent d'agir sur l'objet.

---

## 6. Les getters

Les getters permettent de lire des propriétés privées.

Exemple :

```php
public function getTitle(): string
{
    return $this->title;
}
```

Utilisation :

```php
echo $ticket->getTitle();
```

---

## 7. L'encapsulation

Les propriétés ont été rendues privées :

```php
private string $title;
```

Cela empêche leur modification directe depuis l'extérieur.

On passe alors par des méthodes publiques.

---

## 8. Les exceptions

Pour empêcher des valeurs incorrectes :

```php
throw new InvalidArgumentException(...);
```

Exemple :

```php
$ticket->changePriority("Banane");
```

provoque une erreur car la priorité n'est pas valide.

---

## 9. Les tableaux d'objets

Plusieurs tickets peuvent être stockés dans un tableau :

```php
$tickets = [
    $ticket1,
    $ticket2,
    $ticket3
];
```

---

## 10. Les boucles foreach

Permettent de parcourir un tableau :

```php
foreach ($tickets as $ticket)
{
}
```

---

## 11. Les constantes

Une constante est une valeur fixe.

```php
public const MAX_TICKETS = 100;
```

Accès :

```php
HelpdeskConfig::MAX_TICKETS
```

---

## 12. Les méthodes statiques

Une méthode statique appartient à la classe et ne nécessite pas d'objet.

Exemple :

```php
EmailValidator::isValid(
    'test@gmail.com'
);
```

Le mot-clé utilisé est :

```php
static
```

---

## 13. DateTimeImmutable

Permet de manipuler des dates correctement.

Exemple :

```php
new DateTimeImmutable('2024-01-15')
```

Puis :

```php
->format('d/m/Y')
```

pour afficher la date.

---

## Ce que j'ai appris

- Créer une classe.
- Créer un objet avec `new`.
- Utiliser un constructeur.
- Utiliser `$this`.
- Créer des méthodes.
- Utiliser les types (`int`, `string`, `bool`, `void`).
- Utiliser des propriétés privées.
- Créer des getters.
- Lever des exceptions.
- Utiliser des tableaux d'objets.
- Parcourir un tableau avec `foreach`.
- Créer des constantes avec `const`.
- Créer des méthodes statiques avec `static`.
- Utiliser `DateTimeImmutable`.