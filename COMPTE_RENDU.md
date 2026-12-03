# Compte rendu — TP 6 : Injection SQL

**Étudiant : BENRAHMA ANAS**

## Tableau de synthèse

| Problème | Risque | Protection côté serveur |
|---|---|---|
| La saisie est concaténée au SQL | Une entrée peut modifier le sens de la requête | `prepare()` puis `execute(['login' => $login])` dans `login.php` |
| Mot de passe stocké en clair | Une fuite de la base révèle les mots de passe | `password_hash()` dans `init_hash.php` et `password_verify()` dans `login.php` |
| Erreurs SQL affichées | Les détails techniques révèlent la structure interne | Message générique à l'écran et détail uniquement dans le journal serveur |
| Validation uniquement en JavaScript | JavaScript peut être désactivé ou contourné | Vérification du type, des champs vides et de la longueur dans `login.php` |

## Résultats attendus des essais

La version vulnérable décrite dans le sujet n'est pas incluse dans ce dépôt. La colonne ci-dessous résume le comportement expliqué par le cours ; elle ne décrit pas un test exécuté ici.

| Cas | Version vulnérable décrite dans le cours | Version sécurisée de ce projet |
|---|---|---|
| Identifiants valides | Connexion acceptée | Connexion acceptée |
| Apostrophe seule dans le login | Peut provoquer une erreur SQL | Identifiants refusés, sans erreur SQL affichée |
| Saisie visant à modifier la logique SQL | Peut contourner un contrôle construit par concaténation | Traitée comme une valeur de login ordinaire et refusée |

Ce dépôt ne contient pas la version vulnérable : aucune capture d'écran de cette version ne peut donc être produite à partir de ce projet. N'ajoutez pas de page vulnérable au site accessible par Apache ; demandez à l'enseignant un environnement de démonstration isolé si ces captures sont obligatoires.

## Questions de compréhension

1. Dans une requête vulnérable, une entrée concaténée au texte SQL peut en modifier la logique. Avec une requête préparée, la valeur du login est transmise séparément et traitée comme une donnée, pas comme une instruction.


2. Le mot de passe est récupéré avec l'enregistrement correspondant au login puis vérifié en PHP avec `password_verify()`. Il n'est pas nécessaire de l'inclure dans la clause SQL.

3. Non. `password_hash()` utilise un sel aléatoire : deux hachages du même mot de passe sont normalement différents. `password_verify()` sait comparer le mot de passe avec chacun d'eux.


4. Les contrôles JavaScript améliorent l'interface, mais le client peut les désactiver ou envoyer une requête HTTP sans utiliser le formulaire. Le serveur doit donc valider lui-même les données reçues.


5. L'affichage SQL expose des détails internes et peut aussi révéler des informations saisies par l'utilisateur. En production, il faut retirer cet affichage et ne jamais renvoyer les erreurs techniques au navigateur.
