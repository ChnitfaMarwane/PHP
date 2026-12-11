# TP 3 — Upload de fichiers

Module d'envoi et de gestion de fichiers en PHP (`multipart/form-data` et `$_FILES`).

![TP Upload vide](../assets/upload-empty.png)

## Fonctionnalités

- Validation des erreurs d'upload (`UPLOAD_ERR_OK`).
- Limite de taille maximale : **5 Mo**.
- Filtrage des extensions autorisées : `jpg`, `jpeg`, `png`, `gif`, `pdf`, `txt`, `docx`.
- Renommage unique (`uniqid("file_")`) et déplacement sécurisé via `move_uploaded_file()` dans le dossier `uploads/`.
- Affichage de la liste des fichiers uploadés avec lien d'ouverture et option de suppression.

![TP Upload avec fichier](../assets/upload-success.png)

## Fichiers

- `index.php` — formulaire d'upload, traitement et gestion des fichiers.
