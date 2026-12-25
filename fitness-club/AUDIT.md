# Audit



| Test | Test par l’IA | Notre test | Correction apportée |
|---|---|---|---|
| Import de base.sql dans une base vide | Réussi | | Table utilisateurs ajoutée |
| Connexion admin, mauvais mot de passe | Refusée | | |
| admin.php sans connexion | Retour à login.php | | |
| Connexion avec jeton CSRF faux | Refusée (403) | | Jeton CSRF ajouté |
| Suppression avec jeton CSRF faux | Refusée (403) | | Jeton CSRF ajouté |
| `<script>alert(1)</script>` comme nom | Affiché en texte | | |
| `' OR 1=1 --` comme identifiant | Refusé | | |
| Pagination, page 2 | Réussi | | Pagination ajoutée |
| Modification et suppression | Réussies | | Lien Modifier ajouté |
| Compte avec un e-mail déjà utilisé | Refusé | | |
| Déconnexion puis admin.php | Retour à login.php | | Déconnexion en POST |