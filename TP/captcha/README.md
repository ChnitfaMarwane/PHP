# TP 4 — CAPTCHA

Génération et vérification d'un code CAPTCHA anti-bot en PHP.

## Fonctionnalités

- Génération aléatoire d'un code de 5 caractères alphanumériques stocké dans `$_SESSION['captcha_v2']`.
- Rendu de l'image avec lignes de bruit via l'extension **PHP GD** (`image/png`), avec fallback automatique en **SVG** (`image/svg+xml`) si GD n'est pas activé.
- Bouton de rafraîchissement (`↻`) pour régénérer un nouveau code sans recharger la page.
- Vérification insensible à la casse côté serveur et invalidation du code après chaque tentative.

## Fichiers

- `captcha.php` — génère le code en session et renvoie l'image.
- `index.php` — formulaire de saisie et validation du code.

## Captures d'écran

### Défi CAPTCHA
![Formulaire CAPTCHA](../assets/captcha-form.png)

### Validation réussie
![CAPTCHA validé](../assets/captcha-success.png)
