# TP PHP — Développement Web Dynamique

Ensemble des 6 Travaux Pratiques PHP / MySQL organisés en modules indépendants avec un menu d'accueil commun (`index.php`).

![Menu principal TP PHP](assets/menu.png)

## Prérequis et lancement (XAMPP)

1. Ouvrir **XAMPP Control Panel** et démarrer **Apache** et **MySQL**.
2. Placer le dossier `TP` dans `htdocs` (ex. `C:\xampp\htdocs\TP`).
3. Ouvrir `http://localhost/TP/index.php` dans le navigateur.

### Configuration de la base de données (`db.php`)

Les bases de données (`tp_session`, `tp_crud`, `tp_chat`) et leurs tables sont créées automatiquement au premier accès avec les identifiants MySQL par défaut de XAMPP :

- **Hôte :** `localhost`
- **Utilisateur :** `root`
- **Mot de passe :** *(vide)* `""`

Si votre installation MySQL utilise d'autres identifiants, modifiez-les dans les fichiers `session/db.php`, `crud/db.php` et `chat/db.php`.

## Liste des TP

| # | Module | Description | Documentation |
|---|--------|-------------|---------------|
| 1 | **Formulaire** | Traitement `POST`, validation côté serveur et protection XSS | [formulaire/README.md](formulaire/README.md) |
| 2 | **Session** | Inscription, validation de mot de passe, connexion, compteur de visites et déconnexion | [session/README.md](session/README.md) |
| 3 | **Upload** | Envoi de fichiers avec validation d'extension/taille, liste et suppression | [upload/README.md](upload/README.md) |
| 4 | **CAPTCHA** | Génération dynamique d'un code aléatoire en image (GD / SVG) et vérification en session | [captcha/README.md](captcha/README.md) |
| 5 | **CRUD** | Gestion d'étudiants (Create, Read, Update, Delete) avec MySQLi et requêtes préparées | [crud/README.md](crud/README.md) |
| 6 | **Chat** | Messagerie en direct stockée en base MySQL avec actualisation automatique (`fetch`) | [chat/README.md](chat/README.md) |

## Sécurité appliquée

- **SQL Injection** : utilisation systématique de requêtes préparées (`$conn->prepare()` + `bind_param()`).
- **XSS** : échappement des sorties HTML via `htmlspecialchars()`.
- **Mots de passe & Sessions** : hachage via `password_hash()` / `password_verify()` et régénération d'identifiant de session (`session_regenerate_id(true)`).
