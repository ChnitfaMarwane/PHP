# TP 1 — Formulaire

Formulaire HTML complet traité en PHP (`POST`) avec validation côté serveur.

## Fonctionnalités

- Champs variés : texte (`nom`), email, boutons radio (`genre`), liste déroulante (`filiere`), cases à cocher (`langages[]`) et zone de texte (`message`).
- Validation côté serveur (`strlen`, `filter_var(..., FILTER_VALIDATE_EMAIL)`, champs obligatoires).
- Protection XSS via `htmlspecialchars()`.
- Réinitialisation des champs et message de confirmation après un envoi valide.

## Fichiers

- `index.php` — formulaire et traitement PHP.

## Captures d'écran

### Saisie du formulaire
![Formulaire rempli](../assets/formulaire-form.png)

### Confirmation d'envoi
![Formulaire envoyé avec succès](../assets/formulaire-success.png)
