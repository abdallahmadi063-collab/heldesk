L'utilisateur de test ne pouvait pas se connecter car le mot de passe
avait été enregistré en clair dans la base. Après remplacement par un
hash généré avec password_hash(), l'authentification a fonctionné.