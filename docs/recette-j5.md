| ID | Scénario | Résultat attendu | Résultat observé | Statut |
|----|----------|------------------|------------------|--------|
| REC-01 | Ouverture de l'application | La page de connexion s'affiche | Formulaire de connexion affiché correctement | PASS |
| REC-02 | Authentification valide | L'utilisateur est connecté | Connexion réussie avec abdallah@test.fr | PASS |
| REC-03 | Authentification invalide | Message d'erreur affiché | "Identifiants invalides" affiché | PASS |
| REC-04 | Affichage des tickets | Les tickets existants sont visibles | Le ticket "Ecran noir au démarrage" apparaît dans la liste | PASS |
| REC-05 | Vérification des données | Les informations correspondent à la base | Les données affichées correspondent à la table tickets | PASS |
| REC-06 | Déconnexion | La session est détruite et l'utilisateur est redirigé vers la page de connexion | Déconnexion effectuée et accès aux pages privées interdit | PASS |