# TP 1 — Formulaire

Formulaire HTML complet traité en PHP (`POST`) avec validation côté serveur.

![Formulaire rempli](../assets/formulaire-form.png)

## Fonctionnalités

- Champs variés : texte (`nom`), email, boutons radio (`genre`), liste déroulante (`filiere`), cases à cocher (`langages[]`) et zone de texte (`message`).
- Validation côté serveur (`strlen`, `filter_var(..., FILTER_VALIDATE_EMAIL)`, champs obligatoires).
- Protection XSS via `htmlspecialchars()`.
- Réinitialisation des champs et message de confirmation après un envoi valide.

![Formulaire envoyé avec succès](../assets/formulaire-success.png)

## Fichiers

- `index.php` — formulaire et traitement PHP.
