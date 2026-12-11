# TP PHP — Développement Web Dynamique

Ensemble des 6 Travaux Pratiques PHP / MySQL (XAMPP) organisés en modules indépendants avec un menu d'accueil commun (`index.php`).

## Aperçu du menu principal

![Menu principal TP PHP](assets/menu.png)

## Liste des TP

| # | Module | Description | Documentation |
|---|--------|-------------|---------------|
| 1 | **Formulaire** | Traitement `POST`, validation côté serveur et protection XSS | [formulaire/README.md](formulaire/README.md) |
| 2 | **Session** | Inscription, validation de mot de passe, connexion, compteur de visites et déconnexion | [session/README.md](session/README.md) |
| 3 | **Upload** | Envoi de fichiers avec validation d'extension/taille, liste et suppression | [upload/README.md](upload/README.md) |
| 4 | **CAPTCHA** | Génération dynamique d'un code aléatoire en image (GD / SVG) et vérification en session | [captcha/README.md](captcha/README.md) |
| 5 | **CRUD** | Gestion d'étudiants (Create, Read, Update, Delete) avec MySQLi et requêtes préparées | [crud/README.md](crud/README.md) |
| 6 | **Chat** | Messagerie en direct stockée en base MySQL avec actualisation automatique (`fetch`) | [chat/README.md](chat/README.md) |

## Prérequis et lancement (XAMPP)

1. Démarrer **MySQL** (et **Apache** si placé dans `htdocs`) depuis le **XAMPP Control Panel**.
2. Les bases de données (`tp_session`, `tp_crud`, `tp_chat`) et leurs tables sont **créées automatiquement** au premier accès (identifiants XAMPP par défaut : `localhost`, `root`, mot de passe vide).
3. Lancer le serveur PHP intégré depuis ce dossier :

```powershell
C:\xampp\php\php.exe -S localhost:8000
```

4. Ouvrir `http://localhost:8000/index.php` dans le navigateur.

## Sécurité appliquée

- **SQL Injection** : utilisation systématique de requêtes préparées (`$conn->prepare()` + `bind_param()`).
- **XSS** : échappement des sorties HTML via `htmlspecialchars()`.
- **Mots de passe & Sessions** : hachage via `password_hash()` / `password_verify()` et régénération d'identifiant de session (`session_regenerate_id(true)`).
