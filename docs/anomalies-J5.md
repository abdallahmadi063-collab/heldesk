# Anomalie A-01 : Déconnexion inopérante

## Comportement observé

Après connexion, un clic sur "Se déconnecter" affiche toujours la liste des tickets.

## Comportement attendu

La session doit être détruite et l'utilisateur redirigé vers la page de connexion.

## Couche concernée

Controller / Session

## Reproduction

1. Se connecter.
2. Cliquer sur "Se déconnecter".
3. Observer que l'utilisateur reste connecté.

## Cause

Le fichier `logout.php` contenait une copie de `index.php` et ne détruisait jamais la session.

## Correction

Mise en place de :

- `$_SESSION = [];`
- `session_destroy();`
- redirection vers `/login.php`

## Vérification

Après correction :

- retour sur la page de connexion ;
- accès à `/index.php` refusé sans authentification.

## Statut

Corrigé