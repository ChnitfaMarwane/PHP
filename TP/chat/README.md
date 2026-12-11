# TP 6 — Chat en direct

Mini-application de chat stockant les messages dans MySQL avec rafraîchissement automatique côté client.

![TP Chat en direct](../assets/chat.png)

## Fonctionnalités

- Envoi de messages (`pseudo` + `content`) via requête préparée `INSERT`.
- Endpoint JSON (`api.php`) renvoyant les 50 derniers messages.
- Actualisation automatique toutes les 2,5 secondes via `fetch()` en JavaScript sans recharger la page.
- Protection contre les injections XSS côté client (`escapeHtml`) et SQL côté serveur.

## Fichiers

- `db.php` — connexion MySQL (`localhost`, `root`, mot de passe vide) et création automatique de la base `tp_chat` et de la table `messages`.
- `index.php` — interface du chat et envoi de messages.
- `api.php` — API JSON retournant l'historique récent des messages.
