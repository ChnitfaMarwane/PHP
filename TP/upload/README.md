# TP 3 — Upload de fichiers

Module d'envoi et de gestion de fichiers en PHP (`multipart/form-data` et `$_FILES`).

## Fonctionnalités

- Validation des erreurs d'upload (`UPLOAD_ERR_OK`).
- Limite de taille maximale : **5 Mo**.
- Filtrage des extensions autorisées : `jpg`, `jpeg`, `png`, `gif`, `pdf`, `txt`, `docx`.
- Renommage unique (`uniqid("file_")`) et déplacement sécurisé via `move_uploaded_file()` dans le dossier `uploads/`.
- Affichage de la liste des fichiers uploadés avec lien d'ouverture et option de suppression.

## Fichiers

- `index.php` — formulaire d'upload, traitement et gestion des fichiers.

## Captures d'écran

### État initial
![TP Upload vide](../assets/upload-empty.png)

### Après upload d'un fichier
![TP Upload avec fichier](../assets/upload-success.png)
