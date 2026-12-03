# TP 6 — Injection SQL : sécuriser une page de connexion PHP

Ce dossier contient la version sécurisée du TP, son interface et les réponses aux questions de compréhension.

> Par sécurité, ce projet ne fournit pas de page de connexion volontairement vulnérable. Faites vos essais uniquement dans un environnement de laboratoire isolé et ne déployez jamais une page vulnérable.

## Installation locale avec XAMPP

1. Placez le dossier du projet dans `C:\xampp\htdocs\tp_secu` (ou dans un dossier `tp_secu` sous le répertoire `htdocs` de XAMPP).
2. Démarrez Apache et MySQL depuis XAMPP.
3. Ouvrez `http://localhost/phpmyadmin`, choisissez l'onglet SQL et exécutez le contenu de [`schema.sql`](schema.sql).
4. Depuis un terminal, exécutez une seule fois :

   ```powershell
   cd C:\xampp\htdocs\tp_secu
   php init_hash.php
   ```

   Ce script est limité à la ligne de commande. Il transforme les mots de passe initiaux en empreintes et peut être relancé sans les hacher une deuxième fois.
5. Ouvrez `http://localhost/tp_secu/` ou directement `http://localhost/tp_secu/login_secure.php`.

Comptes locaux de démonstration après l'initialisation :

| Login | Mot de passe |
|---|---|
| `admin` | `secret123` |
| `Ahmed` | `IAP2026` |

Les identifiants `root` sans mot de passe dans [`db.php`](db.php) correspondent uniquement à la configuration XAMPP locale par défaut. Utilisez un compte MySQL dédié et des secrets de configuration protégés pour tout environnement partagé ou de production.

## Contenu

- [`db.php`](db.php) — connexion PDO.
- [`schema.sql`](schema.sql) — base et comptes locaux de démonstration.
- [`vue_login.php`](vue_login.php) — affichage HTML uniquement.
- [`assets/style.css`](assets/style.css) et [`assets/app.js`](assets/app.js) — présentation et contrôles de confort.
- [`index.php`](index.php) — page d'entrée par défaut.
- [`login.php`](login.php) — validation côté serveur, requête préparée et vérification de mot de passe haché.
- [`login_secure.php`](login_secure.php) — URL sécurisée compatible avec le sujet, qui charge `login.php`.
- [`init_hash.php`](init_hash.php) — hachage initial, utilisable uniquement en CLI.
- [`COMPTE_RENDU.md`](COMPTE_RENDU.md) — tableau de synthèse et réponses aux questions.

Les champs SQL affichés sur la page sont pédagogiques et ne contiennent pas les valeurs saisies. Masquez cet affichage dans une application de production.
