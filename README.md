# 🎬 Netflux — Gestionnaire de catalogue de films

Application web développée en **PHP Orienté Objet (POO)** selon l'architecture **MVC (Modèle-Vue-Contrôleur)**. Ce projet permet aux utilisateurs de s'authentifier afin de gérer leur catalogue personnel de films, de les classer par catégories et de suivre leur statut de visionnage (vu / à voir).

---

## ✨ Fonctionnalités principales

* **Authentification utilisateur :** Inscription, connexion sécurisée (hachage des mots de passe) et gestion des sessions.
* **Gestion du catalogue (CRUD) :** Ajout, affichage, modification et suppression de films.
* **Suivi de visionnage :** Possibilité de marquer un film comme *« Visionné »* ou *« À voir »* et de filtrer la liste selon ce statut.
* **Gestion des catégories :** Attribution d'une ou plusieurs catégories (Action, Comédie, Drame, Sci-Fi, etc.) et filtrage par genre.

---

## 🛠 Stack technique & Architecture

* **Langage :** PHP 8.x (Programmation Orientée Objet, PDO pour l'accès aux données)
* **Base de données :** MySQL
* **Frontend :** HTML5, CSS3 via Bootstrap
* **Environnement local :** Laragon (Apache / MySQL)
* **Architecture :** MVC (Modèle - Vue - Contrôleur) sans framework

### Structure du projet
```text
├── config/          # Configuration de la base de données (PDO)
├── controllers/     # Logique métier et traitement des requêtes
├── models/          # Classes entités et requêtes SQL (Movie, User, Category)
├── views/           # Templates HTML/PHP (vues utilisateur)
├── public/          # Point d'entrée (index.php) et ressources statiques (CSS, images)
└── database.sql     # Script d'export de la base de données (peut-être à venir)
