# TP 2 — Session

Système d'authentification complet utilisant les sessions PHP et MySQLi.

## Fonctionnalités

- **Inscription (`register.php`)** : validation du nom d'utilisateur (min 3 car.), validation du mot de passe (min 6 car., au moins une lettre et un chiffre), confirmation du mot de passe, vérification des doublons par requête préparée et hachage sécurisé (`password_hash()`).
- **Connexion (`login.php`)** : vérification par requête préparée + `password_verify()`, puis `session_regenerate_id(true)` contre la fixation de session.
- **Espace membre (`dashboard.php`)** : accès protégé par session, affichage de l'ID de session et compteur de visites.
- **Déconnexion (`logout.php`)** : destruction complète de la session (`session_unset()` + `session_destroy()`).

## Fichiers

- `db.php` — connexion MySQL et création automatique de la base `tp_session` et de la table `users`.
- `register.php` — formulaire d'inscription.
- `login.php` — formulaire de connexion.
- `dashboard.php` — page protégée.
- `logout.php` — déconnexion.

## Captures d'écran

### Page de connexion
![Connexion TP Session](../assets/session-login.png)

### Espace membre connecté
![Dashboard TP Session](../assets/session-dashboard.png)
