# TP 5 — CRUD (Gestion des étudiants)

Application CRUD complète (**Create, Read, Update, Delete**) connectée à MySQL via MySQLi (orienté objet) avec requêtes préparées.

## Fonctionnalités

- **Read (`index.php`)** : affichage de la liste des étudiants triés par ID décroissant.
- **Create (`create.php`)** : ajout d'un étudiant (`firstname`, `lastname`, `email`) via `INSERT` préparé.
- **Update (`edit.php`)** : formulaire pré-rempli et mise à jour via `UPDATE` préparé.
- **Delete (`delete.php`)** : suppression par ID via `DELETE` préparé avec confirmation JavaScript.

## Fichiers

- `db.php` — connexion MySQL et création automatique de la base `tp_crud` et de la table `students`.
- `index.php` — liste des étudiants.
- `create.php` — ajout d'un étudiant.
- `edit.php` — modification d'un étudiant.
- `delete.php` — suppression d'un étudiant.

## Captures d'écran

### Liste vide
![CRUD liste vide](../assets/crud-empty.png)

### Ajout d'un étudiant
![CRUD ajout étudiant](../assets/crud-create.png)

### Liste avec enregistrement
![CRUD liste avec étudiant](../assets/crud-list.png)
