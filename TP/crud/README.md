# TP 5 — CRUD (Gestion des étudiants)

Application CRUD complète (**Create, Read, Update, Delete**) connectée à MySQL via MySQLi (orienté objet) avec requêtes préparées.

![CRUD liste vide](../assets/crud-empty.png)

## Fonctionnalités

- **Read (`index.php`)** : affichage de la liste des étudiants triés par ID décroissant.
- **Create (`create.php`)** : ajout d'un étudiant (`firstname`, `lastname`, `email`) via `INSERT` préparé.
- **Update (`edit.php`)** : formulaire pré-rempli et mise à jour via `UPDATE` préparé.
- **Delete (`delete.php`)** : suppression par ID via `DELETE` préparé avec confirmation JavaScript.

![CRUD ajout étudiant](../assets/crud-create.png)

![CRUD liste avec étudiant](../assets/crud-list.png)

## Fichiers

- `db.php` — connexion MySQL (`localhost`, `root`, mot de passe vide) et création automatique de la base `tp_crud` et de la table `students`.
- `index.php` — liste des étudiants.
- `create.php` — ajout d'un étudiant.
- `edit.php` — modification d'un étudiant.
- `delete.php` — suppression d'un étudiant.
